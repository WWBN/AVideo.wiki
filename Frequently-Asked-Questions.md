# Frequently Asked Questions

Short answers to the questions AVideo site owners ask most. Each one links to the full steps.

| I need help with... | Go to |
| --- | --- |
| First setup and admin access | [Getting started](#getting-started) |
| Uploads, the Encoder, YouTube import | [Uploading and encoding](#uploading-and-encoding) |
| Videos that do not play | [Playback](#playback) |
| Live streams, recordings, 24/7 channels | [Live streaming](#live-streaming) |
| Selling, payments, buying plugins, ads | [Selling and plugins](#selling-and-plugins) |
| CDN and external storage | [CDN and storage](#cdn-and-storage) |
| Who can watch or upload | [Users, privacy, and permissions](#users-privacy-and-permissions) |
| E-mails | [Email and notifications](#email-and-notifications) |
| Design, menus, plugins | [Plugins and design](#plugins-and-design) |
| Errors, updates, backups | [Maintenance and troubleshooting](#maintenance-and-troubleshooting) |

## Getting started

### Is AVideo a hosted service or software I install?

Software you install on your own Linux server. You need a web server, a database, HTTPS, an Encoder and, for live, a live server. If a company hosts it for you, they handle the server. See the [Quick Start Guide](Quick-Start-Guide).

### What is the difference between AVideo, the Streamer, and the Encoder?

The **Streamer** (AVideo Platform) is your website. The **Encoder** converts uploaded files and sends them to the website. They can be on the same server or on different ones. See the [Glossary](Glossary-of-Terms).

### Which installation guide should I use?

For a new server: [Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Guides for older systems are only for existing servers.

### Can I use shared hosting or Windows?

No for production. Shared hosting blocks the long-running processes and file sizes video needs, and AVideo runs on Linux. For tests, use [Docker](Running-AVideo-with-Docker).

### What server size should I start with?

Tests or a small private site: **2–4 CPU cores, 4–8 GB RAM**. Small public site with uploads: **4–8 CPU cores, 8–16 GB RAM**. Disk depends on your library. See [Hardware Requirements](AVideo-Platform-Hardware-Requirements).

### How do I sign in as administrator?

Click **Login** on your site. The username is `admin` and the password is the one chosen at installation (on a hosted site, the one your provider gave you). Forgot it? Use **I forgot my password** or [Reset a Password](Reset-a-Password). See [First steps](Quick-Start-Guide#first-steps).

### I can sign in, but I cannot see the Admin menu. Why?

The admin links are in ☰ (top left) → **Admin Menu**. If it is missing, the account is not an administrator: another admin must tick **is Admin** in **Admin Panel** → **Contents** → **Users**. See [no Admin Menu](Users-Permissions#i-am-signed-in-as-admin-but-there-is-no-admin-menu).

### Which background job must every site have?

The [Scheduler](Scheduler-Plugin) cron job. Without it, scheduled videos are not published, notification e-mails are not sent and scheduled lives do not start.

## Uploading and encoding

### Which upload option should I use?

**Encode video and audio**. It creates web-friendly files, thumbnails and several resolutions. Use direct upload only for MP4 files already prepared for the web. See [About Video Upload](About-Video-Upload).

### My upload never finishes or the video stays in the queue. What do I do?

Follow [A video is stuck: check in this order](Private-Encoder#a-video-is-stuck-or-never-finishes-check-in-this-order). Do not upload the same file again: it only adds another job to the queue.

### How do I upload bigger files?

The limit comes from PHP on the server that receives the file, not from an AVideo option. See [How do I upload bigger files?](About-Video-Upload#how-do-i-upload-bigger-files-size-limit).

### The Encoder says it cannot find my site, or that my site is banned

The Encoder server could not reach your site's address, or your site failed the directory check. See [Encoder cannot find the Streamer](Encoder-Error-We-could-not-found-your-streamer-site!).

### Why did the upload finish but the video is not visible?

It may still be encoding, scheduled for later, inactive, unlisted, restricted to a group, or broken. Check its status in **My videos**. See [Video Statuses](Video-Statuses) and [Broken/Missing Files](Understanding-the-Broken-Missing-Files-Status).

### YouTube import fails ("Sign in to confirm you're not a bot", "JavaScript runtime required")

YouTube blocks server downloads. Install Deno and keep yt-dlp updated; if YouTube still blocks the server, use [Local Encoder](Local-Encoder) on your computer. See [Install yt-dlp](Install-yt‐dlp#common-problems). Only import content you have permission to copy.

### Can I use more than one Encoder?

Yes, but not with automatic failover. See [Can I use more than one Encoder?](Private-Encoder#can-i-use-more-than-one-encoder).

### How long should encoding take?

It depends on the video's length and resolution, the server's CPU and how many resolutions you create. A 4K or long video can take hours. If the progress in the Encoder queue moves, wait.

## Playback

### Why does a video play for the administrator but not for visitors?

Admins skip restrictions. Test in a private window while signed out, then check the video's status, release date, user groups and password. On a site with CDN Storage, also check your [CDN balance](CDN-Plugin#what-happens-when-my-cdn-credit-runs-out).

### Why does the player say the media could not be loaded?

Usually the video files are missing, encoding failed, or the browser blocked the file (HTTPS or storage problem). See [A video does not play](What-to-do-if-your-video-does-not-play).

### Why does it fail only on iPhone or iPad?

See [iPhone and iPad](What-to-do-if-your-video-does-not-play#why-does-it-fail-only-on-iphone-or-ipad).

### Why does autoplay not work, or start without sound?

Browsers block autoplay with sound. The player starts muted or waits for a click. See [Autoplay and Browser Policies](Autoplay-and-Browser-Policies).

### Why are there several MP4 and MP3 download buttons?

Each converted file has its own button. See [Why are there several MP4 and MP3 buttons?](Enable-Video-Download#why-are-there-several-mp4-and-mp3-buttons) and [Automatic MP4 and MP3](Automatically-Convert-Videos-to-MP4-and-MP3).

## Live streaming

### What do I need before going live?

The Live plugin, a live server (NGINX RTMP), and a broadcasting app such as OBS. The website alone cannot receive a live. See [Start a live stream](How-to-make-a-live-stream).

### Where are my server URL and stream key?

Click **LIVE** in the top bar. Copy **both** the server URL and the key into OBS: after **Reset Key**, both change. See [Broadcast with OBS](How-to-make-a-live-stream#broadcast-with-obs).

### I do not see the option to go live from my webcam

The **Webcam** option needs the WebRTC plugin. See [Broadcast from the browser webcam](How-to-make-a-live-stream#broadcast-from-the-browser-webcam).

### OBS says it is connected, but viewers see nothing

See [OBS says connected, but AVideo still says offline](What-to-do-if-your-live-does-not-play#obs-says-connected-but-avideo-still-says-offline).

### Viewers say the live buffers or keeps loading

Usually the broadcast bitrate is too high for viewers or for the server. See [Viewers say the live buffers](What-to-do-if-your-live-does-not-play#viewers-say-the-live-buffers-or-keeps-loading).

### The viewer counter stays at 0, or the chat does not update

The Socket server is not running or cannot be reached. See [Socket plugin problems](Socket-Plugin#problems).

### My live was not saved as a video

Recording needs the NGINX recorder and the [SendRecordedToEncoder](SendRecordedToEncoder-Plugin) plugin (paid). See [Record a live: problems](Record-Live-Stream#problems).

### How do I run a 24/7 channel or play recorded videos as a live?

Use the Rebroadcaster plugin. [Which option do I need?](Rebroadcaster-Plugin#which-option-do-i-need) compares a single scheduled video, a program, a weekly grid and an endless loop.

### What is the difference between Restream and Rebroadcaster?

**Restream** sends your live broadcast to YouTube, Facebook and others at the same time. **Rebroadcaster** plays videos you already uploaded as a live. See [Restream](Restream) and [Rebroadcaster](Rebroadcaster-Plugin).

## Selling and plugins

### I added Stripe or PayPal. How do I start selling?

A payment plugin only receives money. You also need a selling plugin: Subscription, PayPerView or the wallet. See [I added Stripe. How do I start selling?](How-To-Make-Money-on-AVideo-Platform#i-added-stripe-or-paypal-how-do-i-start-selling) and the [visual access and payment guide](Video-Access-and-Payment-Guide).

### Stripe is not available in my country

See [What can I use instead?](How-To-Make-Money-on-AVideo-Platform#stripe-is-not-available-in-my-country-what-can-i-use).

### Where do I download a plugin I bought?

Sign in to the [Marketplace](https://streamphp.com/marketplace/) with the account used for the purchase. Bought plugins show a **Download** button. See [Download a plugin you bought](Marketplace-Login#download-a-plugin-you-bought).

### I paid but there is no Download button

See [I paid but there is no Download button](Marketplace-Login#i-paid-but-there-is-no-download-button). Do not pay again.

### How do I install or update a plugin?

Upload the ZIP in **Plugins**. See [Install or update a plugin](How-To-Install-a-new-Plugin).

### My ads do not show

See [No ad appears](GoogleAds_IMA---Videos-Ads-on-your-page#no-ad-appears).

## CDN and storage

### What happens when my CDN credit runs out?

Your site stays online, but your own server delivers everything again, and videos in CDN Storage stop playing. See [When the credit runs out](CDN-Plugin#what-happens-when-my-cdn-credit-runs-out) and [Add credit](Add-Credits-for-CDN-Services).

### What does "storage suspended" mean?

Your balance reached zero and the stored videos stop playing. Add credit right away. See [Storage suspended](CDN-Storage#what-does-storage-suspended-mean).

### I enabled a storage plugin, but my videos are still on my disk

Existing videos are not moved automatically. See [Videos stay on my disk](Storage-Options#i-enabled-a-storage-plugin-but-videos-stay-on-my-disk).

### What does "Broken Missing files" mean?

AVideo cannot find the video's files. See [Broken Missing Files](Understanding-the-Broken-Missing-Files-Status).

## Users, privacy, and permissions

### How do I limit who can watch a video?

Put the video in a user group on its **Privacy** tab, or make it inactive. **Unlisted** is not private: anyone with the link can watch. See [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup).

### How do I create a group for private content?

1. **Admin Panel** → **Contents** → **Users Groups** → **New User Groups**.
2. Edit each user and select the group under **User Groups**.
3. Select the group on the video's **Privacy** tab.

Test with one member and one non-member. See [User Groups](Create-non-public-videos-and-deal-with-user-groups).

### How do I control who may upload, go live, or administer?

Use [user permissions](Users-Permissions) and the [Permissions plugin](Permissions-Plugin). Do not make someone a full admin just for one task.

### What is the difference between following a channel and a paid subscription?

The **Subscribe** button on a channel is free and only notifies the viewer. Paid plans come from the [Subscription plugin](Subscription-Plugin).

## Email and notifications

### Why does "forgot password" not send an email?

The form always says **Message sent**, even when nothing was sent. Send a test with **Test Email** and check the username and the spam folder. See [Password recovery](Setting-up-AVideo-Platform-to-send-emails#password-recovery-says-message-sent-but-nothing-arrives).

### Notification e-mails are not sent, or arrive twice

Notification e-mails are sent by the Scheduler cron job. See [Notification e-mails are not sent](Setting-up-AVideo-Platform-to-send-emails#notification-e-mails-new-video-live-are-not-sent-or-stopped) and [The same e-mail arrives twice](Setting-up-AVideo-Platform-to-send-emails#the-same-e-mail-arrives-twice).

## Plugins and design

Use the [Plugin Documentation Index](Plugin-Documentation-Index) to find the guide for a plugin name shown in **Plugins**.

### Should I enable every plugin?

No. Enable only what you need, one at a time, and test after each.

### A plugin stopped working. Should I reset it?

Not first. A reset erases its settings. Note the settings, check the log and make a backup first. See [Reset a plugin](How-to-Reset-an-AVideo-Plugin).

### I changed a logo, color, or setting but nothing changed

Click **Clear Cache Directory** (☰ → **Admin Menu**), then reload the page. See the [Design FAQ](Design-Frequently-Asked-Questions).

### My theme keeps switching back

See [Why does my theme keep switching back?](Design-Frequently-Asked-Questions#12-why-does-my-theme-keep-switching-back).

### My categories are not shown in the left menu

See [Categories not in the left menu](Design-Frequently-Asked-Questions#14-why-are-my-categories-not-shown-in-the-left-menu).

## Maintenance and troubleshooting

### Where should I look first when something fails?

Note the time, then open ☰ → **Admin Menu** → **Log file** and **Admin Panel** → **Health Check**. See [How to Find Errors](How-to-find-errors-on-AVideo-Platform). For a button or page that does nothing, see [Browser Console](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors).

### How do I update AVideo safely?

Back up, run `git pull` in the Streamer and Encoder folders, open ☰ → **Admin Menu** → **Update version**, then **Update All Plugins**. See [Update AVideo](How-to-Update-your-AVideo-Platform).

### The site shows a blank page or errors after an update

See [If the update fails](How-to-Update-your-AVideo-Platform#if-the-update-fails).

### Why am I getting a MySQL or database error?

Note the error number; each one has a different fix. See [MySQL Troubleshooting](Mysql-Troubleshooting).

### Should I manually delete `videos/cache/`?

No. Use **Clear Cache Directory** (☰ → **Admin Menu**).

### What should a backup contain?

The database, `videos/configuration.php`, the video files (or your storage backup) and any custom plugins. Keep it on another disk or server. See [Backups](How-to-make-a-backup).

### Is it safe to post my logs online?

Only after removing passwords, keys, stream keys, cookies and personal data.

### What should I include when asking for help?

1. What you tried to do and the steps
2. What you expected and what happened
3. The exact error text and the time
4. AVideo version and plugin name
5. The related log lines, without secrets

## More help

- [AVideo documentation assistant](https://avideoagent.ypt.me/)
- [Documentation home](Home)
- [Email support](mailto:developer@streamphp.com)
- [Professional services](https://www.streamphp.com/services)
