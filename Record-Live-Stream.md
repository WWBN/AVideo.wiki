# Record a live stream

AVideo can save a live broadcast and turn it into a normal video. The live server records the stream to a file; when the live ends, the **SendRecordedToEncoder** plugin sends that file to the Encoder, which converts it like any upload.

SendRecordedToEncoder is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Before you start

- Ordinary live streaming works: [Live plugin](Live-Plugin).
- The Encoder works (upload a short test video first).
- The live server has enough free disk for the longest recording you expect.
- Simplest setup: the live server (NGINX) runs on the same machine as AVideo. A separate live server needs extra steps (see the end of this page).

## 1. Turn on the recorder in NGINX

**Advanced (server access needed).** The AVideo `nginx.conf` already contains a recorder, commented out. Back up and open the file:

```bash
sudo cp /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.before-recording
sudo nano /usr/local/nginx/conf/nginx.conf
```

Inside `application live`, remove the `#` from the `#recorder video { ... #}` block so it reads:

```nginx
recorder video {
    record all manual;
    record_path /var/www/tmp;
    record_notify on;
    record_max_size 20480M;
    record_suffix -%d-%b-%y-%T.flv;
}
```

- `manual` means NGINX records only when AVideo asks it to (through the [Control](Live-Plugin#control) module).
- Keep `record_path /var/www/tmp`: AVideo's helper files use this folder by default.
- Keep the `on_record_done` line in the same block: it tells AVideo that a recording is finished.

Make sure the folder exists and NGINX can write to it, then apply:

```bash
sudo mkdir -p /var/www/tmp
sudo chown www-data:www-data /var/www/tmp
sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp
```

## 2. Enable the plugin

1. Open **Admin Panel → Plugins**, find **SendRecordedToEncoder** and enable it. If the row shows **Install tables**, click it.
2. Click **Edit parameters** and choose **automaticRecord**:
   - **Save All Lives**: every live is recorded.
   - **All Users Can Record**: every broadcaster decides with the **Auto record this live** switch on the live page.
   - **Only Selected Users**: only users with the **Can Record Live** option can record (set it in the user's edit form, **Admin Panel → Contents → Users**).
3. In the Live plugin, **Save Live is the Default** sets the default of the **Auto record this live** switch.

## 3. Test

1. Start a short test live (at least one minute: files smaller than 1 MB are ignored).
2. On the live server, a file named `STREAM-KEY-DD-Mon-YY-HH:MM:SS.flv` appears in `/var/www/tmp` and grows.
3. Stop the live in OBS.
4. In AVideo, a new video titled "*live title* on *date*" appears with status **Encoding**, then becomes playable when the Encoder finishes.

Broadcasters can also use the **Start Record** and **Stop Record** buttons on the live page while live.

## Keep the chat in sync with the recording

Use SendRecordedToEncoder **13.7** and [Chat2 **26.0**](Chat2-Plugin#watch-the-chat-on-a-recording) with its table update installed. With local Chat2 enabled, the recorder saves the live session and timing for the resulting video. Keep FFprobe available on the Streamer so it can read the recording duration.

Open the finished video and check **Live chat replay**. Pause and seek to verify that the messages follow the player. **Approximate timing** indicates an estimated start, including DVR clips. A recording can finish encoding even if chat timing is unavailable. Copying chat into the comments is optional.

## Plugin options

| Option | Default | What it does |
| --- | --- | --- |
| **automaticRecord** | Save All Lives | Who records (see step 2). |
| **Encoder Format** (`encoderFormat`) | Use Global Default | Format of the converted recording: HLS, MP4, WebM or MP3. The default follows the [VideoHLS plugin](VideoHLS-Plugin). |
| **saveDVREnable** / **saveDVRLabel** | on / `Save Live Now` | Button that saves the part of the live still available in the DVR: at most the last 60 minutes with the AVideo `nginx.conf` (`hls_playlist_length 60m`). |
| **Enable save the moment** (`saveTheMomentEnable`) | on | Button that saves only the last few segments as a short clip. |
| **Save The moment Segments Count** | 6 | Clip length = segments × `hls_fragment`. With the AVideo `nginx.conf` (`hls_fragment 6s`), 6 segments ≈ 36 seconds. |
| **downloadTheMomentEnable** / **Download The moment Segments Count** | on / 6 | Same, but the viewer downloads the clip. |
| **Maximum saves per minute** (`maxSavesPerMinute`) | 3 | Limit for the two features above. `0` = no limit. |
| **convertChatIntoCommentsAfterLive** | off | Copies [Chat2](Chat2-Plugin) messages to the recorded video's comments. Adds a **Live Chat to Comments** button in the video manager. |
| **doNotDeleteRecordedIfItIsOnSameServer** | off | Keeps the original `.flv` in `/var/www/tmp` instead of moving it. |
| **maxRecorderTimeInMinutes** | 180 | Time limit for recordings started through `plugin/SendRecordedToEncoder/recordStart.json.php` (needs the [Scheduler plugin](Scheduler-Plugin)). |
| **Start Recorder Callback** (`startRecorderCallback`) | the plugin's own `callback.json.php` | Address asked before a recording starts through `recordStart.json.php`. It must answer `{"error":false,"msg":"..."}` to allow, or `{"error":true,"msg":"..."}` to refuse. |
| `webSiteRootURL` | empty | Site address used for the recording, and sent to the Encoder, instead of the address in your configuration. Leave it empty unless the Encoder must reach your site through another address; if you fill it, use the full address ending with `/`. |

Old `.flv` files are not deleted automatically when **doNotDeleteRecordedIfItIsOnSameServer** is on. Watch the free disk space of `/var/www/tmp`.

## Live server on another machine (advanced)

When NGINX runs on another server, the recording file is on that server, and AVideo must download it:

1. In the Live plugin, enable **Use Live Servers** and add the live server in **Edit Live Servers** ([Livestream server balance](Live-Plugin#livestream-server-balance)).
2. On the live server, publish `plugin/Live/standAloneFiles/getRecordedFile.php` with PHP. Next to it, copy `.env.example` to `.env` and set `RECORD_PATH=/var/www/tmp/` and a long random `SECRET_KEY`. Without `SECRET_KEY` the script refuses every request.
3. In **Edit Live Servers**, set **Get Remote File URL** to that script's address with the secret, for example `https://live.your-domain.com/getRecordedFile.php?secret=YOUR_SECRET`.
4. Set **Control URL** / **Control Server** so AVideo can start recordings on that server ([Control](Live-Plugin#control)).

## Problems

| Problem | What to check |
| --- | --- |
| First check: does a normal live play? | If OBS lives do not play, fix that first ([A live stream does not play](What-to-do-if-your-live-does-not-play)). Recording cannot work without it. |
| No `.flv` file is created | The `recorder video` block is active, `/var/www/tmp` is writable by `www-data`, the user may record and **Auto record this live** is on, and [Control](Live-Plugin#control) works (`/usr/local/nginx/logs/error.log`). With `manual`, a wrong `allow` IP in `location /control` stops every recording; `record all;` (without `manual`) makes NGINX record every live without Control. |
| The file exists but no video appears | The `on_record_done` callback did not reach AVideo, or the file is smaller than 1 MB. Search `videos/avideo.log` for `on_record_done`. |
| The video stays in **Encoding**, or no video arrives although the file was sent | Check the Encoder: it must be able to reach your site. A firewall or security tool (fail2ban, CrowdSec, Cloudflare rules) that blocks the Encoder's IP stops it. |
| The recording stops before the end of the live | The file reached `record_max_size`. The AVideo `nginx.conf` uses `20480M` (20 GB); older setups used `2048M`, which cuts long lives. Raise it and reload NGINX. |
| **Save Live Now** fails, or says the file is too small | `/HLS` and `/var/www/tmp` must belong to `www-data`; the user must still be signed in; update AVideo and the plugin. It saves only what is still in the DVR (last 60 minutes by default). |
| A rebroadcast or calendar live was not recorded | By design: [Rebroadcaster](Rebroadcaster-Plugin) and [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin) lives are never recorded. |
| Separate live server: video never arrives | **Get Remote File URL** is missing, wrong, or has no `?secret=`. |
| Disk full | Delete old files in `/var/www/tmp` and check `record_max_size`. |
