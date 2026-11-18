# AVideo Platform Error Management

When something fails, the exact error message is usually in a log. This page shows where to look first, then the server logs for advanced users.

## Start here (no server access needed)

1. **Read the AVideo log in the browser.** Sign in as administrator, open the **Main Menu** (☰ at the top left) and, in **Admin Menu**, select **Log file**. Errors are highlighted in red. Repeat the failing action, then reload the log and look at the newest lines.
2. **Run the Health Check.** Open **Admin Panel** > **Health Check**. It lists missing PHP extensions, Apache modules, programs (ffmpeg, exiftool, yt-dlp...), upload limits, and HTTPS problems, with a hint to fix each one.
3. **Check the browser.** For buttons or pages that fail without a message, see [Browser Console Diagnostics](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors) and [Check the AJAX Response](Check-Ajax-answer).

A blank page or **Internal Server Error** usually happens before AVideo can write its log: read the Apache log (below). Clicking **Update Now** on the **Update version** page empties `avideo.log`, so copy any error you need before applying a database update.

The **Log file** item can also be given to non-administrators with the [Permissions Plugin](Permissions-Plugin). It is not available when `$global['disableAdvancedConfigurations']` is set in `videos/configuration.php`.

## Log files on the server (advanced, server access needed)

| Log | Default location | What it contains |
| --- | --- | --- |
| AVideo (Streamer) | `/var/www/html/AVideo/videos/avideo.log` | AVideo messages and PHP errors of the site |
| Older AVideo logs | `/var/www/html/AVideo/videos/avideo.YYYY-MM-DD.log` | One file per day, kept for 30 days |
| Encoder | `/var/www/html/AVideo/Encoder/videos/avideo.log` | Encoder messages (the Encoder is a separate application and may be on another server or in another folder) |
| Apache (Ubuntu) | `/var/log/apache2/error.log` | Errors that happen before AVideo starts, for example a broken `.htaccess`, a missing PHP module, or a PHP syntax error |
| Live server (NGINX) | `/usr/local/nginx/logs/error.log` | Live server errors, when NGINX was installed in `/usr/local/nginx` |

