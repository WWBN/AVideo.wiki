# Installing Apache XSendFile for protected local media

Apache XSendFile lets PHP authorize a request and then ask Apache to send the file efficiently. It is useful with **SecureVideosDirectory** (a paid add-on from the [AVideo plugin marketplace](https://streamphp.com/marketplace/)) and local files; it is not mandatory for every AVideo deployment and does not configure Nginx, CDN or object storage.

If you installed AVideo with the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) or with [Docker](Running-AVideo-with-Docker), XSendFile is already installed and enabled for the whole AVideo folder. You only need this page if you moved the `videos` folder to another disk, or for another kind of installation.

## Before changing Apache

- Back up the active virtual-host configuration.
- Identify the real AVideo and media paths, including the target of any symbolic link.
- Confirm the site actually runs on Apache.
- Keep an SSH session open and know how to restore the previous configuration.

## Configure the trusted media path

In the applicable virtual host (HTTP and HTTPS), enable XSendFile for the whole AVideo folder. This is the same setting used by the Ubuntu guide and the Docker image. Do not limit it to `videos`: AVideo also sends test files from the `view` and `plugin` folders, and the test then returns an empty page. The block looks like this, with your real AVideo path in all places:

```apache
<Directory /var/www/html/AVideo>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
    XSendFile On
    XSendFilePath /var/www/html/AVideo
</Directory>
```

If `videos/` is a link to another disk, for example `/mnt/avideo-data/videos`, add a second line with the real target path: `XSendFilePath /mnt/avideo-data/videos`. Never set `XSendFilePath` to `/` or to the whole filesystem, and do not enable directory listing.

## Install and configure

**Advanced (server access needed).** Install and enable the module:

```bash
sudo apt update
sudo apt install -y libapache2-mod-xsendfile
sudo a2enmod xsendfile
```

Check whether your Apache site already has the XSendFile lines:

```bash
sudo grep -Ri xsendfile /etc/apache2/sites-enabled/
```

If you see `XSendFile On` and `XSendFilePath` with your AVideo folder, go to the test. Otherwise back up your site file and open it (on a server installed with the Ubuntu guide the files are `/etc/apache2/sites-available/avideo.conf` and `avideo-le-ssl.conf`; replace the name with yours):

```bash
sudo cp /etc/apache2/sites-available/avideo.conf ~/avideo.conf.before-xsendfile
sudo nano /etc/apache2/sites-available/avideo.conf
```

Add the `<Directory>` block shown above inside each `<VirtualHost>` of your site (HTTP and HTTPS), then validate and reload Apache:

```bash
sudo apache2ctl configtest && sudo systemctl reload apache2
sudo apache2ctl -M | grep -i xsendfile
```

The last command must print `xsendfile_module (shared)`. If `configtest` fails, Apache is not reloaded: correct the reported file and line, or restore the backup.

**Important:** as soon as the module is loaded, AVideo's `.htaccess` sends video files (`.mp4`, `.webm`, `.m3u8`, `.mp3`, `.ogg` under `videos/`) through PHP and XSendFile. If the module is enabled but the `XSendFile On` / `XSendFilePath` lines are missing, those videos return empty answers and stop playing.

## Test it

1. Open `https://your-domain.com/videos/test.mp4` (replace `your-domain.com` with your site address). You must see a small test page, not an empty page.
2. Open **Admin Panel → Health Check**. It must say **XSendFIle is enabled**.
3. Play a normal video while signed out, and seek forward in it.

If you use [SecureVideosDirectory](SecureVideosDirectory-Plugin), its row in **Plugins** also has a test button, and the test URL `https://your-domain.com/view/xsendfile.php?file=X-Sendfile.mp4` must show `"test": "VideosDirectory"`. Then test a protected video as an authorized user and again while signed out.

![Successful XSendFile video response](https://user-images.githubusercontent.com/18009293/151664214-4af4077d-fcfd-4e7b-84fb-0408b06a841a.png)

![Testing XSendFile with SecureVideosDirectory](https://user-images.githubusercontent.com/18009293/151663867-34917f19-2b5b-4571-937e-12e03d8ab3d9.gif)

To move the `videos` folder to another disk and protect the files, see also [Moving and protecting local video files](Moving-videos-directory-and-securing-files-from-direct-access-to-the-video-source-file).

## Common problems

| Problem | What to do |
| --- | --- |
| The test page or the videos are empty | `XSendFile On` / `XSendFilePath` are missing or point only to `videos/`. Use the whole AVideo folder as shown above, then reload Apache. |
| 403 error | Check the path in `XSendFilePath`, that `www-data` can read the files, and the plugin's permission rules. |
| It stopped working after moving the `videos` folder | Add the real path of the new disk as another `XSendFilePath` line and check that the disk is mounted before Apache starts. |
| You use NGINX as the web server | These Apache directives do nothing there. The Ubuntu guide and the Docker image use Apache. |
