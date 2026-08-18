# Update AVideo Safely

An AVideo update may include application files, database changes, dependencies, and plugin updates. Plan a maintenance window for production sites.

> Do not use `git reset --hard`, delete local changes, or overwrite the live directory unless you have confirmed exactly what will be lost and have a tested backup.

## Before the update

1. Read the release/update notes relevant to your current version.
2. Back up the database, `videos/configuration.php`, media, and custom or paid plugins/themes.
3. Copy the backup away from the live server.
4. Record the current commit/version and PHP version.
5. Confirm there is enough free disk space.
6. Pause or account for active uploads, encoding jobs, live streams, and scheduled tasks.

Your path may differ. Confirm it from `systemRootPath` in `videos/configuration.php`.

## Check and update with one paste

After making and copying the backup, paste this block. It updates a clean installation. If it finds a changed or new file, it saves a report and patch next to the AVideo directory, then stops without pulling.

```bash
bash <<'AVIDEO_UPDATE'
set -euo pipefail
cd /var/www/html/AVideo
STAMP="$(date +%Y%m%d-%H%M%S)"
STATUS_FILE="../avideo-local-status-${STAMP}.txt"
PATCH_FILE="../avideo-local-changes-${STAMP}.patch"

git status --short | tee "$STATUS_FILE"
if [[ -s "$STATUS_FILE" ]]; then
  git diff > "$PATCH_FILE"
  echo "Update stopped: local changes were found."
  echo "Review $STATUS_FILE and $PATCH_FILE, and copy any untracked custom files separately."
  exit 2
fi

git pull --ff-only
git status --short
echo "Files updated. Now open the AVideo administration update page and run the offered database updates."
AVIDEO_UPDATE
```

`--ff-only` stops instead of creating an unexpected merge. If it fails, read the message and resolve the branch or local-change problem before continuing.

Local changes may be custom code, emergency fixes, permissions represented as Git changes, or an incomplete previous update. Do not discard them merely to make an update continue. The patch does not include untracked files; copy those separately before deciding what to do.

### WebRTC2RTMP permission-only conflict

An older version of this guide used `git reset --hard` after a conflict involving `plugin/WebRTC/WebRTC2RTMP`. That could erase unrelated local changes. First determine whether Git sees only an executable-permission difference or actual file-content changes:

```bash
cd /var/www/html/AVideo && \
git status --short -- plugin/WebRTC/WebRTC2RTMP && \
git diff --summary -- plugin/WebRTC/WebRTC2RTMP && \
git diff -- plugin/WebRTC/WebRTC2RTMP
```

| Result | Safe next decision |
| --- | --- |
| Only `old mode` / `new mode` appears and the content diff is empty | Record the required executable mode, consider `git config core.fileMode false` for that checkout, then rerun the normal `--ff-only` update and verify the executable afterward |
| Text/binary content also changed | Preserve the file and determine whether it is a local customization or damaged/outdated binary before replacing it |
| A WebRTC process is running | Stop/restart it through its actual service manager during the maintenance window, not with a broad process-kill command |

After updating, confirm the installed WebRTC documentation's required owner and execute permission, then test a real WebRTC connection. Do not apply recursive `chmod 777` permissions.

Do not assume the Encoder is inside `/var/www/html/AVideo/Encoder`. Many installations use a separate `/var/www/html/AVideo-Encoder` directory or another server. Update it in its actual installation directory using its own documentation and backup.

### Update a clean Encoder checkout with one paste

Run this on the Encoder server after backing up its configuration and custom files. The block asks for the real directory and stops if Git finds local or untracked changes.

