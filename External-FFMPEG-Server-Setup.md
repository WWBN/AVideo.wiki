# External FFmpeg server

An external FFmpeg server runs some long FFmpeg jobs for your AVideo site on another machine, so your main server keeps its CPU for the website and the viewers. It does **not** replace the [Encoder](Private-Encoder), which converts uploaded videos.

Jobs that use it:

- [Rebroadcaster](Rebroadcaster-Plugin) broadcasts (paid plugin);
- [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin) playlist streams (paid plugin);
- Live restreams, when you also fill the **Live** plugin option `restreamStandAloneFFMPEG`.

Only **one** external FFmpeg server can be set.

## How it works

1. Your site sends each FFmpeg job to `https://ffmpeg.your-domain.com/plugin/API/standAlone/ffmpeg.json.php`, encrypted with the site's secret and accompanied by the **API** plugin's secret for authentication.
2. The external server asks your site to check the secret and decrypt the job, then runs FFmpeg.

So both servers must reach each other over HTTPS, and both clocks must be correct: a job request is valid for only 30 seconds. The external server needs no database.

With the notification security fix reviewed locally on 2026-11-28 (not yet released), a completed file conversion must return the signed token issued when its job started, valid for 24 hours. Existing workers can return the new token unchanged. Jobs started before the main site's update carry the old token and their completion notification is refused; let those conversions finish before updating, or rerun them afterward. The normal remote connection test does not verify this file-return step.

## Set up the external server

**Advanced (server access needed).** You need a new Ubuntu 24.04 or 26.04 server and a name such as `ffmpeg.your-domain.com` pointing to it (ports 80 and 443 open). In the blocks below, replace `ffmpeg.your-domain.com` with that name and `your-domain.com` with your AVideo site.

1. Install Apache, PHP, FFmpeg and the AVideo code. Open a terminal on the external server (SSH) and paste:

   ```bash
   sudo apt update
   sudo apt install -y apache2 git ffmpeg php libapache2-mod-php php-cli php-mysql php-curl \
     php-gd php-intl php-mbstring php-xml php-zip certbot python3-certbot-apache
   sudo git clone https://github.com/WWBN/AVideo.git /var/www/html/AVideo
   sudo mkdir -p /var/www/html/AVideo/videos
   sudo chown -R www-data:www-data /var/www/html/AVideo/videos
   ```

   Do **not** run the AVideo installer (`/install/`) on this server.

2. Tell the server which AVideo site it works for. Replace `https://your-domain.com/` with your site address (keep the final `/`):

   ```bash
   printf '%s\n' '<?php' "\$global['webSiteRootURL'] = 'https://your-domain.com/';" | sudo -u www-data tee /var/www/html/AVideo/videos/standalone.configuration.php
   ```

3. Create the website and its HTTPS certificate:

   ```bash
   sudo a2enmod rewrite headers expires
   sudo tee /etc/apache2/sites-available/avideo-ffmpeg.conf >/dev/null <<'APACHE'
   <VirtualHost *:80>
       ServerName ffmpeg.your-domain.com
       DocumentRoot /var/www/html/AVideo
       <Directory /var/www/html/AVideo>
           Options -Indexes +FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   APACHE
   sudo a2ensite avideo-ffmpeg.conf
   sudo apache2ctl configtest
   sudo systemctl restart apache2
   sudo certbot --apache -d ffmpeg.your-domain.com
   ```

   Use HTTPS: every request carries your API secret.

4. Open `https://ffmpeg.your-domain.com/plugin/API/standAlone/ffmpeg.json.php` once in your browser. This creates `/var/www/html/AVideo/videos/configuration.php` on the external server. It shows an error such as `streamerURL not defined` (first time) or `Invalid API Key` (later); that is normal, because the page only accepts jobs from your site.

## Connect your site

1. On your main site, open **Admin Panel → Plugins**, make sure the **API** plugin is enabled, and click **Edit parameters** on its row.
2. In `standAloneFFMPEG`, enter `https://ffmpeg.your-domain.com/plugin/API/standAlone/ffmpeg.json.php` and save.
3. For live restreams, also enter the same address in the **Live** plugin option `restreamStandAloneFFMPEG`.
4. Test the connection: signed in as administrator, open `https://your-domain.com/plugin/API/check.ffmpeg.json.php`. It must show `Remote FFmpeg responded successfully in ... seconds.`

To stop using the external server, empty `standAloneFFMPEG` (and `restreamStandAloneFFMPEG`). The jobs then run on the main server again.

## Problems

| What you see | What to do |
| --- | --- |
| The test page shows `false` | `standAloneFFMPEG` is empty, or the **API** plugin is disabled. |
| The test page shows `null` or nothing | Your site cannot reach the external server. Open its address in a browser and check HTTPS. |
| `Invalid API Key` in the test | The external server cannot reach your site, or `standalone.configuration.php` has the wrong site address. If you change that address, delete `videos/configuration.php` on the external server and repeat step 4. |
| `Invalid or missing code` in the test | Check that the clocks of both servers are correct (`timedatectl`). |
| Jobs start but nothing happens | Check `/var/www/html/AVideo/videos/avideo.log` and `videos/ffmpegLogs/` on the external server. The external server only accepts commands that start with `ffmpeg`, `/usr/bin/ffmpeg` or `/bin/ffmpeg`. |
