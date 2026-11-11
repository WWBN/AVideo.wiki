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

The Encoder source defines states including `queue`, `downloading`, `downloaded`, `encoding`, `packing`, `transferring`, `fixing`, `done` and `error`. These names describe Encoder jobs, not identical Streamer video statuses. Read the [Encoder source references](https://github.com/WWBN/AVideo/wiki/Technical-Reference-Index) for exact transitions.

## Streamer callback contracts

| Entry point | Role and checks to trace |
| --- | --- |
| `objects/aVideoEncoderChunk.json.php` | Incoming transfer/chunk workflow and job/video association |
| `objects/aVideoEncoderReceiveImage.json.php` | Incoming generated image workflow |
| `objects/aVideoEncoderNotifyIsDone.json.php` | Authenticated completion, video update, completion hooks and successful-completion marker |
| `objects/aVideoEncoderLog.json.php` | Job-associated progress/log communication |
| `objects/aVideoEncoderAlert.json.php` | Monitor alert delivery to the Streamer-owned recipient |

The completion handler uses a per-video nonblocking lock. Concurrent completion can return `completion_in_progress`. A successful-completion marker is written after the operation; a previous incomplete timestamp is not accepted as proof that hooks finished. `completion_failed`, destination availability and upload access need separate diagnosis.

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

Record Streamer video ID, Encoder job ID, source URL identity without tokens, intended formats, timestamps and the actual callback result. Then check input reachability, process exit/progress, output media, transfer, completion hooks and final playback separately.

The Encoder's own monitor cron detects slow/failed/stuck work and asks the job's Streamer to deliver email. A queue waiting behind a conversion is not automatically a stalled queue. Real conversion, multi-Streamer callbacks and audiovisual playback were not exercised by documentation generation.
