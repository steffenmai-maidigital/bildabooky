# Anleitung: Installation auf Synology (Container Manager) und QNAP (Container Station)

*English version: [synology.md](en/synology.md)*

> **Namen:** Bei **Synology** heißt die Docker-Oberfläche **Container
> Manager** (DSM 7.2 und neuer; auf älteren DSM-Versionen das Paket
> „Docker“). **Container Station** ist das Gegenstück bei **QNAP**. Beide
> Wege stehen in dieser Anleitung; QNAP folgt weiter unten.

## Voraussetzungen

- Synology NAS mit **DSM 7.2** oder neuer
- Paket **Container Manager** aus dem Paket-Zentrum
- mindestens 2 GB Arbeitsspeicher im NAS (ab 4 GB läuft es entspannt)
- Intel/AMD-Modelle (z. B. Plus-Serie) und ARM-Modelle werden unterstützt
- Internetzugang des NAS zu `ghcr.io` für das Image (gut 200 MB) und seine
  Updates; im Betrieb braucht BilDaBooky kein Internet

## 1. Ordner und Compose-Datei anlegen

1. In der **File Station** im freigegebenen Ordner `docker` einen Ordner
   `bildabooky` anlegen und darin einen leeren Ordner **`backups`**. Die Synology
   legt `backups` nicht selbst an; ohne ihn startet das Projekt nicht.
