# YPTStorage plugin

YPTStorage moves your videos (MP4 and HLS) to one or more storage servers that you run yourself with the free [AVideo-Storage](https://github.com/WWBN/AVideo-Storage) app. Viewers then download the video files from the storage server, which also saves bandwidth on your main server. YPTStorage is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

If you do not want to run storage servers, see [CDN Storage](CDN-Storage) and [Storage options](Storage-Options).

## 1. Set up a storage server (Advanced (server access needed))

Use a separate Ubuntu 24.04 or 26.04 server with a domain name pointing to it (for example `storage1.your-domain.com`). Open a terminal on that server (SSH) and paste:

```bash
sudo apt update
sudo apt install -y apache2 php libapache2-mod-php php-curl php-gd php-intl php-zip php-xml php-mbstring git libapache2-mod-xsendfile certbot python3-certbot-apache
sudo a2enmod rewrite headers expires xsendfile
sudo git clone https://github.com/WWBN/AVideo-Storage.git /var/www/html/AVideo-Storage
sudo mkdir -p /var/www/html/AVideo-Storage/videos
sudo chown www-data:www-data /var/www/html/AVideo-Storage/videos
sudo tee /etc/apache2/conf-available/avideo-storage.conf >/dev/null <<'EOF'
<Directory /var/www/html/AVideo-Storage/>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
    XSendFile On
    XSendFilePath /var/www/html/AVideo-Storage/
</Directory>
EOF
sudo a2enconf avideo-storage
sudo apache2ctl configtest && sudo systemctl reload apache2
```

This installs Apache and PHP, downloads AVideo-Storage into `/var/www/html/AVideo-Storage` and allows it to send files. Then enable HTTPS (replace the domain with yours and answer the questions):

```bash
sudo certbot --apache -d storage1.your-domain.com
```

The storage address is now `https://storage1.your-domain.com/AVideo-Storage/`.

## 2. Register the storage server in AVideo

1. In AVideo, enable **YPTStorage** in **Plugins** (left menu).
2. Create a long random secret. On any Linux terminal, `openssl rand -hex 24` prints one.
3. On the **YPTStorage** row, click **Storage Sites**. Fill in **Name**, **URL** (the storage address above, ending with `/`), **Secret**, set **Status** to **Active** and click **Save**.
4. On the storage server, create its configuration file:

   ```bash
   sudo nano /var/www/html/AVideo-Storage/configuration.php
   ```

   Paste the text below. Replace the secret and both addresses with yours (`aVideoStorageURL` must be exactly the **URL** saved in step 3; `aVideoURL` is your AVideo site address). Save with **Ctrl+O**, **Enter**, **Ctrl+X**.

   ```php
   <?php
   global $global;
   $global['secret'] = 'paste-the-secret-here';
   $global['aVideoStorageURL'] = 'https://storage1.your-domain.com/AVideo-Storage/';
   $global['aVideoURL'] = 'https://your-domain.com/';
   $global['videos_directory'] = '/var/www/html/AVideo-Storage/videos/';
   session_name(md5($global['aVideoStorageURL']));
   session_start();
   ```

5. Open the storage address in your browser. It must show a login form (sign in with your AVideo administrator account to see the storage). If it shows "Your Streamer Answer an error!", read the message below it and see **Common problems**.

The storage app also shows a **Register Storage** form when it has no configuration file. On current AVideo versions this form may answer "You cant do this"; use the steps above instead.

## 3. Choose where new videos go

On the **YPTStorage** row, click **Default Storages**:

- **Site Default Storage**: where every new video goes (**Local** or a storage server).
- **Default Storage per User**: select a user, then a storage, to override the site default for that user.

![Default Storages button](https://user-images.githubusercontent.com/18009293/99094498-a9e9a480-25b2-11eb-98af-4d200e22602e.png)

![Choosing the default storage](https://user-images.githubusercontent.com/18009293/99094559-bcfc7480-25b2-11eb-96ae-49255bc2ebf4.png)

New videos are moved to the chosen storage after encoding.

## Move existing videos

These buttons are shown to administrators only.

- One video: in **My videos**, click **Move Storage** on the video and choose a storage (or **Local** to bring it back).
- Several videos: in **My videos**, select them and use **Move selected videos to Storage**.
- All videos (**Advanced (server access needed)**): first choose the **Site Default Storage**, then run on the AVideo server:

  ```bash
  sudo -u www-data php /var/www/html/AVideo/plugin/YPTStorage/tools/moveAllVideosToStorage.php
  ```

  It moves every video that is still local to the storage chosen for its owner, and skips videos that are already on a storage server. It can take hours; keep the terminal open. Make a backup first.

## Common problems

| Problem | What to check |
| --- | --- |
| Storage page says "This Storage Site is not enabled on your streamer" | Set **Status** to **Active** in **Storage Sites**. |
| Storage page says "Site not found" | `aVideoStorageURL` in the storage's `configuration.php` is not exactly the **URL** saved in **Storage Sites** (check `https`, folder name and the final `/`). |
| A video is on the storage but does not play | Open the storage address in the browser, check its HTTPS certificate, and check that the storage server can reach your AVideo site. |
| `moveAllVideosToStorage.php` moves nothing | **Site Default Storage** is still **Local**. |

Keep a backup of the storage servers too; YPTStorage does not copy files between them. Only one storage method should be used at a time; see [Storage options](Storage-Options).
