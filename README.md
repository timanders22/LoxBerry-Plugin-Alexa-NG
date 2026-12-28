# LoxBerry-Plugin: Alexa NG

Version 1.0.30

Lässt **Amazon-Echo-Geräte** sprechen, was Loxone oder ein anderes Plugin
sagen will: Ansagen an ein Gerät, an eine Gruppe oder an alle, Lautstärke
setzen, freigegebene Routinen starten. Dazu eine Statuszeile und eine
Geräteliste für Loxone und ein MQTT-Anschluss.

Kompatibel mit LoxBerry 3.x und **LoxBerry 4** (reines PHP, PHP 7.4 und 8.x,
mit der curl-Erweiterung). Kein Node, kein Python; Docker nur für die
Hue-Probe auf eigener Netzadresse (ab Werk aus).

> **Erste normale Fassung (1.0.0).** Am Echo gemessen sind Anmeldung, Ansage,
> Routinen, Musik-Probe, Radio je Zone an einem Echo und die Hue-Nachbildung
> mit den Lampen für Alexa – siehe „Am Echo gemessen“ unter „Fassung 1.0.0“.
> Was noch aussteht, steht unter „Noch am Gerät zu messen“.

## Neu in 1.0.30

- **Abgelaufene Anmeldung nur einmal gemeldet:** Lehnt Amazon die Anmeldung ab, kommt genau eine Meldung, bis Sie sich neu angemeldet haben. Bisher kam dieselbe Meldung erneut, wenn dazwischen einmal das Internet ausfiel oder Amazon nicht antwortete. Eine schon vor dem Update gemeldete Ablehnung wird nicht wiederholt, und auch wenn sich der Datenordner nicht beschreiben lässt, bleibt es bei einer Meldung.
- **Plugin ausgeschaltet und wieder eingeschaltet:** Ist die Anmeldung bei Amazon nach dem Wiedereinschalten weiter abgelaufen, kommt eine neue Meldung; bisher blieb sie aus.
- **Ansagen und SignalBot:** Steht dieselbe Meldung mehrfach in der Warteliste, geht sie nur einmal hinaus. Was während einer laufenden Ansage dazukommt, geht gleich danach hinaus und bleibt nicht liegen. Tritt dieselbe Störung nach einer Entwarnung bald wieder ein und hält an, kommt die zweite Meldung, sobald die eingestellte Sperre („Dieselbe Meldung frühestens wieder nach“) vorbei ist; bisher blieb sie aus. Wer die Ansage ausschaltet, während eine Meldung noch auf das Ende der Sperre wartet, bekommt sie über SignalBot, sofern das eingeschaltet ist.
- **Volle oder gesperrte Speicherkarte:** Ließ sich der Datenordner nicht beschreiben, fragte das Plugin bei jedem Lauf bei Amazon an statt halbstündlich, und der Healthcheck meldete einen stehenden Lauf. Jetzt bleibt der Abstand erhalten, und der Healthcheck nennt den Datenordner als Grund.
- **SignalBot ohne Broker:** Ist der MQTT-Broker gerade nicht erreichbar, holt das Plugin die Meldung der abgelaufenen Anmeldung nach, sobald er wieder da ist. Bisher ging sie verloren.
- **LoxBerry-Benachrichtigung geht nicht mehr verloren:** Nimmt der Webserver des LoxBerry sie gerade nicht an, etwa kurz nach einem Stromausfall, versucht es das Plugin später erneut. Sie zählt im LoxBerry jetzt als Meldung dieses Plugins; bisher zählte sie als Meldung des Systems. Danach richtet sich, ob der LoxBerry dazu eine E-Mail schickt.

## Neu in 1.0.29

- **Healthcheck in allen Plugins gleich:** Der Healthcheck läuft jetzt über ein gemeinsames Modul. Die Meldungen gibt es in Deutsch und Englisch, ein Fehler nennt den Namen des Plugins, und bricht die Selbstprüfung ab, steht das da statt eines Fragezeichens. Fehlende Haken im MQTT-Gateway V2 sind nur noch ein Hinweis, keine Warnung mehr. Eine einzelne gestörte Anfrage bei Amazon zählt nicht mehr: Gewarnt wird nach 90 Minuten ohne Bestätigung der Anmeldung, ein Fehler ist es nach sechs Stunden. Neu gemeldet werden ein Konto ohne Echo, ein Standardgerät, das Amazon als nicht erreichbar meldet, und eine Hue-Nachbildung, die eingeschaltet ist, aber nicht läuft.
- Fehlt in der `general.json` die Angabe, ob das MQTT-Gateway von selbst startet (LoxBerry 3.0), gilt es jetzt wie bei LoxBerry selbst als eingeschaltet. Bisher meldete das Plugin dort zu Unrecht, das Gateway sei aus.
- Ist die gespeicherte Amazon-Anmeldung leer oder beschädigt, etwa nach einem Stromausfall, holt das Plugin sie jetzt aus der Zweitschrift zurück; eine neue Anmeldung bei Amazon ist dann nicht nötig. Bisher ging das nur, wenn die Datei ganz fehlte.
- Wird eine abgebrochene Aktualisierung wiederholt, etwa nach einem Stromausfall, kommen Einstellungen und Daten auf den Stand davor zurück.
- Springt die Uhr des LoxBerry während einer Aktualisierung zurück, ruht der Hintergrundlauf trotzdem bis zu ihrem Ende. Bisher konnte er mitten in der Aktualisierung anlaufen.

## Neu in 1.0.28

- **Neuer Reiter „Schaubild“:** Er zeigt jeden Echo als Karte mit Zustand, Lautstärke, Zeitpunkt der letzten Ansage und Gruppen, dazu die Radiozonen und wie viele Befehle in der letzten Stunde an Amazon gingen. An der Karte lassen sich Lautstärke und Sender einstellen; Ansagetexte zeigt der Reiter nicht. Schalten ist dort ab Werk aus; der Probelauf zeigt auch so, was gesendet würde und was es aufhielte. Darunter stehen die letzten 20 Befehle mit Herkunft und Ergebnis.
- Der gelbe Kasten über den Reitern zeigt bei ungültigen Angaben zur Sprachausgabe jetzt den Stand, der wirklich gilt (die Ansage ist aus).
- Beschriftungen sind mit ihrem Eingabefeld verbunden: Ein Klick auf den Text setzt den Cursor in das Feld, und ein Vorleseprogramm nennt es.
- Kommt ein Eingabewert als Liste statt als Text, antwortet das Plugin mit „400“ und einer Erklärung statt mit einer PHP-Meldung.
- Reiter *Test*: Ist ein Eintrag der Sprachausgabe ungültig, nennt die Prüfzeile ihn samt Grund. Bisher stand dort nur, dass die Ansage aus ist.

## Neu in 1.0.27

