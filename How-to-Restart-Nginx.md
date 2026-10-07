# How to restart NGINX (live server)

The AVideo live server is NGINX compiled with the RTMP module and installed in `/usr/local/nginx` (see [Set up my own Stream Server](Set-up-my-own-Stream-Server)). Reload or restart it after you change its configuration (`/usr/local/nginx/conf/nginx.conf`) or renew its HTTPS certificate.

This is not the NGINX package from Ubuntu: `/etc/init.d/nginx` and `systemctl ... nginx` do not control it.

# Common issues

When Certbot renews a certificate it reloads Apache, but not this NGINX unless a renewal hook does it. NGINX keeps using the old certificate until it is reloaded. When the old one expires, viewers get certificate errors and live streams served over HTTPS by NGINX (usually port `8443`, when you enabled it in `nginx.conf`) stop playing.

# Fix this issue

**Advanced (server access needed).** Open a terminal on the server.

If you followed [Set up my own Stream Server](Set-up-my-own-Stream-Server), NGINX runs as the service `nginx-rtmp`:

| Task | Command |
| --- | --- |
| Check the configuration and apply it (running lives continue) | `sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp` |
| Restart (running lives are interrupted) | `sudo systemctl restart nginx-rtmp` |
| See if it is running | `sudo systemctl status nginx-rtmp --no-pager` |

If your live server was installed without that service (older installations), use NGINX directly:

```bash
sudo /usr/local/nginx/sbin/nginx -t
sudo /usr/local/nginx/sbin/nginx -s reload
```

The first command checks the configuration; it must end with `test is successful`. If it shows an error, fix the line it mentions first. The second command reloads NGINX with the new configuration and certificate, without stopping running lives. If NGINX is not running (the reload answers that it cannot open the `nginx.pid` file), start it with `sudo /usr/local/nginx/sbin/nginx`.

## Reload NGINX automatically after each renewal

Certbot runs the scripts in `/etc/letsencrypt/renewal-hooks/deploy/` after every successful renewal. [Set up my own Stream Server](Set-up-my-own-Stream-Server) adds one called `reload-nginx-rtmp.sh`. Check that it exists:

```bash
ls -l /etc/letsencrypt/renewal-hooks/deploy/
```

If it is missing, add it:

```bash
sudo mkdir -p /etc/letsencrypt/renewal-hooks/deploy
printf '#!/bin/sh\n/usr/local/nginx/sbin/nginx -s reload\n' | sudo tee /etc/letsencrypt/renewal-hooks/deploy/reload-nginx-rtmp.sh >/dev/null
sudo chmod 755 /etc/letsencrypt/renewal-hooks/deploy/reload-nginx-rtmp.sh
```

On older servers without the `nginx-rtmp` service, AVideo also has a helper that checks the certificate on port `8443` of this server and restarts NGINX directly only when the certificate is not valid (do not use it with the `nginx-rtmp` service, which must be restarted with `systemctl`):

```bash
sudo php /var/www/html/AVideo/install/restartNginxIfNeed.php
```

With [Docker](Running-AVideo-with-Docker), the `live` service checks every minute for a changed certificate and reloads itself. To restart it by hand: `docker compose restart live`.
