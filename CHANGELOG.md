# Changelog

Format angelehnt an „Keep a Changelog“. Versionsnummern im Schema
**JJMMTTNN**: Datum plus laufende Nummer des Tages (26101101 = erste
Version am 11.10.2026). Neue Einträge kommen unter „Unveröffentlicht“;
bei der Veröffentlichung wird daraus die nächste Version.

## [Unveröffentlicht]

## [26122301] — 2026-12-23

**Vor dem Update lesen:**

- **BilDaBooky kommt jetzt als fertiges Image.** Bisher hat jede Installation das Image selbst gebaut. Wer schon eine hat, steigt **einmal** um: eigene `docker-compose.yml` sichern, die neue Datei holen, eigene Werte übertragen, `docker compose pull && docker compose up -d`. Daten, Konten und Einstellungen bleiben, solange der Projektordner seinen Namen behält. Ein `APP_KEY` aus der alten Datei muss mit. Schritt für Schritt: `installation/betrieb.md`, „Umstieg von einer selbst gebauten Installation“. **`git pull` bricht ohne diese Schritte ab**, wenn die `docker-compose.yml` angepasst ist.

### Neu

- **Fertiges Image als Normalfall:** Für eine Installation genügt die Datei `docker-compose.yml`. Der erste Start lädt das Image (gut 200 MB) von `ghcr.io`, statt es minutenlang zu bauen. Updates kommen mit `docker compose pull && docker compose up -d`; die eigene Compose-Datei bleibt dabei unverändert.
- **Jeden Montag aktuelle Patches:** GitHub baut das Image der neuesten Version wöchentlich neu, mit den Patches für PHP, Debian und die PHP-Pakete. Ein Update lohnt sich deshalb auch ohne neue Versionsnummer.
- **Image prüfbar:** Am Image hängen Stückliste (SBOM) und Herkunftsnachweis. Wie man sie ansieht, steht in `SECURITY.md`.
- **Selbst bauen** geht weiter, mit `docker-compose.build.yml`. Anleitung: `installation/docker.md`, „Selbst bauen“.
- **Zustand auf einen Blick:** `docker ps` und die Oberfläche von DSM zeigen, ob die Anwendung antwortet (Zustandsprüfung in `docker-compose.yml`).
- **Eigene Bücher der Lehrkräfte (Admins):** Ganz unten in der Bibliothek steht für Admins eine eingeklappte Liste der eigenen Bücher aller anderen Lehrkräfte und Admins, je Person geordnet. Bisher durften Admins diese Bücher öffnen, fanden sie aber nicht.
- **Abgemeldet mitten im Buch:** Endet die Anmeldung, während der Editor offen ist (Sitzung der Klasse vorbei, Passwort geändert), sagt ein Fenster Bescheid. Nach dem erneuten Anmelden im selben Tab öffnet sich das Buch wieder, und Text, Sticker und eine angefangene Zeichnung sind wieder da. Der Entwurf liegt nur in diesem Tab und nur für dieses Konto.

### Geändert

- `docker-compose.yml` lädt `ghcr.io/steffenmai-maidigital/bildabooky:latest`; `build: .` ist entfallen. Wer Updates selbst bestimmen will, trägt bei beiden Diensten eine Versionsnummer ein.
- **Zurück zu einer älteren Version:** Statt eines selbst gebauten Images trägt man die alte Nummer ein, Docker lädt sie von `ghcr.io`. Die Datenbank von vor dem Update gehört weiter dazu.
- **Einstellungen: alles oder nichts.** Passt eine Angabe nicht (z. B. ein Gruppenname, den es im Verzeichnis mehrfach gibt), wird nichts gespeichert, und alle Eingaben bleiben stehen, auch entfernte Haken. Bisher war der Rest schon gespeichert. Nur das Passwort des Servicekontos muss man dann noch einmal eingeben.
- **Cara bei gesperrtem Konto:** Sie sagt, wer das Konto wieder freigibt, statt „Prüf deine Angaben“. Nach zu vielen Versuchen rät sie zu warten.
- **Telefon:** Benutzer, Klassen, Fächer und Versionen der Kinder stehen als Karten untereinander statt in einer Tabelle zum Querschieben. Der Editor hat zwei Kopfzeilen, damit Titel und „Lesen“ immer erreichbar sind.
- Klassenlisten: höchstens 60 Kinder auf einmal. Sind es mehr oder ist eine Zeile zu lang, sagt das eine Meldung, und die Liste bleibt stehen. Bisher fielen solche Zeilen still weg.
- Lehrkraft löschen: Die Seite nennt vorher Klassenbücher und Vorlagen, die mit gelöscht würden, und verweist auf „Konto aktiv“.
- Demo-Modus: Die Anmeldeseite sagt dazu, dass eine Lehrkraft die Klasse freischaltet, bevor sich die Demo-Kinder anmelden können.
- Titelseite neuer Bücher: Lange Titel sind kleiner und laufen nicht mehr über „von …“.
- Sicherung: Fotos und Töne werden ohne erneutes Komprimieren abgelegt. Das geht deutlich schneller, vor allem auf einem NAS.
- Vorlage für die Datenschutzerklärung: nennt jetzt auch die Anmelde-Sitzungen (60 Tage), die Anmeldekarte, das Cookie für die Sprache und die Frist für entfernte Medien.
- **Caras Schwanz:** Schläft sie eingerollt, liegt der Schwanz jetzt vorn um die Pfoten und läuft unter dem Kinn spitz aus. Vorher war er ein gleich dicker Strich, der wie eine zweite Umrisslinie aussah und rechts überstand.
- **Caras Sätze durchgesehen** (Sinn und Sprache, alle vier Sprachen): Die Bibliothek sagt bei Tipps für den Editor dazu „Im Buch …“. Benutzerliste: Kinder mit 🪪 haben eine Anmeldekarte, die man neu druckt. Auf der Anmeldeseite gibt bei vergessenem Passwort die Lehrkraft oder der Admin ein neues. Im fremden Buch heißt es „Das ist das Buch von …“. Dazu kleinere Sprachfehler („doppeln“ → mit „Doppeln“ kopieren, „drin“, „Farbvorschau“ → „Unter „Farben“ …“, Fehlersatz „Etwas stimmt nicht.“). Englisch: Der Knopf „Schlafen legen“ heißt „Let her sleep“ statt „Put to sleep“ (bei Tieren „einschläfern“), Französisch „Laisser dormir“.
- **Neue Gestaltung.** Bücher stehen als Bücher im Regal: Ein Tipp auf den Titel öffnet das Buch, der wichtigste Knopf ist farbig, Teilen ist ein ruhiger Schalter mit Häkchen. Anmeldung, leere Bibliothek und Fehlerseiten gehören zum selben Bild. Farben und Logo der Schule wirken weiter; die Akzentfarbe bleibt auch als Schrift lesbar, zum Beispiel Gelb oder Dunkelgrün.
- **Eigene Schriften auf jedem Gerät:** Bisher nahm jedes Gerät seine eigenen Schriften, und dasselbe Buch sah auf iPad, Windows und Chromebook verschieden aus. Jetzt liefert BilDaBooky die Schriften mit (SIL Open Font License, siehe `THIRD-PARTY-NOTICES.md`), auch in der HTML-Datei zum Mitnehmen. **Vorhandene Bücher sehen in der Schrift etwas anders aus**; Größe und Zeilenabstand bleiben, und Texte brauchen fast nie mehr Zeilen als bisher auf dem iPad.
- **Editor:** Werkzeuge haben eigene Farben, Schrift und Stil zeigen sich selbst („Aa“ in jeder Schrift, ein dickes und ein schräges „A“ statt „B“ und „I“). Am hochkant gehaltenen Tablet liegen die Werkzeuge unten, die Seite ist dadurch größer. Beim Malen verschwinden alle Leisten, die nicht zum Malen gehören. Am Telefon rückt das ausgewählte Teil über das Blatt mit den Eigenschaften. Auf niedrigen Bildschirmen (Chromebook, iPad quer mit Tableiste) rücken die Werkzeuge zusammen oder stehen zweispaltig, damit alle acht sichtbar bleiben.
- **Kopfzeile am Telefon und am hochkant gehaltenen Tablet:** eine Zeile plus Menü. Sprache, Hell/Dunkel und Abmelden liegen hinter dem Knopf mit dem Anfangsbuchstaben.
- **Cara verdeckt nichts mehr:** Auf der Anmeldeseite liegt sie auf dem Regalbrett, am Telefon am Ende der Seite, im Editor neben der Buchseite.
- **Anmeldekarten:** Karte und Anmeldeseite zeigen dieselben Zeichen und dasselbe Wort (🙂 Benutzername, 🔑 Passwort), damit Leseanfänger sie wiederfinden. Auf eine A4-Seite passen acht Karten statt sechs.
- **Einstellungen:** Sprungmarken zu den Abschnitten, und „Speichern“ bleibt beim Rollen sichtbar.
- Der Sitzungscode ist groß genug für die Tafel.

