# Ubuntu 18.x Installation — Archived

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

This guide has been retired. Do not use its old PHP, MySQL authentication, `youtube-dl`, repository, or permission commands for a new server.

Use [Install AVideo on Ubuntu 24.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). Migrate an existing legacy site only after a tested [database, configuration, media, and custom-plugin backup](How-to-make-a-backup).

## What this historical guide used to cover

The retired instructions installed the LAMP stack, FFmpeg, AVideo/Encoder files, downloader tools, permissions, database access, and optional live components for a much older application generation. Those package names and authentication defaults are not a current compatibility contract.

| Historical part | Plain-language purpose | What to do now |
| --- | --- | --- |
| LAMP packages | Run the website and database | Use the current supported PHP/package set in the [Ubuntu 24.04 guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) |
| FFmpeg and ExifTool | Read and convert media | Install the versions required by the current Streamer/Encoder |
| Streamer and Encoder clones | Install the public site and video processor | Bring up the Streamer first, then follow [Private Encoder](Private-Encoder) |
| MySQL root-password commands | Change database-administrator authentication | Give AVideo its own randomly generated database account instead of using root |
| Apache rewrite and `.htaccess` | Make AVideo routes work | Configure it inside the verified AVideo virtual host and test Apache before reload |
| `youtube-dl` | Import supported external URLs | Replace it with the current yt-dlp workflow |

## Existing Ubuntu 18.x installations

| Preserve before migration | Why it matters |
| --- | --- |
| Database dump | Users, video records, settings, plugin data, payments, and relationships |
| `videos/configuration.php` | Identifies database/site paths and installation settings; keep it secret |
| Media and thumbnails | The catalog cannot be reconstructed from database rows alone |
| Custom/paid plugins and themes | They may not exist in a clean public checkout |
| Encoder/live configuration | Output profiles, hooks, paths, ports, and recording behavior |

Build a fresh supported server, restore into a private test copy, follow each required database migration, and test critical features before moving traffic. Do not expose the legacy host longer than necessary.

**Should I paste the old PHP repository commands into Ubuntu 24?** No. Repository/package instructions are release-specific.

**Why did MySQL behavior differ from Ubuntu 16?** Ubuntu/MySQL packages changed how the local database administrator authenticates. Do not copy an old `mysqladmin` or `ALTER USER` command without identifying the current database product and authentication method.

**Can I keep Apache and only move AVideo?** Often, but compare PHP modules, virtual host, rewrite/XSendFile, HTTPS, service account, and file paths with the current requirements. Test the restored copy privately first.

**Should I use the old `youtube-dl` command?** No. Use the maintained [yt-dlp instructions](Install-yt‐dlp).
