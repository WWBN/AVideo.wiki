# Live plugin

The **Live** plugin lets your users broadcast live video with OBS, a mobile app or a webcam, and lets viewers watch it on your site. It is free and included in AVideo.

The plugin does not stream video by itself. It needs a **live server** (NGINX with the RTMP module) that receives the stream and creates the HLS files the player loads. Get one simple live stream working first, then add recording, adaptive quality, payments or restreaming one at a time.

## Before you start

1. Install the live server: [Set up your own live server](Set-up-my-own-Stream-Server). With Docker it is already included.
2. Use HTTPS on your site. Then the player URL must also be HTTPS (port `8443` by default).
3. Give live permission to the users who will broadcast: **Admin Panel → Contents → Users**, edit the user, enable **Can Stream Videos**.
4. Read [How to start a live stream](How-to-make-a-live-stream).

Other RTMP/HLS servers (Wowza and others) are not controlled by this plugin. To show a stream from an outside HLS server, use the [LiveLinks plugin](LiveLinks-Plugin).

## Where to change the settings

Open **Admin Panel → Plugins**, find **Live** and click **Edit parameters**. Many settings below are hidden until you tick **Show Advanced Options** at the top of that window. The same options are also listed, by field name, on **Admin Panel → Contents → Live Stuff**.

If the live server is on the same machine as AVideo, the default values are usually right.

