# Clone Site plugin

Clone Site overwrites a destination AVideo site with supported database/media data from a source AVideo site. Use it only for a controlled clone, standby, or migration workflow.

> The destination database is replaced. Destination-only users, videos, comments, settings, and activity can be lost. Back up both sites first.

## Requirements

- Two compatible AVideo installations
- Administrator access to both sites
- Network access between them
- SSH credentials when `useRsync` is enabled
- `rsync` and `sshpass` on the destination/client server for the rsync workflow
- Enough disk/database capacity and a maintenance window

Rsync supports the video directory layout required by HLS. The non-rsync comparison/download workflow does not support HLS according to the plugin documentation.

## Configure it in the UI

1. Enable **CloneSite** on both the source (master) and destination (client).
2. On the destination, open **Admin → Plugins → CloneSite → parameters**.
3. Enter the source site URL and, for rsync, the SSH host, user, port, and password.
4. Enable `MaintenanceMode` when visitors must be kept out during replacement.
5. Save and submit the clone request.
6. On the source, open **Clones Manager** and activate/approve the intended destination.
7. Run one manual clone during a maintenance window.
8. Test login, videos, HLS, images, plugins, and configuration on the destination.

| Mode | Media method | HLS support | Main concern |
| --- | --- | --- | --- |
| `useRsync` enabled | rsync over SSH | Yes | SSH credential and path security |
| `useRsync` disabled | File list and per-file downloads | No | Slower/incomplete for HLS libraries |

The plugin description displays a cron command containing `myKey` for scheduled clones. Treat that key as a secret and use the exact command/path shown by your installation.

## Common questions

**Which site will be overwritten?** The client/destination. Verify both URLs and make a destination backup before starting.

**Why are recent destination changes gone?** A clone is not a two-way merge; the source database replaces the destination database.

**Why are HLS files missing?** Use and verify the rsync workflow, paths, SSH permissions, and destination disk space.

**Is this my only backup?** No. Keep independent versioned backups and test restoration without relying on the source being online.
