# Clone Site plugin

Clone Site copies one AVideo site (the **source**) onto another AVideo site (the **destination**): the whole database and the files in `videos/`. Use it for a standby copy, a test copy, or a move to a new server. The plugin is free and included in AVideo.

> **The destination is overwritten.** Its database is replaced by the source's: users, videos, settings and plugins that exist only on the destination are lost. Back up both sites before the first clone.

Everything happens on the destination's request: the destination asks the source for a database dump, downloads it, imports it, then copies the files.

## Requirements

- Two AVideo installations, both with the **CloneSite** plugin enabled.
- Administrator access to both.
- On the source server: `mysqldump` (comes with the MySQL/MariaDB server).
- For files: the rsync method below (strongly recommended).

## Set up a clone

1. On the **destination**, open **Plugins** (left menu) → **CloneSite** → **Edit parameters** (the same fields are in **Admin Panel → Contents → Backup**, panel **Clone Site**).
2. Fill in `cloneSiteURL` with the source site address, and the rsync settings below. Click **Save changes**.
3. On the destination, click **Clone Now** on the **CloneSite** row. The first time, the source answers that the URL "was just added" and must be approved.
4. On the **source**, click **Clones Manager** on the **CloneSite** row, find the destination URL and click **Activate**.
5. On the destination, click **Clone Now** again. The **Clone Progress** window shows each step. Large sites can take hours.
6. Test the destination: sign in (with the source's accounts), play videos, including HLS, and check images.

After each clone, the destination keeps its own Clone Site settings, and its `videos/configuration.php` is not touched.

| Setting (destination) | What it does |
| --- | --- |
| `cloneSiteURL` | Address of the source site. |
| `useRsync` | Copy files with rsync over SSH. On by default. |
| `cloneSiteSSHIP`, `cloneSiteSSHPort`, `cloneSiteSSHUser`, `cloneSiteSSHPassword` | SSH login to the source server, used by rsync. Port default `22`. The password is saved encrypted. |
| `MaintenanceMode` | When checked, visitors of this (destination) site see the maintenance page. Useful for a standby copy. |
| `myKey` | Secret key used in the scheduled clone command. Keep it private. |

## The process with rsync (support HLS)

AVideo keeps each video in its own folder inside `videos/` (HLS videos have many files there). Only the rsync method copies these folders, so use it.

With `useRsync` checked, the destination connects to the source by SSH and copies the source's `videos/` folder into its own, skipping `cache`, `.php`, `.sql` and `.log` files. Only new or changed files are transferred, so later clones are faster.

What you need:

1. On the **destination** server, install the tools. Open a terminal (SSH) and paste:

   ```bash
   sudo apt update
   sudo apt install -y rsync sshpass wget
   ```

   **Admin Panel → Health Check** warns when `sshpass` is missing, and the plugin description warns when `rsync` or `sshpass` is missing.

2. On the **source** server, an SSH account that can log in with a password and read `/var/www/html/AVideo/videos/`. Put its IP or host name, port, user and password in the destination's settings.
3. Allow the destination server to reach the source on the SSH port (firewall).

Without rsync (`useRsync` unchecked), only MP4, WebM, GIF, JPG and PNG files placed directly in `videos/` are downloaded. Videos inside their own folders, including all HLS videos, are **not** copied.

## Clone automatically every day (Advanced (server access needed))

The plugin description on the destination shows the exact command with its key, for example:

```text
0 1 * * * php /var/www/html/AVideo/plugin/CloneSite/cloneClient.json.php YOUR_KEY
```

To run it every day at 01:00 as the web server user, open the destination server's terminal and run `sudo crontab -u www-data -e`, paste the line from the plugin description at the end, and save (in nano: **Ctrl+O**, **Enter**, **Ctrl+X**).

## Common problems

| Problem | What to check |
| --- | --- |
| "...ask the Server Manager to approve this URL..." | Activate the destination in **Clones Manager** on the source. |
| "The URL ... is inactive in our Clone Server" | Click **Activate** for it in **Clones Manager** on the source. |
| "Invalid Key" | The destination was registered before with another key. Delete it in **Clones Manager** on the source and clone again. |
| "Clone Server Unknow ERROR" | The source site is not reachable from the destination, or CloneSite is disabled there. |
| HLS videos or video folders are missing | `useRsync` is off, or the SSH settings are wrong. Read the **Clone Progress** log for the rsync output. |
| Recent changes on the destination are gone | Normal: a clone is not a merge; the source replaces the destination. |

A clone is not a backup: if the source is damaged, the next clone copies the damage. Keep separate backups ([Backup plugin](Backup-Plugin), [How to make a backup](How-to-make-a-backup)).
