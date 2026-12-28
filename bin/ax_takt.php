<?php
/**
 * Alexa NG - Takt (cron.05min) und Helfer fuer die Deinstallation
 *
 *   php ax_takt.php                 ein Takt: Konfiguration vervollstaendigen,
 *                                   Anmeldung alle 30 min pruefen, Geraeteliste
 *                                   alle 6 h, Lebenszeichen, Waechter der
 *                                   Befehlsbruecke (seit 1.0.6) und Hue-Probe
 *   php ax_takt.php --abmelden      bei Amazon abmelden (Deinstallation), rc 0/1
 *   php ax_takt.php --mqtt-raeumen  eigene retained Themen abraeumen, rc 0/1
 *
 * Der Takt ist die einzige Stelle, die den Zustand fortschreibt (Regeln/03);
 * Oberflaeche und Endpunkt lesen ihn. Er ruft Amazon nur unter der
 * Amazon-Sperre und wartet dort hoechstens 8 s - ein Takt, der nicht
 * drankommt, wird nachgeholt, er stapelt sich nicht.
 */

error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', '0');

$ax_schalter = array();
foreach ($argv as $ax_i => $ax_a) {
    if ($ax_i === 0) { continue; }
    if (!in_array($ax_a, array('--abmelden', '--mqtt-raeumen', '--hue-entfernen'), true)) {
        fwrite(STDERR, 'Unbekannter Schalter: ' . $ax_a . "\n");
        exit(2);
    }
    $ax_schalter[] = $ax_a;
}

/* Die Bibliothek: installiert unter <Wurzel>/webfrontend/html/plugins/<ordner>,
 * im ausgepackten Archiv unter ../webfrontend/html. Keine feste Zahl "..". */
$ax_kand = array();
if (getenv('LBHOMEDIR') && getenv('LBPPLUGINDIR')) {
    $ax_kand[] = rtrim(getenv('LBHOMEDIR'), '/') . '/webfrontend/html/plugins/' . basename(getenv('LBPPLUGINDIR')) . '/ax_lib.php';
}
if (basename(dirname(__DIR__)) === 'plugins') {
    $ax_kand[] = dirname(dirname(dirname(__DIR__))) . '/webfrontend/html/plugins/' . basename(__DIR__) . '/ax_lib.php';
}
$ax_kand[] = dirname(__DIR__) . '/webfrontend/html/ax_lib.php';
$ax_da = false;
foreach ($ax_kand as $ax_k) {
    if (is_file($ax_k)) { require_once $ax_k; $ax_da = true; break; }
}
if (!$ax_da) {
    fwrite(STDERR, 'ax_takt.php: ax_lib.php nicht gefunden, gesucht in: ' . implode(', ', $ax_kand) . "\n");
    exit(1);
}
ax_keine_wurzel_abbruch('ax_takt.php');
$ax_p = ax_paths();
ini_set('log_errors', '1');
ini_set('error_log', $ax_p['log']);

/* ---------------- Helfer der Deinstallation ---------------- */
if (in_array('--abmelden', $ax_schalter, true)) {
    if (!ax_amazon()) { echo "KEINE_ANMELDUNG\n"; exit(0); }
    list($ax_ok, $ax_g) = ax_amazon_abmelden();
    echo ($ax_ok ? 'ABGEMELDET' : 'NICHT_ABGEMELDET;GRUND=' . $ax_g) . "\n";
    exit($ax_ok ? 0 : 1);
}
if (in_array('--mqtt-raeumen', $ax_schalter, true)) {
    $ax_cfg = ax_config();
    list($ax_n, $ax_ger, $ax_uebrig) = ax_mqtt_raeumen($ax_cfg['mqtt_praefix']);
    echo 'PRAEFIX=' . $ax_cfg['mqtt_praefix'] . ';GEFUNDEN=' . $ax_n . ';GERAEUMT=' . $ax_ger . ';UEBRIG=' . $ax_uebrig . "\n";
    exit(($ax_n >= 0 && $ax_uebrig === 0) ? 0 : 1);
}

/* Nr. 41: Container und Netz der Hue-Probe entfernen (Deinstallation; preupgrade.sh rief das bis 1.0.13, ab 1.0.14 nicht mehr).
 * Ausgabe HUE_ENTFERNT;CONTAINER=n;NETZ=n[;NETZ_BLEIBT=<container,...>];BILD=<abbild> | HUE_NICHTS[;NETZ_BLEIBT=...] |
 * HUE_KEIN_DOCKER | HUE_FEHL;GRUND=<grund> (rc 1). */
