# Updating AVideo: Streamer and Encoder

AVideo is updated with Git. The main site (the **Streamer**) and the **Encoder** are separate Git folders: update each one with `git pull`, then apply the database and plugin updates that AVideo shows you.

## How do I know when an update is available?

Sign in as administrator, open the main menu (☰) and, under **Admin Menu**, click **Update version**. The page shows:

| Part of the page | What it tells you |
| --- | --- |
| **Code update status** | Compares the code on your server with the latest code on GitHub (branch `master`). **Your code is outdated** means there are newer changes to download with `git pull`. Results are cached for up to one hour; downloading a different commit triggers a fresh check. |
| **Latest release** | The latest published release, and whether your code is older or newer than it. |
| **AVideo version (database)** | Your database version. If database updates are waiting, it lists them with an **Update Now** button. |

When database updates are waiting, administrators also see an **Update required** message while browsing the site.

The newest changes are always on the [master branch](https://github.com/WWBN/AVideo/commits/master/).

## Should I run `git pull` every week?

Checking once a week is a good routine. Do not automate `git pull` alone: after it, the database and plugin steps below may need you.

## Before updating

Make a backup of the database, `videos/configuration.php` and any paid or custom plugins, and copy it off the server. See [Back up and restore AVideo](How-to-make-a-backup).

## Update the Streamer and Encoder

**Advanced (server access needed).** Open a terminal on the server (SSH) and paste:

```bash
cd /var/www/html/AVideo
sudo -u "$(stat -c %U .)" git pull
```

This downloads the new files. `sudo -u "$(stat -c %U .)"` runs Git as the owner of the folder, so you do not get "Permission denied" or "detected dubious ownership" errors. If there is nothing new, Git answers `Already up to date.`

If your own Encoder is installed (often in `/var/www/html/AVideo/Encoder`), update it too:

```bash
cd /var/www/html/AVideo/Encoder
sudo -u "$(stat -c %U .)" git pull
```

Replace the paths if your installation is somewhere else. The Streamer path is the value of `systemRootPath` in `videos/configuration.php`. Updating the Streamer does not update the Encoder.

Using Docker? See [Running AVideo with Docker](Running-AVideo-with-Docker#updating).

## Update the database

1. Open **Update version** again.
2. If updates are listed, click **Update Now**. Repeat until none is left: each click applies the next version, in order.
3. If you have your own Encoder, sign in to it as administrator, open its **Update** tab and apply any update listed there.

After a successful Streamer update, the page opens the current status again. Refreshing or resubmitting an already completed update does not run that migration again.

`git pull` never updates the database by itself. Do not change the version number in the database by hand to hide an error: that skips a required update.

## Update plugins and install new tables

Free plugins are part of AVideo and were already updated by `git pull`.

Paid plugins are **not** updated by `git pull`. Download their latest version from the [AVideo marketplace](https://streamphp.com/marketplace/) and install it over the old one (see [Install a plugin](How-To-Install-a-new-Plugin)).

Then open **Plugins** and click **Update** on every plugin that says "run the update", or click **Update All Plugins** (it appears only when a plugin needs it).

### Run plugin tables

In **Plugins**, click the red **Install tables** button wherever it appears, **also on disabled plugins**. Some database updates link to tables of other plugins (for example Live); when those tables are missing, **Update Now** fails with errors such as `errno: 150 "Foreign key constraint is incorrectly formed"`. Installing the tables does not enable the plugin.

Do not reset a plugin just because it has an update: a reset can delete its settings. See [Reset a plugin](How-to-Reset-an-AVideo-Plugin).

## Verify the update

Sign in as administrator and as a normal user, play a video, upload a short video, make a short live test if you use live, and test payments or other important plugins. Look for errors in `videos/avideo.log` (see [How to find errors](How-to-find-errors-on-AVideo-Platform)).

## If the update fails

| What you see | What to do |
| --- | --- |
| `git pull` says "Permission denied" or "detected dubious ownership" | Run it as the owner of the folder, as shown above. If parts of the folder belong to the web server user (`www-data`), see [Secure file permissions](Secure-File-Permissions). |
| `git pull` says "Your local changes to the following files would be overwritten" | Someone edited AVideo's own files on the server. See [Resolving Update Conflicts](#resolving-update-conflicts). |
| **Update Now** says `Duplicate column name` or `Table ... already exists` | That part is already in the database, possibly from an earlier attempt. Reload **Update version**. If the same update stays listed, save the exact error and ask for help before retrying. |
| The page shows **Invalid update file** after a completed update, with an unexpected layout | An older version of the page can reject a resubmitted form after the update has already completed. Download the latest code and open **Update version** from the menu again. Current code returns to the status page without repeating the completed migration. |
| Updating from database version **30.3** fails near `IF NOT EXISTS age_restricted` | Download the latest code with `git pull`, then return to **Update version** and click **Update Now** again. The update runner now checks whether the column exists before adding it, on both MySQL and MariaDB. Do not change the database version by hand. |
| **Update Now** says `Foreign key constraint is incorrectly formed` (errno 150) | [Run plugin tables](#run-plugin-tables) for every plugin, including disabled ones, then click **Update Now** again. |
| **Update Now** shows another database error | Write down the error and the version. Do not edit the database version. If the site stopped working, restore your backup and ask for help with the exact message. |
| A blank or almost blank page after updating | Current AVideo needs **PHP 8.2 or newer**; check the version in **Health Check** or ask your host. Make sure `git pull` finished (copying files from another computer can leave old files). Read `videos/avideo.log` and the Apache error log, then clear the cache: **Site Configurations**, tab **Advanced Configuration**, button **Clear Cache Directory**. |
| The Admin Panel opens only the Dashboard, or buttons do nothing | Reload with **Ctrl+F5** so the browser loads the new scripts. If it continues, run `git pull` again (fixes are published often) and check the [browser console](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors). |
| The **Admin Menu** disappeared after the update | See [No Admin Menu](Users-Permissions#i-am-signed-in-as-admin-but-there-is-no-admin-menu). |
| A paid plugin stopped working (for example, notification e-mails stopped) | Update it from the marketplace, then click its **Update** / **Install tables** buttons. |

If you cannot open **Update version** in the browser, apply the database updates from the server:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php updatedb.php
```

It applies every waiting database update, in order, and ends with `Done!` only after they succeed. It stops at the first SQL error; check `videos/avideo.log` before retrying. An earlier part of the update may already have changed the schema, so do not edit the database version to skip the error.

### Resolving Update Conflicts

If `git pull` stops because local changes would be overwritten, make AVideo's files match the official version again. **This deletes every change made to AVideo's own files.** Your videos, `videos/configuration.php` and paid plugins are not touched, because Git does not track them. Make a backup first, then run, in the folder where the error happened (Streamer or Encoder):

```bash
sudo -u "$(stat -c %U .)" git fetch --all
sudo -u "$(stat -c %U .)" git reset --hard origin/master
sudo -u "$(stat -c %U .)" git pull
```

The last command should answer `Already up to date.`

### Resolving Specific Git Conflict: WebRTC2RTMP Permission Issue

On installations older than January 2025, the file `plugin/WebRTC/WebRTC2RTMP` can block the update with "Your local changes to the following files would be overwritten". Run the commands in [Resolving Update Conflicts](#resolving-update-conflicts) from `/var/www/html/AVideo`. Current versions no longer keep this file in Git: AVideo copies it from `plugin/WebRTC/assets/` the next time the WebRTC server starts.

## Why downloading the GitHub ZIP and copying files is not a good update method

The ZIP has no Git information, leaves deleted files behind, can overwrite your settings and paid plugins, and makes later `git pull` updates fail. Always use `git pull` in the existing folder.

## Common questions

### Which PHP version does AVideo need?

PHP 8.2 or newer (the installer checks this). **Health Check** in the Admin Panel shows the version your site uses. Update PHP before pulling a new AVideo version on an old server.

### Is it safe to upgrade Ubuntu (for example 20.04 to 22.04)?

An in-place Ubuntu upgrade replaces PHP, Apache, MySQL/MariaDB and FFmpeg at the same time, so test it on a copy first. Ubuntu 20.04 (PHP 7.4) and 22.04 (PHP 8.1) do not ship PHP 8.2 or newer by default; Ubuntu 24.04 (PHP 8.3) does, so 22.04 is not enough for current AVideo. The safest path is a new server:

1. Install a new server with the [Ubuntu 24.04/26.04 guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).
2. Restore your backup there: see [Back up and restore AVideo](How-to-make-a-backup#restore-checklist).
3. Test it, then point your domain to the new server.
