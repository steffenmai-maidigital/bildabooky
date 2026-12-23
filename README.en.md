<img src="public/img/logo.svg" alt="" width="72" height="72">

# BilDaBooky – Community Edition

[Deutsch](README.md) · **English**

[![Latest version](https://img.shields.io/github/v/release/steffenmai-maidigital/bildabooky?label=version&color=2b6cb0)](https://github.com/steffenmai-maidigital/bildabooky/releases/latest)
[![Licence: AGPL-3.0-or-later](https://img.shields.io/badge/licence-AGPL--3.0--or--later-2b6cb0)](LICENSE)
[![Docker: amd64, arm64](https://img.shields.io/badge/Docker-amd64%20%C2%B7%20arm64-2b6cb0)](https://github.com/steffenmai-maidigital/bildabooky/pkgs/container/bildabooky)

**School children create their own books, and all data stays on the school's own server.**

- **For children:** text, photos, drawings, voice recordings and stickers on a tablet, laptop or phone. Finished books
  can be printed or taken home as a single HTML file.
- **For teachers:** class books, templates that pupils hand in, and a sign-in that is only open while the teacher
  unlocks it.
- **For school IT:** one Docker image with SQLite, no cloud, no tracking. A school directory (LDAP, Active Directory) is
  supported but not required.

The interface is available in English, German, French and Spanish; it follows the browser language.

![The BilDaBooky editor: tools on the left, a book page with a hedgehog in the middle, all pages at the bottom](docs/images/bildabooky-editor-en.webp)

More pictures: [www.mai-digital.de/bildabooky.html](https://www.mai-digital.de/bildabooky.html)

## Try it in two minutes

You need Docker. The command downloads the ready-made image (just over 200 MB) and starts it with sample data:

```bash
docker run --rm --name bildabooky-demo -p 127.0.0.1:7290:80 -e DEMO_MODE=true ghcr.io/steffenmai-maidigital/bildabooky:latest
```

Then open <http://localhost:7290> and sign in as the teacher `sommer` with the password `sommer123`. To see a child's
view, unlock class 2b under **Classes → 🔓 Login**, then sign in with a second browser as `mia`, password `mia`, using the
session code shown. `Ctrl + C` stops the demo and deletes its data. The sample books are in German.

To run it permanently, see [Quick start](#quick-start). All guides: [Guides](#guides).

## Good to know

- Browsers only allow camera and microphone over **HTTPS**. For use in class, put a reverse proxy with a certificate in
  front of it.
- There is no hosted service: the school or its IT support runs BilDaBooky itself.
- Fixes are provided for the latest version. GitHub can notify you by e-mail: **Watch → Custom → Releases**.

## Why?

Many parents don't want their children's photos, voices and texts to be
stored with a provider abroad. That's why BilDaBooky runs entirely on your
own server (e.g. a Synology NAS on the school network):

- **no external services**: no CDNs, Google Fonts or analytics scripts.
  The browser only loads files from the school server.
- **photos are shrunk in the browser**, which also strips location data
  (EXIF/GPS) before anything is uploaded.
- **media are not public**: the server only delivers pictures and sounds to
  logged-in people who are allowed to see the book.
- **passwords** are stored only as bcrypt hashes. Two-factor login with an
  authenticator app (TOTP) is optional. Teachers and admins can optionally
  sign in with their **school account** (Active Directory, Samba, Univention,
  OpenLDAP) — children always have their own accounts.
- **books to take home**: every book can be downloaded as *one* HTML file
  (with all pictures and sounds). It works offline in any browser, even after
  the school year is over.

## Features

| Area | What you can do |
|---|---|
| Creating | text (5 fonts, colours, size, background), photos, camera, drawing with eraser, sound recording, around 900 stickers in ten groups (look the same everywhere), shapes, page colours |
| Handling | drag, resize, rotate (with snapping), layers, duplicate, undo, autosave, big buttons for small hands |
| Formats | portrait, square, landscape |
| Reading | turn pages with buttons, swiping or arrow keys, full screen, tap to play sounds |
| Sharing | two buttons on your own book: **with the teacher** (appears for them under “Children’s books” in the “Shared” group) or **with the class** (all children can read it) |
| Companion Cara | a black cat in the bottom right who sleeps until you tap her; then she gives tips suited to your role and page. She only speaks on her own in reply to an action: after saving (“Saved.”), on an error message and inside a book after actions (e.g. photo added, handed in, last page). Nothing appears after a time. She has no opinions, only facts; on the login page she tells you about free software after a tap (with a link to `SOURCE_URL`). Can be dragged or moved with the arrow keys, “Put to sleep” keeps her quiet, respects “reduce motion”. Admins can switch her off centrally, everyone can hide her for themselves in their account ([docs/CARA.md](docs/CARA.md)) |
| Summer holiday mode | admins set a date; at 3 a.m. on that day all student accounts are permanently deleted together with their books, photos, recordings and log entries — with a backup beforehand and a notice to the children three weeks in advance |
| Class book | the whole class writes in one book together; changes by others appear after a few seconds, simultaneous edits to the same page are merged, and you can see who is working where |
| Classes and subjects | admins create classes and subjects and set for each class which subjects it has and who teaches them; a class can have several teachers, a teacher several classes with different subjects. Children see their books sorted by subject, create them in a subject and move them; all teachers of a class see all children’s books, class books and templates of the class, with a subject filter (own subjects first); a teacher’s own books are seen only by that teacher and the admins |
| Templates | the teacher provides a book, each child creates their own version; “Children's versions” overview showing “started” and “handed in” |
| Change log | per book: who changed what and when (text, pictures, pages, title, sharing, hand-in) — for teachers and admins only |
| Output | print / PDF (A4 or square), file to take home |
| Users | first and last name, username, class; create whole class lists at once |
| Login cards | optional: additionally store the password encrypted so cards can be reprinted at any time |
| School directory | optional under **Settings → 9**: teachers and admins sign in with their school account (LDAP bind, no password in BilDaBooky); role from groups (teachers, admins), account created at first sign-in, “Test connection”; own accounts keep working |
| Login sessions | children can only log in when a teacher of their class has opened login (60/120/180 minutes or up to 7 days, then until 5 pm), with password **and** a 6-digit session code — for children this replaces two-factor login. All teachers of the class see the reason, the code and who is logged in, and can end the session early with a reason (children are logged out). History kept for 60 days. Admins can switch it off |
| Security | two-factor (TOTP) with recovery codes for teachers and admins — per group mandatory, optional or off, school directory groups with mandatory, exception per person; protection against password guessing; lock accounts of teachers and admins (“Account active”, the session ends at once); a password change ends the other sessions |
| Languages | German, English, French, Spanish. The language is detected from the browser and can be switched. Anything missing is shown in German. |
| Branding | admins set the school name, logo, colours (accent, header, background), footer text and domain directly in the interface |
| Imprint and privacy policy | can be switched on individually, as your own text or a link to the school website; reachable without logging in, linked on the login page and in the footer; with a template for the privacy policy (written for German schools) |
| Help | quick guide, system, licence, latest errors of the past 30 days (admins, with “Clear log”) and changelog under “Help” in the footer |
| Operations | Docker, SQLite, nightly backup (database + media as ZIP), removed photos and sounds are deleted after 30 days |

## Roles

| Role | May |
|---|---|
| **Admin** | a tick on a teacher (“Also admin”) — administration: create classes and subjects, manage teachers and admins, branding, domain and licence, lock accounts, download backups (with password). **No** access to children’s books, class books or templates — except in classes the admin teaches (then like a teacher); teachers’ own books are always visible to admins and can be managed by them |
| **Leiter** (leader, i.e. teacher) | leads one or more classes: adds students there, resets passwords, prints login cards; creates class books and templates; sees and edits **all** children’s books, class books and templates of their class; reads the change log; their own books are seen only by them and the admins |
| **Ersteller** (creator, i.e. student) | create, share and take home their own books; write in class books; create their own version from templates and hand it in; read books shared with the class |

### Who sees which book?

| Book | Child (owner) | other children in the class | teacher of the class |
|---|---|---|---|
| own book, not shared | edit | — | view, help, change log |
| own book, “with the teacher” | edit | — | as above, in the child’s “Shared” group |
| own book, “with the class” | edit | read | as above, in the child’s “Shared” group |
| class book | — | everyone edits | edit, delete/reorder pages, change log |
| template | — | view, start own version | edit, versions, change log |
| version from a template | edit, hand in | — | always visible, help, change log, give a handed-in version back with a message |

A teacher’s own books (no class book, no template) are seen, edited, printed, copied and deleted only by that teacher and the admins — photos, sounds and the change log included. Other teachers of the class do not see them. If the teacher shares one “with the teacher”, the other teachers of the class can read it, “with the class” the children as well; they cannot edit it.

Admins don’t see children’s books, class books or templates. If an admin also teaches, assign them to classes and subjects like a teacher; they then see exactly the books of those classes. Teachers’ own books are always visible to admins. Note: the backup technically contains all data — whoever may download it (admins, with their password) can access everything.

## Guides

- [Installing with Docker](installation/en/docker.md) — Linux server, mini PC, Docker Desktop, HTTPS with Caddy
- [Installing on Synology (Container Manager) and QNAP (Container Station)](installation/en/synology.md) — incl. HTTPS via the DSM reverse proxy
- [Operations](installation/en/operations.md) — updates, backups, restoring, emergencies

## Quick start

You need Docker with Compose. One file is enough; the program is in the ready-made
image:

```bash
mkdir -p bildabooky/backups && cd bildabooky
curl -fLO https://raw.githubusercontent.com/steffenmai-maidigital/bildabooky/main/docker-compose.yml
docker compose up -d --wait
docker compose logs app | grep -A1 "Erstes Admin"
```

BilDaBooky is then available at <http://localhost:7290>. The last line shows the randomly
generated initial password for `admin` (the container log is in German); it must be
changed at the first sign-in. To choose your own, enter it as `ADMIN_PASSWORD` in
`docker-compose.yml` before the first start. School name, port and address are set there too.

**Update:** `docker compose pull && docker compose up -d`. GitHub rebuilds the image every
Monday with current patches, so updating is worthwhile even without a new version number.
More in the guide [Operations](installation/en/operations.md).

**Built it yourself so far?** Up to version 26112001 that was the usual way. Your data is
kept when you
[switch to the ready-made image](installation/en/operations.md#switching-from-a-self-built-installation).

**Just trying it out:** this command starts a demo on your own machine. Its data is lost
when you stop it with **Ctrl+C**.

```bash
docker run --rm -p 127.0.0.1:7290:80 -e DEMO_MODE=true ghcr.io/steffenmai-maidigital/bildabooky:latest
```

It creates two teachers (`sommer` / `sommer123` and `winter` / `winter123`), class 2b
with five subjects, two children (`mia` / `mia`, `ben` / `ben`) and sample books. For the
children to log in, a teacher opens login for the class under “Classes → 🔓 Login” and
gives them the session code.

With Compose it works the same way: `DEMO_MODE: "true"` in `docker-compose.yml`. Once the
value is back to `"false"`, the demo passwords no longer work and the demo teachers are
locked.

### Synology (Container Manager)

Step by step in [installation/en/synology.md](installation/en/synology.md).
**Important:** browsers only allow camera and microphone over **HTTPS**; the
guide shows how to do this with the DSM reverse proxy.

### School branding

Under **🎨 Settings** (admins only):

1. **School**: name and an optional footer text (e.g. the address).
2. **Domain** (optional): the address everyone uses to reach BilDaBooky,
   e.g. `https://books.my-school.org`. It is printed on the login cards and
   BilDaBooky builds all links with it. See
   [Entering the domain](#entering-the-domain) below.
3. **Colours**: accent (buttons), header, background, with live preview.
   The text colour on top is chosen light or dark automatically so that
   everything stays readable.
4. **Licence**: licensee and licence key (see below).
5. **Logo**: PNG, JPG, WebP or SVG (max. 2 MB). It appears in the header, on
   the login page and as the browser icon.

These settings take precedence over `SCHOOL_NAME` and `APP_URL` from the
Compose file.

### Entering the domain

BilDaBooky builds **every** address with the domain you enter: the links on
the login cards, the redirect after logging in and the addresses of each
page's stylesheets, scripts and pictures.

**So only enter it once the address already works.** The safest order:

1. Set up the reverse proxy and certificate (see the guides).
2. Open BilDaBooky via the new address, e.g. `https://books.my-school.org`.
3. Only then enter the address under **Settings → Domain**.

**What happens if the address doesn't work yet?** Pages then load their
styling from an address that doesn't respond, and logging in redirects
there — you can no longer reach the settings to fix it. That's why
BilDaBooky asks for confirmation when you enter a domain you are **not**
currently using (“Yes, the address is correct …”).

**Emergency exit** if it happened anyway: this command removes the domain
you entered; afterwards `APP_URL` from the Compose file (or the address you
use to open BilDaBooky) applies again.

```bash
sudo docker exec bildabooky php artisan bildabooky:clear-domain
```

On Synology this also works without SSH: Container Manager → container
`bildabooky` → **Terminal** tab → start a session → enter
`php artisan bildabooky:clear-domain`.

If the field is left empty, `APP_URL` from the Compose file simply applies.

### Summer holiday mode

Under **Settings → 6 · Summer holiday mode** (admins only):

- switch it on and choose the **date of execution** (tomorrow at the
  earliest); the deletion runs at 3 a.m. on that day
- **all student accounts** are deleted together with their books (including
  versions from templates), photos, recordings and log entries; teachers and
  admins remain
- options: also delete class books and templates (default: yes), delete the
  classes themselves (default: yes), repeat every year on the same day
- switching it on requires a confirmation; a preview shows what would be
  deleted
- three weeks before, everyone sees a notice — children are asked to take
  their books home as files
- immediately before, a backup `…_before-summer-holiday.zip` is created in the
  `backups` folder (deleted after `BACKUP_KEEP_DAYS` like every backup)

It is run by the scheduler container; if none is running, BilDaBooky checks
at most once an hour after a web request. Manually:

```bash
docker exec bildabooky php artisan bildabooky:summer-holiday --preview   # preview
docker exec -it bildabooky php artisan bildabooky:summer-holiday --now  # run now
```

### Editions and licence

| Edition | What |
|---|---|
| **Community Edition** | the open-source version. Complete, without restrictions and without expiry. |
| **Supported Edition** | the same software with a maintained support licence (Standard or Enterprise). |

The licence is **for information only and has no functional effect**.
Admins enter it under **Settings → 4 · Licence**: the licensee and a
20-character key. It is shown in the footer under **Help**. Expired support
is shown in red there; the application keeps working without restrictions.

Licence key schema (20 characters):

| Positions | Meaning | Example |
|---|---|---|
| 1 | `1` = Standard licence, `2` = Enterprise licence | `1` |
| 2–9 | customer number (8 characters, letters and digits) | `GSPARK01` |
| 10–15 | end of support as `YYMMDD` | `270731` |
| 16–20 | number of licences (5 digits, `99999` = unlimited) | `00500` |

Example: `1GSPARK0127073100500`. Only keys that match the schema are saved.

### Settings (environment variables)

| Variable | Default | Meaning |
|---|---|---|
| `SCHOOL_NAME` | Unsere Grundschule | shown in the header and on the login page |
| `APP_URL` | http://localhost:7290 | public address (for login cards). If it starts with `https://`, BilDaBooky builds all links with this address and https — needed behind proxy chains that report “http” internally (e.g. an upstream proxy in front of Nginx Proxy Manager). The domain in the settings takes precedence |
| `ADMIN_USERNAME` / `ADMIN_PASSWORD` | admin / *(empty = random, printed in the log)* | first login, only on the very first start |
| `LDAP_HOST`, `LDAP_PORT`, `LDAP_SSL`, `LDAP_BASE_DN`, `LDAP_USERNAME`, `LDAP_PASSWORD`, … | *(empty)* | optional initial values for the school directory; everything is maintained under **Settings → 9** (see `.env.example`) |
| `REQUIRE_2FA_ROLES` | *(empty)* | initial value: e.g. `admin,teacher` sets the two-factor level of these groups to mandatory; afterwards maintained under **Settings → 8** (never for children) |
| `DEMO_MODE` | false | `true` creates sample data, for trying it out only |
| `SOURCE_URL` | *(empty)* | link to the source code in the footer (see licence) |
| `COMMUNITY_URL` | = `SOURCE_URL` | additional page for questions, shown under “Help → Support” |
| `GITHUB_URL` | GitHub project | source code and bug reports, shown under “Help → Support” (empty = hide) |
| `PROJECT_URL` | `https://www.mai-digital.de` | project page, shown under “Help → Support” (empty = hide) |
| `BACKUP_KEEP_DAYS` | 14 | how long nightly backups are kept |
| `LOG_DAILY_DAYS` | 30 | how long the daily logs are kept |
| `FRESH_DB` | 0 | `1` deletes the database **and** media on start. Set it back to `0` immediately afterwards. |
| `TRUSTED_PROXIES` | internal networks | reverse proxies whose information (real IP, HTTPS) is trusted; `*` = trust everyone (not recommended) |
| `APP_TIMEZONE` | Europe/Berlin | time zone for times and nightly tasks; the same for both services |

The `APP_KEY` is generated on the first start and stored in the data volume
(`/data/.app_key`). This keeps logins, two-factor secrets and login cards
valid even after the container is recreated. **This file is part of the
backup.** Without it, two-factor and stored cards can no longer be
decrypted. The nightly backups in the `backups` folder contain it, the
backup downloaded in the browser does not: keep the key separately (e.g. in
a password manager).

### Data and backups

- `app-data` (volume): database `bildabooky.sqlite`, media under `medien/`, `.app_key`
- `./backups`: a ZIP with database, media and `.app_key` every night at 2:30 a.m.
- Admins can download a backup at any time under **Classes → Download backup**. They confirm with their password (school accounts: a code from the authenticator app); the file does not contain the app key.
- Photos, drawings and sounds that are no longer on any page are deleted by BilDaBooky after 30 days (at night, `bildabooky:prune-media`).

Restoring and moving: see [installation/en/operations.md](installation/en/operations.md).

## Versions and Docker images

Version numbers follow the scheme **YYMMDDNN**: date plus a running number for that
day. `26101101` is the first version on 11 October 2026, `26101102`
the second one that day.

The image is available for Intel/AMD and ARM:

| Name | Content |
|---|---|
| `ghcr.io/steffenmai-maidigital/bildabooky:latest` | the newest version |
| `ghcr.io/steffenmai-maidigital/bildabooky:<version>` | a specific version, e.g. `:26112001` |

GitHub rebuilds the newest version every Monday so that it contains the current patches
for PHP, Debian and the PHP packages. The rebuild does not change the program. How to pin
a version or go back is explained under
[Operations](installation/en/operations.md#versions), how to check an image in
[SECURITY.md](SECURITY.md#checking-the-image). What changes in each version is listed in
the [CHANGELOG](CHANGELOG.md) (in German).

## Development

```bash
docker build --pull -t bildabooky:dev .
docker run --rm -p 7290:80 -e DEMO_MODE=true -e APP_DEBUG=true bildabooky:dev
```

Structure:

```
app/Models          Book, Page, Media, SchoolClass, User (roles, permissions, 2FA)
app/Http/Controllers  books, pages, media, users, classes, account, login
app/Support         Totp (RFC 6238), Backup, Lang, Branding, License
public/js/book.js   page rendering (editor, reader, print, file to take home)
public/js/editor.js editor
public/js/reader.js reader
lang/*.json         translations (the German texts are the keys)
```

No build step: no Node and no npm. CSS and JavaScript live directly in
`public/`. Identifiers in the code are English (see [docs/RENAMING.md](docs/RENAMING.md)); comments are bilingual (German and English).

### Translating

All interface texts are written in German and serve as keys. For a new
language:

1. Copy `lang/en.json` to `lang/xx.json` and translate the values.
2. Add it under `sprachen` in `config/bildabooky.php`.
3. Keep placeholders such as `:name` unchanged. Before each version the
   maintainers check that everything is translated.

Missing texts automatically appear in German.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Please don't report security issues
publicly, see [SECURITY.md](SECURITY.md).

## Licence

[GNU Affero General Public License v3.0](LICENSE) (AGPL-3.0-or-later).

You may use, modify and share BilDaBooky freely. Anyone who runs a
**modified** version as a web service must offer its users the source code
of that version. That's what `SOURCE_URL` is for: the link appears in the
footer.

**Third-party components** and their licences are listed in
[THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md), among them the stickers and icons:
[Twemoji](https://github.com/jdecked/twemoji) © Twitter, Inc and other contributors,
[CC BY 4.0](https://creativecommons.org/licenses/by/4.0/).

© 2026 Steffen Mai
