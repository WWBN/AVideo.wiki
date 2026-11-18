# Common NGINX RTMP live server errors and how to fix them

Most live server problems come from three mistakes: an HTTP→HTTPS redirect on the callbacks, `https://` in the `on_*` lines, and starting the wrong NGINX. This page shows how to recognize and fix them. To install the live server, see [Set up your own live server](Set-up-my-own-Stream-Server).

## Symptoms

- OBS connects and is disconnected right away, or AVideo never shows the live. The NGINX `error.log` shows `notify: publish '.../on_publish.php'` followed by `disconnect`: AVideo answered `401` and refused the stream. Find the reason with [Check that the callback reaches AVideo](#check-that-the-callback-reaches-avideo).
- The NGINX statistics page looks wrong (no RTMP tables).

**Wrong statistics page:**

![Incorrect Stats Image](https://github.com/WWBN/AVideo/assets/18009293/08d0a35d-f0b4-4940-82a4-ae63e88b2063)

**Correct statistics page:**

![Correct Stats Image](https://github.com/WWBN/AVideo/assets/18009293/d68d32ac-dc44-4387-a3ef-37f45ed443e5)

A wrong page usually means you opened another web server (for example the Ubuntu NGINX package or Apache) instead of the compiled NGINX on port 8080/8443, or `stat.xsl` is missing from `/usr/local/nginx/html`.

## Common causes

### The callbacks use HTTPS or are redirected

NGINX RTMP calls AVideo (`on_publish`, `on_publish_done`, `on_play`, `on_record_done`) to check the stream key. These calls only work with plain `http://` and must not be redirected.

- Every `on_*` line in `nginx.conf` must start with `http://`, not `https://`.
- Opening that `http://` address must not redirect to `https://`. On the same server, use `http://localhost/...` (see [NGINX RTMP hooks and HTTPS redirects](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue)).

This only concerns the callbacks. The viewers' player address (port 8443) should still use HTTPS.

### The wrong NGINX is started

The live server is NGINX compiled in `/usr/local/nginx`. Commands such as `/etc/init.d/nginx start` or `systemctl start nginx` control the Ubuntu NGINX package, which has no RTMP module.

Use the service created in [Set up your own live server](Set-up-my-own-Stream-Server), or the program directly:

| Task | Command |
| --- | --- |
| Test the configuration | `sudo /usr/local/nginx/sbin/nginx -t` |
| Start | `sudo systemctl start nginx-rtmp` (or `sudo /usr/local/nginx/sbin/nginx`) |
| Stop | `sudo systemctl stop nginx-rtmp` (or `sudo /usr/local/nginx/sbin/nginx -s stop`) |
| Apply changes | `sudo systemctl reload nginx-rtmp` (or `sudo /usr/local/nginx/sbin/nginx -s reload`) |

If both NGINX versions are installed, they cannot use the same ports. Check which program listens on the RTMP port with `sudo ss -lntp | grep 1935`.

Apache (AVideo) and this NGINX can run on the same server: NGINX uses only ports 1935, 8080 and 8443. Do not install the Ubuntu `nginx` package or use `certbot --nginx` for it. Add the certificate by hand as in [step 8](Set-up-my-own-Stream-Server#8-add-https-on-port-8443).

### The live server is on another server and has no secret

AVideo accepts callbacks only from local or private IP addresses, or with the right secret. If NGINX runs on another server, add `?secret=YOUR_SECRET` to every `on_*` URL and put the same value in **Admin Panel → Plugins**, **Live** row, **Edit parameters**, **RTMP Callback Secret**. Otherwise the AVideo log shows `BLOCKED an RTMP callback` and the stream is rejected.

## Fix it step by step

**Advanced (server access needed).**

1. Back up and open the configuration:

   ```bash
   sudo cp /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.bak
   sudo nano /usr/local/nginx/conf/nginx.conf
   ```

2. In `application live`, check the four callback lines. For AVideo installed in `/var/www/html/AVideo` on the same server they are:

   ```nginx
   on_publish http://localhost/AVideo/plugin/Live/on_publish.php;
   on_publish_done http://localhost/AVideo/plugin/Live/on_publish_done.php;
   on_play http://localhost/AVideo/plugin/Live/on_play.php;
   on_record_done http://localhost/AVideo/plugin/Live/on_record_done.php;
   ```

3. Test and apply:

   ```bash
   sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp
   ```

## Check that the callback reaches AVideo

1. In OBS open **Settings → Stream**, choose **Custom**, and paste the **Server URL** and **Stream name/key** exactly as shown on your AVideo live page.
2. Click **Start Streaming**.
3. On the AVideo server, watch the log:

   ```bash
   sudo tail -f /var/www/html/AVideo/videos/avideo.log | grep -i -E "ON Publish|Live publish|RTMP callback"
   ```

| What you see | Meaning |
| --- | --- |
| `Live publish: publishing accepted` | The key was accepted. If the live still does not play, see [A live stream does not play](What-to-do-if-your-live-does-not-play). |
| `Live publish: publishing denied`, `Password not found`, `password mismatch`, `stream not found` or `token does not match` | The callback arrived but the Server URL or key in OBS is wrong or old (for example after **Reset Key**). Copy **both** again from the live page. |
| `can not stream` | The user does not have **Can Stream Videos**. |
| `BLOCKED an RTMP callback` | The callback came from another server without the secret: see [above](#the-live-server-is-on-another-server-and-has-no-secret). |
| Nothing at all | The callback never reached AVideo: wrong URL or folder in the `on_*` lines, or a redirect. |

Press **Ctrl+C** to stop watching the log.

Opening `on_publish.php` in a browser is not a useful test: AVideo answers `403` (not a local request) or `401` (no stream key), which is normal.