### Behoben

- Der Zeitplan-Container stoppt sauber. Bisher wartete Docker 10 Sekunden und beendete ihn dann hart, auch mitten in einer Sicherung.
- Editor: Scheiterte das Speichern einer Zeichnung (z. B. kein WLAN), war sie weg. Jetzt bleibt sie im Malmodus, und „Fertig“ versucht es erneut.
- Editor: Schloss man die Tonaufnahme mit Escape oder einem Tipp daneben, lief das Mikrofon weiter. Jetzt geht es immer aus, und ein Tipp daneben schließt das Fenster nicht mehr.
- Editor: Wechselte man die Seite, während ein Foto hochlud, verschwand es; eine Zeichnung landete auf der falschen Seite. Beides kommt jetzt auf die Seite, auf der es begonnen wurde.
- Editor am Telefon: „Nicht gespeichert“ war unsichtbar. Fehler stehen jetzt als Streifen unter der Kopfzeile.
- Editor: Die aktuelle Seite in der Seitenleiste und die gewählte Farbe waren nicht mehr markiert.
- Editor: Ein geleerter Titel ergab eine Fehlermeldung (jetzt „Ohne Titel“), und ein Titel ging verloren, wenn man sofort auf „Lesen“ tippte.
- Klassenbuch: Speicherten zwei Kinder dicht hintereinander zweimal dieselbe Seite, konnte eine eigene Änderung verloren gehen.
- Wurde die Sitzung der Klasse verlängert, lud die Seite der Kinder zur alten Endzeit trotzdem neu. Jetzt fragt die Uhr nach und läuft weiter.
- Doppelt getippt: „Starten“ legte zwei Versionen einer Aufgabe an, „Neues Buch“ zwei Bücher und „Anlegen“ die Klassenliste doppelt. Formulare gehen jetzt nur einmal ab, und je Kind und Aufgabe gibt es genau eine Version.
- Klassenliste: Brach das Anlegen mittendrin ab, blieb eine halbe Klasse ohne Zugangsdaten zurück. Jetzt werden alle Kinder angelegt oder keines.
- „6 von 5 Kindern haben angefangen“: Die Übersicht der Versionen zählt nur noch Kinder der Klasse.
- Sommerferienmodus mit jährlicher Wiederholung: War BilDaBooky länger als ein Jahr aus, lag der nächste Termin schon in der Vergangenheit, und neue Schülerkonten wären gleich wieder gelöscht worden.
- Vor dem Löschen einer Klasse und vor dem Sommerferienmodus: Lässt sich die Sicherung nicht vollständig schreiben (z. B. Platte voll), wird nichts gelöscht.
- `bildabooky:prune-media` lässt die Medien eines Buchs unangetastet, wenn sich eine seiner Seiten nicht lesen lässt.
- Einstellungen speichern: Antwortet das Schulverzeichnis nicht, wartet nur noch, wer speichert. Die Datenbank bleibt frei, Kinder arbeiten weiter.
- Lesbarkeit: „Gespeichert“ im Editor, Abzeichen in der Akzentfarbe und im Dunkelmodus „Löschen“ und die Stempel haben genug Kontrast (WCAG AA).
- Barrierefreiheit: Die Form eines neuen Buchs lässt sich mit der Tastatur wählen, Farben haben Namen für Bildschirmleser, alle Felder unter „Benutzer“ und „Konto“ eine verknüpfte Beschriftung.
- Benutzerliste: Bei Admins, die unterrichten, fehlten die Klassen. Bei Kindern steht kein Hinweis zur Zwei-Faktor-Anmeldung mehr.
- Datum und Port in den Einstellungen sehen aus wie die übrigen Felder; am Telefon ragt nichts mehr seitlich heraus.
- Drucken: Bei hochkant angelegten Büchern fehlte auf A4 je nach Browser das untere Fünftel jeder Seite.
- Klassen, Benutzer und Versionen der Kinder: Am Rechner standen die Spalten der Tabellen durcheinander.
- Editor am Tablet: Beim Öffnen war die Buchseite links und rechts abgeschnitten.
- Editor: Der Hinweis, dass die Lehrkraft das Buch zurückgegeben hat, verdeckte den Titel auf der Buchseite. Er steht jetzt als Streifen darüber.
- Tastatur: Jedes Feld und jeder Knopf zeigt deutlich, wo man gerade ist.
- `/favicon.ico` ergab einen Fehler 404, und auf dem Startbildschirm von iPad und iPhone fehlte das Symbol.

### Sicherheit

- **Aktuelle PHP-Pakete:** Für Laravel und weitere PHP-Pakete im Image vom 20.11.2026 sind inzwischen Schwachstellen bekannt. Diese Version enthält die aktuellen Fassungen (Laravel ab 13.49). Auch beim Selbstbauen kommen die Pakete jetzt mit jeder neuen Version frisch; bisher konnten sie bei einem Update aus dem Zwischenspeicher von Docker stammen.
- **Keine persönlichen Angaben im Fehlerprotokoll:** Bei Datenbankfehlern standen die Werte der Abfrage im Protokoll und unter **Hilfe → Letzte Fehler**, zum Beispiel Namen und Passwort-Hashes. Beides ist behoben; auch ältere Einträge erscheinen dort ohne diese Werte. Wer Protokolle weitergibt, die vor dem Update entstanden sind, prüft sie vorher.
- **Rechte aus Verzeichnisgruppen:** Ist eine Gruppe mit vollständigem DN eingetragen, zählt nur noch genau dieser DN, nicht mehr eine andere Gruppe mit passendem Namen.
- **Container mit weniger Rechten:** Die Container behalten nur die Rechte, die der Start braucht (`cap_drop`, `no-new-privileges` in `docker-compose.yml`). Datenbank, Schlüssel und auch ältere Sicherungen sind auf dem Host nicht mehr für alle lesbar.
- **Demo-Konten nach dem Demo-Modus:** Wer erst mit `DEMO_MODE: "true"` startet und dann auf Normalbetrieb umstellt, behielt Lehrkräfte und Kinder mit bekanntem Passwort. Beim Start im Normalbetrieb bekommen solche Konten jetzt ein neues Passwort, und die Demo-Lehrkräfte werden gesperrt; der Hinweis steht im Protokoll des Containers. Selbst geänderte Passwörter bleiben.
- **Anmeldung mit Schulkonto gilt höchstens 10 Stunden.** Bisher lief eine offene Sitzung weiter, auch wenn das Konto im Verzeichnis längst gesperrt war. Absenden und Speichern gehen eine Stunde länger, damit nichts verloren geht. Eigene Konten der Anwendung sind nicht betroffen.
- **Anmeldebremse:** Alle Schreibweisen eines Schulkontos zählen zusammen.
- **Keine Auskunft über Namen:** Falsches Passwort, unbekannter Name und nicht freigegebene Klasse ergeben dieselbe Meldung nach gleicher Rechenzeit. Der Hinweis, die Lehrkraft zu fragen, steht jetzt bei jeder abgewiesenen Anmeldung.
- **Zwei-Faktor-Anmeldung:** Ein eingerichteter zweiter Faktor lässt sich nicht mehr aus einer zweiten offenen Sitzung überschreiben.
- **Passwortwechsel während der Anmeldung:** Wird das Passwort geändert, während jemand noch den Code eingibt, beginnt die Anmeldung von vorn.
- **Passwort ändern** ist gebremst wie die übrigen Bestätigungen im Konto (5 Fehlversuche, dann 5 Minuten Pause).
- Die Kopfzeile `X-Forwarded-Prefix` wird nicht mehr ausgewertet.
- Bei einem Fehler im Einstellungsformular gelangt das Passwort des Servicekontos nicht mehr in die Sitzungsdatei auf dem Server.
- **Logo als SVG:** Dateien mit Skripten, Verweisen oder eingebetteten Inhalten werden abgelehnt. Bisher waren sie nur beim Anzeigen entschärft.

### Dokumentation

