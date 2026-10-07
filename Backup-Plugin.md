# Backup plugin

The Backup plugin backs up your database, your `videos/` folder, or both, and can copy the backup files to an FTP server. It can also restore them. Backup is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

A backup is useful only if a copy is kept away from the AVideo server and you have tested a restore.

## What is backed up

| Option | Creates | Contains |
| --- | --- | --- |
| **Backup Database** | `database-....sql` | The whole database: users, video list, settings, plugin data |
| **Backup Files** | `videos-....tgz` | The `videos/` folder, except `cache/`, `configuration.php` and the log files |
| **Backup All** | Both files | Both of the above |

Not included: `videos/configuration.php` (copy it yourself), custom themes or plugins, the Encoder, and video files kept on remote storage (CDN Storage, S3, B2, FTP, YPTStorage), which exist on your server only as placeholder files.

## Create a backup

1. Open **Admin Panel → Contents → Backup** (or **Plugins** → **Backup** row → **Backup site**).
2. In **Backup Options**, choose **Backup Database**, **Backup Files** or **Backup All**.
3. Click **Create Backup Now** and wait. Large sites can take a long time.
4. The file appears in **Local Backup Files**. Each file has buttons to restore, sync to FTP, or delete it.
5. Copy the file to another computer or storage.

Files are saved in `/var/www/html/AVideo/plugin/Backup/backupDir/` by default (setting **Backup Directory**, visible with **Show Advanced Options**). Make sure the disk has room for the backup.

## Copy backups to an FTP server

In **Plugins** → **Backup** → **Edit parameters**:

| Setting | What it does |
| --- | --- |
| **Enable FTP Sync** | Sends each new backup to the FTP server. |
| **FTP Server Address**, **FTP Username**, **FTP Password**, **FTP Directory** | The FTP account and folder. All four are required. |
| **FTP Server Port**, **FTP Transfer Mode** (advanced) | Default `21` and `Passive`. |
| **Delete Files Older Than (Days)** (advanced) | Backups older than this are deleted from the FTP server. Default `30`. |
| **Delete Local Files After FTP Copy** | On by default: after a successful upload, the local copy is deleted. |

Backups go into a dated folder (`YYYY-MM-DD`) inside **FTP Directory**. After saving, the backup page shows **Test FTP Credentials** and **FTP Backup Files**. The connection is plain FTP (not encrypted), so use an FTP server you trust.

## Schedule a daily backup (Advanced (server access needed))

The plugin description (in **Plugins**) shows the exact line for your site, including its secret key, for example:

```text
0 1 * * * php /var/www/html/AVideo/plugin/Backup/execBackup.json.php YOUR_KEY all
```

The last word can be `all`, `database` or `videos`. Add the line to the web server user's schedule so the files belong to the same user as the site. Open a terminal on the server (SSH) and run:

```bash
sudo crontab -u www-data -e
```

Paste the line from the plugin description at the end, then save (in nano: **Ctrl+O**, **Enter**, **Ctrl+X**). Keep the key private: anyone with it can start a backup from the server's command line.

Plan disk space: old local backups are not deleted automatically unless FTP sync deletes them after upload.

## Restore

> Restoring replaces data. **Restore** on a `.sql` file overwrites the whole database; on a `.tgz` file it writes the backed-up files over the `videos/` folder. Make a fresh backup first.

1. If the backup is not in **Local Backup Files**, use **Upload Backup** on the same page (or copy it into the backup folder).
2. Click the restore button on the file and wait until it finishes.
3. Check that you can sign in and that videos play.

## Common problems

| Problem | What to check |
| --- | --- |
| "Your backup directory must be writable" | Run `sudo chown www-data:www-data /var/www/html/AVideo/plugin/Backup/backupDir/`. Do not use `chmod 777`. |
| "A backup queue is in progress" | Another backup or restore is still running. Wait for it to finish. |
| **Backup Files** fails | Free disk space, and the `bzip2` program (`sudo apt install -y bzip2`). |
| **Backup Database** fails | The `mysqldump` program must exist. It comes with the MySQL/MariaDB server; if the database is on another server, install `mysql-client` or `mariadb-client`. |
| FTP sync does nothing | **Enable FTP Sync** and all four FTP fields must be filled; click **Test FTP Credentials**. |

See also [How to make a backup](How-to-make-a-backup) and [Backup and CDN Storage replication](Best-Practices-for-Backup-and-CDN-Storage-Replication).
