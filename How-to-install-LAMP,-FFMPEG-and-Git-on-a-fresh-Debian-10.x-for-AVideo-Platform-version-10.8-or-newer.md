# Debian 10 Installation — Archived

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

This historical guide is no longer recommended for a new AVideo server. It referenced obsolete downloader and package workflows.

The maintained installation path is [Ubuntu 24.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Experienced Debian administrators may adapt the requirements, but generic Ubuntu commands and paths should not be pasted into Debian without review.

## What the old guide covered

It prepared Debian packages for Apache/PHP, MySQL-compatible storage, FFmpeg, Git, AVideo, the Encoder, and URL-import tooling. Package names, PHP modules, service accounts, and repository policies differ from Ubuntu and change between Debian releases.

| Old section | What it was trying to accomplish | Current replacement |
| --- | --- | --- |
| One-line LAMP installation | Install Linux packages for Apache, MySQL/MariaDB, and PHP | Use the package list and PHP version required by the current AVideo release |
| `mysql_secure_installation` and root-password recovery | Protect and recover the database administrator account | Use normal database recovery procedures and give AVideo a separate user limited to its database |
| `AllowOverride All` / rewrite module | Let AVideo's `.htaccess` routes work | Configure the exact AVideo virtual-host directory and validate Apache before reload |
| Clone Streamer and Encoder | Install the website and video-processing application | Install/test the Streamer first, then connect a separately managed [Private Encoder](Private-Encoder) |
| `youtube-dl` | Import authorized remote URLs | Use the maintained yt-dlp guide |

**LAMP** means **Linux, Apache, MySQL/MariaDB, and PHP**. FFmpeg is an additional media tool required for video processing, while Git is normally used to obtain and update source code.

## For an existing Debian 10 site

1. Record exact AVideo, Encoder, plugin, PHP, database, FFmpeg, and operating-system versions.
2. Back up database, configuration, media, custom code, Encoder/live settings, and external-service credentials.
3. Build and test a fresh supported target rather than pasting Ubuntu commands into the old host.
4. Apply database migrations only through the supported AVideo update workflow.
5. Test the entire site before changing DNS or retiring the old server.

**Can AVideo run on current Debian?** Experienced administrators may adapt requirements, but this wiki's maintained beginner installation path is Ubuntu 24.04. Debian-specific differences are the administrator's responsibility.

**Should I reset the database root account with `--skip-grant-tables`?** Not as a routine installation step. It temporarily bypasses normal authentication and requires a careful local recovery procedure. Prefer a fresh dedicated AVideo database/user on the new host.

**Why did the old rewrite step matter?** AVideo uses friendly routes that Apache must pass to the application. The current Ubuntu guide enables rewrite and places `AllowOverride All` only in the AVideo virtual-host directory.

**Can I keep the old downloader package?** Use the maintained [yt-dlp guide](Install-yt‐dlp) and test the exact executable as the web/Encoder service account.