- **Installation, Update, Rückweg und Umstieg neu beschrieben** (`installation/`, deutsch und englisch), für Docker, Synology und QNAP. Berichtigt: Ein Neubau holte entgegen der Anleitung nicht immer aktuelle PHP-Pakete.
- Neuer Abschnitt **Testsystem** in `installation/betrieb.md`.
- README: neuer Anfang mit Bild und einem Befehl zum Ausprobieren, dazu, wofür BilDaBooky nicht gedacht ist. Fremde Bestandteile stehen in `THIRD-PARTY-NOTICES.md`.
- `SECURITY.md`: unterstützte Version, wöchentlicher Neubau, Prüfung des Images. **Rat: Protokolle aus der Zeit vor 26112001 einmal löschen**, sie können Teile von Verzeichnis-Passwörtern enthalten: `docker exec bildabooky sh -c 'rm -f storage/logs/laravel*.log'`.
- `CONTRIBUTING.md`: Fehler, Ideen und Fragen jederzeit als Issue (neue Vorlage für Fragen), Code von eingeladenen Mitwirkenden, dazu die Prüfungen auf GitHub.
- „Image“ statt „Abbild“ in Texten, Anleitungen und Kommentaren.
- Berichtigt: Seiten verschiebt man mit ◀ ▶, geteilt wird unter dem Buch; der Sommerferienmodus löscht die Klassen ab Werk mit, die Sicherung davor heißt `…_before-summer-holiday.zip`.
- Administratorhandbuch: vom Demo-Modus in den Betrieb, Lehrkraft löschen oder sperren.

## [26112001] — 2026-11-20

### Neu

- **Cara, die Begleiterin:** Eine schwarze Katze unten rechts ersetzt den Fuchs-Helfer Rua. Sie schläft, bis man sie antippt. Das erste Antippen sagt das Passende zur Seite oder begrüßt, jedes weitere gibt den nächsten Tipp passend zu Rolle und Ansicht. Von sich aus spricht sie nur als Antwort auf eine Handlung: nach dem Speichern („Gespeichert.“, nach Ernstem „Erledigt.“), bei einer Fehlermeldung und im Buch nach Aktionen (Foto, neue Seite, Abgabe, letzte Seite …). Sie hat keine Meinung, nur Fakten; alle Texte sind neu, auf Deutsch, Englisch, Französisch und Spanisch. Figur und Verhalten: `docs/CARA.md`.
- Cara mit der Tastatur: Enter oder Leertaste weckt sie, die Pfeiltasten verschieben sie, Escape schließt die Blase. Im Dunkelmodus und in der Leseansicht hat sie eine feine helle Lichtkante.
- **Konto aktiv:** Admins sperren unter **Benutzer** → Person Konten von Lehrkräften und Admins mit dem Haken „Konto aktiv“, ohne sie zu löschen (das eigene Konto nicht). Ein gesperrtes Konto kommt nicht hinein, weder mit eigenem Passwort noch über das Schulverzeichnis, und eine laufende Sitzung endet bei der nächsten Aktion. Die Benutzerliste zeigt „Konto gesperrt“. Neue Spalte `users.active`; beim Upgrade sind alle Konten aktiv.
- **Entfernte Fotos, Zeichnungen und Töne werden gelöscht:** Steht ein Medium auf keiner Seite irgendeines Buchs mehr (auch keiner Version, Vorlage oder Kopie), löscht die nächtliche Aufgabe `bildabooky:prune-media` Datei und Datensatz nach 30 Tagen. Die Frist beginnt mit dem ersten Lauf ohne Bezug; wird das Medium vorher wieder eingesetzt, entfällt sie. Die Anzahl steht im Protokoll. Neue Spalte `media.unused_since`.

### Geändert

- **Fuchs → Begleiterin:** Spalte `users.fox` heißt jetzt `users.companion`, die Einstellung `fox_enabled` heißt `companion_enabled`, die Adresse `PUT /account/fox` heißt `PUT /account/companion`. Die neue Migration `rename_fox_to_companion` stellt beim Start um, jede Wahl bleibt: Wer den Fuchs ausgeschaltet hatte, hat Cara aus; war er zentral aus, bleibt Cara zentral aus. Der Browser übernimmt „Schlafen legen“ und die Lage einmal. Liste alt → neu in `docs/RENAMING.md`.
- Im Editor und in der Leseansicht sagt Cara die Erfolgsmeldung selbst (z. B. „Kopie angelegt.“), weil diese Ansichten oben keine Meldung zeigen.
- „freie Software (AGPL-3.0)“ im Footer und Caras Link zum Quellcode führen ohne `SOURCE_URL` zum Projekt auf GitHub (Standard 03).
- Bessere Lesbarkeit: dunklere Farben für Hinweistexte, Links, blaue Knöpfe und Warnknöpfe (Kontrast nach WCAG AA).
- Auf Telefonen und Tablets sind Knöpfe, Menüs, Filter und Haken mindestens 44 px hoch.
- Leseansicht am Telefon: Die Kopfzeile zeigt nur die Zeichen (‹, ⛶, ✏️, ✅), der Titel bleibt lesbar. Mit „weniger Bewegung“ wechseln die Seiten ohne Gleiten.
- Hilfe → Kurzanleitung: neue Zeilen zum Konto (Kinder) und zu Sprache und Hell/Dunkel.
- Bibliothek: Der Hinweis zur Klasse ist im Dunkelmodus dunkel und am Telefon ein Kasten statt einer umbrochenen Pille.
- **Notzugang angeglichen (Standard 09):** `bildabooky:admin-password` setzt nur noch lokale Admins zurück (bei Schulkonten nützte das nichts) und legt einen lokalen Admin an, wenn es keinen gibt, z. B. wenn alle Admins aus dem Schulverzeichnis kommen. Ein gesperrtes Konto ist danach wieder aktiv. `--disable-2fa` bleibt.
- **Gruppen im Schulverzeichnis eindeutig:** Beim Speichern der Einstellungen werden Gruppe der Lehrkräfte, Gruppe der Admins und die Gruppen mit Zwei-Faktor-Pflicht im Verzeichnis nachgeschlagen. Ein Name, den es genau einmal gibt, wird als vollständiger DN gespeichert. Gibt es ihn mehrfach (gleicher Name in verschiedenen OUs), meldet das Feld den Fehler und der alte Wert bleibt. Ist das Verzeichnis aus oder nicht erreichbar, bleibt die Eingabe, wie sie ist.
- Hilfe → Kurzanleitung: Zeilen zu eigenen Büchern, zum Sperren von Konten und zur Sicherung.

### Entfernt

- Cara spricht nicht mehr nach Zeit: keine Begrüßung beim Laden, kein Hinweis nach 3 Minuten Ruhe, kein Erklär-Hinweis nach 40 Sekunden (er ist jetzt ein gewöhnlicher Tipp), kein Wartesatz beim Absenden eines Formulars (`data-no-fox` hat keine Wirkung mehr), keine Sprüche.

### Behoben

- Auf Tablet-Breite lag die schlafende Cara auf der Fußzeile, wenn die Seite nicht scrollt (z. B. Anmeldung). Die Fußzeile lässt die Ecke jetzt frei.
- Editor: Die Rückfrage beim Aufheben des Teilens zeigte „:titel“ statt des Buchtitels.
- Editor: Knöpfe ohne Text (↶, ⚙️ …) verloren nach dem ersten Tooltip ihren Namen für Bildschirmleser.
- Sommerferien-Vorschau: richtige Einzahl und Mehrzahl („1 Klasse“).
- Ein Seitenelement mit ungültiger Art (z. B. `type: true`) wird verworfen statt gespeichert.

### Sicherheit