if (in_array('--hue-entfernen', $ax_schalter, true)) {
    // Fremdbefund F7 (1.0.6): zuerst einen laufenden hue_vorgang.php samt Prozessgruppe (docker build) beenden -
    // sonst legte er nach dem Aufraeumen Netz und Container neu an, und HUE_NICHTS waere ein falsches Gruen.
    list($ax_vok, $ax_vg) = ax_hue_vorgang_beenden();
    if (!$ax_vok) { echo 'HUE_FEHL;GRUND=' . $ax_vg . "\n"; exit(1); }
    list($ax_ok, $ax_g, $ax_txt, $ax_erg) = ax_hue_docker_entfernen(function ($s) { });
    $ax_e = explode('|', $ax_erg);
    if (!$ax_ok) { echo 'HUE_FEHL;GRUND=' . $ax_g . "\n"; exit(1); }
    if ($ax_e[0] === 'KEIN_DOCKER') { echo "HUE_KEIN_DOCKER\n"; exit(0); }
    // 1.0.14: ein mitgenutztes Netz bleibt; dann steht ";NETZ_BLEIBT=<container,...>" in der Ausgabe (kein Fehler).
    $ax_bl = strpos($ax_txt, 'NETZ_BLEIBT=') === 0 ? ';' . $ax_txt : '';
    if ($ax_e[0] === 'NICHTS') { echo 'HUE_NICHTS' . $ax_bl . "\n"; exit(0); }
    $ax_nm = ax_hue_docker_namen();
    ax_log('INFO', 'Hue-Probe (eigene Netzadresse): ' . ($ax_bl === '' ? 'Container und Netz entfernt' : 'Container entfernt, Netz bleibt ('
        . $ax_txt . ')') . ' (' . $ax_erg . ').');
    echo 'HUE_ENTFERNT;CONTAINER=' . (int) $ax_e[1] . ';NETZ=' . (int) $ax_e[2] . $ax_bl . ';BILD=' . $ax_nm['bild'] . "\n";
    exit(0);
}

/* ---------------- Waechter der Befehlsbruecke (Gruppe 6a, 1.0.6; Entwurf ax 3.5, E9) ----------------
 * Der 5-Minuten-Takt ist der Minutentakt der Linie: bb_waechter() startet die Bruecke nur mit dem Haken
 * "Befehle ueber MQTT annehmen", haelt sie sonst an und sendet <praefix>/status/befehle. Vor takt.lock
 * ("Waechter vor den Sperren"), nie waehrend eines Updates (Marke), Neustart hoechstens alle 600 s.
 * Eine Ausnahme stoert den Takt nicht. Bis 1.0.5 stand hier der Waechter von bin/dienst.sh. */
try {
    ax_bruecke_waechter();
} catch (Throwable $ax_bw) {
    ax_log_wenn_neu('bruecke_waechter', 'WARN', 'Takt: Waechter der Befehlsbruecke warf ' . get_class($ax_bw) . ': '
        . substr($ax_bw->getMessage(), 0, 200), 3600);
}

meld_glocke(null, $ax_p['datadir'], $ax_p['lbhome'] . '/libs/phplib/loxberry_log.php');     // was der Webserver nicht annahm

/* ---------------- Ein Takt ---------------- */
if (!is_dir($ax_p['datadir'])) { @mkdir($ax_p['datadir'], 0775, true); }
/* 1.0.22 (Haertung, Befund eines fremden Pruefers 21.11.2026): takt.lock mit close-on-exec ('e', PHP ab 7.0.16), damit
 * kein Kind des Takts (hue_dienst.sh -> ax_hue.php, hue_vorgang.php) die Sperre erbt. Gelingt 'ce' nicht, wie bisher 'c'. */
$ax_so = meld_ort($ax_p['datadir'] . '/takt.lock');
$ax_sp = @fopen($ax_so, 'ce');
if ($ax_sp === false) { $ax_sp = @fopen($ax_so, 'c'); }
if ($ax_sp === false || !flock($ax_sp, LOCK_EX | LOCK_NB)) { exit(0); }   // ein Takt laeuft schon

ax_dienst_pflege();     // 1.0.26: heilen und Lade-Beanstandungen einmal melden (Regeln/05)
ax_amazon_heilen();
$ax_cfg = ax_config();
$ax_t = ax_takt_lesen();
$ax_t['zaehler'] = ((int) $ax_t['zaehler'] + 1) % 1000;
$ax_ok = 1;
$ax_amz = ax_amazon();
$ax_anmeldung = false;

