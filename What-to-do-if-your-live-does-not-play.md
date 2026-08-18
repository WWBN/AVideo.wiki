# A live stream does not play

Live delivery has four stages: broadcaster → RTMP/live server → HLS files → viewer. Test them in that order instead of changing several settings at once.

| Last stage that works | Where to investigate next |
| --- | --- |
| OBS cannot connect | RTMP/SRT/WebRTC ingest address, stream key, DNS, port, firewall, and live-server log |
| Broadcaster connects but no stream appears in server statistics | Wrong application/key, ingest authentication, or publisher hook |
| Stream appears in statistics but no HLS files are created | Transcoding/HLS configuration, writable `hls_path`, disk space, and live-server log |
| HLS files exist but the browser cannot load them | Public URL, HTTPS, reverse proxy, CDN, token/access rule, and web permissions |
| Browser loads playlist but playback freezes | Segment requests, broadcaster stability, CPU/disk load, playlist window, and time synchronization |

## 1. Confirm the broadcaster is connected

In OBS or the broadcasting application, check for a connected/live status and non-zero outgoing bitrate. Re-enter the server URL and stream key from AVideo; do not paste the key into a public ticket.

If connection fails, check DNS, the RTMP port, firewall and live-server log. AVideo's web page being online does not prove the RTMP service is reachable.

## 2. Confirm the live server receives the stream

Use the service manager or Docker Compose used by your installation. Examples:

```bash
sudo systemctl status nginx
sudo journalctl -u nginx --since '10 minutes ago'
```

For a manually compiled or containerized server, paths and commands differ. The configured statistics page can confirm that the expected stream name is publishing, but protect that page from unnecessary public exposure.

![Example NGINX live statistics page](https://github.com/user-attachments/assets/5b3006e5-97c6-4a7f-8c14-8b0dc4e04ba0)

## 3. Confirm HLS is being created

While broadcasting, inspect the configured `hls_path`. It should receive a playlist and new segments. An empty directory usually means the wrong application/key, a permission problem, a failed hook or an NGINX configuration error.

| File or content | What a beginner should expect |
| --- | --- |
| `.m3u8` file | A small text playlist that should normally begin with `#EXTM3U` |
| `.ts` or other configured segment files | The short pieces of the live video; new ones should appear while broadcasting |
| No new files | NGINX received no usable stream, cannot write to `hls_path`, or failed before creating HLS |

The exact directory and filenames depend on the live-server configuration and stream key. Do not publish the stream key when showing a filename or URL.

Do not fix this with `chmod 777`. Identify the service account and grant only the required access.

## 4. Test viewer delivery

In browser developer tools, open **Network**, reload the live page and filter for `m3u8`. On many Windows/Linux browsers, **Ctrl+Shift+I** opens developer tools; on many macOS browsers, use **Cmd+Option+I**. Check the playlist and then its segments:

- `404`: wrong public path, no current stream or stale playlist reference;
- `200`: the request arrived, but confirm the response is the expected playlist/segment rather than an HTML login or error page;
- `401`/`403`: token, hook, access or CDN rule;
- `5xx`: live server, proxy or origin problem;
- certificate/mixed-content error: public HLS HTTPS is invalid or the page tries to load HTTP;
- playlist loads but segments fail: path, cleanup, CDN or permission issue.

![Browser network panel showing a live playlist request](https://github.com/user-attachments/assets/1970aebe-89d9-4d4a-9f11-c0341fcf45b0)

The public viewer URL should use HTTPS when the AVideo page uses HTTPS. RTMP callback hooks are a separate internal connection; follow [NGINX RTMP hooks and HTTPS redirects](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue) for your server layout.

## 5. Check AVideo integration

Confirm the Live plugin points to the correct live-server URL and that `on_publish`, `on_play`, `on_publish_done` and related hooks reach the correct AVideo subfolder without an unintended redirect. A stream visible in NGINX statistics but absent or unauthorized in AVideo often indicates a hook problem.

Adaptive bitrate requires additional configured streams/transcoding. Do not enable it as a generic fix for a single-quality stream that does not work. Start with one quality, then add adaptive outputs after it plays reliably.

### One-paste server snapshot

Run this on a common systemd-based live server while the broadcaster is transmitting. Change `nginx` when your service has another name and change the HLS path when needed.

```bash
bash <<'AVIDEO_LIVE_CHECK'
set -u
read -r -p "Live service name [nginx]: " LIVE_SERVICE
LIVE_SERVICE="${LIVE_SERVICE:-nginx}"
read -r -p "HLS directory [/HLS]: " HLS_DIR
HLS_DIR="${HLS_DIR:-/HLS}"
echo "--- Service ---"
sudo systemctl --no-pager --full status "$LIVE_SERVICE" || true
echo "--- Recent service log ---"
sudo journalctl -u "$LIVE_SERVICE" --since '10 minutes ago' --no-pager || true
echo "--- Recent HLS files ---"
find "$HLS_DIR" -maxdepth 2 -type f -mmin -10 -printf '%TY-%Tm-%Td %TH:%TM:%TS %s %p\n' 2>/dev/null | tail -80 || true
echo "--- Listening ports ---"
sudo ss -lntup || true
AVIDEO_LIVE_CHECK
```

This block only reads status and files. A container deployment may use Docker Compose logs instead of systemd, and some builds write their live-server log to a file.

## Common symptoms

**Admin can watch, visitors cannot:** check live access, user groups, pay-per-view, tokens and hook responses.

**Works inside the network only:** check public DNS, NAT/firewall, published ports and the URLs advertised to viewers.

**Works briefly then freezes:** monitor broadcaster bitrate, CPU, disk, segment creation, playlist length and clock/time synchronization.

**Delay is high:** HLS latency depends on fragment length and playlist/player buffering. Reducing fragments can increase CPU and request load; change gradually and test.

**OBS says connected, but AVideo still says offline:** check whether the live server calls AVideo's publish hook successfully and whether the stream key belongs to the expected account/event. A connected socket alone does not prove authorization completed.

**The stream works without the CDN but fails through it:** verify HLS caching rules, query-token handling, segment expiry, CORS, HTTPS, and origin access. Start with one known stream, then enable CDN delivery after origin playback is reliable.

## Common questions

### Does enabling the Live plugin install the live server?

No. The plugin connects AVideo to a separately configured live/RTMP/WebRTC service. See the [Live Plugin](Live-Plugin) and [WebRTC Plugin](WebRTC-plugin) for the applicable setup.

### How many viewers can my server support?

The answer depends mostly on outgoing bandwidth, stream bitrate, transcoding load, and delivery design. See the capacity examples in the [Live Plugin](Live-Plugin). [CDN](CDN-Plugin) can reduce the number of viewers served directly by one live origin.

### Can I record the live event?

Yes, when recording is configured. See [Record Live Stream](Record-Live-Stream) and [Send Recorded to Encoder](SendRecordedToEncoder-Plugin) to turn live events into reusable on-demand content.

### Why is the viewer delayed behind OBS?

HLS creates and buffers segments before playback. Fragment duration, playlist length, player buffering, transcoding, and CDN behavior all add delay. WebRTC can provide lower latency when its full connection path is configured.

When asking for help, include the deployment layout, broadcaster error, whether the stream appears in stats, whether HLS files are created, the first failed browser request and relevant sanitized logs. Never share stream keys or callback credentials.

Related guides: [Adaptive Bitrates on Livestream](Adaptive-Bitrates-on-Livestream), [Browser Console Diagnostics](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors), [Live Plugin](Live-Plugin), and [AVideo CDN](CDN-Plugin).
