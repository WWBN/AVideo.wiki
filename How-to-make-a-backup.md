# Back Up and Restore AVideo

A backup is useful only if it contains everything needed to rebuild the site, is stored away from the server, and has been tested. Make one before every update, plugin reset, storage change or server move.

## What must be backed up

| Item | Why it matters |
| --- | --- |
| Database | Users, videos, settings, permissions, playlists and plugin records |
| `videos/configuration.php` | Database connection, site address and paths. Keep it private: it contains the database password. |
| The `videos` folder | Your videos, audio, images, subtitles and generated files (when stored on the server) |
| Paid or custom plugins and themes | They are not in the public repository |
| Encoder database and its `videos/configuration.php`, if you have your own Encoder | Needed to reconnect it |
| Server settings you changed (Apache site, PHP limits, cron jobs, live server `nginx.conf`) | Needed to rebuild the server the same way |

The configuration file is normally `/var/www/html/AVideo/videos/configuration.php`. If your site is in another folder, check `systemRootPath` in that file.

The `videos/cache` folder is rebuilt automatically and does not need a backup. Do not skip the rest of the `videos` folder.

Using Docker? See [Running AVideo with Docker](Running-AVideo-with-Docker#backups).

## Media stored elsewhere

If your videos are on S3, B2, FTP storage, [CDN Storage](CDN-Storage) or another disk, a database backup does not include them. Check how that storage is backed up. A CDN or a storage provider is not a backup by itself.

## Safe backup process

**Advanced (server access needed).** These commands are for a server installed with the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Replace `avideo` with your database name (`$mysqlDatabase` in `videos/configuration.php`) and the path if yours is different.

1. Export the database to your home folder:

   ```bash
   sudo mysqldump --single-transaction avideo > ~/avideo-db-$(date +%F).sql
   ```

2. Pack the configuration, plugins and videos (without the cache):

   ```bash
   sudo tar -czf ~/avideo-files-$(date +%F).tar.gz --exclude=AVideo/videos/cache -C /var/www/html AVideo/videos AVideo/plugin
   ```

   The `videos` folder can be very large. Check free space first with `df -h ~`. For a large library, copy the `videos` folder directly to another server or disk (for example with `rsync`) instead of packing it.

3. Copy both files off the server (for example with `scp` or an SFTP program), then delete them from the server. They contain passwords and personal data: store them encrypted or in a private place.

Never leave backup files inside `/var/www/html`. Files there may be downloadable from the internet. For example, `install/mysqlDump.php` saves its dump in the `videos` folder; move that file out right away if you use it.

## Backup Plugin

The [Backup Plugin](Backup-Plugin) (a paid add-on from the [AVideo plugin marketplace](https://streamphp.com/marketplace/)) can automate backups. Its file backup does **not** include `videos/configuration.php` (nor the cache and log files): copy that file separately and keep it private. A backup kept on the same server is lost with that server: copy the result elsewhere and check that scheduled backups really finish.

### Backup and cloning tools compared

| Tool/page | Best use | Important check |
| --- | --- | --- |
| [Backup Plugin](Backup-Plugin) | Automate a database dump and a site/video archive | Copy the result away from the live server |
| [Clone Site Plugin](Clone-Site-Plugin) | Keep a copy of a site on another AVideo server | Check that it supports the formats and plugins you use |
| [Storage Options](Storage-Options) | Understand where your media actually is | Remote storage, replication and backup are different things |

## Restore checklist

Restoring is more than copying the `videos` folder:

1. Prepare the new server with Step 1 of the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) (programs, empty database, AVideo files). Do not run the browser installer.
2. Restore the database into the empty `avideo` database: `sudo mysql avideo < avideo-db-DATE.sql` (replace `avideo-db-DATE.sql` with your file name).
3. Restore the `videos` folder (including `configuration.php`) and your paid/custom plugins to the same paths.
4. Check `videos/configuration.php`: database user and password (on a server prepared with the Ubuntu guide they are in `/root/avideo-install-credentials.txt`), `webSiteRootURL` and `systemRootPath`.
5. Give the web server its folders back: `sudo chown -R www-data:www-data /var/www/html/AVideo/videos /var/www/html/AVideo/plugin`. Do not use `chmod 777`.
6. Restore your server settings and cron jobs.
7. Open the main menu (☰) → **Admin Menu** → **Update version** and apply any database update it offers.
8. Test sign-in as administrator and as a normal user, playback, an upload, e-mail, private content and important plugins.

If the domain or folder changed, also follow [Change the Installation URL](Change-the-URL-of-your-installation).

For an automated restore, ask for a dated completion record showing that the data copy and the service checks passed. A job that was scheduled, started, or skipped because another task held its lock is not a confirmed restore. Keep the previous successful record when a later attempt fails. Administrators using the yptDocker tools can consult [Docker restore verification](https://github.com/WWBN/AVideo/wiki/Technical-Docker-Restore-Verification).

## Common backup mistakes

- Keeping the only backup on the same server
- Exporting the database but not the videos or `configuration.php`, or the opposite
- Assuming remote storage is backed up automatically
- Leaving backup files inside the website folder
- Never testing a restore
- Running out of disk space while creating the archive
