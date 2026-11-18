# Set up your own live server (NGINX RTMP)

The [Live plugin](Live-Plugin) needs a live server. It receives the stream from OBS (RTMP), turns it into HLS files and gives those files to the viewers' players. AVideo uses **NGINX compiled with the nginx-rtmp-module**.

You can install the live server on the same machine as AVideo (simplest) or on a separate machine. If you run AVideo with Docker, a live server is already included: see [Running AVideo with Docker](Running-AVideo-with-Docker).

This guide was tested on **Ubuntu 24.04 LTS** and **Ubuntu 26.04 LTS**.

## What you get

| Item | Value |
| --- | --- |
| NGINX program | `/usr/local/nginx/sbin/nginx` |
| Configuration file | `/usr/local/nginx/conf/nginx.conf` |
| Error log | `/usr/local/nginx/logs/error.log` |
| Live HLS files | `/HLS/live` (audio-only copy in `/HLS/audio`) |
| Recordings and restream logs | `/var/www/tmp` |
| RTMP port (OBS sends here) | `1935` |
| HTTP port (HLS, stats, control) | `8080` |
| HTTPS port (HLS and stats for HTTPS sites) | `8443` |

## Advanced (server access needed)

Open a terminal on the server (SSH). Run the blocks below one at a time.

### 1. Install the build tools

```bash
sudo apt-get update
sudo apt-get install -y build-essential git curl ca-certificates libpcre2-dev zlib1g-dev libssl-dev ffmpeg
```

FFmpeg is needed on the live server: the AVideo configuration uses it for the audio-only stream and for adaptive mode.

### 2. Download and compile NGINX with the RTMP module

```bash
mkdir -p ~/build && cd ~/build
git clone https://github.com/arut/nginx-rtmp-module.git
curl -LO https://nginx.org/download/nginx-1.30.5.tar.gz
tar xzf nginx-1.30.5.tar.gz
cd nginx-1.30.5
./configure --with-http_ssl_module --with-http_stub_status_module --with-http_auth_request_module --add-module=../nginx-rtmp-module --with-cc-opt="-Wimplicit-fallthrough=0"
make
sudo make install
```