- **Sicherungsdateien nicht für alle lesbar:** Die ZIP-Dateien in `backups` entstehen mit den Rechten `0640` (wie LinkHub). Zum Prüfen oder Kopieren auf dem Host `sudo` verwenden.
- **Anmeldung der Kinder:** Ist die Klasse gerade nicht freigegeben, kommt sofort „keine Sitzung freigegeben“, ohne das Passwort zu prüfen. Bisher verriet diese Meldung, dass das Passwort stimmte, und Mitschüler konnten sich außerhalb des Unterrichts gegenseitig aussperren.
- **Kürzere Sperre für Kinder, Knopf „Sperre aufheben“:** Nach 10 falschen Passwörtern ist ein Kind 5 Minuten gesperrt (Lehrkräfte und Admins weiter 30 Minuten). Wer die Person verwaltet, hebt die Sperre unter **Benutzer** → Person auf, ohne ein neues Passwort zu vergeben.
- **„Lehrkräfte dürfen sich selbst in Klassen eintragen“ ab Werk aus:** Sonst kann sich jede Lehrkraft in jede Klasse eintragen und dort Kinder samt Büchern löschen. Bestehende Installationen behalten ihre Einstellung (eine Migration schreibt „an“ fest, wenn der Schalter nie gespeichert wurde).
- **Passwort des Servicekontos geht nicht mehr an fremde Server:** Ändert man unter Einstellungen → Anmeldung Server, Port, Verschlüsselung oder Servicekonto, ohne das Passwort neu einzugeben, gilt das alte nicht mehr. Bisher schickte „Verbindung testen“ es an den neuen, womöglich fremden Server (auch das Passwort aus `docker-compose.yml`). Nach einem Serverwechsel das Passwort also neu eintragen.
- **Keine Passwörter mehr im Fehlerprotokoll:** War das Schulverzeichnis nicht erreichbar, stand der Anfang des eingegebenen Passworts im Stacktrace von `laravel.log`. Passwort-Parameter sind jetzt als sensibel markiert, und `docker/php.ini` setzt `zend.exception_ignore_args = On` und `display_errors = Off`.
- **Schulverzeichnis mit Zeitlimit je Abfrage:** Ein Server, der die Verbindung annimmt und nicht antwortet, blockiert die Anmeldung nicht mehr unbegrenzt.
- **Bestätigung im Konto gebremst:** Passwort bzw. App-Code zum Ausschalten der Zwei-Faktor-Anmeldung und für neue Wiederherstellungscodes: nach 5 Fehlversuchen 5 Minuten Pause; ein App-Code gilt nur einmal.
- **Schulverzeichnis: Die Gruppe der Lehrkräfte ist Pflicht.** Bisher wurde bei leerer Gruppe jedes Verzeichniskonto Lehrkraft, in Schulverzeichnissen also auch Schülerkonten. Jetzt kommen nur Mitglieder der Gruppe der Lehrkräfte oder der Admins hinein, und ohne Gruppe lässt sich das Verzeichnis nicht einschalten. **Wer die Gruppe bisher leer hatte:** unter Einstellungen → 9 die Gruppe der Lehrkräfte eintragen. Bis dahin melden sich mit dem Schulkonto nur Mitglieder der Admin-Gruppe an; die Einstellungsseite weist darauf hin. Eigene Konten sind nicht betroffen.
- Eine geänderte Zwei-Faktor-Stufe wirkt sofort, nicht erst nach der nächsten Anmeldung (z. B. Beförderung zum Admin, wenn für Admins Pflicht gilt). Wer als Admin die Pflicht für Admins einschaltet, richtet danach gleich seinen zweiten Faktor ein.
- Die Hilfe ist erst erreichbar, wenn das Startpasswort geändert und ein vorgeschriebener zweiter Faktor eingerichtet ist (Standard 09); vorher gehen nur Konto und Abmelden.
- Die eigene Zwei-Faktor-Anmeldung lässt sich nicht mehr unter „Benutzer“ zurücksetzen (das ging ohne Passwort und an einer Pflicht vorbei); dafür ist die Seite **Konto** da.
- Anmeldekarten: Das selbst gewählte Passwort einer Lehrkraft oder eines Admins wird nicht mehr lesbar hinterlegt. Die Karte mit dem Startpasswort entfällt mit dem ersten eigenen Passwort; bei Kindern bleibt die Karte wie bisher aktuell.
- Datei zum Mitnehmen und Kopien enthalten nur Fotos und Töne, die auf einer Seite stehen. Ein entferntes Foto wandert nicht mehr mit.
- Leseansicht, Datei zum Mitnehmen und Bibliothek maskieren Buchinhalte und Fachnamen im Skript vollständig. Ein Text wie `<!--<script>` kann die Seite nicht mehr stören.
- „Protokoll leeren“ prüft das Admin-Recht zusätzlich im Controller.
- **Sicherung im Browser ohne App-Schlüssel:** Die Sicherung zum Herunterladen (**Klassen → Sicherung**) enthält `.app_key` nicht mehr. Wer die Datei bekommt, kann damit die Zwei-Faktor-Geheimnisse und die Passwörter der Anmeldekarten nicht entschlüsseln. Der Schlüssel liegt auf dem Server in `/data/.app_key` und gehört getrennt aufbewahrt; die Sicherungen auf dem Server (nächtlich, vor dem Löschen einer Klasse, vor dem Sommerferienmodus) enthalten ihn weiter. Ein Hinweis an der Download-Stelle sagt das.
- **Sicherung nur per Knopf mit Passwort:** Die Sicherung zum Herunterladen entsteht nur noch per Formular (POST mit CSRF-Schutz) und mit dem eigenen Passwort bzw. bei Schulkonten einem Code aus der Authenticator-App, gebremst wie im Konto (5 Fehlversuche → 5 Minuten, ein App-Code gilt nur einmal, gemeinsame Bremse). Schulkonten ohne Zwei-Faktor-Anmeldung bekommen einen Hinweis statt des Formulars. `GET /backup` liefert keine Sicherung mehr, sondern führt zum Formular; ein Link oder eingebettetes Bild kann so keine Sicherung mehr auslösen.
- **Passwortwechsel beendet die anderen Sitzungen:** Nach dem eigenen Passwortwechsel sind alle anderen Sitzungen der Person beendet, die eigene bleibt. Setzt eine Lehrkraft oder ein Admin das Passwort zurück (auch über „Neues Passwort“ beim Bearbeiten oder den Notzugang), enden alle Sitzungen dieser Person. Die Anmeldeseite sagt dann „Dein Passwort wurde geändert“. Technisch: Laravels `AuthenticateSession` vergleicht je Anfrage den Passwort-Hash.
- **Eigene Bücher von Lehrkräften nur für Eigentümerin und Admins:** Ein eigenes Buch einer Lehrkraft oder eines Admins (kein Klassenbuch, keine Vorlage, kein Buch eines Kindes) sehen, ändern, drucken, mitnehmen, kopieren und löschen nur sie selbst und die Admins; das gilt auch für Fotos, Töne (`/media/…`), Vorschau und Protokoll. Bisher reichte es, in derselben Klasse zu unterrichten. Teilt die Eigentümerin das Buch „mit der Lehrkraft“, lesen es die anderen Lehrkräfte der Klasse, „mit der Klasse“ auch die Kinder; ändern dürfen sie es nicht. Klassenbücher, Vorlagen und Bücher der Kinder bleiben für alle Lehrkräfte der Klasse offen.

### Dokumentation

- `SECURITY.md` beschreibt die bekannte Folge des Standardwerts von `TRUSTED_PROXIES`: Geräte im internen Netz können ihre Adresse vortäuschen und die Anmeldebremse je Adresse umgehen; wer das vermeiden will, trägt nur die IP des Reverse Proxys ein.
- `docs/CARA.md` ersetzt `docs/RUA.md`. README, Benutzer- und Administratorhandbuch, Architektur, Sicherheit, Überblick, CONTRIBUTING (Glossar: Begleiterin = companion) und `docs/RENAMING.md` sind angepasst.

## [26101802] — 2026-10-18

### Dokumentation

- Beiträge: Fehler, Ideen und Fragen als Issue melden; Pull Requests sind derzeit nur für eingeladene Mitwirkende möglich (`CONTRIBUTING.md`).

## [26101801] — 2026-10-18

### Neu

- Rua lässt sich verschieben: mit Maus oder Finger an jede Stelle ziehen, der Browser merkt sich die Lage (auch über Seitenwechsel und Größenänderungen). Ein kurzer Tipp befragt ihn weiter; die Sprechblase klappt zur freien Seite.
- Rua lobt passend zum Anlass: nach Löschen, Passwort, Zwei-Faktor, Token, Sicherung, Abbrechen oder Abmelden nur schlicht „Erledigt.“, sonst wie bisher mit Bild. Erkannt wird der Anlass von einer neuen Middleware (`FoxOccasion`) an Methode und Route der abgeschickten Aktion.
- Rua hilft bei Fehlern und beim Warten: Kommt eine Seite mit einer Fehlermeldung zurück, sagt er „Gegenwind. Versuch es nochmal, ich bleib an Deck.“ oder „Da fehlt noch etwas. Schau dir das markierte Feld an.“ (auf Anmelde-, Konto-, Passwort- und Zwei-Faktor-Seiten ohne Bild); dauert das Absenden eines Formulars länger als 0,7 s, sagt er „Die Ruder sind im Wasser …“. Formulare mit `data-no-fox` lässt er in Ruhe.

