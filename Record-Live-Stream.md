# Recording a live stream and sending it to the Encoder

The **SendRecordedToEncoder** plugin can save a live broadcast and submit the recording to the Encoder. Recording requires additional disk space and correct coordination between AVideo, the live server and the Encoder.

| Business benefit | What it means |
| --- | --- |
| Replay value | One live event becomes content viewers can watch again |
| More ways to earn | Sell the live event, the recording, or a membership that includes both |
| Automatic processing | Send the result to the Encoder for the formats you offer |
| Remote archive option | Compare [CDN Storage](CDN-Storage) when local disk becomes a limit |

## Before enabling recording

- Update and back up AVideo, Encoder and the live-server configuration.
- Confirm ordinary live streaming works first.
- Confirm the `SendRecordedToEncoder` plugin exists and is enabled.
- Estimate storage for the maximum simultaneous recordings and duration.
- Decide who may record and how long recordings may run.
- Confirm the Encoder can reach AVideo and can retrieve the recorded file.

When the Streamer and live server are separate, the recording path is local to the live server. You must provide a secure way for the plugin/Encoder to retrieve it; a path that exists only on another machine will not work.

Older installations referred to the retrieval helper as `getRecordedFile.php`. Do not expose that file or the recording directory without the authentication expected by your installed plugin version. The simplest supported arrangement is to keep the Streamer and NGINX live server on the same server, as stated for the current SendRecordedToEncoder product; use a separated design only when you have deliberately configured and tested secure retrieval.

## Recording directory

Create a dedicated directory matching `record_path`. Grant write access to the account running NGINX RTMP and read access only to the service that retrieves recordings. Do not use `chmod 777`, and do not place recordings inside a publicly browsable directory unless access is explicitly protected.

## NGINX RTMP example

Exact placement depends on your existing RTMP configuration. Add a recorder inside the correct `application` block and keep the existing AVideo hooks:

```nginx
recorder video {
    record all manual;
    record_path /var/lib/avideo-recordings;
    record_notify on;
    record_max_size 2048M;
    record_suffix -%Y-%m-%d-%H-%M-%S.flv;
}
```

### DVR timing example

These two NGINX RTMP values make about 60 minutes available for DVR and create five-second HLS segments:

| Setting | Example value | Plain-language result |
| --- | --- | --- |
| `hls_playlist_length` | `60m` | Keeps approximately 60 minutes in the live DVR window |
| `hls_fragment` | `5s` | Creates a new HLS segment about every five seconds |

Shorter segments can reduce delay but create more files and server work. Confirm that the live server has enough temporary disk space for every simultaneous stream.

The live application also needs the correct `on_publish`, `on_publish_done`, `on_play` and `on_record_done` URLs for your installation. Do not copy a complete `rtmp` block over a working server: merge only the required directives and preserve access-control, HLS and multi-site settings.

## Create, edit, validate, and reload in one block

For a normal Debian/Ubuntu package installation, copy the following block once. It asks for the NGINX service account and active configuration file, creates the recording directory, makes a dated backup, opens the configuration, validates it, and reloads only when validation succeeds. While the editor is open, add the `recorder video` block shown above inside the correct live `application` block.

```bash
set -e

read -r -p "NGINX service account [www-data]: " NGINX_USER
NGINX_USER="${NGINX_USER:-www-data}"
read -r -p "Active NGINX configuration file [/etc/nginx/nginx.conf]: " NGINX_CONFIG
NGINX_CONFIG="${NGINX_CONFIG:-/etc/nginx/nginx.conf}"
NGINX_CONFIG="$(readlink -f -- "$NGINX_CONFIG")"

if ! id "$NGINX_USER" >/dev/null 2>&1 || [ ! -f "$NGINX_CONFIG" ]; then
  echo "Stop: the service account or configuration file does not exist." >&2
  exit 1
fi

sudo install -d -o "$NGINX_USER" -g "$NGINX_USER" -m 0750 /var/lib/avideo-recordings
sudo cp -a -- "$NGINX_CONFIG" "${NGINX_CONFIG}.before-recording-$(date +%Y%m%d-%H%M%S)"
sudo nano "$NGINX_CONFIG"
sudo nginx -t
sudo systemctl reload nginx
```

Paths and service commands differ when NGINX was compiled manually or runs in Docker.

## Plugin options

Open **Plugins → SendRecordedToEncoder → Edit parameters**. Important options include:

- `automaticRecord`: save all lives, allow all users to request recording, or restrict recording to selected users.
- `saveDVREnable`: allow saving the available DVR window.
- `saveTheMomentEnable` and its segment count: save the most recent HLS segments.
- `downloadTheMomentEnable` and its segment count: allow downloading the most recent segments.
- `maxSavesPerMinute`: rate-limit save/download actions; `0` removes this plugin limit and should be used cautiously.
- `convertChatIntoCommentsAfterLive`: copy Chat2 messages to comments after the recorded video exists; requires Chat2.
- `startRecorderCallback`: optional service that approves or denies a recording and may return limits/credentials.