| Setting (field name) | Default | What it does |
| --- | --- | --- |
| **RTMP Server URL** (`server`) | `rtmp://your-domain/live` | Address OBS sends the stream to. |
| **Player URL** (`playerServer`) | `https://your-domain:8443/live` (`http://...:8080/live` on HTTP sites) | Address the player uses to load the HLS files. Must be HTTPS if your site is HTTPS. |
| **Stats Page URL** (`stats`) | `https://your-domain:8443/stat` | NGINX statistics page; AVideo reads it to know who is live. |
| **RTMP Callback Secret** (`callbackSecret`) | empty | Needed only when NGINX runs on another server. See [Set up your own live server](Set-up-my-own-Stream-Server). |
| **HLS Path URL** (`hls_path`) | `/HLS/live` | Folder AVideo cleans when a live is stopped. |
| **Disable DVR** (`disableDVR`) | off | Turns off rewinding a live. The DVR length is `hls_playlist_length` in `nginx.conf` (60 minutes in the AVideo file). |
| **Save Live is the Default** (`saveLiveIsTheDefault`) | on | Default value of the **Auto record this live** switch on the live page. Recording must be set up: [Record Live Stream](Record-Live-Stream). |
| **Allow Multiple Lives Per User** (`allowMultipleLivesPerUser`) | on | Lets a user run several lives at the same time. Each one can have its own title: [Several lives at the same time](How-to-make-a-live-stream#several-lives-at-the-same-time). |
| **Button Title** (`button_title`) | `LIVE` | Text of the top menu button that opens the live page. |
| **Live Protection** (`protectLive`) | off | See [Protect your live stream](#protect-your-live-stream). |
| **Adaptive mode** (`useAadaptiveMode`) | off | See [More simultaneous connected users (adaptive mode)](#more-simultaneous-connected-users-adaptive-mode). |
| **Use Live Servers** (`useLiveServers`) | off | See [Livestream server balance](#livestream-server-balance). |
| **Disable Restream** (`disableRestream`) | off | See [Restream](#restream). |
| **Automatically end offline live sessions every hour** (`autoFishLiveEveryHour`) | off | Marks a live as finished if its playlist can no longer be loaded. |

The plugin row in **Admin Panel → Plugins** also has these buttons: **Edit Live Servers**, **Mark all as finished**, **Delete History** and **Test Stats** (checks the Stats Page URL). For the default Docker server, **Test Stats** checks the internal NGINX address used by the site.

Use your own configured live server or the **Edit Live Servers** list. The former public server option is gone. If you used it, check the RTMP, player, stats and control addresses before going live. For remote recordings, check **Get Remote File URL** on the server that receives the stream.

## Optional features

| Feature | Plugin | Guide |
| --- | --- | --- |
| Sell tickets to a live | PayPerViewLive (paid) | [PayPerView Live](PayPerView-Live-Plugin) |
| Send the live to YouTube, Facebook, Twitch... | Live (included) | [Restream](Restream) |
| Save the live as a video | SendRecordedToEncoder (paid) | [Record Live Stream](Record-Live-Stream) |
| Several qualities for slow connections | Live (included) | [Adaptive Bitrates](Adaptive-Bitrates-on-Livestream) |
| Broadcast a video as if it were live | Rebroadcaster (paid) | [Rebroadcaster](Rebroadcaster-Plugin) |
| Play playlists live on a calendar | VideoPlaylistScheduler (paid) | [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin) |
| Go live from the browser webcam | WebRTC (included) | [WebRTC plugin](WebRTC-plugin) |
| Show how many people are watching | LiveUsers (paid) | [LiveUsers](LiveUsers-Plugin) |

Paid plugins are available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Restream

Restream sends your live to other platforms (YouTube, Facebook, Twitch or any RTMP address) at the same time. Each user adds the destinations on the live page, tab **Restream**. The restream starts automatically when the broadcast starts.

Admins control it with **Disable Restream**, **Who can Restream** (all users or selected user groups) and **Restream Output Resolution** (default 720p, or **Passthrough** to send the original without re-encoding). Full guide: [Restream](Restream).

If a platform rejects the stream, drops it or shows only audio: first check that the live plays with video on your own site, then set **Restream Output Resolution** to 720p instead of **Passthrough** (the platform then gets H.264 video and AAC audio with its own settings), and read the log in [Restream problems](Restream#problems).

## Livestream server balance

Use this when you have more than one live server.

1. In **Edit parameters**, tick **Show Advanced Options** and enable **Use Live Servers**.
2. In the plugin list, click **Edit Live Servers**.
3. Add one entry per live server: **Name**, **Rtmp Server**, **Player Server**, **Stats Url**, **Get Remote File URL** (for recordings on a separate server), **Restreamer URL**, **Control URL**, **Status**, and the options **DisableDVR**, **DisableGifThumbs**, **UseAadaptiveMode**, **ProtectLive**.
4. Each live server must be installed like the first one, with its callbacks pointing to AVideo and the **RTMP Callback Secret** in the callback URLs.

When this is enabled, the broadcaster's live page shows one tab per active server, and the broadcaster chooses which server to stream to (each server has its own RTMP address). AVideo does not move a running stream between servers. The plugin list shows a **Test Server** button for each server.

## Control

AVideo uses the NGINX RTMP **control** module for the live buttons **Start Record**, **Stop Record** and **Disconnect Livestream**, and to start automatic recordings. The AVideo `nginx.conf` already has it:

```nginx
location /control {
    allow 127.0.0.1;
    deny all;
    rtmp_control all;
}
```

Two settings use it (both under **Show Advanced Options**):

- **Control URL** (`controlURL`) defaults to `https://your-site/plugin/Live/standAloneFiles/control.json.php`. Keep this address accessible so the site can check recording status. Docker sends start, stop and disconnect commands directly to its bundled live server. In **Edit Live Servers**, enter a different **Control URL** only for a live server on another machine.
- **Control Server** (`controlServer`), default `http://localhost:8080/`: where that script sends the command.

If NGINX runs on another server, set **Control Server** to `http://LIVE-SERVER-IP:8080/` and add the AVideo server IP to `location /control` (`allow 203.0.113.10;` above `deny all;`). Never remove `deny all;`: anyone who can open `/control` can stop your streams.

Admins can hide the control buttons from regular users with the options **Show Record Start Button Only to Admin**, **Show Record Stop Button Only to Admin**, **Show Drop Publisher Button Only to Admin**, **Show Drop Publisher and Reset Key Button Only to Admin** and **Show Save DVR Button Only to Admin**.

## More simultaneous connected users (adaptive mode)

With one quality, a viewer with a slow connection must download the full bitrate or the video stops. In adaptive mode, the live server creates several qualities (for example 480p, 720p and 1080p) and each player picks the one its connection can handle. This helps more viewers watch smoothly, and lowers the traffic of viewers on small screens or slow networks.

The cost is CPU: the live server re-encodes every stream into each quality at the same time. Test with your real number of simultaneous broadcasters before using it in production.

To enable it, change `nginx.conf` and turn on **Adaptive mode**: [Adaptive Bitrates on Livestream](Adaptive-Bitrates-on-Livestream).

## Protect your live stream

- **Live Protection** (`protectLive`): the player gets the playlist through AVideo (`plugin/Live/m3u8.php`) instead of directly from the live server. Apps that need the direct `.m3u8` address stop working while this is on. Embeds from your site keep working.
- **HLS encryption**: the AVideo `nginx.conf` has `hls_keys on;`, so live segments are encrypted with a key served by the live server.
- **Key check (optional)**: inside `location ~ \.key$` the AVideo `nginx.conf` has the line `# auth_request /auth_key_check;`, commented out by default. When it is enabled, NGINX asks AVideo (`plugin/Live/authorizeKeyAccess.php`) before giving the key, using the rules of the [VideoHLS plugin](VideoHLS-Plugin#download-protection). NGINX must be compiled with `--with-http_auth_request_module` (the build in [Set up your own live server](Set-up-my-own-Stream-Server) includes it). Test playback on computers and phones after enabling it.

None of this is DRM. Nothing can stop someone from recording the screen.

## Usage

- Broadcast with OBS, a mobile app or the browser webcam: [How to start a live stream](How-to-make-a-live-stream).
- Save lives as videos: [Record Live Stream](Record-Live-Stream).
- Troubleshooting: [A live stream does not play](What-to-do-if-your-live-does-not-play).

## Bandwidth Estimates

Your server's upload bandwidth limits how many people can watch at once:

```text
required upload (Mbps) = viewers × bitrate per viewer (Mbps)
```

Use the bitrate you really send (OBS bitrate), not the resolution name. Do not plan to use 100% of the port.

| Video quality | Bitrate per viewer | Viewers on 100 Mbps | Viewers on 1 Gbps |
| --- | ---: | ---: | ---: |
| 1080p | 5 Mbps | about 20 | about 200 |
| 720p | 2.5 Mbps | about 40 | about 400 |
| 480p | 1 Mbps | about 100 | about 1,000 |
| 360p | 0.5 Mbps | about 200 | about 2,000 |
| 240p | 0.3 Mbps | about 330 | about 3,300 |

For bigger audiences, a [CDN](CDN-Plugin) serves the viewers instead of your server. Test with a real load before an important event.

## Common questions

**OBS connects but the video never appears.** Check the stream key, the `on_publish` callback, that new files appear in `/HLS/live`, and the Player URL. See [A live stream does not play](What-to-do-if-your-live-does-not-play).

**One quality works and another does not (adaptive mode).** Check the live server CPU and the FFmpeg line in `nginx.conf`.

**The LIVE button is missing.** The user needs **Can Stream Videos**, and the option **Hide Top Live Settings Button** must be off.

**Viewers say the live buffers.** Usually the broadcaster sends too much: check the stream's resolution, bitrate and frame rate on the Stats page and use 720p, 30 FPS, about 2,500 Kbps. More in [A live stream does not play](What-to-do-if-your-live-does-not-play#viewers-say-the-live-buffers-or-keeps-loading).

**The live thumbnail shows only the Online/Offline image.** Live thumbnails are captured by your Encoder about every 5 minutes. The Encoder must be online and able to open the live. To always use the static image instead, turn on **Disable Live thumbnails**.

**The viewer count stays at 0.** The count and the live chat use the [Socket plugin](Socket-Plugin): check that its server runs and browsers can connect.
