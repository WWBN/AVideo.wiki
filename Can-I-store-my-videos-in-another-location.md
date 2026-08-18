# Moving the local videos directory to another disk

Yes. AVideo can keep video files on another local disk or use remote storage. Compare the operating work, cost, format support, and recovery plan before choosing.

| Choice | Best when | Main advantage |
| --- | --- | --- |
| [CDN Storage](CDN-Storage) | You prefer managed remote capacity | Storage integrated with CDN delivery |
| Mounted local disk | You already manage server hardware | Full control of one known disk and filesystem |
| Other cloud/object storage | You have staff who manage provider details | Use an existing storage account and operations process |

Read [Storage options](Storage-Options) for the full comparison. The instructions below are only for moving the local `videos/` directory to another mounted disk. This operation can make the site unavailable if the copy is incomplete or the disk is not mounted, so use a maintenance window and keep a rollback copy.

## Before moving data

1. Make and test a database and media backup.
2. Confirm the destination is a permanently mounted Linux filesystem with enough space and inodes.
3. Confirm it supports the permissions and filenames required by AVideo.
4. Record the current owner, group and permissions of `videos/`.
5. Stop uploads, encoding, live recording and any job that writes media.
6. Put the site in maintenance mode or stop the web/worker services during the final synchronization.

Do not use a removable disk or a mount that appears only after AVideo starts.

## Safer migration outline

The examples assume AVideo is at `/var/www/html/AVideo` and the new mounted storage is `/mnt/avideo-data`. Adjust them to your verified paths.

Create the destination, then copy while preserving attributes:

```bash
sudo install -d /mnt/avideo-data/videos
sudo rsync -aHAX --info=progress2 /var/www/html/AVideo/videos/ /mnt/avideo-data/videos/
```

Compare file counts/sizes and perform a final `rsync` after writers are stopped. Keep the original directory as a rollback copy; do not delete it yet.

### Bind mount (preferred for a permanent disk)

A bind mount keeps the application path unchanged. Add an `/etc/fstab` entry only after confirming both absolute paths, then test it with `mount -a`. Configure service ordering so the mount is ready before Apache/PHP/workers start.

### Symbolic link

A symbolic link can also preserve the old path, but web-server security settings and XSendFile paths must allow the resolved destination. Rename the original directory, create the link, and verify it resolves to the intended mounted disk before restarting services.

Do not issue a destructive move/delete command against a path you have not resolved and checked.

## Permissions

Copy the working owner/group model from the old directory. The web service and Encoder need only the access required for their tasks. Avoid `chmod 777` and avoid changing ownership of the entire AVideo source tree.

## Test before cleanup

- Open existing images, MP4 and HLS videos.
- Upload/encode a disposable video and seek through it.
- Check thumbnails, subtitles and downloads.
- Test live recording if it uses the same storage.
- Reboot once and confirm the disk mounts before AVideo starts.
- Simulate or document what operators should do if the disk is unavailable.
- Confirm the new location is included in monitoring and backups.

Keep the rollback copy until after a successful reboot, full test and backup from the new location.

## Common problems

**Videos vanish after reboot:** the disk did not mount, mounted at the wrong path or mounted after the web service. Stop writers before they create a second set of files in the empty mount point.

**Images work but videos return 403:** review resolved-path permissions, Apache/Nginx aliases, XSendFile and SecureVideosDirectory configuration.

**Disk space did not decrease:** open files may still be held by a process, or the original rollback directory still exists. Verify before removing anything.

**Database is on the old disk:** this procedure moves media data only. Do not move MariaDB files with the same steps.
