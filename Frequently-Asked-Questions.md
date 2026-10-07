# Frequently Asked Questions

Short answers to the questions AVideo users and administrators ask most often. Follow the linked guide when you need detailed steps.

| I need help with... | Go to |
| --- | --- |
| First setup | [Getting started](#getting-started) |
| Upload or Encoder | [Uploading and encoding](#uploading-and-encoding) |
| Playback or privacy | [Playback](#playback) and [users, privacy, and permissions](#users-privacy-and-permissions) |
| Live streaming | [Live streaming](#live-streaming) |
| Storage and growth | [Storage options](Storage-Options) and [backups](How-to-make-a-backup) |
| Plugins and business features | [Plugins and design](#plugins-and-design) and [monetization](How-To-Make-Money-on-AVideo-Platform) |

## Getting started

### Is AVideo a hosted service or software I install?

AVideo is self-hosted software. You normally need a Linux web server, a database, storage, HTTPS, and an Encoder. If another company hosts it for you, ask that provider which server tasks they manage.

See [Hardware Requirements](AVideo-Platform-Hardware-Requirements) and the [Quick Start Guide](Quick-Start-Guide).

### What is the difference between AVideo, the Streamer, and the Encoder?

The **AVideo Platform**, sometimes called the **Streamer**, is the website where users manage and watch content. The **Encoder** processes uploaded files and sends the finished versions to the platform. They may be installed on the same server or on separate servers.

See the [Glossary](Glossary-of-Terms) and [About Video Upload](About-Video-Upload).

### Which installation guide should I use?

For a new server, use the [Ubuntu 24.x guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Pages for Ubuntu 16, Ubuntu 18, Debian 9, and other end-of-life systems are historical references for existing legacy installations, not recommendations for new servers.

### Can I use shared hosting or Windows?

Shared hosting often blocks the long-running processes, command-line tools, file sizes, and CPU usage required for video encoding and live streaming. AVideo is designed for Linux servers. Docker or a virtual machine can be useful for testing, but production capacity still depends on the host server.

See [Running AVideo with Docker](Running-AVideo-with-Docker) and [Hardware Requirements](AVideo-Platform-Hardware-Requirements).

### What server size should I start with?

As a rough starting point: for testing or a very small private site, **2–4 CPU cores and 4–8 GB RAM**; for a small production site with uploads, **4–8 CPU cores and 8–16 GB RAM**. Disk space depends on the library and the selected video qualities. See [Hardware Requirements](AVideo-Platform-Hardware-Requirements); [CDN Storage](CDN-Storage) is one managed remote-storage option.

### I can sign in, but I cannot see the Admin menu. Why?

The administration links are in the **Main Menu** (☰ at the top left), section **Admin Menu**. If that section is missing, the account is not an administrator. Ask an existing administrator to turn on **is Admin** for the account in **Admin Panel** > **Contents** > **Users**.

### Which background job must every site have?

The Scheduler cron job. Without it, videos with a **Release Date** are never published, scheduled e-mails are not sent, and the log file is not rotated. See [Email and scheduled tasks](Admin-Manual#email-and-scheduled-tasks) for the command.

## Uploading and encoding

### Which upload option should I use?

Use **Encode video and audio** unless you know the source file is already compatible and understand the requirements of direct upload. Encoding is slower but produces browser-friendly output, thumbnails, and selected resolutions.

See [About Video Upload](About-Video-Upload).

### Why is my upload stuck?

First identify where it stopped:

- If the browser upload has not finished, check the file-size limits, network connection, and free disk space.
- If the upload finished but the job is waiting, check the Encoder queue and whether the Encoder can reach the AVideo URL.
- If encoding failed, read the Encoder error instead of repeatedly uploading the same large file.

Try a very small video. If it succeeds, the installation is connected and the problem is more likely related to size, format, resources, or timeout limits.

### How long should encoding take?

There is no fixed time based only on video duration. Source resolution and codec, server CPU, the number of output resolutions, HLS generation, and other jobs in the queue all matter. Check whether progress is moving in the Encoder queue before treating a long job as failed.

### Why did the upload finish but the video is not visible?

The video may still be encoding, scheduled for a future release, inactive, unlisted, restricted to a user group, or marked as broken because output files are missing. Check its status in the video manager.

See [Video Statuses](Video-Statuses), [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup), and [Broken/Missing Files](Understanding-the-Broken-Missing-Files-Status).

### Can I import videos from YouTube or another URL?

The Encoder can import supported URLs when `yt-dlp` and the required tools are installed. The remote service may change without notice, and you must have permission to copy the content.

See [Install yt-dlp](Install-yt‐dlp) and [Import a Playlist](Import-a-Full-playlist-from-Youtube).

### Which video formats can I upload?

The Encoder accepts many common sources, including MP4, MKV, AVI, MOV, and WebM when the installed FFmpeg build supports their codecs. The source extension alone is not a compatibility guarantee; use the Encoder to create web-friendly output.

See [About Video Upload](About-Video-Upload).

## Playback

### Why does a video play for the administrator but not for visitors?

Administrator access can bypass restrictions. Test while signed out or in a private browser window, then check status, release date, user-group restrictions, password protection, and whether embedding is allowed.

### Why does the player say the media could not be loaded?

Common causes are missing output files, an encoding failure, HTTPS/mixed-content blocking, cross-origin restrictions, inaccessible storage, or an unsupported direct-upload codec. Check the browser console and the exact media request before re-encoding.

See [Video Playback Troubleshooting](What-to-do-if-your-video-does-not-play).

### Why does autoplay not work?

Browsers often block autoplay with sound. Start muted and make sure an iframe includes the autoplay permission. Browser policy can still override the player setting.

See [Autoplay and Browser Policies](Autoplay-and-Browser-Policies) and [Video Embed URLs](Video-Embed-URL-for-AVideo).

### Why is there no sound?

Check the player's mute button, the device volume, Bluetooth/audio output, and whether the source file contains an audio track. Autoplaying players often start muted by browser policy.

## Live streaming

### What do I need before going live?

You need the Live plugin, a correctly configured live server such as NGINX RTMP, an allowed network/firewall path, and broadcasting software such as OBS. The AVideo website alone is not an RTMP server.

See [How to Make a Live Stream](How-to-make-a-live-stream) and [Set Up a Stream Server](Set-up-my-own-Stream-Server).

### OBS says it is connected, but viewers see nothing. What should I check?

Confirm the stream key and server URL, then check whether the live server is receiving data, whether the HLS output is being created, whether HTTPS URLs are correct, and whether the viewer can request the playlist and segments.

See [Live Playback Troubleshooting](What-to-do-if-your-live-does-not-play).

### Can AVideo record a live stream?

Yes, when recording is configured on the live server and the AVideo recording workflow is enabled. Recording consumes disk space and the final file may still need encoding.

See [Record a Live Stream](Record-Live-Stream).

### What is the difference between Restream and Rebroadcaster?

**Restream** (part of the Live plugin) sends your live broadcast to other platforms at the same time. Each destination has its own keys, rules, and limits. **Rebroadcaster** (a paid add-on) plays already recorded videos on a schedule, like a live channel. Choose based on whether your source is live now or already recorded.

See [Restream](Restream) and [Rebroadcaster](Rebroadcaster-Plugin).

## Users, privacy, and permissions

### How do I limit who can watch a video?

Use the video's status and user-group access. Unlisted is not the same as private: anyone with an unlisted link may still be able to open it. Test restrictions with a normal account that does and does not belong to the allowed group.

See [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup) and [User Groups](Create-non-public-videos-and-deal-with-user-groups).

### How do I control who may upload, live stream, or administer?

Use user permissions and, where applicable, plugin-specific permissions. Do not make someone a full administrator just to grant one operational task.

See [Users Permissions](Users-Permissions) and [Permissions Plugin](Permissions-Plugin).

### How do I create a group for private content?

Create the group in **Admin Panel** > **Contents** > **Users Groups** (**New User Groups**), add users to it (edit the user and select the group under **User Groups**), and select that group on the video's **Privacy** tab. Then test with one member and one non-member. See [Create Non-Public Videos and User Groups](Create-non-public-videos-and-deal-with-user-groups).

### What is the difference between following a channel and a paid subscription?

Following a channel (the **Subscribe** button) is free and helps viewers find updates from a creator. The [Subscription plugin](Subscription-Plugin), a paid add-on, creates paid plans and time-limited membership access. They are separate features.

## Email and notifications

### Why does “forgot password” not send an email?

Saving SMTP settings is not enough; send a test message with **Test Email** (**Admin Panel** > **Settings** > **Site Settings** > **Advanced Configuration**). Check the sender address, port and encryption combination, app-password requirements, spam folder, and the AVideo log. Never publish the SMTP password in a support request.

See [Set Up Email Sending](Setting-up-AVideo-Platform-to-send-emails).

### Why do some users receive notifications and others do not?

The notification type may require a plugin, a user preference, a verified email address, a scheduled task, or push-notification permission in the browser. Identify the exact notification type first.

See [Email and Push Notification Guide](Email-&-Push-Notification-Guide).

## Plugins and design

Use the [Plugin Documentation Index](Plugin-Documentation-Index) to match the technical name shown in the Plugin Manager with its setup guide.

### Should I enable every plugin?

No. Enable only the features you need. Each plugin can add settings, scheduled work, external dependencies, or new permissions. Enable and test one plugin at a time.

### A plugin stopped working. Should I reset it?

Not as the first step. A reset can remove configuration and, depending on the plugin, may affect plugin data. Record the current settings, check logs and dependencies, and make a backup before resetting.

See [Reset an AVideo Plugin](How-to-Reset-an-AVideo-Plugin).

### I changed a logo, color, or setting but nothing changed. Why?

Select **Clear Cache Directory** (Main Menu > **Admin Menu**), reload without browser cache, and verify that a theme or custom CSS is not overriding the setting. Make one change at a time.

See [Design FAQ](Design-Frequently-Asked-Questions).

### How can I make money with my platform?

AVideo can support advertising, pay-per-view, subscriptions, paid promotion, wallets, and payment providers through the relevant plugins. You choose the business model and enable only the pieces it needs. Compare the options in [How to Make Money](How-To-Make-Money-on-AVideo-Platform).

| Goal | Related plugin/page |
| --- | --- |
| Recurring paid membership | [Subscription Plugin](Subscription-Plugin) |
| Sell one video or event | [PayPerView Plugin](PayPerView-Plugin) |
| Advertising | [AVideo advertising options](AVideo-Platform-Advertising) |
| Sell creator storage plans | [Disk Upload Quota](DiskUploadQuota-plugin) + [CDN Storage](CDN-Storage) |

## Maintenance and troubleshooting

### Where should I look first when something fails?

Write down the exact time and action, then check the AVideo log (Main Menu > **Admin Menu** > **Log file**), the web-server error log, the browser console/network request, the Encoder log, or the live-server log that corresponds to that action. Also open **Admin Panel** > **Health Check**. “It does not work” is not enough to identify the failing component.

See [How to Find Errors](How-to-find-errors-on-AVideo-Platform).

For a page/button problem, [Browser Console Diagnostics](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors) explains how to capture the first failed request instead of only the final visible message.

### Why does the Encoder say it cannot find my Streamer site?

The Encoder must reach the exact public AVideo base URL from its own server or container. Check DNS, HTTPS certificate, redirects, firewall/proxy rules, and the URL saved in the Encoder. A site opening on your laptop does not prove the Encoder server can reach it.

See [Encoder Cannot Find the Streamer](Encoder-Error-We-could-not-found-your-streamer-site!).

### Why am I getting a MySQL or database error?

Record the numeric error code first. A stopped database, wrong hostname/socket, incorrect credentials, connection exhaustion, packet size, slow queries, disk pressure, or a damaged table require different fixes. Do not grant the application global/root privileges or install a public database tool as a shortcut.

See [MySQL Troubleshooting](Mysql-Troubleshooting) and [Error While Sending QUERY Packet](Error-while-sending-QUERY-packet-cpanel).

### Can AVideo automatically create MP4, MP3, thumbnails, and several qualities?

Yes, through the Encoder and the configured output profiles. The generated formats depend on the source, enabled profiles, and plugins such as VideoHLS. See [Automatic MP4 and MP3 Conversion](Automatically-Convert-Videos-to-MP4-and-MP3) and [About Video Upload](About-Video-Upload).

### Should I manually delete `videos/cache/`?

No. Use **Clear Cache Directory** (Main Menu > **Admin Menu**) instead. Manual deletion on the server can remove the wrong files when the installation path differs. If a guide calls for a filesystem action, verify the exact directory and keep a backup.

### Is it safe to post my logs online?

Only after removing passwords, database credentials, API keys, stream keys, cookies, authorization headers, private URLs, and personal information. Treat a complete configuration file as secret.

### How do I update AVideo safely?

Back up the database and files, then run `git pull` in both the Streamer and Encoder folders. If local tracked files block the pull, discard them with the reset procedure in the update guide. Then open Main Menu > **Admin Menu** > **Update version** and apply every pending database update, and in **Plugins** select **Update All Plugins**. Test the site afterwards.

See [Update AVideo](How-to-Update-your-AVideo-Platform) and [Backups](How-to-make-a-backup).

### What should a backup contain?

At minimum: the database, `videos/configuration.php`, uploaded media or a documented storage backup, custom plugins/themes, and any server configuration needed to restore the site. A backup stored only on the same disk as the live site is not sufficient.

### What information should I include when asking for help?

Include:

1. What you were trying to do
2. The exact steps to reproduce it
3. What you expected and what happened
4. The exact error text and time
5. AVideo version and relevant plugin name
6. Browser/device or server component involved
7. Relevant sanitized log lines

Do not include secrets. For installation-specific help, also state the operating system, web server, PHP version, and whether the Encoder or live server is separate.

## More help

- [Documentation home](Home)
- [Glossary](Glossary-of-Terms)
- [Email support](mailto:developer@streamphp.com)
- [Professional services](https://www.streamphp.com/services)
