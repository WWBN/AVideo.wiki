# Technical API contracts

Audience: developers and integration maintainers. Baseline reviewed: 2026-10-29.

## Entry points

`plugin/API/router.php` maps the API path into the request's APIName and dispatches GET to `get.json.php`, with POST/DELETE going to `set.json.php`. The entry points load application configuration, merge input and call the API plugin. Method implementations are in `plugin/API/API.php`.

The [API plugin reference](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-API) lists actual named methods and request references. OpenAPI generation/documentation is implemented through the plugin's Swagger files/attributes. Confirm the deployed rewrite/router configuration before using a pretty `/api/...` URL.

## Authentication is method-specific

Several metadata methods are intentionally public. Other operations require an APISecret, a user identity, ownership/capabilities, a video password or another specific condition. Do not assume one authorization model applies to every method.

Bearer-token extraction can populate APISecret. The presence of a valid site API secret is distinct from a particular user's authenticated session and from permission to watch the requested content.

Bootstrap can authenticate user/pass requests through `CustomizeUser::getStart()` and `User::loginFromRequest()` before endpoint code runs. Therefore `User::isLogged()` alone does not establish that this request's supplied credentials were verified. The current code records verified request-credential login separately and allows API entry points to opt into switching an old cookie session to the requested account.

## Response contracts

Treat endpoint URLs, parameter names and response shapes as compatibility contracts for mobile and third-party clients. Additive changes are different from renaming/removing existing fields.

Metadata fields and actual playable source URLs have different access implications. Public metadata support is deliberate in relevant methods. Follow the method's filtering and playback checks rather than imposing an unrelated browser-page contract.

Responses joining user data must follow the current API field-filtering behavior. A computed display name and a raw database user row are different data contracts.

## Video status at playback response boundaries

Reviewed on 2026-11-21 against local, uncommitted Streamer changes for GHSA-m3c9-p37h-4mh3 (core revision `e17d925367fc728d63e1df94afaa2112efce9c83` plus the working diff). `video_file` refuses non-viewable statuses without a valid APISecret unless `Video::canEdit()` or `Permissions::canModerateVideos()` allows the caller. `Video::canViewStatus()` centralizes this status-only rule using `getViewableStatus(true)`: `a`, `k`, `f`, `u`, `s`, and `h` for administrators. Existing watch/plugin and video-password checks still apply; passing the status rule alone does not authorize playback. Request credentials authenticate before the endpoint and therefore preserve owner and company-affiliate previews.

The API video catalog (including cached envelopes and nested series playlists), favorite/watch-later responses, and the core playlist JSON responses opt into status checks through `PlaybackAccess::filterVideoRows(..., true)` / `filterPlayableFiles(..., true)`. The filter reads the video's current status instead of trusting a cached row's status. It preserves metadata and image files while clearing playable media fields. Live rows have no VOD filename and keep their existing handling; a live ID must not be interpreted as a VOD ID. The optional flag defaults to false for existing internal callers. APISecret exemptions remain at the API call sites that already supported them; the core playlist JSON endpoints do not gain a new APISecret bypass.

The directly reachable `plugin/PlayerSkins/seo.php` also checks status before generating its playable sources, while retaining page metadata and its existing watch/password checks. `getOpenGraphVideo()` clears the direct media URL for a denied status, retaining other social metadata. The playlist player's `playListSource` constructor applies the status rule alongside its existing mandatory-group check and APISecret exemption. `getVideosURL()` entries have no `videos_id` key, so `PlayListPlayer::getPlayListData()` and `plugin/PlayLists/embed.php` pass the playlist row's own video ID; before that the check ran on video ID 0, which refused every source to non-staff viewers and never applied the mandatory-group check. Passing the real ID also makes that existing mandatory-group check effective in the playlist player. An embed-type playlist row starts with only its own `videoLink` source instead of reusing the previous row's files. `getMP3ANDMP4DownloadLinksFromHLS()` issues the VideoHLS/CDN download tokens used by `downloadButtons.php`, and returns no options for a denied status, so `download.json.php` never receives a token for such a video. VideoOffline builds its own offline download token and was not changed. `User::canWatchVideo()` remains behaviorally unchanged because owners and internal/plugin consumers use it for non-public videos. This correction does not introduce file-layer URL revocation or change static media delivery; sites needing that protection should use SecureVideosDirectory.

The separately versioned FlixHouse plugin was reviewed at revision `067e525` plus its local changes; it still inherits reported version `1.0`. Its `flixAPIGetVideo()` response checks the current status using the older, existing Video/Permissions helpers so this plugin update also runs on cores without `canViewStatus()`. A denied status retains metadata but returns an empty `stm_url`, false `stm_user_can_watch`, true `stm_is_restricted` and no subscription/PPV purchase requirement. A caller-supplied `users_id` does not grant a status preview. The plugin and core fixes must be distributed from their respective repositories.

