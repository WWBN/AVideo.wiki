# Ubuntu 20.x Installation — Archived

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

This previous guide bundled Streamer, Encoder, live-server compilation, global database privileges, public example credentials, broad permissions, and obsolete `youtube-dl` installation into one command. It is no longer safe guidance for a new installation.

Use [Install AVideo on Ubuntu 24.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform), which separates the main site, Encoder, and live server and uses a dedicated database account.

For an existing Ubuntu 20.x site, do not rerun an installation command. Back up and migrate deliberately.

## What the archived command included

It attempted to install Apache, PHP, MySQL, FFmpeg, AVideo, the Encoder, downloader utilities, XSendFile, a compiled NGINX RTMP live server, Certbot, and monitoring tools in one paste. It also used broad permissions and database privileges that should not be copied into a current server.

| Old shortcut | Current safer approach |
| --- | --- |
| One command changes every service | Install and test the Streamer first, then Encoder, Live, storage, and optional plugins |
| Example/global database privileges | Use a dedicated database and account limited to that database |
| `chmod 777` writable paths | Give only the verified service account the minimum required access |
| Old `youtube-dl`/global Python installation | Follow the current [yt-dlp guide](Install-yt‐dlp) |
| Compile NGINX RTMP without a lifecycle plan | Treat Live as a separate service with TLS, hooks, logs, firewall, backup, and updates |

### Where the old follow-up sections moved

| Old section | What it meant | Current guidance |
| --- | --- | --- |
| MySQL password | Create/control database credentials | Use a dedicated AVideo database account; do not place the MySQL root password in the application |
| Apache virtual host | Connect the public domain to the AVideo directory | The [Ubuntu 24.04 guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) creates and validates a scoped virtual host |
| Add domain to `nginx.conf` | Give the separate live server its public hostname | Configure the actual Live hostname, hooks, HLS path, and proxy design before editing a working file |
| Let's Encrypt for Apache | Protect the website with HTTPS | Confirm DNS and ports 80/443, then request the certificate for the website virtual host |
| Let's Encrypt for NGINX | Protect live HLS delivery | Request/configure a certificate only after deciding whether NGINX is public on 443/8443 or behind Apache/proxy |
| Restart NGINX | Apply a validated live-server configuration | Run the NGINX configuration test first, then reload through the service manager |

The old guide used `mysite.com` and `www.mysite.com` as placeholders. Every occurrence must be replaced by the real hostname; never paste those names literally into DNS, Apache, certificates, or AVideo settings.

## Migrating an existing site

1. Make matching database and file/media backups.
2. Include custom/paid plugins, themes, configuration, Encoder profiles, and live-server settings.
3. Build a fresh supported server using the [Ubuntu 24.04 guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).
4. Restore and test in private before changing DNS.
5. Verify login, playback, upload/encoding, live, e-mail, Scheduler, payments, storage, and backups.

**Can I upgrade the live server in place?** Possibly, but do not assume the old compiled modules/configuration work with current libraries. Preserve its configuration and test a fresh compatible live service.

**Can I leave the old server online during migration?** Keep production running only if it is still supportable and isolated from the new test. Prevent users from writing to both copies during the final database/media synchronization.

**Why not restore the old NGINX certificate and port commands?** They assumed one exact custom-compiled layout. A packaged service, Docker container, reverse proxy, or current live installer can use different paths and ports; applying those commands blindly can replace a working configuration.
