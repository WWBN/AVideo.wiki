# Moving and protecting local video files

This older page combined two separate operations and included obsolete Ubuntu/YouPHPTube paths. Use the maintained guides instead:

- To move `videos/` to another mounted disk, follow [Moving the local videos directory](Can-I-store-my-videos-in-another-location).
- To authorize local media delivery, follow [SecureVideosDirectory](SecureVideosDirectory-Plugin).
- For Apache's protected file-send module, follow [Install Apache XSendFile](Install-Apache-XSendFIle).
- For cloud, CDN, FTP, S3 or B2 choices, read [Storage options](Storage-Options).

Make a tested backup before either operation. Moving files and changing access control at the same time makes rollback and diagnosis harder; complete and test the storage move first, then enable protection.

Do not change `webSiteRootURL` merely because the physical media disk changed. The public site URL and filesystem storage location are different settings.

## What this page covers

The original tutorial joined two jobs:

| Job | What changes | Why you may need it |
| --- | --- | --- |
| Move the local `videos/` directory | The disk/filesystem that stores media | The current disk is becoming full or another mounted disk is larger/faster |
| Protect local files with XSendFile | How Apache sends an authorized file after AVideo approves the viewer | Direct media URLs should not bypass the site's access checks |

Complete and test the storage move first. Then configure protection. If both are changed together and playback fails, it is difficult for a beginner to know whether the cause is the mount, path, permissions, Apache, or plugin.

## What you need

- Administrator/root access to the Linux server.
- An AVideo administrator account.
- A current database and media backup stored away from the disk being changed.
- A destination disk that is already formatted and mounted permanently.
- Enough free bytes **and inodes** for the current library and growth.
- A maintenance window in which uploads, encoding, recording, and other writers can be stopped.
- Apache if you plan to use the Apache XSendFile instructions. Nginx and Docker need different delivery configuration.

Ubuntu 16 and the old YouPHPTube paths from the former tutorial are obsolete. The examples below use `/var/www/html/AVideo` and `/mnt/avideo-data`; replace them only with paths you have verified.

## Step 1: identify the real paths

Before copying anything, confirm:

| Item | Example |
| --- | --- |
| AVideo installation | `/var/www/html/AVideo` |
| Current media directory | `/var/www/html/AVideo/videos` |
| New mounted disk | `/mnt/avideo-data` |
| New media directory | `/mnt/avideo-data/videos` |
| PHP/Apache service user | Commonly `www-data`, but verify your server |

Do not use `/`, `/var`, `/var/www`, a home directory, or another broad path as the copy/move target.

## Step 2: make the first safe copy with one paste

This block asks for both locations, rejects several dangerous broad paths, creates the destination, and copies the media while preserving attributes. It does **not** delete or replace the original directory.

```bash
bash <<'AVIDEO_MEDIA_COPY'
set -euo pipefail
read -r -p "Current AVideo directory [/var/www/html/AVideo]: " AVIDEO_DIR
AVIDEO_DIR="${AVIDEO_DIR:-/var/www/html/AVideo}"
read -r -p "Mounted destination root [/mnt/avideo-data]: " DEST_ROOT
DEST_ROOT="${DEST_ROOT:-/mnt/avideo-data}"
AVIDEO_DIR="$(readlink -f -- "$AVIDEO_DIR")"
DEST_ROOT="$(readlink -f -- "$DEST_ROOT")"
SOURCE_DIR="$AVIDEO_DIR/videos"
DEST_DIR="$DEST_ROOT/videos"
case "$SOURCE_DIR" in /|/var|/var/www|/var/www/html) echo "Stop: source path is too broad." >&2; exit 1;; esac
case "$DEST_ROOT" in /|/var|/var/www|/var/www/html) echo "Stop: destination path is too broad." >&2; exit 1;; esac
test -d "$SOURCE_DIR" || { echo "Stop: $SOURCE_DIR does not exist." >&2; exit 1; }
mountpoint -q "$DEST_ROOT" || { echo "Stop: $DEST_ROOT is not a mounted filesystem." >&2; exit 1; }
sudo install -d "$DEST_DIR"
sudo rsync -aHAX --numeric-ids --info=progress2 "$SOURCE_DIR/" "$DEST_DIR/"
echo "--- Source ---"
sudo du -sh "$SOURCE_DIR"
echo "--- Destination ---"
sudo du -sh "$DEST_DIR"
echo "Initial copy finished. Do not delete the source. Stop writers and perform the final synchronization before cutover."
AVIDEO_MEDIA_COPY
```