### Geändert

- Repository nach den Gepflogenheiten offener Projekte: Verhaltenskodex (`CODE_OF_CONDUCT.md`), Vorlagen für Fehlermeldungen, Vorschläge und Pull Requests; Sicherheitslücken lassen sich direkt vertraulich melden. Die Werkzeuge der Betreuer (Release, Tests, Prüfungen) liegen nicht mehr im öffentlichen Repo.
- **Englische Namen im Code (Standard 10):** Klassen, Methoden, Variablen, Routen, Ansichten, CSS-/JS-Namen, Datenbankspalten, gespeicherte Werte, Einstellungsschlüssel, Befehle und Dateien heißen jetzt englisch; die Oberfläche bleibt unverändert (Deutsch, Englisch, Französisch, Spanisch). Die vollständige Liste alt → neu steht in `docs/RENAMING.md`.
  - **Automatische Umstellung:** Die neue Migration `rename_to_english` stellt beim ersten Start die Datenbank um: Spalten (`users.fuchs` → `users.fox`, `books.freigabe` → `books.sharing`, `book_logs.seite`/`aktion` → `page`/`action`, `class_leader.klassenlehrkraft` → `is_class_teacher`, `class_session_extensions.alt_ende`/`neu_ende` → `old_end`/`new_end`), gespeicherte Werte (Rollen `leiter`/`ersteller` → `teacher`/`pupil`, Buchart `eigen`/`klasse`/`vorlage` → `own`/`class`/`template`, Teilen `privat`/`klasse`/`lehrkraft` → `private`/`class`/`teacher`, Format `hoch`/`quadrat`/`quer` → `portrait`/`square`/`landscape`, Medien `bild`/`ton` → `image`/`audio`, Schriften und Formen auf den Seiten, Zwei-Faktor-Stufen `pflicht`/`aus` → `required`/`off`), Einstellungsschlüssel (z. B. `fuchs_aktiv` → `fox_enabled`, `sommer_datum` → `summer_date`, `sitzungspflicht` → `session_required`, `ldap_gruppe_leiter` → `ldap_group_teacher`, `mfa_leiter` → `mfa_teacher`, `impressum_link` → `imprint_url`) und die Einträge des Änderungsprotokolls. Sie ist idempotent: auch eine alte Sicherung wird beim nächsten Start nachgezogen. `app:upgrade` legt vorher wie immer eine Sicherung an.
  - **Neue Adressen, alte leiten um:** z. B. `/anmelden` → `/login`, `/buecher/…` → `/books/…`, `/klassen` → `/classes`, `/benutzer` → `/users`, `/einstellungen` → `/settings`, `/konto` → `/account`, `/hilfe` → `/help`, `/impressum` → `/imprint`, `/datenschutz` → `/privacy`, Handbücher `/hilfe/handbuch/benutzer` → `/help/manual/user`. Alle alten Seitenadressen leiten dauerhaft (301) um, die Abfrage bleibt erhalten (alte Parameter wie `?klasse=` gelten weiter) — Lesezeichen, Anmeldekarten und Links bleiben gültig.
  - **Einmal neu anmelden:** Die Daten der Sitzung haben neue Namen; nach dem Update meldet sich jeder einmal neu an.
  - **Befehle:** `bildabooky:admin-passwort` heißt jetzt `bildabooky:admin-password` (Option `--2fa-aus` → `--disable-2fa`), `bildabooky:sicherung` → `bildabooky:backup`, `bildabooky:domain-leeren` → `bildabooky:clear-domain`, `bildabooky:sommerferien` → `bildabooky:summer-holiday` (Optionen `--vorschau`/`--jetzt` → `--preview`/`--now`). Die alten Namen und Optionen gelten weiter.
  - Was der Browser sich merkt (Rua schläft, Lage, eingeklappte Bereiche, zuletzt benutzte Sticker, Sprache), wird beim ersten Aufruf unter dem neuen Namen übernommen.
- Anleitungen: Abschnitt zu einem Tunnel-Dienst entfernt; die Hilfe bei „Zu viele Weiterleitungen“ ist jetzt allgemein für vorgeschaltete Proxys formuliert.
- **Der Fuchs heißt jetzt Rua:** ein Wikinger-Fuchs aus einem norwegischen Fjorddorf, den die Iren in Dyflin „Rua“ (der Rote) nannten. Alle Fuchs-Texte sind neu in seiner Stimme — kurz, warm, ermutigend, mit höchstens einem Bild vom Meer; bei Passwörtern, Zwei-Faktor und Datenschutz nüchtern. Auf der Anmeldeseite stellt er sich vor. Neue Zeichnung mit Umhang, Fibel, Runen-Amulett und schiefem Ohr (aus dem gemeinsamen Standard). Übersetzungen in Englisch, Französisch und Spanisch angepasst.

### Behoben

- Rua hat keinen grauen Kasten mehr hinter sich: allgemeine Knopf-Regeln (z. B. im Dunkelmodus) gaben der Figur eine Fläche; jetzt hat sie ausdrücklich keine.
- **Fuchs reagiert wieder auf Klicks und Fingertipps:** `.fox-figure { all: unset }` setzte auch `pointer-events` zurück, die Figur erbte `none` vom Rahmen – echte Klicks gingen durch den Fuchs hindurch (Skript-Klicks per `.click()` zeigten den Fehler nicht). `pointer-events: auto` steht jetzt direkt dahinter.

## [26101701] — 2026-10-17

### Neu
- **Zwei-Faktor-Richtlinie je Gruppe** (Einstellungen → 8): für Admins und Lehrkräfte getrennt Pflicht, wählbar oder aus; Gruppen des Schulverzeichnisses mit Pflicht; Ausnahme je Person unter Benutzer → Bearbeiten. `REQUIRE_2FA_ROLES` ist nur noch der Startwert. Schulkonten bestätigen Ausschalten und neue Wiederherstellungscodes mit einem aktuellen App-Code statt Passwort.
- **Handbücher** unter Hilfe → Handbücher: Benutzer, Administrator, Architektur, Sicherheit, Überblick (neu unter `docs/`), als formatierte Seiten; Hilfe-Seite nach dem gemeinsamen Standard (System zeigt Anmeldeart und eigenes Konto, Changelog als Seite).
- **Anmeldung über das Schulverzeichnis** (Standard 09): Lehrkräfte und Admins können sich zusätzlich mit ihrem Schulkonto anmelden — Active Directory, Samba, Univention oder OpenLDAP. Einrichtung unter **Einstellungen → 9** (Server, Port, LDAPS/STARTTLS, Suchbasis, Servicekonto, Gruppe der Lehrkräfte, Gruppe der Admins) mit Knopf **„Verbindung testen“**. Das Konto entsteht beim ersten Anmelden; Rolle (Lehrkraft/Admin) kommt aus den Gruppen, Klassen und Fächer ordnet der Admin wie gewohnt zu. Kinder haben immer eigene Konten; eigene Konten für Lehrkräfte funktionieren weiterhin.
- Benutzerliste zeigt Schulkonten mit Kennzeichen; für sie gibt es kein Passwort und keine Anmeldekarte in BilDaBooky, unter **Konto** entfällt „Passwort ändern“. **Hilfe → System** zeigt die Anmeldeart.
- `werkzeuge/symbole.py` prüft, dass es für jedes Emoji der Oberfläche eine Twemoji-Grafik gibt (gemeinsamer Standard für alle Projekte).
- Hell/Dunkel: Umschalter (◐) oben rechts; ohne Wahl folgt die Oberfläche der Systemeinstellung. Editor, Leseansicht, Anmeldekarten und Druck bleiben hell.
- Testsystem-Kennzeichnung: `TEST_MODE: "true"` zeigt oben das Banner **TESTSYSTEM** und einen Hinweis unter **Hilfe → System**.
- Downgrade-Schutz beim Start (`php artisan app:upgrade`): Versionsabgleich, Sicherung der Datenbank nach `/data/backups/` vor jeder Änderung, Migrationen. Ist die Datenbank neuer als das Abbild, startet der Container nicht.

