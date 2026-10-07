# Ubuntu 16.x / AVideo 4.x Installation — Archived

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

This guide has been retired. Its operating system, PHP packages, downloader, repositories, permissions, and AVideo names no longer represent a safe new installation.

Use [Install AVideo on Ubuntu 24.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). For an existing server, create and test a complete backup before planning a fresh-server migration.

## Why the original commands are not repeated

They depended on an obsolete Ubuntu/PHP generation, retired downloader repositories, old AVideo names, broad filesystem permissions, and database/web-server defaults that are unsafe or incompatible today.

| Historical component | What it did | Current direction |
| --- | --- | --- |
| Apache + PHP 7.0 + MySQL | Ran the old web application | Build a supported PHP/database stack on a fresh current host |
| FFmpeg + ExifTool | Processed and inspected uploaded media | Install versions compatible with the current Encoder |
| AVideo and Encoder source folders | Created the public site and processing service | Treat them as separate applications with separate configuration and tests |
| Apache rewrite/`AllowOverride` | Enabled friendly application URLs | Configure the exact current virtual host and validate before reload |
| Global `youtube-dl` binary | Imported external URLs | Use the maintained yt-dlp workflow only for authorized content |

The original one-line command was short to paste, but it did not explain which component had failed. The current installer still uses one paste for the supported Streamer while checking for existing data and stopping on errors.

## Recovering an existing legacy installation

1. Keep the server away from unnecessary public traffic.
2. Snapshot it and make a logical database dump plus a separate file/media backup.
3. Inventory custom plugins, themes, Encoder profiles, live configuration, scheduled tasks, and external integrations.
4. Rotate credentials from a clean device if the server may have been exposed.
5. Build a fresh supported host and perform a staged restore/migration.
6. Test as both administrator and normal viewer before changing DNS.

| Question | Answer |
| --- | --- |
| Can I upgrade Ubuntu and AVideo in one step? | Do not assume so. Separate the operating-system migration from application/database compatibility testing. |
| Can I reuse the old database? | Data can often be migrated, but it may need ordered application migrations; never change the version number manually. |
| Can I reuse old passwords? | No. Treat documented/default and possibly exposed credentials as compromised. |
| What does LAMP mean? | Linux, Apache, MySQL/MariaDB, and PHP; FFmpeg is the separate media-processing tool. |
| Why is the old exact package list gone? | Ubuntu 16/PHP 7.0 packages are obsolete and do not describe a secure current server. |
