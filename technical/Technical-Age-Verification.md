# Age verification

Implementation baseline: Streamer migration **30.4** (`updatedb/updateDb.v30.4.sql`, column `categories.age_restricted`). Basic configuration: [Age verification](https://github.com/WWBN/AVideo/wiki/Age-Verification).

## Model

`objects/AgeVerification.php` owns the settings, the viewer status and every SQL filter. It is loaded by `objects/user.php`. The settings are CustomizeAdvanced `ageVerificationMode` (`disabled`, `categories`, `site`), `ageVerificationMethod` (`birthdate`, `confirm`, `login`), `ageVerificationMinimumAge`, `ageVerificationRememberDays`, `ageVerificationMessage` and `ageVerificationExitURL`. They are read only when CustomizeAdvanced is enabled, because the gate hooks live in that plugin. With `disabled` every method returns the unrestricted answer without a database query, so cache keys and SQL stay the same.

`getStatus()` (cached per request and refreshed when the session identity, administrator flag or profile birth date changes) returns `verified`, `required` or `denied`:

1. Disabled, CLI or administrator: verified.
2. Signed-in viewer with a valid profile birth date (`User::getBirthIfIsSet()`): verified or denied by that date. A cookie cannot override it.
3. Method `login` without that date: required.
4. Cookie `avideoAgeDenied` (session cookie): denied.
5. Cookie `avideoAgeVerified` = `<minimum age>:<unix time>`, valid while the minimum age is not higher than the stored one and within `rememberDays` (0 = session cookie): verified.

The cookies are not signed. This is deliberate: the method is a self-declaration, and a visitor can answer the form anyway.

`objects/ageVerification.json.php` (POST only, normal `autoCSRFGuard()` origin check) calls `processVerificationRequest()`, which accepts only the configured method. For a signed-in viewer the date is saved to the profile only when the profile has none.

## Categories mode

`computeRestrictedCategoriesIds()` marks each restricted category and every descendant (parent chain, cycle-safe).

Site pages list restricted categories and videos (`$includeRestrictedInListings` defaults to true). For a viewer who is not verified, `Video::getImageFromFilename()` passes its shared, cached result through `AgeVerification::blurRestrictedImages()`. In categories mode outside JSON, it checks the requested filename with a prepared, bounded lookup using the filename index, excluding the viewer's own videos. Results are memoized per distinct filename and viewer for the request; `resetCache()` clears them. It never loads the whole restricted catalog. For a restricted video a clone gets `ageGate=1` added to every HTTP(S) image URL and every `*gif*` field set to false (no hover preview). Existing URL query bytes, explicit ports and fragments are preserved. Providers that sign the complete query may still reject an added parameter; that integration needs separate validation.

`CustomizeAdvanced::getFooterCode()` also prints `getThumbnailGateHTML()` when `mustBlurThumbnails()` is true: an inert `<template id="avideoAgeGateThumbnails">` with the badge texts and the video gate card built with the `dismissible` option (its secondary buttons are **Cancel**/**Close** with `data-age-gate-cancel`, never the exit URL). `view/js/ageVerification.js` adds an "18+ Confirm age" button to each marked image (on `.tile__media`/`.thumbsImage`, otherwise the image parent) and to each marked background (`.flix-hero`, the Flix `div.poster` panel, Shorts cells, in a corner). A `MutationObserver` (child list only, debounced) covers rows added later. A capture-phase click handler opens the card over the page without following the thumbnail link or opening the Flix panel; cancel/Esc close it, a verified answer reloads the page.

`getImageTagIfExists()` keeps the marker when it rebuilds a local URL (webp). `getHeadHTML()` (from `CustomizeAdvanced::getHeadCode()`) loads `view/css/ageVerification.css`, which blurs marked images and a separate copy of marked inline backgrounds, keeping the container's text and controls unfiltered. It also removes the `.thumbsImage` hover lift. JSON responses get the images unchanged: controllers must declare their JSON Content-Type before constructing images, as `plugin/API/get.json.php` does. A JSON endpoint that only feeds a site page calls `AgeVerification::setBlurThumbnailsInJson(true)` first, as the home page Shorts row (`plugin/Shorts/row.json.php`) does. The blur is visual only; the watch and category pages still show the gate.

The filters below apply only when a caller sets `setIncludeRestrictedInListings(false)`, which `API::get()` does unless `ignoreAgeVerification` is true:

| Place | Filter |
| --- | --- |
| `Video::getAllVideos()`, `getAllVideosLight()`, `getTotalVideos()`, `getRelatedMovies()`, random/suggested `getVideo()` (no id) | `getVideosSQLFilter('v.')`: `categories_id` not restricted, or the viewer's own video. The video manager list (`objects/videos.json.php`) and its export (`objects/videos.txt.php`) call `setIncludeRestrictedInListings(true)` for `Permissions::canModerateVideos()`, so a moderator who has not confirmed the age still manages every video |
| `VideoStatistic::getVideosWithMoreViews()` | same |
| `Category::getAllCategories()` / `getChildCategories()` | `getCategoriesSQLFilter()`, except upload selectors (`$filterCanAddVideoOnly`), so the Encoder and upload forms keep every category |
| `Category::getTotalVideosFromCategory()`, `getLatestVideoFromCategory()` | video filter |
| `PlayList::getAllFromUser()` / `getTotalFromUser()` / `getAllFromUserLight()` with series | video filter on the series video |
| `PlayList::getVideosFromPlaylist()` | video filter before querying and reading member caches; applies to program playback and nested series |
| `VideoTags` / `TagsHasVideos::getAllVideosFromTagsId()` | video filter on subscribed-tag API responses and tag-based programs |

In categories mode, direct access shows `view/ageVerification/gatePage.php` (noindex, `Cache-Control: private, no-store`): `CustomizeAdvanced::getModeYouTube()` (watch and embed pages), `getModeYouTubeLive()` (live of a user whose live category is restricted), `view/index.php` (`/cat/<name>`), and `view/modeYoutube.php` for a shown video that differs from the requested one. Autoplay does not pick a restricted next video. JSON requests get `forbiddenPage()`. The watch, embed and live views (`view/modeYoutube.php`, `view/videoEmbeded.php`, `plugin/Live/view/modeYoutubeLive.php`, `videoEmbeded.php`, `videoEmbededV2.php`) also call `requireForVideo()`/`requireForLive()` right before the plugin hook loop, so the question comes before another plugin's redirect (PayPerView purchase page, subscriptions) whatever the plugin order; the CustomizeAdvanced hooks keep their own call.

## API

`API::get()` reads `ignoreAgeVerification` (boolean) on every `get` request and calls `setIncludeRestrictedInListings()`:

- Absent or false: listings return only what the caller can watch now (categories mode hides restricted videos from unverified callers). This is the previous behavior.
- True: restricted videos are listed too. The cache key suffix includes an `i` marker, so included and filtered listings never share a cache.

App/API JSON endpoints that list videos without going through `API::get()` (for example a plugin's own app API) keep the site default: restricted videos are listed and their images are not blurred. The site-only Shorts row explicitly opts into thumbnail blur as described above.

While the feature is enabled, `get_api_video` adds to every video row (and related video) `ageRestricted`, `ageVerificationRequired` (restricted, not verified and not the owner) and `ageVerificationMinimumAge` (`getVideoRowInfo()`, no query per row), and to the response `ageVerification` = `{enabled, mode, method, minimumAge, status, includesRestrictedVideos}`. With the feature disabled none of these fields is sent, so the response shape is unchanged. Live rows (no `filename`) are not flagged.

App callers keep no cookie, so an anonymous app is always `required`; one that sends user/pass is decided by the profile birth date. With `ignoreAgeVerification=1` the app must show its own age check when `ageVerificationRequired` is true: sources are still returned, as the web cookie, this is a self-declaration and not an access control. `VideosListCacheHandler` adds `ageVerificationFormatVersion` only while the feature is enabled, so older snapshots without the fields are not served and disabled-mode keys remain unchanged. Direct video ID and clean-title lookups apply `filterVideoRows()` before serialization too; `ignoreAgeVerification` retains its normal meaning for those lookups.

## Site mode

`CustomizeAdvanced::getFooterCode()` adds `getSiteOverlayHTML()` on home and watch/embed pages: a fixed overlay that blurs the page, locks scrolling and pauses media. It is not shown on sign-in, sign-up, password recovery, e-mail confirmation, help and about pages. Listings are not filtered and pages remain readable by crawlers.

## Cache keys

`getCacheKeySuffix()` (empty when disabled; otherwise the full verified/required/denied status and a fingerprint of mode, method, minimum age, remember duration, card text/exit URL and inherited restricted category IDs) is appended in `getRequestUniqueString()` (CacheHandler names, API cache vars, `getVideoListVisibilityCacheKey()`), the session HTML cache in `objects/functionsFile.php`, `Category::getCountCacheSuffix()`, and the Cache plugin page directory and file name. The RSS/MRSS/Roku feed row cache and the sitemap file cache also vary by the suffix and viewer ID (for owner exceptions). Sitemap generation locks vary by the same age context. Any new listing cache must vary by the age context, as it does by `isForKidsSet()`. Changing the age settings or category flags selects a fresh cache immediately.

Playlist member snapshots, per-video playlist snapshots and random playlist images use `getCacheKeySuffix(true)`. While enabled, this additionally distinguishes viewer ID (owner exemption) and JSON versus non-JSON output. Disabled-mode keys stay unchanged. Raw shared image caches remain unmodified: the blur wrapper clones only the returned object.

The site-only JSON blur opt-in (`setBlurThumbnailsInJson(true)`, used by the Shorts row) adds a `b` marker to both listing and image cache suffixes. Its transformed images must not reuse ordinary app/API JSON snapshots, or populate snapshots those clients can read. Turning the opt-in off restores the ordinary suffix; disabled-mode suffixes stay empty in either case.

`Video::getPoster()` keeps its legacy per-ID final-URL memo only while the feature is disabled. When enabled it resolves the viewer-dependent URL again through the raw image cache, so identity, Content-Type and `resetCache()` changes within a request cannot reuse a previous blur decision.

## Interface

`view/ageVerification/gateCard.php` (card), `view/css/ageVerification.css` (theme-independent dark card), `view/js/ageVerification.js` (date selects in locale order, day count per month, focus trap, events `avideoAgeGate:verified|denied|cancel`). Initial focus selects controls from the active ask or refusal state before checking visibility, so a stylesheet arriving after DOM ready cannot leave focus on a field that will be hidden. The For Kids switch (`view/include/forKids.php`) uses the same card in a Bootstrap modal with context `kids`: client-side only, minimum age 14, and it keeps the previous `yearOfBirth` session cookie. Reopening a cancelled dialog resets its card, so a previous refusal does not leave the next attempt stuck.

`objects/categoryAddNew.json.php` changes `age_restricted` only when the request sends the field, so a client that does not know it (an older page, an integration) keeps the stored value. The category editor switches to the Images tab before exporting its Croppie images, so saving directly from Meta Data completes without a manual tab change.

## Limits

- Self-declaration only; no identity provider integration.
- Live listings are not filtered; only the live page is gated.
- In categories mode, site playlist member queries include restricted videos; explicit filtered contexts, such as the official API without `ignoreAgeVerification`, omit them for unverified viewers. Site mode does not filter playlist members. The API never removes sources solely for age verification: it flags returned video rows.
- Only `get_api_video` adds the per-video age fields. Other official API methods keep their explicit listing filter but may not add those fields. Independent plugin app APIs, feeds and the sitemap retain the site listing default unless they explicitly request filtering. Listing a restricted title is not proof that the client enforces an age check.
- The blur helper excludes JSON, not XML. MRSS poster URLs can therefore carry the marker, without a visual blur in a feed reader. Raw image workers and the Livesearch/PlayLists JSON builders deliberately keep raw images.

## Tests

`tests/Unit/AgeVerificationTest.php` covers the thumbnail gate template (dismissible card, empty when verified/JSON/other modes), dates, the cookie, category inheritance, SQL shapes, session identity changes, owner exemptions, site-page exceptions, the settings recursion guard and the disabled mode. `AgeVerificationCallersTest.php` executes the API flag parser, legacy video cache key construction, feed/sitemap key construction, playlist image cache suffixes and the playlist query prefix. `AgeVerificationThumbnailTest.php` covers viewer/reset memo invalidation, bounded lookups, URL preservation, image cache context, JSON header ordering and background blur rules using isolated fixtures. Its CSS assertion does not replace browser validation. Fixture tests that extract `Video`/`Category`/`PlayList` methods define an `AgeVerification` stub with the disabled behavior. `tests/Unit/InstallerTest.php` checks that the migration version matches the installer files.