The daily log rotation is done by the Scheduler, so it needs the Scheduler cron job (see [Email and scheduled tasks](Admin-Manual#email-and-scheduled-tasks)). To keep more or fewer days, set `$global['logRotationDays']` in `videos/configuration.php`.

To watch the AVideo log while you repeat the failing action, open a terminal on the server (SSH) and paste (replace the path if AVideo is in another folder):

```bash
sudo tail -n 200 -f /var/www/html/AVideo/videos/avideo.log
```

New lines appear as they are written. Press `Ctrl+C` to stop. To watch the AVideo and Encoder logs together:

```bash
sudo tail -n 200 -f /var/www/html/AVideo/videos/avideo.log /var/www/html/AVideo/Encoder/videos/avideo.log
```

For errors while installing, or when the site shows a blank page or "Internal Server Error", read the Apache log:

```bash
sudo tail -n 100 /var/log/apache2/error.log
```

**Docker installations** do not write these files: the logs go to the container output. From the folder with `docker-compose.yml`, run `docker compose logs -f avideo` (or the name of your service).

Before sharing log lines, remove passwords, database credentials, API keys, stream keys, cookies, e-mail addresses, and other personal data.

### Show PHP errors on the page (temporary)

If a page is blank and the logs show nothing useful, you can make PHP print errors on the page. Back up `videos/configuration.php`, then add this line to it:

```php
$global['debug'] = 1;
```

Reload the failing page and copy the error. **Remove the line right after**, because visitors would also see these errors. Never set `$global['printLogs']`: it prints log content, including request data, to visitors (Health Check warns when it is on). See [Configuration.php variables](<Configuration.php-variable-(-some-are-hidden-)>).

---

## Video Resolution Considerations

The Encoder never makes a video larger than its source. It creates only the selected resolutions whose height is not larger than the source video. A video that is 478 pixels high does not get a 480p version, even if it looks almost the same.

If none of the selected resolutions fits (for example, a 300-pixel-high video when only 480p and higher are selected), current Encoder versions still create one playable version. If your videos end up with the status **Broken Missing files** after encoding a small source, update the Encoder and also select low resolutions such as 240p and 360p. See [Understanding the Broken Missing Files Status](Understanding-the-Broken-Missing-Files-Status).

---

## Encoding Video Errors

If you are encountering problems while encoding, check both the Encoder and the AVideo (Streamer) logs. Encoding has two main stages:

1. **File submission**: the Streamer and the Encoder communicate when you send a file to the Encoder.
2. **File transfer**: after encoding, the Encoder sends the files back to the Streamer.

### 1. Check logs during file submission

Keep both logs open (see the `tail` command above), then submit a file for encoding. Look for errors at that moment. You can also open the Encoder's **Queue Log** tab to see the job status.

### 2. Preventing File Loss during Transfer Errors

When the Encoder option **Auto remove** is checked, the Encoder deletes the job and its files when the process is done. Uncheck it while you investigate transfer errors, so you can send the files again without encoding again.

#### Steps:

##### 1. In the Encoder, open the **Configurations** tab and uncheck **Auto remove** (in **Access & Queue Defaults**).
![image](https://github.com/user-attachments/assets/3068a619-b967-495c-9176-978227c4cbbd)

##### 2. Encode a new video.
##### 3. If the transfer fails, open the Encoder's **Queue Log** tab and use the buttons on that job:
- **Recheck** (failed or finished jobs): checks the converted files and sends them again without re-encoding.
- **Renew site access**: use it when the Encoder's sign-in to your site expired; it asks for that account's password, then continues the transfer.
- **Send Notify** (finished jobs): sends the files to the Streamer again.
![image](https://github.com/user-attachments/assets/be2182fa-bef7-4228-b910-9762ccf7eed1)

##### 4. Watch the Encoder and Streamer logs while the files are sent again, and look for errors at that moment.

### 3. Check logs after encoding is complete

After encoding, the files are transferred to the Streamer (and from there to the storage you use). Keep both logs open during this step and look for errors.

## If your video does not play

See [What to do if your video does not play](What-to-do-if-your-video-does-not-play).

## Live stream errors

See [What to do if your live does not play](What-to-do-if-your-live-does-not-play).

## Nginx RTMP Hooks and HTTPS Redirect Issue

If your live stream does not work correctly even though NGINX is running, the RTMP hooks may be failing. Read the full details in [Nginx RTMP Hooks and HTTPS Redirect Issue](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue).

### Summary

- The live server calls AVideo when a stream starts, stops, or is played (`on_publish`, `on_publish_done`, `on_play`, `on_record_done` in `nginx.conf`).
- These calls work only with **HTTP**, not HTTPS, and must **not be redirected**.
- If your site redirects HTTP to HTTPS for these URLs, AVideo never receives the stream events and live streaming does not work correctly.

### Recommended setup

If NGINX and AVideo are on the same server, point the hooks to `http://127.0.0.1/...` (or `http://localhost/...`) so there are no redirects, certificates, or DNS problems.

### How to identify the issue

Open the live server's stats page. If the stream appears there but AVideo does not show it as live, the hooks are most likely failing because of a redirect.

### Check if Nginx is Running

1. Find the stats page address in **Admin Panel** > **Miscellaneous** > **Plugins** > **Live** > **Edit parameters**, option **Stats Page URL** (usually `https://your-domain.com:8443/stat` or `http://your-domain.com:8080/stat`).
2. Open it in your browser. If the page shows the RTMP statistics, NGINX is running. A **403 Forbidden** also means NGINX is running: the stats page was limited to your servers.

If it does not open:

1. Restart NGINX: see [How to Restart Nginx](How-to-Restart-Nginx).
2. Review the live server installation: see [Set up my own Stream Server](Set-up-my-own-Stream-Server).

## JavaScript Errors

If buttons or interactive parts of a page do not work, the cause may be a JavaScript error or a failed request:

- [Using Your Browser Console to Diagnose JavaScript Errors](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors)
- [Check the AJAX Response](Check-Ajax-answer)
