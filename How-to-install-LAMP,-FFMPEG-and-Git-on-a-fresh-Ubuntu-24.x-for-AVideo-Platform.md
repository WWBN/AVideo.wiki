# Install AVideo on Ubuntu 24.04 or 26.04

This guide installs the main AVideo site (the **Streamer**) on a new Ubuntu Server 24.04 LTS or 26.04 LTS: Apache, PHP, MySQL, FFmpeg, AVideo and a free HTTPS certificate. You paste one block, answer two questions, then finish in your browser.

If you prefer not to manage a Linux server, the [AVideo marketplace](https://streamphp.com/marketplace/) offers installation services.

The Encoder (video conversion) and the Live server are separate parts. Add them after the main site works: see [Add your own Encoder](#add-your-own-encoder-optional) and [Add live streaming](#add-live-streaming) below.

## Before you begin

You need:

- A **new** Ubuntu Server 24.04 or 26.04 machine with no control panel (no cPanel, Plesk, Webmin and similar). Do not run this on a server that already hosts websites.
- A user that can run `sudo`.
- A domain (for example `video.example.com`) whose DNS **A record already points to the server's IP address**.
- Ports **80** and **443** open in your hosting provider's firewall.
- Free disk space for your videos. The AVideo download alone is more than 1 GB.

## Step 1: Prepare the server

Open a terminal on the server (SSH) and paste the whole block below. It saves an install script in your home folder and runs it with `sudo`.

```bash
cat > ~/avideo-install.sh <<'AVIDEO_INSTALL'
# AVideo Streamer installer for a new Ubuntu 24.04 or 26.04 server.
set -euo pipefail

INSTALL_DIR=/var/www/html/AVideo
CREDENTIALS=/root/avideo-install-credentials.txt

if [ "$(id -u)" -ne 0 ]; then
  echo "Start this script with sudo. Nothing was changed."
  exit 1
fi

DOMAIN=""
until [[ "$DOMAIN" =~ ^[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)+$ ]]; do
  read -r -p "Your domain, without https:// (example: video.example.com): " DOMAIN
done
EMAIL=""
until [[ "$EMAIL" =~ ^[^@[:space:]]+@[^@[:space:]]+\.[^@[:space:]]+$ ]]; do
  read -r -p "Your email (for the HTTPS certificate): " EMAIL
done

if [ -e "$INSTALL_DIR" ] || [ -e /etc/apache2/sites-available/avideo.conf ] || [ -e "$CREDENTIALS" ]; then
  echo "AVideo is already installed or was partly installed on this server. Nothing was changed."
  exit 1
fi
if command -v mysql >/dev/null 2>&1 && mysql -Nse "SHOW DATABASES LIKE 'avideo'" 2>/dev/null | grep -qx avideo; then
  echo "A database named avideo already exists. Nothing was changed."
  exit 1
fi

echo "Installing packages. This can take several minutes..."
export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y apache2 mysql-server git curl unzip openssl cron ffmpeg \
  libimage-exiftool-perl libapache2-mod-xsendfile php libapache2-mod-php \
  php-cli php-mysql php-curl php-gd php-intl php-mbstring php-xml php-zip php-sqlite3 \
  certbot python3-certbot-apache

echo "Creating the database..."
DB_PASSWORD="$(openssl rand -hex 20)"
mysql <<SQL
CREATE DATABASE avideo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'avideo'@'localhost' IDENTIFIED BY '${DB_PASSWORD}';
GRANT ALL PRIVILEGES ON avideo.* TO 'avideo'@'localhost';
FLUSH PRIVILEGES;
SQL
cat > "$CREDENTIALS" <<CREDENTIALS_FILE
Database host: localhost
Database port: 3306
Database name: avideo
Database username: avideo
Database password: ${DB_PASSWORD}
CREDENTIALS_FILE
chmod 600 "$CREDENTIALS"

echo "Downloading AVideo..."
git clone https://github.com/WWBN/AVideo.git "$INSTALL_DIR"
mkdir -p "$INSTALL_DIR/videos" "$INSTALL_DIR/plugin/YPTSocket/nodeSocket"
chown www-data:www-data "$INSTALL_DIR/videos" "$INSTALL_DIR/plugin/YPTSocket/nodeSocket"

echo "Configuring PHP..."
PHP_VERSION="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
PHP_INI="/etc/php/${PHP_VERSION}/apache2/php.ini"
sed -i -E 's/^upload_max_filesize\s*=.*/upload_max_filesize = 8G/' "$PHP_INI"
sed -i -E 's/^post_max_size\s*=.*/post_max_size = 8G/' "$PHP_INI"
sed -i -E 's/^memory_limit\s*=.*/memory_limit = 512M/' "$PHP_INI"
sed -i -E 's/^max_execution_time\s*=.*/max_execution_time = 7200/' "$PHP_INI"

echo "Configuring Apache..."
a2enmod rewrite expires headers xsendfile
cat > /etc/apache2/sites-available/avideo.conf <<APACHE
<VirtualHost *:80>
    ServerName ${DOMAIN}
    DocumentRoot ${INSTALL_DIR}

    <Directory ${INSTALL_DIR}>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        XSendFile On
        XSendFilePath ${INSTALL_DIR}
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/avideo-error.log
    CustomLog \${APACHE_LOG_DIR}/avideo-access.log combined
</VirtualHost>
APACHE
a2ensite avideo.conf
a2dissite 000-default.conf
apache2ctl configtest
systemctl restart apache2

echo "Adding the AVideo scheduled task (runs every minute as www-data)..."
{ crontab -u www-data -l 2>/dev/null | grep -v 'plugin/Scheduler/run.php' || true
  echo "* * * * * php ${INSTALL_DIR}/plugin/Scheduler/run.php"; } | crontab -u www-data -

echo "Requesting the HTTPS certificate from Let's Encrypt..."
if certbot --apache --non-interactive --agree-tos --no-eff-email --redirect \
    --email "$EMAIL" -d "$DOMAIN"; then
  echo "HTTPS is enabled."
else
  echo
  echo "HTTPS could not be enabled. Check that ${DOMAIN} points to this server and that"
  echo "ports 80 and 443 are open, then run this command:"
  echo "  sudo certbot --apache --agree-tos --no-eff-email --redirect -m ${EMAIL} -d ${DOMAIN}"
  echo "Do this BEFORE you open the installer."
fi

echo
echo "Server ready. Open https://${DOMAIN}/install/ in your browser."
echo "Database details (also saved in ${CREDENTIALS}):"
cat "$CREDENTIALS"
AVIDEO_INSTALL
sudo bash ~/avideo-install.sh
```

The script asks for:

| Question | What to type |
| --- | --- |
| **Your domain** | Only the name, for example `video.example.com` (no `https://`, no `/`) |
| **Your email** | Your email address. Let's Encrypt uses it for your certificate account. |

What it does:

1. Installs Apache, PHP (8.3 on Ubuntu 24.04, 8.5 on 26.04) with the extensions AVideo checks for, MySQL, FFmpeg, ExifTool, Git and Certbot.
2. Creates an empty database `avideo` and a database user `avideo` with a random password. It saves them in `/root/avideo-install-credentials.txt` (only root can read this file).
3. Downloads AVideo from the official repository (`https://github.com/WWBN/AVideo.git`) into `/var/www/html/AVideo`. The files belong to `root`; the web server (`www-data`) can write only to the `videos` folder and to the folder where the socket server keeps its updates. See [Secure file permissions](Secure-File-Permissions).
4. Raises the PHP limits for large uploads: upload and post size 8G, memory 512M, execution time 7200 seconds.
5. Creates the Apache site for your domain with the modules AVideo needs (rewrite, expires, headers, XSendFile).
6. Adds the every-minute task that the **Scheduler** plugin needs (`plugin/Scheduler/run.php`, run by `www-data`).
7. Gets a free HTTPS certificate from Let's Encrypt and redirects `http://` to `https://`. By running the script you accept the [Let's Encrypt terms](https://letsencrypt.org/repository/). The certificate renews automatically.

It stops at the first error. It refuses to run if AVideo, its Apache site, its credentials file or an `avideo` database already exist, so it never overwrites an existing installation.

At the end it shows the address of the installer and the database details. Keep them for the next step.

## Step 2: Finish in your browser

Open `https://your-domain.com/install/` (replace `your-domain.com` with your domain). Fill in:

| Field | Value |
| --- | --- |
| **Database host** | `localhost` |
| **Port** | `3306` |
| **Username** | `avideo` (replace the suggested `root`) |
| **Database password** | The password shown at the end of the script |
| **Database name** | `avideo` |
| **Database setup** | Leave **Create database and tables** |
| **Site URL** | Check that it starts with `https://` |
| **Site title**, **Site language**, **Contact email** | Your choice |
| **Administrator password** | A strong password. The administrator user name is always `admin`. |

Click **Test connection**, then **Install AVideo**. When you see **Installation complete**, click **Open application** and sign in as `admin`.

Each part of this page is explained in [Installation Setup Page](Installation-Setup-Page).

To see the database password again later:

```bash
sudo cat /root/avideo-install-credentials.txt
```

## Step 3: Check that it works

| Check | Expected result |
| --- | --- |
| Open `https://your-domain.com/` | The site opens without a certificate warning |
| Sign in as `admin` | The **Admin Panel** item appears in the menu |
| Open **Admin Panel → Health Check** | No red errors you do not understand |
| Upload a short MP4 video and play it | It plays |
| Make a first [backup](How-to-make-a-backup) | Database and `videos/configuration.php` are copied off the server |

Apache errors are logged in `/var/log/apache2/avideo-error.log`. AVideo's own log is `/var/www/html/AVideo/videos/avideo.log`.

Then follow the [Quick Start Guide](Quick-Start-Guide). To keep the site current, see [Update AVideo](How-to-Update-your-AVideo-Platform).

## Add your own Encoder (optional)

**Advanced (server access needed).**

The Encoder converts uploaded files (from phones, cameras, editors) into formats every browser can play, and can import videos from other sites. Until you install one, AVideo uses the public encoder `https://encoder1.wwbn.net/`. Your own Encoder is a separate application with its own database. On a small site it can run on the same server, in `/var/www/html/AVideo/Encoder`, as shown here. Encoding uses a lot of CPU; on a busy site use a separate server.

1. Paste this block. It downloads the Encoder, creates its own database and user, saves the details in `/root/avideo-encoder-credentials.txt`, and installs the current `yt-dlp` (used to import videos from other sites):

   ```bash
   sudo git clone https://github.com/WWBN/AVideo-Encoder.git /var/www/html/AVideo/Encoder
   sudo mkdir -p /var/www/html/AVideo/Encoder/videos
   sudo chown -R www-data:www-data /var/www/html/AVideo/Encoder/videos
   ENCODER_DB_PASSWORD="$(openssl rand -hex 20)"
   sudo mysql -e "CREATE DATABASE avideo_encoder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE USER 'avideo_encoder'@'localhost' IDENTIFIED BY '${ENCODER_DB_PASSWORD}'; GRANT ALL PRIVILEGES ON avideo_encoder.* TO 'avideo_encoder'@'localhost';"
   printf 'Database host: localhost\nDatabase name: avideo_encoder\nDatabase username: avideo_encoder\nDatabase password: %s\n' "$ENCODER_DB_PASSWORD" | sudo tee /root/avideo-encoder-credentials.txt
   sudo chmod 600 /root/avideo-encoder-credentials.txt
   sudo curl -L https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp -o /usr/local/bin/yt-dlp
   sudo chmod a+rx /usr/local/bin/yt-dlp
   ```

2. Open `https://your-domain.com/Encoder/install/` and fill in the Encoder installer:

   | Field | Value |
   | --- | --- |
   | **Database host** / **Port** | `localhost` / `3306` |
   | **Username** / **Database password** | `avideo_encoder` and the password shown by the block |
   | **Database name** | `avideo_encoder` |
   | **Encoder URL** | `https://your-domain.com/Encoder/` |
   | **Your AVideo site URL** | `https://your-domain.com/` |
   | **Administrator username** / **Administrator password** | `admin` and your AVideo administrator password |
   | **Allowed Streamers** | `https://your-domain.com/` |

3. Install the Encoder's every-minute monitor task. It retries failed jobs and e-mails video owners about problems (see [Encoder problem alerts](Encoder-Problem-Alerts)):

   ```bash
   sudo php /var/www/html/AVideo/Encoder/install/installCron.php
   ```

4. In AVideo, open **Site Configurations**, tab **Advanced Configuration**, set **Encoder URL** to `https://your-domain.com/Encoder/` and click **Save**.
5. Upload a short video and check that it is converted and plays. More details: [Private Encoder](Private-Encoder).
6. To import videos from YouTube, also install Deno: see [Installing yt-dlp](Install-yt‐dlp#youtube-install-deno).

## Add live streaming

The Live plugin does not install the live server. Live streaming needs an NGINX server with the RTMP module (port `1935` for OBS and other broadcasters). Start with [Live Plugin](Live-Plugin) and [Set up my own Stream Server](Set-up-my-own-Stream-Server). If a live does not play, see [What to do if your live does not play](What-to-do-if-your-live-does-not-play).

## Problems

| Problem | What to do |
| --- | --- |
| The script says AVideo is already installed or was partly installed | On a working site, do not use this script; see [Update AVideo](How-to-Update-your-AVideo-Platform). If an earlier run stopped with an error on a new server, the easiest fix is to reinstall Ubuntu and run the block again. |
| `sudo` asks for a password | Type your own Linux user's password. |
| "HTTPS could not be enabled" | Your domain does not point to this server yet, or ports 80/443 are closed. Fix it, then run the `sudo certbot ...` command the script printed. Do it before using the installer, so the site address is saved with `https://`. |
| The domain shows another page | Check that the DNS A record points to this server. DNS changes can take a while. |
| The installer cannot connect to the database | Use user `avideo` (not `root`) and the password from `sudo cat /root/avideo-install-credentials.txt`. |
| Uploads fail or stop | See [Uploading videos](About-Video-Upload). |
| The **Scheduler** plugin says its cron is not running | Check it with `sudo crontab -u www-data -l`. It must show the `plugin/Scheduler/run.php` line. |
| You want someone to do this for you | Use an installation service from the [marketplace](https://streamphp.com/marketplace/) or write to [developer@streamphp.com](mailto:developer@streamphp.com). |
