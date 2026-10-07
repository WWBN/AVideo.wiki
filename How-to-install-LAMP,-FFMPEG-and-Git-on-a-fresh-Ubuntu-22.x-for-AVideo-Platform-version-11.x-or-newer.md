# Ubuntu 22.x Installation — Superseded Guide

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

The former page used a single large command that mixed the main site, Encoder, live-server compilation, unrelated utilities, obsolete `youtube-dl`, and broad writable permissions. Do not use that command for a new installation.

Use the maintained [Ubuntu 24.04 installation guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). If you already operate AVideo on Ubuntu 22.x, use [Update AVideo Safely](How-to-Update-your-AVideo-Platform); do not rerun an installation guide over the live site.

## What the former all-in-one command tried to install

| Component | Purpose | Why the old command was retired |
| --- | --- | --- |
| Apache, PHP, and MySQL | Run the Streamer website/database | Package versions and security configuration change over time |
| FFmpeg and metadata tools | Process uploaded media | Current AVideo/Encoder requirements must match the installed release |
| AVideo Streamer and Encoder | Website plus video conversion | They should be backed up, updated, and tested as separate applications |
| NGINX RTMP module | Live ingest and HLS generation | Compiling a live server needs its own configuration, TLS, firewall, hooks, and update plan |
| yt-dlp/youtube-dl tools | Import authorized external URLs | `youtube-dl` instructions in the old block are obsolete; use [yt-dlp](Install-yt‐dlp) |
| Certbot | Add HTTPS | Certificates require working DNS and an intentional Apache/Nginx virtual-host design |

### Questions answered by the old step-by-step sections

| Question | Current answer |
| --- | --- |
| Which MySQL password goes into AVideo? | A dedicated AVideo database user's unique password, not the MySQL root/administrator account |
| Why create an Apache virtual host? | It maps the real public domain to the AVideo directory and scopes rewrite/XSendFile rules |
| Why does the domain need to be in NGINX? | A public Live/HLS hostname must match its server block, certificate, and URLs shown to viewers |
| Should Apache and NGINX both listen on 443? | Not on the same IP/port without a proxy/container design; decide which service is public and where TLS terminates |
| When should NGINX restart? | Only after its configuration test succeeds; prefer reload through the service manager |
| Where do I open AVideo after setup? | At the exact HTTPS domain configured in DNS, Apache, the certificate, and AVideo's `webSiteRootURL` |

The retired commands used generic domains and a custom NGINX layout. Copying them without replacing every placeholder or understanding which service owns ports 443/8443 can break both the website and live playback.

## If you already have an Ubuntu 22.x server

1. Record the AVideo, Encoder, plugin, PHP, database, and operating-system versions.
2. Back up the database, `videos/configuration.php`, media, custom/paid plugins, Encoder profiles, live configuration, and certificates.
3. Copy the backup away from the server and test restoration.
4. Review supported upgrade paths for the operating system and every AVideo component.
5. Prefer testing the migration on a fresh supported server before moving production DNS.
6. Do not rerun the old installer: it can conflict with the live database, files, users, ports, and custom configuration.

## Common questions

**Can AVideo still run on Ubuntu 22.04?** Yes: its PHP 8.1 meets the AVideo minimum (PHP 8.1 or later), and the setup page shows Ubuntu 22.04 commands. This page was retired because its single command mixed several services and unsafe practices. For a new server, use 24.04 or 26.04 with the current guide.

**Can I copy only the old command's package list?** Do not assume it matches a current release. Start with the current requirements and add only the components your deployment uses.

**Where are the Encoder and Live instructions?** Begin with [Private Encoder](Private-Encoder), [Live Plugin](Live-Plugin), and [Live server setup](Set-up-my-own-Stream-Server) after the main website works.