2. Die [docker-compose.yml auf GitHub](https://github.com/steffenmai-maidigital/bildabooky/blob/main/docker-compose.yml)
   öffnen und mit **Download raw file** herunterladen.
3. Die Datei in der File Station nach `docker/bildabooky` hochladen.

Mehr Dateien sind nicht nötig, das Programm steckt im fertigen Image.

## 2. Einstellungen anpassen

`docker-compose.yml` mit dem **Text-Editor** des DSM öffnen (Paket „Text
Editor“) oder später im Container Manager unter Projekt → **YAML
konfigurieren** bearbeiten. Mindestens anpassen:

- `SCHOOL_NAME: "Grundschule am Park"`
- `APP_URL: "https://buecher.meine-schule.de"` (bzw. vorerst
  `http://<NAS-IP>:7290`)
- Port `"7290:80"`: links einen freien Port wählen, falls 7290 belegt ist

Alle Werte erklärt die [README](../README.md). Schulname, Logo, Farben und
Domain lassen sich später auch bequem im Admin-Bereich ändern.

## 3. Projekt anlegen

1. **Container Manager** öffnen → **Projekt** → **Erstellen**.
2. **Projektname:** `bildabooky`
3. **Pfad:** den Ordner `docker/bildabooky` wählen.
4. **Quelle:** „Vorhandene docker-compose.yml verwenden“ (wird erkannt).
5. Den Schritt **Webportal** überspringen (das Webportal richten wir in
   Schritt 5 als Reverse Proxy mit HTTPS ein).
6. **Fertig**. Der erste Start lädt das Image und dauert wenige
   Minuten. Fortschritt: Projekt `bildabooky` → **Protokoll**.

Fertig ist es, wenn beide Container **`bildabooky`** und
**`bildabooky-scheduler`** grün laufen. Dann im Browser öffnen:
`http://<NAS-IP>:7290`.

## 4. Erste Schritte

1. Das erste Admin-Passwort steht im Protokoll: Container Manager →
   Projekt `bildabooky` → **Protokoll** → Zeile „Erstes Admin-Passwort für
   „admin““. Damit als `admin` anmelden und ein eigenes Passwort vergeben.
   (Wer lieber selbst eins festlegt, trägt es vor dem ersten Start als
   `ADMIN_PASSWORD` in die `docker-compose.yml` ein.)
2. Unter **Konto** die Zwei-Faktor-Anmeldung einrichten (empfohlen).
3. Unter **Einstellungen** Schulname, Logo, Farben eintragen.
4. Unter **Klassen** die Klassen anlegen, unter **Benutzer** die Lehrkräfte
   (Rolle *Leiter*, Klassen zuordnen). Die Lehrkräfte legen ihre
   Schüler selbst an und drucken die Anmeldekarten.

Zum Ausprobieren vorher `DEMO_MODE: "true"` setzen: Dann gibt es eine
Lehrerin (`sommer` / `sommer123`), einen Lehrer (`winter` / `winter123`), zwei Kinder (`mia` / `mia`,
`ben` / `ben`) und Beispielbücher. Für den Betrieb danach mit leerer Datenbank
neu beginnen (`FRESH_DB: "1"` für einen Start) oder `DEMO_MODE` auf `"false"`
stellen: Dann gelten die Demo-Passwörter nicht mehr, und die Demo-Lehrkräfte
sind gesperrt.

## 5. HTTPS über den DSM-Reverse-Proxy (für Kamera und Mikrofon)

Browser erlauben Kamera und Mikrofon nur über **HTTPS**. Das DSM bringt alles
dafür mit:

1. **Zertifikat:** Systemsteuerung → **Sicherheit → Zertifikat** →
   **Hinzufügen** → „Zertifikat von Let's Encrypt abrufen“ für
   `buecher.meine-schule.de`. (Der Name muss per DNS auf das NAS zeigen und
   Port 80 erreichbar sein.)
2. **Reverse Proxy:** Systemsteuerung → **Anmeldeportal → Erweitert →
   Reverse Proxy** → **Erstellen**:
   - Quelle: Protokoll **HTTPS**, Hostname `buecher.meine-schule.de`,
     Port **443**
   - Ziel: Protokoll **HTTP**, Hostname `localhost`, Port **7290**
   - Reiter **Benutzerdefinierte Kopfzeile** → **Erstellen → WebSocket**
     (schadet nicht) und zusätzlich `X-Forwarded-Proto` = `https`
3. Unter Systemsteuerung → Sicherheit → Zertifikat → **Einstellungen** dem
   neuen Eintrag `buecher.meine-schule.de` das Let's-Encrypt-Zertifikat
   zuordnen.
4. BilDaBooky jetzt über `https://buecher.meine-schule.de` öffnen. Klappt
   das, die Adresse **dort** unter **Einstellungen → Domain** eintragen
   (oder in der `docker-compose.yml` `APP_URL` darauf setzen und das
   Projekt neu erstellen). Erst eintragen, wenn die Adresse funktioniert —
   sonst sperrt man sich aus; siehe
   [README unter „Domain eintragen“](../README.md#domain-eintragen).

Nur im Schulnetz und ohne öffentliche Domain? Dann geht auch ein
Zertifikat für einen internen Namen aus der eigenen Zertifizierungsstelle;
die Geräte müssen ihr dann vertrauen.

Ausführlich – auch für Nginx Proxy Manager und nginx: [reverse-proxy.md](reverse-proxy.md).

## 6. Port-Freigaben und Firewall

- Von außen erreichbar sein muss nur **443** (HTTPS) und für Let's Encrypt
  **80**. Den Port **7290** nicht im Router freigeben.
- In der DSM-Firewall den Port 7290 höchstens für das lokale Netz öffnen.

## Daten und Sicherung

- Datenbank, Fotos, Tonaufnahmen und der Schlüssel `.app_key` liegen im
  Docker-Volume **`bildabooky_app-data`**, Sitzungen und Protokolle in
  **`bildabooky_app-storage`**. Beides bleibt bei Neustart und Update
  erhalten.
- Sicherungen liegen im Ordner `docker/bildabooky/backups` und lassen sich
  mit **Hyper Backup** zusätzlich auf eine externe Platte sichern. Sie
  enthalten `.app_key`; die Sicherung zum Herunterladen im Browser nicht
  (Schlüssel getrennt aufbewahren, siehe [betrieb.md](betrieb.md)).

## Update

DSM meldet neue Images von `ghcr.io` meist nicht von selbst. Zwei Wege führen zum
Update; die Daten in den Volumes und der Ordner `backups` bleiben bei beiden
erhalten.

**Per SSH, zwei Befehle:**

```bash
cd /volume1/docker/bildabooky
sudo docker compose pull
sudo docker compose up -d
```

**Im Container Manager:**

1. **Projekt** → `bildabooky` → **Aktion → Stoppen**, danach **Aktion →
   Bereinigen**. Das löscht nur die beiden Container.
2. **Image** → `ghcr.io/steffenmai-maidigital/bildabooky` auswählen → **Löschen**.
3. **Projekt** → `bildabooky` → **Aktion → Erstellen**. Container Manager lädt das
   neue Image und startet beide Container.

Beim Start prüft BilDaBooky die Version, sichert die Datenbank und spielt
Änderungen automatisch ein. Ausführlich: [betrieb.md](betrieb.md#updates).

**Bisher selbst gebaut?** Bis Version 26112001 hat das NAS das Image selbst
gebaut. So geht der Umstieg:
[betrieb.md](betrieb.md#umstieg-von-einer-selbst-gebauten-installation).

## Alternative: per SSH

SSH aktivieren (Systemsteuerung → Terminal & SNMP), dann:

```bash
ssh admin@<NAS-IP>
cd /volume1/docker/bildabooky
sudo docker compose up -d
sudo docker compose logs -f app
```

Auf DSM 7.1 mit dem alten Paket „Docker“ gibt es keine Projekte. Dort ist
SSH der einfachste Weg (`sudo docker-compose up -d`, mit Bindestrich).

---

## QNAP Container Station

1. In der **File Station** z. B. den Ordner `/Container/bildabooky` anlegen und darin
   einen Ordner `backups`.
2. Die `docker-compose.yml` wie in Schritt 1 herunterladen und wie in Schritt 2
   anpassen. Bei beiden Diensten den Sicherungsordner mit vollem Pfad eintragen:
   `/share/Container/bildabooky/backups:/backups` statt `./backups:/backups`.
3. **Container Station** öffnen → **Anwendungen** → **Erstellen** →
   Anwendungsname `bildabooky` → den Inhalt der `docker-compose.yml` einfügen.
   Klappt das in der Oberfläche nicht, ist SSH der verlässliche Weg:

   ```bash
   ssh admin@<NAS-IP>
   cd /share/Container/bildabooky
   docker compose up -d
   ```
4. Danach `http://<NAS-IP>:7290` öffnen und wie in Schritt 4 oben
   weitermachen.
5. **HTTPS:** In QTS/QuTS hero unter **Systemsteuerung → Netzwerk- &
   Dateidienste → Reverse Proxy** (bzw. **myQNAPcloud → Reverse Proxy**)
   eine Regel von `https://buecher.meine-schule.de:443` auf
   `http://localhost:7290` anlegen und ein Let's-Encrypt-Zertifikat
   zuweisen.

## Häufige Probleme

| Problem | Lösung |
|---|---|
| Projekt lässt sich nicht erstellen: „bind source path does not exist“ | Der Ordner `backups` fehlt im Projektordner (Schritt 1). |
| Projekt startet nicht, das Image lässt sich nicht laden | Protokoll ansehen. Meist fehlte kurz das Internet, oder eine Firewall sperrt `ghcr.io`: danach erneut **Erstellen**. |
| „Server Error“ im Browser | `APP_DEBUG: "true"` setzen, Projekt neu erstellen, Fehlermeldung lesen, danach wieder auf `"false"` stellen. Als Admin zeigt auch **Hilfe → Letzte Fehler** die Ursache. |
| Kamera/Mikrofon gehen nicht | Seite wird nicht über HTTPS aufgerufen → Schritt 5. |
| „Zu viele Weiterleitungen“ hinter mehreren Proxys | Zwei Stellen erzwingen HTTPS und leiten hin und her. HTTPS nur an einer Stelle erzwingen, z. B. in Nginx Proxy Manager „Force SSL“ ausschalten. |
| Seite ohne Gestaltung hinter einem Proxy, der intern „http“ meldet | In `docker-compose.yml` `APP_URL: "https://eure-adresse.de"` setzen (mit https) oder unter Einstellungen → Domain eintragen — dann erzeugt BilDaBooky nur noch https-Links. |
| Tonaufnahme oder Foto lässt sich nicht hochladen | BilDaBooky nimmt bis 20 MB je Datei an; Fotos werden schon im Browser verkleinert. Steht ein eigener Proxy davor, dort Uploads bis 30 MB erlauben (nginx: `client_max_body_size 30m;`). |
| Nach Update alte Ansicht | Browser-Cache leeren bzw. Seite mit Umschalt+Neu laden. |
| Ausgesperrt nach falscher Domain (Seiten ohne Gestaltung, Anmelden führt ins Leere) | Domain wieder löschen: `sudo docker exec bildabooky php artisan bildabooky:clear-domain` — oder ohne SSH: Container Manager → Container `bildabooky` → **Terminal** → `php artisan bildabooky:clear-domain` |
| Admin-Passwort vergessen | Zweiten Admin bitten, es unter **Benutzer** zurückzusetzen. Gibt es keinen: siehe [betrieb.md](betrieb.md#notfall-admin-passwort). |
