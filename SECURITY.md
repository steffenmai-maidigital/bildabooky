# Sicherheit / Security

*Erst Deutsch, dann Englisch — German first, English below.*

## Deutsch

### Sicherheitslücke melden

Bitte melde Sicherheitslücken **nicht** öffentlich als Issue, sondern
vertraulich an die Betreuer des Projekts, über die private
Sicherheitsmeldung von GitHub (*Security → Report a vulnerability*). Wir
melden uns so schnell wie möglich und sagen Bescheid, sobald eine
Korrektur veröffentlicht ist.

Hilfreich sind: betroffene Version (unter **Hilfe → System**), eine kurze
Beschreibung, Schritte zum Nachstellen und, falls bekannt, mögliche
Auswirkungen.

### Unterstützte Versionen

Korrekturen gibt es nur für die **neueste Version** (Schema JJMMTTNN, siehe
[README](README.md#versionen-und-docker-images)). Ältere Versionen bleiben auf ghcr.io
abrufbar, bekommen aber keine Patches mehr. Vor einer Meldung bitte prüfen, ob das
Problem in der neuesten Version noch besteht.

GitHub baut das Image der neuesten Version **jeden Montag** neu, mit aktuellen Patches für
PHP, Debian und die PHP-Pakete. Diese Patches kommen mit
`docker compose pull && docker compose up -d` auf den Server, auch wenn die Versionsnummer
gleich bleibt. Wer das Image selbst baut, holt sie mit einem
[Bau ohne Zwischenspeicher](installation/docker.md#selbst-bauen).

### Image prüfen

An jedem Image, das nach Version 26112001 gebaut wurde, hängen eine Stückliste (SBOM) und
ein Herkunftsnachweis (Provenance). Die Stückliste nennt alle enthaltenen Pakete, der
Nachweis den Quellstand und den Lauf auf GitHub:

```bash
docker buildx imagetools inspect ghcr.io/steffenmai-maidigital/bildabooky:latest --format '{{ json .SBOM }}'
docker buildx imagetools inspect ghcr.io/steffenmai-maidigital/bildabooky:latest --format '{{ json .Provenance }}'
```

Ob für die PHP-Pakete im Image Schwachstellen bekannt sind, zeigt Composer (braucht
Internet):

```bash
docker run --rm --entrypoint composer ghcr.io/steffenmai-maidigital/bildabooky:latest audit --no-dev
```

Dieselbe Prüfung läuft auf GitHub bei jedem Neubau. Eine Meldung bedeutet nicht
zwingend, dass BilDaBooky betroffen ist; meist hilft ein Update.

### Eingebaute Schutzmaßnahmen

- **Kein Zugriff ohne Anmeldung:** Bücher, Fotos, Töne, Protokolle und
  Verwaltung nur nach Anmeldung; Medien liegen außerhalb des Webverzeichnisses
  und werden nur an Berechtigte ausgeliefert. Datenbank, Konfiguration und
  Sicherungen sind über das Web nicht erreichbar.
- **Rechte je Rolle und Klasse:** Jede Anfrage prüft, ob die Person das Buch,
  die Seite, das Foto oder den Benutzer sehen bzw. ändern darf — auch bei
  geänderten Nummern in der Adresse. Eigene Bücher einer Lehrkraft sehen nur
  sie selbst und die Admins.
- **Passwörter** nur als bcrypt-Hash; optional Zwei-Faktor (TOTP). Ein
  Passwortwechsel beendet die anderen Sitzungen der Person.
- **Konten sperren:** Admins sperren Konten von Lehrkräften und Admins
  („Konto aktiv“); eine laufende Sitzung endet bei der nächsten Anfrage. Eine
  Anmeldung mit Schulkonto gilt höchstens 10 Stunden.
- **Bremse gegen Passwort-Raten:** je Name und Gerät sowie je Name allein
  (10 Fehlversuche → Kinder 5, sonst 30 Minuten gesperrt, unabhängig von der
  IP-Adresse und von der Schreibweise des Namens); wer die Person verwaltet,
  hebt die Sperre unter **Benutzer** auf.
- **Keine Auskunft über Namen:** Eine abgewiesene Anmeldung ergibt immer
  dieselbe Meldung, ob das Passwort falsch, der Name unbekannt oder die Klasse
  nicht freigegeben ist.
- **Sicherung zum Herunterladen** nur per Formular mit Passwort bzw. App-Code
  und ohne den App-Schlüssel.
- **Kein Standardpasswort:** Das erste Admin-Passwort ist zufällig und muss
  geändert werden. Demo-Konten verlieren im Normalbetrieb ihr bekanntes
  Passwort.
- **Gegen eingeschleusten Code:** Buchinhalte gelangen nie als HTML in die
  Seite; strenge Content-Security-Policy (nur eigener Server), Schutz gegen
  Einbetten in fremde Seiten, `nosniff`, CSRF-Schutz aller Formulare.
- **Uploads:** nur Bilder und Töne (Dateityp wird geprüft), höchstens 20 MB,
  höchstens 60 je Minute; SVG-Logos laufen in einer Sandbox.
- **Hinter HTTPS:** Cookies nur verschlüsselt (`Secure`), HSTS.

### Sicherheitstest

Vor jeder Version greifen die Betreuer eine **Testinstanz** mit Demo-Daten
automatisch an (Rechte über Klassen und Rollen hinweg, CSRF, XSS,
SQL-Injection, Passwort-Raten, Header, Standardpasswörter).

### Hinweise für den Betrieb

- Nur über HTTPS betreiben (Reverse Proxy mit Zertifikat).
- Das erste Admin-Passwort sofort ändern; für Admins am besten
  `REQUIRE_2FA_ROLES=admin` setzen.
- `/data/.app_key` getrennt aufbewahren (z. B. im Passwortmanager), aber nicht
  weitergeben. Er steckt in den Sicherungen auf dem Server — den Ordner
  `backups` deshalb nur für Admins freigeben. Die Sicherung zum Herunterladen
  im Browser enthält ihn nicht.
- `APP_DEBUG` im Betrieb immer auf `false` lassen.
- Port `7290` nicht direkt ins Internet freigeben, nur den Reverse Proxy.
- **`TRUSTED_PROXIES`** steht ab Werk auf allen internen Netzen (`10.0.0.0/8`,
  `172.16.0.0/12`, `192.168.0.0/16`), damit ein Reverse Proxy ohne weitere
  Einstellung funktioniert. Bekannte Folge: Jedes Gerät in diesen Netzen kann
  mit einer gefälschten Kopfzeile `X-Forwarded-For` eine andere Adresse
  vortäuschen; die Anmeldebremse je Adresse greift dann nicht, die Sperre je
  Konto schon. Wer das vermeiden will, trägt nur die IP des Reverse
  Proxys ein.
- **Protokolle aus der Zeit vor 26112001 löschen.** War das Verzeichnis bei einer
  Anmeldung nicht erreichbar, konnte bis Version 26101802 der Anfang des eingegebenen
  Passworts im Fehlerprotokoll stehen (`storage/logs`). Nach dem Update einmal ausführen:

  ```bash
  docker exec bildabooky sh -c 'rm -f storage/logs/laravel*.log'
  ```

  Kopien des Volumes `bildabooky_app-storage` ebenfalls löschen. Gab es in dieser Zeit
  Störungen des Verzeichnisses, die Passwörter der Betroffenen ändern.
- Mindestens einmal im Monat aktualisieren, auch ohne neue Versionsnummer.

## English

### Reporting a vulnerability

Please do **not** report security vulnerabilities as a public issue. Report
them privately to the project maintainers via GitHub's private vulnerability
reporting (*Security → Report a vulnerability*). We will get back to you as
soon as possible and let you know once a fix has been released.

Helpful details: the affected version (under **Help → System**), a short
description, steps to reproduce and, if known, the possible impact.

### Supported versions

Fixes are only provided for the **latest version** (scheme YYMMDDNN, see the
[README](README.en.md#versions-and-docker-images)). Older versions remain available on
ghcr.io but no longer get patches. Before reporting, please check whether the problem
still exists in the latest version.

GitHub rebuilds the image of the latest version **every Monday** with current patches for
PHP, Debian and the PHP packages. `docker compose pull && docker compose up -d` brings
these patches to your server, even if the version number stays the same. If you build the
image yourself, you get them with a
[build without the cache](installation/en/docker.md#building-it-yourself).

### Checking the image

Every image built after version 26112001 carries a bill of materials (SBOM) and a
provenance record. The bill of materials lists all packages it contains, the provenance
names the source state and the run on GitHub:

```bash
docker buildx imagetools inspect ghcr.io/steffenmai-maidigital/bildabooky:latest --format '{{ json .SBOM }}'
docker buildx imagetools inspect ghcr.io/steffenmai-maidigital/bildabooky:latest --format '{{ json .Provenance }}'
```

Composer shows whether vulnerabilities are known for the PHP packages in the image (needs
internet access):

```bash
docker run --rm --entrypoint composer ghcr.io/steffenmai-maidigital/bildabooky:latest audit --no-dev
```

GitHub runs the same check on every rebuild. An advisory does not necessarily mean that
BilDaBooky is affected; usually an update helps.

### Built-in protections

- **No access without login:** books, photos, sounds, logs and
  administration only after login; media live outside the web root and are
  only served to authorised people. Database, configuration and backups are
  not reachable over the web.
- **Permissions per role and class:** every request checks whether the
  person may see or change the book, page, photo or user — even if numbers in
  the address are changed. A teacher's own books are seen only by that
  teacher and the admins.
- **Passwords** only as bcrypt hashes; optional two-factor (TOTP). A password
  change ends the person's other sessions.
- **Locking accounts:** admins lock accounts of teachers and admins
  (“Account active”); a running session ends with the next request. A sign-in
  with a school account is valid for 10 hours at most.
- **Protection against password guessing:** per name and device and per name
  alone (10 failures → locked for 5 minutes for children, otherwise 30,
  independent of the IP address and of the spelling of the name); whoever
  manages the person lifts the lock under **Users**.
- **No information about names:** a refused login always gives the same
  message, whether the password is wrong, the name is unknown or the class is
  not open.
- **Backup download** only via a form with password or app code and without
  the app key.
- **No default password:** the first admin password is random and must be
  changed. Demo accounts lose their well-known password in normal operation.
- **Against injected code:** book content never reaches the page as HTML;
  strict Content Security Policy (own server only), protection against
  framing, `nosniff`, CSRF protection on all forms.
- **Uploads:** only pictures and sounds (file type is checked), max. 20 MB,
  max. 60 per minute; SVG logos run in a sandbox.
- **Behind HTTPS:** cookies only encrypted (`Secure`), HSTS.

### Security test

Before every version the maintainers automatically attack a **test
instance** with demo data (permissions across classes and roles, CSRF, XSS,
SQL injection, password guessing, headers, default passwords).

### Operating securely

- Only run it over HTTPS (reverse proxy with a certificate).
- Change the first admin password right away; ideally set
  `REQUIRE_2FA_ROLES=admin` for admins.
- Keep `/data/.app_key` separately (e.g. in a password manager), but never
  share it. It is contained in the backups on the server, so only give admins
  access to the `backups` folder. The backup downloaded in the browser does
  not contain it.
- Always keep `APP_DEBUG` set to `false` in production.
- Do not expose port `7290` directly to the internet, only the reverse proxy.
- **`TRUSTED_PROXIES`** covers all internal networks by default (`10.0.0.0/8`,
  `172.16.0.0/12`, `192.168.0.0/16`) so that a reverse proxy works without
  further settings. Known consequence: any device in these networks can fake
  another address with a forged `X-Forwarded-For` header; the sign-in throttle
  per address then does not apply, the lock per account still does. To
  avoid this, enter only the reverse proxy's IP.
- **Delete logs from before 26112001.** Up to version 26101802, the beginning of the
  password entered could end up in the error log (`storage/logs`) if the directory was not
  reachable during a sign-in. Run this once after the update:

  ```bash
  docker exec bildabooky sh -c 'rm -f storage/logs/laravel*.log'
  ```

  Delete copies of the volume `bildabooky_app-storage` as well. If the directory had outages in
  that time, change the passwords of the people affected.
- Update at least once a month, even without a new version number.
