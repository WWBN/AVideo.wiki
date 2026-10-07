# Command-line tools in the `install` folder

**Advanced (server access needed).** The `install` folder of AVideo contains the setup page and many small maintenance scripts that you run in a terminal on the server (SSH). They fix or repair things in bulk: recover a password, apply database updates, clean files, and so on.

## Keep the `install` folder

Do not delete the `install` folder and do not add your own `.htaccess` to it:

- the setup page locks itself after installation (it only shows "Installation complete");
- the scripts refuse to run from a browser (they answer "Command Line only");
- AVideo's own files in this folder are replaced by `git pull`; your changes there would block updates.

## How to run a script

Open a terminal on the server and go to the `install` folder (replace the path if your site is elsewhere):

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php recoverPassword.php
```

Replace `recoverPassword.php` with the script you need. Always run the scripts **from inside the `install` folder**: many of them find the site with a relative path. `sudo -u www-data` runs the script as the web server user (`www-data` on Ubuntu), so the files it creates can still be used by the site. Make a [backup](How-to-make-a-backup) before running anything that changes or deletes data.

## Useful scripts

| Script | What it does |
| --- | --- |
| `recoverPassword.php` | Sets a new password for any user. It asks for the user name, the new password twice, and whether to mark the e-mail as verified. It also activates the user. |
| `makeAdmin.php` | Makes an existing user an administrator. It asks for the user name. |
| `createAdminUser.php` | Creates a new administrator. It asks for a user name and a password. |
| `updatedb.php` | Applies all waiting AVideo database updates, the same as **Update version → Update Now**. |
| `clearCache.php` | Deletes AVideo's cache. It is rebuilt automatically. |
| `resetPlugins.php` | Use it if a plugin setting locked you out. Option `1` resets the settings of all plugins, `2` only the settings of **CustomizeUser**, `3` removes all plugins from the database (all plugins become disabled). It also clears the cache. |
| `installPluginsTables.php` | Creates missing plugin tables. Option `2` creates tables only. Option `4` updates plugins. Options `1` and `3` also **enable** a list of plugins; avoid them on a working site. |
| `updateDiskUsage.php` | Recalculates the size of every video (used by disk-usage reports). |
| `deleteOrphanFiles.php` | Lists files in the `videos` folder that no video uses, shows the total size and asks `y/n` before deleting them. |
| `deleteThumbsFiles.php` | Deletes the generated thumbnail images of all videos so they are created again. |
| `getAllWebp.php` | Creates the missing animated preview (`.webp`) of each video, using your Encoder. It can take a long time on big sites. |
| `liveLinks.php` | Prints the live server address and stream key of up to 20 users who can stream. The output contains secret stream keys: do not share it. |
| `removeRepeatedPlaylists.php` | Removes duplicated empty **Favorite** and **Watch later** playlists. |
| `removeViewsStatisticsErrors.php` | Removes duplicated view records (keeps one per video per visitor session). |
| `deleteStorageFiles.php` | Only for the **YPTStorage** plugin: deletes local copies of files already sent to the storage. |
| `importChannel.php` | Copies the public videos of a channel from another AVideo site. It asks for the channel URL (it must contain `/channel/`). See [Import a channel](Import-Channel-command-line). |
| `getMp3FromVideo.php` | Creates the MP3 audio copy of one video. It asks for the video ID, and asks `y/n` before replacing an existing MP3. |
| `getMp3FromAll.php` | Creates the missing MP3 audio copy of every video. It can take a long time on big sites. |
| `verifyAllMP3Lengths.php` | Checks the MP3 copy of every video and creates it again when it is missing or its length does not match the video. |

### Scripts that need `sudo` (root)

| Script | What it does |
| --- | --- |
| `fix_dirs_permissions.php` | Gives the `videos` folder (and `Encoder/videos`, if present) back to `www-data` and sets normal permissions (folders 755, files 644). Run it with `sudo php fix_dirs_permissions.php`. |

### Database dump and restore scripts

`mysqlDump.php` saves a copy of the database as `videos/mysqldump-<date>.sql`, and `mysqlRestore.php` lists those files and restores the one you choose (or the newest with `php mysqlRestore.php -1`). **Restoring replaces the current database.**

The `videos` folder is reachable from the internet. Move any dump file out of it as soon as it is created, for example to your home folder. For normal backups, see [Back up and restore AVideo](How-to-make-a-backup).

### Do not use

| Script | Why |
| --- | --- |
| `updateStreamerURL.php` | It does not work in the current version: it stops with an error before changing the address. Change the address by hand instead: see [Change the URL of your installation](Change-the-URL-of-your-installation). |
| `index.php`, `install.php`, `cli.php`, `checkConfiguration.php`, `database.sql` | Used only by the installation itself. |

Other scripts in the folder are for special repairs. Read a script before running it, and ask for help if you are not sure what it does.
