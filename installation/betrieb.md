# Anleitung: Betrieb — Updates, Sicherung, Wiederherstellung, Notfälle

*English version: [operations.md](en/operations.md)*

Gilt für Docker allgemein und für Synology/QNAP. Befehle per SSH auf dem
NAS mit `sudo` davor ausführen. Die Beispiele gehen davon aus, dass das
Compose-Projekt `bildabooky` heißt (Ordnername) und im Ordner
`bildabooky` liegt.

## Was liegt wo?

| Ort | Inhalt |
|---|---|
| Volume `bildabooky_app-data` (`/data`) | Datenbank `bildabooky.sqlite`, Fotos/Zeichnungen/Ton unter `medien/`, Schullogo unter `marke/`, Schlüssel `.app_key` |
| Volume `bildabooky_app-storage` | Sitzungen, Zwischenspeicher, Protokolle (30 Tage) |
| Ordner `./backups` | nächtliche Sicherungen als ZIP |

**`.app_key` ist wichtig:** Damit sind die Zwei-Faktor-Geheimnisse und die
hinterlegten Anmeldekarten verschlüsselt. Er ist in jeder Sicherung auf dem
Server enthalten. Deshalb gehört der Ordner `backups` vor fremden Blicken
geschützt (Freigaberechte nur für Admins); BilDaBooky legt die ZIP-Dateien
ohne Leserecht für andere an (`0640`), zum Prüfen oder Kopieren auf dem Host
also `sudo` verwenden. Die Sicherung zum Herunterladen im
Browser enthält ihn **nicht**. Den Schlüssel deshalb einmal getrennt
aufbewahren, z. B. im Passwortmanager:

```bash
docker exec bildabooky cat /data/.app_key
```

## Updates

```bash
cd bildabooky
docker compose pull
docker compose up -d
docker compose logs -f app
```

