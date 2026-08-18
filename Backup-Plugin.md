# Backup plugin

The Backup plugin can create a database backup, a compressed backup of locally stored video files, or both. It can also send generated backup files to a configured FTP destination.

A backup is useful only if it is stored away from the live server and restoration has been tested.

## Backup types

| Option | Includes | Main concern |
| --- | --- | --- |
| **Backup Database** | Users, video records, configuration stored in the database, and plugin data | Does not include media or `videos/configuration.php` |
| **Backup Files** | Supported locally stored video/media files | Compression can require substantial temporary disk and CPU |
| **Backup All** | Database plus supported files | Longest run and largest temporary/output space |
| FTP sync | Copies the generated backup to a remote FTP destination | Credentials, encryption support, remote capacity, and retention |

## Create a backup in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins → Backup**.
3. Open the plugin's backup/configuration screen.
4. Choose **Backup Database**, **Backup Files**, or **Backup All**.
5. Confirm that the server has enough free space for both temporary and final files.
6. Select **Create Backup Now** and wait for completion.
7. Confirm the file exists and copy it off the live server.

If FTP sync is used, enter the host, username, password, and target directory, then use **Test FTP Credentials**. A successful connection test does not replace a restore test.

## Schedule backups

The plugin interface shows a command containing the correct authentication value. A server administrator can schedule that exact command with cron, for example:

```cron
0 1 * * * php /actual/path/AVideo/plugin/Backup/execBackup.json.php YOUR_AUTH_KEY
```

Protect the authentication key and use the real AVideo path. Plan retention so old archives do not fill either server.

## Common questions

**Why did a file backup fail halfway?** Check free disk space, PHP/command time limits, permissions, archive tools, and the AVideo log.

**Does it back up CDN/S3/B2 videos?** Do not assume remote media is copied into a local archive. Follow the remote provider's backup/export plan and test a full restoration.

**Can I keep backups only on the AVideo server?** No. A server or disk failure could remove both production data and its backup.

**What else must be protected?** At minimum, include the database, `videos/configuration.php`, media or remote-media recovery plan, custom themes/plugins, and relevant server/Encoder configuration. See [How to make a backup](How-to-make-a-backup).
