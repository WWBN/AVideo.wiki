# Moving and protecting local video files

This page covers two separate jobs. Do them one at a time, and test after each one:

1. [Move the `videos/` folder to another disk](#part-1-move-the-videos-folder-to-another-disk) on the same server.
2. [Protect the video files](#part-2-protect-the-video-files) so they play only through your site.

Both parts are **Advanced (server access needed)**: you need SSH access with `sudo`. The commands are for Ubuntu 24.04 / 26.04 with Apache, AVideo installed in `/var/www/html/AVideo` and the new disk mounted at `/mnt/avideo-data`. If your paths are different, replace them in every command.

For remote storage (CDN Storage, S3, Backblaze B2, FTP), see [Storage options](Storage-Options) instead.

## Part 1: Move the videos folder to another disk

Everything inside `videos/` moves: videos, images, `configuration.php`, logs and cache. The database does not move. Do **not** change `webSiteRootURL` in `configuration.php`: the site address stays the same.

### Before you start

- Make a backup and keep it on another machine ([How to make a backup](How-to-make-a-backup)).
- The new disk must already be mounted permanently (it must come back by itself after a reboot). Ask your hosting provider if you are not sure. Check it with:

  ```bash
  findmnt /mnt/avideo-data
  df -h /mnt/avideo-data
  sudo du -sh /var/www/html/AVideo/videos
  ```

  `findmnt` must print one line (if it prints nothing, the disk is not mounted). The free space shown by `df` must be larger than the size shown by `du`.
- Plan a short downtime for the final copy (step 2). If the Encoder runs on the same server, wait until its queue is empty.

### Step 1: First copy (the site stays online)

Open a terminal on the server (SSH) and paste:

```bash
sudo rsync -a --info=progress2 /var/www/html/AVideo/videos/ /mnt/avideo-data/videos/
```

This copies everything and keeps owners and permissions. A large library can take hours; keep the terminal open. The slashes at the end of both paths are important. If you see `rsync: command not found`, run `sudo apt install -y rsync` and try again.

### Step 2: Stop the site and copy the last changes

```bash
sudo systemctl stop apache2 cron
sudo rsync -a --info=progress2 /var/www/html/AVideo/videos/ /mnt/avideo-data/videos/
```

The site is offline now, so nothing new is written. The second copy only transfers what changed and is much faster.

### Step 3: Switch to the new disk

```bash
sudo mv /var/www/html/AVideo/videos /var/www/html/AVideo/videos.old
sudo ln -s /mnt/avideo-data/videos /var/www/html/AVideo/videos
sudo systemctl start apache2 cron
ls -ld /var/www/html/AVideo/videos
```

The old folder is renamed to `videos.old` (your rollback copy) and `videos` becomes a link to the new disk. The last command must show `videos -> /mnt/avideo-data/videos`. This is the same method shown by the SecureVideosDirectory plugin's **Configure Directory** page. Experienced administrators can use a bind mount instead of a link.

### Step 4: Test

- **Admin Panel → Health Check** says the `videos/` folder is writable.
- Old videos play and seek; thumbnails and images load.
- HLS videos play in every quality.
- Upload a short test video and wait until it is encoded and plays.
- Reboot the server once and test again.

Keep `videos.old` until everything has worked for a few days and you have a new backup. Only then delete it to free the space on the old disk.

### Roll back

If something is wrong, put the old folder back (videos uploaded after the switch stay on the new disk and will be missing):

```bash
sudo systemctl stop apache2 cron
sudo unlink /var/www/html/AVideo/videos
sudo mv /var/www/html/AVideo/videos.old /var/www/html/AVideo/videos
sudo systemctl start apache2 cron
```

`unlink` removes only the link, never the files on the new disk.

**Docker:** do not use these steps. Videos are stored in the folder mapped to `/var/www/html/AVideo/videos` in `docker-compose.yml` (`./.compose/videos` by default); change that mapping instead.

## Part 2: Protect the video files

By default anyone who has a video file address (for example `https://your-domain.com/videos/.../file.mp4`) can download it. To control this:

- Apache's **XSendFile** module makes every request for a video file (`.mp4`, `.webm`, `.m3u8`, `.mp3`, `.ogg` inside `videos/`) go through AVideo first. AVideo's `.htaccess` does this automatically when the module is loaded.
- The [SecureVideosDirectory plugin](SecureVideosDirectory-Plugin) (paid) then refuses requests that do not come from your site or do not carry a valid token.

Without the XSendFile module, Apache sends the files directly and no plugin can block them. These steps are for Apache only; they do not apply to Nginx.

### Step 1: Check the XSendFile module

```bash
sudo apache2ctl -M | grep -i xsendfile
```

If it prints `xsendfile_module (shared)`, the module is loaded; go to step 2. If it prints nothing, install it:

```bash
sudo apt install -y libapache2-mod-xsendfile
sudo a2enmod xsendfile
```

### Step 2: Allow AVideo to send files

Check whether your Apache configuration already has the XSendFile lines (the [Ubuntu 24 install guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) adds them):

```bash
sudo grep -Ri xsendfile /etc/apache2/sites-enabled/ /etc/apache2/conf-enabled/
```

If you see `XSendFile On` and `XSendFilePath /var/www/html/AVideo`, skip to step 3. Otherwise make a backup of the Apache configuration, then paste this block. It creates one small configuration file, checks it and reloads Apache only if the check passes:

```bash
sudo cp -a /etc/apache2 ~/apache2-backup-$(date +%F)
sudo tee /etc/apache2/conf-available/avideo-xsendfile.conf >/dev/null <<'EOF'
<Directory /var/www/html/AVideo/>
    XSendFile On
    XSendFilePath /var/www/html/AVideo/
</Directory>
EOF
sudo a2enconf avideo-xsendfile
sudo apache2ctl configtest && sudo systemctl reload apache2
```

`XSendFilePath` must be the whole AVideo folder, not only `videos/`: AVideo also sends test and support files from other folders. This works after the Part 1 move too, because AVideo always uses the path `/var/www/html/AVideo/videos/...`.

### Step 3: Test XSendFile

Open `https://your-domain.com/videos/test.mp4` in your browser (replace `your-domain.com` with your site address). You must see a small test page, not an empty page. **Admin Panel → Health Check** runs the same test and shows "XSendFIle is enabled".

If the SecureVideosDirectory plugin files are already on the server, you can also open `https://your-domain.com/view/xsendfile.php?file=X-Sendfile.mp4`. You must see:

```text
{
    "test": "VideosDirectory"
}
```

The same test is on the SecureVideosDirectory plugin row as **Test xsendfile**. A blank page in either test means XSendFile is not working: repeat steps 1 and 2.

### Step 4: Enable the plugin

Enable and test the [SecureVideosDirectory plugin](SecureVideosDirectory-Plugin). It is access control, not DRM: a viewer who can watch a video can still record the screen.

## Common problems

| Problem | What to check |
| --- | --- |
| All videos disappear after a reboot | The new disk did not mount. Run `findmnt /mnt/avideo-data`; fix the mount before starting Apache again. |
| Images load but videos do not | Run the XSendFile test (Part 2, step 3) and open **Admin Panel → Health Check**. |
| Health Check says `videos/` is not writable | The new folder must belong to the web server user: `sudo chown www-data:www-data /mnt/avideo-data/videos`. Do not use `chmod 777`. |
| Disk space on the old disk did not go down | `videos.old` still exists. Delete it only after testing and a new backup. |
| Protected videos stop playing | Disable SecureVideosDirectory, test again, and read the log (**Log file** in the left menu). |
