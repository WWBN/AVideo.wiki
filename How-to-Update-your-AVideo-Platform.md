# Updating AVideo: Streamer and Encoder

The normal and recommended way to update an AVideo installation is with Git. If the Streamer and Encoder were installed as Git checkouts and have no conflicting local changes, updating the application files should be as simple as running `git pull` in each installation directory.

Updating the files is only the first part of an AVideo update. Afterward, always check for database migrations and plugin updates as described below.

## Before updating

Back up the database, `videos/configuration.php`, custom or paid plugins, and any other local customizations. Keep a copy of the backup outside the live server. This is especially important because the conflict-resolution procedure below intentionally discards modifications to tracked source files.

## Update the Streamer and Encoder

The update process is the same for both applications: enter the Git checkout and run `git pull`. They are separate checkouts, so run it once in the Streamer directory and once in the Encoder directory:

```bash
cd /var/www/html/AVideo
git pull

cd /var/www/html/AVideo/Encoder
git pull
```

The paths may be different on your server. You can confirm the Streamer directory from `systemRootPath` in `videos/configuration.php`. Some installations use `/var/www/html/AVideo-Encoder` for the Encoder or host it on another server; run the same `git pull` in its actual directory.

Updating the Streamer does not automatically update a separately installed Encoder. Keep both components current and test a short encoding job after the update.

## Troubleshooting

### Resolving Update Conflicts

If `git pull` reports that local changes would be overwritten, reset the affected checkout to the current remote version:

```bash
sudo git fetch --all
sudo git reset --hard origin/master
```

Run these commands from the Streamer or Encoder directory where the error occurred. `git fetch --all` retrieves the current remote commits, and `git reset --hard origin/master` makes every tracked file match the remote `master` branch, permanently discarding all local modifications to those files. After the reset, `git status` should be clean and a new `git pull` should report that the checkout is up to date.

This reset does not remove untracked files. They normally do not prevent a pull, but you can identify them with `git status` and remove obsolete files deliberately if necessary.

### Resolving Specific Git Conflict: WebRTC2RTMP Permission Issue

The WebRTC executable may block an update when it is running or when its contents or permissions were modified locally. The relevant part of the error looks like this:

```text
error: Your local changes to the following files would be overwritten by merge:
        plugin/WebRTC/WebRTC2RTMP
Please commit your changes or stash them before you merge.
Aborting
```

Stop the process, reset the Streamer checkout, restore the executable permission, and start it again:

```bash
cd /var/www/html/AVideo/plugin/WebRTC
pkill WebRTC2RTMP
sudo git fetch --all
sudo git reset --hard origin/master
chmod +x WebRTC2RTMP
./WebRTC2RTMP
```

The Git commands work from this subdirectory but reset the entire Streamer checkout, not only `WebRTC2RTMP`. The commands intentionally discard every tracked local modification. `chmod +x` restores the executable permission, and the last command starts `WebRTC2RTMP` again so that its operation can be verified.


## Why downloading the GitHub ZIP and copying files is not a good update method

A GitHub ZIP is a source snapshot, not an update mechanism. Copying its contents over a running installation can cause several problems:

- The ZIP does not contain the `.git` history and metadata required to track the installed version and future changes.
- Copying files over an existing Git checkout does not update Git's index. A later `git pull` may see the copied files as local modifications and refuse to continue.
- Files deleted or renamed upstream can remain on the server, leaving obsolete code mixed with the new version.
- An interrupted or incomplete transfer can mix files from different releases.
- Copying can overwrite local configuration, customizations, paid plugins, ownership, or executable permissions.
- Git can show exactly what changed and apply repository deletions and renames; a manual file copy cannot do that reliably.

For those reasons, do not download `master.zip` and overwrite the live Streamer or Encoder as a routine update. Use `git pull` in the existing checkout. A ZIP should be reserved for exceptional recovery or installation cases where Git cannot be used, with a complete backup and a deliberate clean deployment rather than copying it over the live directory.

## Update the database

After pulling the Streamer files, sign in as an administrator and open **AVideo menu -> Update version**. Install every new database update offered by AVideo, in the order shown. The code and database schema must remain compatible.

Do not assume that `git pull` applies database migrations. Do not edit the stored database version or manually run old SQL files merely to make an error disappear; doing so can skip a required migration or apply one twice.

## Update plugins and install new tables

After every Streamer update, open the Plugins Manager and:

1. Check for updates to all installed plugins, including paid plugins.
2. Install the latest compatible plugin files using the supported plugin update method.
3. Look for **Install tables**, **Plugin tables**, **Update**, or other database-migration controls and run the updates that are offered.
4. Check plugins that are installed but disabled as well; they may still require updated files or tables before they are enabled again.
5. Clear the AVideo cache and test every business-critical plugin.

Do not reset a plugin merely because an update is available. Resetting can remove its configuration or data. See [Install a Plugin](How-To-Install-a-new-Plugin) and [Reset a Plugin](How-to-Reset-an-AVideo-Plugin) for the supported procedures.

## Verify the update

Before ending the maintenance window, test administrator and normal-user login, playback, one short upload and encoding job, live streaming if used, scheduled tasks, and any payment, storage, notification, or other critical plugins. Check the application and Encoder logs during the tests.

The update is complete only when the Streamer files, Encoder files, database schema, and installed plugins are all current and compatible.

See [Back Up and Restore AVideo](How-to-make-a-backup) and [How to Find Errors](How-to-find-errors-on-AVideo-Platform).
