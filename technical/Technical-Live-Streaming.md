# Technical live-streaming chain

Audience: developers and advanced administrators. Baseline reviewed: 2026-10-29.

## Follow the whole session

| Stage | Evidence |
| --- | --- |
| Ingest | RTMP publish/end callbacks, actual Nginx listeners and live-session history |
| Live conversion | Relevant FFmpeg process/log, input/output codecs, speed and continuity |
| Playback | Master and variant HLS playlists, segments, keys and actual client playback |
| Restream | Separate process/log/progress and destination state for each configured target |
| Recording | Physical file, start/end/duration, recording callback and storage location |
| Post-processing | Encoder job, transfer/completion result and published video variants |

The Live plugin coordinates the external server; it does not itself implement RTMP ingest. Discover the real Nginx binary/configuration. A custom installation can use `/usr/local/nginx`; the distribution service unit is not sufficient evidence of that installation's health.

## Publish, recording and restream

`plugin/Live/on_publish.php` processes an incoming publish and invokes `Live::_on_publish()`. The latter can request automatic restream via `restreamInBackground()` and dispatch the `on_publish` plugin hook. [SendRecordedToEncoder](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-SendRecordedToEncoder) can start recording with `Live::controlRecordingAsync()`.

Background restream startup matters because destination checks/startup can delay the recording hook when executed synchronously. The current background helper has platform/exec fallbacks; trace the actual server platform rather than assuming the same scheduling behavior everywhere.

Recording control, record completion and subsequent encoding are distinct events. A reconnect can belong to an existing history session while producing a separate physical recording. Compare files with publish events rather than assuming one history row equals exactly one recording.

## Restream lifetime and identity

Restream sources can remain reloadable after ingest stops. Distinguish a normal source-end condition from a failure during an active broadcast. Process cleanup must identify the current relay and its actively written log; a stale log for the same source URL can belong to an older process.

Each destination needs its own assessment. A local FFmpeg process proves that sending was attempted, not that a remote platform accepted/playable/archived the broadcast. Playlist-scheduled relays are separate from individual restream destinations and must retain their own process identity.

Destinations connected through restream.ypt.me (OAuth) get their key from `getLiveKey.json.php`, which asks restream.ypt.me `get.php`; for YouTube that call creates a broadcast (new video ID, auto-stop on). `restreamer.json.php` sends the live history ID with every key request and, except for a manual panel **Start**, `reuseBroadcast=1` (`getLiveKeyBroadcastReuseQuery()`). The Streamer keeps the returned `broadcast_id` per destination and history ID in the temporary cache (`LiveRestreamYouTubeBroadcast/`) and sends it back as `reuse_broadcast_id`; restream.ypt.me returns the same stream key while that broadcast is `live`/`liveStarting`/`ready`/`testing`/`testStarting`. A confirmed ended, missing or otherwise unusable broadcast takes the creation path, including 404 and the specific 403 `insufficientLivePermissions` response after an OAuth account change. Other lookup exceptions (including temporary errors and quota errors) propagate to the existing bounded token-refresh retry and then return an error, rather than silently creating a different video. Older restreamers or restream.ypt.me versions skip the reuse and keep creating a broadcast per request.

Reviewed locally on 2026-11-15, with changes uncommitted in both `AVideo` and `Restreamer`. The broker advertises `broadcast_status_check_supported`; an updated Streamer adds its own `broadcast_validation_supported` marker. Both are needed for a reused broadcast's post-start check. After FFmpeg launch and an eight-second warmup, the restreamer makes one status request through the Streamer, bound to the cached destination/history/broadcast ID. The Streamer uses the broker's separate, read-only `youtube_broadcast_status.php` URL: a broker without that endpoint returns an error/404 instead of accidentally creating a broadcast. Status queries never save broadcast cache records or return stream credentials. Unknown, malformed, failed, mismatched or non-complete status responses do not stop a relay. Only confirmed `complete` allows a replacement key and one restart; the relay feeding the ended broadcast is stopped before that restart (`stopAutomaticRestreamLaunch()`, which also reaches a remote FFmpeg executor; that executor refuses a new launch while the same keyword is still running). Failed replacement preparation stops that ended relay so the existing watchdog can retry. Consumed validation entries bound the additional check across source/protocol retries, and other destination keys are preserved. A manual Stop observed during validation prevents the restart. No continuous YouTube polling was added, and auto-stop remains enabled. This mitigates the startup race; it is not a guarantee of remote playback or of detecting later destination-side changes.