### Geändert
- Das Docker-Abbild enthält die PHP-Erweiterung `ldap`.
- Nummerierung der Einstellungen: 9 Anmeldung über das Schulverzeichnis, 10 Impressum und Datenschutz.
- Einstellungen für das Erscheinungsbild heißen wie in den anderen Projekten (`brand_company_name`, `brand_logo_path`, `brand_footer_text`, `brand_accent_color`, `brand_header_color`, `brand_background_color`). Vorhandene Werte werden beim Update automatisch übernommen.
- Der Scheduler läuft als `www-data`.

### Behoben
- Docker-Bau: Leserechte der Dateien werden im Abbild gesetzt — auch wenn der Bauhost die Dateien mit Modus 600 ablegt (sonst „Forbidden“ wegen unlesbarer `.htaccess`).

### Dokumentation
- Anleitungen nach `installation/` verschoben (`docker.md`, `synology.md`, `betrieb.md`, englisch unter `installation/en/`), neu: `reverse-proxy.md` für DSM, Nginx Proxy Manager, nginx, Caddy und Cloudflare Tunnel.

## [26101105] — 2026-10-11

### Geändert
- `APP_URL` mit `https://` wird jetzt als feste öffentliche Adresse verwendet: Alle Links (CSS, JS, Formulare, Anmeldekarten) entstehen mit dieser Adresse und https — auch hinter Proxy-Ketten, die intern „http“ melden (z. B. ein vorgeschalteter Proxy vor Nginx Proxy Manager). Bisher galt das nur für die Domain aus den Einstellungen, die weiterhin Vorrang hat. Mit `http://…` (Standard) bleibt alles wie bisher.

### Dokumentation
- Synology-Anleitung: Hilfe bei „Zu viele Weiterleitungen“ hinter mehreren Proxys und bei Seiten ohne Gestaltung hinter Proxys.

## [26101104] — 2026-10-11

### Neu
- Klassenlehrkraft: Der Admin kennzeichnet beim Anlegen einer Klasse oder später unter „Klasse bearbeiten“ die verantwortliche Lehrkraft (★, auch mehrere je Klasse; eine Lehrkraft kann es in mehreren Klassen sein). Reine Kennzeichnung ohne zusätzliche Rechte: Sie steht in der Klassenliste vorne, in den Klassenbereichen der Lehrkräfte und bei den Kindern oben in der Bibliothek („Klasse 4a · ★ Klassenlehrkraft: …“).
- Klasse löschen löscht jetzt auch ihre Kinder mit allen Büchern, Fotos, Tonaufnahmen und Protokolleinträgen sowie Klassenbücher und Aufgaben der Klasse. Bestätigung durch Eintippen des Klassennamens, vorher automatische Sicherung; Lehrkräfte und ihre eigenen Bücher bleiben.
- Sommerferienmodus löscht standardmäßig auch die Klassen (abwählbar): Das neue Schuljahr beginnt leer, Lehrkräfte, Admins und Fächer bleiben erhalten.
- Lehrkräfte tragen sich selbst in Klassen ein („Klassen → Weitere Klassen → Hier unterrichte ich“), wählen ihre Fächer, ändern sie später („Meine Fächer“) oder tragen sich aus. In den Einstellungen abschaltbar.
- Anmelde-Sitzungen für Kinder: Lehrkräfte der Klasse schalten die Anmeldung frei (60, 120, 180 Minuten oder bis zu einem Tag in den nächsten 7 Tagen, dann bis 17 Uhr) — mit Pflicht-Grund. Kinder melden sich mit Passwort und dem 6-stelligen Sitzungscode an; das ersetzt bei ihnen die Zwei-Faktor-Anmeldung (Lehrkräfte und Admins behalten sie). Alle Lehrkräfte der Klasse sehen laufende Sitzung, Code und angemeldete Kinder und können sie mit Grund vorzeitig beenden — die Kinder werden dann abgemeldet. Verlauf mit Gründen und Anmeldungen 60 Tage, danach automatisch gelöscht. Status in der Bibliothek der Lehrkraft und in der Klassenliste; in den Einstellungen abschaltbar. Code-Raten wird gebremst (5 Versuche je Kind, 60 je Sitzung und Stunde). Angemeldete Kinder sehen oben neben „Abmelden“ (auch im Editor und beim Lesen) die Restzeit als ablaufende Uhr, in den letzten 5 Minuten rot; bei 0 werden sie abgemeldet. Ist die Klasse nicht freigeschaltet, steht im Anmeldefeld deutlich „Für deine Klasse ist keine Sitzung freigegeben“. Lehrkräfte der Klasse können eine laufende Sitzung verlängern (+30/+60/+120 Minuten oder bis zu einem Tag in den nächsten 7 Tagen, 17 Uhr); Code und Anmeldungen bleiben, jede Verlängerung wird mit Lehrkraft und Zeiten dokumentiert.
- Fächer: Admins legen Fächer mit Symbol an (Klassen → Fächer) und stellen je Klasse unter „Fächer und Lehrkräfte“ in einer Tabelle ein, welche Fächer die Klasse hat und welche Lehrkraft welches Fach unterrichtet. Eine Klasse kann mehrere Lehrkräfte haben, eine Lehrkraft mehrere Klassen mit unterschiedlichen Fächern; wer ein Fach unterrichtet, gehört automatisch zur Klasse.
- Kinder sehen ihre Bibliothek nach Fächern geordnet (Aufgaben, Klassenbücher, eigene Bücher, aus der Klasse), legen Bücher direkt im Fach an und verschieben sie über „⋯ → In anderes Fach“ oder in den Buch-Einstellungen. Bücher ohne Fach stehen unter „Ohne Fach“.
- Lehrkräfte sehen weiterhin alle Bücher ihrer Klassen, jetzt mit Fach-Filter (eigene Fächer zuerst und markiert) und Fach-Abzeichen auf den Karten. Versionen folgen dem Fach ihrer Aufgabe. Fachwechsel stehen im Änderungsprotokoll.
- Demo: zweite Lehrkraft (`winter` / `winter123`) und fünf Fächer in Klasse 2b.
- Sticker: rund 900 statt 120, sortiert in zehn Gruppen mit Reitern (Gesichter, Menschen, Tiere, Natur & Wetter, Essen, Orte & Fahrzeuge, Sport & Spiel, Schule & Dinge, Feste, Zeichen) und dem Reiter „Zuletzt benutzt“. Nur Emojis bis Unicode 12, damit auch ältere Tablets sie kennen.
- Sticker sehen jetzt auf jedem Gerät gleich aus (iPad, Android, Windows, PDF und Datei zum Mitnehmen): Sie kommen als Grafik aus Twemoji (CC-BY 4.0), die BilDaBooky selbst ausliefert — ohne fremde Server. Hinweis auf die Urheber unter „Hilfe“.
- Editor: Die Knöpfe unter „Anordnen“ sind beschriftet und erklärt („Ganz nach vorne – liegt über allem anderen“ usw.) statt nur Symbole. Was gerade nicht geht, ist ausgegraut; „Gerade stellen“ erscheint nur bei gedrehten Teilen, „Löschen“ ist rot. Die Symbole dort und bei „Anhören“ und „Spiegeln“ kommen aus derselben Twemoji-Sammlung wie die Sticker und sehen überall gleich aus.
- Editor: Auch die Werkzeugleiste (Foto, Kamera, Malen, Ton, Sticker, Form, Seite) zeigt die einheitlichen Twemoji-Symbole.
- Einheitliche Symbole in der ganzen Oberfläche: Menüs, Knöpfe, Überschriften, Dialoge, Fuchs-Blase und Fehlerseiten zeigen ihre Emojis als Twemoji-Grafik (js/symbols.js). Buchseiten und Eingabefelder bleiben unberührt, reine Textzeichen wie → und ✓ ebenso.
- Mehr Symbole: Knöpfe (📖 Lesen, ✏️ Bearbeiten, 💾 Speichern, ➕ Anlegen, 🗑️ Löschen, 🚪 Abmelden …), Seitenüberschriften (👤 Mein Konto, 🏫 Klassen, 🔐 Zwei-Faktor …) und die Bereiche der Bibliothek (📘 Meine Bücher, 👥 Klassenbücher, 📝 Aufgaben, 🤝 geteilt, 📚 alle Bücher) tragen jetzt ein Symbol; „Lesen“ im Editor zeigt 📖.
- Hilfe → Support: Hinweis auf das GitHub-Projekt (Quellcode, Fehler melden) und die Projektseite, mit der Bitte, keine Kinderdaten in öffentliche Fehlermeldungen zu schreiben. Adressen über `GITHUB_URL` und `PROJECT_URL` änderbar.
- Impressum und Datenschutz: Admins schalten beide Seiten unter „Einstellungen → 8“ einzeln ein und aus, entweder mit eigenem Text (einfache Formatierung, Links automatisch, kein HTML) oder als Link auf eine vorhandene Seite der Schulhomepage. Eingeschaltete Seiten sind ohne Anmeldung erreichbar (`/impressum`, `/datenschutz`) und stehen auf der Anmeldeseite und in der Fußzeile. Für den Datenschutz gibt es eine Vorlage, die beschreibt, was BilDaBooky tatsächlich speichert.
- Editor am PC: Tooltips beim Draufzeigen mit Name, kurzer Erklärung und Tastenkürzel (Mac: ⌘), Farbknöpfe mit Farbnamen. Nur mit Maus oder Trackpad; an Tablet und Handy erscheinen keine. Knöpfe, deren Beschriftung schon alles sagt, bekommen keinen.
- Editor an Tablet und Handy: Knopf lange drücken zeigt dieselbe Erklärung (größer, über dem Finger); beim Loslassen löst der Knopf dann nicht aus.
- Editor überall: ❓ in der Kopfzeile schaltet den Erklär-Modus ein — jeder angetippte Knopf erklärt sich, statt etwas zu tun; nochmal ❓ oder Esc beendet ihn. Der Fuchs verrät beides einmal je Gerät, solange noch keine Erklärung abgerufen wurde.
- Zurückgeben: Lehrkräfte geben eine abgegebene Version in „Versionen der Kinder“ oder in der Leseansicht mit „↩️ Zurückgeben“ zurück, auf Wunsch mit einer kurzen Nachricht. Das Kind sieht sie oben im Editor, in der Leseansicht und als „↩️ zurückgegeben“ auf der Buchkarte, bis es wieder abgibt; der Fuchs weist darauf hin. Die Rückgabe steht im Änderungsprotokoll. Neue Spalten `returned_at`, `return_note`, `returned_by` (Migration läuft beim Start automatisch).