- Gemeinsames Sprachmodul 1.5.1 (Beitrag von Liver64, AWM-Abfuhr PR #4): Ist das Plugin Sonos4Lox auf demselben LoxBerry installiert und sind dort Zonen eingerichtet, wird die Sonos-Zone (Sprachausgabe und weitere Ausgabeziele) aus einer Liste gewählt statt von Hand eingetippt. Ohne Sonos4Lox bleibt das Eingabefeld. Ein gespeicherter Zonenname, den Sonos4Lox nicht mehr kennt, bleibt erhalten und wählbar.

## Neu in 1.0.26

- **Themen-Präfix auf einem gemeinsamen Bereich (Entscheidung des Hausherrn 23.11.2026 „Nur gemeinsame Bereiche“):** Ein MQTT-Präfix, das einer der gemeinsamen Bereiche unter `haus/` ist oder darin beginnt (`haus/<bereich>` bzw. `haus/<bereich>/…` für abfahrt, abfuhr, alarm, ansage, anwesenheit, energie, fahrzeug, kalender, klima, pv, raumklima, sonne, speicher, strompreis, szene, tag, tuer, usv, wetter), weisen Speichern im Reiter *MQTT* und das Zurückspielen einer Sicherung jetzt mit Namen ab: Dort liefern die Plugins einander Zustände ohne eigenes Präfix. `haus` allein und andere Präfixe unter `haus/` (etwa `haus/fenster`) bleiben erlaubt; Groß und Klein zählen wie bei MQTT. Ist ein solches Präfix schon gespeichert, ändert sich am Betrieb nichts – das Plugin sendet weiter darunter, nennt es einmal im Protokoll, und der Reiter *Test* zeigt die Zeile „Liegt das Themen-Präfix außerhalb der gemeinsamen Bereiche unter haus/?“ rot. Liste und Texte kommen aus dem gemeinsamen Modul `haus_bereiche.php`.
- **Gespeicherte Einstellungen, die beim Laden nicht gelten (Entscheidung des Hausherrn 23./24.11.2026, Regeln/05 „Lade-Beanstandungen“):** Ungültige Werte der Konfigurationsdatei wurden schon bisher abgewiesen und gemeldet. Ein gelber Kasten über den Reitern nennt jetzt jedes Feld mit gespeichertem und verwendetem Wert, die Selbstprüfung im Reiter *Test* zeigt die Zeile „Gelten die gespeicherten Einstellungen beim Laden so, wie sie gespeichert sind?“ rot, und das Protokoll nennt die Namen einmal je Änderung. Ein vorhandenes Aktions- oder Sprechtoken bleibt jetzt, wie es ist (gemeldet, wenn seine Form nicht stimmt). Speichern behält bei einem genannten Feld, das Sie nicht ändern, den gespeicherten Wert, und die angezeigten Werte übernimmt nur der Knopf „Angezeigte Werte übernehmen“ mit gesetztem Haken. Token und Zugangsdaten erscheinen in keiner Meldung mit ihrem Wert, das Protokoll nennt keinen Wert. Gemeinsames Sicherungsmodul 1.3.0.
- **Statusmeldungen an SignalBot (Auftrag des Hausherrn 23.11.2026):** Im Reiter *Einstellungen* steht unter den Sprachansagen der neue Block „Meldungen an SignalBot“, ab Werk aus. Eingeschaltet schickt das Plugin dieselben Anlässe, die es ansagen kann – je Anlass eigener Haken, auch ohne eingerichtete Ansage – als Nachricht über MQTT an das Plugin SignalBot (Thema `haus/meldung/<ordner>`, nie retained; SignalBot ab 0.9.44 mit „Meldungen unter haus/meldung annehmen“ und diesem Ordner unter „Meldungen anderer Plugins annehmen von“). Dieselbe Meldung frühestens wieder nach der eingestellten Sperre (Vorgabe 60 Minuten), „wieder da“ nur nach einer gemeldeten Störung, höchstens 10 Nachrichten je Stunde, darüber eine Sammelzeile; die Nachtruhe stellt SignalBot. Ein Text, der wie ein Zugangsdatum aussieht, geht nicht hinaus. Der Knopf „Testmeldung senden“ prüft den Weg mit Quittung, die Zeile darunter nennt die letzte. Gemeinsames Modul `meldung.php`, Texte im Abschnitt `[SIGNALMELDUNG]`.

## Neu in 1.0.25

Übersetzungen in der Oberfläche; neue Funktionen gibt es nicht. Übernommen aus Pull Request #1, ergänzt um zwei Punkte.

- **Geändert – Reiter Test, Zeile „Letzte Ansage“:** Die Aktion steht jetzt als Wort in der Sprache der Oberfläche (etwa „Ansage“, „Radio-Lautstärke“, „Textbefehl“) statt als interne Kennung (`sprechen`, `radio_laut`, `textbefehl`). Eine Kennung ohne Eintrag in der Sprachdatei erscheint wie bisher roh.
- **Geändert – Reiter Test, Zeile „Ist die Konfiguration heil?“:** Zustand und Schritte stehen als Wörter da (etwa „beschädigt (nicht lesbar)“, „aus der Zweitschrift wiederhergestellt“) statt als Kennungen (`kaputt`, `aus_zweit`).
- **Geändert – Platzhalter der Gruppentabelle** (Reiter Echos und Ansagen) kommen aus den Sprachdateien; die englische Oberfläche zeigt `downstairs` und `kitchen,living_room` statt der deutschen Beispiele.
- **Geändert – Meldung, wenn die Hue-Probe nicht startet:** Eine Kennung im Grund wird als Satz gezeigt, neu ist der Satz für eine fehlende `bin/hue_dienst.sh`; ein Satz der Schale bleibt unverändert. Gemessen: Die Kennungen erreichen diese Meldung im Betrieb nicht – fehlt `hue_dienst.sh`, endet die Prüfung schon vorher. Die Änderung ist eine Absicherung.
- Im Englischen heißt die Aktion „Sperre“ jetzt „Lock“, wie in der übrigen englischen Oberfläche („Lock from Loxone“).
- Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4 (Wörter in Deutsch und Englisch, gerenderte Oberfläche) und in WSL unter PHP 8.3 (Meldung der Hue-Probe); jede Änderung einzeln zurückgebaut, jede ergab mindestens einen roten Fall, ausgenommen die Hue-Meldung (siehe oben). Am Gerät nicht gemessen.
- Gemeinsames Sprachmodul 1.5.0 (Entscheidung des Hausherrn 22.11.2026): Die Nachtruhe der Ansagen kann an Nicht-Schultagen (Samstag, Sonntag, Feiertage, Ferien) später enden. Neues Feld „Nachtruhe an Nicht-Schultagen bis“ bei „Wann gesprochen wird“, ab Werk leer: Dann gilt die Zeit, die im Plugin Ferien und Feiertage eingestellt ist (MQTT-Thema `haus/ansage/nachtruhe_frei_bis`); ohne sie endet die Nachtruhe wie an Schultagen. Ob heute ein Schultag ist, sagt `haus/kalender/heute/frei` (nur bei `haus/kalender/datum` = heute); ohne diese Aussage zählen nur Samstag und Sonntag. Dringende Ansagen übergehen die Nachtruhe wie bisher. Ohne Vorgabe und ohne eigene Zeit ändert sich nichts.
- Reiter Test: neue Zeile zum Ende der Nachtruhe an Nicht-Schultagen (Quelle der Zeit, Art des heutigen Tages).

## Neu in 1.0.24

Eine Fehlerbehebung und zwei Ergänzungen zum Abgleich der Geräteliste; die Ergänzungen sind ab Werk aus.

- **Behoben – Ansage abgelehnt, obwohl der Echo wieder lief:** Der Takt holt die Geräteliste alle 6 Stunden. War ein Echo beim Abgleich ohne Strom, galt er bis zum nächsten Abgleich als offline, und eine Ansage an ihn wurde mit `GRUND=GERAETE_OFFLINE` abgelehnt – am Gerät gemessen am 22.11.2026; nach einem Abgleich von Hand ging dieselbe Ansage durch. Jetzt gleicht das Plugin die Liste einmal neu ab, wenn ein Befehl nur deshalb abgelehnt würde, weil kein Ziel laut gespeicherter Liste online ist, und entscheidet danach. Das gilt für Ansagen, Ankündigungen, Lautstärke, Routinen, Textbefehle, die Musik-Probe und Radio je Zone, über HTTP, MQTT und die Knöpfe der Oberfläche. Gebremst: höchstens alle 5 Minuten, gezählt ab dem letzten Abgleich (auch dem des Takts); unter derselben Sperre wie jeder Zugriff auf Amazon; nur die Geräteliste, ohne Lautstärken; Zeitgrenze 5 s – um so viel kann die Antwort dann länger dauern. Misslingt der Abruf, bleibt die gespeicherte Liste, und die Ablehnung lautet wie bisher. Ist nur ein Teil der Ziele laut Liste offline (etwa in einer Gruppe), gleicht das Plugin ebenfalls neu ab, mit derselben Bremse; ist ein Ziel danach noch offline, geht der Befehl an die übrigen. Ab Werk an, weil es eine Fehlerbehebung ist; der Haken „Geräteliste neu abgleichen, bevor ein Befehl an einen Echo abgelehnt wird, der als offline gilt“ im Reiter **Echos und Ansagen** (Abschnitt Geräteliste abgleichen) schaltet es ab. Das Protokoll nennt jeden Neuabgleich (`Geraete: Neuabgleich (offline vor sprechen) gelungen - …`), der Reiter **Test** den letzten mit Auslöser, Ergebnis und der Zahl der Echos online vorher und nachher.
- **Neu – feste Abgleichzeiten** (ab Werk leer): Im selben Abschnitt Uhrzeiten `HH:MM`, getrennt durch Komma, höchstens 12. Ein neuer Minutentakt (`cron/cron.01min`, `bin/ax_minute.php`) gleicht die Liste zu jeder dieser Zeiten einmal ab, einmal je Zeit und Tag, auch nach einem Neustart; war der LoxBerry zu der Zeit aus, wird bis 15 Minuten danach nachgeholt. Eine ungültige Zeit (etwa `6:47` oder doppelt) wird beanstandet, nicht umgeschrieben. Ohne Zeiten fragt der Minutentakt Amazon nie und schreibt nichts. Der Reiter Test zeigt, welche Zeiten heute gelaufen sind, und meldet, wenn der Minutentakt nicht eingerichtet ist.
- **Neu – Abgleich aus Loxone:** `?aktion=geraete_holen&token=<Aktionstoken>` (nur mit dem Aktionstoken) gleicht die Geräteliste ab und antwortet `GERAETE_HOLEN;OK=1;GERAETE=<Zahl>;ONLINE=<Zahl>`; höchstens alle 5 Minuten, ein früherer Aufruf bekommt 429 `GRUND=GEBREMST;WARTE=<Sekunden>`. Über MQTT dasselbe mit `alexang/befehl/geraete_holen` und dem Wert `1` (Haken „Befehle über MQTT annehmen“; der Befehl greift nicht ein, der zweite Haken ist nicht nötig). Der Reiter **Einbindung in Loxone** zeigt die vollständige Adresse zum Abschreiben.
- Der Knopf „Geräteliste neu holen“ im Reiter Geräte zählt im Reiter Test mit und bleibt ungebremst.
- **Geändert – leere oder fremde Geräteliste:** Meldet Amazon kein einziges Gerät oder keines der bekannten (gespeicherte Liste; ohne sie die Namenszuordnung, die ein Update übersteht), ersetzt die Antwort die gespeicherte Liste nicht mehr und führt nicht alle Geräte als verschwunden (`GRUND=AMAZON_LEER` bzw. `AMAZON_FREMD`). Das gilt für den Takt, die festen Zeiten, den Neuabgleich, `aktion=geraete_holen` und den Knopf. Protokoll und Reiter Test melden es einmal; ist die neue Liste richtig (etwa nach dem Tausch aller Echos), lässt sie sich im Reiter Geräte mit einem eigenen Haken bewusst übernehmen.
- Die Vorlage „Alexa NG Aktionen“ hat den Befehl „Alexa Geräteliste abgleichen“ (Aktionstoken), die MQTT-Vorlage „Alexa NG Geräteliste abgleichen (MQTT)“.
- Die erledigten festen Abgleichzeiten stehen neben dem Datenordner (`data/plugins/<ordner>.abgleichzeiten.json`), den ein Update nicht abräumt; eine Zeit läuft so auch nach einem Update in den 15 Minuten danach nicht doppelt. Die Deinstallation entfernt die Datei.
- **Geändert – Laufzeitdaten überstehen ein Update:** Bis 1.0.23 räumte jedes Update den Datenordner ab; danach fehlten unter anderem die Geräteliste, die Amazon-Sitzung, der Stand des Takts, die Bremse und die Absenderübersicht, bis der Takt sie neu aufbaute (am Gerät gesehen: Update um 04:29, Geräteliste um 04:35 ohne Vorgänger neu geholt). Jetzt sichert `preupgrade.sh` den ganzen Datenordner über den gemeinsamen Baustein `upgrade_daten.sh`, und `postinstall.sh` spielt ihn zurück, ohne eine Datei der neuen Installation zu überschreiben. Nicht mitgenommen werden die Sperrdateien, der Ordner der Befehlsbrücke, die Optionsdateien mit dem Broker-Kennwort sowie Merker und Ordner des Hue-Containers, den das Update ohnehin entfernt; alles davon legt das Plugin selbst neu an. Eine Erstinstallation läuft wie bisher; eine liegengebliebene Sicherung eines abgebrochenen Updates wird nicht eingespielt und gemeldet, die Deinstallation räumt sie ab. Nachgestellt in WSL (fünf Fälle, Erwartung vorher festgeschrieben); am Gerät nicht gemessen.
- Gemessen auf dem Arbeitsrechner mit einer Amazon-Attrappe unter PHP 7.4 und 8.4 (Eichung in beide Richtungen, Belege unter `Pruefung-Alexa-NG-1.0.24/`); am Gerät nicht gemessen.

## Neu in 1.0.23

Neue Funktionen gibt es nicht. Die Punkte stammen aus dem Test am Echo Dot Max vom 21.11.2026 und aus dem Auftrag, den Reiter Einstellungen aufzuteilen.

- **Geändert – Reiter Einstellungen aufgeteilt:** Die Felder stehen jetzt in drei eigenen Reitern: **Echos und Ansagen** (Plugin aktiv, Standardgerät, Gruppen, Bremse, Ruhezeit, Ankündigen, Ansagetexte im Protokoll, Sperre aus Loxone samt Haus-Schalter und Sperre für Alexa → Loxone), **Befehle und Musik** (Routinen, Textbefehle, Musik-Probe, Senderliste, Radio je Zone) und **Hue** (Hue-Probe, Lampen für Alexa, Benennung, Knopf Geräte suchen). Im Reiter **Einstellungen** bleiben Sprech- und Aktionstoken, die Sprachansagen des Plugins und Einstellungen sichern und zurückspielen – dort suchen andere Plugins das Sprechtoken. Die drei neuen Reiter sind ein Formular: jeder Knopf „Speichern“ speichert alle Felder wie bisher und kehrt in seinen Reiter zurück; wird ein Feld beanstandet, öffnet sich der Reiter, in dem es steht, und das Feld ist markiert. Gemessen auf dem Arbeitsrechner mit dem Wirkungstest (jedes Formular unverändert abgeschickt, Konfiguration gleich) und einer Probe am Webserver unter PHP 7.4 und 8.4; am Gerät nicht gemessen.
- **Berichtigt – Hilfe zur Sperre für Alexa → Loxone:** Was der Echo beim Hue-Fehler 901 sagt, ist jetzt gemessen (Echo Dot Max, 21.11.2026): „Ich konnte das Testlicht nicht einschalten …“ – mit dem Namen der Lampe. Drei Befehle wurden abgewiesen, über MQTT ging nichts.
- **Berichtigt – Gerätesuche in der Alexa-App:** Oberfläche, Hilfe und README beschreiben den gemessenen Weg „Gerät hinzufügen“ → „Sonstiges“; eine Kategorie „Andere“ gibt es in der aktuellen App nicht mehr. Nicht „Philips Hue“ wählen – dann sucht die App eine echte Bridge. Per Sprache fragte Alexa nur „Welche Art von Gerät suchst du?“ zurück und kam nicht weiter. Über die App fand der Echo Dot Max beide Lampen der Liste (72 Suchen, je Lampe 6 Abfragen); Schalten und Dimmen kamen am Broker an.
- **Behoben – Länge im Protokoll:** Die Protokollzeile eines Textbefehls nannte die Länge 0 (am Gerät gemessen). Sie nennt jetzt die Zahl der Zeichen des gesendeten Satzes aus der Freigabeliste, den Satz selbst nie, auch nicht mit dem Haken „Ansagetexte protokollieren“. Eine Ansage, die vor dem Senden endet (gesperrt, Ruhezeit, ohne Anmeldung, Bremse), steht jetzt ebenfalls mit der Länge ihres Textes statt 0 im Protokoll; Routinen, Lautstärke, Musik und Radio senden keinen Satz und bleiben bei 0. Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4.
- **Geändert – Hinweis, wo der Name eines verschwundenen Geräts noch steht:** Alexa NG liest dafür jetzt die Sprachausgabe aller anderen installierten Plugins (Liste aus `data/system/plugindatabase.json`, je Plugin jede Konfigurationsdatei `config/plugins/<ordner>/*.json` mit einem Block `tts`), nicht nur die fünf fest eingetragenen; ohne lesbare Liste gelten die fünf wie bisher. Gelesen wird nur, geschrieben nichts; eine Datei, die sich nicht lesen lässt, nennt der Hinweis mit dem Titel des Plugins. Gemessen an einer nachgebildeten Plugin-Liste unter PHP 7.4 und 8.4, eine gesperrte Datei unter WSL (PHP 8.3); am Gerät nicht gemessen.
- **Berichtigt – MQTT-Gateway Fassung 2:** Reiter Einbindung in Loxone und Hilfe sagen jetzt, dass ohne die Haken der Hakenliste kein Wert den Miniserver erreicht, auch wenn der Broker ihn zeigt. Am 21.11.2026 waren am Gerät alle 11 Datenpunkte nicht angehakt; die Prüfzeile im Reiter Test meldete das richtig.
- Die Kopfzeile zeigt jetzt die installierte Fassung, einheitlich in allen Plugins.

## Neu in 1.0.22

Die neue Funktion ist ab Werk aus; wer nichts einschaltet, merkt nur den neuen Haken im Reiter Einstellungen. Die übrigen Punkte beheben Befunde eines fremden Prüfers; wo nur gehärtet wurde, steht es dabei.

- **Neu – Haus-Schalter `haus/ansage/ruhe` auch als Sperre für eingehende Ansagen** (Reiter Einstellungen, Abschnitt Sperre aus Loxone, eigener Haken, ab Werk aus). Den Schalter „Ansagen aus“ setzt Loxone für das ganze Haus (retained, `1` = Ansagen aus, `0` = frei). Bisher achtete Alexa NG ihn nur für die eigenen Ansagen über das gemeinsame Sprachmodul. Mit dem Haken hält es auch Ansagen und Ankündigungen an, die hereinkommen – über HTTP, von anderen Plugins und über MQTT (Befehlsbrücke) –, solange der Schalter auf `1` steht: Antwort `409 OK=0;UEBERSPRUNGEN=1;GRUND=HAUS_RUHE`, eine Zeile im Protokoll; über die Befehlsbrücke bleibt die Quittung wie bei der Sperre aus Loxone. Anders als bei der Sperre aus Loxone gilt das auch mit `dringend=1` – wie bei allen Plugins mit dem Sprachmodul, die bei `1` auch Dringendes nicht sprechen; nur die Testansage im Reiter Test geht durch. Lautstärke, Routinen, Textbefehle, Musik und Radio gelten weiter. Gelesen wird der Schalter auf demselben Weg wie im Sprachmodul, bei jeder Ansage in einer kurzen Sitzung am Broker des LoxBerry (höchstens 2 s). Gibt er keine Aussage (Broker nicht erreichbar, nie gesetzt, `-`), wird gesprochen, nicht gesperrt; das Protokoll sagt es höchstens einmal je Stunde, und der Reiter Test zeigt es gelb. Der Haken ist unabhängig von „Sperre aus Loxone annehmen“ und reist in der Sicherung mit. Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4 gegen eine Nachbildung des Brokers: Schalter `1` hielt Ansagen und Ankündigungen über HTTP und MQTT an, `0`, kein Wert, `-` und ein nicht erreichbarer Broker ließen sie durch, ebenso die Testansage und den Haken aus; `dringend=1` hielt der Schalter `1` an; die Lautstärke blieb unberührt. Ohne diese Änderung kam in denselben Fällen nie `GRUND=HAUS_RUHE`. Am Gerät und mit dem echten Broker nicht gemessen.
- **Behoben – Einstellungen zurückspielen zieht MQTT nach wie das Speichern im Reiter MQTT.** Wechselte mit der Sicherung das Themen-Präfix oder ging MQTT aus, blieben bis 1.0.21 die zurückbehaltenen Themen unter dem bisherigen Präfix beim Broker stehen, und die Befehlsbrücke folgte erst dem Wächter im Takt. Jetzt geschieht an einer Stelle dasselbe wie beim Speichern: unter dem bisherigen Präfix abräumen, die Abo-Datei nachführen und die Befehlsbrücke sofort schalten; die Meldung sagt, was geschah. Das Speichern im Reiter MQTT verhält sich unverändert (Hinweise, Aufrufe an den Broker und Protokollzeilen vorher und nachher gleich). Gemessen in WSL (PHP 8.3) mit Attrappen für `mosquitto_sub`/`mosquitto_pub`.
- **Behoben – Sicherung und Vorlagen werden nicht zwischengespeichert:** Der Download der Sicherung und der Loxone-Vorlagen trägt `Cache-Control: no-store` (die Sicherung trägt beide Token, die Vorlage „Aktionen“ das Aktionstoken).
- **Behoben – lange Listen kehren nach einer Beanstandung zurück:** Wurde beim Speichern der Einstellungen ein Feld abgewiesen, fielen bis 1.0.21 Eingaben über 2100 Byte weg – darunter eine gültige Freigabeliste für Textbefehle oder eine gültige Senderliste. Die Grenze dieser beiden Felder folgt jetzt aus ihrer Wertprüfung; alle anderen bleiben bei 2100 Byte.
- **Behoben – Selbsttest zählt keine Amazon-Gruppen:** `aktion=selftest` meldet in `ONLINE` nur Echos, wie Status und MQTT; bis 1.0.21 zählte eine Gruppe, die online war, mit.
- **Behoben – Hinweis beim Austragen eines Geräts:** Der Hinweis, wo ein Name noch steht, liest bei den Nachbar-Plugins jetzt auch die weiteren Ziele des Sprachmoduls (`tts.ziele` mit der Art Alexa-NG); ein Ziel ohne Gerät zählt als Standardgerät, ein ausgeschaltetes nicht.
- **Behoben – Text zu `EIN_GERAET`:** „eine Routine oder ein Textbefehl braucht genau ein Gerät“.
- **Behoben – Vorlage „Rückmeldung“ der Lampen ohne Taster/Szene:** Eine Lampe der Art Taster/Szene hat keine Rückmeldung; die Vorlage trug für sie bis 1.0.21 trotzdem Befehle. Jetzt wie die Vorlage „Alexa NG MQTT-Befehle“.
- **Behoben – Hue-Wächter im Takt nach derselben Regel für die Upgrade-Marke:** Beide Wächter der Hue-Probe fragten nur, ob die Marke liegt. Eine Marke, die ein abgebrochenes Update liegen ließ, hielt sie für immer aus, während Takt und Befehlsbrücke sie nach einer Stunde nicht mehr gelten ließen. Jetzt gilt für alle dieselbe Regel (Unixzeit, nicht in der Zukunft, jünger als 3600 s).
- **Behoben – Text der Befehlsbrücke:** Die Begründung der Sperrzeit nennt den Werkswert der Wiederholbremse aus den Vorgaben (5 s) statt fest 30 s.
- **Härtung, kein Fehler im Betrieb gemessen – `bin/hue_dienst.sh` nach der Bauart der Befehlsbrücke:** `stop` legt nichts mehr an (auch nicht als root bei der Deinstallation); `start` fragt root und Upgrade-Marke vor jedem Anlegen; liefert die Uhr keine Zahl, gilt die Marke; `hue_start.log` wird über 256 kB auf die letzten 300 Zeilen gekappt; geerbte Deskriptoren über 2 werden beim Start geschlossen (das Skript läuft dafür einmal unter bash neu; ohne bash schließt es die Nummern 3 bis 9). Gemessen in WSL unter dash und bash.
- **Härtung, kein Fehler im Betrieb gemessen – Sperre des Takts:** `takt.lock` wird mit close-on-exec geöffnet, und der Start eines Hue-Vorgangs schließt vorher die geerbten Deskriptoren. Gemessen in WSL: Bis 1.0.21 erbte die vom Takt gestartete Hue-Probe die Sperre. Den nächsten Takt hielt das nicht auf, weil der Takt die Sperre am Ende ausdrücklich freigibt; nur ein Takt, der mitten im Lauf abbricht, hätte sie bei dem noch laufenden Kind gelassen.
- **README:** Die Plugins, die die Ausgabeart Alexa-NG über das gemeinsame Sprachmodul tragen, sind im Abschnitt „Aus anderen Plugins“ nachgetragen.

## Neu in 1.0.21

Die neue Funktion ist ab Werk aus; wer nichts einschaltet, merkt nur den neuen Haken im Reiter MQTT.

- **Neu – Textbefehle auch über MQTT** (Thema `alexang/befehl/textbefehl`, Nutzlast der Name eines Eintrags der Freigabeliste, ab Werk aus). Derselbe Textbefehl wie über HTTP (`aktion=textbefehl`), über die gemeinsame Befehlsbrücke. Er wirkt nur mit allen Haken: „Befehle über MQTT annehmen“ und „Echos über MQTT steuern“ wie bei den übrigen Befehlen, dazu der neue dritte Haken „Textbefehl per MQTT erlauben“ (Reiter MQTT, Bauart „Routine per MQTT erlauben“, bei jedem Befehl frisch gelesen) und „Textbefehle aus Loxone annehmen“ im Reiter Einstellungen. Die Brücke nimmt nur einen Namen aus Kleinbuchstaben, Ziffern und `_` an, höchstens 40 Byte, nie einen Satz; es gilt das Standardgerät, und gleiche Namen sperrt sie 10 s lang wie bei der Routine. Jede Nachricht bekommt eine Quittung, etwa `abgelehnt: TEXTBEFEHL_MQTT_AUS`. Die Vorlage „Alexa NG MQTT-Befehle“ (Reiter Einbindung in Loxone) trägt mit dem Haken „Textbefehle aus Loxone annehmen“ je Eintrag der Freigabeliste einen Befehl „Alexa NG Textbefehl <name> (MQTT)“, ohne Token. Ein Aktionstoken verlangt der MQTT-Weg nicht; an seine Stelle treten die Anmeldung am Broker und die Haken, wie bei allen Befehlen über die Brücke. Gemessen auf dem Arbeitsrechner (WSL mit PHP 8.3, Windows mit PHP 7.4 und 8.4) am Rechenkern der Brücke mit 14 Fällen (jeder Haken einzeln aus, unbekannter Name, eingeschleuster Satz, eingeschleuster Befehl, Zeilenumbruch, zu lang, leer, zurückbehalten, Unterthema, ohne Amazon-Anmeldung, Wiederholung) und die Fassung 1.0.20 zur Gegenprobe; ein angenommener Textbefehl am eigenen Echo ist nicht gemessen.
- **Neu – Textbefehl an einen bestimmten Echo über MQTT** (Thema `alexang/befehl/<echo>/textbefehl`, ab Werk aus). Das Gerät steht im Thema wie bei `alexang/befehl/<echo>/sprechen` – derselbe Name, wie ihn der Reiter Geräte zeigt. Sonst gilt alles wie beim Thema ohne Gerät: dieselben vier Haken, dieselbe Freigabeliste, nur ein Name, nie ein Satz, höchstens 40 Byte, Sperrzeit 10 s je Thema. Ein Textbefehl geht an genau ein Gerät: `alle` lehnt das Plugin mit `EIN_GERAET` ab, ein unbekannter Name mit `GERAET_UNBEKANNT`, das Wort `gruppe` ist als Gerät nicht möglich. Die Vorlage „Alexa NG MQTT-Befehle“ trägt mit dem Haken „Textbefehle aus Loxone annehmen“ je freigegebenem Textbefehl zusätzlich einen Befehl je Echo („Alexa NG Textbefehl <name> <echo> (MQTT)“), ohne Token. Gemessen auf dem Arbeitsrechner (WSL mit PHP 8.3, Windows mit PHP 7.4 und 8.4) am Rechenkern der Brücke mit 23 Fällen, darunter jeder Haken einzeln aus, eingeschleuster Satz und Befehl, das Gerät `gruppe`, ein Gerät in Großbuchstaben (die Brücke verwirft das Thema ohne Quittung), mit nachgebildeter Anmeldung und Geräteliste ein unbekanntes Gerät, `alle` und ein bekanntes Gerät bis zur Stundengrenze – ohne Verbindung zu Amazon –, dazu die bestehenden Themen `textbefehl` und `<echo>/sprechen` unverändert, und die Fassung ohne diese Änderung zur Gegenprobe. Ein angenommener Textbefehl an einem bestimmten Echo ist nicht gemessen.
- **Geändert – Prüfzeile „Ist die Systemuhr synchron?“ über das gemeinsame Uhrmodul:** Die Zeile aus 1.0.20 kommt jetzt aus dem gemeinsamen Modul, das alle Plugins mit Anmeldung bei einer Cloud tragen. Die Ablage `data/uhr.json` bleibt; eine Ablage aus 1.0.20 wird weiter gelesen. Die Kopfzeile Date gilt nur noch in der genormten Form (am 19.11.2026 an vier Adressen von Amazon gemessen: Amazon schickt diese Form). Neu: eine Messung, deren Zeit in der Zukunft liegt, ist ein gelber Hinweis; eine unlesbare Ablage hat einen eigenen Satz; das Zeichen der Zeile ist in allen Plugins gleich. Der Satz über das Forum entfällt, sechs Sprachtexte aus [TEST] sind durch den Abschnitt [UHR] ersetzt. Gemessen auf dem Arbeitsrechner: Selbsttest des Moduls unter PHP 7.4, 8.4 und 8.5 und mit Python, Kreuzprobe PHP/Python, Syntax aller geänderten Dateien; die Messung gegen die echte Cloud und am Gerät ist nicht gemessen.

## Neu in 1.0.20

Alle neuen Funktionen sind ab Werk aus; wer nichts einschaltet, merkt nur die neuen Hilfetexte und die neue Prüfzeile im Reiter Test.

- **Neu – Sperre gilt auch für Alexa → Loxone** (Reiter Einstellungen, Abschnitt Sperre aus Loxone, eigener Haken, ab Werk aus). Bis 1.0.19 hielt die Sperre aus Loxone nur Ansagen und Ankündigungen an; Schaltbefehle eines Echos an die Lampen für Alexa gingen immer durch. Mit dem Haken bekommt der Echo bei gesetzter Sperre den Hue-Fehler 901 – dieselbe Antwort wie bei der Minutenbremse –, an MQTT geht nichts, das Protokoll nennt jeden abgewiesenen Befehl, und der Reiter Test zählt sie. Das gilt auch für die Probe-Lampe. Der Haken wirkt nur zusammen mit „Sperre aus Loxone annehmen“. Hat Loxone noch keinen Wert gesetzt, gilt „offen“, und der Reiter Test zeigt eine gelbe Zeile. Der Container der eigenen Netzadresse sieht nur seinen Ordner `data/plugins/alexang/hue`; das Plugin legt dort deshalb eine Kopie des Zustands ab (`loxsperre.json`), bei jedem Setzen der Sperre und mit jeder Container-Konfiguration. Was der Echo beim Fehler 901 sagt, war bis 1.0.22 nicht gemessen; gemessen am 21.11.2026, siehe „Neu in 1.0.23“. Gemessen auf dem Arbeitsrechner an der Nachbildung im Container-Betrieb (WSL, PHP 8.3) mit einer Broker-Attrappe: gesperrt bekamen Licht, Dimmer und Probe-Lampe den Fehler 901, und beim Broker kam nichts an; offen, ohne gesetzten Wert und ohne den Haken schaltete sie wie bisher. Die Fassung 1.0.19 schaltete in denselben Fällen durch. Die Bibliothek ist unter PHP 7.4 und 8.4 geprüft; am Gerät nicht gemessen.
- **Neu – Haken „aktiv“ je Lampe.** Eine Lampe ohne den Haken bleibt in der Liste, die Nachbildung zeigt sie dem Echo aber nicht und nimmt keine Befehle für sie an. Lampen aus einer früheren Fassung gelten als aktiv, sie verhalten sich also wie bisher; eine Sicherung einer früheren Fassung bringt ihre Lampen aktiv zurück.
- **Neu – Textbefehle** (`aktion=textbefehl&token=<Aktionstoken>&name=<Name>[&geraet=…]`, ab Werk aus). Alexa führt einen Satz aus, als wäre er am Echo gesprochen. Der Endpunkt nimmt nie einen freien Satz an, nur den Namen eines Eintrags der Freigabeliste im Reiter Einstellungen (je Zeile `name = Satz`, höchstens 20, je Satz höchstens 200 Zeichen), und nur mit dem Aktionstoken; ein mitgeschickter Parameter `text` wird abgewiesen. Mit dem Haken stehen die Einträge auch in der Vorlage „Alexa NG Aktionen“. Wie bei Routinen gelten die Sperre aus Loxone und die Ruhezeit nicht. Der Befehl hat den Aufbau aus dem Plugin Alexa2Lox (`Alexa.TextCommand`); am eigenen Echo nicht gemessen.
- **Neu – Knopf „Geräte suchen“** im Reiter Test (Haken im Reiter Einstellungen, ab Werk aus): Alexa sucht über die Amazon-Anmeldung des Plugins nach neuen Geräten. Die Adresse stammt aus fremdem Code und ist am eigenen Konto nicht gemessen; ob danach ein Echo im Heimnetz sucht, zeigt der Reiter Test an der Zahl der Suchen. **„In Alexa löschen“ gibt es nicht:** Am 18.11.2026 hat das Plugin die Geräteliste über seinen Zugang nur gelesen. `GET /api/phoenix` antwortete mit HTTP 299 und leerem Inhalt, die Liste der Smart-Home-Geräte unter `/api/behaviors/entities` nannte 13 Geräte, aber keine Lampe dieser Nachbildung. Ohne sichere Erkennung der eigenen Lampen könnte ein Löschen fremde Geräte treffen; Lampen löschen Sie weiter in der Alexa-App.
- **Neu – Knopf „Hue-Nachbildung neu starten“** im Reiter Test, mit Rückfrage. Nachgesehen wird die Startzeit vorher und nachher: beim Container die Startzeit laut Docker, beim Dienst auf dem LoxBerry die Startzeit im Messstand. Im aLoxBerry-Faden half ein Neustart, als Alexa ein Gerät plötzlich „nicht unterstützt“ nannte.
- **Neu – Prüfzeile „Ist die Systemuhr synchron?“** im Reiter Test, nur ein Hinweis. Verglichen wird mit der Kopfzeile `Date` der letzten Antwort von Amazon; ab 30 s Abweichung wird die Zeile gelb. `timedatectl` steht nur dabei: Am Gerät des Hausherrn meldete es am 18.11.2026 `NTPSynchronized=no`, während die Uhr auf eine Sekunde mit Amazon übereinstimmte (DietPi gleicht die Uhr selbst ab). Ob eine falsche Uhr die Amazon-Anmeldung bricht, ist nicht gemessen.
- **Behoben – Taster/Szene im Container:** Bei eigener Netzadresse (Container) machte eine Lampe der Art Taster/Szene die ganze Konfiguration des Containers ungültig – die Prüfung im Container kannte die Art nicht, die es seit 1.0.6 gibt. Die Nachbildung endete dann mit dem Grund `HUE_KONFIG`. Gemessen auf dem Arbeitsrechner (WSL, PHP 8.3): Mit einer Taster-Lampe startete die Nachbildung von 1.0.19 nicht („hue_container.json fehlt oder ist ungueltig“), die von 1.0.20 startete und zeigte die Taster-Lampe als Steckdose. Am Gerät nicht gemessen, dort steht keine Taster-Lampe.
- **Hilfe:** neue Abschnitte „Benennung und Gerätesuche“, „Was Alexa NG lokal kann – und was nicht“ (mit den Messungen am Echo vom 18.11.2026) und „Rezept: Loxone und Alexa-Routinen“ im Reiter Einstellungen und in der Hilfe; ein Warnsatz beim Haken „bewusst freigeben“: Es wird kein Sicherheitscode abgefragt. Siehe auch „Was Alexa NG lokal kann – und was nicht“ weiter unten.

### Am Echo gemessen am 18.11.2026 (Echo ohne Alexa+, Alexa NG 1.0.16, Protokoll am Gerät mitgelesen)

- „Alexa, Licht aus“ im Raum: angekommen ist nur die Lampe der Art Licht (`ein=0`); ob die Lampe der Art Dimmer in derselben Gruppe lag, ist nicht sicher.
- Am Dimmer: „schalte … ein“ ergab `ein=1`, „stelle … auf 50 Prozent“ ergab `ein=1 helligkeit=50`. „Öffne …“, „schließe …“, „fahre … hoch“, „stelle … auf 21 Grad“ und „erhöhe … um 10 Prozent“ beantwortete Alexa mit „Ich weiß nicht, wie ich dir dabei helfen kann“; im Protokoll kam nichts an.
- „Ist … an?“ beantwortete Alexa; „Wie hell ist …?“ mit „Das wird noch nicht unterstützt“.
- Auslöser für Routinen in der Alexa-App: Stimme, Zeitplan, Smart Home, Geräuscherkennung, Wecker, Echo Button – kein „Anwesenheit“ oder „Personen erkannt“. Ob eine Lampe dieser Nachbildung als Auslöser „Smart Home“ angeboten wird, ist nicht gemessen.
- Folge: kein Behelf für Jalousien als Dimmer (Entscheidung E5 nach dieser Messung).

## Neu in 1.0.19

- **Behoben – Takt lief während des Updates:** Während einer Aktualisierung ruht jetzt der Fünf-Minuten-Takt. Bis 1.0.18 lief er in der Lücke zwischen dem Löschen der alten Fassung und `postinstall.sh` und legte den Datenordner mit `takt.json`, `befehle/` samt Optionsdateien und Sperrdatei neu an. Ist die Marke eine Stunde oder älter, liegt sie in der Zukunft oder enthält sie keine Unixzeit, gilt sie nicht, damit eine abgebrochene Aktualisierung den Takt nicht dauerhaft stilllegt. Alle Plugins dieser Reihe fragen die Marke mit demselben Block ab. Es wirkt schon beim Update auf diese Fassung, denn der Installer legt die Takte der neuen Fassung vor der Lücke an, und das `preupgrade.sh` der neuen Fassung legt die Marke an. Gemessen in einer Nachstellung des Update-Ablaufs auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Geändert – Befehlsbrücke 1.0.3:** Während einer Aktualisierung legen Wächter und Start der Befehlsbrücke nichts mehr an. Bis 1.0.2 entstanden in der Lücke `befehle/`, die Optionsdateien und die Sperrdatei, bevor die Marke den Start abwies. Gemessen in einer Nachstellung auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Geändert – Prüfung der Sprachausgabe über das gemeinsame Sprachmodul 1.4.4:** Die Einstellungen der Sprachausgabe in der Konfiguration prüft jetzt das gemeinsame Modul. Unbekannte Einträge werden wie bisher verworfen und genannt. Ist die Einstellung der Sprachausgabe ungültig, bleibt die Sprachausgabe jetzt aus; bis 1.0.18 galt dann die Vorgabe. Der Hinweis oben auf der Seite nennt verworfene und jeden ungültigen Eintrag mit den gemeinsamen Sätzen des Moduls, das Protokoll nennt die Lage einmal je Änderung. Ein Sprachtext, den nur die frühere eigene Prüfung brauchte, ist entfallen. Gemessen mit Handproben auf dem Arbeitsrechner unter PHP 7.4 und 8.4 (gültiger Block, unbekannter Eintrag, ungültiger Wert, beides, ohne Block); am Gerät nicht gemessen.

## Neu in 1.0.18

- **Verhalten geändert – unbekannter Eintrag im Block der Sprachausgabe:** Steht in den gespeicherten Einstellungen im Block `tts` ein Eintrag, den diese Fassung nicht kennt (etwa aus einer Bearbeitung von Hand), wird nur dieser Eintrag verworfen und mit seinem Namen gemeldet, nie mit seinem Wert. Die übrigen Einstellungen der Sprachausgabe gelten weiter, und die hinterlegten Sprechtoken der Ziele bleiben erhalten, auch beim Zurückspielen einer Sicherung. Bis 1.0.17 wurde in diesem Fall der ganze Block abgewiesen: Es galt die Werkseinstellung der Sprachausgabe, und nach dem Zurückspielen waren die Sprechtoken leer. Beim nächsten Speichern fällt der unbekannte Eintrag aus der Datei weg.
- Ein ungültiger Wert eines bekannten Eintrags weist den Block weiterhin als Ganzes ab, wie bisher.
- **Meldung beim Zurückspielen genauer:** Steht in einer Sicherungsdatei im Block `tts` ein bekannter Eintrag mit ungültigem Wert, wird die ganze Datei wie bisher abgewiesen, und die Einstellungen bleiben unverändert. Die Meldung nennt jetzt den Eintrag und den Grund (etwa „tts.volume: nicht zwischen 1 und 100“); bisher stand dort nur „ANSAGE“. Die Prüfung auf unbekannte Einträge steht in einer Funktion, die in sieben Plugins des Hauses wortgleich ist; an ihrem Verhalten ändert sich nichts. Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4 an einer nachgestellten Konfiguration und Sicherung; am Gerät nicht gemessen.
- Gemessen auf dem Arbeitsrechner unter PHP 7.4 und 8.4 an einer nachgestellten Konfiguration; am Gerät nicht gemessen.
- **Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.11 statt 1.2.9:** Neu in 1.2.10 ist, dass ein leerer Wert auch in einem Teil der Sicherung, der nur aus einem einzelnen Wert besteht (etwa einem Zugangsschlüssel in einer eigenen Datei), einen gesetzten Wert nicht mehr überschreibt; er bleibt stehen und wird in der Meldung genannt. Dieses Plugin führt keinen solchen Teil; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4 (3 Vorfassungen zurückgespielt). Am Gerät nicht gemessen.
- **Sicherungsmodul 1.2.11:** Wandelt ein Plugin beim Zurückspielen eine Sicherung aus einer Textdatei um, sagt die Meldung das jetzt mit einem gemeinsamen Satz, und Mängel darin werden in allen Plugins mit denselben Bezeichnungen genannt. Dieses Plugin wandelt keine Textdateien um; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4. Am Gerät nicht gemessen.

## Neu in 1.0.17

- **Verhalten geändert – Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.9 statt 1.2.2:**
  - Eine Sicherungsdatei, die ein Editor mit einer unsichtbaren Markierung am Anfang (UTF-8-BOM) gespeichert hat, wird jetzt gelesen wie ohne sie. Bis 1.0.16 wurde sie als nicht lesbare Sicherung abgewiesen.
  - Einträge der geltenden Einstellungen, die diese Fassung nicht kennt (etwa aus einer Bearbeitung von Hand), fallen beim Zurückspielen weiter weg, werden jetzt aber mit ihrem Namen genannt, nie mit ihrem Wert. Bis 1.0.16 fielen sie still weg.
  - Jede unbekannte Einstellung wird in der Meldung genau einmal genannt.
  - Die übrigen Neuerungen der Modulfassungen bis 1.2.9 betreffen Fähigkeiten, die dieses Plugin nicht nutzt; an ihm ändert sich dadurch nichts.
- **Knopf „Dokumentation“:** `plugin.cfg` nennt jetzt `WEBSITE=` mit diesem Repository; LoxBerry übernimmt die Adresse bei der Installation und zeigt sie in der Plugin-Verwaltung als Knopf.
- Sicherungen der früheren Fassungen werden weiter angenommen wie bisher; gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, der über einen Webserver die echten Knöpfe drückt und 3 Vorfassungen zurückspielt. Am Gerät nicht gemessen.

## Neu in 1.0.16

- **Verhalten geändert – Einstellungen sichern und zurückspielen nach der gemeinsamen Vorlage:** Die Knöpfe „Einstellungen sichern“ und „Einstellungen zurückspielen“ arbeiten jetzt mit demselben Sicherungsmodul wie die übrigen Plugins dieser Reihe. Für den Anwender ändert sich:
  - Die Sicherungsdatei trägt im Kopf wie bisher das Kennzeichen des Plugins (`_plugin`, `alexang`) und neu die Fassung (`_fassung`). Eine Datei eines anderen Plugins und eine Datei ohne Kennzeichen werden als Ganzes abgewiesen; es ändert sich dann nichts. Sicherungen dieses Plugins tragen das Kennzeichen seit 0.9.0 und werden weiter angenommen.
  - Eine Einstellung, die diese Fassung nicht kennt, wird nicht übernommen und mit ihrem Namen gemeldet, nie mit ihrem Wert – oben in der Datei und in den Blöcken (Sprachansagen, Ansageregeln, Haken, Amazon-Anmeldung) und in den Listen (Gruppen, Lampen, Sender, Radiozonen). Die übrigen Einstellungen werden zurückgespielt. Bis 1.0.15 wies ein unbekannter Name die ganze Datei ab.
  - Ein leerer Wert in der Sicherung überschreibt keinen bestehenden; der bisherige Wert bleibt, und die Meldung nennt den Namen. Bisher galt das nur für Sprech- und Aktionstoken.
  - Die Amazon-Anmeldung steht in der Datei jetzt unter `amazon` (bis 1.0.15 `_amazon`). Sicherungen bis 1.0.15 werden weiter gelesen, und ihre Anmeldung wird übernommen.
- Unverändert: Eine Datei mit einem unzulässigen Wert ändert gar nichts, und alle Beanstandungen werden genannt. Beide Token gehören in die Datei – das Sprechtoken ist das Token, mit dem Loxone und andere Plugins über dieses Plugin sprechen –, die Sprechtoken der Ansageziele nicht; die Amazon-Anmeldung nur mit Haken. Was die Datei nicht trägt, behält seinen Wert. Nach dem Zurückspielen zieht die Zweitschrift mit, die MQTT-Werte werden neu gesendet, Befehlsabo und Hue-Probe werden nachgezogen, und die Meldung sagt es.
- **Texte zum MQTT-Gateway berichtigt:** Reiter *MQTT* sagte, unter Gateway Fassung 1 lege das Gateway für Befehle und Ansagetexte eigene Eingänge an. Das ist nicht gemessen; das Gateway ordnet nur über den Namen zu, einen Eingang gibt es nur, wenn er in Loxone Config mit genau diesem Titel angelegt ist.
- **Verhalten geändert – Zurückspielen nur mit Haken:** Zwischen dem Feld für die Sicherungsdatei und dem Knopf „Einstellungen zurückspielen“ steht ein Haken „Ja, die geltenden Einstellungen durch die Sicherung ersetzen“, ab Werk aus. Ohne ihn wird die Datei nicht gelesen und nichts geändert, und die Meldung sagt es. Haken, Text und die Prüfung der hochgeladenen Datei (über das Formular gekommen, höchstens 256 KB) kommen aus dem gemeinsamen Sicherungsmodul 1.1.0 und sind in allen Plugins dieser Reihe gleich. Die Grenze für die Datei lag bis 1.0.15 bei 64 KB.
- **Gemeinsames Sicherungsmodul 1.2.0:** Das Modul kann jetzt, was einzelne Plugins dieser Reihe bisher selbst darum herum gebaut haben (Entscheidung „Einheitlichkeit“). Die Amazon-Anmeldung einer Sicherung bis 1.0.15 (`_amazon`) benennt jetzt das Modul um; am Verhalten ändert sich nichts. Bekommt eine Einstellung beim Zurückspielen die Werkseinstellung, weil die Sicherung aus einer Fassung stammt, die sie noch nicht kannte, nennt die Meldung jetzt ihren Namen.
- **Gemeinsames Sicherungsmodul 1.2.1:** Ein Vermerk, der nie aus einer Sicherungsdatei kommt (etwa, dass ein Sprechtoken aus einem Nachbar-Plugin übernommen wurde), behält beim Zurückspielen seinen geltenden Wert. An diesem Plugin ändert sich dadurch nichts; es setzte den Vermerk schon bisher selbst wieder ein.
- **Gemeinsames Sicherungsmodul 1.2.2:** Fehlt eine Einstellung in der Sicherung und setzt das Plugin ihren Wert nach einer eigenen Übergangsregel (etwa aus einer verwandten Einstellung derselben Sicherung), bleibt dieser Wert beim Zurückspielen, und die Meldung nennt ihn als nach einer Übergangsregel abgeleitet – nicht als Werkseinstellung und nicht als bisherigen Wert. An diesem Plugin betrifft das eine Einstellung (nächster Punkt).
- **Verhalten geändert – Meldung beim Zurückspielen einer Sicherung vor 1.0.6 berichtigt:** Fehlt in der Sicherung die Einstellung „Echos über MQTT steuern“ (`befehle_mqtt_steuern`, seit 1.0.6), gilt wie bisher der Wert von „Befehle über MQTT annehmen“ (`befehle_mqtt_ein`) aus derselben Sicherung; fehlen beide, behält sie ihren geltenden Wert. Die Meldung nennt sie jetzt als nach einer Übergangsregel abgeleitet bzw. als behalten; bis Modul 1.2.1 sagte sie fälschlich, die Einstellung sei auf die Werkseinstellung gesetzt (Entscheidung „Weg (b), Modul 1.2.2“).
- Gemessen mit einem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, der über einen Webserver die echten Knöpfe drückt, mit den Sicherungen der Fassungen 1.0.15, 1.0.5 und 0.9.0; am Gerät nicht gemessen.

## Neu in 1.0.15

- **Sprachmodul 1.4.3:** Als LoxBerry-Wurzel aus `LBHOMEDIR` gilt für die Sprachausgabe nur noch ein Ordner mit `config/plugins`, `data/plugins` und `config/system/general.json`; bis 1.4.2 genügte `config/system`, und ein Prüfstand oder Rest mit diesem Ordner wurde wie ein LoxBerry gelesen. Auf einem LoxBerry ändert sich nichts.

## Neu in 1.0.14

- **Fehlalarm beim Update behoben: Hue-Probe auf eigener Netzadresse.** Audioserver NG kann das macvlan-Netz von Alexa NG mitnutzen. Dann ließ sich das Netz beim Update nicht entfernen, und das Installationsprotokoll meldete `Container oder Netz nicht entfernt (HUE_FEHL;GRUND=NETZ_ENTFERNEN|1)` samt dem Rat, das Netz von Hand zu löschen – obwohl die Hue-Probe nach dem Update wieder lief. Am Gerät gemessen beim Update von 1.0.12 auf 1.0.13 am 10.11.2026. Das Update entfernt jetzt nur noch den Container, denn er bindet Dateien des Plugins ein. Das Netz bleibt stehen und wird danach wieder benutzt.
- **Ein mitgenutztes Netz bleibt.** Beim Ausschalten der Hue-Probe und bei der Deinstallation wird das Netz nur entfernt, wenn kein anderer Container daran hängt, auch kein angehaltener. Sonst sagen Meldung und Protokoll, wer es noch nutzt. Bisher meldete das Ausschalten in diesem Fall einen Fehler. Ein Netz mit angehaltenem Nachbarn wäre gelöscht worden, und der Nachbar hätte nicht mehr starten können.
- Schnittstelle oder Heimnetz der Hue-Probe lassen sich nicht ändern, solange ein anderer Container das Netz nutzt. Die Meldung nennt dann den Grund (`NETZ_GETEILT`).

## Neu in 1.0.13

- **Fehler behoben: „läuft seit“ der Hue-Probe auf eigener Netzadresse.** Das Plugin liest die Startzeit des Containers aus `docker inspect`. Docker schreibt sie meist mit neun Nachkommastellen (`2026-11-07T21:46:20.707384631Z`), und PHP 7.4 – die Fassung von LoxBerry 3.0 bis 4.0 – kann das nicht lesen (PHP 8.4 schon). Am Gerät gemessen am 10.11.2026. Im Reiter Test stand deshalb fast immer „Container … läuft seit noch nie“. Betroffen war nur diese Anzeige; Anlegen und Überwachen des Containers hängen nicht an der Startzeit.

## Neu in 1.0.12

- **Wiederholte Ansagen werden gesprochen.** Bis 1.0.11 verwarf die Wiederholbremse denselben Text an dasselbe Gerät 30 Sekunden lang – und meldete trotzdem `OK=1`. Das aufrufende Plugin zeigte „ok“, der Echo sprach nicht. Für `sprechen` und `ankuendigen` gilt jetzt höchstens 5 Sekunden (echte Doppelauslösung), auch wenn in den Einstellungen ein größerer Wert steht, und die Antwort ist ehrlich: `429 SPRECHEN;OK=0;…;GRUND=DOPPELT`. Routine, Lautstärke und Musik behalten die eingestellte Bremse und `200 UNVERAENDERT`. Ab Werk steht die Bremse jetzt auf 5 s.
- **`OK=1` nur, wenn die Ansage an Amazon ging.** Sperre aus Loxone und Ruhezeit antworten `409 OK=0;UEBERSPRUNGEN=1;GRUND=GESPERRT` bzw. `GRUND=RUHEZEIT` statt `200 OK=1` – gewollt, aber nicht gesprochen. `dringend=1` geht weiter durch. Über die Befehlsbrücke (MQTT) bleibt die Quittung an Loxone wie bisher.
- **Sprachmodul 1.4.2:** Wird eine Ansage bewusst nicht gesprochen (gerade schon gesagt, Sperre aus Loxone, Ruhezeit), steht das im Protokoll nicht mehr als Fehler, sondern als „nicht gesprochen“ mit Grund – und kein anderer Lautsprecher springt ein.

## Neu in 1.0.11

- **Update:** Scheitert die Sicherung oder die Marke, bricht das Update ab und die bisherige Fassung bleibt.
- **Sprechtoken:** Ein von Hand eingetragenes Alexa- oder Google-Token wird nicht mehr vom Token des Nachbar-Plugins überschrieben.
- **`laut=` bei `sprechen`:** Lässt sich die bisherige Lautstärke eines Echos nicht lesen, spricht er in der aktuellen Lautstärke, statt laut zu bleiben (`LAUT_ZURUECK` nennt die Zahl der Geräte, die zurückgestellt werden). Folgt eine zweite `laut`-Ansage dicht auf die erste, gilt weiter die Lautstärke von vor der ersten.
- **Formular:** Ein beanstandeter Tafel- oder HomePod-Name bleibt zur Korrektur im Feld stehen.

## Neu in 1.0.10

- Vor einem Download wird jeder offene Ausgabepuffer geleert: PHP-Warnungen oder Reste landen nicht mehr in der heruntergeladenen Datei.

## Neu in 1.0.9

* **Ansagen auch auf den offenen Dashboard-Tafeln, ab Werk an.** Mit Dashboard ab 0.9.40 und einer offenen Tafel kommt jede Ansage dieses Plugins auch dort an: Gong, Sprache und der Text groß. Ohne Dashboard oder ohne offene Tafel wird das Ziel ohne Fehler übergangen. Ausschalten: Reiter *Einstellungen*, Haken „Auch auf offenen Dashboard-Tafeln ansagen“; ein gespeichertes Aus bleibt. Es gelten dieselben Regeln wie für die Lautsprecher.
* **Reiter *Test* der übrigen Plugins:** Der Selbsttest meldet jetzt, wie viele Echos laut gespeicherter Geräteliste online sind (`ONLINE=`, ohne Kontakt zu Amazon). Ist keiner online, zeigt die Zeile „Alexa-NG antwortet“ in den anderen Plugins einen Hinweis statt eines Hakens.
* **Gemeinsame Sprachausgabe 1.4.0.** Einstellungen und ein gespeichertes Aus bleiben, wie sie sind; am Gerät ist nichts einzurichten.

## Neu in 1.0.8

**Ab dieser Fassung sind die Sprachansagen ab Werk an, auch nach einem Update, wenn Sie die Ausgabeart nie gespeichert haben.** Eine gespeicherte Einstellung bleibt, wie sie ist, auch „aus“. **Ausschalten:** Reiter *Einstellungen*, Abschnitt *Sprachansagen*, Ausgabeart **„aus“** wählen und speichern; das bleibt auch nach jedem weiteren Update aus.

* **Was angesagt wird:** die Amazon-Anmeldung ist abgelaufen (dann schweigen alle Echos). Angesagt wird über den Music Server oder Google, nie über ein Echo.
* **Wohin:** ab Werk zugleich Loxone Music Server (braucht seine Adresse) und Google-Lautsprecher über Chromecast4lox (braucht dort ein Standardgerät oder hier den Namen), nie ein Echo. Ein Ziel, das nicht bereitsteht, wird ohne Fehler übergangen; der Abschnitt *Sprachansagen* sagt, was ihm fehlt. Das Sprechtoken der beiden Plugins müssen Sie nicht abschreiben: Es wird übernommen, in der Konfiguration gespeichert und nachgezogen; ein von Hand eingetragenes bleibt.
* **Wann nicht:** Nachtruhe 22 bis 7 Uhr (einstellbar, wird nicht nachgeholt; Dringendes spricht trotzdem), dieselbe Ansage höchstens einmal in 30 Minuten (einstellbar) und solange Loxone das retained MQTT-Thema `haus/ansage/ruhe` auf 1 setzt (das gilt auch für Dringendes). Die Testansage spricht immer. Ausgabeart, Ziele und Regeln reisen in der Sicherung mit, das Sprechtoken nie.
* **Der Minutenlauf wartet nicht auf Lautsprecher:** Gesprochen wird in einem eigenen Vorgang.
* **Berichtigt:** Ein Hilfsprogramm, das nicht mehr reagiert, wird nach einer festen Frist hart beendet. Bisher konnte der Aufrufer daran stehen bleiben. Meldungen im LoxBerry-Benachrichtigungszentrum gingen aus dem regelmäßigen Lauf verloren, das ist behoben.


## Neu in 1.0.7

Pflegefassung der Nachtwelle (29.10.2026), ohne neue Funktion:

* **Befehlsbrücke 1.0.2** (gemeinsame Stammfassung, bisher 1.0.0): `stop` legt als root nichts mehr an, die
  Startausgabe wird gekappt, eine leere oder ungültige Uhr startet die Brücke bei liegender Aktualisierungsmarke
  nicht, der Befehlsordner ist nur für das Plugin lesbar (0700). Themen, Quittungen und Haken bleiben, wie sie
  waren. Die Vorlage der MQTT-Befehle baut dieses Plugin selbst; sie hatte schon Windows-Zeilenenden (CRLF).
* **Reiter Test, neue Zeile „Gateway V2: sind alle Datenpunkte der Hakenliste angehakt?“** Unter MQTT-Gateway V2
  liest das Plugin `config/system/subscriptions.json` und nennt jeden Datenpunkt der Hakenliste (Reiter
  Einbindung in Loxone), der dort nicht angehakt ist, und jeden, bei dem „Noncached“ nicht stimmt (`status/ok`, `status/anmeldung` und `status/befehle` brauchen es, die übrigen nicht).
  Unter Gateway V1 und bei ausgeschalteter MQTT-Veröffentlichung heißt die Zeile „trifft nicht zu“.
* **Reiter Einbindung in Loxone, Hakenliste:** `alexang/status/befehle` (von der Befehlsbrücke) steht jetzt
  mit „Noncached“ wie `status/ok` und `status/anmeldung`. Bitte unter Gateway V2 dort das Kästchen *Noncached*
  setzen; sonst schickt das Gateway den gleichbleibenden Wert nach einem Neustart des Miniservers nicht neu.
* **Hilfe-Verweis** oben rechts zeigt auf die eigene Seite im LoxBerry-Wiki (`plugins/alexang/start`) statt auf
  die Startseite.
* Die Ausgabeart „Alexa-NG“ der gemeinsamen Sprachausgabe anderer Plugins (Sprech-Endpunkt) ist unverändert.

## Neu in 1.0.6

Alexa NG läuft jetzt über **MQTT, für Werte und Befehle** – wie das [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt). Der HTTP-Endpunkt bleibt unverändert für andere Plugins (Ausgabeart „Alexa-NG“) und bestehende Anlagen.

* **Befehle über die gemeinsame Befehlsbrücke** (`bin/befehlsbruecke.php`, dieselbe Stammfassung wie in den anderen Plugins). Sie ersetzt das eigene Befehlsabo (`bin/ax_befehle.php`, `bin/dienst.sh`) mit **genau denselben Themen** (`alexang/befehl/<echo>/sprechen`, `…/lautstaerke`, `…/ankuendigen`, `gruppe/<g>/sprechen`, `routine`, `sperre`, `radio/<zone>`, `radio/<zone>/laut`) – bestehende Loxone-Befehle laufen ohne Änderung weiter. Neu: jede Nachricht bekommt eine Quittung auf `…/befehl/<name>/quittung`, gleiche Werte im Lesepuffer werden zusammengelegt, die Brücke hat einen Wächter im 5-Minuten-Takt, und `alexang/status/befehle` sendet die Brücke (1 läuft, 0 aus, -1 gestört).
* **Neuer zweiter Haken „Echos über MQTT steuern“** (Reiter MQTT, ab Werk aus) für Ansagen, Ankündigungen, Lautstärke, Radio und Routinen. **Übergang:** Fehlt der Haken in einer bestehenden Konfiguration, gilt der Wert von „Befehle über MQTT annehmen“ – wer das Befehlsabo bis 1.0.5 eingeschaltet hatte, muss nichts tun. „Routine per MQTT erlauben“ bleibt die dritte Stufe für Routinen und wird jetzt bei jedem Befehl frisch gelesen (vorher wirkte das Entziehen erst nach einem Neustart des Dienstes).
* **Werte:** neues Thema `alexang/geraete/online` (Zahl der Echos online). Über MQTT kommen `geraete/anzahl`, `geraete/online`, `letzte/ergebnis` und `letzte/zeit` jetzt mit **-1**, solange nichts bekannt ist (vorher fehlte das Thema).
* **Reiter Einbindung in Loxone:** Namenstabelle mit Kopierknopf statt einer Vorlage für Eingänge, Hakenliste für Gateway Fassung 2 (13 Haken im Musterprojekt, Noncached nur `status/ok` und `status/anmeldung`), Befehlsliste und neue **Vorlage „Alexa NG MQTT-Befehle“** (`VQ_alexang_mqtt.xml`, ohne Token). Die drei Baustein-Listen gleichen dem Musterprojekt vom 22.10.2026 (32, 20 und 18 Zeilen) mit neuen Bildern. Der Weg über HTTP steht zugeklappt darunter; die Vorlage der Lampen-Eingänge (localhost) gibt es nicht mehr.
* **Lampen für Alexa:** neue Art **Taster/Szene** (Alexa zeigt eine Steckdose; „ein“ schickt einen Puls 1 → 0, „aus“ nichts), Knopf **„Lampe testen“** im Reiter Test (mit Rückfrage, höchstens 10 Befehle je Lampe und Minute), Schrittliste „Lampe löschen, neu suchen“. Die Nachbildung **spiegelt die Rückmeldung** aus Loxone auf `…/ein`, wenn sie vom zuletzt gesendeten Wert abweicht – damit wirkt ein zweites „Alexa, … ein“ nach einem Ausschalten in der App (gegen Schaltschleifen höchstens dreimal je Lampe und Minute). Hue-Fehler 901 bei nicht gesendetem MQTT ist eingebaut, aber **ab Werk aus** (erst nach der Messung am Echo).
* **Korrekturen:** Die Selbstprüfung der Vorlagen prüft jetzt alle sechs Vorlagen (auch „Aktionen“). Lampennamen, Echo-Adressen und Amazon-Gerätenamen werden UTF-8-sicher gekürzt (vorher ging eine Beanstandung bzw. die Geräteliste still verloren). Deinstallation und Aktualisierung beenden einen laufenden Hue-Vorgang (docker build) samt Prozessgruppe, bevor sie aufräumen. Die Protokollbremse am Endpunkt wirkt jetzt (vorher ergab jede Anfrage mit falschem Token eine Zeile); eine unbekannte Aktion zählt als Fehlversuch und unterliegt der Sperre nach 20 Fehlversuchen.
* **Deinstallation** tut nichts, wenn ein anderes Plugin deinstalliert wird, dessen Name mit „alexang“ beginnt; sie hält die Befehlsbrücke an und überschreibt die Optionsdateien mit dem Broker-Zugang.

## Neu in 1.0.5

* **Einbindung in Loxone: Eingang En der Analogwertvalidierung nicht negieren (Hinweis und Bild);** ohne diese Korrektur löste die Ausfallmeldung nie aus. Config legt den Eingang En negiert an – die Konstante 1 kam dann als 0 an, und „Alexa NG Abruf steht“ (#25 der Seite „Alexa NG“) prüfte die Zeit Tmc nicht. Wer die Seite schon gebaut hat: Haken bei ‚En‘ entfernen (Eigenschaftsfenster, Parameter). Das Bild zeigt den Eingang jetzt ohne Negation. Plugin-Verhalten unverändert.

## Neu in 1.0.4

Vollausstattung aus dem [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt) mit drei Bildern und
Schritt-für-Schritt-Anleitung, dazu die neue Vorlage „Alexa NG Aktionen“.

* **Reiter Einbindung in Loxone, Schritt 6:** drei Baustein-Listen statt einer (68 statt 18 Zeilen) –
  „Ansagen, Sperre, Routinen und Zustand“ (Türklingel-Ansage über einen Status, Morgendurchsage an alle,
  Lautstärke, Ansagensperre bei Abwesenheit, Routinen „Gute Nacht“ und „Haus verlassen“, Ausfallmeldung über
  eine Analogwertvalidierung auf `ZAEHLER`, Meldung bei misslungener Ansage, Status mit Zeilen), „Radio je
  Zone“ (Radiotasten, Stopp und Lautstärke je Zone und für alle Zonen) und „Lampen für Alexa“ (je ein
  Schalter, Licht und Dimmer mit Rückmeldung) –, je mit Kasten „So übernehmen Sie diese Seite“, Hinweisen und
  dem Bild der Seite aus dem Musterprojekt. Die Tabellen zeigen die Beispielnamen des Musterprojekts (Echo
  `kueche`/`wohnzimmer`, Lampen Kaffeemaschine, Stehlampe, Esstisch).
* **Neue Vorlage „Alexa NG Aktionen“** (Knopf „Vorlage Aktionen erzeugen“, `VQ_alexang_aktionen.xml`, trägt
  das Aktionstoken): „Alexa Ansagen sperren“ (Ein = gesperrt, Aus = frei; wirkt nur mit Haken „Sperre aus
  Loxone annehmen“) und je Routine der Freigabeliste „Alexa Routine <Name>“. Bisher standen in Schritt 8 zwei
  Adressen zum Abschreiben, für Routinen keine. **Neu importieren:** Vorlage erzeugen und in Loxone Config
  unter Virtuelle Ausgänge einlesen. Ohne neuen Import geht es von Hand: im Virtuellen Ausgang „Alexa NG
  Radio“ (gleiche Adresse, gleiches Aktionstoken) die Befehle `…&aktion=sperre&wert=1` (bei AUS `wert=0`) und
  je Routine `…&aktion=routine&name=<Name>` ergänzen.
* **Lampen (Entscheidung 8):** vor dem Aus-Eingang sitzt jetzt eine Flankenerkennung (Pd 0,1 s) statt NICHT –
  ein Dauersignal am Aus-Eingang hätte eine Lichtsteuerung gesperrt.
* **Kommentare der Vorlagen** „Alexa NG Radio“, „Alexa NG Lampen“ und „Alexa NG Lampen-Rückmeldung“ kommen aus
  der Sprachdatei (englische Oberfläche: englische Kommentare). Die Titel bleiben fest deutsch; importierte
  Bausteine behalten ihre Namen.
* **Textberichtigungen:** Schritt 5 nennt die Analogwertvalidierung auf `ZAEHLER`; die Lampen-Eingänge kommen
  zuerst aus der Vorlage; „Ihre Auslöser“ und „Ihr Licht- oder Schaltbaustein“ sind durch die Bausteine der
  Liste ersetzt. Die Hilfe hat einen Absatz zur Einbindung in Loxone.
* Das Verhalten des Plugins ist unverändert (auch `…/ein` nach einer Rückmeldung aus Loxone). Gerendert unter
  PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.3

Reiter „Einbindung in Loxone“ zeigt ein Bild der Bausteine aus dem gemeinsamen Musterprojekt und
verlinkt die Projektdatei.

* Unter der Baustein-Liste (Schritt 6) steht das Bild der Seite „Alexa NG“ aus dem
  [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt); das Bild liegt im Plugin,
  nachgeladen wird nichts. Config kürzt lange Bausteinnamen, die vollen Namen stehen in der Tabelle.
* Baustein-Liste unverändert.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.2

Baustein-Liste in der Schreibweise des Leitungswerkzeugs.

* **Baustein-Liste (Reiter Einbindung in Loxone, Hue-Lampen):** Am NICHT-Baustein #13 steht
  `Ausgang von #12` statt „Eingang: #12“. Gleiche Bausteine, gleiche Verbindungen; was Sie selbst
  anschließen (Auslöser, Taster, Ihr Lichtbaustein), bleibt in Worten.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.0.1

Kopf wie alle Hausplugins: Statusübersicht über den Reitern, Zusammenfassung oben im ersten Reiter.

* **Statusübersicht über den Reitern** als Tabelle: Befehlsdienst (MQTT), Plugin ein/aus, Anmeldung,
  Zahl der Geräte, letzter Takt. Die vier Kacheln standen bisher oben im Reiter Einstellungen; den
  Befehlsdienst fragte die Seite schon bisher ab (Reiter Test).
* **Zusammenfassung** des Plugins in einem grünen Kasten oben im Reiter Einstellungen.
* Nur Oberfläche; gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Fassung 1.0.0

Erste normale Fassung – keine Vorabfassung mehr. Am Verhalten ändert sich gegenüber 0.9.7 nichts; neu sind nur
Texte: der Hinweis zum Wechsel der Lampenart (Einstellungen, Hilfe, README), die Messstände in Einstellungen und
Hilfe und dieser Abschnitt. Zusammengefasst aus 0.9.5 bis 0.9.7:

* **Hue-Nachbildung auf eigener Netzadresse** (0.9.5, Entscheidung Nr. 41): Mit der Art „eigene Netzadresse
  (Docker)“ legt das Plugin einen Container mit eigener IP im Heimnetz an, der auf Port 80 und 1900 lauscht – für
  Echos, die eine Bridge nur dort abfragen. Apache, Webport und Loxone-Adressen des LoxBerry bleiben unberührt.
  Ab Werk aus.
* **Fassung 2 „Alexa → Loxone“** (0.9.6, 0.9.7): Lampen für Alexa aus einer Freigabeliste, in drei Arten –
  **Schalter** (Steckdosen, Pumpen), **Licht (an/aus)** (Lampen ohne Dimmen) und **Dimmer**. Ein Echo schaltet sie
  lokal, ohne Cloud und ohne Skill; das Plugin sendet flüchtig `alexang/hue/<kürzel>/ein` und beim Dimmer
  `…/helligkeit` über MQTT. Liste ab Werk leer, Nachbildung ab Werk aus.
* **Dimmer einschalten** (0.9.7): „Alexa, schalte … ein“ sendet beim Dimmer nur `ein` = `1`; `helligkeit` geht
  nur hinaus, wenn Alexa eine Helligkeit nennt.
* **Art einer Lampe ändern:** Wird die Art einer Lampe geändert (Schalter, Licht, Dimmer), die Lampe in der
  Alexa-App löschen und danach „Geräte suchen“. Alexa merkt sich die Art je Gerät, in der App lässt sie sich nicht
  ändern (gemessen 03.10.2026 am Echo).
* Konfigurationen und Sicherungen von 0.9.4 bis 0.9.7 bleiben gültig.

### Am Echo gemessen

* **Anmeldung** am echten Amazon-Konto (01.10.2026).
* **Ansage** an einen Echo (01.10.2026).
* **Routinen** aus der Freigabeliste (02.10.2026).
* **Musik-Probe:** ein Sender nach Nummer spielt am Echo (02.10.2026).
* **Radio je Zone** an einem Echo: Start, Senderwechsel und Stopp (02./03.10.2026).
* **Hue-Nachbildung auf eigener IP, Port 80:** der Echo findet sie, fragt sie ab und schaltet (03.10.2026).
* **Lampenarten** in der Alexa-App (03.10.2026): Schalter = An-/Ausschalter, Licht (an/aus) = Lampe (nach Löschen
  und neuem „Geräte suchen“), Dimmer = Lampe mit Helligkeit. Dimmer „ein“ sendet nur `ein` = `1`.

**Nicht gemessen:** zwei Sender in zwei Zonen gleichzeitig, die Rückmeldung aus Loxone (`…/status`,
`…/status_helligkeit`), die NICHT-Flanke (Baustein-Liste Zeile 13) beim Start des Miniservers und der Wechsel des
Docker-Abbilds bei einem Update.

## Fassung 0.9.7

Zwei Änderungen an den Lampen für Alexa (Entscheidung Nr. 42, Vorabfassung) nach der Gerätemessung vom 03.10.2026.
Gemessen mit Attrappen für Amazon, Docker, `ip` und den MQTT-Broker unter PHP 7.4, 8.3 (WSL) und 8.5; die
Nachbildung lief dabei in einem eigenen Netz-Namensraum, nie im Heimnetz.

* **Gemessen am Gerät (03.10.2026, mit 0.9.6):** Ein, aus und dimmen kamen als MQTT an. Die Art „Schalter“ zeigt
  die Alexa-App als An-/Ausschalter, „Dimmer“ als Licht.
* **Neue Art „Licht (an/aus)“** für Lampen ohne Dimmen: Die Nachbildung meldet sie als Licht ohne Helligkeit, damit
  Raumbefehle wie „Alexa, Licht aus“ sie einschließen. Sie sendet wie ein Schalter nur
  `alexang/hue/<kürzel>/ein`. „Schalter“ bleibt für Steckdosen, Pumpen und Ähnliches. Ob die Alexa-App die neue Art
  als Licht zeigt, ist am Echo noch nicht gemessen.
* **Dimmer einschalten ohne Helligkeit:** „Alexa, schalte … ein“ sendet beim Dimmer nur noch `ein` = `1`, keine
  Helligkeit. `helligkeit` geht nur hinaus, wenn Alexa eine Helligkeit nennt. Vorher schickte das Plugin beim
  Einschalten die zuletzt bekannte Helligkeit mit, und bei „auf 40 Prozent“ sprang der Loxone-Dimmer kurz auf 100 %,
  bevor `40` kam. Aus bleibt `ein` = `0` und `helligkeit` = `0`.
* Bestehende Lampen behalten ihre Art. Konfigurationen und Sicherungen von 0.9.4 bis 0.9.6 bleiben gültig.

## Fassung 0.9.6

Fassung 2 „Alexa → Loxone“ (Vorabfassung, ab Werk aus, Liste ab Werk leer) und vier Korrekturen aus der
Gerätemessung vom 03.10.2026. Gemessen mit Attrappen für Amazon, Docker, `ip`, `ping` und den MQTT-Broker unter
PHP 7.4, 8.3 (WSL) und 8.5; die Nachbildung lief dabei in einem eigenen Netz-Namensraum, nie im Heimnetz.

* **Gemessen am Gerät (03.10.2026, mit 0.9.5):** Auf eigener Netzadresse (Port 80) fand ein Echo die Nachbildung,
  die Alexa-App fand „Loxone Probe“, der Echo fragte die Lampe ab und schaltete sie; `alexang/hue_probe/ein` kam
  über MQTT an. Damit trägt der Weg, und Fassung 2 ist gebaut.
* **Lampen für Alexa** (Reiter **Einstellungen**, Abschnitt „Alexa → Loxone“): eine Freigabeliste mit höchstens
  50 Lampen, je Zeile Name (wie Alexa ihn nennt, höchstens 32 Zeichen, eindeutig), Art **Schalter** oder **Dimmer**
  und ein Kürzel für das MQTT-Thema. Ein fehlendes oder ungültiges Kürzel wird beanstandet; ein Vorschlag aus dem
  Namen steht danach im Feld, gespeichert wird erst nach dem nächsten Speichern. Jede Lampe hat eine feste ID, die
  beim Umbenennen bleibt – Alexa ordnet nach ihr. Namen mit Tür, Tor, Garage, Alarm oder Schloss (auch englisch)
  brauchen den Haken „bewusst freigeben“.
* **Befehl an Loxone** über MQTT, flüchtig: `alexang/hue/<kürzel>/ein` = `1`/`0`, beim Dimmer zusätzlich
  `alexang/hue/<kürzel>/helligkeit` = `1`–`100` (aus der Hue-Helligkeit 1–254, gerundet; `0` nur bei aus).
* **Zustand zurück:** Loxone darf `alexang/hue/<kürzel>/status` (`0`/`1`) und `…/status_helligkeit` (`0`–`100`)
  melden; die Nachbildung abonniert beide selbst und zeigt Alexa dann den echten Zustand. Ohne Rückmeldung gilt
  der zuletzt von Alexa gesetzte Wert.
* **Nur freigegebene Echos:** ein neues Feld nimmt die IP-Adressen der Echos, die schalten dürfen; leer (ab Werk)
  heißt alle Geräte im Heimnetz. Anfragen anderer Adressen bekommen eine Fehlerantwort und werden im Reiter Test
  gezählt.
* **Schutz:** derselbe Wert binnen 2 s geht nur einmal hinaus; mehr als 10 Schaltbefehle je Lampe und Minute
  bekommen eine Fehlerantwort und stehen im Protokoll.
* **Probe-Lampe** „Loxone Probe“: bleibt mit eigenem Haken (ab Werk an, damit ein Update nichts wegnimmt).
* **Einbindung in Loxone:** Baustein-Liste und zwei Vorlagen – die Eingänge des MQTT-Gateways je Lampe und ein
  virtueller Ausgang an den UDP-Eingang des Gateways für die Rückmeldung.
* **Reiter Test:** je Lampe Zustand, letzte Abfrage und Schaltung (Zeit, Echo-Adresse, Wert, MQTT gesendet oder
  nicht), abgewiesene Echos, Lage der Rückmeldung.
* Die Lampenliste steht in der Sicherung; Sicherungen von 0.9.4 und 0.9.5 bleiben gültig.
* **Korrekturen:** Der Reiter Test schreibt „„Anlegen“ läuft seit 33 s (Schritt: Abbild)“ statt „seit vor 33 s
  (Schritt abbild)“, ebenso alle Sätze dieser Art (auch „noch gültig für etwa …“ bei der Amazon-Anmeldung). Der
  Container protokolliert in der Zeitzone des Plugins statt in UTC. Der Messstand schreibt die Absender immer in
  derselben Form. Nach einem neu gebauten Abbild entfernt das Plugin seine alten eigenen Abbilder
  (`lb-alexang-hue-php:*`, nie ein fremdes, nie eines, das ein Container noch benutzt).

## Fassung 0.9.5

Hue-Probe auf eigener Netzadresse (Vorabfassung, ab Werk aus; nie einzeln veröffentlicht, enthalten in 0.9.6).

* **Warum:** Am 02.10.2026 suchte ein Echo die Hue-Probe von 0.9.4, bekam Antwort und holte `description.xml` auf
  Port 8380 – die Lampen fragte es aber nie ab. Es braucht die Bridge auf Port 80, und den hält der Webserver des
  LoxBerry.
* **Neue Art „eigene Netzadresse (Docker)“** im Reiter Einstellungen: das Plugin legt einen Container
  `lb-alexang-hue` mit eigener IP im Heimnetz an (Netz `lb-alexang-macvlan`, macvlan an `eth0` oder einer anderen
  gewählten Schnittstelle) und hängt ihn zusätzlich an das Docker-Netz `bridge`, damit er den MQTT-Broker auf dem
  LoxBerry erreicht. Die Nachbildung lauscht dort auf Port 80 und 1900. Apache, Webport und Loxone-Adressen bleiben
  unberührt; keine Datei des LoxBerry wird geändert.
* **Eigene IP:** Pflicht bei dieser Art, ab Werk leer. Sie muss im Netz der Schnittstelle liegen, darf nicht `.0`,
  `.255`, die Adresse des LoxBerry oder die des Routers sein und muss frei sein (beim Speichern mit ping und ARP
  nachgesehen); sonst wird sie beanstandet, und nichts wird gespeichert. In der Fritzbox außerhalb des DHCP-Bereichs
  wählen oder reservieren. Vom LoxBerry selbst ist die eigene Adresse nicht erreichbar (macvlan) – das ist normal.
* **Im Container** läuft nur der eigene Dienst des Plugins auf dem offiziellen Abbild `php:8.4-cli` (mit sockets und
  pcntl, beim ersten Mal am LoxBerry gebaut – Internet nötig, einige Minuten), als Benutzer des Plugins, ohne
  Fähigkeiten, mit nur lesendem Dateisystem und `--restart unless-stopped`.
* Anlegen, Neuanlegen und Entfernen laufen nach dem Speichern im Hintergrund; der Takt sieht alle 5 Minuten nach und
  legt höchstens alle 10 Minuten neu an. Ohne Haken oder bei Art „auf dem LoxBerry“ werden Container und Netz
  entfernt; das Abbild bleibt.
* Reiter Test: Docker, Abbild, Netz, Container, letzter Vorgang und eine Selbstprobe über die Brückenadresse des
  Containers; jeder Fehler mit eigenem Grund.
* Deinstallation und Update entfernen Container und Netz und sagen es im Installationsprotokoll.

## Fassung 0.9.4

Hue-Probe, Radio-Stopp über Radiotasten, Geräte austragen (Vorabfassung).
Gemessen mit der Amazon-Attrappe unter PHP 7.4, 8.3 (WSL) und 8.5; die Hue-Probe nur in einem eigenen Netz-Namensraum
(WSL, ohne Weg nach außen) gegen eine Echo-Attrappe. Am Gerät noch nicht.

* **Hue-Probe** (Vorstufe zu Fassung 2 „Steuerung“, ab Werk aus, nicht am Gerät erprobt): Haken „Hue-Probe (nicht am
  Gerät erprobt)“ im Reiter Einstellungen. Ein eigener Dienst beantwortet die Suche nach einer Hue-Bridge (SSDP, UDP 1900,
  nur als Antwort an den Suchenden) und stellt auf Port 8380 (einstellbar 1024–65535, nicht 80) eine einzige Lampe
  „Loxone Probe“ bereit. Schaltet ein Echo sie, geht nur `alexang/hue_probe/ein` (1/0, flüchtig) über MQTT hinaus –
  keine Verbindung zu Loxone-Steuerungen. Der Reiter Test zeigt, ob der Dienst läuft und antwortet, ob eine Suche
  angekommen ist (Absender-IP, Zeit) und ob ein Echo die Beschreibung geholt, die Lampe abgefragt oder geschaltet hat.
  Ehrlich: neuere Echo-Geräte unterstützen die lokale Hue-Suche zum Teil nicht mehr – genau das misst die Probe.
* **Radio je Zone:** `nr=0` hält die Zone an (Antwort `STOPP=1`) – Radiotasten in Loxone senden 0, wenn keine Taste
  gewählt ist; ein eigener Stopp-Taster ist nicht mehr nötig. Über MQTT gilt dasselbe für die Nutzlast `0`. Jede
  Stopp-Antwort trägt jetzt `STOPP=1`, auch bei `zone=alle`.
* **Senderliste** mit eigener Überschrift „Sender (für Musik-Probe und Radio je Zone)“; sie braucht keinen der Haken.
* **Musik-Probe bei 429** wie Radio: kein zweiter Versuch, 503 `GRUND=AMAZON_RATE;WARTE=60`, danach 60 s Musik-Pause
  für Musik-Probe und Radio (429 `GRUND=AMAZON_PAUSE`); Ansagen gehen weiter.
* **Verschwundene Geräte:** Knopf „austragen“ im Reiter Geräte (mit Haken zur Bestätigung) – der Normalname wird frei.
  Ein Aufruf an ein verschwundenes Gerät antwortet mit 404 `GRUND=GERAET_VERSCHWUNDEN` statt `GERAET_UNBEKANNT`.
* **Einbindung in Loxone:** die Baustein-Liste nennt jetzt auch die Vorlage „Radio je Zone“ (virtueller Ausgang, Befehle
  Sender/Stopp/Lautstärke, Radiotasten).
* Deinstallation und Update halten die Hue-Probe an.

## Fassung 0.9.3

* **Radio je Zone** (Stufe 3, ab Werk aus, mehrere Zonen nicht am Gerät erprobt): Zonentabelle 1–24 im Reiter
  Einstellungen, je Zeile `Nummer = Ziel` – ein Echo (Normalname), eine Mehrraum-Musikgruppe der Alexa-App
  (`amazon:<name>`, als Ganzes) oder eine eigene Gruppe (`gruppe:<name>`, jedes Gerät einzeln). Gespielt wird ein
  Sender nach Nummer aus der Senderliste der Musik-Probe.
* Befehle nur mit dem Aktionstoken: `aktion=radio&zone=<n|alle>&nr=<sender>`, `aktion=radio_stopp&zone=<n|alle>`,
  `aktion=radio_laut&zone=<n|alle>&wert=0..100`. Antwort `RADIO;OK=…;ZONE=…;NR=…;GERAET=…`, Fehler mit `GRUND`
  (404 unbekannte Zone oder Sender, 409 aus, 429 Grenze, 503 beschäftigt). `zone=alle` spielt in allen Zonen
  denselben Sender, nacheinander mit mindestens 1 s Abstand; je Zone ein Aufruf gibt jeder Zone ihren eigenen Sender.
* Über MQTT (mit eingeschaltetem Befehlsabo): `alexang/befehl/radio/<zone>` mit Nummer oder `stopp`,
  `alexang/befehl/radio/<zone>/laut`. Je Zone flüchtig `alexang/radio/<zone>/sender` und `…/zustand` – das, was
  zuletzt bestätigt gesendet wurde, nicht, was der Echo spielt.
* Bremsen: derselbe Sender, ein Stopp oder dieselbe Lautstärke in derselben Zone binnen 60 s ergibt
  `UNVERAENDERT=1`; die Musik-Stundengrenze gilt für alle Zonen zusammen und für den ganzen Befehl; antwortet Amazon
  mit 429, hält das Plugin an (`GRUND=AMAZON_RATE`, `OFFEN=n`) und nimmt 60 s lang keine Radiobefehle an
  (429 `GRUND=AMAZON_PAUSE`) – kein zweiter Versuch.
* Die Sperre aus Loxone und die Ruhezeit gelten für Radio nicht.
* Reiter Einbindung in Loxone: Schritt 10 mit allen Adressen je Zone und der Vorlage „Radio je Zone“ (virtueller
  Ausgang: je Zone Sender, Stopp, Lautstärke, dazu alle Zonen; trägt das Aktionstoken).
* Reiter Test: Knöpfe „Zone abspielen“ und „Zone stoppen“ mit Auswahl von Zone und Sender, dazu je Zone eine Zeile
  mit dem zuletzt bestätigt gesendeten Zustand und dem letzten Befehl.
* Die Selbstprüfung „Sind die Vorlagen wohlgeformt?“ prüft jetzt alle drei Vorlagen.

## Fassung 0.9.2

Gemessen mit der Amazon-Attrappe unter PHP 7.4, 8.3 (WSL) und 8.5; am Gerät noch nicht.

* **Sperre aus Loxone** (ab Werk aus): `aktion=sperre&wert=1|0` mit dem Aktionstoken oder MQTT
  `alexang/befehl/sperre`. Gesperrt werden Ansagen und Ankündigungen übersprungen (`GRUND=GESPERRT`),
  `dringend=1` geht durch, Lautstärke, Routinen und Musik-Probe gelten weiter. Nach einem Update gilt „offen“,
  bis Loxone sie neu setzt; der Reiter Test zeigt den Zustand.
* **Hinweisbalken** über allen Reitern, wenn die Amazon-Anmeldung abgelaufen ist oder der Takt steht.
* **Wer hat etwas ausgelöst?** Reiter Test: je Weg, Adresse und Absender nur Zähler (heute, gesamt,
  gesendet, übrige nach Grund); Plugins nennen sich mit `absender=<name>`.
* **Verschwundene Echos** bleiben im Reiter Geräte sichtbar („verschwunden seit …“), mit dem Hinweis, wo der
  Name noch steht (Standardgerät, Gruppen, Ausgabeart „Alexa-NG“ der fünf Plugins).
* **Sprachsichere Namen:** Hilfe und README erklären, welche Namen sich eignen.
* **Routinen:** eigenes Feld „Routinen, die Loxone starten darf (z. B. Radio an)“ unter der Überschrift
  Routinen; „Routinen bei Amazon anzeigen“ im Reiter Geräte (nur Namen und Sprachauslöser);
  „Freigegebene Routine jetzt starten“ im Reiter Test.
* **Musik-Probe** (Stufe 3, ab Werk aus, nicht am Gerät erprobt): `aktion=musik_probe` mit `nr=` aus einer
  Senderliste (Hauptweg) oder `sender=`, `aktion=musik_stopp`, beide nur mit dem Aktionstoken; eigene
  Stundengrenze (ab Werk 30); Knöpfe im Reiter Test. Inoffizielle Schnittstelle, kein beliebiger Stream,
  keine eigene MP3.
* „Einstellungen sichern“ warnt, wenn ein gespeicherter Wert beim Lesen abgewiesen wurde (Feld `_warnung`
  und gelber Kasten am Knopf).

## Fassung 0.9.1

Vorabfassung. Nachbesserungen nach den ersten Messungen am echten Konto (01.10.2026).
Gemessen mit einer Amazon-Attrappe unter PHP 7.4 und 8.5; Anmeldung und Ansage sind am echten Konto belegt (0.9.0).

* **Aus anderen Plugins:** Die README beschreibt jetzt die Ausgabeart „Alexa-NG“
  (POST `aktion=sprechen`, Sprechtoken wie ein Kennwort, nie in einer Adresse)
  und nennt die Plugins, die sie schon haben: Sprachsteuerung lokal ab 0.11.12,
  Spotpreis Octopus ab 1.1.18, Abfuhrkalender (AWM & iCal) ab 1.4.17,
  Abfahrts-Assistent ab 1.6.19, FerienFeiertage ab 1.2.18. Die URL-Vorlage steht
  nur noch als Rückfall für fremde Plugins da.
* **Testansage ohne Standardgerät:** Im Reiter Test lässt sich das Gerät jetzt
  auswählen (bei nur einem Gerät vorausgewählt). Ohne Geräteliste bleibt der
  Knopf gesperrt und nennt den Grund.
* Selbstprüfung: Die Zeile „Läuft das Befehlsabo?“ erklärt, dass der
  MQTT-Befehlseingang ab Werk aus ist – der graue Punkt ist kein Fehler.
* Neue Symbole (vom Hausherrn).

## Fassung 0.9.0 — Fassung 1 „Ansagen“

Die erste Fassung. Sie kann:

* **Sprechen** (`Alexa.Speak`) an ein Gerät, mehrere Geräte, eine eigene
  Gruppe, eine Amazon-Gruppe oder alle — mehrere Geräte in **einem** Aufruf
  an Amazon, parallel.
* **Lautstärke** setzen; mit `laut=` wird sie nur für die Ansage gesetzt und
  danach auf den vorherigen Wert zurückgestellt.
* **Ankündigen** (`AlexaAnnouncement`) — ab Werk **aus**, weil am Gerät
  unerprobt.
* **Routinen** starten — nur aus einer Freigabeliste (ab Werk leer) und nur
  mit dem Aktionstoken.
* Lange Texte (bis 1000 Zeichen) an Satzgrenzen auf mehrere Teile verteilen;
  SSML nur mit ausdrücklichem Schalter.
* Eine **Befehlsbremse**: derselbe Text an dasselbe Gerät innerhalb von 30 s
  wird nicht wiederholt, höchstens 60 Befehle je Stunde (einstellbar 10–240),
  wahlweise ein Mindestabstand und eine Ruhezeit.
* **MQTT** hinaus (Zustand, Geräte, letzte Ansage) und — ab Werk aus — ein
  Befehlseingang über MQTT.

Nachgebessert am 01.10.2026 nach der ersten Messung am Gerät (die Fassung
bleibt 0.9.0):

* Im Reiter Test steht neben dem gesperrten Knopf „Testansage an –“ der
  Grund (kein Standardgerät) mit einem Verweis auf den Reiter Einstellungen.
* Gibt es genau ein sprechfähiges Gerät und noch kein Standardgerät, ist es
  im Reiter Einstellungen vorausgewählt; gespeichert wird es erst mit
  „Speichern“.
* „Zuletzt von Amazon bestätigt“ rückt mit jeder erfolgreichen Antwort von
  Amazon vor (Ansage, Geräteliste, Cookie-Erneuerung), nicht nur mit der
  Statusprüfung alle 30 Minuten.

Nicht in dieser Fassung: Alexa → Loxone (Sprachbefehle ins Haus, geplant als
Fassung 2 über eine Hue-Nachbildung), andere Amazon-Länder als amazon.de.

## Wie es funktioniert

Amazon bietet für Ansagen keine offene Schnittstelle an. Das Plugin spricht
dieselbe Web-Schnittstelle wie die Alexa-Webseite: Mit einem
**Erneuerungs-Token** (`Atnr|…`) holt es bei Bedarf einen Satz Sitzungscookies
(höchstens 24 h alt, bei einer Ablehnung durch Amazon sofort neu) und schickt
jede Ansage als Befehlsfolge an `alexa.amazon.de/api/behaviors/preview`.

```
Loxone / Plugin ─ HTTP ─ Alexa NG (LoxBerry) ─ HTTPS ─ alexa.amazon.de ─ Echo
```

Befehle gehen unter einer Sperre nacheinander hinaus, mit mindestens 1 s
Abstand; wer länger als 8 s auf die Sperre warten müsste, bekommt
`503 GRUND=BESCHAEFTIGT`. Ein Takt alle fünf Minuten prüft alle 30 Minuten die
Anmeldung, holt alle 6 Stunden die Geräteliste und sendet das Lebenszeichen.
Gilt ein Ziel laut Liste als offline, gleicht das Plugin die Liste vor der
Ablehnung einmal neu ab (seit 1.0.24, höchstens alle 5 Minuten); dazu kommen
auf Wunsch feste Abgleichzeiten (Minutentakt) und `aktion=geraete_holen`.

## Einrichten

1. Plugin installieren. Der Reiter **Einstellungen** öffnet sich; dabei
   werden die beiden Token (Sprechtoken, Aktionstoken) angelegt.
2. Im Reiter **Amazon-Anmeldung** anmelden (siehe unten).
3. Im Reiter **Geräte** „Geräteliste neu holen“. Jedes sprechfähige Gerät
   bekommt einen **Normalnamen** (klein, ä→ae, ö→oe, ü→ue, ß→ss, sonst `_`),
   z. B. „Küche Echo“ → `kueche_echo`. Diesen Namen verwenden Loxone und die
   Plugins. Zwei gleiche Namen bekommen `_2`; ein vergebener Normalname wird
   nie umbenannt.
4. Im Reiter **Echos und Ansagen** ein **Standardgerät** wählen und bei Bedarf
   eigene Gruppen anlegen (`unten = kueche_echo,wohnzimmer`).
5. Im Reiter **Geräte** eine **Testansage** schicken. Im Reiter **Test** geht
   die Testansage an das Standardgerät; ist keines eingestellt, wählt man das
   Gerät dort aus der Geräteliste (ohne Geräteliste bleibt der Knopf gesperrt
   und die Seite sagt, warum).
6. Im Reiter **Einbindung in Loxone** die Vorlagen herunterladen
   (`VI_alexang.xml` für die Statuszeile, `VQ_alexang.xml` für die Ansagen,
   `VQ_alexang_aktionen.xml` für Sperre und Routinen) und in Loxone Config
   importieren. Die dort gezeigten Adressen enthalten das Sprechtoken bereits.
   Die Bausteine der drei Baustein-Listen stehen fertig verbunden auf den Seiten
   „Alexa NG“, „Alexa NG Radio“ und „Alexa NG Lampen“ im
   [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt),
   einer gemeinsamen Projektdatei mit allen Plugin-Seiten und Vorlagen.
7. Im Reiter **Test** nachsehen: jede Zeile ist eine Frage; ein Haken nur für
   Gemessenes, ein Strich heißt „nicht feststellbar“, ein grauer Punkt
   „ausgeschaltet“. Ab Werk sind das Befehlsabo (Befehle über MQTT) und die
   Sperre aus Loxone ausgeschaltet; die Zusammenfassung zählt sie als
   „2 ausgeschaltet“, das ist kein Fehler.

Ist die Amazon-Anmeldung abgelaufen oder steht der Takt länger als
15 Minuten, steht über **jedem** Reiter ein roter Hinweisbalken mit dem Weg zur
Behebung.

### Sprachsichere Namen

* Für Ansagen aus Loxone und den Plugins zählt der **Normalname**, nicht die
  Aussprache. Gut sind kurze, eindeutige Namen, die nur ein Gerät meinen
  (`kueche`, `flur_oben`).
* Endet ein Normalname auf `_2`, heißen bei Amazon zwei Geräte gleich: dort
  eines umbenennen und die Geräteliste neu holen. Ein vergebener Normalname
  bleibt dabei stehen; `alle` und `gruppe` sind vergeben.
* Meldet Amazon ein Gerät nicht mehr (getauscht, entfernt), bleibt es im
  Reiter **Geräte** als „verschwunden seit …“ stehen. Darunter steht, wo sein
  Name noch eingetragen ist: Standardgerät, eigene Gruppen und die
  Ausgabeart „Alexa-NG“ aller anderen installierten Plugins (seit 1.0.23 aus
  der Plugin-Liste des LoxBerry; ohne lesbare Liste wie bisher die Plugins
  Sprachsteuerung lokal, Octopus Dynamic, Abfuhrkalender, Abfahrts-Assistent
  und Ferien und Feiertage), soweit ihre Konfiguration lesbar ist; gelesen
  werden nur die Gerätefelder der Sprachausgabe. Mit dem Knopf
  **„austragen“** (und dem Haken zur Bestätigung) verschwindet die Zeile, und
  der Normalname ist wieder frei; bis dahin antwortet ein Aufruf an das Gerät
  mit 404 `GRUND=GERAET_VERSCHWUNDEN`. Ein Gerät, das Amazon noch meldet, lässt
  sich nicht austragen.
* Für den Start einer Routine aus Loxone zählt nur der Name in der Freigabe.
  Spricht man eine Routine auch selbst, Sprachauslöser **ohne** Musik-,
  Sender- oder Genrewörter wählen (nicht „Radio an“, sondern z. B.
  „Loxone Abendlicht“) – sonst fängt Alexa sie als Musikwunsch ab.

### Amazon-Anmeldung Schritt für Schritt

Das Plugin sieht **nie** Ihr Amazon-Kennwort, Ihre E-Mail-Adresse oder einen
Zwei-Faktor-Code. Es gibt keinen Anmelde-Proxy. Gespeichert wird nur das
Erneuerungs-Token, in `amazon.json` mit den Rechten 0600; angezeigt wird es nie
wieder.

**Weg (b): Anmeldung im eigenen Browser — der Hauptweg** *(am echten Konto
erprobt am 01.10.2026)*

1. Reiter **Amazon-Anmeldung** → **„Anmeldung vorbereiten“**. Das Plugin
   erzeugt einen Einmalschlüssel (PKCE) und eine Geräte-Seriennummer; beides
   gilt 30 Minuten.
2. **„Anmeldeseite bei Amazon öffnen“**. Es öffnet sich ein neues Fenster
   direkt bei `www.amazon.de`. Dort melden Sie sich an — mit Ihrem Kennwort,
   Ihrer Zwei-Faktor-Bestätigung und gegebenenfalls einer Bot-Prüfung. Das
   alles bleibt zwischen Ihrem Browser und Amazon.
3. Danach zeigt Amazon eine **leere oder fehlerhafte Seite**. Das ist
   erwartet. Ihre Adresse beginnt mit `https://www.amazon.de/ap/maplanding`
   und enthält `openid.oa2.authorization_code=…`. Die **ganze Adresse**
   kopieren. (Steht sie nicht in der Adresszeile: F12 → Netzwerk → die
   Anfrage `maplanding` → Adresse kopieren.)
4. Zurück im Plugin die Adresse (oder nur den Code) in **„Umleitungsadresse
   oder Code“** einfügen und **„Code einlösen“** drücken — zügig, der Code
   gilt vermutlich nur wenige Minuten.
5. Das Plugin tauscht den Code bei Amazon gegen ein Erneuerungs-Token und
   prüft es sofort. Die Einmalmeldung sagt „Angemeldet“ oder nennt den Grund.
   Der Code wird weder gespeichert noch protokolliert.
6. Im Amazon-Konto erscheint ein Gerät **„LoxBerry Alexa-NG“**; dort lässt
   sich die Anmeldung auch widerrufen.

**Weg (a): Token einfügen — der Rückfall**

Nimmt Amazon den Weg (b) nicht an, erzeugen Sie ein Erneuerungs-Token
`Atnr|…` mit einem Werkzeug Ihrer Wahl auf Ihrem Rechner (Alexa2Lox nennt
`alexa-cookie-cli`) und fügen es im Feld **„Erneuerungs-Token“** ein. Das
Plugin prüft es sofort bei Amazon und speichert es **nur**, wenn Amazon es
annimmt. Ein leeres Feld löscht nichts.

**Abmelden:** „Bei Amazon abmelden und Token löschen“ (mit Rückfrage) meldet
das Gerät bei Amazon ab und löscht das Token. Scheitert die Abmeldung, bleibt
das Token stehen; mit dem Haken „Nur hier löschen“ wird es trotzdem entfernt —
dann das Gerät im Amazon-Konto unter *Geräte* von Hand austragen.

**Abgelaufen:** Lehnt Amazon das Token ab, antwortet der Endpunkt
`503 GRUND=ANMELDUNG_ABGELAUFEN`, `status/anmeldung` geht auf 0, der Reiter
Test wird rot, und es kommt **genau eine** LoxBerry-Benachrichtigung. Dann
erneut anmelden. Ein Ablaufdatum liefert Amazon nicht; die Seite nennt
deshalb nur „zuletzt von Amazon bestätigt“.

## Endpunkte

Adresse: `http://<loxberry>/plugins/alexang/`. GET und POST (lange Texte per
POST). Antwort `text/plain`, jede Antwort nennt `GRUND`.

Ohne Token, lesend:

| Aufruf | Antwort |
|---|---|
| `?aktion=status` (auch ohne `aktion`) | `ALEXANG;OK=1;ANMELDUNG=1;GERAETE=5;ONLINE=4;ALTER=37;ZAEHLER=512;LETZTE_OK=1;LETZTE_ALTER=842`; `OK=0`, wenn das Lebenszeichen älter als 15 min ist; ohne Anmeldung **503** `GRUND=ANMELDUNG` |
| `?aktion=geraete` | eine Zeile je Gerät, `GERAET;NAME=kueche;FAMILIE=ECHO;ONLINE=1;LAUT=35` — **ohne** Seriennummer |

Mit Token (`T` = Sprech- **oder** Aktionstoken, `A` = nur Aktionstoken):

| Aufruf | Token | Wirkung |
|---|---|---|
| `?selftest=1&token=T` | T | `SELFTEST;OK=1;TOKEN=OK` — prüft nur das Token, kein Amazon-Kontakt |
| `?aktion=sprechen&token=T&geraet=…&text=…[&laut=0-100][&ssml=1][&dringend=1]` | T | Ansage; `SPRECHEN;OK=1;GERAETE=2;TEILE=1;UNVERAENDERT=0` |
| `?aktion=ankuendigen&token=T&geraet=…&text=…[&titel=…]` | T | Ankündigung; ab Werk 409 `GRUND=ANKUENDIGEN_AUS` |
| `?aktion=lautstaerke&token=T&geraet=…&wert=0-100` | T | Lautstärke setzen |
| `?aktion=routine&token=A&name=…[&geraet=…]` | A | freigegebene Routine; mit Sprechtoken 403 |
| `?aktion=geraete&json=1&token=A` | A | Geräteliste als JSON mit Seriennummer und Typ (Fehlersuche) |
| `?aktion=geraete_holen&token=A` | A | Geräteliste neu abgleichen (seit 1.0.24); `GERAETE_HOLEN;OK=1;GERAETE=3;ONLINE=3`; höchstens alle 5 Minuten, sonst 429 `GRUND=GEBREMST;WARTE=<s>` |
| `?aktion=sperre&token=A&wert=1` bzw. `wert=0` | A | Sperre aus Loxone setzen bzw. aufheben; `SPERRE;OK=1;GESPERRT=1;UNVERAENDERT=0`; ab Werk 409 `GRUND=SPERRE_AUS` |
| `?aktion=musik_probe&token=A&geraet=…&nr=1-50` | A | Musik-Probe mit dem Sender Nummer `nr` aus der Senderliste; `MUSIK;OK=1;GERAET=kueche;ANBIETER=tunein;NR=1;SUCHE=EIGEN;UNVERAENDERT=0`; ab Werk 409 `GRUND=MUSIK_AUS` |
| `?aktion=musik_probe&token=A&geraet=…&sender=…[&anbieter=tunein\|amazon]` | A | dasselbe mit einem Sendernamen (Zusatz), Anbieter ab Werk `tunein` |
| `?aktion=musik_stopp&token=A&geraet=…` | A | Musik anhalten; `MUSIK;OK=1;GERAET=kueche;STOPP=1` |
| `?aktion=radio&token=A&zone=1-24\|alle&nr=0-50` | A | Radio je Zone: Sender Nummer `nr` aus der Senderliste in der Zone; `RADIO;OK=1;ZONE=2;NR=5;GERAET=kueche;ANBIETER=tunein;SUCHE=EIGEN;UNVERAENDERT=0;OFFLINE=0`; `nr=0` hält die Zone an wie `radio_stopp` (`STOPP=1`); ab Werk 409 `GRUND=RADIO_AUS` |
| `?aktion=radio_stopp&token=A&zone=1-24\|alle` | A | Radio der Zone anhalten; `RADIO;OK=1;ZONE=2;NR=0;GERAET=kueche;STOPP=1;UNVERAENDERT=0;OFFLINE=0` |
| `?aktion=radio_laut&token=A&zone=1-24\|alle&wert=0-100` | A | Lautstärke der Zone; `RADIO;OK=1;ZONE=2;WERT=30;GERAET=kueche;UNVERAENDERT=0;OFFLINE=0` |

**`geraet`** ist eine Kommaliste aus Normalnamen, `gruppe:<name>` oder `alle`;
der Amazon-Anzeigename wird ebenfalls angenommen. Ohne `geraet` gilt das
Standardgerät. Ein unbekannter Name ergibt **404** `GRUND=GERAET_UNBEKANNT` —
nie einen Rückfall auf „alle“. Gehört der Name einem verschwundenen Gerät
(Amazon meldet es nicht mehr), heißt der Grund `GERAET_VERSCHWUNDEN`, ebenfalls
mit 404. Geräte, die offline sind, werden ausgelassen
und gezählt (`OFFLINE=n`); sind alle offline, 503.

**`text`**: 1–1000 Zeichen UTF-8, ohne Steuerzeichen. `text=0` oder ein
leerer Text ergibt 200 `UEBERSPRUNGEN=1` (für den Statusbaustein). `<` oder
`>` nur mit `ssml=1`, und dann `<speak>…</speak>` mit höchstens 250 Zeichen.
**`dringend=1`** übergeht die Ruhezeit, nicht die Bremse.

**Antwortcodes:** 200 gesendet, leerer Text (`TEXT_NULL`) oder unverändert (Routine, Lautstärke, Musik) · 400 Parameter
falsch · 403 Token · 404 Gerät unbekannt · 409 Plugin aus bzw. nicht
freigegeben, Sperre aus Loxone (`GESPERRT`), Haus-Schalter `haus/ansage/ruhe` (`HAUS_RUHE`, seit 1.0.22, ab Werk aus) oder Ruhezeit (`RUHEZEIT`) – seit 1.0.12, bis dahin 200 · 429 Bremse (`BREMSE;WARTE=s`, `STUNDENGRENZE`) oder
derselbe Ansagetext binnen 5 s (`DOPPELT`, seit 1.0.12; bis dahin 200 `UNVERAENDERT`) · 503 Anmeldung
fehlt oder abgelaufen, Amazon gestört (`AMAZON`, `AMAZON_RATE`, `NETZ`,
`AMAZON_UNERWARTET`), beschäftigt · 500 interner Fehler.

Nach 20 Fehlversuchen mit dem Token je Absender und Stunde ist der Absender
eine Stunde gesperrt.

**`absender=<name>`** (freiwillig, `a–z`, `0–9`, `_`, `-`, höchstens 32
Zeichen) nennt das aufrufende Plugin. Der Reiter **Test** zählt je Weg
(HTTP, MQTT, Oberfläche), Adresse und Absender: ersten und letzten Aufruf,
heute, gesamt, davon gesendet, die übrigen nach Grund — nur Zähler, nie ein
Text oder Token. Ein ungültiger Name ergibt 400 `GRUND=ABSENDER`.

### Sperre aus Loxone

Ab Werk aus (Reiter **Echos und Ansagen**, Haken „Sperre aus Loxone annehmen“).
Loxone setzt sie etwa bei Abwesend, Gäste oder Schlafen:
`?aktion=sperre&token=<Aktionstoken>&wert=1`, aufheben mit `wert=0`, oder über
MQTT `alexang/befehl/sperre` mit `1`/`0` (Befehlseingang nötig). Gesperrt
antworten `sprechen` und `ankuendigen` mit `409 OK=0;UEBERSPRUNGEN=1;GRUND=GESPERRT` (bis 1.0.11 `200 OK=1`);
`dringend=1` geht durch. Lautstärke, Routinen und die Musik-Probe gelten
weiter. Der letzte Wert bleibt erhalten; nach einem Update ist er weg (er liegt
im Datenordner), dann gilt „offen“, bis Loxone ihn neu setzt — der Reiter
**Test** zeigt das als gelbe Zeile. Im Reiter **Einbindung in Loxone** erzeugt
**„Vorlage Aktionen erzeugen“** den virtuellen Ausgang „Alexa NG Aktionen“ mit dem
Befehl „Alexa Ansagen sperren“ (`VQ_alexang_aktionen.xml`, trägt das Aktionstoken).

Seit 1.0.22 kann mit einem eigenen Haken (ab Werk aus, Abschnitt Sperre aus Loxone)
auch der Haus-Schalter `haus/ansage/ruhe` aus Loxone eingehende Ansagen und
Ankündigungen anhalten: `409 OK=0;UEBERSPRUNGEN=1;GRUND=HAUS_RUHE`, auch mit
`dringend=1`, nur die Testansage geht durch; ohne Aussage des Schalters wird gesprochen (siehe „Neu in 1.0.22“).

### Routinen

Das Feld **„Routinen, die Loxone starten darf (z. B. Radio an)“** steht im
Reiter **Befehle und Musik** unter der eigenen Überschrift **Routinen**; je Zeile
ein Name oder Sprachauslöser, genau wie in der Alexa-App. Die Namen zeigt der
Reiter **Geräte** mit **„Routinen bei Amazon anzeigen“** — nur Name und
Sprachauslöser, über dieselbe Abfrage wie der Start, ohne Inhalt und ohne
Kennungen; die Spalte „freigegeben“ sagt, was schon eingetragen ist. Im Reiter
**Test** startet **„Freigegebene Routine jetzt starten“** eine Routine aus der
Liste auf einem gewählten Gerät; die Antwortzeile steht in der Meldung, ein
Neuladen der Seite löst nichts aus. Für Loxone liefert die Vorlage „Alexa NG
Aktionen“ (Reiter **Einbindung in Loxone**) je Routine der Freigabeliste einen
Befehl „Alexa Routine <Name>“ (`aktion=routine&name=<Name>`, URL-kodiert).

### Musik-Probe (Stufe 3)

Ab Werk aus (Reiter **Befehle und Musik**, Haken „Musik-Probe erlauben (an einem
Echo gemessen)“). Sie spielt einen Sender über die Suche des Echos
(`Alexa.Music.PlaySearchPhrase`) — eine **inoffizielle** Schnittstelle; an
einem Echo gemessen (02.10.2026, TuneIn, Ton nach etwa 3 s). Gespielt wird nur, was Amazon selbst bei TuneIn oder
Amazon Music findet: **kein beliebiger Stream, keine Adresse, keine eigene
MP3**.

* **Senderliste** (Reiter Befehle und Musik, eigene Überschrift „Sender (für
  Musik-Probe und Radio je Zone)“; sie gilt für beide und braucht keinen der
  Haken): je Zeile `Nummer = Sendername |
  anbieter`, Nummer 1–50, `anbieter` `tunein` oder `amazon` (ohne Angabe
  `tunein`). Hauptweg ist `nr=<Nummer>` — passend zu den Radiotasten 1–16 in
  Loxone; `sender=<Name>` ist der Zusatz. Eine unbekannte Nummer ergibt 404
  `GRUND=SENDER_UNBEKANNT`, `nr` und `sender` zugleich 400.
* **Ziel:** genau ein Gerät oder eine **Amazon-Gruppe** (Mehrraum-Musikgruppe
  der Alexa-App; sie wird als Ganzes angesprochen). Eine Kommaliste, `alle`
  und eigene Gruppen werden abgewiesen (`GRUND=EIN_ZIEL`).
* **Bremse:** eigene Stundengrenze (ab Werk 30, 10–240, getrennt von den
  Ansagen, darüber 429 `GRUND=MUSIK_STUNDENGRENZE`), derselbe Sender am
  selben Gerät innerhalb der Wiederholbremse ergibt `UNVERAENDERT`, eine
  besetzte Sperre 503 `BESCHAEFTIGT`.
* **429 von Amazon:** wie bei Radio je Zone kein zweiter Versuch. Die Antwort
  ist 503 `GRUND=AMAZON_RATE;WARTE=60`, und 60 s lang antworten Musik-Probe und
  Radio mit 429 `GRUND=AMAZON_PAUSE` (eine gemeinsame Musik-Pause); Ansagen
  gehen weiter.
* Vor dem Abspielen lässt das Plugin die Suchphrase von Amazon prüfen;
  `SUCHE=AMAZON` heißt, Amazon hat sie bereinigt, `SUCHE=EIGEN`, es galt die
  eigene Bereinigung.
* Im Reiter **Test**: Knöpfe **„Musik-Probe“** und **„Musik stoppen“** mit
  Auswahl aus der Senderliste und des Geräts.

### Radio je Zone (Stufe 3, mehrere Zonen nicht am Gerät erprobt)

Ab Werk aus (Reiter **Befehle und Musik**, Haken „Radio je Zone erlauben“). Es
baut auf dem direkten Musikbefehl der Musik-Probe auf; am Gerät belegt ist
ein Echo (Ton nach etwa 3 s). Mehrere Zonen gleichzeitig sind nur an einer
Amazon-Attrappe geprüft. Kein beliebiger Stream, keine Adresse, keine eigene
MP3.

* **Zonentabelle** (Reiter Befehle und Musik): je Zeile `Nummer = Ziel`, Nummer
  1–24. Ziel ist der Normalname eines Echos (`kueche`), `amazon:<name>` für
  eine Mehrraum-Musikgruppe der Alexa-App (als Ganzes angesprochen) oder
  `gruppe:<name>` für eine eigene Gruppe (jedes Gerät einzeln, nicht
  synchron). Eine unlesbare Zeile oder eine eigene Gruppe, die es nicht gibt,
  wird beanstandet; gespeichert wird dann nichts. Ein Ziel, das die
  Geräteliste nicht kennt, ergibt nach dem Speichern einen Hinweis und am
  Endpunkt 404.
* **Sender** nach Nummer aus der Senderliste (`nr=1-50`). **`nr=0` hält die
  Zone an** (wie `radio_stopp`, Antwort `STOPP=1`): Radiotasten in Loxone
  senden 0, wenn keine Taste gewählt ist – ein eigener Stopp-Taster ist dafür
  nicht nötig. Über MQTT gilt dasselbe für die Nutzlast `0`.
* **Alle gleich, jede anders:** `zone=alle` mit einem Sender — alle Zonen
  spielen denselben Sender; die Zonen gehen nacheinander mit mindestens 1 s
  Abstand hinaus. Je Zone ein eigener Aufruf gibt jeder Zone ihren eigenen
  Sender. Die Antwort auf `zone=alle` zählt:
  `RADIO;OK=1;ZONE=alle;NR=5;GERAET=alle;ANBIETER=tunein;SUCHE=EIGEN;ZONEN=3;GESENDET=3;UNVERAENDERT=0;OFFLINE=0;FEHLER=0`.
* **Bremsen:** derselbe Sender, ein Stopp oder dieselbe Lautstärke in
  derselben Zone binnen 60 s ergibt `UNVERAENDERT=1` und sendet nichts. Die
  Musik-Stundengrenze (ab Werk 30) gilt für alle Zonen zusammen und für den
  ganzen Befehl — reicht sie nicht, geht nichts hinaus (429
  `GRUND=MUSIK_STUNDENGRENZE`). Antwortet Amazon mit 429, hält das Plugin an:
  die übrigen Zonen werden nicht versucht (`OFFEN=n`), die Antwort sagt 503
  `GRUND=AMAZON_RATE;WARTE=60`, und 60 s lang antworten Radiobefehle und die Musik-Probe mit 429
  `GRUND=AMAZON_PAUSE`. Ein zweiter Versuch geschieht nicht.
* **Fehler:** 400 `ZONE`, `NR`, `WERT` · 404 `ZONE_UNBEKANNT`,
  `SENDER_UNBEKANNT`, `GERAET_UNBEKANNT`, `GERAET_VERSCHWUNDEN`, `GRUPPE_UNBEKANNT` · 409 `RADIO_AUS`
  · 429 `MUSIK_STUNDENGRENZE`, `AMAZON_PAUSE` · 503 `BESCHAEFTIGT`,
  `GERAETE_OFFLINE`, `AMAZON_RATE`, `AMAZON`, `NETZ`.
* **Sperre aus Loxone und Ruhezeit gelten für Radio nicht** (wie für die
  Musik-Probe).
* **Zustand:** Der Reiter **Test** zeigt je Zone, was zuletzt bestätigt
  gesendet wurde, und den letzten Befehl; über MQTT gehen flüchtig
  `alexang/radio/<zone>/sender` und `…/zustand`. „Bestätigt“ heißt: Amazon
  hat den Befehl angenommen — was der Echo tatsächlich spielt, meldet Amazon
  nicht.
* **Loxone:** Reiter **Einbindung in Loxone**, Schritt 10, mit allen Adressen
  je Zone und der Vorlage „Radio je Zone“ (virtueller Ausgang, je Zone
  Sender, Stopp und Lautstärke, dazu alle Zonen; trägt das Aktionstoken).
* Im Reiter **Test**: Knöpfe **„Zone abspielen“** und **„Zone stoppen“** mit
  Auswahl von Zone und Sender.

### Hue-Probe (Fassung 2)

Fassung 2 „Steuerung“ (Alexa schaltet Loxone, lokal ohne Cloud) soll eine
Hue-Bridge nachbilden. Gebaut wird sie erst, wenn gemessen ist, dass ein Echo
die Nachbildung erkennt. Diese Probe misst genau das. Ab Werk aus (Reiter
**Einstellungen**, Abschnitt Hue-Probe, Haken „Hue-Nachbildung
einschalten“).

* Mit Haken läuft ein eigener Dienst (`bin/ax_hue.php`, gestartet über
  `bin/hue_dienst.sh`; der Takt hält ihn ohne Haken an). Er beantwortet die
  Suche nach einer Bridge (SSDP auf UDP 1900, Gruppe 239.255.255.250) mit
  einer Antwort an den Suchenden und stellt auf einem eigenen Port (ab Werk
  **8380**, einstellbar 1024–65535) `description.xml` und die Hue-Schnittstelle
  `/api/<user>/lights` mit genau einer Lampe **„Loxone Probe“** bereit. Er sendet
  nie von sich aus ins Netz. Port 80 gehört dem LoxBerry-Webserver und bleibt
  unberührt.
* Schaltet ein Echo die Lampe, geht nur `alexang/hue_probe/ein` (`1`/`0`,
  flüchtig) über MQTT hinaus — **keine Verbindung zu Loxone-Steuerungen**.
* Ablauf: Haken setzen, Speichern (die Meldung sagt, ob der Dienst läuft); in
  der Alexa-App „Gerät hinzufügen“ → „Sonstiges“ (nicht „Philips Hue“: dort sucht die App eine
  echte Bridge; per Sprache fragt Alexa nur „Welche Art von Gerät suchst du?“ zurück);
  danach „Alexa, schalte Loxone Probe ein“; im Reiter **Test**, Abschnitt
  Hue-Probe, nachsehen: ob eine Suche angekommen ist (Absender-IP, Zeit), ob
  ein Echo die Beschreibung geholt, die Lampe abgefragt oder geschaltet hat
  (Zähler).
* Ehrlich: Echo-Geräte der neueren Generation unterstützen die lokale
  Hue-Suche zum Teil nicht mehr, manche nur auf Port 80. Kommt keine Suche an
  oder bleibt die Abfrage aus, ist das ein Messergebnis, kein Fehler des
  Plugins.
* Braucht die PHP-Erweiterung **sockets** (für den Beitritt zur SSDP-Gruppe);
  fehlt sie, endet der Dienst mit `SOCKETS_FEHLT`, und der Reiter Test zeigt es.

#### Eigene Netzadresse (Docker, Entscheidung Nr. 41)

Gemessen am 02.10.2026: das Echo suchte, bekam Antwort und holte
`description.xml` auf Port 8380 – die Lampen fragte es aber nie ab. Es braucht
die Bridge auf **Port 80**, und den hält der Webserver des LoxBerry. Deshalb
gibt es im Abschnitt Hue-Probe die **Art**:

* **auf dem LoxBerry (Port wie bisher)** – ab Werk, wie in 0.9.4;
* **eigene Netzadresse (Docker)** – das Plugin legt einen Container
  `lb-alexang-hue` an, mit **eigener IP im Heimnetz** (Netz
  `lb-alexang-macvlan`, macvlan an der gewählten Schnittstelle, ab Werk
  `eth0`) und zusätzlich am Docker-Netz `bridge`, damit er den MQTT-Broker auf
  dem LoxBerry erreicht. Dort lauscht die Nachbildung auf **Port 80** (HTTP)
  und **1900** (SSDP); `LOCATION` und `URLBase` nennen die eigene IP. Apache,
  Webport, Loxone-Adressen und die Dateien des LoxBerry bleiben unberührt.

Einrichten: Haken „Hue-Probe“, Art „eigene Netzadresse (Docker)“, **eigene IP**
eintragen (Muster `192.168.178.x`), Speichern. Die IP muss im Netz der
Schnittstelle liegen, darf nicht `.0`/`.255`, nicht die Adresse des LoxBerry
und nicht die des Routers sein und muss frei sein (beim Speichern mit ping
und ARP nachgesehen); sonst wird sie beanstandet, und nichts wird gespeichert.
In der Fritzbox muss sie **außerhalb des DHCP-Bereichs** liegen oder dort
reserviert sein. **Vom LoxBerry selbst ist die eigene Adresse nicht erreichbar
(macvlan) – das ist normal**; der Reiter Test fragt den Container über seine
Brückenadresse.

* Im Container läuft nur der eigene Dienst dieses Plugins (`bin/ax_hue.php`
  mit `bin/ax_hue_container.php`, nur lesend eingehängt) auf dem offiziellen
  Abbild `php:8.4-cli` mit den Erweiterungen sockets und pcntl. Das Abbild
  `lb-alexang-hue-php:<prüfsumme>` baut das Plugin beim ersten Mal am LoxBerry
  aus `bin/hue_docker/Dockerfile` – dafür braucht es Internet und einige
  Minuten; die Meldung sagt dann, dass der Vorgang im Hintergrund weiterläuft.
* Der Container läuft als Benutzer des Plugins, ohne Fähigkeiten
  (`--cap-drop ALL`), mit nur lesendem Dateisystem und `--restart
  unless-stopped`. Messstand und seine Konfiguration liegen unter
  `data/plugins/alexang/hue/`, die Protokollzeilen im Protokoll des Plugins.
* Anlegen, Neuanlegen (andere IP oder Schnittstelle) und Entfernen laufen nach
  dem Speichern im Hintergrund; der Takt sieht alle 5 Minuten nach und legt
  höchstens alle 10 Minuten neu an. Ohne Haken oder bei Art „auf dem
  LoxBerry“ werden Container und Netz entfernt; das Abbild bleibt (von Hand:
  `docker image rm lb-alexang-hue-php:<prüfsumme>`, der Name steht in der
  Meldung).
* Gründe im Reiter Test, je mit eigenem Text: Docker fehlt, kein Zugriff auf
  Docker, Docker-Dienst aus, IP belegt, Netz anlegen gescheitert (zum Beispiel
  weil schon ein anderes macvlan-Netz an derselben Schnittstelle hängt), Abbild
  bauen gescheitert, fremder Container oder fremdes Netz gleichen Namens (bleibt
  unberührt).
* Deinstallation und Update entfernen Container und Netz (nachgesehen, mit
  Meldung im Installationsprotokoll).

#### Lampen für Alexa (Fassung 2)

Alexa schaltet Lampen, die Loxone steuert – lokal, ohne Cloud und ohne Skill. Die Nachbildung zeigt einem Echo
die Lampen der **Freigabeliste** (Reiter **Hue**, Abschnitt „Alexa → Loxone“); ab Werk ist die Liste leer
und die Nachbildung aus. Am Echo gemessen (03.10.2026, eigene Netzadresse): die Probe-Lampe und Lampen der Liste
in allen drei Arten – siehe „Am Echo gemessen“ unter „Fassung 1.0.0“.

* **Je Lampe:** Name, wie Alexa ihn nennt (höchstens 32 Zeichen, eindeutig – Groß- und Kleinschreibung und Umlaute
  zählen gleich), Art **Schalter** (Steckdosen, Pumpen; die Alexa-App zeigt einen An-/Ausschalter), **Licht
  (an/aus)** (seit 0.9.7, für Lampen ohne Dimmen, damit Raumbefehle sie einschließen; die Alexa-App zeigt sie als
  Lampe, der Raumbefehl selbst ist nicht gemessen)
  oder **Dimmer**, Kürzel für das MQTT-Thema (`a`–`z`, `0`–`9`, `_`). Fehlt das
  Kürzel oder passt es nicht, wird es beanstandet, und ein Vorschlag aus dem Namen steht danach im Feld. Höchstens
  50 Lampen.
* **Tür, Tor, Garage, Alarm, Schloss** (auch `door`, `gate`, `lock`): solche Namen brauchen den Haken „bewusst
  freigeben“. Die Prüfung ist bewusst weit – auch „Monitor“ enthält „tor“; dann genügt der Haken.
* **Feste ID:** Jede Lampe behält ihre ID, auch beim Umbenennen; Alexa ordnet nach ihr. Umbenennen deshalb hier,
  speichern, in der Alexa-App neu suchen („Gerät hinzufügen“ → „Sonstiges“) – erst danach, falls nötig, den Namen in der Alexa-App ändern. Eine
  gelöschte ID wird nie wieder vergeben. ID 1 gehört der Probe-Lampe.
* **Art ändern:** Wird die Art einer Lampe geändert (Schalter, Licht, Dimmer), die Lampe in der Alexa-App löschen
  und danach neu suchen („Gerät hinzufügen“ → „Sonstiges“). Alexa merkt sich die Art je Gerät, in der App lässt sie sich nicht ändern (gemessen
  03.10.2026 am Echo).
* **Befehl an Loxone** (MQTT, flüchtig, nie retained):

  | Thema | Wert |
  |---|---|
  | `alexang/hue/<kürzel>/ein` | `1` ein, `0` aus |
  | `alexang/hue/<kürzel>/helligkeit` | nur Dimmer und nur, wenn Alexa eine Helligkeit setzt: `1`–`100` (Hue-Helligkeit 1–254, gerundet); `0` bei aus |

  „Alexa, Küche auf 50 Prozent“ sendet `ein` = `1` und `helligkeit` = `50`; „Alexa, schalte Küche ein“ sendet
  beim Dimmer nur `ein` = `1` (seit 0.9.7 – die Helligkeit wählt dann Loxone). Derselbe Wert binnen 2 s geht nur
  einmal hinaus; mehr als 10 Schaltbefehle je Lampe und Minute bekommen eine Fehlerantwort der Hue-Schnittstelle
  und stehen im Protokoll (mit Namen und Wert).
* **Zustand zurück:** Meldet Loxone `alexang/hue/<kürzel>/status` (`0`/`1`) und beim Dimmer
  `…/status_helligkeit` (`0`–`100`), zeigt Alexa den echten Zustand. Die Nachbildung abonniert beide Themen selbst
  (im Container über die Docker-Brücke). Ohne Rückmeldung gilt der zuletzt von Alexa gesetzte Wert.
* **Nur freigegebene Echos:** Im Feld „Nur diese Echos dürfen schalten“ stehen die IP-Adressen der Echos (Muster
  `192.168.178.x`, höchstens 20); leer heißt alle Geräte im Heimnetz. Anfragen anderer Adressen bekommen eine
  Fehlerantwort und werden im Reiter Test gezählt. `description.xml` und die Suche bleiben für alle offen – sie
  verraten keine Lampe.
* **Probe-Lampe** „Loxone Probe“ (eigener Haken, ab Werk an): bleibt neben den eigenen Lampen sichtbar, bis der
  Haken weg ist; sie schaltet weiter nur `alexang/hue_probe/ein`.
* **Einbindung in Loxone:** Zuerst die Vorlage **VI_alexang_hue.xml** einlesen – ihre Eingänge heißen wie die
  Namen, unter denen das MQTT-Gateway die Werte schreibt (`alexang_hue_<kürzel>_ein`, `…_helligkeit`; Abo
  `alexang/#`). Die Rückmeldung geht über einen virtuellen Ausgang an den UDP-Eingang des MQTT-Gateways
  (`/dev/udp/<LoxBerry>/<UDP-Eingang>`, Befehl `publish alexang/hue/<kürzel>/status 1`), Vorlage
  **VQ_alexang_hue.xml**. Die Baustein-Liste „Lampen für Alexa“ (Seite „Alexa NG Lampen“ im Musterprojekt)
  steht im Reiter „Einbindung in Loxone“; vor dem Aus-Eingang sitzt eine Flankenerkennung, kein NICHT.
* **Reiter Test:** je Lampe Zustand (mit Quelle Alexa oder Loxone), letzte Abfrage und letzte Schaltung (Zeit,
  Echo-Adresse, Wert), MQTT gesendet, nicht gesendet, wegen gleichen Werts unterdrückt oder gebremst; dazu die
  abgewiesenen Absender und die Lage des Abos für die Rückmeldung.

### Was Alexa NG lokal kann – und was nicht

Alexa NG arbeitet in beide Richtungen **ohne Skill, ohne eigene Cloud und ohne Fernzugriff auf den Miniserver**: Loxone → Alexa über die Amazon-Anmeldung (Ansagen, Lautstärke, Routinen, Radio), Alexa → Loxone über die Hue-Nachbildung im Heimnetz und MQTT. Fällt ein fremder Cloud-Dienst aus oder sperrt Loxone den Fernzugriff, schalten die Lampen weiter; die Ansagen hängen nur an Amazon.

- **Benennung:** keinen Raum- oder Gruppennamen der Alexa-App als Gerätenamen und keinen Namen, der nur aus einem Raumnamen besteht; kurze, eindeutige Namen. Neue Lampen in der Alexa-App suchen lassen („Gerät hinzufügen“ → „Sonstiges“, nicht „Philips Hue“; per Sprache fragte Alexa am 21.11.2026 an einem Echo Dot Max nur „Welche Art von Gerät suchst du?“ zurück), einige Minuten warten, notfalls die Alexa-App neu starten oder ihren Zwischenspeicher leeren. Nur ein LoxBerry mit eingeschalteter Nachbildung im Heimnetz.
- **Gerätearten:** Über Hue kennt Alexa nur Lampen und Steckdosen. Jalousien gehen nicht – „öffne/schließe“ versteht Alexa bei einer Lampe nicht (gemessen 18.11.2026), und ein Prozentwert unter einem Raumbefehl für Licht wäre gefährlich. Für Beschattung eine Lampe der Art Taster/Szene, die in Loxone eine Szene auslöst.
- **Lokal nicht möglich:** Sensoren als Auslöser von Alexa-Routinen, die Frage nach der Ist-Temperatur, ein echtes Thermostat, Tor oder Schloss mit gesprochenem Sicherheitscode. Das geht nur über einen Smart-Home-Skill mit Cloud oder über Matter; Matter ist nicht eingebaut.
- **Tor und Garage:** Namen mit Tür, Tor, Garage, Alarm oder Schloss brauchen den Haken „bewusst freigeben“. Ein Sicherheitscode wird nicht abgefragt – wer einen freigegebenen Echo erreicht, kann schalten.
- **aLoxBerry** ist ein Cloud-Skill mit eigener Bridge und vielen Gerätearten; Ansagen und Routinen aus Loxone löst es nicht aus. Wer beide nutzt: denselben Loxone-Baustein nicht in beiden freigeben.
- **Rezept Loxone → Alexa-Routine:** Routinen direkt aus Loxone starten (Freigabeliste, `aktion=routine`). Ob die Alexa-App eine Lampe dieser Nachbildung als Auslöser „Smart Home“ anbietet und eine Routine startet, sobald Loxone über `…/status` einen neuen Zustand meldet, ist nicht gemessen.
- **Rezept Alexa-Routine → Loxone:** in einer Routine eine Lampe der Art Schalter oder Taster/Szene als Aktion schalten; Loxone bekommt `…/ein`. Ob eine Taster-Lampe aus einer Routine sicher auslöst, ist nicht gemessen.

### Aus anderen Plugins

Diese Plugins haben die Ausgabeart **„Alexa-NG“** (dort ab Werk nicht
gewählt) und brauchen keine Vorlage:

| Plugin | ab Fassung |
|---|---|
| [Sprachsteuerung lokal](https://github.com/timanders22/LoxBerry-Plugin-Sprachsteuerung) | 0.11.12 |
| [Spotpreis Octopus](https://github.com/timanders22/LoxBerry-Plugin-Spotpreis-Octopus) | 1.1.18 |
| [Abfuhrkalender (AWM & iCal)](https://github.com/timanders22/LoxBerry-Plugin-AWM-Abfuhr) | 1.4.17 |
| [Abfahrts-Assistent](https://github.com/timanders22/LoxBerry-Plugin-Abfahrtsassistent) | 1.6.19 |
| [FerienFeiertage](https://github.com/timanders22/LoxBerry-Plugin-FerienFeiertage) | 1.2.18 |

Die Ausgabeart Alexa-NG tragen über das gemeinsame Sprachmodul inzwischen auch Spotpreis aWATTar (ab 1.2.33), Weissware (ab 0.9.38), Robonect (ab 1.1.17), Saugroboter-Valetudo (ab 1.1.14) und weitere Plugins. Wo ein Gerätename noch eingetragen ist (Reiter Geräte, Hinweis bei einem verschwundenen Gerät), liest Alexa NG seit 1.0.23 bei allen installierten Plugins nach (`data/system/plugindatabase.json`, je Plugin jede Konfigurationsdatei mit einem Block `tts`); die Tabelle nennt die fünf, die es liest, wenn die Plugin-Liste fehlt oder nicht lesbar ist.

Dort trägt man ein:

* **Gerät:** ein Normalname, eine Kommaliste, `gruppe:<name>` oder `alle`;
  leer = das Standardgerät von Alexa-NG.
* je nach Plugin eine **Lautstärke** (leer = bleibt).
* das **Sprechtoken** aus dem Reiter *Einstellungen* von Alexa-NG.

Das Plugin schickt die Ansage per **POST** an
`http://127.0.0.1[:Port]/plugins/alexang/index.php` mit `aktion=sprechen`,
`token`, `geraet` und `text`. Das Sprechtoken steht damit nur im Körper der
Anfrage, nie in einer Adresse, und wird dort **wie ein Kennwort** behandelt.
Als gesendet gilt nur `SPRECHEN;OK=1`; sonst nennen Protokoll und Reiter
*Test* des aufrufenden Plugins HTTP-Code und `GRUND`.

**Rückfall für fremde Plugins** mit einer URL-Vorlage (z. B. Ansagemodus
„eigene Vorlage“):

```
http://{ip}/plugins/alexang/?aktion=sprechen&token=<SPRECHTOKEN>&geraet={zones}&text={text}
```

Hier steht das Sprechtoken in der Adresse und kann im Zugriffsprotokoll des
Webservers landen — nur nehmen, wo es keine Ausgabeart „Alexa-NG“ gibt.
IP `127.0.0.1`, Zonen = Normalnamen (kommagetrennt, ohne Leerzeichen, oder
`gruppe:unten`). `{vol}` **nicht** verwenden — das Feld steht dort meist auf
dem Maß des Music Servers (8 %); eine Lautstärke fest mit `&laut=35` anhängen.

## MQTT

Präfix `alexang` (einstellbar). Gesendet mit `mosquitto_pub` direkt an den
Broker aus der LoxBerry-Konfiguration, nicht über den UDP-Eingang.

| Thema | Wert | retained |
|---|---|---|
| `alexang/status/ok` | 1/0 | nie |
| `alexang/status/ts` | Unix-Sekunden | nie |
| `alexang/status/zaehler` | 0…999 | nie |
| `alexang/status/befehle` | Befehlsbrücke: `1` läuft, `0` aus, `-1` gestört (sendet die Brücke) | nie |
| `alexang/status/anmeldung` | 1/0 | nie |
| `alexang/geraete/anzahl` | Zahl, `-1` = Geräteliste noch nicht geholt | ja |
| `alexang/geraete/online` | Zahl der Echos online, `-1` = Geräteliste noch nicht geholt (seit 1.0.6) | ja |
| `alexang/geraet/<name>/online` | 1/0 | ja |
| `alexang/geraet/<name>/lautstaerke` | 0–100, `-1` ohne Aussage | ja |
| `alexang/letzte/zeit` | Unix-Sekunden, `-1` = noch keine | ja |
| `alexang/letzte/geraet` | Normalname(n) | ja |
| `alexang/letzte/ergebnis` | 1/0, `-1` = noch keine | ja |
| `alexang/letzte/grund` | Grund, `-` ohne Grund | ja |
| `alexang/radio/<zone>/sender` | Sendernummer, zuletzt bestätigt gesendet; `0` nach Stopp | nie |
| `alexang/radio/<zone>/zustand` | `1` Start, `0` Stopp, zuletzt bestätigt gesendet | nie |
| `alexang/hue_probe/ein` | `1`/`0`: ein Echo hat die Lampe „Loxone Probe“ der Hue-Probe geschaltet | nie |
| `alexang/hue/<kürzel>/ein` | `1`/`0`: Alexa schaltet eine Lampe der Freigabeliste (Befehl an Loxone); Taster/Szene: `1`, gleich danach `0` | nie |
| `alexang/hue/<kürzel>/helligkeit` | nur Dimmer, wenn Alexa eine Helligkeit setzt: `1`–`100`; `0` bei aus (Befehl an Loxone) | nie |

Kein Thema geht leer hinaus. Ein Gerät, das aus der Amazon-Liste
verschwindet, bekommt einmal `-1` und bleibt im Reiter **Geräte** als
„verschwunden“ sichtbar. Ansagetexte, die Loxone über MQTT schickt, stehen
im Befehlsthema; das Plugin sendet sie nie selbst (unter Gateway Fassung 1
legt das Abo `alexang/#` dafür einen Eingang an).

**Gateway Fassung 1:** Das Abo `alexang/#` steht in `mqtt_subscriptions.cfg`.
**Gateway Fassung 2:** nichts eintragen, Datenpunkte anhaken. Der Reiter MQTT
sagt, welche Fassung läuft.

**Befehle** (Reiter MQTT, ab Werk aus) gehen seit 1.0.6 über die gemeinsame **Befehlsbrücke**: Haken
„Befehle über MQTT annehmen“; Ansagen, Ankündigungen, Lautstärke, Radio und Routinen brauchen dazu „Echos über
MQTT steuern“ (fehlt er in einer Konfiguration bis 1.0.5, gilt der Wert des ersten Hakens), Routinen außerdem
„Routine per MQTT erlauben“, Textbefehle (seit 1.0.21) außerdem „Textbefehl per MQTT erlauben“ und „Textbefehle
aus Loxone annehmen“ (Reiter Befehle und Musik). Jede Nachricht bekommt eine Quittung auf `alexang/befehl/<name>/quittung`
(`angenommen` oder `abgelehnt: <Grund>`, nie retained). Sperrzeiten: Routine und Textbefehl 10 s, sonst 0 s (die
Bremsen des Plugins gelten weiter). Die Brücke abonniert:

| Thema | Nutzlast |
|---|---|
| `alexang/befehl/<name>/sprechen` | Text |
| `alexang/befehl/<name>/ankuendigen` | Text (nur mit Freigabe) |
| `alexang/befehl/<name>/lautstaerke` | 0–100 |
| `alexang/befehl/gruppe/<g>/sprechen` | Text |
| `alexang/befehl/routine` | Name (nur mit eigenem Haken und Freigabe) |
| `alexang/befehl/textbefehl` | Name eines freigegebenen Textbefehls, nie ein Satz (nur mit beiden eigenen Haken und Freigabe; Standardgerät) |
| `alexang/befehl/<name>/textbefehl` | wie `alexang/befehl/textbefehl`, an diesen Echo statt an das Standardgerät (seit 1.0.21; nicht `alle`) |
| `alexang/befehl/sperre` | `1` sperren, `0` öffnen (nur mit Haken „Sperre aus Loxone annehmen“) |
| `alexang/befehl/geraete_holen` | `1` – Geräteliste neu abgleichen (seit 1.0.24; höchstens alle 5 Minuten, sonst Quittung `GEBREMST`) |
| `alexang/befehl/radio/<zone>` | Sendernummer; `0` oder `stopp` hält an; `<zone>` ist `1`–`24` oder `alle` (nur mit Haken „Radio je Zone erlauben“) |
| `alexang/befehl/radio/<zone>/laut` | 0–100 |

**Rückmeldung der Lampen** (Fassung 2): die Nachbildung selbst abonniert `alexang/hue/<kürzel>/status`
(`0`/`1`) und `alexang/hue/<kürzel>/status_helligkeit` (`0`–`100`); dafür braucht es den Befehlseingang nicht.

Zurückbehaltene (retained) Befehle werden **verworfen**, nicht ausgeführt.
Es gelten dieselbe Prüfung und Bremse wie am Endpunkt; das Ergebnis steht in
`alexang/letzte/*`.

Seit 1.0.6 **spiegelt** die Nachbildung eine Rückmeldung, die vom zuletzt gesendeten `…/ein` abweicht, einmal
auf `…/ein` zurück (höchstens dreimal je Lampe und Minute, danach zehn Minuten Pause) – damit wirkt ein zweites
„Alexa, … ein“ nach einem Ausschalten in der App.

## Sicherheit und Grenzen

* **Zwei Token.** Das **Sprechtoken** erlaubt Sprechen, Ankündigen und
  Lautstärke und gehört in Loxone und in die anderen Plugins. Das
  **Aktionstoken** erlaubt zusätzlich Routinen und die Geräteliste mit
  Seriennummern. Beide sind getrennt neu würfelbar; die Selbstprüfung ist rot,
  wenn sie gleich sind.
* **Routinen** nur aus der Freigabeliste (ab Werk leer). Eine Routine kann
  Schlösser öffnen oder Einkäufe auslösen — nur eintragen, was aus dem
  Heimnetz ausgelöst werden darf.
* **Nur amazon.de.**
* **Höchstens 60 Befehle je Stunde** ab Werk (10–240), Wiederholbremse 5 s (für Ansagen höchstens 5 s, dann `429 GRUND=DOPPELT`),
  mindestens 1 s zwischen zwei Aufrufen an Amazon. Musik-Probe und Radio je
  Zone zählen zusammen getrennt (ab Werk 30 je Stunde).
* **Sperre aus Loxone, Musik-Probe, Radio je Zone** und
  `sperre`/`musik_*`/`radio*` am Endpunkt nur mit dem **Aktionstoken**; alle
  ab Werk aus.
* **Ansagetexte stehen nicht im Protokoll**, nur ihre Länge. Ein Haken für
  die Fehlersuche schreibt sie gekürzt auf 60 Zeichen. Nie im Protokoll:
  Token, Cookies, csrf, Kundennummer, Seriennummern, Autorisierungscode.
* **Sicherung:** „Einstellungen sichern“ nimmt die Amazon-Anmeldung **nur mit
  Haken** auf (ab Werk aus) — die Datei ist dann ein Zugang zu Ihrem
  Amazon-Konto.
* **Hue-Probe** (ab Werk aus): wie eine echte Hue-Bridge ohne Anmeldung im
  Heimnetz erreichbar — jeder im Netz kann die Probe-Lampe schalten. Das
  bewirkt nur die flüchtige MQTT-Meldung `alexang/hue_probe/ein`, nichts an
  Loxone. Mit eigener Netzadresse liegt der Broker-Zugang aus `general.json`
  zusätzlich in `data/plugins/alexang/hue/hue_container.json` (0600), den der
  Container liest.
* Die Schnittstelle ist **inoffiziell**; Amazon kann sie jederzeit ändern.

### Wo Zugangsdaten liegen

| Datei | Inhalt | Rechte |
|---|---|---|
| `config/plugins/alexang/amazon.json` | Erneuerungs-Token, Seriennummer der Anmeldung | 0600 |
| `config/plugins/alexang/alexang.json` | Einstellungen, beide Token | 0600 |
| `config/plugins/alexang.backup*.json` | Zweitschriften für Upgrades | 0600 |
| `data/plugins/alexang/sitzung.json` | Sitzungscookies, csrf | 0600 |
| `data/plugins/alexang/pkce.json` | offene Anmeldung, höchstens 30 min | 0600 |

Die Deinstallation hält das Befehlsabo und die Hue-Probe an, entfernt Container und Netz der Hue-Probe auf eigener Netzadresse, meldet das Gerät bei Amazon ab
(scheitert das, steht eine Warnung im Installationsprotokoll), räumt die
zurückbehaltenen MQTT-Themen ab und löscht die Zweitschriften.

## Am Gerät belegt (01.10.2026)

- **Anmeldung Weg (b)** am echten Amazon-Konto: Code eingelöst, Token
  gespeichert, Cookies getauscht, Geräteliste geholt (ein sprechfähiges
  Gerät, drei andere ausgelassen).
- **Ansage an ein Gerät** (`sprechen`, ein Echo):
  `SPRECHEN;OK=1;GERAETE=1;TEILE=1;UNVERAENDERT=0;OFFLINE=0`, die Ansage kam an.
- Damit auch: die curl-Erweiterung ist vorhanden, der Cookie-Tausch
  und der csrf-Weg funktionieren.
- **Hue-Probe auf eigener Netzadresse** (03.10.2026, Fassung 0.9.5): Abbild am
  Gerät gebaut (etwa 2,5 Minuten), Container lief, ein Echo suchte, holte
  `description.xml`, fragte die Lampe 7-mal ab und schaltete sie 2-mal; die
  Alexa-App fand „Loxone Probe“, `alexang/hue_probe/ein` wurde 2-mal gesendet.
- **Lampen für Alexa** (03.10.2026, Fassung 0.9.6): die Alexa-App fand einen
  Schalter und einen Dimmer der Liste; ein, aus und dimmen kamen als MQTT an.
  Den Schalter zeigt die App als An-/Ausschalter, den Dimmer als Licht.

## Noch am Gerät zu messen

1. Weg (b) im Einzelnen: wie lange gilt der Code, welcher Name erscheint im
   Amazon-Konto?
2. Textgrenze je Teil (angenommen 250 Zeichen), SSML, Aussprache von Umlauten,
   Zahlen, Uhrzeiten.
3. Mehrere Geräte zugleich, Verhalten bei „Nicht stören“, bei laufender
   Musik, an Amazon-Gruppen und am Echo Show.
4. Ankündigen: Gong, Anzeige, Voraussetzung „Ankündigungen erlaubt“.
5. Tatsächliche Rate-Grenze bei Amazon.
6. Laufzeit von Token und Cookies im Alltag.
7. Routine mit Umlauten im Namen.
8. Abmelden: verschwindet das Gerät aus dem Konto, ist das Token danach
   ungültig?
9. Loxone: Text über `<v>` am virtuellen Ausgang, Kodierung, Antwortzeit.
10. MQTT-Gateway: kommen die Themen am Miniserver an?
11. Musik-Probe: spielt ein Sender nach Nummer (TuneIn, Amazon Music) auf
    einem Echo und auf einer Amazon-Gruppe, hält „Musik stoppen“ an, wie
    genau muss der Name sein, nimmt Amazon die Prüfung der Suchphrase an
    (`SUCHE=AMAZON`)?
12. Sperre aus Loxone: setzt Loxone sie zuverlässig (HTTP und MQTT)?
13. Verschwundene Geräte: Hinweis nach einem Echo-Tausch; sind die
    Konfigurationen der Nachbar-Plugins am Gerät lesbar (seit 1.0.23 alle
    installierten Plugins aus `data/system/plugindatabase.json`)?
14. Radio je Zone: eine Zone, dann alle; mit einem zweiten Echo zwei Zonen
    mit verschiedenen Sendern gleichzeitig; eine Amazon-Gruppe als Zone
    (synchron?); Stopp und Lautstärke je Zone; ab wie vielen Befehlen je
    Minute Amazon mit 429 antwortet.
15. Radiotasten: kommt ohne gewählte Taste `nr=0` an (Reiter Logdateien,
    Zeile `RADIO_STOPP von …, nr=0 als Stopp`), und hält die Zone an?
16. Hue-Probe: kommt die Suche eines Echos an (Absender-IP), holt er
    `description.xml`, findet die Alexa-App „Loxone Probe“, schaltet „Alexa,
    schalte Loxone Probe ein“ die Lampe (Zähler, MQTT `hue_probe/ein`)? Ist
    Port 8380 am Gerät frei, und reicht er dem Echo, oder braucht er Port 80?
    (Gemessen 02.10.2026: Suche und `description.xml` ja, Abfrage nein.)
17. Hue-Probe auf eigener Netzadresse: baut das Plugin das Abbild am Gerät,
    legt es Netz und Container an (`docker ps`), findet das Echo die
    Nachbildung auf Port 80 der eigenen IP und fragt es die Lampe ab, kommt
    `hue_probe/ein` über die Brücke beim Broker an? (Gemessen 03.10.2026: ja.)
18. Lampen für Alexa (Fassung 2): findet die Alexa-App zwei Lampen der Liste
    (Schalter und Dimmer), kommen `hue/<kürzel>/ein` und `…/helligkeit` beim
    Broker und am Miniserver an, zeigt Alexa nach einer Rückmeldung aus
    Loxone den echten Zustand, und wie verhält sich ein Echo, dessen Adresse
    nicht freigegeben ist? (Gemessen 03.10.2026: Schalter und Dimmer
    gefunden, ein, aus und dimmen kamen als MQTT an.)
19. Seit 0.9.7: zeigt die Alexa-App eine Lampe der Art „Licht (an/aus)“ als
    Licht, und schließt „Alexa, Licht aus“ im Raum sie ein? Sendet „Alexa,
    schalte <Dimmer> ein“ nur `ein` und „auf 40 Prozent“ genau `ein` und
    `helligkeit` = `40`? (Gemessen 03.10.2026: die App zeigt „Licht (an/aus)“
    nach Löschen und neuem Suchen als Lampe; Dimmer „ein“ sendet nur `ein`.
    Der Raumbefehl ist nicht gemessen.)
20. Seit 1.0.6 (MQTT): kommen Ansagetexte mit Umlauten und Leerzeichen über den UDP-Eingang 11884 und die
    Brücke unverändert an, auch der Text aus dem Status-Ausgang TQ? Sendet eine Radiotaste `3` (nicht `3.0`)?
21. Taster/Szene: sieht Loxone den Puls 1 → 0 sicher als Flanke (Monoflop)?
22. Spiegeln der Rückmeldung: wirkt ein zweites „Alexa, … ein“ nach einem Ausschalten in der App, und entsteht
    keine Schaltschleife?
23. Hue-Fehler 901 (ab Werk aus): wie führt die Alexa-App eine Lampe danach – nur einmal „reagiert nicht“?
    (Gemessen 21.11.2026 an einem Echo Dot Max mit der Sperre aus Loxone: Alexa sagt „Ich konnte das Testlicht nicht
    einschalten …“, drei Befehle abgewiesen, kein MQTT. Wie die App die Lampe danach führt, ist nicht gemessen.)
24. Befehlsbrücke als loxberry gegen den echten Broker; Dauer eines Radio-Befehls an alle Zonen gegen die
    Wächtergrenze von 180 s.
25. Haus-Schalter als Sperre (1.0.22, ab Werk aus): hält ein gesetzter `haus/ansage/ruhe` am echten Broker eine
    Ansage aus Loxone und eine von einem Nachbar-Plugin an, und wie lange braucht das Lesen am Gerät?

## Voraussetzungen

- Amazon-Konto auf amazon.de mit mindestens einem Echo
- PHP mit curl-Erweiterung (LoxBerry-Standard)
- Paket **mosquitto-clients** (wird bei der Installation mitinstalliert)
- Nur für die Hue-Probe (ab Werk aus): die PHP-Erweiterung **sockets** (am
  LoxBerry unter PHP 7.4 vorhanden), ein freier TCP-Port (ab Werk 8380) und
  UDP 1900
- Nur für die Hue-Probe auf eigener Netzadresse: **Docker** mit Zugriff für den
  Benutzer loxberry, Netztreiber macvlan, Internet beim ersten Anlegen (Abbild
  `php:8.4-cli`), eine freie IP im Heimnetz

## Lizenz

MIT — siehe [LICENSE](LICENSE).