```bash
bash <<'AVIDEO_ENCODER_UPDATE'
set -euo pipefail
read -r -p "Encoder directory [/var/www/html/AVideo-Encoder]: " ENCODER_DIR
ENCODER_DIR="${ENCODER_DIR:-/var/www/html/AVideo-Encoder}"
cd -- "$ENCODER_DIR"
STAMP="$(date +%Y%m%d-%H%M%S)"
STATUS_FILE="../encoder-local-status-${STAMP}.txt"
PATCH_FILE="../encoder-local-changes-${STAMP}.patch"
git status --short | tee "$STATUS_FILE"
if [[ -s "$STATUS_FILE" ]]; then
  git diff > "$PATCH_FILE"
  echo "Update stopped: review $STATUS_FILE and $PATCH_FILE. Copy untracked files separately."
  exit 2
fi
git pull --ff-only
git status --short
echo "Encoder files updated. Test one short encoding job before reopening uploads."
AVIDEO_ENCODER_UPDATE
```

If the Encoder is on another server, updating the Streamer does not update it automatically. Keep compatible Streamer and Encoder versions and test the complete upload/return path.

## Run application and database updates

After updating files:

1. Open the AVideo administration update/version page.
2. Run the offered database updates in the order shown.
3. Do not manually change the database version to force a script to run.
4. Review plugin updates and run plugin table/install updates only as instructed for those plugins.
5. Clear AVideo cache.

Manually importing an old SQL update file or editing the configuration version can apply changes twice or leave the schema inconsistent.

### Update plugins without losing settings

| Step | What to do |
| --- | --- |
| 1. Inventory | Record enabled plugins, versions, licenses, and business-critical settings |
| 2. Compatibility | Confirm the plugin release supports the new AVideo/PHP version and required dependencies |
| 3. Back up | Include paid/custom plugin files, database, and configuration; keep the copy off-server |
| 4. Install/update | Use the trusted package or supported update method for that plugin |
| 5. Database action | Run **Plugin Tables**, **Install**, or migration only when the plugin instructions request it |
| 6. Test | Use a normal account to test the feature, payment, storage, notification, or other complete workflow |

Do not reset a plugin merely because its version changed. Reset can remove configuration or plugin data. See [Install a Plugin](How-To-Install-a-new-Plugin), [Reset a Plugin](How-to-Reset-an-AVideo-Plugin), and the [Plugin Documentation Index](Plugin-Documentation-Index).

## Test before ending maintenance

Test at least:

- Public home page and administrator login
- Normal-user login and permissions
- Playback of MP4/HLS content used by the site
- A short upload through the Encoder
- Live streaming, if used
- Email/password recovery
- Scheduled tasks
- Payment, subscription, ads, storage, and other business-critical plugins

Check logs during these tests. A page loading successfully does not prove background jobs or permissions work.

## If the update fails

1. Preserve the exact error and relevant logs.
2. Do not continue applying random older SQL scripts.
3. Put the site in maintenance mode if users could create inconsistent data.
4. Restore the matching application files and database from the same pre-update backup.
5. Investigate the failure in a separate copy when possible.

A reliable rollback restores code, database, configuration, and compatible plugins together. Rolling back only the PHP files after a database migration may not be safe.

## Common questions

### Can I update directly through several old releases at once?

Do not assume so. Read the release and migration instructions for the versions between your installation and the target. Very old PHP, database, plugin, or Encoder versions may require an intermediate migration or professional review.

### Why did `git pull --ff-only` stop?

The checkout has local changes, untracked files, a different branch/history, or commits that Git cannot fast-forward. Preserve the report and custom files, identify why they exist, and reconcile them deliberately instead of discarding them.

### Can I update only the files and skip the database page?

Not when the release includes database updates. Files and schema must match. Open the supported update/version page and run only the offered migrations in order.

### Can I change the database version number to make an error disappear?

No. That can tell AVideo that a migration ran when the schema never changed. Preserve the error and restore the matching backup if the migration cannot be completed safely.

### Why did WebRTC or another executable stop working after an update?

First confirm that the required file still exists and compare its documented owner/execute permissions with the pre-update record. Do not solve it with broad recursive permissions such as `chmod 777`; apply only the exact permission required by that component.

### When is the update finished?

Only after the code, database, Encoder, and used plugins are compatible and the test list above passes. A green home page alone is not enough.

See [Back Up and Restore AVideo](How-to-make-a-backup) and [How to Find Errors](How-to-find-errors-on-AVideo-Platform).