`tests/Security/ApiVideoFileStatusTest.php` executes the production status, edit/ownership, response-filter, SEO, OpenGraph, playlist-source, playlist-player loop and download-token decision code with in-memory dependencies, including source entries without `videos_id`, stale status rows, nested media fields, privileged previews and live/VOD ID collisions. FlixHouse's `tests/VideoStatusTest.php` executes its actual response builder with a core fixture that has no `canViewStatus()` method. Native mobile clients, real request-credential login, database integration and storage/CDN/HLS delivery still require integration verification; passing these tests alone does not establish those flows.

## Live rows in category video listings

Reviewed on 2026-11-13 against the local, uncommitted GHSA-75v5-gj76-crfw changes. With `catName` and no `videos_id` or `videoType`, `get_api_video()` can prepend live rows from `getLiveVideosFromCategory()`. These arrays have no `filename`. They now pass through the same `removeSensitiveUserFields()` check as VOD rows before the enrichment loop skips them. A valid APISecret or an authenticated caller matching that row's `users_id` retains the fields; other callers lose exactly the top-level fields in `getSensitiveUserFields()`. `emailVerified` is not in that shared list and remains present.

Public live metadata, `identification`, `UserPhoto`, `images`, `stats` and `videos.m3u8` retain their existing values. The accepted key/HLS behavior is unchanged. `PlaybackAccess::filterVideoRows()` still runs afterward for callers without a valid APISecret. Gallery category pages and channel pages call the live helpers directly and retain their existing server-side rendering behavior. `SectionFirstPage` adds a `videoType` parameter, so its normal sections do not enter this live-row merge branch.

`VideosListCacheHandler` includes `liveUserFieldsFormatVersion` in its catalog key. This excludes older snapshots containing raw live user fields, which otherwise return before the sanitization loop. Existing user, APISecret and request cache partitioning remains in place. Independently cached responses in external clients/proxies need their own expiry or refresh.

`tests/Security/ApiLiveRowUserFieldsTest.php` executes the production loop prologue and catalog cache-key/lookup methods with in-memory dependencies. It covers anonymous and unrelated-user filtering, owner/APISecret exemptions, exact field removal for live/VOD/filename-less rows, retained playback metadata, early continuation and rejection of legacy snapshots. It does not exercise the entire HTTP endpoint, a real database/live server, native mobile clients or third-party frontends.

## Subscribed tag playlists

Reviewed on 2026-11-09 against the local, uncommitted GHSA-3w98-8958-84rh changes. `API::get_api_tags()` returns all tag records, with a playlist envelope only for subscribed tags. An unsubscribed tag retains `videos: []`. A subscribed tag with no remaining videos retains an envelope whose nested `videos` array is empty; selected video ID, indexes, duration and progress are zero, and title/path are empty. Its photo remains the placeholder.

The API requests up to 100 tag rows with `Video::SORT_TYPE_VIEWABLENOTUNLISTED`, restores `id` from `videos_id` because the shared `SELECT v.*, thv.*` overwrites it, and applies `Video::userGroupAndVideoGroupMatch()` when the caller is not an administrator and `isToHidePrivateVideos()` is enabled. The latter follows the active layout's listing setting. The existing `Video::getViewableStatus(false)` rules still apply, including searchable-unlisted status during a search. Filtering occurs after the 100-row query; the API does not promise to fill the result with later visible rows.

Each video row passes through `cleanUpRowFromDatabase()` before playlist enrichment. `video_password` is a presence flag (`''` or `'1'`), never the stored plaintext/hash. The `ApiObject` constructor's top-level cleanup does not recursively protect these nested rows. Metadata added by the playlist converter is generated through the existing Video/Category helpers.

`response[].videos` contains the converter's `videos`, `index`, `nextIndex`, selected `videos_id`, `path`, title and duration/progress fields. The optional `audioOnly` conversion and metadata lookups use actual video IDs. `response[].photo` comes from `response[].videos.videos[0].images.poster`, independently of the selected index. Empty lists use the placeholder. An out-of-range index falls back to zero; removing an unavailable selected video keeps indexes aligned with the remaining array and selection terminates when no playable files remain.

The shared tag query and the website tag/playlist callers retain their existing contracts; do not infer that every website tag-related route applies the same listing and playback rules. The local PayPerView implementation called by the group matcher reads plans and rentals; it does not record a view or charge a payment in this path. Its per-row cost can matter for many subscribed tags and depends on the independently deployed plugin version and database caches.

`tests/Security/ApiTagsVideoListingTest.php` executes the production API method, cleanup, tag query builder, status helper, duration helpers and playlist converter with in-memory database/media dependencies. It covers password redaction, IDs, status/group filtering, empty results, unavailable files, indexes, audio arguments and posters. It does not execute FFmpeg, verify storage/CDN delivery or exercise a native mobile client.

## Program and related-video password flags

