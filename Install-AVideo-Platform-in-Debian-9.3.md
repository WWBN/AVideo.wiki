# Debian 9.3 Installation — Archived

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

This guide has been retired. Debian 9.3, the old YouPHPTube paths, packages, default credentials, and permission commands are not suitable for a current internet-facing installation.

Use [Install AVideo on Ubuntu 24.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Treat any old documented credentials as compromised.

## What was in the retired installation

The Debian 9.3 page installed a very old YouPHPTube/AVideo stack and used paths, packages, database credentials, and permissions from that period. Restoring those copy-and-paste commands would create an unsafe and unsupported server.

| Old installation area | Historical purpose | Why it must be rebuilt |
| --- | --- | --- |
| Debian repositories and PHP 7.0 packages | Supplied the old LAMP runtime | The operating system and package repositories are obsolete |
| Two databases/users | Separated Streamer and Encoder records | Keep separate limited accounts, but create them with fresh unique secrets |
| Apache `AllowOverride All` | Enabled application rewrite rules | Scope it to the verified current AVideo directory |
| AVideo/Encoder `videos` directories | Stored configuration, temporary data, and media | Preserve them with the matching databases; do not rely on filenames alone |
| `chmod`/`chown` recipes | Let the web process write | Rebuild least-privilege ownership for the actual service account and mount |
| `youtube-dl` | Imported external media | Replace it with maintained yt-dlp when authorized |

The old page also displayed PHP upload, post, memory, and execution values. During migration, record the active values and compare them with [About Video Upload](About-Video-Upload); do not copy old PHP 7 paths into the new server.

## If the legacy server contains important videos

- Isolate it from unnecessary public access.
- Preserve a snapshot before making changes.
- Export a logical database dump.
- Copy the complete media directory, configuration, custom plugins/themes, and Encoder/live settings.
- Build a fresh supported AVideo server.
- Restore into a private test environment and perform required migrations in order.
- Rotate every old/default credential and test the new backup before cutover.

| Common question | Answer |
| --- | --- |
| Can I reuse the old default password? | No. Anyone who read the old guide may know it. |
| Can I update only PHP? | No. Application, plugins, database, web server, and operating system must be compatible together. |
| Can I copy the old `videos/` folder? | Preserve it, but restore/migrate with the matching database and configuration so records and files stay consistent. |
