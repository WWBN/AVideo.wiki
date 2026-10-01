# Install AVideo on Ubuntu 24.04

This guide installs the main AVideo website, database, Apache, FFmpeg, and HTTPS with one copy-and-paste block. It asks for your domain and the current download address, then performs the server work for you.

If you prefer to avoid Linux administration, choose a [professional installation service](https://streamphp.com/marketplace/). This is the easiest way to receive a working Streamer, Encoder, and live setup without building every server component yourself.

## What this installs

| Part | What it does |
| --- | --- |
| Apache + PHP | Runs the AVideo website |
| MySQL | Stores users, settings, and video information |
| FFmpeg | Provides the media tools required by AVideo and the Encoder |
| AVideo Streamer | Manages and plays your content |
| HTTPS certificate | Protects sign-in and browser communication |

The Encoder and Live server are separate components. Add them after the main site works.

### Why Encoder and Live are installed separately

The earlier guide compiled and configured Streamer, Encoder, NGINX RTMP, downloader tools, monitoring packages, database accounts, and HTTPS in one very large command. A failure in the middle could leave several half-configured services, and later updates were difficult to understand.

| Component | Install it when | What must work first |
| --- | --- | --- |
| Streamer/main AVideo site | Always | Domain, Apache, PHP, MySQL, HTTPS |
| Encoder | You will upload files that need conversion, thumbnails, or several qualities | Streamer login, URL, HTTPS, free temporary disk |
| Live server | You will broadcast from OBS/mobile/RTMP or use live recording | Streamer, Live plugin, public ports, hooks, HLS path, HTTPS |
| CDN | You want faster global delivery or a much larger audience | Origin video/live playback works correctly |
| CDN Storage | You want a library that is not limited by one local disk | Upload/Encoder and CDN account work correctly |

Installing one layer at a time lets a beginner know exactly which layer caused a problem.

## Before you begin

You need a new Ubuntu Server 24.04 machine, a domain already pointing to it, and an SSH user that can run `sudo`. Open ports 80 and 443 in the hosting firewall.

Do not use this automated block on a server managed by cPanel, Plesk, or another control panel. Those products change paths, web-server settings, and PHP management.

## Copy once and follow the prompts

Open the [official download page](https://streamphp.com/) in your browser first. Copy the current Git repository address shown there. Then paste the complete block below into the Ubuntu terminal. It will ask for the domain and repository address.

```bash
bash <<'AVIDEO_INSTALL'
set -euo pipefail

echo "AVideo installer for a new Ubuntu 24.04 server"
read -r -p "Public domain (example: video.example.com): " DOMAIN
read -r -p "Current AVideo Git repository URL from the official download page: " REPOSITORY_URL

if [[ ! "$DOMAIN" =~ ^[A-Za-z0-9.-]+$ ]] || [[ "$DOMAIN" != *.* ]]; then
  echo "The domain does not look valid. Nothing was changed."
  exit 1
fi
if [[ "$REPOSITORY_URL" != https://* ]]; then
  echo "Use the HTTPS repository URL from the official download page. Nothing was changed."
  exit 1
fi
if [[ -e /var/www/html/AVideo ]] || [[ -e /etc/apache2/sites-available/avideo.conf ]]; then
  echo "An AVideo directory or Apache configuration already exists. Nothing was overwritten."
  exit 1
fi
if sudo mysql -Nse "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME='avideo'" 2>/dev/null | grep -qx avideo; then
  echo "A database named avideo already exists. Nothing was overwritten."
  exit 1
fi

sudo apt update
sudo DEBIAN_FRONTEND=noninteractive apt upgrade -y
sudo DEBIAN_FRONTEND=noninteractive apt install -y \
  apache2 mysql-server git curl unzip openssl ffmpeg libimage-exiftool-perl \
  libapache2-mod-xsendfile php libapache2-mod-php php-mysql php-curl php-gd \
  php-intl php-mbstring php-xml php-zip certbot python3-certbot-apache

DB_PASSWORD="$(openssl rand -base64 24 | tr -d '\n')"

sudo a2enmod rewrite headers expires xsendfile
sudo git clone "$REPOSITORY_URL" /var/www/html/AVideo
sudo chown -R www-data:www-data /var/www/html/AVideo/videos /var/www/html/AVideo/plugin

sudo mysql <<SQL
CREATE DATABASE avideo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'avideo'@'localhost' IDENTIFIED BY '${DB_PASSWORD}';
GRANT ALL PRIVILEGES ON avideo.* TO 'avideo'@'localhost';
FLUSH PRIVILEGES;
SQL

sudo tee /etc/apache2/sites-available/avideo.conf >/dev/null <<APACHE
<VirtualHost *:80>
    ServerName ${DOMAIN}
    DocumentRoot /var/www/html/AVideo

    <Directory /var/www/html/AVideo>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        XSendFile On
        XSendFilePath /var/www/html/AVideo
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/avideo-error.log
    CustomLog \${APACHE_LOG_DIR}/avideo-access.log combined
</VirtualHost>
APACHE

sudo a2ensite avideo.conf
sudo a2dissite 000-default.conf
sudo apache2ctl configtest
sudo systemctl restart apache2

sudo tee /root/avideo-install-credentials.txt >/dev/null <<CREDENTIALS
AVideo installer URL: http://${DOMAIN}/install/
Database host: localhost
Database name: avideo
Database user: avideo
Database password: ${DB_PASSWORD}
CREDENTIALS
sudo chmod 600 /root/avideo-install-credentials.txt

echo
echo "Trying to enable HTTPS. Your domain must already point to this server."
sudo certbot --apache -d "$DOMAIN"

echo
echo "Server preparation is complete. Use these private values in the browser installer:"
sudo cat /root/avideo-install-credentials.txt
echo
echo "After installation, open: https://${DOMAIN}/"
AVIDEO_INSTALL
```

Read any error shown in the terminal. The block stops instead of continuing after a failed command, and it refuses to overwrite an existing AVideo directory, database, or Apache configuration.

## Finish in the browser

Open the installer URL printed at the end. Use the database values displayed in the terminal. The browser installer creates the first AVideo administrator account; save that password in a password manager. Each screen of the installer is explained in [Installation Setup Page](Installation-Setup-Page).

The automated block creates a dedicated MySQL database user with a random password and saves it in `/root/avideo-install-credentials.txt` with root-only permissions. You do **not** need to replace it with the MySQL root account. `mysql_secure_installation` is an optional database-server hardening review, not the credential AVideo should use.

After the installer finishes, confirm that:

| Test | Expected result |
| --- | --- |
| Open the site with `https://` | No certificate warning |
| Sign in as the new administrator | Administration menu appears |
| Open site configuration | The public site URL uses HTTPS |
| Check the Apache service | No repeated fatal error in `/var/log/apache2/avideo-error.log` |
| Make the first backup | Database and `videos/configuration.php` are copied safely |

## Add a private Encoder

The Encoder converts phone, camera, editor, and screen-recording files into browser-friendly output. It can run on the same server for a small site or on a separate server so heavy encoding does not slow down viewers.

1. Confirm the main AVideo site works over HTTPS.
2. Install the current Encoder release on its intended server using the instructions supplied with that release.
3. Give the Encoder enough CPU, temporary disk, and network access to reach the Streamer.
4. In AVideo, enter the complete Encoder URL under **Site Configurations → Advanced Configurations → Encoder URL**.
5. Follow [Private Encoder](Private-Encoder) to control the Encoder Network recommendation.
6. Upload one very short file and verify queue, conversion, return transfer, thumbnail, audio, and playback.

Do not reuse the Streamer database user or copy public example passwords. The Streamer and Encoder are separate applications and should have separate database credentials.

## Add live streaming

The Live plugin connects AVideo to a live server; enabling the plugin alone does not install NGINX RTMP or open the network path.

| Live part | What it does | Common check |
| --- | --- | --- |
| RTMP ingest, commonly port `1935` | Receives the broadcast from OBS or another publisher | Broadcaster shows connected and non-zero bitrate |
| AVideo publish/play hooks | Approve the stream and connect it to the correct AVideo user/event | Live-server log shows successful hook responses |
| HLS directory | Stores the current playlist and short video segments | New `.m3u8` and segment files appear while live |
| HTTP/HTTPS delivery, sometimes `8080`/`8443` | Delivers HLS directly or through a proxy/CDN | Viewer loads every playlist and segment without mixed-content errors |
| Live plugin | Shows and controls the broadcast inside AVideo | A normal signed-out/authorized viewer sees the correct event |

Start with [Live Plugin](Live-Plugin), [set up a stream server](Set-up-my-own-Stream-Server), and [live troubleshooting](What-to-do-if-your-live-does-not-play). Add [Record Live Stream](Record-Live-Stream) only after ordinary live playback works.

When NGINX and Apache both use HTTPS, plan their hostnames and ports before requesting certificates. Do not overwrite a working NGINX configuration with a generic file merely to add one domain.

## Add the products that make AVideo scale

| Product or plugin | Why add it |
| --- | --- |
| [Private Encoder](Private-Encoder) | Faster, private control of video conversion |
| [VideoHLS](VideoHLS-Plugin) | Adaptive-quality HLS video for changing connections |
| [Live plugin](Live-Plugin) | Live broadcasting, recording, restreaming, and paid events |
| [AVideo CDN](CDN-Plugin) | Faster global playback and support for a larger audience |
| [CDN Storage](CDN-Storage) | Managed remote capacity for the video library |

Follow the [Quick Start Guide](Quick-Start-Guide) before inviting users.

## Quick answers

**The domain shows the wrong page:** confirm DNS points to this server and that no proxy is sending traffic elsewhere.

**The certificate step fails:** the domain must resolve publicly to this server and ports 80 and 443 must be open. Fix that, then run Certbot again.

**The browser installer cannot connect to MySQL:** use the exact values saved in `/root/avideo-install-credentials.txt`. Do not use the Linux root password.

**Uploads are too small or time out:** finish the installation, then follow [Uploading videos and other content](About-Video-Upload).

**You want someone to do this for you:** contact [professional support](mailto:developer@streamphp.com) or select an installation service in the [Marketplace](https://streamphp.com/marketplace/).
