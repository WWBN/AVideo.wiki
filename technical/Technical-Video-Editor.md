# Video editor: saving and thumbnails

Baseline: locally modified Streamer source reviewed on 2026-12-11. These changes are not a statement that a deployed release contains them. See [Edit a video](https://github.com/WWBN/AVideo/wiki/Editing-Videos) for the end-user workflow.

## Save boundaries

- Full editor metadata uses `objects/videoAddNew.json.php`. Direct upload reserves a draft first; `videoEditorQueueUpload()` waits for that request before submitting a file with its returned video ID. A failed or cancelled reservation must not start the file upload.
- Quick edits, cropped images and captured frames use `objects/videoEditLight.php`. The endpoint checks POST, the existing trusted-request policy and `Video::canEdit()` before saving. An unsuccessful image write/conversion returns an error before thumbnail invalidation or metadata/plugin saves.
- Full editor poster/animation uploads use `objects/uploadPoster.php`. They save independently of the modal's **Save changes** button. This endpoint also applies POST, the existing trusted-request policy and per-video edit permission. File extension checks are supplemented by image-header/type validation. This is not a complete image decoder or content-sanitization guarantee.
- The shared Croppie writer validates base64 image data with the existing helper (20 MiB decoded-data limit) and propagates conversion failure. Regular multipart poster uploads follow the installation's PHP upload limits.

## Destinations and refresh

Existing poster paths resolved by `Video::getSourceFile()` remain supported. If the requested orientation has no poster, the quick editor uses `Video::getPaths($filename, true)` and creates that orientation's `.jpg` or `_portrait.jpg`; it must not fall back to overwriting the opposite orientation.

In the full editor, `createFileInput()` (`view/managerVideos_body.php`) builds each image's preview with `videoEditorThumbPreview()` (`view/managerVideos_form.php`). A missing file turns into an empty drop box instead of a broken image (capture-phase `error` listener on the modal). A chosen image uploads at once (waiting for the draft reservation of a new video). After a success, the component is rebuilt from its own options with a local object URL of that file. These handlers use the `.videoEditorThumb` namespace and are replaced on each call, because `fileinput('destroy')` only removes the plugin's own namespace and `reloadFileInput()` runs every time the editor opens. Without `videoEditorThumbPreview()`, the previous caption/Upload layout stays.

Successful horizontal poster uploads return `posterURL` so the preview can refresh even when the row originally held a placeholder. Captured-frame requests always dismiss the waiting indicator on completion, including network failure.

Thumbnail auto-upload reuses `videoEditorQueueUpload()` to validate the draft response and use its positive returned ID. New video, article and link flows retain their own reservation request; resetting the form clears the previous reference. Resetting or closing the editor cancels pending thumbnail work and preview timers and revokes local object URLs. A delayed success preview only rebuilds the same fileinput instance, and a newer selection cancels that preview. Upload/error handlers are replaced by namespace on initialization, including the legacy layout. Validation and server errors do not require a `data.context` or `data.response` object.

Link creation keeps all thumbnail inputs initialized while its reservation completes. Rejected images are removed from fileinput's selected-file stack after its error event, preserving the readable message while allowing a replacement under `maxFileCount: 1`. Upload errors from a cancelled editor are ignored, including late request errors reaching a reopened input that has no selected file. Metadata save callbacks also capture the current form generation: closing or resetting the editor invalidates old callbacks, so a late draft response cannot replace another video's IDs or show a stale error.

## jQuery compatibility

The bundled Bootstrap 3 version gate accepts jQuery through major version 4. `view/js/jquery-legacy-compat.js` supplies the removed utility methods still used by Bootstrap and jquery-lazy, without changing jQuery's reported version or restoring `$.trim`. The jQuery and adapter tags in `view/include/head.php` both use `doNotSepareteTag` so Layout keeps their order before dependent libraries. The embedded player also pins its early jQuery tag: deferring that duplicate until after the adapter would remove the restored methods. Bootstrap's tooltip sanitizer-option filter uses `Object.prototype.hasOwnProperty.call()` because jQuery 4 data dictionaries can have no prototype; data attributes still cannot disable sanitization. New application code should use native string and type helpers.

For local browser verification, jQuery 4.1.0 was served by request routing over the existing asset; installed `node_modules` and package files were left unchanged. Compatibility checks also retain the existing jQuery 3 implementation of each utility.

`Video::getInfo()` merges current query data with cached details. Derived `descriptionHTML` must be regenerated from the current description. Current `externalOptions` must take precedence over cached options, including SEO fields. Cache invalidation can be rate-limited; reopening an editor must still show current values.

## Video manager list filters

**More filters** in `view/managerVideos_body.php` sends `managerFilter[<name>]=<value>` to `objects/videos.json.php`. That endpoint calls `Video::setManagerListFilters()` around its count/list queries and resets it to `[]` in `finally`, including on exceptions. Both queries append `Video::getManagerListFiltersSQL()`. Search is normalized before counting for both legacy strings and DataTables arrays. The count runs before row hydration: `getAllVideos()` can populate `duration_in_seconds` and change an **Unknown** match while constructing a returned row. The count therefore describes the selection before that repair. Later listings, including the endpoint's next-video enrichment, run after the reset; the channel-search retry keeps the same manager conditions. Third-party hooks that make reentrant listings during the two calls require separate integration validation.

- Names and values come from `Video::getManagerListFilterValues()` (`MANAGER_FILTER_*` constants); anything else is dropped, so the SQL is built only from constants and an integer group id.
- `suggested` requires `Permissions::canAdminVideos()`. A specific user group id requires `Video::canFilterManagerListByUserGroup()` (the same rule as the page's **Add User Group** list).
- `audience` counts groups on the video (`videos_group_view`) and on its category (`categories_has_users_groups`), like `getUserGroupsCanSeeSQL()`. The editor's **Public Media** switch reflects only the video's own groups.
- "Off" means `0` or `NULL` (`IFNULL(column, 0) = 0`), the same as an unchecked box in the editor.

**Compact Mode** (`#compactMode`, cookie `compactMode`) only toggles `body.compact`; the dense layout is CSS in `view/css/content-manager.css`. It shrinks the cells, the thumbnail (`--content-preview-width`), the chips and the row buttons, and makes **Edit** icon-only (`font-size: 0`, its `aria-label` keeps the name). Above 991px every action stays on one line, except while the **…** menu is open, because that panel renders inside the row. A row is about 57px instead of 121px at 1366px.

## Regression checks

- `tests/Unit/VideoManagerListFiltersTest.php`: allowed names/values, permissions, generated SQL, production list/count query composition, unknown-duration repair/count ordering, string/array search normalization, channel retry and filter reset after exceptions. Query execution, enrichment dependencies and duration persistence use isolated test doubles.
- `tests/video-manager-list-filters.test.cjs`: chip rendering without removed jQuery 4 helpers, panel state, combined URL parameters and clearing filter values. DOM behavior uses test doubles, not a real browser.

- `tests/video-editor-upload.test.cjs`: delayed/failed reservations and upload IDs, all draft creation entry points, repeated initialization, stale callbacks/timers, object URL cleanup, error messages and legacy manual-upload controls. Fileinput, timers and DOM behavior use test doubles.
- `tests/jquery-legacy-compat.test.cjs`: both bundled Bootstrap version gates, the legacy utility adapter and tooltip options from dictionaries without prototypes, preserving jQuery's reported version, existing helper implementations and sanitizer restrictions.
- `tests/Unit/VideoEditorJqueryOrderTest.php`: the production Layout script-routing predicate keeps the manager and embedded-player jQuery tags before the adapter.
- `tests/Security/VideoEditorThumbnailTest.php`: image destinations, invalid image data, conversion failure, upload preview response and permission/request guards. Filesystem/conversion effects and the permission decision are isolated test doubles; origin classification uses production helpers.
- `tests/Security/VideoInfoDescriptionCacheTest.php`: fresh HTML/plain descriptions and plugin options over cached values.
- Existing manager, metadata, visibility, playlist and playback suites cover adjacent contracts. Passing them does not establish every installed plugin or remote storage integration works.

Local browser checks use dedicated QA videos: direct upload, title and description save/reopen, unsaved-change confirmation, horizontal/portrait posters, animated WebP/GIF, frame capture, SEO fields and status. Authorization checks in isolated tests are not a substitute for browser tests with independent ordinary-user sessions. Password changes and deletion of pre-existing videos are not part of this validation; disposable QA videos are removed afterward. No production deployment is implied.

The 2026-12-11 browser pass exercised jQuery 4.1.0 through request routing, a jQuery 3.7.1 control, all 30 manager-filter values against Docker SQL counts, ordinary-user Suggested restrictions, both compact states at four viewport widths in light/dark themes, five thumbnail slots through click/drop/keyboard, delayed/failed reservations, editor cancellation, metadata/quick/playback-rule saves and embedded-player playback. Disabled plugin tabs, restrictive group-choice configuration, remote storage and reentrant third-party hooks still need separate integration checks.
