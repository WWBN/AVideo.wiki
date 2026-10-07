# Ubuntu 16.x / AVideo 3.x Installation — Archived

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

This guide has been retired. Ubuntu 16.x and the referenced AVideo/YouPHPTube version are obsolete and should not be exposed to the internet.

Do not copy package, PHP, database, `youtube-dl`, permission, or web-server commands from the old guide into a current server.

- New installation: [Install AVideo on Ubuntu 24.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform)
- Existing legacy site: [Back Up and Restore AVideo](How-to-make-a-backup), then plan a staged migration to a fresh supported server

Do not attempt a direct in-place jump without matching backups of files, media, configuration, and database.

## Historical scope

This page was written for AVideo/YouPHPTube 3.x or older. It described a LAMP/FFmpeg installation for an application and operating-system generation that is now several major migrations behind.

| Term from the old guide | Meaning | Migration note |
| --- | --- | --- |
| LAMP | Linux, Apache, MySQL, and PHP | Replace the whole obsolete package generation on a fresh supported host |
| FFmpeg | Converts video and audio | Output profiles and codecs must match the current Encoder |
| Git clone | Downloaded the Streamer/Encoder source | Preserve local/custom files before moving to a clean current checkout |
| Rewrite module | Let Apache route friendly URLs to AVideo | Recreate it in the current virtual host; do not copy an entire old Apache file |
| `youtube-dl` | Imported remote media | Replace it with the current yt-dlp workflow for authorized content |

## Safe migration outline

| Stage | Beginner explanation |
| --- | --- |
| Preserve | Snapshot the old host; dump the database; copy media, configuration, plugins, themes, Encoder/live settings |
| Inventory | Record exact versions, custom code, domains, storage, Scheduler jobs, e-mail, and payment integrations |
| Rebuild | Create a fresh supported server instead of layering new packages over the legacy host |
| Migrate | Restore to a private test copy and apply supported application/database migrations in order |
| Verify | Test users, privacy, playback, uploads, live, mail, payments, storage, and backups |
| Cut over | Stop writes, perform the final synchronization, change traffic, and keep a rollback window |

Do not reuse the original default/example credentials, old `youtube-dl` binary, or `chmod 777` recipes.
