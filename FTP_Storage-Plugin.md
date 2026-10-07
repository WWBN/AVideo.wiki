# FTP Storage plugin

FTP_Storage sends your video files to another server by FTP (or FTP over SSL). Viewers then play the files from that server's web address. FTP_Storage is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

The remote server must do two things: accept the files by FTP, and serve the same folder on the web over HTTPS.

## What it stores

- MP4, WebM and MP3 files of new videos are sent when the Encoder delivers them. The local file is replaced by a tiny placeholder file that AVideo needs; do not delete it.
- HLS videos, images and thumbnails stay on your server.
- Videos that were already on your server stay there.
- When you delete a video in AVideo, its files are deleted from the FTP server too.

## Configure it

1. On the remote server, create an FTP account and a folder for the videos, and make that folder reachable over HTTPS (for example `https://files.your-domain.com/videos/`).
2. In AVideo, open **Admin Panel → Settings → S3, B2, FTP settings** (or **Plugins** → **FTP_Storage** → **Edit parameters**) and enable the plugin.
3. Replace **every** default value (the defaults are only examples):

| Setting | What to enter |
| --- | --- |
| `hostname` | The FTP server name or IP |
| `port` | The FTP port, usually `21` (the default `121` is only an example) |
| `username`, `password` | The FTP account |
| `path` | The folder where files are written after login, with `/` at both ends, for example `/videos/` |
| `endpoint` | The public HTTPS address of that same folder, ending with `/`, for example `https://files.your-domain.com/videos/` |
| `SSL` | Check if the server uses FTP over SSL (FTPS) |
| `passiveMode` | Passive FTP mode. Checked by default; the test tells you if it must change |

4. Click **Save changes**.

The video address is `endpoint` plus the file name, so `endpoint` must show exactly the files that FTP writes to `path`. If your site uses HTTPS, `endpoint` must also use HTTPS with a valid certificate, otherwise browsers block the video.

## Test

1. In **Plugins**, click **Test it** on the **FTP_Storage** row. It uploads a small test file. If it works only after changing a setting, it tells you, for example "you need to Uncheck your passiveMode option". At the end it shows a link to the test file: open it; you should see the test text.
2. Upload a short video, wait until it is encoded, and play it while signed out.

## Common problems

| Problem | What to check |
| --- | --- |
| "You MUST install the PHP FTP functions" | The PHP FTP extension is missing. It is included in the standard PHP packages on Ubuntu. |
| **Test it** cannot connect | Host, port, firewall, user and password, and the server's passive port range. |
| The test file uploads but its link does not open | `endpoint` does not point to the folder in `path`, or is missing the final `/`. |
| The video does not play on an HTTPS site | `endpoint` uses `http://` or an invalid certificate. |

FTP_Storage does not provide a CDN or a backup. Only one storage plugin should be enabled at a time; see [Storage options](Storage-Options).
