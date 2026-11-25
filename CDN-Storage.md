# AVideo CDN Storage

CDN Storage moves your video files from your server's disk to AVideo's managed storage and plays them through the [AVideo CDN](CDN-Plugin). AVideo, the database and the images stay on your server.

It is part of the free **CDN** plugin, but the storage and the CDN are paid services from StreamPHP that use prepaid credit (see [Add credit for CDN services](Add-Credits-for-CDN-Services)). Storage, replication and viewer traffic are billed separately; see the [current CDN price page](https://streamphp.com/marketplace/CDN/prices).

## What it stores

- MP4, WebM, MP3, HLS (`.m3u8` and `.ts`), PDF and ZIP files of each video.
- After a video is uploaded and every file is checked, the local copies are replaced by tiny placeholder files that AVideo needs (unless `storage_keep_original_files` is checked). Do not delete these placeholders.
- When you delete a video in AVideo, its files are deleted from the storage too.

## Set it up

1. Set up the [CDN plugin](CDN-Plugin) first.
2. In the CDN panel (**Plugins** → **CDN** row → **CDN** button), create the storage zone and choose its main region. Choose replication regions only after checking the cost: a region may not be removable later.
3. Open **Plugins** → **CDN** → **Edit parameters**, tick **Show Advanced Options**, check `enable_storage`, and enter `storage_hostname`, `storage_username` and `storage_password` shown in the CDN panel.
4. Save, then click **Test Storage** on the **CDN** row. It must say "The default configuration works" and show a link to a test file.
5. Upload a short test video and wait until it is encoded. In **My videos**, its storage label changes from **Local** to **Moving** and then **Storage**.
6. Play it while signed out, in every quality, and seek. Only then move other videos.

![Choose storage and replication in the CDN dashboard](https://user-images.githubusercontent.com/18009293/168800418-47781b06-f10e-4694-a255-233c098eed0f.gif)

![Enable storage in the AVideo CDN plugin](https://user-images.githubusercontent.com/18009293/168801186-7aa758c7-46f2-4702-8682-6631103fa8e8.png)

## Settings

| Setting | What it does |
| --- | --- |
| `enable_storage` | Turns CDN Storage on. |
| `storage_autoupload_new_videos` | New videos move to the storage automatically after encoding. On by default. |
| `storage_users_can_choose_storage` | Users who can upload see the **CDN Storage** button on their own videos. Administrators always see it. On by default. |
| `storage_keep_original_files` | Keeps the local files after upload. Your disk does not get any free space. Off by default. |
| `storage_hostname`, `storage_username`, `storage_password` (advanced) | Storage login from the CDN panel. Keep them private. |
| **Storage Pullzone URL** (`storage_pullzone`, advanced) | Optional custom address for playing stored files. Several addresses can be separated with `;`. Empty uses `https://<storage_username>.cdn.ypt.me/`. |

## Move existing videos

- One video: in **My videos**, click **CDN Storage** on the video. The window shows the files and a button **Upload N files to storage** (or **Download N files to disk** to bring them back). While a video is moving, the window shows its progress log.
- Several videos: select them in **My videos** and use **Storage → Upload selected** (or **Download selected**).

## Daily automatic move (Advanced (server access needed))

The CDN plugin description recommends a daily job that uploads every video still on your disk and frees the space. Open a terminal on the server (SSH) and paste:

```bash
( sudo crontab -u www-data -l 2>/dev/null | grep -v 'plugin/CDN/tools/moveMissingFiles.php'; echo "2 1 * * * php /var/www/html/AVideo/plugin/CDN/tools/moveMissingFiles.php" ) | sudo crontab -u www-data -
sudo crontab -u www-data -l
```

This adds the job to the web server user's schedule (every day at 01:02) without touching your other jobs; the second command lists the schedule so you can check it. Use it only when CDN Storage is enabled.

The job moves active, fans-only and scheduled videos. To also move unlisted videos, add ` 1` at the end of the command; ` 2` moves videos of every status, including inactive.

## Replication is not a backup

Replication keeps copies of the stored video files in other regions. It does not protect the database, `videos/configuration.php`, images or plugin settings, and a deleted video is deleted everywhere. Keep a separate, tested backup; see [Backup and CDN Storage replication](Best-Practices-for-Backup-and-CDN-Storage-Replication).

## Common problems

| Problem | What to check |
| --- | --- |
| **Test Storage** fails | `storage_hostname`, `storage_username` and `storage_password`. The test connects by FTP (port 21), so the server must be allowed to connect out on that port. Video uploads use HTTPS first and switch to FTP only if that fails. |
| A video stays **Local** | `storage_autoupload_new_videos` is off, the move is still running, or no file is eligible. Open **CDN Storage** on the video to see its files and log. Until it moves, its files use your server's disk and bandwidth. |
| Plays for administrators but not for visitors | Test while signed out and check the failed request in the browser's developer tools (F12 → **Network**). Check the account balance. |
| The disk did not get free space | `storage_keep_original_files` is checked, or some files were not uploaded yet (placeholders are created only after every file is confirmed). |

Do not change files in the storage manually: AVideo would not know about the change.

## Common questions

### What does "storage suspended" mean?

Your marketplace balance reached zero. The storage then refuses every request, so the videos stored there stop playing for everyone. Your site, images and videos still on your disk keep working. You receive an e-mail "Your storage ... has been suspended".

Add credit right away ([Add credit](Add-Credits-for-CDN-Services)). The CDN terms say content may be deleted permanently 24 hours after the balance turns negative. The videos play again automatically once the payment is credited. If they still do not play after your payment appears in the **Billing** tab, contact support with your site address.

### Is CDN Storage unlimited?

AVideo sets no size limit. You pay for every GB stored each month, plus replication regions and viewer traffic, so the cost grows with your library. See the [current CDN price page](https://streamphp.com/marketplace/CDN/prices) and keep the balance funded (or turn on **Auto-Recharge**).

### How do I stop using CDN Storage?

Bring the videos back to your disk first: select them in **My videos** and use **Storage → Download selected**, then check that they play. Only then uncheck `enable_storage` or disable the CDN plugin. Your disk needs enough free space for all of them.

Setup and migration help is available through [professional support](mailto:developer@streamphp.com).