if (!empty($ax_cfg['aktiv']) && $ax_amz && function_exists('curl_init')) {
    $ax_bef = ax_anmeldung_befund();
    $ax_faellig_status = (time() - (int) $ax_t['status_ts'] >= AX_STATUS_S) || (int) $ax_t['status_ts'] > time();
    $ax_faellig_geraete = (time() - (int) $ax_t['geraete_ts'] >= AX_GERAETE_S) || (int) $ax_t['geraete_ts'] > time()
                          || !ax_geraete();
    if ($ax_bef['befund'] === 'ABGELAUFEN') {
        // Nicht bei jedem Takt erneut gegen Amazon laufen: einmal je 30 min.
        $ax_faellig_geraete = false;
    }
    if ($ax_faellig_status || $ax_faellig_geraete) {
        $ax_sperre = ax_sperre(AX_SPERRE_WARTE_S);
        if ($ax_sperre) {
            if ($ax_faellig_status) {
                list($ax_s_ok, $ax_s_g) = ax_amazon_status_pruefen();
                $ax_t['status_ts'] = time();
                if (!$ax_s_ok) { $ax_ok = 0; }
            }
            if ($ax_faellig_geraete && ax_anmeldung_befund()['befund'] !== 'ABGELAUFEN') {
                list($ax_g_ok, $ax_g_g) = ax_geraete_holen();
                if ($ax_g_ok) { $ax_t['geraete_ts'] = time(); } else { $ax_ok = 0; }
                // Die Liste liess sich nur nicht speichern: der naechste Versuch nach AX_STATUS_S, nicht bei jedem Takt.
                if ($ax_g_g === 'SCHREIBEN') { $ax_t['geraete_ts'] = time() - AX_GERAETE_S + AX_STATUS_S; }
            }
            ax_sperre_frei($ax_sperre);
        }
    }
    $ax_bef = ax_anmeldung_befund();
    $ax_anmeldung = ($ax_bef['befund'] === '' || $ax_bef['befund'] === 'OK' || $ax_bef['befund'] === 'AMAZON'
                     || $ax_bef['befund'] === 'AMAZON_RATE' || $ax_bef['befund'] === 'NETZ');
    if ($ax_bef['befund'] !== '' && $ax_bef['befund'] !== 'OK') { $ax_ok = 0; }
} else {
    $ax_ok = 0;
}
ax_anmeldung_takt(!empty($ax_cfg['aktiv']));

/* ---------------- Waechter der Hue-Probe (Bauliste alexa4 H1) ----------------
 * Sie laeuft nur, solange der Haken gesetzt ist: fehlt er, haelt der Takt sie
 * an (der Dienst endet auch selbst binnen 5 s); ist er gesetzt und sie laeuft
 * nicht, ein Startversuch hoechstens alle 10 Minuten. */
$ax_hs = ax_hue_dienst_status();
if ($ax_hs !== null) {
    $ax_hsoll = ax_hue_soll_lb($ax_cfg);   // Nr. 41: nur bei Art loxberry
    // 1.0.22: die Marke nach der Regel von cron.05min und Bruecke (ax_marke_liegt), bis 1.0.21 nur is_file()
    if ($ax_hsoll && !$ax_hs && time() - (int) $ax_t['hue_versuch'] >= 600 && !ax_marke_liegt()) {
        $ax_t['hue_versuch'] = time();
        list($ax_d_ok, $ax_d_text) = ax_hue_dienst('start');
        ax_log($ax_d_ok ? 'INFO' : 'WARN', 'Takt: Hue-Probe ' . ($ax_d_ok ? 'gestartet.' : 'liess sich nicht starten: ' . $ax_d_text));
    } elseif (!$ax_hsoll && $ax_hs) {
        ax_hue_dienst('stop');
        ax_log('INFO', 'Takt: Hue-Probe angehalten (ausgeschaltet).');
    }
}

/* ---------------- Waechter der Hue-Probe auf eigener Netzadresse (Nr. 41) ----------------
 * Docker wird nur gefragt, wenn die Art "docker" eingeschaltet ist oder ein
 * Container angelegt wurde (Merker) - ab Werk nie. Laeuft er nicht, passt er
 * nicht mehr zur Einstellung oder ist er ausgeschaltet: hoechstens alle 10
 * Minuten ein Vorgang (anlegen bzw. entfernen), nie waehrend eines Updates. */
$ax_hm = ax_hue_docker_merk();
if (DIRECTORY_SEPARATOR !== '\\' && (ax_hue_soll_docker($ax_cfg) || !empty($ax_hm['angelegt'])) && !ax_marke_liegt()) {   // 1.0.22 wie oben
    $ax_hv = ax_hue_vorgang();
    if (!in_array($ax_hv['zustand'], array('gestartet', 'laeuft'), true) && time() - (int) $ax_t['hue_d_versuch'] >= 600) {
        $ax_hauftrag = ax_hue_docker_takt_auftrag($ax_cfg);
        if ($ax_hauftrag !== '') {
            $ax_t['hue_d_versuch'] = time();
            list($ax_d_ok, $ax_d_g) = ax_hue_vorgang_starten($ax_hauftrag);
            ax_log_wenn_neu('hue_d_takt_' . $ax_hauftrag, $ax_d_ok ? 'INFO' : 'WARN', 'Takt: Hue-Probe (eigene Netzadresse) - Vorgang ' . $ax_hauftrag
                . ($ax_d_ok ? ' gestartet.' : ' liess sich nicht starten: ' . $ax_d_g), 3600);
        }
    }
}

$ax_t['ts'] = time();
$ax_t['ok'] = $ax_ok;
ax_stand_schreiben('takt', $ax_t, 0644);
ax_abo_datei($ax_cfg['mqtt_praefix'], true);
ax_mqtt_takt($ax_cfg, $ax_t, $ax_anmeldung);
flock($ax_sp, LOCK_UN);
exit(0);
