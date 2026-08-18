# Choose where AVideo stores videos

Choose storage by library size, existing infrastructure, delivery needs, backup plan, and who will operate it. Test with disposable MP4 and HLS videos before moving a production library.

## Storage comparison

| Option | Good fit | Main responsibility | CDN included |
| --- | --- | --- | --- |
| Local disk | Small site on one server | Monitor space, disk failure, backup, and bandwidth | No |
| Attached disk | More local capacity on the same server | Mounting, permissions, failure recovery, and migration | No |
| Self-managed AVideo Storage | Team operating several storage servers | Servers, networking, updates, monitoring, and backups | No |
| FTP Storage | Existing remote web/FTP infrastructure | Secure transfer, capacity, URLs, and availability | No |
| S3-compatible storage | Existing object-storage account | Provider setup, requests, permissions, delivery, and cost | Depends on provider/setup |
| Backblaze B2 | Existing B2 account | Buckets, application keys, delivery, and cost | Depends on setup |
| AVideo CDN Storage | Managed storage integrated with the CDN plugin | Usage credit, region choice, transfer checks, and backup | Yes |

## Where each option is configured

| Option | AVideo UI or guide |
| --- | --- |
| Local/attached disk | Server filesystem; see [move videos to another disk](Can-I-store-my-videos-in-another-location) |
| Self-managed AVideo Storage | [YPTStorage plugin](YPTStorage-Plugin) |
| FTP | [FTP Storage plugin](FTP_Storage-Plugin) |
| S3-compatible | [AWS S3 plugin](AWS_S3-Plugin) |
| Backblaze B2 | [Blackblaze B2 plugin](Blackblaze_B2-Plugin) |
| CDN Storage | **Admin → Plugins → CDN**; see [CDN Storage](CDN-Storage) |

## Important differences

- Remote storage does not replace the AVideo database or configuration backup.
- HLS contains many small files; confirm that the selected plugin supports transfer, authorization, cleanup, and seeking.
- A storage provider and a CDN solve different problems unless the chosen product explicitly combines them.
- Keep the original media until playback and deletion have been tested from the new location.

## Before moving existing videos

1. Back up the database, configuration, and media.
2. Record the current storage/plugin settings.
3. Test one disposable MP4 and one HLS video.
4. Check playback, seeking, qualities, subtitles, thumbnails, privacy, and deletion while signed out.
5. Move a small batch and verify it before continuing.
6. Keep a recovery copy until restoration has also been tested.

For administrators who do not want to operate storage infrastructure, [AVideo CDN Storage](CDN-Storage) is the managed option. Planning and migration assistance are available through [professional support](mailto:developer@streamphp.com).
