# Installing yt-dlp for URL imports

The Encoder uses `yt-dlp` when you paste a link in its **Import Video** tab (YouTube, Vimeo, Dailymotion and many other sites). It is not needed for normal file uploads. Only import media you are allowed to copy, and follow the source site's terms.

Install it on the **Encoder** server. The Encoder looks for it at **`/usr/local/bin/yt-dlp`**. The Ubuntu package (`apt install yt-dlp`) installs an old version in `/usr/bin`, which the Encoder does not use.

## Additional desktop option: Local Encoder

For single-video imports, try [Local Encoder](Local-Encoder). Its ready-to-use downloads include yt-dlp, FFmpeg and Deno, and it downloads through your own connection, which helps when YouTube blocks a hosting server's IP address. Keep its installed copy updated. **Your site still needs the Web Encoder**; the instructions below are for the Web Encoder's **Import Video** tab and server-side import jobs.

## Install

**Advanced (server access needed).** Open a terminal on the Encoder server (SSH) and paste:

```bash
sudo curl -L https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp -o /usr/local/bin/yt-dlp
sudo chmod a+rx /usr/local/bin/yt-dlp
sudo -u www-data /usr/local/bin/yt-dlp --version
```

This downloads the official release. The last line runs it as the web server user, like the Encoder does; it must print a version such as `2026.08.19`. It needs `python3`, which Ubuntu Server already has.

## YouTube: install Deno

YouTube needs a JavaScript runtime. yt-dlp uses **Deno** automatically. Paste:

```bash
curl -fsSL "https://github.com/denoland/deno/releases/latest/download/deno-$(uname -m)-unknown-linux-gnu.zip" -o /tmp/deno.zip
sudo unzip -o /tmp/deno.zip -d /usr/local/bin
sudo chmod a+rx /usr/local/bin/deno
sudo -u www-data /usr/local/bin/deno --version
```

It works on normal (x86_64) and ARM servers. If `unzip` is missing, run `sudo apt install -y unzip` first.

Node.js 20 or newer also works, and the Encoder uses it if Deno is missing. The `nodejs` package of Ubuntu 26.04 is new enough; the one of Ubuntu 24.04 (version 18) is too old.

To test everything, paste (it only reads the title of a public YouTube video):

```bash
sudo -u www-data /usr/local/bin/yt-dlp --simulate --print title "https://www.youtube.com/watch?v=jNQXAC9IVRw"
```

It must print `Me at the zoo`.

## Sites that need "impersonation" (for example Dailymotion)

If an import fails with a message about `curl_cffi` or "impersonate targets", replace yt-dlp with the standalone build, which includes that support:

```bash
sudo curl -L https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp_linux -o /usr/local/bin/yt-dlp
sudo chmod a+rx /usr/local/bin/yt-dlp
/usr/local/bin/yt-dlp --list-impersonate-targets
```

On ARM servers use `yt-dlp_linux_aarch64` instead of `yt-dlp_linux`. The list must show targets with `curl_cffi` as source, not marked `(unavailable)`.

## Update

Sites change often, and an old yt-dlp is the most common reason imports stop working. Update it with:

```bash
sudo /usr/local/bin/yt-dlp -U
```

Optional: update it automatically every day at 04:30:

```bash
echo '30 4 * * * root /usr/local/bin/yt-dlp -U > /dev/null 2>&1' | sudo tee /etc/cron.d/yt-dlp-update
```

To stop the automatic update: `sudo rm /etc/cron.d/yt-dlp-update`.

## Common problems

| Problem | What to do |
| --- | --- |
| The Encoder uses an old version | Check `ls -l /usr/local/bin/yt-dlp`. If the file is missing, install it as shown above; a copy in `/usr/bin` is not used. |
| It works in SSH but not in the Encoder | Run the test above with `sudo -u www-data`. Check the Encoder log: `/var/www/html/AVideo/Encoder/videos/avideo.log`. |
| **ERROR: JavaScript runtime required for YouTube**, or many formats are missing | Install Deno (above). |
| "Sign in to confirm you're not a bot" | YouTube is blocking the server's IP address; updating the AVideo Encoder alone does not fix it. Update yt-dlp and try again later. If it keeps failing, import the video with [Local Encoder](Local-Encoder), which downloads through your own connection, or use a cookies file (below). |
| Rumble, BitChute, Odysee or another site fails | Update yt-dlp, then run the test above with that video's link. If it fails in SSH too, that site is refusing the server or changed; try again later or use [Local Encoder](Local-Encoder). |
| Age-restricted, private or members-only videos | They need a signed-in account (see below). |
| Error mentions `curl_cffi` or impersonation | Use the standalone build (above). |
| Other errors | See [URL import errors](youtube-dl-failed-to-extract-signature). |

**Using a signed-in account (cookies).** If a cookies file exists at `/var/www/.config/yt-dlp/cookies.txt` (or at the path set in `$global['yt-dlp-cookies']` in the Encoder's `videos/configuration.php`), the Encoder gives it to yt-dlp. YouTube can block an account used this way. The file gives full access to that account: use an account created only for this, make the file readable only by `www-data`, and never send it to anyone.

**Different path.** To use another yt-dlp file, add this line to the Encoder's `videos/configuration.php`, before the `require_once` line (replace the path):

```php
$global['youtube-dl'] = '/path/to/yt-dlp';
```
