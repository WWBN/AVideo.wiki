# Socket plugin (YPTSocket)

The **YPTSocket** plugin keeps a live connection between the site and each visitor's browser. Features such as live chat, "watching now" counters, instant notifications, live start alerts and calls use it. It is free and included in AVideo.

It needs a small server program that runs all the time on your AVideo server. Browsers connect to it with secure WebSocket (`wss://your-domain:2053`).

## What you need

- HTTPS on your site, with a certificate (for example Let's Encrypt) for the same domain.
- TCP port **2053** open in the server firewall and in your hosting provider's firewall.
- Server access (SSH) to start the program and make it start at boot.

## Settings

**Admin Panel → Plugins**, **YPTSocket** row, **Edit parameters**:

| Setting | Default | What it does |
| --- | --- | --- |
| **Server Port** (`port`) | `2053` | Port the socket server listens on. Open it in the firewall. |
| **Server host** (`host`) | your site domain | Domain browsers connect to. The certificate must be valid for it. |
| **SSL Certificate File** (`server_crt_file`) | `/etc/letsencrypt/live/your-domain/fullchain.pem` | Certificate used by the socket server. |
| **SSL Certificate Key File** (`server_key_file`) | `/etc/letsencrypt/live/your-domain/privkey.pem` | Private key of that certificate. |
| **Enable Meeting Calls** (`enableCalls`) | off | User-to-user calls. Needs the [Meet plugin](Meet-Plugin). |

Tick **Show Advanced Options** for online-user counters. Only administrators see the connection panel.

**Updating from an older version?** YPTSocket 2.5 always uses the Node.js socket server. The old PHP server and its options (`socketIO`, `forceNonSecure`, `allow_self_signed`) were removed, and saved values are ignored. The socket server needs HTTPS: check that the certificate settings above point to valid files.

## Start the server and keep it running

**Advanced (server access needed).** Open a terminal on the server (SSH).

The command that starts the socket server is:

```bash
sudo php /var/www/html/AVideo/plugin/YPTSocket/server.php
```

It downloads the latest `yptsocket` program from the AVideo-Socket project on GitHub if needed, then runs it until you press **Ctrl+C**. It runs as `root` (with `sudo`) because it must read the Let's Encrypt private key, which only root can read. Use it this way only to test.

To start it automatically, now and after every reboot, create a service (change the path if AVideo is not in `/var/www/html/AVideo`):

```bash
sudo tee /etc/systemd/system/avideo-socket.service >/dev/null <<'EOF'
[Unit]
Description=AVideo Socket server (YPTSocket)
After=network-online.target mysql.service mariadb.service
Wants=network-online.target

[Service]
Type=simple
ExecStart=/usr/bin/php /var/www/html/AVideo/plugin/YPTSocket/server.php
Restart=always
RestartSec=5
LimitNOFILE=1048576

[Install]
WantedBy=multi-user.target
EOF
sudo systemctl daemon-reload
sudo systemctl enable --now avideo-socket
sudo systemctl status avideo-socket --no-pager
```

The status must show `active (running)`. If you started the server another way before (a root `crontab` line with `@reboot`, or `nohup`), remove that method: use only one.

### Restart after the certificate is renewed

The socket server keeps using the old certificate until it restarts. This makes Certbot restart it after every renewal:

```bash
sudo mkdir -p /etc/letsencrypt/renewal-hooks/deploy
printf '#!/bin/sh\nsystemctl restart avideo-socket\n' | sudo tee /etc/letsencrypt/renewal-hooks/deploy/restart-avideo-socket.sh >/dev/null
sudo chmod 755 /etc/letsencrypt/renewal-hooks/deploy/restart-avideo-socket.sh
```

### Restart after you update AVideo

After you update to YPTSocket 2.5 or 2.6, restart the socket server once. YPTSocket 2.6 works best with socket server version 65, which is downloaded at that restart:

```bash
sudo systemctl restart avideo-socket
```

If the Scheduler plugin is active, the plugin update (Admin Panel > Plugins) also schedules this restart.

After that, the socket server loads new AVideo code by itself, usually within a minute or two while the site is in use. Restart it by hand only to get a new version of the `yptsocket` program, which is downloaded when the service starts.

### Open the port

If you use UFW and it is active (`sudo ufw status`):

```bash
sudo ufw allow 2053/tcp
```

Also open TCP 2053 in your hosting provider's firewall, if it has one.

## Check that it works

1. With the service running, run the included test:

   ```bash
   sudo php /var/www/html/AVideo/plugin/YPTSocket/test.php
   ```

   Good lines look like `Sucess: Port 2053 is open on localhost`, `Sucess: Domain your-domain is resolving` `SSL is valid for your-domain` and `CONNECTION SUCCESS https://your-domain:2053`.

2. Open your site as admin. In **Admin Panel → Plugins**, the YPTSocket description shows the connection status icon.
3. Open the site from another network (for example a phone without Wi-Fi) to be sure the port is reachable from outside.

If the server is down, the [Scheduler plugin](Scheduler-Plugin) also tries to restart it (option `watchDogSocket`, on by default). The service above is still recommended: it starts the server at boot and restarts it at once.

## Problems

| Problem | What to check |
| --- | --- |
| Service fails to start | `sudo journalctl -u avideo-socket -n 50 --no-pager`. A missing or unreadable certificate file is the most common cause: check the two certificate settings. |
| Test says the port is not open on localhost | The server is not running. Start the service. |
| Works on the server, not in the browser | Port 2053 is closed in a firewall, or **Server host** is not the domain of the certificate. Open the browser console (F12) for the error. |
| Certificate error | The certificate does not match **Server host**, or it expired and the server was not restarted after renewal. |
| Two socket processes | Two start methods are active. Keep only the service. |
| Live viewer count stays at 0, chat messages do not appear | The browser is not connected to the socket. Check the connection status icon (step 2 above) and the browser console (F12). |
| The socket keeps restarting | The Scheduler watchdog restarts it whenever the socket port does not answer on this server, for example when the socket runs behind a proxy or on another machine. Run it as the service above and turn off `watchDogSocket` (**Admin Panel → Plugins**, **Scheduler** row, **Edit parameters**). |
| The site is behind a reverse proxy (Cloudflare, HAProxy, NGINX) | The proxy must pass WebSocket connections on the socket port to this server. On HTTPS sites, check that the secure WebSocket endpoint has a valid certificate and the proxy forwards the upgrade request. Cloudflare proxies port 2053 by default. |
| The server is not an x86-64 machine (for example ARM) | The `yptsocket` program is built for Linux x86-64. On other machines `server.php` needs Node.js and the AVideo-Socket source code in `plugin/YPTSocket/AVideo-Socket` (with its npm packages). |

The socket server only carries messages. It does not carry video: live video uses the [live server](Set-up-my-own-Stream-Server).

With the local administrative-token expiry update, browsers renew their socket access automatically. Mobile configuration supplies long-lived ordinary socket access, including when the account has admin permissions; HTTP administration remains available. If an app retained an older administrative socket URL, reload its site configuration once after updating. The Streamer and separate socket server update must be installed together; see the [technical deployment notes](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-YPTSocket).

## Related plugins

| Plugin | Uses the socket for |
| --- | --- |
| [Chat2](Chat2-Plugin) | Real-time chat |
| [LiveUsers](LiveUsers-Plugin) | "Watching now" counters |
| [Meet](Meet-Plugin) | Calls (with **Enable Meeting Calls**) |
| [User Notifications](UserNotifications-Plugin) | Instant notifications |
