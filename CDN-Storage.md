# AVideo CDN Storage

CDN Storage moves supported video files from the AVideo server to managed remote storage and delivers them through the CDN. AVideo and its database remain on your server.

## When it is useful

| Need | How CDN Storage helps |
| --- | --- |
| The local video disk is filling | New or selected videos can be stored remotely |
| The library must grow without repeated disk migrations | Capacity follows paid usage instead of one local disk size |
| Viewers are in several regions | Stored media is delivered through the CDN |
| Extra regional copies are required | Optional replication can be selected when creating the storage zone |

Storage, replication, and viewer delivery are separate usage items. Prices can change; check the [current CDN price page](https://streamphp.com/marketplace/CDN/prices) before estimating cost.

## Configure it in the UI

1. In the [AVideo Marketplace](https://streamphp.com/marketplace/), open the CDN service for the correct site.
2. Create the storage zone and select its main region.
3. Select replication regions only after reviewing cost and recovery needs. A selected region may not be removable later.
4. In AVideo, open **Admin → Plugins → CDN → parameters**.
5. Enable `enable_storage` and enter the private storage values supplied by the service.
6. Decide whether new videos move automatically and whether uploaders can choose storage.
7. Save, then upload one short test video through the Encoder.
8. Confirm remote status, playback, seeking, HLS qualities, subtitles, privacy, and deletion before moving production content.

![Choose storage and replication in the CDN dashboard](https://user-images.githubusercontent.com/18009293/168800418-47781b06-f10e-4694-a255-233c098eed0f.gif)

![Enable storage in the AVideo CDN plugin](https://user-images.githubusercontent.com/18009293/168801186-7aa758c7-46f2-4702-8682-6631103fa8e8.png)

| Parameter | Purpose |
| --- | --- |
| `enable_storage` | Enables remote-storage handling |
| `storage_autoupload_new_videos` | Moves supported new videos automatically |
| `storage_users_can_choose_storage` | Shows the storage choice to permitted uploaders |
| `storage_keep_original_files` | Retains supported original files according to the plugin workflow |
| `storage_hostname`, `storage_username`, `storage_password` | Private storage connection values |
| `storage_pullzone` | Optional custom delivery URL; multiple URLs use semicolons |

Keep every storage credential private.

## Move an existing video in the UI

1. Open **Video Manager**.
2. Find the video and select **CDN Storage**.
3. Start the synchronization/move shown in the dialog.
4. Wait until the status no longer says **Moving**.
5. Test the video while signed out before removing any recovery copy.

## MP4 compared with HLS transfers

| Format | Transfer characteristic |
| --- | --- |
| MP4 | Usually one large file per quality |
| HLS | A playlist plus many small segment files; transfer can take longer |

Do not estimate a migration from one old speed test. Server load, file count, disk performance, and distance to the storage region all affect transfer time.

## Replication is not a complete backup

| Protection | Covers |
| --- | --- |
| CDN replication | Supported remote media availability in selected regions |
| AVideo backup | Database, configuration, plugin settings, themes, and recovery history |

Keep a separate tested backup. See [Backup and CDN Storage replication](Best-Practices-for-Backup-and-CDN-Storage-Replication).

## Common questions

**Why is the video still local?** Automatic upload may be disabled, the transfer may still be running, or the file/format may not be eligible.

**Why does playback work for administrators but not visitors?** Test CDN hostname access, HTTPS, privacy rules, and the browser's failed request while signed out.

**Can I use FTP to inspect the storage?** The service exposes the configured storage host, username, and password for supported access. Use a trusted computer and do not change files manually unless you understand the AVideo database state.

**Can someone plan or perform the migration?** Managed storage setup and migration assistance are available through [professional support](mailto:developer@streamphp.com).
