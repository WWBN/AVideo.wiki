# Adaptive bitrates on livestream

In adaptive mode, the live server turns each broadcast into three qualities. Each viewer's player picks the quality that fits its connection, so viewers on slow networks keep watching instead of buffering.

The cost is CPU: the live server re-encodes every live stream into all qualities at the same time, for the whole broadcast. It applies to every live on that server, not to one channel. Test it with your real number of simultaneous broadcasters.

Use it when viewers on slow connections buffer although the broadcaster already sends a reasonable stream (720p, 30 FPS, about 2,500 Kbps). If the broadcaster sends too much, fix that first: see [Viewers say the live buffers](What-to-do-if-your-live-does-not-play#viewers-say-the-live-buffers-or-keeps-loading). More context: [Live plugin, adaptive mode](Live-Plugin#more-simultaneous-connected-users-adaptive-mode).

Get a normal single-quality live working first: [Set up your own live server](Set-up-my-own-Stream-Server).

## Advanced (server access needed)

These steps use the AVideo `nginx.conf` from [Set up your own live server](Set-up-my-own-Stream-Server). The live server needs FFmpeg (`sudo apt-get install -y ffmpeg`).

### 1. Back up and open the configuration

```bash
sudo cp /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.before-adaptive
sudo nano /usr/local/nginx/conf/nginx.conf
```

### 2. Turn on the FFmpeg line

Inside `application live` there are two commented examples that start with `#exec ffmpeg`. Use **only one**. The second one (480p, 720p and 1080p) is recommended. Remove the `#` at the start of each of its five lines, so it looks like this:

```nginx
exec ffmpeg -re -analyzeduration 10M -probesize 10M -i rtmp://localhost/live/$name
 -thread_queue_size 512 -filter_complex "[0:v]split=3[v1][v2][v3];[v1]scale=-2:480[v480];[v2]scale=-2:720[v720];[v3]scale=-2:1080[v1080]"
 -map "[v480]"  -map 0:a:0? -c:v libx264 -preset ultrafast -profile:v baseline -level 3.0 -r 30 -g 120 -keyint_min 120 -crf 27 -maxrate  900k -bufsize 1800k -c:a aac -b:a  96k -ar 32000 -ac 1 -f flv rtmp://localhost/adaptive/${name}_low
 -map "[v720]"  -map 0:a:0? -c:v libx264 -preset ultrafast -profile:v baseline -level 3.0 -r 30 -g 120 -keyint_min 120 -crf 23 -maxrate 2000k -bufsize 4000k -c:a aac -b:a 128k -ar 32000 -ac 2 -f flv rtmp://localhost/adaptive/${name}_mid
 -map "[v1080]" -map 0:a:0? -c:v libx264 -preset ultrafast -profile:v baseline -level 3.0 -r 30 -g 120 -keyint_min 120 -crf 20 -maxrate 4500k -bufsize 9000k -c:a aac -b:a 160k -ar 48000 -ac 2 -f flv rtmp://localhost/adaptive/${name}_hi 2>>/var/www/tmp/ffmpeg_nginx.log;
```

Leave the other `exec ffmpeg ... rtmp://localhost/audio/${name};` line as it is (it feeds the audio-only button).

### 3. Turn on the adaptive application

Below `application live`, remove the `#` from the whole `#application adaptive { ... #}` block, then make two changes:

- It contains two `_hi` lines: keep only **one** of them active. With the 1080p example above, keep `hls_variant _hi  BANDWIDTH=4000000;` and leave the `2500000` line commented.
- Add `hls_cleanup off;` below `hls_path /HLS/live;`. Both applications write to `/HLS/live`, and current NGINX versions refuse to start (`the same path name "/HLS/live" used in ...`) when both clean the same folder. The `live` application still cleans old files for both.

The result:

```nginx
application adaptive {
    live on;
    hls on;
    hls_path /HLS/live;
    hls_cleanup off;
    hls_nested on;
    hls_playlist_length 60m;
    hls_fragment 6s;
    allow play all;
    allow publish 127.0.0.1;
    deny publish all;

    hls_keys on;
    hls_fragments_per_key 20;
    hls_variant _low BANDWIDTH=800000;
    hls_variant _mid BANDWIDTH=1500000;
    hls_variant _hi  BANDWIDTH=4000000;
}
```

### 4. Test and apply

```bash
sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp
```

You must see `test is successful`. If you start NGINX another way, restart it with `sudo /usr/local/nginx/sbin/nginx -s reload`.

## Turn on adaptive mode in AVideo

1. Open **Admin Panel → Plugins**, **Live** row, **Edit parameters**.
2. Tick **Show Advanced Options** and enable **Adaptive mode**.
3. If you use several live servers ([Livestream server balance](Live-Plugin#livestream-server-balance)), set **UseAadaptiveMode** on each server in **Edit Live Servers** instead.

The player then loads `https://your-domain:8443/live/STREAM-KEY.m3u8` (a list of the three qualities) instead of `.../live/STREAM-KEY/index.m3u8`.

## Check that it works

1. Start a test broadcast with OBS. Send at least 1080p, or the highest quality is only an upscale.
2. On the live server, `ls /HLS/live` should show folders ending in `_low`, `_mid` and `_hi` next to your key.
3. Open the live on the site and use the quality menu of the player.

## Problems

| Problem | What to check |
| --- | --- |
| `nginx -t` fails with `the same path name "/HLS/live"` | Add `hls_cleanup off;` inside `application adaptive` (step 3). |
| `nginx -t` fails with another error | A `#` is still in the middle of the `exec ffmpeg` block, or both `_hi` lines are active. Restore the backup and try again. |
| Live plays, but no quality menu | **Adaptive mode** is off, or no `_low`/`_mid`/`_hi` folders appear (FFmpeg did not start). |
| No `_low`/`_mid`/`_hi` folders | Read `/var/www/tmp/ffmpeg_nginx.log`. FFmpeg must be installed and `/var/www/tmp` must be writable by `www-data`. |
| On some devices one quality jumps back or plays an old part of the live | Use the FFmpeg line exactly as above: `-r 30` gives every quality the same frame rate. Reload NGINX, then reload the player page. |
| Stream stutters or the server is slow | The CPU cannot encode all qualities. Use fewer simultaneous broadcasts, a stronger server, or turn adaptive mode off. |
