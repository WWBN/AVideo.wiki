# Backup and CDN Storage replication

Backups and storage replication protect different things. A safe site uses both.

## What each one protects

| | Backup | CDN Storage replication |
| --- | --- | --- |
| Database (users, videos list, settings, plugin data) | Yes | No |
| `videos/configuration.php`, custom themes and plugins | Yes, if you include them | No |
| Video files stored in [CDN Storage](CDN-Storage) | No (your server keeps only placeholder files, unless `storage_keep_original_files` is checked) | Yes, copies in the regions you choose |
| A video deleted by mistake | Yes, if the backup is older than the deletion | No: deleting a video deletes it in every region |
| How you recover | You restore it yourself | Automatic: playback continues from another region |

## Backup

- The [Backup plugin](Backup-Plugin) (paid) backs up the database and the `videos/` folder, and can copy the backup files to an FTP server.
- The file backup does not include `videos/configuration.php`; copy it separately.
- Keep backups on another machine, not only on the AVideo server, and test a restore from time to time.
- See [How to make a backup](How-to-make-a-backup) for what to include.

## CDN Storage replication

When you create the storage zone in the CDN panel you can choose extra replication regions. The video files are then kept in more than one region, so a problem in one region does not stop playback, and viewers far away may get uncached files faster. Replication has its own cost; see [CDN Storage](CDN-Storage).

## Recommendations

1. Use [CDN Storage](CDN-Storage) with at least one replication region for the video files.
2. Back up the database and `videos/configuration.php` every day with the [Backup plugin](Backup-Plugin) or your own method, and keep the copies off the server.
3. For a standby copy of the whole site on another server, see the [Clone Site plugin](Clone-Site-Plugin).

No setup is 100% safe; using backup and replication together covers both the site data and the video files.
