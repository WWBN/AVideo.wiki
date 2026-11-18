# A live stream does not play

Live delivery has four stages: broadcaster → RTMP/live server → HLS files → viewer. Test them in that order instead of changing several settings at once.

| Last stage that works | Where to investigate next |
| --- | --- |
| OBS cannot connect | RTMP server URL, stream key, DNS, port 1935, firewall, and live-server log |
| Broadcaster connects but no stream appears in server statistics | Wrong application/key, ingest authentication, or publisher hook |
| Stream appears in statistics but no HLS files are created | Transcoding/HLS configuration, writable `hls_path`, disk space, and live-server log |
| HLS files exist but the browser cannot load them | Public URL, HTTPS, reverse proxy, CDN, token/access rule, and web permissions |
| Browser loads playlist but playback freezes | Segment requests, broadcaster stability, CPU/disk load, playlist window, and time synchronization |

The live plays but buffers for viewers? Go to [Viewers say the live buffers](#viewers-say-the-live-buffers-or-keeps-loading).

## 1. Confirm the broadcaster is connected

In OBS or the broadcasting application, check for a connected/live status and non-zero outgoing bitrate. Re-enter the server URL and stream key from AVideo; do not paste the key into a public ticket.

If connection fails, check DNS, the RTMP port, firewall and live-server log. AVideo's web page being online does not prove the RTMP service is reachable.

## 2. Confirm the live server receives the stream

**Advanced (server access needed).** On a live server installed with [Set up your own live server](Set-up-my-own-Stream-Server):

```bash
sudo systemctl status nginx-rtmp --no-pager
sudo tail -n 50 /usr/local/nginx/logs/error.log
```

With Docker, use `docker compose logs live` instead. Open the **Stats Page URL** of the Live plugin (for example `https://your-domain:8443/stat`): your stream key must appear under the `live` application while you broadcast.

![Example NGINX live statistics page](https://github.com/user-attachments/assets/5b3006e5-97c6-4a7f-8c14-8b0dc4e04ba0)

## 3. Confirm HLS is being created

While broadcasting, look in the configured `hls_path` (by default `/HLS/live/STREAM-KEY/` on the live server). It should receive a playlist and new segments. An empty directory usually means the wrong application/key, a permission problem, a failed hook or an NGINX configuration error.

| File or content | What a beginner should expect |
| --- | --- |
| `.m3u8` file | A small text playlist that should normally begin with `#EXTM3U` |
| `.ts` or other configured segment files | The short pieces of the live video; new ones should appear while broadcasting |
| No new files | NGINX received no usable stream, cannot write to `hls_path`, or failed before creating HLS |

The exact directory and filenames depend on the live-server configuration and stream key. Do not publish the stream key when showing a filename or URL.

Do not fix this with `chmod 777`. Identify the service account and grant only the required access.

## 4. Test viewer delivery

In the browser developer tools, open **Network**, reload the live page and filter for `m3u8`. On many Windows/Linux browsers, **Ctrl+Shift+I** opens developer tools; on many macOS browsers, use **Cmd+Option+I**. Check the playlist and then its segments:

- `404`: wrong public path, no current stream or stale playlist reference;
- `200`: the request arrived, but confirm the response is the expected playlist/segment rather than an HTML login or error page;
- `401`/`403`: token, hook, access or CDN rule;
- `5xx`: live server, proxy or origin problem;
- certificate/mixed-content error: public HLS HTTPS is invalid or the page tries to load HTTP;
- playlist loads but segments fail: path, cleanup, CDN or permission issue.

![Browser network panel showing a live playlist request](https://github.com/user-attachments/assets/1970aebe-89d9-4d4a-9f11-c0341fcf45b0)

The public viewer URL should use HTTPS when the AVideo page uses HTTPS. RTMP callback hooks are a separate internal connection; follow [NGINX RTMP hooks and HTTPS redirects](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue) for your server layout.

## 5. Check AVideo integration

Confirm the Live plugin points to the correct live-server URL and that the `on_publish`, `on_publish_done`, `on_play` and `on_record_done` hooks reach the correct AVideo folder without a redirect. A stream visible in NGINX statistics but missing in AVideo usually means a hook problem: see [Common NGINX RTMP errors](Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It#check-that-the-callback-reaches-avideo).

Adaptive bitrate requires additional configured streams/transcoding. Do not enable it as a generic fix for a single-quality stream that does not work. Start with one quality, then add adaptive outputs after it plays reliably.

### One-paste server snapshot

Run this on the live server while the broadcaster is transmitting. It only reads status and files. The output contains your stream key in file names: do not post it publicly.

```bash
echo "--- NGINX service ---"
sudo systemctl --no-pager status nginx-rtmp
echo "--- Configuration test ---"
sudo /usr/local/nginx/sbin/nginx -t
echo "--- Last NGINX errors ---"
sudo tail -n 40 /usr/local/nginx/logs/error.log
echo "--- HLS files changed in the last 10 minutes ---"
sudo find /HLS -maxdepth 3 -type f -mmin -10 -printf '%TY-%Tm-%Td %TH:%TM %s %p\n' | tail -40
echo "--- Listening ports ---"
sudo ss -lntp | grep -E ':(1935|8080|8443) '
```

If nothing listens on port 1935, NGINX is not running. If there are no recent files in `/HLS/live`, NGINX did not accept or did not convert the stream.

## Common problems

### Viewers say the live buffers or keeps loading

1. Open the **Stats Page URL** while the live runs and look at the stream's resolution, bitrate and frame rate. A broadcaster sending 1080p, 60 FPS or 4,000+ Kbps is the most common cause, even when the server has bandwidth to spare. Ask for 720p, 30 FPS, about 2,500 Kbps ([OBS settings](How-to-make-a-live-stream#good-starting-settings-for-obs)).
2. If only viewers on slow connections buffer, use [adaptive mode](Adaptive-Bitrates-on-Livestream): each player picks a lower quality. It costs live-server CPU for every live.
3. If the player only spins and `videos/avideo.log` shows `IP address in token ... does not match the client IP`, the viewer's IP changed during playback (mobile networks, proxies). Turn off `verifyTokenIP` in the [VideoHLS plugin](VideoHLS-Plugin) parameters (a copied video link then also works from another IP).
4. If a viewer keeps seeing an old part of the live, they should reload the page (clear the cache once). Keep AVideo up to date.

### OBS says connected, but AVideo still says offline

The live server did not accept the stream: AVideo's `on_publish` check refused it, or never received it. Check the key and the log as shown in [Check that the callback reaches AVideo](Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It#check-that-the-callback-reaches-avideo).

### The admin can watch, visitors cannot

Check the live's access options, user groups, pay-per-view and the token check (`verifyTokenIP` above).

### It works inside my network only

Check public DNS, the router/firewall (ports 1935 and 8443), and that the **Player URL** uses the public address, not a local IP.

### It works for a while, then freezes

Watch the broadcaster's bitrate and connection, the live server CPU and disk, and whether new segment files are still created in `/HLS/live`. Check that the server clock is correct.

### It works without the CDN but fails through it

Check the CDN's caching rules for `.m3u8` and segment files, tokens in the URL, HTTPS and CORS. Get playback working without the CDN first.

## Common questions

### Does enabling the Live plugin install the live server?

No. The plugin connects AVideo to a separately installed live server. See [Set up your own live server](Set-up-my-own-Stream-Server).

### How many viewers can my server support?

The answer depends mostly on outgoing bandwidth, stream bitrate, transcoding load, and delivery design. See the [bandwidth estimates](Live-Plugin#bandwidth-estimates). [CDN](CDN-Plugin) can reduce the number of viewers served directly by one live origin.

### Can I record the live event?

Yes, when recording is configured. See [Record Live Stream](Record-Live-Stream) and [Send Recorded to Encoder](SendRecordedToEncoder-Plugin) to turn live events into reusable on-demand content.

### Why is the viewer delayed behind OBS?

HLS creates and buffers segments before playback. Fragment duration (`hls_fragment`, 6 seconds in the AVideo `nginx.conf`), player buffering, transcoding and CDN all add delay. A delay of several fragments is normal. Shorter fragments reduce it but increase CPU and requests: change gradually and test.

When asking for help, include the deployment layout, broadcaster error, whether the stream appears in stats, whether HLS files are created, the first failed browser request and relevant sanitized logs. Never share stream keys or callback credentials.

Related guides: [Adaptive Bitrates on Livestream](Adaptive-Bitrates-on-Livestream), [Browser Console Diagnostics](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors), [Live Plugin](Live-Plugin), and [AVideo CDN](CDN-Plugin).
