# Guide: Operations — updates, backups, restoring, emergencies

*Deutsche Fassung: [betrieb.md](../betrieb.md)*

Applies to plain Docker as well as Synology/QNAP. On a NAS, run the commands
via SSH with `sudo` in front. The examples assume the Compose project is
called `bildabooky` (the folder name) and lives in the folder `bildabooky`.

The command names are German (`bildabooky:backup` = backup); the table at
the end explains each of them.

## What is stored where?

| Location | Contents |
|---|---|
| volume `bildabooky_app-data` (`/data`) | database `bildabooky.sqlite`, photos/drawings/sound under `medien/`, school logo under `marke/`, key `.app_key` |
| volume `bildabooky_app-storage` | sessions, cache, logs (30 days) |
| folder `./backups` | nightly backups as ZIP files |

**`.app_key` matters:** the two-factor secrets and the stored login cards
are encrypted with it. It is included in every backup on the server, so keep
the `backups` folder away from prying eyes (share permissions for admins
only); BilDaBooky creates the ZIP files without read access for others
(`0640`), so use `sudo` to check or copy them on the host. The backup
downloaded in the browser does **not** contain it. So keep
the key separately once, e.g. in a password manager:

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

`pull` downloads the newest image, `up -d` restarts both containers with it. Your
own `docker-compose.yml` stays as it is. On a Synology you can also use Container
Manager: [synology.md](synology.md#update).

Before updating, check the [CHANGELOG](../../CHANGELOG.md) (in German) under
**Geändert** (changed) for anything you need to do, e.g. a new setting.

**When there is something new:** GitHub builds the image for every new version and
also every Monday. The Monday rebuild does not change the program; it brings the
current patches for PHP, Debian and the PHP packages. So an update is worthwhile
even without a new version number, ideally once a month. The build number under
**Help** shows when the running image was built.

### Switching from a self-built installation

Up to version 26112001 every installation built the image itself. Since then
`docker-compose.yml` downloads the ready-made image. You switch once, and it takes a
few minutes. **Data, accounts and settings are kept:** they are in the volumes
`bildabooky_app-data` and so on, which are named after the project folder. So stay in the
same folder.

1. **Create a backup** as described under [Backups](#backups).
2. **Keep your own Compose file:**

   ```bash
   cd bildabooky
   cp docker-compose.yml docker-compose.old.yml
   ```

3. **Get the new file.** It overwrites the current one:

   ```bash
   curl -fLo docker-compose.yml https://raw.githubusercontent.com/steffenmai-maidigital/bildabooky/main/docker-compose.yml
   ```

   If you installed with `git clone`, use these commands instead. Without the first
   one `git pull` stops because the file has been changed:

   ```bash
   git checkout docker-compose.yml
   git pull
   ```

4. **Transfer your values.** `diff docker-compose.old.yml docker-compose.yml` shows
   the differences. Usually these are the port, `APP_URL`, `SCHOOL_NAME`, `TRUSTED_PROXIES` and
   the `LDAP_…` lines. If the old file contains an `APP_KEY`, it must come along:
   without it the two-factor secrets and login cards can no longer be read.
   Do **not** transfer `image: bildabooky:latest` and `build: .`.
5. **Start:**

   ```bash
   docker compose pull
   docker compose up -d
   ```

   Docker replaces the two containers and keeps using the existing volumes.
6. **Check:** sign in and look at the version under **Help**. If BilDaBooky asks for a
   new initial password and is empty, the project has a different name than before:
   [empty installation after switching](#empty-installation-after-switching).
7. **Tidy up** once everything works: `docker image rm bildabooky:latest` deletes the image
   you built. `docker-compose.old.yml` may contain passwords, so delete it as well.
   Only `docker-compose.yml` and `backups` are still needed in the project folder.

**In Synology Container Manager:** stop the project, rename the old
`docker-compose.yml` in File Station, upload the new one and transfer your values.
Then **Action → Clean** and **Action → Build**. The project name stays the same.

If you want to keep building it yourself, e.g. because of your own changes:
[docker.md](docker.md#building-it-yourself).

### What happens on start

On every start the app container runs `php artisan app:upgrade`:

| Step | Effect |
|---|---|
| Version check | The version stored in the database is compared with the image version. If the database is newer (**downgrade**), the container does not start – nothing is changed. |
| Backup | Before any change a copy of the database is stored in `/data/backups/` (the 10 newest are kept). |
| Migrations | New tables and columns are created. |
| Record | **Help → System** then shows the new version and build number. |

### Notes on individual updates

| From version | What to do |
|---|---|
| after 26112001 | **Ready-made image instead of your own build:** [switch](#switching-from-a-self-built-installation) once. |
| after 26112001 | If the database ever ran in demo mode, the demo passwords no longer work and the demo teachers are locked. |
| after 26101802 | **School directory:** the teachers group is now mandatory. If it was empty, enter it under **Settings → 9**. Until then only members of the admins group can sign in with their school account. Own accounts are not affected. |
| after 26101802 | **Delete old logs:** they may contain parts of directory passwords. Command under [Troubleshooting](#troubleshooting). |

### Versions

Version numbers follow the scheme **YYMMDDNN**: date plus a running number for that
day (`26112001` = first version on 20 Nov 2026). On ghcr.io every image is available
under its number; `latest` is always the newest version.

To decide yourself when a new version arrives, enter the number instead of `latest`
for **both** services, e.g. `ghcr.io/steffenmai-maidigital/bildabooky:26112001`. The Monday
patches are only available for the newest version, under `latest` and under its number.

To list the images on your machine:

```bash
docker image ls ghcr.io/steffenmai-maidigital/bildabooky
```

### Going back to an older version

Because BilDaBooky refuses downgrades, going back also needs the database from before
the update. Media and the key stay as they are.

1. Stop the containers: `docker compose down`
2. Find and restore the backup taken before the update. Its name contains the old
   version and the time, e.g. `backup_v26112001_…`:

   ```bash
   docker run --rm -v bildabooky_app-data:/data alpine ls -1t /data/backups
   docker run --rm -v bildabooky_app-data:/data alpine sh -c \
     'cp /data/backups/FILE.sqlite /data/bildabooky.sqlite && rm -f /data/bildabooky.sqlite-wal /data/bildabooky.sqlite-shm'
   ```

3. In `docker-compose.yml` enter the old number instead of `latest` for **both**
   services, e.g. `image: ghcr.io/steffenmai-maidigital/bildabooky:26112001`.
4. `docker compose up -d`. If the old image is not on your machine, Docker downloads
   it from ghcr.io.

Anything entered since the update is gone afterwards. Older versions no longer get
patches; going back is only a temporary solution.

## Backups

- **Automatic:** every night at 2:30 a.m. by the container
  `bildabooky-scheduler` into `./backups`
  (`bildabooky_YYYY-MM-DD_hhmmss.zip`). Backups are kept for
  `BACKUP_KEEP_DAYS` days (default 14).
- **Right away, in the browser:** as an admin under **Classes → Backup**,
  confirmed with your own password (school accounts: a code from the
  authenticator app). This file does not contain the app key.
- **Right away, by command:**

  ```bash
  docker exec bildabooky php artisan bildabooky:backup
  ```

- **Keep an extra copy elsewhere:** regularly copy the `backups` folder to a
  second device, on Synology e.g. with **Hyper Backup**.

A backup contains `bildabooky.sqlite` (a consistent copy, even while
running), the folders `medien/` (photos, drawings, sound) and `marke/`
(school logo), and `.app_key` – the latter only in the backups on the
server (nightly, by command, before deleting a class, before the summer
holiday mode), not in the one from the browser.

Photos, drawings and sounds that are no longer on any page of a book are
deleted by BilDaBooky at night after 30 days (`bildabooky:prune-media`).
Older backups still contain them.

## Restoring

Tested with the Compose project `bildabooky`. Replace `FILE.zip` with the
name of the backup.

```bash
cd bildabooky
docker compose stop

sudo docker run --rm -v bildabooky_app-data:/data -v "$PWD/backups:/backups:ro" alpine sh -c "
  set -e; mkdir /tmp/r && cd /tmp/r && unzip -q /backups/FILE.zip
  rm -f /data/bildabooky.sqlite /data/bildabooky.sqlite-wal /data/bildabooky.sqlite-shm
  cp bildabooky.sqlite /data/ && rm -rf /data/medien && cp -r medien /data/medien
  if [ -f .app_key ]; then cp .app_key /data/.app_key; fi
  if [ -d marke ]; then rm -rf /data/marke && cp -r marke /data/marke; fi
  echo restored"

docker compose start
```

BilDaBooky fixes the file permissions itself on start.

**Backup from the browser:** it contains no `.app_key`. On the same server
the existing key simply stays in place. On a new server, put back the key
you kept separately before `docker compose start` (file `app_key.txt` in the
folder `bildabooky`):

```bash
docker run --rm -v bildabooky_app-data:/data -v "$PWD:/k:ro" alpine \
  cp /k/app_key.txt /data/.app_key
```

Without the right key everyone has to set up two-factor sign-in again, and
login cards need a new password.

**Moving to another server:** set up BilDaBooky there as described in the
installation guide and start it once, then restore as shown above.

## Test system

A test system is a second, separate instance for trying out updates and
for training:

1. Create a folder `bildabooky-test` with an empty folder `backups` and copy
   `docker-compose.yml` into it. The different folder name gives it its own volumes.
2. In the copy change: `container_name` to `bildabooky-test` and
   `bildabooky-test-scheduler`, the port to `"7291:80"`, `TEST_MODE: "true"` and
   `APP_URL` accordingly.
3. Run `docker compose up -d` in the `bildabooky-test` folder (Synology: a separate
   project `bildabooky-test`).

The test system shows the **TESTSYSTEM** banner at the top.

Tip: enter a fixed version number in production and `latest` in the test system.
Every new version then runs in the test system first.

## Emergencies

### Emergency: admin password

Another admin can reset the password under **Users → Edit**. If there is
none:

```bash
docker exec bildabooky php artisan bildabooky:admin-password admin
# Lost the phone with the authenticator app? Reset two-factor at the same time:
docker exec bildabooky php artisan bildabooky:admin-password admin --disable-2fa
```

The command prints a new starting password that has to be changed at the
next login. It applies to **local** admins (own account in BilDaBooky),
lifts an account lock and signs the account out on all devices.

**No local admin present** (e.g. all admins come from the school directory,
and the directory is down): the command then creates a new local admin with
the given name and prints its starting password. The name must not be taken
yet:

```bash
docker exec bildabooky php artisan bildabooky:admin-password notfall
```

If there are local admins, but none with this name, the command lists the
existing ones.

### Wrong domain entered

```bash
docker exec bildabooky php artisan bildabooky:clear-domain
```

### Troubleshooting

- As an admin: **Help → Latest errors** shows the errors of the last
  30 days (with a button to clear the log).
- In detail: `docker compose logs app`, or in Container Manager
  **Project → Log**.
- For a precise error message in the browser, briefly set
  `APP_DEBUG: "true"`, rebuild and then **always** set it back to `"false"`.
- Delete old logs:

  ```bash
  docker exec bildabooky sh -c 'rm -f storage/logs/laravel*.log'
  ```

  This is advisable once after updating from 26101802 or older. Until then the
  beginning of a directory password could end up in the log if the directory was not
  reachable during a sign-in. Delete copies of the volume `bildabooky_app-storage` as well.

### Empty installation after switching

Your data is not gone; BilDaBooky is just using different volumes. The project name
comes from the folder name, which used to be a different one, e.g. `bildabooky-main`.
To see the old name:

```bash
docker volume ls | grep app-data
```

Start again with the part before `_app-data` as the project name:

```bash
docker compose down
docker compose -p bildabooky-main up -d
```

To make this permanent, add the line `name: bildabooky-main` before `services:` in
`docker-compose.yml`. After that `docker compose up -d` is enough again.

### Resetting everything

`FRESH_DB: "1"` in `docker-compose.yml` deletes the **database and all
media** on the next start. Set it back to `"0"` immediately afterwards,
otherwise it happens again on every start.

## Recurring tasks

| When | What |
|---|---|
| start of the school year | create or rename classes, assign teachers, add children and print login cards |
| end of the school year | check the summer holiday mode (**Settings → 6**): date, options, preview. Three weeks before, BilDaBooky reminds the children to take their books home. |
| monthly | look at **Help → Latest errors** and into the `backups` folder |
| before updates | download a backup |

### Useful commands

| Command | Purpose |
|---|---|
| `php artisan bildabooky:backup` | create a backup right away |
| `php artisan bildabooky:summer-holiday --preview` | preview what the summer holiday mode would delete |
| `php artisan bildabooky:summer-holiday --now` | run the summer holiday mode now (asks for confirmation) |
| `php artisan bildabooky:admin-password admin` | emergency password for a local admin; creates one if there is none (`--disable-2fa` also resets two-factor) |
| `php artisan bildabooky:prune-media --dry-run` | shows how many removed photos and sounds are waiting or would be deleted (without `--dry-run`: delete; otherwise runs at night) |
| `php artisan bildabooky:clear-domain` | remove the domain entered in the settings |

Prefix each with `docker exec bildabooky` (or `docker exec -it` for the
confirmation prompt of `--now`).