`pull` lädt das neueste Image, `up -d` startet beide Container damit neu. Die
eigene `docker-compose.yml` bleibt dabei unverändert. Auf der Synology geht es
auch im Container Manager: [synology.md](synology.md#update).

Vorher im [CHANGELOG](../CHANGELOG.md) nachsehen, ob unter **Geändert** etwas zu
tun ist, z. B. eine neue Einstellung.

**Wann es etwas Neues gibt:** GitHub baut das Image bei jeder neuen Version und
zusätzlich jeden Montag. Der Neubau am Montag ändert am Programm nichts, er bringt
die aktuellen Patches für PHP, Debian und die PHP-Pakete. Ein Update lohnt sich
deshalb auch ohne neue Versionsnummer, am besten einmal im Monat. Von wann das
laufende Image ist, zeigt die Build-Nummer unter **Hilfe**.

### Umstieg von einer selbst gebauten Installation

Bis Version 26112001 hat jede Installation das Image selbst gebaut. Seitdem lädt
die `docker-compose.yml` das fertige Image. Der Umstieg ist einmal nötig und
dauert wenige Minuten. **Daten, Konten und Einstellungen bleiben erhalten:** Sie
liegen in den Volumes `bildabooky_app-data` usw., und deren Namen hängen am Namen des
Projektordners. Deshalb im selben Ordner bleiben.

1. **Sicherung anlegen**, wie unter [Sicherung](#sicherung) beschrieben.
2. **Eigene Compose-Datei aufheben:**

   ```bash
   cd bildabooky
   cp docker-compose.yml docker-compose.alt.yml
   ```

3. **Neue Datei holen.** Sie überschreibt die bisherige:

   ```bash
   curl -fLo docker-compose.yml https://raw.githubusercontent.com/steffenmai-maidigital/bildabooky/main/docker-compose.yml
   ```

   Wer mit `git clone` installiert hat, nimmt stattdessen diese Befehle. Ohne den
   ersten bricht `git pull` ab, weil die Datei geändert ist:

   ```bash
   git checkout docker-compose.yml
   git pull
   ```

4. **Eigene Werte übertragen.** Die Unterschiede zeigt
   `diff docker-compose.alt.yml docker-compose.yml`. Meist sind es Port, `APP_URL`,
   `SCHOOL_NAME`, `TRUSTED_PROXIES` und die `LDAP_…`-Zeilen. Steht in der alten Datei ein
   `APP_KEY`, muss er mit: Ohne ihn sind Zwei-Faktor-Geheimnisse und Anmeldekarten
   nicht mehr lesbar. **Nicht** übertragen: `image: bildabooky:latest` und `build: .`.
5. **Starten:**

   ```bash
   docker compose pull
   docker compose up -d
   ```

   Docker ersetzt die beiden Container und benutzt die vorhandenen Volumes weiter.
6. **Prüfen:** anmelden und unter **Hilfe** die Version ansehen. Verlangt BilDaBooky
   ein neues Startpasswort und ist leer, heißt das Projekt anders als vorher:
   [leere Installation nach dem Umstieg](#leere-installation-nach-dem-umstieg).
7. **Aufräumen**, wenn alles läuft: `docker image rm bildabooky:latest` löscht das selbst
   gebaute Image. `docker-compose.alt.yml` kann Passwörter enthalten, also ebenfalls
   löschen. Vom Projektordner werden nur noch `docker-compose.yml` und `backups`
   gebraucht.

**Im Container Manager der Synology:** Projekt stoppen, die alte
`docker-compose.yml` in der File Station umbenennen, die neue hochladen und die
Werte übertragen. Dann **Aktion → Bereinigen** und **Aktion → Erstellen**. Der
Projektname bleibt derselbe.

Wer beim eigenen Bau bleiben möchte, z. B. wegen eigener Änderungen:
[docker.md](docker.md#selbst-bauen).

### Was beim Start passiert

Der App-Container führt bei jedem Start `php artisan app:upgrade` aus:

| Schritt | Wirkung |
|---|---|
| Versionsabgleich | Die Version in der Datenbank wird mit der Version des Images verglichen. Ist die Datenbank neuer (**Downgrade**), startet der Container nicht – es wird nichts verändert. |
| Sicherung | Vor jeder Änderung landet eine Kopie der Datenbank in `/data/backups/` (die 10 neuesten bleiben). |
| Migrationen | Neue Tabellen und Spalten werden angelegt. |
| Vermerk | Unter **Hilfe → System** stehen danach die neue Version und Build-Nummer. |

### Hinweise zu einzelnen Updates

| Ab Version | Was zu tun ist |
|---|---|
| nach 26112001 | **Fertiges Image statt eigenem Bau:** einmal [umsteigen](#umstieg-von-einer-selbst-gebauten-installation). |
| nach 26112001 | Lief die Datenbank einmal im Demo-Modus, gelten die Demo-Passwörter nicht mehr, und die Demo-Lehrkräfte sind gesperrt. |
| nach 26101802 | **Schulverzeichnis:** Die Gruppe der Lehrkräfte ist jetzt Pflicht. War sie leer, unter **Einstellungen → 9** eintragen. Bis dahin melden sich mit dem Schulkonto nur Mitglieder der Admin-Gruppe an. Eigene Konten sind nicht betroffen. |
| nach 26101802 | **Alte Protokolle löschen:** Sie können Teile von Passwörtern aus dem Verzeichnis enthalten. Befehl unter [Fehlersuche](#fehlersuche). |

### Versionen

Versionsnummern folgen dem Schema **JJMMTTNN**: Datum plus laufende Nummer des
Tages (`26112001` = erste Version am 20.11.2026). Auf ghcr.io gibt es jedes Image
unter seiner Nummer; `latest` ist immer die neueste Version.

Wer selbst bestimmen will, wann eine neue Version kommt, trägt bei **beiden**
Diensten die Nummer statt `latest` ein, z. B. `ghcr.io/steffenmai-maidigital/bildabooky:26112001`.
Die Patches vom Montag gibt es nur für die neueste Version, unter `latest` und
unter ihrer Nummer.

Welche Images auf dem Rechner liegen, zeigt:

```bash
docker image ls ghcr.io/steffenmai-maidigital/bildabooky
```

### Zurück zu einer älteren Version

Weil BilDaBooky kein Downgrade zulässt, braucht der Rückweg auch die Datenbank von
vor dem Update. Medien und Schlüssel bleiben unverändert.

1. Container stoppen: `docker compose down`
2. Die Sicherung von vor dem Update suchen und zurückspielen. Ihr Name nennt die
   alte Version und den Zeitpunkt, z. B. `backup_v26112001_…`:

   ```bash
   docker run --rm -v bildabooky_app-data:/data alpine ls -1t /data/backups
   docker run --rm -v bildabooky_app-data:/data alpine sh -c \
     'cp /data/backups/DATEI.sqlite /data/bildabooky.sqlite && rm -f /data/bildabooky.sqlite-wal /data/bildabooky.sqlite-shm'
   ```

3. In der `docker-compose.yml` bei **beiden** Diensten statt `latest` die alte
   Nummer eintragen, z. B. `image: ghcr.io/steffenmai-maidigital/bildabooky:26112001`.
4. `docker compose up -d`. Fehlt das alte Image auf dem Rechner, lädt Docker es
   von ghcr.io.

Was seit dem Update eingegeben wurde, fehlt danach. Ältere Versionen bekommen
keine Patches mehr; der Rückweg ist nur eine Zwischenlösung.

## Sicherung

- **Automatisch:** jede Nacht um 2:30 Uhr durch den Container
  `bildabooky-scheduler` nach `./backups`
  (`bildabooky_JJJJ-MM-TT_hhmmss.zip`). Aufbewahrt werden die Sicherungen
  `BACKUP_KEEP_DAYS` Tage (Standard 14).
- **Sofort, im Browser:** als Admin unter **Klassen → Sicherung**, mit dem
  eigenen Passwort bestätigen (Schulkonten: Code aus der
  Authenticator-App). Diese Datei enthält den App-Schlüssel nicht.
- **Sofort, per Befehl:**

  ```bash
  docker exec bildabooky php artisan bildabooky:backup
  ```

- **Zusätzlich auslagern:** Den Ordner `backups` regelmäßig auf ein
  zweites Gerät kopieren, auf der Synology z. B. mit **Hyper Backup**.

Eine Sicherung enthält: `bildabooky.sqlite` (konsistente Kopie, auch
während des Betriebs), die Ordner `medien/` (Fotos, Zeichnungen, Ton) und
`marke/` (Schullogo) sowie `.app_key` – Letzteren nur die Sicherungen auf
dem Server (nächtlich, per Befehl, vor dem Löschen einer Klasse, vor dem
Sommerferienmodus), nicht die aus dem Browser.

Fotos, Zeichnungen und Töne, die auf keiner Seite eines Buchs mehr stehen,
löscht BilDaBooky nachts nach 30 Tagen (`bildabooky:prune-media`). Ältere
Sicherungen enthalten sie noch.

## Wiederherstellung

Getestet mit dem Compose-Projekt `bildabooky`. `DATEI.zip` durch den Namen
der Sicherung ersetzen.

```bash
cd bildabooky
docker compose stop

sudo docker run --rm -v bildabooky_app-data:/data -v "$PWD/backups:/backups:ro" alpine sh -c "
  set -e; mkdir /tmp/r && cd /tmp/r && unzip -q /backups/DATEI.zip
  rm -f /data/bildabooky.sqlite /data/bildabooky.sqlite-wal /data/bildabooky.sqlite-shm
  cp bildabooky.sqlite /data/ && rm -rf /data/medien && cp -r medien /data/medien
  if [ -f .app_key ]; then cp .app_key /data/.app_key; fi
  if [ -d marke ]; then rm -rf /data/marke && cp -r marke /data/marke; fi
  echo wiederhergestellt"

docker compose start
```

Die Dateirechte setzt BilDaBooky beim Start selbst.

**Sicherung aus dem Browser:** Sie enthält keinen `.app_key`. Auf demselben
Server bleibt der vorhandene Schlüssel einfach liegen. Auf einem neuen
Server vor `docker compose start` den getrennt aufbewahrten Schlüssel
zurückspielen (Datei `app_key.txt` im Ordner `bildabooky`):

```bash
docker run --rm -v bildabooky_app-data:/data -v "$PWD:/k:ro" alpine \
  cp /k/app_key.txt /data/.app_key
```

Ohne den richtigen Schlüssel muss jede Person die Zwei-Faktor-Anmeldung neu
einrichten, und Anmeldekarten brauchen ein neues Passwort.

**Umzug auf einen anderen Server:** Dort BilDaBooky wie in der
Installationsanleitung einrichten und einmal starten, dann die
Wiederherstellung wie oben ausführen.

## Testsystem

Ein Testsystem ist eine zweite, getrennte Instanz zum Ausprobieren von
Updates und für Schulungen:

1. Einen Ordner `bildabooky-test` mit einem leeren Ordner `backups` anlegen und die
   `docker-compose.yml` hineinkopieren. Der andere Ordnername sorgt für eigene
   Volumes.
2. In der Kopie ändern: `container_name` auf `bildabooky-test` bzw.
   `bildabooky-test-scheduler`, den Port auf `"7291:80"`, `TEST_MODE: "true"` und
   `APP_URL` passend.
3. Im Ordner `bildabooky-test` `docker compose up -d` ausführen (Synology: eigenes
   Projekt `bildabooky-test`).

Das Testsystem zeigt oben das Banner **TESTSYSTEM**.

Tipp: In der Produktion eine feste Versionsnummer eintragen, im Testsystem
`latest`. So läuft jede neue Version zuerst im Testsystem.

## Notfälle

### Notfall: Admin-Passwort

Ein anderer Admin kann das Passwort unter **Benutzer → Bearbeiten**
zurücksetzen. Gibt es keinen:

```bash
docker exec bildabooky php artisan bildabooky:admin-password admin
# Handy mit der Authenticator-App verloren? Zwei-Faktor gleich mit zurücksetzen:
docker exec bildabooky php artisan bildabooky:admin-password admin --disable-2fa
```

Der Befehl zeigt ein neues Startpasswort an, das bei der Anmeldung
geändert werden muss. Er gilt für **lokale** Admins (eigenes Konto in
BilDaBooky), hebt eine Kontosperre auf und meldet das Konto auf allen
Geräten ab.

**Kein lokaler Admin vorhanden** (z. B. alle Admins kommen aus dem
Schulverzeichnis, und das Verzeichnis ist ausgefallen): Der Befehl legt
dann einen neuen lokalen Admin unter dem angegebenen Namen an und zeigt sein
Startpasswort. Der Name darf noch nicht vergeben sein:

```bash
docker exec bildabooky php artisan bildabooky:admin-password notfall
```

Gibt es lokale Admins, aber keinen mit diesem Namen, nennt der Befehl die
vorhandenen.

### Falsche Domain eingetragen

```bash
docker exec bildabooky php artisan bildabooky:clear-domain
```

### Fehlersuche

- Als Admin: **Hilfe → Letzte Fehler** zeigt die Fehler der letzten
  30 Tage (mit Knopf zum Leeren).
- Ausführlich: `docker compose logs app` bzw. im Container Manager
  **Projekt → Protokoll**.
- Für eine genaue Fehlermeldung im Browser kurz `APP_DEBUG: "true"`
  setzen, neu erstellen und danach **unbedingt** wieder auf `"false"`.
- Alte Protokolle löschen:

  ```bash
  docker exec bildabooky sh -c 'rm -f storage/logs/laravel*.log'
  ```

  Das ist einmal nach dem Update von 26101802 oder älter ratsam. Bis dahin konnte
  der Anfang eines Verzeichnis-Passworts im Protokoll stehen, wenn das Verzeichnis
  bei der Anmeldung nicht erreichbar war. Kopien des Volumes
  `bildabooky_app-storage` ebenfalls löschen.

### Leere Installation nach dem Umstieg

Die Daten sind nicht weg, BilDaBooky benutzt nur andere Volumes. Der Projektname
kommt vom Ordnernamen; er war vorher ein anderer, z. B. `bildabooky-main`. Den alten
Namen zeigt:

```bash
docker volume ls | grep app-data
```

Mit dem Teil vor `_app-data` als Projektnamen neu starten:

```bash
docker compose down
docker compose -p bildabooky-main up -d
```

Damit das so bleibt, in der `docker-compose.yml` vor `services:` die Zeile
`name: bildabooky-main` ergänzen. Danach genügt wieder `docker compose up -d`.

### Alles zurücksetzen

`FRESH_DB: "1"` in der `docker-compose.yml` löscht beim nächsten Start
**Datenbank und alle Medien**. Danach sofort wieder auf `"0"` stellen,
sonst passiert es bei jedem Start erneut.

## Wiederkehrende Aufgaben

| Wann | Was |
|---|---|
| Schuljahresbeginn | Klassen anlegen bzw. umbenennen, Lehrkräfte zuordnen, Kinder anlegen und Anmeldekarten drucken |
| Schuljahresende | Sommerferienmodus prüfen (**Einstellungen → 6**): Datum, Optionen, Vorschau. Drei Wochen vorher erinnert BilDaBooky die Kinder, ihre Bücher mitzunehmen. |
| monatlich | Blick in **Hilfe → Letzte Fehler** und in den Ordner `backups` |
| bei Updates | vorher Sicherung herunterladen |

### Nützliche Befehle

| Befehl | Zweck |
|---|---|
| `php artisan bildabooky:backup` | Sicherung sofort anlegen |
| `php artisan bildabooky:summer-holiday --preview` | zeigt, was der Sommerferienmodus löschen würde |
| `php artisan bildabooky:summer-holiday --now` | Sommerferienmodus sofort ausführen (mit Rückfrage) |
| `php artisan bildabooky:admin-password admin` | Notfall-Passwort für einen lokalen Admin; legt einen an, wenn es keinen gibt (`--disable-2fa` setzt auch Zwei-Faktor zurück) |
| `php artisan bildabooky:prune-media --dry-run` | zeigt, wie viele entfernte Fotos und Töne warten bzw. gelöscht würden (ohne `--dry-run`: löschen, läuft sonst nachts) |
| `php artisan bildabooky:clear-domain` | eingetragene Domain entfernen |

Jeweils mit `docker exec bildabooky` davor (bzw. `docker exec -it` für die
Rückfrage bei `--now`).