Broadcast records still contain only `broadcast_id` and `saved_at`. Writes now use `ObjectCacheMaintenance::write()` (atomic replacement and the site's shared byte/file admission limits). Expired reads are refused, and normal object-cache maintenance expires numeric `<destination>_<history>.json` files directly inside `LiveRestreamYouTubeBroadcast/`, including records written by the earlier implementation. Other JSON state is preserved. Retention uses `objectCacheMaxAge` (three days by default); a successful reuse refreshes the record. An unavailable/full cache can lose reuse continuity, so verify cache maintenance and headroom as well as the relay logs.

Validation commands: the Streamer `tests/Unit/LiveRestreamYouTube*Test.php`, `ObjectCacheMaintenanceTest.php`, full Unit/Security suites and PHP lint; in the broker checkout, `php tests/youtube-broadcast-reuse.php`. These use isolated fixtures/mocked Google responses. A real YouTube live with a brief reconnect, interruption near auto-stop, manual Stop/Start and mixed component versions remains required before deployment. Linux FFmpeg/process integration was not run in this local Windows validation.

Manually configured ("Local" provider) destinations get their key from the first branch of `getLiveKey.json.php`. For YouTube URLs it may add `forceProtocol` from the select option `restreamForceProtocolForYouTubeTest` (`{type, value}`); only the plain value is sent, via `normalizeRestreamForceProtocol()` in `restreamProfiles.php`, which `applyRestreamProtocolTestOverride()` also applies to whatever it receives. Before 2026-11-21 the whole option object was sent and the `(string)` cast caused a PHP fatal, an empty restreamer answer (`Restreamer[Empty]`) and no FFmpeg process for every manual YouTube destination. Coverage: `tests/Unit/LiveRestreamProfilesTest.php`.

Deleting a destination (`Live_restreams/delete.json.php`) removes the row only; an FFmpeg relay already running for it keeps sending until it is stopped or the source live ends. Stop it from **Active Lives** before deleting. The restream.ypt.me YouTube OAuth request uses `prompt=select_account consent` so Google shows its account (and brand-channel) chooser instead of silently reusing the browser's active Google session.

## Interactive restream action authorization

Reviewed on 2026-11-09 against the local, uncommitted GHSA-233c-vfmw-6rw9 changes in the Streamer-owned Live plugin. Confirm deployed source independently; no restreamer deployment or live broadcast was exercised by this review.

`LiveTransmitionHistory::isFromUserOrCompany(historyId, userId)` loads the history row through the inherited `ObjectYPT` constructor/load path. It compares the numeric `users_id` and `users_id_company` with a nonzero caller ID; NULL/zero company IDs and nonexistent histories do not authorize an ordinary caller. This matches the owner/company predicate in `getAllFromUser()` used by the Active Lives list. Finished histories remain usable for authorized log requests; this helper is not an active-live filter or a check of the user's current affiliation records.

For non-admins, `getAction.json.php`, `getRestream.json.php` and `getLogContent.json.php` require ownership of both the destination and the history's owner/company scope. When a log ID is supplied, the destination and history are resolved from that log before authorization. `getAction.json.php` builds its signed action URL only after those checks, so denied requests do not mint or log a token before the refusal. Admin behavior is unchanged. The standalone log viewer is a page wrapper; fetching its content still goes through the protected endpoint.

Do not move this interactive authorization into the shared signer or `verifyTokenForAction.json.php`: automatic restream and watchdog recovery can intentionally use a destination belonging to a different account from the live owner. `Live::getRestreamObject()` documents that contract. `restreamInBackground.php` is CLI-only, and the watchdog resolves its histories/destinations from stored active usage. `resendRestreamer.json.php` retains its existing, narrower direct-owner check for non-admins.

Signed tokens remain capabilities accepted by `verifyTokenForAction.json.php`; its existing default validity is 3,600 seconds. The new issuer checks do not revoke previously issued tokens. Keep logs and tokens private.

`tests/Security/LiveRestreamHistoryOwnershipTest.php` exercises the production ownership helper and the three endpoints' authorization/control flow with isolated configuration, identity/data, signing, logging, network, headers and exits. It checks ordinary owners, company accounts, administrators, foreign destinations/histories and log-ID resolution. No installation configuration is loaded and the fixture makes no network calls or file writes. Full validation still needs a real live server: owner/company panel polling and start/stop/log operations, administrative cross-account destinations, automatic publish restream, watchdog recovery and the standalone token callback.

## WebRTC

[WebRTC](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-WebRTC) controls a separate WebRTC2RTMP service. Check its listener, served certificate and child conversion processes. Certificate files renewed on disk can differ from what a long-running process serves. Thread listings are not a reliable count of independent service instances.

## Investigation procedure

Identify the actual session from history, normalize application/host/database time zones and correlate the complete chain. Record start/end/reconnect times and concrete gaps. For recordings, compare duration and beginning/tail coverage with the live; validate stored media and final variants.

Inspection does not authorize restarting services or stopping broadcasts. Authenticated playback, destination viewing/archive and full audiovisual review must be reported as untested when unavailable. See [troubleshooting](https://github.com/WWBN/AVideo/wiki/Technical-Troubleshooting).
