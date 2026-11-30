# Technical storage and media delivery

Audience: developers and advanced administrators. Baseline reviewed: 2026-10-29.

## Distinguish the representations

A video has database metadata, a logical filename/path, physical media objects and playback/download URLs. These are related representations, not interchangeable strings. Use the existing Video/storage/plugin helpers to resolve them.

| Backend | Technical reference | What to verify |
| --- | --- | --- |
| Local media | Core Video/file helpers in the source references | Actual storage root, mount, file and generated URL |
| S3-compatible | [AWS_S3](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-AWS_S3) | Endpoint, bucket/key, object availability, access mode and generated URL |
| Backblaze B2 | [Blackblaze_B2](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-Blackblaze_B2) | Object key, public/private path and authorized URL |
| FTP storage | [FTP_Storage](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-FTP_Storage) | Transfer destination and separately configured delivery address |
| AVideo Storage | [YPTStorage](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-YPTStorage) | Transfer direction, real remote object and local placeholder |
| CDN | [CDN](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-CDN) | Origin, cached response, URL mapping and real backend object |

## Upload and completion hooks

Storage plugins can participate in `onUploadIsDone`, `onEncoderNotifyIsDone`, URL modification and file-delivery hooks. Trace the actual enabled plugin and hook implementation. A finished Encoder transfer can be followed by storage work before the final backend is ready.

Copying or moving one file does not necessarily move every resolution, audio variant, preview or HLS resource associated with a video. Use the backend's existing operations instead of constructing paths from assumptions.

## HLS delivery

Validate master playlists, referenced variant playlists, segments and any encryption keys as one chain. Check relative URL resolution and the actual player's network requests. A 200 response can contain an HTML error page, a placeholder or an incomplete playlist.

The [VideoHLS](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-VideoHLS) integration and live HLS paths have distinct lifecycles. Direct file access, watch-page visibility and download authorization are different layers. Inspect [SecureVideosDirectory](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-SecureVideosDirectory), `xsendfile.php` and the active rewrites when file-layer protection is relevant.

## Local placeholders

YPTStorage can leave small local dummy files for remotely stored media. Test the actual stored object and backend URL before reporting those local files as corrupt. A comparison based only on local size or a local media probe can give the wrong result.

## Rewrites and generated configuration

`videos/.htaccess` has multiple writers: the core security check and Scheduler watchdog use separate templates. A manual edit can be overwritten. Diagnose the active file and the generating templates together, preserving HLS/key/download behavior.

## Marketplace CDN storage billing

The marketplace backend bills storage separately from viewer traffic. This is
independent of the AVideo CDN plugin version: updating the plugin alone does not
deploy a marketplace billing fix.

The marketplace source correction dated 2026-11-27 is in
`marketplace/CDN/standAlone/plugin/YPTCDN/YPTCDN.php`,
`YPTCDN::processStorageUsagePayment`. It uses the current stored size and existing
primary/replica rates, but divides the monthly cost by the number of days in the
**billed UTC day's month**. The billed day remains yesterday; missed days are not
automatically backfilled. For example, USD 6/month for November 30 is USD 0.20,
even when the debit executes on December 1.

`CDN::getStorageZoneUsage` still returns today's estimate. Billing clones its
cached result before recalculating the daily amount, so an administrator view or
account summary reading the same cache keeps today's divisor. After the helper
returns, missing usage, incomplete fields, an invalid provider `StorageUsed` or
an invalid monthly cost stop billing before any wallet read or billing write.
A null size can reach the helper's zero monthly cost but is rejected by billing;
a raw nonnumeric string can throw `TypeError` inside the unchanged helper before
validation and abort the remaining storage loop. The helper also does not validate
unknown replication-region codes, which can be priced as zero after a warning.
These existing helper limitations remain outside this billing fix.
A valid empty storage zone is a zero-cost period that advances
the cursor without moving money. Provider failures remain retryable; if they
persist past the day, investigate the missed period rather than treating it as
free storage or automatically reprocessing history.

These notes describe the corrected local marketplace source; verify its separate
deployment before relying on the behavior. The fix does not recalculate old
charges or remove the day-1 suspension/alert guards. Billing creation and wallet
movement remain separate operations, and this change does not provide a new
concurrency guarantee. Validate with the marketplace's isolated
`tests/test_cdn_storage_billing.php`; never run charge/reprocessing cron jobs as
tests. No marketplace schema or cron change is required.

## Diagnostic sequence

Identify the video's logical filename and backend, locate the real object, resolve the exact playback URL, inspect the response content, follow its dependencies, and test the player. Keep data-transfer failure, stale CDN content, authorization failure and media corruption as separate hypotheses.

Remote-backend and playback flows were not executed by documentation generation. [Troubleshooting](https://github.com/WWBN/AVideo/wiki/Technical-Troubleshooting) explains how to record evidence without exposing signed URLs or credentials.
