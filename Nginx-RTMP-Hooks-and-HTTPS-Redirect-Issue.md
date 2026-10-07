# NGINX RTMP hooks and the HTTPS redirect issue

## The problem

The NGINX RTMP module calls AVideo when a stream starts and stops. These calls (hooks) are the `on_publish`, `on_publish_done`, `on_play` and `on_record_done` lines in `nginx.conf`.

- The hooks work **only with plain HTTP** (`http://`).
- They **do not follow redirects**.

So if the hook address redirects from `http://` to `https://`, or is written with `https://`, AVideo never receives it. OBS is then disconnected right away, or the live never appears on the site.

This only concerns the hooks. Your site and the viewers' player can and should use HTTPS.

## What breaks the hooks

- `https://` in an `on_*` line.
- A redirect from HTTP to HTTPS for the hook address (web server rule, `.htaccess`, proxy or CDN).
- A domain that does not answer on plain HTTP.

## Same server: use localhost

If NGINX RTMP and AVideo run on the same server, call AVideo through `localhost`. This avoids redirects, certificates and DNS. For AVideo installed in `/var/www/html/AVideo` (the default), the lines are:

```nginx
on_publish http://localhost/AVideo/plugin/Live/on_publish.php;
on_publish_done http://localhost/AVideo/plugin/Live/on_publish_done.php;
on_play http://localhost/AVideo/plugin/Live/on_play.php;
on_record_done http://localhost/AVideo/plugin/Live/on_record_done.php;
```

If AVideo is installed directly in `/var/www/html`, remove `/AVideo` from each line. `127.0.0.1` works the same as `localhost`.

AVideo accepts these calls because they come from a local address.

## Separate server

If NGINX runs on another server:

1. Use an `http://` address of the AVideo server that does not redirect. If your domain redirects HTTP to HTTPS, ask your server administrator for an HTTP address without that redirect (for example the server IP, if your web server answers on it).
2. Add a secret to each hook, for example `on_publish http://your-site.com/plugin/Live/on_publish.php?secret=YOUR_SECRET;`.
3. Put the same value in AVideo: **Admin Panel → Plugins**, **Live** row, **Edit parameters**, **RTMP Callback Secret**.

Without the secret, AVideo blocks the call and writes `BLOCKED an RTMP callback` in its log (`videos/avideo.log`). Do not work around this by pointing your domain to `127.0.0.1` in `/etc/hosts`; use the secret.

## Check it

**Advanced (server access needed).** From the live server, run (use your hook address):

```bash
curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" http://localhost/AVideo/plugin/Live/on_publish.php
```

| Result | Meaning |
| --- | --- |
| `401` | Good: AVideo answered directly (401 only means no stream key was sent). |
| `403` | AVideo blocked the call: not a local address and no valid secret. |
| `301` or `302` with an `https://` address | A redirect: the hooks will fail. Remove the redirect for this address or use another address. |
| `404` | Wrong path, for example `/AVideo` is missing or extra. |
| Another code, no redirect | AVideo answered directly; read `videos/avideo.log` for details. |

After changing `nginx.conf`, apply it with `sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp`. Then follow the log check in [Common NGINX RTMP errors](Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It#check-that-the-callback-reaches-avideo).