| Option | Plain-language purpose |
| --- | --- |
| `automaticRecord` | Choose whether every live is saved, all users may request recording, or only selected users may record |
| `saveDVREnable` | Allows saving the available DVR window |
| `saveDVRLabel` | Changes the label shown for the DVR save action |
| `saveDVROnDVRTitle` | Changes the title shown when DVR saving is available |
| `saveTheMomentEnable` | Lets an authorized user save the latest HLS segments as a moment |
| `saveTheMomentSegmentsCount` | Sets how many recent segments are included in the saved moment |
| `downloadTheMomentEnable` | Lets an authorized user download the latest segment window |
| `downloadTheMomentSegmentsCount` | Sets how many recent segments are included in that download |
| `maxSavesPerMinute` | Limits moment saves/downloads per user per minute; `0` removes this plugin limit and should be used cautiously |
| `convertChatIntoCommentsAfterLive` | Copies supported Chat2 messages to comments after the recording becomes a video |
| `startRecorderCallback` | Lets an external service approve/deny recording and return supported limits or credentials |

### Moment-duration examples

Approximate moment length is `hls_fragment × segment count`.

| HLS fragment | Segment count | Approximate saved moment |
| ---: | ---: | ---: |
| 4 seconds | 6 | 24 seconds |
| 5 seconds | 4 | 20 seconds |
| 5 seconds | 12 | 60 seconds |

The result can start or end on HLS/keyframe boundaries, so it may not be exact to the millisecond.

Treat callback usernames and passwords as secrets. Documentation and test responses must use placeholders such as `ENCODER_USER` and `STRONG_SECRET`, never real credentials.

### Chat-to-comments behavior

When `convertChatIntoCommentsAfterLive` is enabled and [Chat2](Chat2-Plugin) is active, AVideo waits for the live to end and the recorded video to exist. It then copies supported messages from that live session into the recorded video's comments.

- Conversion happens after the recording is created, not while the event is live.
- Original chat messages remain; comments are copies.
- Converted comments are linked to their source message to avoid normal duplicate conversion.
- The video manager may show **Live Chat to Comments** for a manual conversion on a recorded live video.

### Recorder callback response

The URL in `startRecorderCallback` decides whether a recording may start. It returns JSON. Use placeholders in documentation and logs:

```json
{"error": true, "msg": "Recording is not allowed for this request"}
```

An approved response may also return a recording limit in seconds and temporary retrieval credentials:

```json
{"error": false, "msg": "Approved", "recordLimit": 3600, "username": "ENCODER_USER", "password": "STRONG_SECRET"}
```

In this example, `3600` means a one-hour limit. Send callback responses only over trusted HTTPS, restrict who can call the endpoint, and never reuse an administrator password.

## Start and verify a recording

Use the normal recording control shown to an authorized owner/administrator. The manual request follows this pattern:

```text
https://YOUR_SITE/plugin/SendRecordedToEncoder/recordStart.json.php?key=YOUR_LIVE_KEY
```

Replace `YOUR_SITE` and `YOUR_LIVE_KEY` with values from your installation. The internal endpoint is `plugin/SendRecordedToEncoder/recordStart.json.php`. A signed-in administrator or the live-video owner can normally start the recording. A third-party integration may also need validation through `startRecorderCallback`.

Treat the complete URL as private because it contains the live key. Do not publish it in documentation, chat, screenshots, browser recordings, or support tickets.

After a short test broadcast:

1. Confirm the live server creates the recording file.
2. End the broadcast normally.
3. Confirm the `on_record_done` hook reaches AVideo.
4. Confirm a job appears in the Encoder and completes.
5. Play the result and verify audio, video, title/privacy and cleanup behavior.

## Common problems

**No file is created:** check `record_path`, free space, service-account permissions and the NGINX error log.

**The file exists but no Encoder job appears:** test the `on_record_done` callback from the live server and inspect AVideo's log.

**The Encoder cannot retrieve the file:** check routing between servers, retrieval URL/authentication and file read permissions. Do not expose the entire recording directory publicly.

**The recording stops early:** inspect `record_max_size`, callback limits, available storage and service restarts.

**Save the Moment has the wrong duration:** approximate duration is `hls_fragment × segment count`; actual boundaries depend on HLS segments/keyframes.

When requesting help, include deployment layout, relevant redacted NGINX block, plugin mode, file path/owner, and recent NGINX, AVideo and Encoder errors. Never share stream keys or callback credentials.
