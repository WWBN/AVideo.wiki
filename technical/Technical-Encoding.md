# Technical encoding and media processing

Audience: developers and advanced administrators. Baseline reviewed: 2026-10-29.

## Components and artifacts

The Web Encoder is a separate application with its own configuration, database, queue, streamers and administration. One Encoder can serve several independent Streamers. Queue/job state, account credentials and callbacks must remain associated with the correct originating Streamer.

Local Encoder prepares files on the user's computer and uploads finished media. It does not implement the Web Encoder's server-side utility endpoints or take over jobs automatically submitted by Streamer plugins. See the [basic Local Encoder guide](https://github.com/WWBN/AVideo/wiki/Local-Encoder).

## Queue and completion chain

1. A user or server workflow submits work associated with a destination Streamer/video.
2. The Encoder obtains the input and executes the selected format/conversion workflow.
3. Generated media and previews are transferred to the destination.
4. Streamer callbacks update metadata/state and dispatch completion hooks.
5. Storage/publication hooks can continue work after transfer. Playback must be checked against the final delivery backend.

### Queue input sources (`view/queue.php`)

`Encoder::downloadFile()` saves a job's input as `videos/<queue-id>_tmpFile.<ext>`, and the Encoder serves `videos/` publicly, so whatever it fetches can be read back. Since the GHSA-96v7-pc9h-f4w7 fix, `view/queue.php` validates the source of a new job (`getQueueSourceFileURI()`, `isQueueDownloadLinkAllowed()` in the Encoder's `objects/functions.php`):

- An http(s) `fileURI` must pass `getExternalHttpUrlForShell()`, which removes the URL brackets before validating an IPv6 literal. With `allowPrivateNetworkURLs` on (the default, so the Encoder can reach a Streamer on a private network), a private, loopback or unresolvable address is accepted only on the job's own Streamer host and port (`streamers.siteURL`, where `Video::queue()` sends `videos/original_*` from), except for explicit `trustedPrivateDomains` configuration honored by the existing helper. Ports 80 and 443 count as the same, so an http → https redirect still works.
- A `fileURI` that contains the Encoder's own `webSiteRootURL` is refused: `downloadFile()` would move that file out of the Encoder's `videos/`. Encoder uploads (`view/upload.php`) create those jobs without this endpoint.
- Any other `fileURI` is a Bulk Encode path. It needs `Login::canBulkEncode()`, an extension from `$global['allowed']` (the same list `view/listFiles.json.php` uses), and a location outside the Encoder's `videos/`, which holds `configuration.php` and other Streamers' job files.
- For `videoDownloadedLink`, the Web Encoder checks the initial HTTP(S) or FTP(S) destination at submission and again before a fresh download. Import Video checks it before metadata lookup. HTTP(S) uses the Streamer's host exception described above. FTP(S) does not inherit that exception. Direct HTTP image paths are rejected. Extractors can follow redirects and make additional requests independently. Restrict network egress separately.
- At download time, `downloadQueueSourceURL()` checks each `fileURI` URL **before connecting**, with automatic redirects disabled. It resolves relative, protocol-relative and query-only targets and makes at most `http.max_redirects` requests (20 by default), keeping the default stream/TLS options. Remote URLs of jobs queued earlier are checked the same way.
- Retained inputs are reused only for the same `streamers_id`; matching another account's `fileURI` does not authorize reuse. `getFromFileURI()` requires a positive Streamer identity and `downloadFile()` supplies the job's identity.
- Re-queuing an existing job (`id` set) follows the `view/deleteQueue.php` rule: an Encoder admin, or the job's own Streamer.

### Upload validation

The Web Encoder checks the destination of anonymous link previews (`getLinkInfo`) before invoking metadata tools. The general private network setting does not grant these previews access to internal hosts. Administrators can list a specific trusted host in `trustedPrivateDomains` when a private integration requires it. This exception is shared with other URL checks.

For an Internet-facing Encoder that only processes public media, set `$global['allowPrivateNetworkURLs'] = false;` before the Encoder loads `objects/include_config.php`. Verify live thumbnails, EPG, remote inputs and login for every connected Streamer before rolling out this setting. The restricted deployment branch uses this default when no value is configured. The standard branch still defaults to allowing private network URLs. If a site restores its Encoder from a scheduled snapshot, update the saved code and the matching Encoder database together or a restore can undo the upgrade.