### Geändert
- Admin als Haken: Im Benutzerformular wählt man nur noch Lehrkraft oder Schüler; bei Lehrkräften macht der Haken „Zusätzlich Admin“ sie zu Admins (Benutzer, Klassen, Fächer, Einstellungen pflegen). Ihre Klassen und Fächer bleiben dabei erhalten. Vorhandene Admins erscheinen als Lehrkraft mit Haken; der letzte Admin kann den Haken nicht verlieren.
- **Admins sehen keine fremden Bücher mehr.** Admin ist eine Verwaltungsrolle (Benutzer, Klassen, Fächer, Einstellungen). Zugriff auf Bücher gibt es für Lehrkräfte und Admins gleichermaßen nur über die Klassen, in denen sie unterrichten; Admins lassen sich dafür wie Lehrkräfte Klassen und Fächern zuordnen („Unterrichtet in diesen Klassen“, Tabelle „Fächer und Lehrkräfte“). Gilt für Bibliothek, Lesen, Bearbeiten, Vorschau, Medien, Protokoll, Versionen und Zurückgeben.
- Bibliothek: Vorschaubilder werden erst geladen, wenn die Karten in Sicht kommen bzw. ein Bereich aufgeklappt wird — gebündelt über `/vorschau` (bis 40 je Abruf, Leserecht je Buch geprüft). Bei 260 Büchern zeichnet die Seite beim Öffnen nur noch die ersten statt aller Vorschauen samt Fotos.
- Bibliothek der Lehrkraft neu geordnet: je Klasse „Klassenbücher und Aufgaben“ (in zwei Gruppen) und „Bücher der Kinder“ — alphabetisch nach Kindern, je Kind einklappbar mit Zählern (Bücher, abgegeben) und den Gruppen 📝 Aufgaben (abgegeben → zurückgegeben → in Arbeit), 🤝 Geteilt (Klasse vor Lehrkraft) und 🔒 Nicht geteilt. Filter (Alle, Aufgaben, Abgegeben, Geteilt, Nicht geteilt), „Alle auf-/einklappen“ und eine Zeile „Noch ohne Bücher“.
- Abgeben: Der Knopf sitzt jetzt oben in der Leiste — im Editor neben „Lesen“, in der Leseansicht neben „Bearbeiten“ — statt in den Buch-Einstellungen. Er zeigt den Zustand („✅ Abgeben“ / „📬 Abgegeben“), fragt vor dem Abgeben und Zurücknehmen kurz nach und erscheint nur bei der eigenen Version einer Vorlage.
- Docker-Abbild: Die beim Bauen übergebene Versionsnummer (`--build-arg VERSION`, so bauen GitHub und `tools/release.sh`) wird in `config/version.php` geschrieben. Fußzeile und Hilfe zeigen damit immer die Version des laufenden Abbilds.

### Behoben
- Klassenliste: Der Klassenname war im schmalen Eingabefeld nicht lesbar. Umbenennen, Lehrkräfte und Fächer sowie Löschen liegen jetzt auf einer eigenen Seite „Klasse bearbeiten“; in der Liste steht der Name gut lesbar, daneben nur Anmeldung, Bearbeiten, Schüler und Karten.
- Klassenliste: Die Spalten verrutschten (die Fächer-Zelle war keine richtige Tabellenzelle); Lehrkräfte stehen jetzt untereinander, Knöpfe brechen sauber um.
- Aufgaben aus Sicht des Kindes: Die Karte zeigt jetzt die Vorschau der eigenen Version (statt der leeren Vorlage) und öffnet sie beim Antippen; abgegebene Versionen tragen einen Stempel „✓ Abgegeben“ mit Datum, zurückgegebene „↩ zurückgegeben“ — auch in den Ansichten der Lehrkraft. Die eigene Version steht nicht mehr doppelt unter „Meine Bücher“.
- Aufgabenkarte des Kindes: „Ansehen“, „Drucken / PDF“ und „Als Datei mitnehmen“ beziehen sich auf die eigene Version statt auf die leere Vorlage; neu „Meine Version löschen“ (zum Neuanfangen); das Kennzeichen heißt für Kinder „📝 Aufgabe“.
- Bibliothek: Ein Klick irgendwo auf der Seite klappte ganze Bereiche mit Buchkarten zu (das Schließen der „⋯“-Menüs griff zu weit).
- Der Auswahlrahmen einer Form saß versetzt und zu klein.
- Tonknopf in der Leseansicht und in der Datei zum Mitnehmen: Eine allgemeine Knopfregel machte ihn zu einem kleinen, kaum treffbaren Knopf oben links. Er ist jetzt überall rund und füllt seine Fläche.
- Ein Tonknopf ließ sich nicht antippen, wenn ein Sticker, Text oder Bild mit seinem Rand darüberlag. Beim Lesen nehmen jetzt nur Tonknöpfe Klicks an; im Editor greift ein Sticker nur mit seinem sichtbaren Bild.
- Tonknopf zeigt immer einen Lautsprecher (aufrecht, auch wenn der Knopf gedreht ist); beim Abspielen pulsiert er und die Schallwellen laufen. Im Editor spielt nochmaliges Antippen den Ton ab.

## [26101103] — 2026-10-11

### Sicherheit
- Passwort-Raten ließ sich mit gefälschten IP-Angaben umgehen: zusätzliche
  Sperre je Benutzername (10 Fehlversuche → 30 Minuten), unabhängig von der
  IP; Zurücksetzen durch die Lehrkraft hebt sie auf. Proxy-Angaben werden
  standardmäßig nur noch aus internen Netzen geglaubt (`TRUSTED_PROXIES`).
- Sicherheits-Header für alle Seiten: Content-Security-Policy, Schutz gegen
  Einbetten (Clickjacking), `nosniff`, Referrer- und Permissions-Policy;
  hinter HTTPS zusätzlich `Secure`-Cookies und HSTS.
- Kein Standardpasswort mehr: Ohne `ADMIN_PASSWORD` entsteht beim ersten
  Start ein zufälliges Admin-Passwort (steht im Container-Protokoll).
- Kinder-Passwörter aus einer größeren Wortliste (rund 9.000 Möglichkeiten).
- Laravels ungenutzte Dateiauslieferung `/storage/…` abgeschaltet; Uploads
  auf 60 je Minute begrenzt.
- Neuer Sicherheitstest `tools/security_test.py` (58 Prüfungen).