Reviewed on 2026-11-13 against the local, uncommitted GHSA-7qrc-6vhr-4rhj changes. With `playlists_id`, `video_from_program` checks `PlayList::canSee()` and cleans each raw playlist video row before `PlayLists::videosToPlaylist()` enriches it. `audio_from_program` delegates to that same method with `audioOnly`. `video_password` remains a presence flag (`''` or `'1'`); other column names matching `/pass/i` are removed. Video selection, ordering, indexes, paths, durations, progress and playlist/channel metadata retain their existing contracts. `PlayLists::getLiveLink()` still uses the unchanged raw playlist query directly for its server-side existence check.

The default program listing and the primary video/program API rows use `Video::getAllVideos()` or `Video::getVideo()`, which call `Video::getInfo()`. That helper cleans both freshly loaded rows and cache-hit rows after merging database values. Related-video rows are a separate path: the category and supplemental queries in `Video::getRelatedMovies()` now clean their raw rows too. The series branch already uses `Video::getAllVideos()`. Playback checks still use the flag and verify the submitted password against the stored value through a `Video` instance; clients must not expect the stored password/hash in a listing.

Reviewed on 2026-11-30 against the local, uncommitted GHSA-pgj9-m954-xp7q changes. `PlayLists::videosToPlaylist()` adds each video's playable file (`path`, and `mp3` with `audioOnly`). So, without a valid `APISecret`, the default program listing (`video_from_program`/`audio_from_program` with no `playlists_id`) and the `tags` feed list only the videos the caller can play. They use the same check as `video` (`API::filterVideoSources()`: status, `User::canWatchVideoWithAds()`, and the `video_password` request parameter for a password-protected video), through `API::filterVideosCallerCanPlay()`. A password video the caller cannot open is left out of `videos`, and `index`/`nextIndex` refer to the shortened list. Playlist members (`video_from_program` with `playlists_id`, `program`, series `playlist` rows in `video`) are unchanged: someone who passed the password, or the video's owner/editor, added them (GHSA-28vp-7cqv-jhmq).

`VideosListCacheHandler` includes `videoPasswordFormatVersion` in its catalog cache key so snapshots containing old raw related-video passwords are not reused. `SectionFirstPage` also versions the internal `_listingContext` HTTP-cache parameter, and YouPHPFlix2 versions its first-page cache name: otherwise cached program sections could retain old playlist passwords. These changes replace cache namespaces without deleting source data or changing the public section endpoint URLs. Independently cached responses in external clients/proxies may need to expire or be refreshed by their own operators.

## Video owner fields in program and comment rows

Reviewed on 2026-12-02 against the local, uncommitted GHSA-4mrv-gh93-hp2h changes. Rows from `Video::getAllVideos()`/`Video::getVideo()` include the owner's joined `users` columns, and `Video::getInfo()` removes only password columns. `program` (`videos` list) and `video_from_program`/`audio_from_program` (both branches, before `PlayLists::videosToPlaylist()`) now pass their rows through `API::removeSensitiveUserFieldsFromVideoRows()`, the same rule as `video`: a valid `APISecret` or the row's own owner keeps the fields; everyone else loses the fields in `getSensitiveUserFields()`. `Comment::addExtraInfo2()` always removes them from the `video` row it attaches to each comment, so `comment`, `objects/comments.json.php`, `objects/videosAndroid.json.php`, `objects/playlistsVideos.json.php` and the comment add/pin responses no longer carry the video owner's email or profile data. Comment pages read only `video.title`, `video.link` and `video.id`; the commenter's display name and photo (`userName`, `userPhotoURL`) are unchanged. Covered by `tests/Security/ApiVideoOwnerUserFieldsTest.php`.

`tests/Security/ApiVideoFromProgramPasswordTest.php` executes the production program/audio methods, playlist converter, related-video query method, cleanup helper, catalog cache-key/lookup methods, section constructor and YouPHPFlix2 first-page cache lookup with in-memory dependencies. It covers plaintext/hash redaction, presence flags, removal of other password columns, playlist refusal, audio enrichment, indexes/timing, both related queries and exclusion of legacy catalog, section HTTP and Flix first-page snapshots. It does not exercise a real database, FFmpeg, storage/CDN delivery, native mobile clients or deployed third-party caches.

## Cookies and cross-origin requests

Router preflight handling, actual-response CORS behavior, browser cookies, bearer tokens and request credentials are distinct mechanisms. Inspect the relevant layer when a client works in one environment and fails in another.

`Video::getImageFromFilename()` can remove Set-Cookie from a response. A listing response containing images therefore cannot be assumed to establish a new client session. Follow the authentication strategy used by the actual mobile/API client.

## Diagnose an integration

Record the method, route, HTTP verb, input encoding and safe response fields. Establish whether the failure is routing, disabled plugin, input conversion, credentials, ownership, business validation or serialization. For video operations, check metadata and actual playback separately. For writes, verify the persisted result and follow-up state.

Do not use a generated file inventory as a complete API schema. Use the actual method and its OpenAPI declaration, then test the supported client flow. Documentation generation did not exercise authenticated or cross-origin integration requests.
