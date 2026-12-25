<?php
/** Schaubild der Linie: was gezeigt und bedient wird. Zeichnen, Pruefen und Senden macht schaubild.php. */
if (!function_exists('ax_config')) {
    $ax_sb = basename(dirname(__DIR__)) === 'plugins' ? dirname(__DIR__, 3) . '/html/plugins/' . basename(__DIR__) : dirname(__DIR__) . '/html';
    require_once $ax_sb . '/ax_lib.php';
}
if (PHP_SAPI !== 'cli' && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(403); exit; }

if (!function_exists('ax_schaubild')) {

function ax_schaubild()
{
    $c = ax_config();
    $st = ax_geraete();
    $b = ax_bremse_lesen();
    $regler = array();
    $teile = array(ax_schaubild_echos($c, $st, $b, $regler));
    if (!empty($c['radio_ein'])) { $teile[] = ax_schaubild_radio($c, $st, $regler); }
    $ringe = array(array('name' => ax_t('BILD.R_ANSAGEN'), 'wert' => count($b['stunde']), 'max' => (int) $c['stundengrenze'], 'unter' => sprintf(ax_t('BILD.VON'), (int) $c['stundengrenze']),
        'art' => count($b['stunde']) >= (int) $c['stundengrenze'] ? 'schlecht' : 'gut'));
    if (!empty($c['radio_ein']) || !empty($c['musik_ein'])) {
        $ringe[] = array('name' => ax_t('BILD.R_MUSIK'), 'wert' => count($b['musik_stunde']), 'max' => (int) $c['musik_stundengrenze'], 'unter' => sprintf(ax_t('BILD.VON'), (int) $c['musik_stundengrenze']),
            'art' => count($b['musik_stunde']) >= (int) $c['musik_stundengrenze'] ? 'schlecht' : 'gut');
    }
    $teile[] = array('art' => 'ring', 'id' => 'stunde', 'titel' => ax_t('BILD.T_STUNDE'), 'text' => ax_t('BILD.X_STUNDE'), 'ringe' => $ringe, 'leer' => '');
    if (!empty($c['sperre_ein'])) {
        $l = ax_loxsperre_lesen();
        $regler[] = array('id' => 'sperre', 'name' => ax_t('BILD.R_SPERRE'), 'befehl' => 'sperre', 'wert' => $l['bekannt'] ? $l['gesperrt'] : null, 'http' => ax_schaubild_http($c, 'aktion=sperre&wert={w}'));
    }
    $regler[] = array('id' => 'geraete_holen', 'name' => ax_t('BILD.R_HOLEN'), 'befehl' => 'geraete_holen', 'rueckmeldung' => false, 'http' => ax_schaubild_http($c, 'aktion=geraete_holen'));
    return array('stand' => $st && (int) $st['stand'] > 0 ? (int) $st['stand'] : null, 'alt_ab' => 3 * AX_GERAETE_S, 'hinweis' => ax_schaubild_lage($c), 'teile' => $teile, 'regler' => $regler);
}

/** Warum gerade kein Befehl zu Amazon hinausgeht; '' = nichts im Weg. */
function ax_schaubild_lage(array $c)
{
    if (empty($c['aktiv'])) { return ax_t('BILD.G_AUS'); }
    if (!ax_amazon()) { return ax_t('BILD.G_ANMELDUNG'); }
    $b = ax_anmeldung_befund();
    return isset($b['befund']) && $b['befund'] === 'ABGELAUFEN' ? ax_t('BILD.G_ABGELAUFEN') : '';
}

function ax_schaubild_http(array $c, $frage)
{
    return ax_endpunkt_basis(isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : '') . '?token=' . rawurlencode((string) $c['aktionstoken']) . '&' . $frage;
}

function ax_schaubild_echos(array $c, $st, array $b, array &$regler)
{
    $liste = array();
    foreach ($st ? $st['liste'] : array() as $g) { if (is_array($g) && isset($g['familie'], $g['normal'], $g['serial']) && $g['familie'] !== 'WHA') { $liste[] = $g; } }
    usort($liste, function ($x, $y) { return strnatcasecmp($x['anzeige'], $y['anzeige']); });
    $letzte = ax_json_lesen(ax_paths()['datadir'] . '/letzte.json');
    $karten = array();
    foreach ($liste as $g) {
        $an = !empty($g['online']);
        $laut = isset($g['laut']) && is_int($g['laut']) && $g['laut'] >= 0 ? $g['laut'] : null;
        $zeit = 0;
        foreach (array('sprechen', 'ankuendigen') as $a) {
            $k = $a . '|' . $g['serial'];
            if (isset($b['fenster'][$k]['t'])) { $zeit = max($zeit, (int) $b['fenster'][$k]['t']); }
        }
        $zeichen = 0;
        if (is_array($letzte) && isset($letzte['aktion'], $letzte['geraet'], $letzte['zeit']) && in_array($letzte['aktion'], array('sprechen', 'ankuendigen'), true)
            && in_array($g['normal'], explode(',', (string) $letzte['geraet']), true) && !empty($letzte['ergebnis']) && (int) $letzte['zeit'] >= $zeit) {
            $zeit = (int) $letzte['zeit'];
            $zeichen = isset($letzte['laenge']) ? (int) $letzte['laenge'] : 0;
        }
        $gruppen = array();
        foreach ($c['gruppen'] as $gr) { if (in_array($g['normal'], explode(',', (string) $gr['geraete']), true)) { $gruppen[] = $gr['name']; } }
        $werte = array();
        if ($laut !== null) { $werte[] = array(ax_t('BILD.LAUT'), $laut . ' %'); }
        if ($zeit > 0) { $werte[] = array(ax_t('BILD.LETZTE'), sprintf(ax_t($zeichen > 0 ? 'BILD.VOR_ZEICHEN' : 'BILD.VOR'), schaubild_dauer(time() - $zeit, array('t' => 'ax_t')), $zeichen)); }
        if ($gruppen) { $werte[] = array(ax_t('BILD.GRUPPEN'), implode(', ', $gruppen)); }
        $werte[] = array(ax_t('BILD.NAME'), $g['normal']);
        $id = 'laut_' . $g['normal'];
        $regler[] = array('id' => $id, 'name' => ax_t('BILD.LAUT'), 'befehl' => '{geraet}/lautstaerke', 'teile' => array('geraet' => $g['normal']), 'wert' => $laut, 'anfang' => 30, 'einheit' => '%',
            'rueckmeldung' => false, 'http' => ax_schaubild_http($c, 'aktion=lautstaerke&geraet=' . $g['normal'] . '&wert={w}'));
        $karten[] = array('name' => $g['anzeige'], 'lage' => $an ? 'an' : 'weg', 'text' => ax_t($an ? 'BILD.ONLINE' : 'BILD.OFFLINE'), 'werte' => $werte, 'regler' => array($id)) + ($laut !== null ? array('anteil' => $laut) : array());
    }
    return array('art' => 'karten', 'id' => 'echos', 'titel' => ax_t('BILD.T_ECHOS'), 'text' => $karten ? ax_t('BILD.X_ECHOS') : '', 'karten' => $karten, 'leer' => ax_t('BILD.LEER_ECHOS'));
}

function ax_schaubild_radio(array $c, $st, array &$regler)
{
    $namen = array();
    foreach ($st ? $st['liste'] : array() as $g) { if (is_array($g) && isset($g['normal'], $g['anzeige'])) { $namen[$g['normal']] = $g['anzeige']; } }
    $sender = array('0' => ax_t('BILD.STOPP'));
    foreach ($c['musik_sender'] as $s) { $sender[(string) $s['nr']] = $s['name']; }
    $zust = ax_radio_lesen();
    $viele = count($c['radio_zonen']) > 8;
    $karten = array();
    foreach ($c['radio_zonen'] as $z) {
        $nr = (int) $z['zone'];
        $e = isset($zust[$nr]) ? $zust[$nr] : array('zustand' => -1, 'sender' => -1, 'laut' => -1);
        $kurz = preg_replace('/^(?:amazon|gruppe):/', '', $z['ziel']);
        $ziel = isset($namen[$kurz]) && strpos($z['ziel'], 'gruppe:') !== 0 ? $namen[$kurz] : sprintf(ax_t('BILD.GRUPPE'), $kurz);
        $spielt = $e['zustand'] === 1;
        $wert = $spielt ? (string) $e['sender'] : ($e['zustand'] === 0 ? '0' : null);
        $r = array(array('id' => 'radio_' . $nr, 'name' => ax_t('BILD.SENDER'), 'befehl' => 'radio/{zone}', 'teile' => array('zone' => (string) $nr), 'wert' => $wert, 'werte' => $sender,
            'http' => ax_schaubild_http($c, 'aktion=radio&zone=' . $nr . '&nr={w}')));
        if (!$viele) {
            $r[] = array('id' => 'radio_laut_' . $nr, 'name' => ax_t('BILD.LAUT'), 'befehl' => 'radio/{zone}/laut', 'teile' => array('zone' => (string) $nr), 'wert' => $e['laut'] >= 0 ? $e['laut'] : null, 'anfang' => 30, 'einheit' => '%',
                'http' => ax_schaubild_http($c, 'aktion=radio_laut&zone=' . $nr . '&wert={w}'));
        }
        $regler = array_merge($regler, $r);
        $werte = array(array(ax_t('BILD.SENDER'), $spielt ? (isset($sender[(string) $e['sender']]) ? $sender[(string) $e['sender']] : sprintf(ax_t('BILD.NUMMER'), $e['sender'])) : '–'));
        if ($e['laut'] >= 0) { $werte[] = array(ax_t('BILD.LAUT'), $e['laut'] . ' %'); }
        $karten[] = array('name' => sprintf(ax_t('BILD.ZONE'), $nr, $ziel), 'lage' => $spielt ? 'an' : 'aus', 'text' => ax_t($spielt ? 'BILD.SPIELT' : ($e['zustand'] === 0 ? 'BILD.STOPP' : 'BILD.UNBEKANNT')),
            'werte' => $werte, 'regler' => array_column($r, 'id')) + ($e['laut'] >= 0 ? array('anteil' => $e['laut']) : array());
    }
    return array('art' => 'karten', 'id' => 'radio', 'titel' => ax_t('BILD.T_RADIO'), 'text' => $karten ? ax_t('BILD.X_RADIO') : '', 'karten' => $karten, 'leer' => ax_t('BILD.LEER_RADIO'));
}

function ax_schaubild_befehle()
{
    $f = ax_paths()['bindir'] . '/befehle_zuordnung.php';
    $z = require is_file($f) ? $f : dirname(__DIR__, 2) . '/bin/befehle_zuordnung.php';
    foreach ($z['befehle'] as $name => $e) { $z['befehle'][$name]['eingreifend'] = false; }     // hier: Schalter des Schaubilds, nicht "gefaehrlich"
    $z['befehle']['{geraet}/lautstaerke']['tun'] = function ($w, $t) {
        return ax_befehl_bruecke(ax_befehl_ausfuehren('lautstaerke', array('geraet' => (string) $t['geraet'], 'wert' => (string) $w), 'oberflaeche'));
    };
    $z['befehle']['radio/{zone}']['tun'] = function ($w, $t) {
        return ax_befehl_bruecke(ax_radio_ausfuehren('radio', array('zone' => (string) $t['zone'], 'nr' => (string) $w), 'oberflaeche'));
    };
    $z['befehle']['radio/{zone}/laut']['tun'] = function ($w, $t) {
        return ax_befehl_bruecke(ax_radio_ausfuehren('radio_laut', array('zone' => (string) $t['zone'], 'wert' => (string) $w), 'oberflaeche'));
    };
    $z['befehle']['sperre']['tun'] = function ($w, $t) { return ax_befehl_bruecke(ax_loxsperre_setzen((string) $w, 'oberflaeche')); };
    return $z;
}

function ax_schaubild_sperre($befehl, $wert)
{
    $c = ax_config();
    if ($befehl === 'sperre') { return empty($c['aktiv']) ? ax_t('BILD.G_AUS') : (empty($c['sperre_ein']) ? ax_t('BILD.G_SPERRE') : ''); }
    if (strpos($befehl, 'radio/') === 0 && empty($c['radio_ein'])) { return ax_t('BILD.G_RADIO'); }
    return ax_schaubild_lage($c);
}

function ax_schaubild_speichern($block)
{
    $c = ax_config();
    $c['schaubild'] = $block;
    return ax_config_speichern($c) ? true : ax_t('BILD.F_SPEICHERN');
}

}
return array(
    't' => 'ax_t',
    'titel' => 'Alexa NG',
    'bild' => 'ax_schaubild',
    'cfg' => 'ax_config',
    'speichern' => 'ax_schaubild_speichern',
    'befehle' => 'ax_schaubild_befehle',
    'sperre' => 'ax_schaubild_sperre',
);