### Geändert
- Bibliothek der Lehrkraft neu geordnet: je Klasse „Klassenbücher und Aufgaben“ (in zwei Gruppen) und „Bücher der Kinder“ — alphabetisch nach Kindern, je Kind einklappbar mit Zählern (Bücher, abgegeben) und den Gruppen 📝 Aufgaben (abgegeben → zurückgegeben → in Arbeit), 🤝 Geteilt (Klasse vor Lehrkraft) und 🔒 Nicht geteilt. Filter (Alle, Aufgaben, Abgegeben, Geteilt, Nicht geteilt), „Alle auf-/einklappen“ und eine Zeile „Noch ohne Bücher“.
- Domain-Einstellung verständlicher erklärt (README „Domain eintragen“,
  Installationsanleitungen, Hinweis auf der Einstellungsseite): erst
  eintragen, wenn die Adresse schon funktioniert; Notausgang auch ohne SSH
  über das Terminal im Container Manager.

## [26101102] — 2026-10-11

### Hinzugefügt
- README vollständig auf Englisch (`README.en.md`); `SECURITY.md` durchgehend
  zweisprachig, mit unterstützten Versionen und Hinweisen für den Betrieb.

### Geändert
- Bibliothek der Lehrkraft neu geordnet: je Klasse „Klassenbücher und Aufgaben“ (in zwei Gruppen) und „Bücher der Kinder“ — alphabetisch nach Kindern, je Kind einklappbar mit Zählern (Bücher, abgegeben) und den Gruppen 📝 Aufgaben (abgegeben → zurückgegeben → in Arbeit), 🤝 Geteilt (Klasse vor Lehrkraft) und 🔒 Nicht geteilt. Filter (Alle, Aufgaben, Abgegeben, Geteilt, Nicht geteilt), „Alle auf-/einklappen“ und eine Zeile „Noch ohne Bücher“.
- README: echte Repo-Adresse im Schnellstart, interne Verweise entfernt.

## [26101101] — 2026-10-11

Erste Veröffentlichung als **BilDaBooky Community Edition**.

### Hinzugefügt
- Versionsnummern im Schema JJMMTTNN; `tools/release.sh` setzt Version,
  Git-Tag und baut das Docker-Abbild als `bildabooky:<version>` und
  `bildabooky:latest`; GitHub-Action legt es für amd64 und arm64 unter
  `ghcr.io/steffenmai-maidigital/bildabooky` ab.
- Anleitungen für Docker, Synology Container Manager / QNAP Container
  Station und den Betrieb (`docs/`, englisch unter `docs/en/`); Befehl `bildabooky:admin-passwort` für
  Notfälle; Sicherungen enthalten jetzt auch Schullogo und `.app_key`.
- **Klassenbücher**: die ganze Klasse schreibt gemeinsam; Seitenversionen
  erkennen gleichzeitiges Speichern, Änderungen werden je Element
  zusammengeführt statt überschrieben; Abgleich alle 4 Sekunden und
  Anzeige, wer gerade auf welcher Seite arbeitet. Seiten löschen und
  umsortieren nur durch die Lehrkraft.
- **Vorlagen**: jedes Kind legt seine eigene Version an, kann sie abgeben;
  Übersicht „Versionen der Kinder“ für die Lehrkraft.
- **Teilen** mit zwei Knöpfen: mit der Lehrkraft (Bereich „Mit dir geteilt“)
  oder mit der Klasse (alle Kinder lesen mit). Lehrkräfte sehen alle Bücher
  ihrer Klasse.
- **Fuchs-Helfer**: eigene, animierte Fuchsfigur (SVG, kein Markenlogo) mit
  Begrüßung nach Tageszeit, Lob, Mutmach-Sprüchen und Tipps je Rolle und
  Seite, in allen vier Sprachen; zentral abschaltbar (Einstellungen → 7) und
  je Person im Konto. Im Editor sitzt er unten in der rechten Spalte und
  reagiert auf das Geschehen (Auswahl, Malen, Foto, Ton, neue Seite,
  Rückgängig, Löschen, Abgabe, Lob nach 5/10/20 Seiten); jeder Hinweis einmal
  je Sitzung und Buch, mindestens 25 Sekunden Abstand. In der Leseansicht
  begleitet er beim Blättern (Einstieg, Seiten mit Ton, Ende des Buchs).
  „Schlafen legen“: er legt sich hin, macht z-z-Z und bleibt auch über
  Seitenwechsel schlafend liegen, bis man ihn antippt. Auf der Anmeldeseite
  wirbt er für freie Software (Datenschutz, keine Kosten, offener Quellcode,
  Mitmachen) mit Link zum Quellcode und hilft beim Anmelden; sobald jemand
  in ein Feld tippt, schweigt er.
- Bibliothek: jeder Bereich (z. B. „Klasse 2b · Mit dir geteilt“) lässt sich
  einklappen, mit Anzahl der Bücher; der Zustand wird im Browser gemerkt.
- Rückfrage, wenn eine Lehrkraft das Teilen eines Kinderbuchs aufhebt.
- Eigene, mehrsprachige Fehlerseiten (403, 404, 419, 429, 500, 503) im
  Schul-Design statt der englischen Standardseiten.
- Oberfläche vereinheitlicht: Buchkarten mit Menü „⋯“ auf dem Titelbild und
  kompakter Teilen-Zeile, Anrede von Erwachsenen mit vollem Namen,
  Benutzerliste vor den Anlege-Formularen, Link „Bücher“ je Klasse,
  Protokoll-Symbol im Editor, Zwei-Faktor im Kinderkonto nur bei Bedarf.
- **Sommerferienmodus**: Admins setzen ein Datum; dann werden alle
  Schülerkonten mit Büchern, Medien und Protokolleinträgen gelöscht —
  Sicherung vorher, Hinweis drei Wochen vorher, optional jährlich;
  Befehl `bildabooky:sommerferien` (`--vorschau`, `--jetzt`).
- **Änderungsprotokoll** je Buch (wer, wann, welche Seite, was), Änderungen
  derselben Person an derselben Seite innerhalb von 10 Minuten gebündelt;
  nur für Lehrkräfte und Admins.
- SQLite im WAL-Modus mit Wartezeit und sofort sperrenden Transaktionen für
  gleichzeitiges Arbeiten.
- Gestaltung durch Admins: Schulname, Logo, Farben mit Live-Vorschau und
  automatischem Kontrast, Fußzeilentext, öffentliche Domain mit Schutz vor dem
  Aussperren (`bildabooky:domain-leeren`).
- Hilfe-Seite (Fußzeile) nach dem CrewGate-Muster „Support & Lizenz“:
  Kurzanleitung, System (Produkt, Edition, Version, Build, Systemmodus),
  Lizenz, letzte Fehler für Admins (nur die letzten 30 Tage, mit Knopf
  „Protokoll leeren“), Changelog, Support. Tagesprotokolle werden 30 Tage
  aufbewahrt (`LOG_DAILY_DAYS`).
- Lizenz nach dem CrewGate-Schema (20 Zeichen: Standard/Enterprise,
  Kundennummer, Support-Ende JJMMTT, Anzahl) unter Einstellungen → Lizenz —
  rein informativ, ohne funktionale Auswirkungen; ohne Lizenz
  „Community Edition“, mit Lizenz „Supported Edition“.
- Buch-Editor: Text, Fotos, Kamera, Malen, Tonaufnahme, Sticker, Formen,
  Seitenfarben; Ziehen, Größe, Drehen, Ebenen, Doppeln, Rückgängig;
  automatisches Speichern; Telefon- und Tablet-Ansicht.
- Formate Hochformat, Quadrat und Querformat.
- Leseansicht mit Blättern, Wischen, Vollbild und Tönen.
- Klassenbibliothek mit Freigabe, Kopie, Drucken/PDF, Datei zum Mitnehmen.
- Rollen Admin, Leiter (Lehrkraft) und Ersteller (Schüler); Klassen;
  Vor- und Nachname; Sammelanlage ganzer Klassenlisten.
- Optionale Anmeldekarten mit verschlüsselt hinterlegtem Passwort.
- Zwei-Faktor-Anmeldung (TOTP) mit Wiederherstellungscodes, auf Wunsch Pflicht
  je Rolle; Bremse gegen Passwort-Raten.
- Oberfläche auf Deutsch, Englisch, Französisch und Spanisch mit
  Browser-Erkennung, Umschalter und Rückfall auf Deutsch.
- Docker/SQLite-Betrieb mit nächtlicher Sicherung und Sicherung zum
  Herunterladen.
