# AVideo Platform Documentation

AVideo is a self-hosted platform for publishing videos, live streams, channels, playlists, and paid or restricted content.

This documentation is organized by what you want to accomplish. You do not need to understand programming to use the administration guides. Pages that require command-line or server access are marked as advanced.

## Start here

| I want to... | Read this |
| --- | --- |
| Use a site that is already installed | [User Manual](User-manual) |
| Follow screenshots and short walkthroughs | [Visual Guides](Visual-Guides) |
| Finish installing in the browser | [Installation Setup Page](Installation-Setup-Page) |
| Configure a new installation | [Quick Start Guide](Quick-Start-Guide) |
| Follow a real site walkthrough | [Quick Start video: uploads and business options](Quick-Start-Guide#watch-build-your-video-business) |
| Manage users, videos, plugins, and settings | [Admin Manual](Admin-Manual) |
| Find the guide for a plugin | [Plugin Documentation Index](Plugin-Documentation-Index) |
| Understand AVideo terminology | [Glossary](Glossary-of-Terms) |
| Find a quick answer | [Frequently Asked Questions](Frequently-Asked-Questions) |
| Diagnose a problem | [How to Find Errors](How-to-find-errors-on-AVideo-Platform) |
| Build a custom React frontend | [React frontend reference project](Build-Your-Own-Frontend) |

## Most common tasks

- [Upload a video](About-Video-Upload) — [watch the upload methods](Upload-Visual-Guide)
- [Use Local Encoder on your computer](Local-Encoder) — recommended for video uploads and YouTube imports alongside your Web Encoder
- [Start a live stream](How-to-make-a-live-stream)
- [Change the site design](Site-Design-and-Templates)
- [Set up email](Setting-up-AVideo-Platform-to-send-emails)
- [Install the Scheduler cron job (required)](Scheduler-Plugin)
- [Use HTTPS](Why-use-HTTPS)
- [Install or update a plugin](How-To-Install-a-new-Plugin)
- [Choose free access, private groups, rentals or subscriptions — visual guide](Video-Access-and-Payment-Guide)
- [Control video privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup)
- [Edit video details, thumbnails and privacy](Editing-Videos)
- [Embed a video on another site](Video-Embed-URL-for-AVideo)
- [Get an RSS/Podcast, MRSS, Roku or Vizio feed of your videos](<Feeds-(RSS,-MRSS,-Podcast,-Roku,-Vizio)>)
- [Back up the site](How-to-make-a-backup)
- [Update AVideo](How-to-Update-your-AVideo-Platform)
- [Fix a video that does not play](What-to-do-if-your-video-does-not-play)
- [Fix a live stream that does not play](What-to-do-if-your-live-does-not-play)

## Before changing server settings

Commands involving Linux, Apache, NGINX, PHP, MySQL, storage, or file permissions can make a site unavailable if used on the wrong server or directory. Before following an advanced guide:

1. Make a current database and file backup.
2. Confirm the operating-system version and whether the site uses Apache or NGINX.
3. Confirm the exact AVideo installation directory.
4. Do not paste commands from an older operating-system guide into a current server.
5. If you are unsure, ask the person or company that manages your server.

For a new server, use the current [installation guide for Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Older installation pages are retained only for existing legacy servers.

## AVideo components

| Component | Plain-language purpose |
| --- | --- |
| [AVideo Platform](Quick-Start-Guide) | The main website where people manage and watch content |
| [AVideo Web Encoder](Private-Encoder) | Required server service for encoding, live and video preview images, timeline previews, recordings and other AVideo integrations |
| [Local Encoder](https://github.com/YPT-ME/Local-Encoder) | Desktop companion for video uploads; can encode faster with supported hardware and improve YouTube downloads. Keep the Web Encoder configured ([guide](Local-Encoder)) |
| [Live server](Set-up-my-own-Stream-Server) | Receives live broadcasts (RTMP) and delivers them to viewers (HLS); needed only for live streaming |
| [AVideo storage options](Storage-Options) | Local, cloud, CDN, and self-managed choices for video files |

## Grow your video service

| Business goal | AVideo product |
| --- | --- |
| Serve viewers in many locations with faster, more reliable delivery | [CDN](CDN-Plugin) |
| Move a growing video library to managed remote storage | [CDN Storage](CDN-Storage) |
| Sell subscriptions, rentals, or individual access | [Monetization options](How-To-Make-Money-on-AVideo-Platform) |
| Add advertising, mobile access, live events, and more | [AVideo plugin marketplace](https://streamphp.com/marketplace/) |

The main website is sometimes called the **Streamer**. It does not mean that every video is live; it is the site that receives content from the Encoder and serves it to viewers.

## Getting help

When asking for help, include the page URL, what you expected, what happened, the exact error message, and the steps already tried. Remove passwords, API keys, stream keys, cookies, and database credentials before sharing screenshots or logs.

- [AVideo documentation assistant](https://avideoagent.ypt.me/)
- [Email professional support](mailto:developer@streamphp.com)
- [Professional installation and services](https://www.streamphp.com/services)