This takes a few minutes. `1.30.5` was the stable NGINX version when this page was written; a newer stable version from [nginx.org](https://nginx.org/en/download.html) also works (change the number in the three lines).

Check the result:

```bash
/usr/local/nginx/sbin/nginx -V
```

The output must contain `--add-module=../nginx-rtmp-module`.

### 3. Create the folders

```bash
sudo mkdir -p /HLS/live /HLS/audio /var/www/tmp
sudo chown -R www-data:www-data /HLS /var/www/tmp
```

NGINX writes these files as the `www-data` user (set in the AVideo `nginx.conf`). Do not use `chmod 777`.

### 4. Install the AVideo configuration

This keeps a copy of the original file and downloads the AVideo configuration and the statistics page style:

```bash
sudo cp /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.original
sudo curl -L -o /usr/local/nginx/conf/nginx.conf https://raw.githubusercontent.com/WWBN/AVideo/master/plugin/Live/install/nginx.conf
sudo curl -L -o /usr/local/nginx/html/stat.xsl https://raw.githubusercontent.com/WWBN/AVideo/master/plugin/Live/install/stat.xsl
```

### 5. Point the callbacks to your AVideo site

When someone starts or stops a stream, NGINX calls AVideo to check the stream key. Open the file:

```bash
sudo nano /usr/local/nginx/conf/nginx.conf
```

Find these four lines inside `application live`:

```nginx
on_publish http://localhost/AVideo/plugin/Live/on_publish.php;
on_publish_done http://localhost/AVideo/plugin/Live/on_publish_done.php;
on_play http://localhost/AVideo/plugin/Live/on_play.php;
on_record_done http://localhost/AVideo/plugin/Live/on_record_done.php;
```

- **AVideo on the same server, installed in `/var/www/html/AVideo`:** keep them as they are.
- **AVideo on the same server, installed directly in `/var/www/html`:** remove `/AVideo` from the four lines.
- **AVideo on another server:** replace `localhost/AVideo` with your AVideo address and add a secret, for example `on_publish http://your-site.com/plugin/Live/on_publish.php?secret=YOUR_SECRET;`. Do the same on the other three lines. Then put the same secret in AVideo: **Admin Panel → Plugins**, **Live** row, **Edit parameters**, field **RTMP Callback Secret**. Without the secret, AVideo refuses callbacks that do not come from a local or private IP.

These URLs must use `http://` and must not redirect to `https://`. See [NGINX RTMP hooks and HTTPS redirects](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue).

If AVideo is on another server, also find `location /control` and add your AVideo server IP above `deny all;` (replace `203.0.113.10` with the real IP):

```nginx
allow 127.0.0.1;
allow 203.0.113.10;
deny all;
```

Save with **Ctrl+O**, **Enter**, then exit with **Ctrl+X**.

### 6. Test the configuration and start NGINX at boot

```bash
sudo /usr/local/nginx/sbin/nginx -t
```

You must see `syntax is ok` and `test is successful`. Then create a service so NGINX starts now and after every reboot:

```bash
sudo tee /etc/systemd/system/nginx-rtmp.service >/dev/null <<'EOF'
[Unit]
Description=NGINX RTMP live server for AVideo
After=network-online.target
Wants=network-online.target

[Service]
Type=forking
PIDFile=/usr/local/nginx/logs/nginx.pid
ExecStartPre=/usr/local/nginx/sbin/nginx -t
ExecStart=/usr/local/nginx/sbin/nginx
ExecReload=/usr/local/nginx/sbin/nginx -s reload
ExecStop=/usr/local/nginx/sbin/nginx -s quit
Restart=on-failure

[Install]
WantedBy=multi-user.target
EOF
sudo systemctl daemon-reload
sudo systemctl enable --now nginx-rtmp
sudo systemctl status nginx-rtmp --no-pager
```

The status must show `active (running)`. If you had already started NGINX by hand, stop it first with `sudo /usr/local/nginx/sbin/nginx -s stop` and run the last two lines again.

Daily commands:

| Task | Command |
| --- | --- |
| Apply a configuration change | `sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp` |
| Restart | `sudo systemctl restart nginx-rtmp` |
| Stop | `sudo systemctl stop nginx-rtmp` |
| See recent errors | `sudo tail -n 50 /usr/local/nginx/logs/error.log` |

Do not use `/etc/init.d/nginx` or `systemctl ... nginx`: those control the Ubuntu NGINX package, not this compiled NGINX.

### 7. Open the ports

Open these TCP ports in your server firewall and in your hosting provider's firewall:

| Port | Who uses it | Open it when |
| --- | --- | --- |
| `1935` | OBS and other broadcasting apps | Always |
| `8443` | Viewers' players (HTTPS) and the AVideo stats check | Your site uses HTTPS |
| `8080` | Viewers' players (HTTP) and the stats check | Your site uses plain HTTP |

If you use UFW and it is active (`sudo ufw status`), run for example:

```bash
sudo ufw allow 1935/tcp
sudo ufw allow 8443/tcp
```

When AVideo is on another server, it must also reach port `8080` (`/control`); allow it only from the AVideo server IP.

### 8. Add HTTPS on port 8443

If your AVideo site uses HTTPS, the player URL must use HTTPS too, otherwise browsers block the video. You need a certificate for the live server name:

- **Same server as AVideo:** you already have it if AVideo uses Let's Encrypt: `/etc/letsencrypt/live/your-domain.com/`.
- **Separate server:** port 80 must be free and open. Run (replace `live.your-domain.com`):

  ```bash
  sudo apt-get install -y certbot
  sudo certbot certonly --standalone -d live.your-domain.com
  ```

Open `/usr/local/nginx/conf/nginx.conf` again. In the `server {` block inside `http {`, below `listen 8080;`, add these lines (replace `your-domain.com` with your certificate name):

```nginx
listen 8443 ssl;
ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;
```

Then test and reload:

```bash
sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp
```

Certificates are renewed automatically, but NGINX keeps the old one until it reloads. This makes Certbot reload NGINX after every renewal:

```bash
sudo mkdir -p /etc/letsencrypt/renewal-hooks/deploy
printf '#!/bin/sh\n/usr/local/nginx/sbin/nginx -s reload\n' | sudo tee /etc/letsencrypt/renewal-hooks/deploy/reload-nginx-rtmp.sh >/dev/null
sudo chmod 755 /etc/letsencrypt/renewal-hooks/deploy/reload-nginx-rtmp.sh
```

### 9. Connect AVideo and test

1. In AVideo open **Admin Panel → Plugins**, **Live** row, **Edit parameters**.
2. Check **RTMP Server URL** (`rtmp://your-domain.com/live`), **Player URL** (`https://your-domain.com:8443/live`) and **Stats Page URL** (`https://your-domain.com:8443/stat`). AVideo fills these from your site address, so on the same server they are usually already right. Use `http://` and port `8080` only if your site does not use HTTPS.
3. Open the Stats Page URL in a browser. You should see the NGINX RTMP statistics page.
4. In the plugin list, the **Live** row has a **Test Stats** button that checks the same address from AVideo.
5. Start a stream with OBS ([how to](How-to-make-a-live-stream)) and watch it on the site.
6. Recommended: the stats page shows the stream keys and the broadcaster's IP address to anyone who opens it. Once the test works, limit it to your AVideo server. In `/usr/local/nginx/conf/nginx.conf`, inside `location /stat {`, add `allow 127.0.0.1;`, `allow YOUR-AVIDEO-SERVER-IP;` and `deny all;`, then reload NGINX ([how](How-to-Restart-Nginx)). If AVideo now shows every live as offline, the IP is wrong: use the IP the site's server connects from.

## Problems

| Problem | What to check |
| --- | --- |
| `make` fails or `nginx -V` has no `nginx-rtmp-module` | Run step 1 again, then step 2 in a new folder. |
| Apache (AVideo) already runs on this server | That is the normal setup: this NGINX uses only ports 1935, 8080 and 8443, Apache keeps 80 and 443. Do not install the Ubuntu `nginx` package and do not run `certbot --nginx`: use the certificate Apache already has (step 8). |
| `nginx -t` or the service says `Address already in use` | Another program already uses 1935, 8080 or 8443, often a second NGINX. Find it with `sudo ss -lntp` and look for those ports. |
| OBS cannot connect | NGINX is running (`systemctl status nginx-rtmp`), port 1935 is open, the server URL ends with `/live`. |
| OBS connects but is disconnected at once (`error.log` shows `notify: publish` then `disconnect`) | AVideo refused the stream in the `on_publish` callback (HTTP 401). Copy the Server URL and key again, check the callback URL and the secret: [these checks](Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It#check-that-the-callback-reaches-avideo). |
| The stats page does not open | Port 8080/8443 is closed, or the certificate lines are wrong (`nginx -t`). |
| The video does not play on an HTTPS site | The Player URL must be `https://...:8443/live` with a valid certificate. See [A live stream does not play](What-to-do-if-your-live-does-not-play). |
| The certificate expired on port 8443 | Reload NGINX and add the renewal hook in step 8. |
