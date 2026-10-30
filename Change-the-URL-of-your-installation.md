# Changing the domain or URL of an AVideo installation

The site address is saved in `videos/configuration.php`. Changing it also affects the Encoder, the live server, HTTPS, payment and login callbacks, embeds and apps that use the old address. Plan a maintenance window.

## Before the change

1. Make a [backup](How-to-make-a-backup) of the database and `videos/configuration.php` (and of the Encoder, if you have your own).
2. Point the new domain's DNS A record to the server.
3. Make a list of everything that uses the old address: your own Encoder, the live server, CDN/storage, social login, payment webhooks, mobile apps, embeds on other sites.

## Change the address with the script (recommended)

**Advanced (server access needed).** On a server installed with the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform), one command changes everything on this server: `videos/configuration.php`, the plugin settings and other saved addresses, the Encoder installed in the `Encoder` folder, the Apache site, the live server's NGINX (`/usr/local/nginx/conf`) and the HTTPS certificate.

1. See what will change (nothing is changed yet). Replace the path if your site is elsewhere, and `new-domain.com` with your new domain:

   ```bash
   sudo php /var/www/html/AVideo/install/updateStreamerURL.php --new-url=https://new-domain.com/ --dry-run
   ```

2. If the list looks right, run it without `--dry-run` and type `yes`:

   ```bash
   sudo php /var/www/html/AVideo/install/updateStreamerURL.php --new-url=https://new-domain.com/
   ```

3. Read the end of the output: it says what failed (if anything) and what you still have to do outside this server.

Good to know:
- It keeps a copy of every file and setting it changes in `~/avideo-url-change-backups/`.
- It also lists other files of the server that use the old domain but that it does not change, such as `/etc/hosts` and scheduled tasks (crontab). Check them by hand; for example, if `/etc/hosts` has `127.0.0.1 old-domain.com`, add the new domain to that line.
- If the certificate could not be created (the domain does not point to the server yet, or ports 80/443 are closed), fix that and run it again with the old address: `sudo php /var/www/html/AVideo/install/updateStreamerURL.php --old-url=https://old-domain.com/ --new-url=https://new-domain.com/`
- The live server's NGINX is reloaded: a live that is running may disconnect.
- It changes only the domain, `http`/`https` and the port. To move the site to another folder, do it by hand (below).
- With [Docker](Running-AVideo-with-Docker), run `docker compose exec avideo php /var/www/html/AVideo/install/updateStreamerURL.php --new-url=https://new-domain.com/`, then change `SERVER_NAME` in `.env` and run `docker compose up -d`: the containers create the web server and certificate themselves.

Then go to [Update surrounding services](#update-surrounding-services) for what is outside this server.

## Change the main AVideo URL by hand

**Advanced (server access needed).** Edit the configuration file (replace the path if your site is elsewhere):

```bash
sudo cp /var/www/html/AVideo/videos/configuration.php ~/configuration.php.backup
sudo nano /var/www/html/AVideo/videos/configuration.php
```

Change the `webSiteRootURL` line to the new address, with `https://` and the final `/`:

```php
$global['webSiteRootURL'] = 'https://new-domain.com/';
```

Replace `new-domain.com` with your new domain (include the folder if AVideo is in one, for example `'https://new-domain.com/AVideo/'`). Save with `Ctrl+O`, `Enter`, `Ctrl+X`. Do not post this file anywhere: it contains the database password.

![Example of the main AVideo URL in configuration.php](https://user-images.githubusercontent.com/18009293/94989297-f8cf0380-0549-11eb-86e4-053e1331001f.png)

If you also moved the files to another folder, change `systemRootPath` in the same file (with the final `/`).

Then clear the cache: sign in, open **Site Configurations**, tab **Advanced Configuration**, and click **Clear Cache Directory**.

## Update the web server and HTTPS

The web server must answer for the new domain and have a certificate for it. On a server installed with the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform), the Apache site files are `/etc/apache2/sites-available/avideo.conf` and `/etc/apache2/sites-available/avideo-le-ssl.conf`. Change the `ServerName` line in both to the new domain, then check the configuration and request a certificate:

```bash
sudo apache2ctl configtest
sudo systemctl reload apache2
sudo certbot --apache -d new-domain.com
```

If `configtest` shows an error, fix it (or restore your copy of the file) before reloading.

## Update surrounding services

- **Your own Encoder:** sign in to the Encoder as administrator, open the **Configurations** tab and add the new site address to **Allowed Streamers Sites** (if the list is not empty). If the Encoder's own address changed too (for example an Encoder in `https://old-domain.com/Encoder/`), change `webSiteRootURL` in the Encoder's `videos/configuration.php` the same way.

  ![Change the Streamer URL in the Encoder configuration](https://user-images.githubusercontent.com/18009293/94989341-64b16c00-054a-11eb-99a7-f75b4d45c59d.png)

- **Encoder address in AVideo:** if the Encoder address changed, open **Site Configurations**, tab **Advanced Configuration**, change **Encoder URL** and click **Save**.

  ![Change the Encoder URL in AVideo](https://user-images.githubusercontent.com/18009293/94989365-a80bda80-054a-11eb-918a-858b9fa1ee63.png)

- **Live server:** replace the old domain wherever it appears in the live server's `nginx.conf` (for example the `on_publish`, `on_publish_done` and `on_record_done` lines) and in the [Live plugin](Live-Plugin) settings, then restart NGINX (see [How to restart NGINX](How-to-Restart-Nginx)).
- **Plugins:** check plugin settings that contain full addresses, for example in **CustomizeAdvanced**, CDN and storage plugins.

  ![Review hard-coded URLs in CustomizeAdvanced](https://user-images.githubusercontent.com/18009293/94989406-f7520b00-054a-11eb-9ff4-bc00fb4eadd8.png)

- **Outside services:** update the redirect/callback addresses in your social login apps (Google, Facebook...), payment webhooks (PayPal, Stripe...), the mobile app, and embed codes on other sites.

Do not run a find-and-replace on the whole database: it can damage saved settings.

## Redirect the old address

When the new address works, make the old domain redirect permanently to the new one (on the server or at your DNS/CDN provider), so old links keep working. Callbacks from the live server and payment providers may not follow redirects: change their addresses instead of relying on the redirect.

## Check that everything works

- Sign in and out; request a password-reset e-mail and check its link.
- Play videos while signed out.
- Upload and encode a short video.
- Make a short live test, if you use live.
- Test private, unlisted and paid content.
- Test an embed on another site.
- Test social login and payments.
- Look for the old address in `videos/avideo.log` and in the browser console.

Turn off the old domain only after everything works with the new one.