If `rsync` is missing, install it through the operating system's normal package manager. Do not replace the copy with `mv` merely because it is shorter; a failed cross-disk move is harder to verify and roll back.

## Step 3: stop every media writer

During final synchronization, prevent changes to the library:

- Put the public site in maintenance mode or stop the relevant web/workers.
- Stop new browser uploads and URL imports.
- Wait for or deliberately stop Encoder jobs.
- Stop live recording and scheduled media jobs.
- Confirm no migration, deletion, or storage-transfer task is running.

Run the same `rsync` copy again after writers are stopped. The second run copies only differences and gives the destination the final state.

## Step 4: choose bind mount or symbolic link

| Method | Beginner explanation | Advantage | Important risk |
| --- | --- | --- | --- |
| Bind mount | Linux presents the new directory at the old `videos/` path | AVideo continues using the same path | The mount must be ready before Apache/PHP/workers start |
| Symbolic link | The old path becomes a pointer to the new directory | Easy to recognize and reverse | Apache/XSendFile/security rules must allow the resolved target |

A bind mount is normally the cleaner permanent-disk choice. A symbolic link is acceptable when the web server and security configuration explicitly support the resolved destination.

Keep the original directory renamed as a rollback copy until the site has passed a reboot and full test. Do not delete it on the same day as the migration.

## Step 5: permissions

Copy the working owner, group, and access model from the original directory. The web service and Encoder need the access required for their jobs, but the entire AVideo source tree should not become writable.

Never use `chmod 777` as a general fix. If playback returns `403`, identify whether the denial comes from Linux permissions, Apache directory access, XSendFile, the SecureVideosDirectory plugin, or a normal AVideo privacy rule.

## Step 6: do not change `webSiteRootURL`

`webSiteRootURL` is the public browser address, such as `https://video.example.com/`. Moving files from one disk to another does not change that address.

The former page suggested replacing the dynamic URL section in `videos/configuration.php`. That is unrelated to a disk move and can break domains, HTTPS, subfolders, proxies, or future updates. Change the URL only when the public site address itself changes; use [Change the installation URL](Change-the-URL-of-your-installation) for that separate task.

## Step 7: protect local delivery

After normal playback works from the new disk:

1. Follow [Install Apache XSendFile](Install-Apache-XSendFIle) when the site actually uses Apache.
2. Set `XSendFilePath` to the **real resolved media directory**, not a broad application or filesystem path.
3. Enable [SecureVideosDirectory](SecureVideosDirectory-Plugin).
4. Test an authorized user, an unauthorized user, a signed-out visitor, seeking, downloads, MP4, and HLS.

XSendFile allows PHP/AVideo to approve a request and then lets Apache send the large file efficiently. SecureVideosDirectory is access control, not DRM; an authorized viewer can still capture delivered content.

## Complete verification checklist

- Existing thumbnails and images load.
- Existing MP4 videos play and seek.
- HLS master playlists, qualities, and segments load.
- A disposable upload reaches the Encoder and returns successfully.
- Subtitles, downloads, embeds, and protected videos follow the intended rules.
- Live recording works if it uses this directory.
- The new disk is monitored for free bytes and inodes.
- The backup job includes the new location.
- After a reboot, the mount exists **before** AVideo services start.
- The original rollback copy still exists until all tests and a new backup pass.

## Common questions

### Why did all videos disappear after reboot?

The disk probably did not mount, mounted at another path, or became available after AVideo started. Stop writers immediately so they do not create a second empty `videos/` tree on the system disk.

### Why do images work but videos return 403?

Images may use a different delivery path. Check the resolved media-directory permissions, active Apache virtual host, `XSendFilePath`, SecureVideosDirectory settings, and AVideo access decision.

### Can I use a network drive?

Only when it reliably supports the required permissions, filenames, locking, performance, and mount timing. Test interrupted connections and reboot behavior before production use.

### Should I move the database with the videos?

No. MariaDB/MySQL data files require a database-specific migration. This procedure is only for AVideo media/content files.

### Is a bigger local disk the easiest growth option?

It can work when you manage hardware. [CDN Storage](CDN-Storage) is the managed alternative with integrated CDN delivery.
