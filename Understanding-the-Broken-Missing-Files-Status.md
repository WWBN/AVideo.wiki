# Broken/Missing Files status

A video gets the status **Broken Missing files** (letter `b`, see [Video Statuses](Video-Statuses)) when AVideo cannot find any playable file for it: no MP4, WebM, MP3 or HLS (`.m3u8`) file. Viewers cannot watch a broken video.

## What Does "Broken Missing Files" Mean?

AVideo checks the files automatically, for example when the list in **My videos** is loaded. Each **Active**, **Unlisted** or **Unlisted but Searchable** video or audio whose files cannot be found is changed to **Broken Missing files**. The status does not delete anything; it only hides the video until the files are back.

## Common Causes

1. **The transfer from the Encoder failed.** This is the most common cause. The Encoder finished, but the files never arrived at your site, or arrived incomplete.
2. **The PHP ZIP extension is missing.** HLS videos arrive from the Encoder as a ZIP file that your site must unzip. Without the PHP `zip` extension, the HLS files are never extracted.
3. **The files were deleted or moved**, the disk is full, the web server cannot read the `videos` folder, or the external storage (CDN Storage, S3, B2, FTP) is not reachable.

## How to Diagnose the Issue

1. Open **Admin Panel → Health Check** and confirm the PHP extension **zip** is installed (it is listed as important to handle HLS files).
2. Check the AVideo and Encoder logs around the time the encoding finished. See [How to find errors](How-to-find-errors-on-AVideo-Platform).
3. If the video uses external storage, confirm the storage is online and its settings are correct.

**Advanced (server access needed).** If the zip extension is missing, open a terminal on the server (SSH) and run:

```bash
sudo apt install php-zip
sudo systemctl restart apache2
```

Then encode the video again: HLS videos that were sent while the extension was missing were not saved.

## Resolving the Issue

1. Fix the cause found above. If the files are really gone, upload the original file again.
2. Clear the cache: **Site Configurations → Advanced Configuration → Clear Cache Directory**.
3. In **My videos**, tick the video, click **Status** and choose **Active**. If the files are still missing, the video returns to **Broken Missing files** the next time the list is loaded.

**Advanced (server access needed): re-check all broken videos at once.** This command checks every video (not audio) marked as broken. Videos whose files are found again are set back to **Active**; the others are listed as missing:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php reviewBrokenVideos.php
```

Replace `/var/www/html/AVideo` if your site is installed in another folder.

## Common questions

### The video is in external storage but shows Broken Missing files

AVideo first looks for the files in the video's folder inside `videos/`. For a video moved to CDN Storage, S3, B2 or FTP, that folder keeps a small placeholder file with the same name as each moved file. If the placeholders were deleted, the video is marked as broken even though the files are still in the storage. Restore the folder from a backup, then set the video to **Active** again. Never delete these placeholders.

### Why do many videos turn broken at once?

Usually one cause affects them all: the disk is full, the `videos` folder permissions changed, or the placeholders were deleted. Fix that cause first, then re-check all broken videos with the command above.
