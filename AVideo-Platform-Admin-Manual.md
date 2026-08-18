# AVideo Platform Admin Manual — Previous Link

The maintained administration guide is:

➡️ [AVideo Administration Manual](Admin-Manual)

Older links on this page referenced obsolete operating systems, old AVideo/YouPHPTube names, and renamed pages. Use the maintained manual and its task-based links instead.

## What the maintained manual explains

| Administrator question | Go directly to |
| --- | --- |
| Where is the Admin area and what is on the dashboard? | [Access and dashboard overview](Admin-Manual#access-the-administration-area) |
| How do I create, edit, disable, or give permissions to a user? | [Manage users](Admin-Manual#manage-users) |
| How do I approve, edit, restrict, or remove a video? | [Manage videos](Admin-Manual#manage-videos) |
| How do I install, enable, configure, disable, or reset a plugin? | [Manage plugins](Admin-Manual#manage-plugins) |
| How do I change the site name, logo, colors, or home page? | [Cache and design changes](Admin-Manual#cache-and-design-changes) |
| Why is an upload or Encoder job failing? | [Encoder administration](Admin-Manual#encoder-administration) |
| How do I check live streaming? | [Live-stream administration](Admin-Manual#live-stream-administration) |
| Why are password-reset messages not arriving? | [Email and scheduled tasks](Admin-Manual#email-and-scheduled-tasks) |
| How do I update or make a backup safely? | [Updates](Admin-Manual#updates) and [Backups](Admin-Manual#backups) |
| What should I collect before asking for help? | [Diagnose problems](Admin-Manual#diagnose-problems) |

## Important beginner reminders

- A successful login does not mean the account is an administrator.
- Do not give full administrator access merely to let someone upload or moderate.
- An enabled plugin may still need configuration, database tables, another plugin, a scheduled task, or external credentials.
- Test privacy and permissions with a normal account or private browser window; administrators may bypass ordinary rules.
- Use the application's supported cache control before deleting directories manually.
- Back up files **and** database before updates, plugin resets, storage moves, or other structural changes.
- Never share passwords, cookies, API keys, database configuration, payment secrets, or stream keys in screenshots or tickets.

## Subjects from the previous page

The previous page mixed installation, day-to-day administration, performance, live streaming, and troubleshooting. None of those subjects should disappear; they now have focused guides:

| Previous subject | Current guide | What the reader will find there |
| --- | --- | --- |
| Recommended server size | [Hardware requirements](AVideo-Platform-Hardware-Requirements) | CPU, RAM, disk, bandwidth, live capacity, and real storage examples |
| LAMP installation | [Ubuntu 24.x installation](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) | Supported web, PHP, database, FFmpeg, HTTPS, and AVideo setup |
| Nginx, IIS, and alternative servers | [Ubuntu Apache installation](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) and [Docker Compose](Running-AVideo-with-Docker) | The maintained beginner paths; alternative web servers require an experienced administrator to adapt routing, PHP, media, and HTTPS |
| Paid and optional features | [Plugin Documentation Index](Plugin-Documentation-Index) | Related plugin guides, requirements, and business uses |
| Performance and cache | [Speed up your page](Speed-up-your-page) | Cache, database, media, and server-performance checks |
| Live streaming | [Live plugin](Live-Plugin) and [Live troubleshooting](What-to-do-if-your-live-does-not-play) | Live-server setup concepts, bandwidth, recording, and failure stages |
| Updates | [Update AVideo safely](How-to-Update-your-AVideo-Platform) | Backup-first Streamer, Encoder, database, and plugin updates |
| Troubleshooting | [Frequently Asked Questions](Frequently-Asked-Questions) and [How to find errors](How-to-find-errors-on-AVideo-Platform) | Common symptoms, logs, and what to send when asking for help |

When origin bandwidth or disk capacity becomes a limit, compare [AVideo CDN](CDN-Plugin) and [CDN Storage](CDN-Storage) with the other available delivery and storage options.

### Specific links retained from the older admin index

| Task or symptom | Guide |
| --- | --- |
| Install a plugin ZIP or folder | [Install a New Plugin](How-To-Install-a-new-Plugin) |
| Configure advanced site options | [CustomizeAdvanced](Advanced-Customization-Plugin) |
| Improve repeated page performance | [Cache Plugin](Cache-Plugin) |
| Configure LDAP/Active Directory login | [Configure LDAP](Configure-LDAP-Plugin) |
| Redirect every public page to HTTPS | [Redirect HTTP to HTTPS](Redirect-http-to-https) |
| Record a live broadcast | [Record Live Stream](Record-Live-Stream) |
| Configure live output resolutions | [Configure NGINX Stream Resolutions](Configure-NGINX-Stream-Resolutions) |
| Encoder cannot find the Streamer | [Encoder Connection Error](Encoder-Error-We-could-not-found-your-streamer-site!) |
| Database connection/limit errors | [MySQL Troubleshooting](Mysql-Troubleshooting) and [QUERY Packet Error](Error-while-sending-QUERY-packet-cpanel) |
| Rewrite/404 errors | [URL Rewrite Is Not Set](Message-when-rewrite-is-not-set) |
| A button/request fails silently | [Check the AJAX Response](Check-Ajax-answer) |

## Common questions

### Why is this page shorter than the old administrator manual?

There were two administrator-manual pages containing overlapping instructions. The full maintained instructions now live in [AVideo Administration Manual](Admin-Manual) so corrections are not made in one copy while the other becomes outdated.

### Are the old menu names still valid?

Some are. Menu names and positions vary by theme, screen size, version, permissions, and enabled plugins. The maintained manual lists the common alternatives and explains what the action does.

### Where did the old screenshots go?

Screenshots hosted on retired domains were replaced where possible in the maintained manual. The interface may look different today, so follow the label/action as well as the image.