- Update the Web Encoder and Streamer independently. The Web Encoder checks upload permission before staging chunks and inspects the assembled prefix for script content. Apache blocks direct access to `videos/chunk/` through the Encoder's `.htaccess`. Apply equivalent restrictions on other web servers. Use the authenticated download URL returned by the uploader.
- The Web Encoder checks local uploads with fileinfo when available and requires an audio or video stream from ffprobe before creating a job. Keep ffprobe available to the PHP worker. The Streamer checks incoming file content before replacing media. The initial metadata request still uses `first_request=1`.
- When `disableAdvancedConfigurations` is enabled, the Streamer allows four new Encoder entries per authenticated user per ten minutes by default. Configure `$global['demoEncoderCreationsPerTenMinutes']` to adjust this limit. Existing video deliveries and recognized queue retries do not consume new slots.

The host check and the request resolve DNS separately. `$global['forceStreamerSiteURL']` replaces the address used for the host comparison. Coverage: the Encoder's `tests/encoder-queue-source-regression.php` (queue endpoint with stubs, real loopback HTTP transfers, the real `Encoder::getVideoFile()`, a mocked cache query); it does not exercise real encoding or publication.

The Encoder source defines states including `queue`, `downloading`, `downloaded`, `encoding`, `packing`, `transferring`, `fixing`, `done` and `error`. These names describe Encoder jobs, not identical Streamer video statuses. Read the [Encoder source references](https://github.com/WWBN/AVideo/wiki/Technical-Reference-Index) for exact transitions.

## Streamer callback contracts

| Entry point | Role and checks to trace |
| --- | --- |
| `objects/aVideoEncoderChunk.json.php` | Incoming transfer/chunk workflow and job/video association |
| `objects/aVideoEncoderReceiveImage.json.php` | Incoming generated image workflow |
| `objects/aVideoEncoderNotifyIsDone.json.php` | Authenticated completion, video update, completion hooks and successful-completion marker |
| `objects/aVideoEncoderLog.json.php` | Job-associated progress/log communication |
| `objects/aVideoEncoderAlert.json.php` | Monitor alert delivery to the Streamer-owned recipient |

The five callback paths `aVideoEncoder.json.php`, `aVideoEncoderLog.json.php`, `aVideoEncoderNotifyIsDone.json.php`, `aVideoEncoderReceiveImage.json.php` and `aVideoQueueEncoder.json.php` retain their automatic origin-check exemption when no Streamer session cookie is present; the Web Encoder sends none. With that cookie, the normal `autoCSRFGuard()` origin check applies because `useVideoHashOrLogin()` can use the browser session (GHSA-whh2-8p2q-5598). It accepts the configured site/CDN, headerless loopback calls and AVideo User-Agents. The Local Encoder keeps cookies and sends `AVideoEncoder local-encoder/...`, so it passes. Explicit operator bypass settings remain available.

`User::loginFromRequest()` turns off the origin check (`bypassSameDomainCheck`) only for credentials that were verified in that request. With an existing session, the `user`/`pass` sent must verify to that same account; wrong credentials, or another account's, leave the check on. After a fresh login the request's own account is verified again, because login creates a session cookie before the guard runs. A password check made while restoring a remember-me login does not count. A remember-me login is restored before the guard too (`adminSecurityCheck()` in `objects/include_config.php` calls `User::isAdmin()` on every request), so its new session cookie also gets the normal check. A third-party client using only a Streamer cookie needs a trusted site/CDN origin or an AVideo User-Agent; a client with verified same-account credentials continues to work. Coverage: `tests/Security/EncoderCallbackCsrfSessionTest.php` and `tests/api-set-csrf-guard-regression.php`.

The completion handler uses a per-video nonblocking lock. Concurrent completion can return `completion_in_progress`. A successful-completion marker is written after the operation; a previous incomplete timestamp is not accepted as proof that hooks finished. `completion_failed`, destination availability and upload access need separate diagnosis.

### Local Encoder completion recovery

Reviewed 2026-11-24 against the uncommitted Local Encoder worktree, Streamer `56c375685db72592f2d75f74f5f3ec6daa88b0bc` plus local cache changes, and the independently versioned Web Encoder `63457042566fd47748edb01da56ffe9666f0c9d9` (reference only). These are source review baselines, not release or deployment claims.

Local Encoder's `files_sent` checkpoint means all primary video media arrived; `extras_sent` means auxiliary transfers also finished. It never sends `fail=1` after the first checkpoint, even on MP3/image failure or cancellation, because Streamer `Video::setAutoStatus()` would turn a complete video into encoding error `x`. MP3 extraction remains best effort; MP3 transfer and image rejection/transport failures retain work for retry. Web UI retries resume before probing or choosing a new format, preserve the original video ID/plan and skip registration. A completed transfer can be confirmed even if local source/output files have since disappeared.

`AVideoClient.notify_done()` requires explicit `error: false`. It polls `completion_in_progress` against a four-hour monotonic deadline and retries disconnected/read-write/gateway failures up to eight times with 15/30/60/120-second backoff. HTTP 500 is surfaced immediately: the marker is written after both hook groups, and `afterNewVideo` implementations such as SlackNotify/DiscordNotify can send duplicate notifications if interrupted and replayed. The same risk remains for ambiguous transport failures; this is recovery with a successful-completion marker, not an exactly-once plugin transaction. Third-party hooks require their own idempotency strategy.

The web worker checks cancellation during backoff and while a completion request is in flight. A daemon request thread allows local cancellation without waiting for the long HTTP read timeout; closing the client ends local ownership, but the server's authorized hook may continue (`ignore_user_abort(true)`). Cancellation must neither roll back remote storage nor send `fail=1`. CLI interruption follows the same media-receipt rule.

Completion retries use the current same-account login and an empty video hash, avoiding replay of a revoked/expired job hash. Access codes `streamer_access_denied` and `destination_unavailable` are preserved and translated. The latter conflates deletion with lost edit permission, so Local Encoder does not silently create a replacement destination. Restore access and retry, or explicitly add a new video after confirmed deletion. Video hashes must not enter API/SSE, logs or CLI output.

Coverage: Local Encoder `tests/test_avideo_client.py`, `tests/test_server.py`, `tests/test_cli_import.py` and `tests/test_errors.py`. Real long-running CDN/FTP hooks, older Streamers and playback remain integration checks; mocked tests do not prove remote storage continuity. See [cache maintenance](https://github.com/WWBN/AVideo/wiki/Technical-Maintenance#php-opcode-cache-and-long-requests).

The alert callback deliberately does not return video identity fields: `Encoder::sendToStreamer()` interprets those fields as job/video updates. Its system-alert path can use an unsaved job object. Adding an apparently convenient response field can therefore alter persistence.

### Encoder job hash and login identity

Review date: 2026-11-11. The issuer-binding changes described here are local, uncommitted Streamer changes based on `da1da205608d57b1e695a7fad8288a2f5f9a0e0f`; Encoder callers were inspected at `11138ba5d82b478cda1b96295a1098b1eea49889` without Encoder source changes. This is not a released-version boundary.

`Video::getVideoIdHash()` binds an Encoder job credential to its destination video and the owner's current password. When an account is logged in, the payload also carries `issuedTo` and that account's password fingerprint. A Videos Admin encoding another account's video receives a hash for the Videos Admin; replaying it without a session must not authenticate as the video owner. Existing authenticated sessions retain the normal `User::login()` behavior.

`useVideoHashOrLogin()` resolves the validated video ID and issuer together through `Video::getVideoIdHashIssuedTo($hash, &$videos_id)`. Two separate validity checks can disagree at expiry; treating an invalid issuer lookup as a legacy hash would incorrectly fall back to the owner. Password fingerprint queries bypass the per-request `sqlDAL::readSql()` cache so a password change is visible to later checks in the same request. Either account's password change invalidates the hash on a subsequent validation; this does not itself revoke an already authenticated session.

Hashes without `issuedTo` retain owner login until their existing 24-hour expiry. The owner fingerprint formula, including the `no-owner` placeholder, remains unchanged. For an ownerless video, `useVideoHashOrLogin()` still tries request credentials before considering the issuer. Do not assume a hash-only ownerless callback can establish a session.

`EncoderJobStatus::inspect()` checks destination edit and upload access and renews the hash. The Encoder keeps it in that job's `return_vars`, associated with its `streamers_id`, and can then omit `user/pass` from supported callbacks for five minutes after preflight. This introduces no Encoder-wide account or single-Streamer binding. Video alert recipients and storage selection still come from the video's owner, rather than the hash issuer.

`tests/Security/VideoIdHashIssuerTest.php` covers issuer login, expiry between checks, password revocation with a simulated request cache, legacy fingerprints, ownerless fallback and preflight renewal for owner/admin/Videos Admin. These extracted-source tests do not replace real upload, conversion, publication, storage and multi-Streamer HTTP tests.

## Direct local MP4 import

Review date: 2026-11-11. These ownership checks are local, uncommitted Streamer changes based on `069557e55f804346bf6ef4c0a5f1b44bfe1a0d9f`, reviewed for GHSA-g69x-xc9q-2g2v. No released-version boundary is implied.

`objects/listFiles.json.php` and `objects/import.json.php` require upload access and an enabled Direct Import Local Videos feature. Their existing `realpath()` containment checks run before `Video::canImportFromVideosPath()`. The ownership guard runs before directory listing, description reads, copying and deletion. The first directory under the resolved `videos/` root is matched to an exact database filename; a matching video requires `Video::canEdit()`. This preserves owner, admin, Videos Admin and other edit access already granted by that helper. Unknown staging directories remain available to uploaders, and listing `videos/` itself is unchanged.

For a flat MP4 in `videos/`, the guard checks its stem and a version with one terminal resolution suffix removed (numeric, HD/SD/Low, offline or legacy `res` notation). Every matching video must be editable. Do not run directory keys through `getCleanFilenameFromFile()`: it removes tokens and dots inside legacy names, causing both ownership bypasses and false staging refusals. The guard uses prepared `sqlDAL` queries, respects native path separators and distinguishes case on POSIX hosts even when the database collation is case-insensitive.

**Unresolved review blocker:** `Video::getPaths()` itself applies `getCleanFilenameFromFile()` to the stored filename when selecting a media directory. For example, database key `Trip_HD_YPTuniqid_5a1b2c3d4e5f6.12345678` produces directory `Trip_YPTuniqid_5a1b2c3d4e5f6.12345678/`. The exact-name guard does not associate that directory with the legacy row, and a source-level reproduction returns `canEdit = false` but `canImportFromVideosPath = true`. The initial proposed guard also misses this case. The patch is not ready to merge as a complete ownership fix. Resolving canonical storage aliases requires an authoritative directory-to-video mapping or a bounded, collision-aware legacy lookup; scanning every video on each staging import has not been approved or implemented.

`tests/Security/ImportMP4OwnershipTest.php` covers permissions, legacy names, flat-file variants, staging collisions, separator/case behavior and in-memory execution of both endpoints before file operations. These tests do not validate real filesystem permissions, final-component symlinks, HTTP responses, or upload/publication hooks. A symlinked `videos/` root is canonicalized by the existing endpoint checks; those checks resolve the source directory, not the final MP4 or sidecar symlink. The existing listing prefix also uses literal `/`, so native Windows listing compatibility remains a separate, pre-existing limitation.

## FFmpeg and preview services

Streamer conversion helpers live in `objects/functionsFFMPEG.php`; binary selection and argument construction are part of the contract. Encoder conversion/transfer code belongs to the Encoder repository. Do not infer one component's implementation from a similarly named file in the other.

Seek sprites, poster images and animated previews are different artifacts. [VideoThumbnails](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-VideoThumbnails) validates sprite content and polls in a background worker. The Encoder can return a placeholder while work runs; matching image dimensions alone do not prove that the real sprite is ready.

## Diagnose by stage

### Local-file conversion fails with `Option user_agent not found`

`get_ffmpeg()` supplies an HTTP user agent for remote inputs. `replaceFFMPEG()` must remove it after replacing the executable when the input is a local file. Otherwise the `Encoder::exec()` fallback used by PHP builds without `pcntl_fork` reintroduces that HTTP-only option immediately before execution. This also affects PHP CLI workers launched from such a web installation.

Check the FFmpeg exit status and require a declared, validated output before packing HLS. A failed conversion must not become a successful ZIP merely because the master playlist and separately extracted audio exist. An uploaded master playlist alone does not establish that its video variants or segments exist on storage. Coverage: Encoder `tests/encoder-local-input-regression.php`, run with `-d disable_functions=pcntl_fork`; it exercises the actual fallback with real FFmpeg and rejects failed/empty HLS packaging. Earlier incomplete uploads require re-encoding from a retained source before scheduling again.

Record Streamer video ID, Encoder job ID, source URL identity without tokens, intended formats, timestamps and the actual callback result. Then check input reachability, process exit/progress, output media, transfer, completion hooks and final playback separately.

The Encoder's own monitor cron detects slow/failed/stuck work and asks the job's Streamer to deliver email. A queue waiting behind a conversion is not automatically a stalled queue. Real conversion, multi-Streamer callbacks and audiovisual playback were not exercised by documentation generation.
