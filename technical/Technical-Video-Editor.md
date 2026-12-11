# Video editor: saving and thumbnails

Baseline: locally modified Streamer source reviewed on 2026-12-11. These changes are not a statement that a deployed release contains them. See [Edit a video](https://github.com/WWBN/AVideo/wiki/Editing-Videos) for the end-user workflow.

## Save boundaries

- Full editor metadata uses `objects/videoAddNew.json.php`. Direct upload reserves a draft first; `videoEditorQueueUpload()` waits for that request before submitting a file with its returned video ID. A failed or cancelled reservation must not start the file upload.
- Quick edits, cropped images and captured frames use `objects/videoEditLight.php`. The endpoint checks POST, the existing trusted-request policy and `Video::canEdit()` before saving. An unsuccessful image write/conversion returns an error before thumbnail invalidation or metadata/plugin saves.
- Full editor poster/animation uploads use `objects/uploadPoster.php`. They save independently of the modal's **Save changes** button. This endpoint also applies POST, the existing trusted-request policy and per-video edit permission. File extension checks are supplemented by image-header/type validation. This is not a complete image decoder or content-sanitization guarantee.
- The shared Croppie writer validates base64 image data with the existing helper (20 MiB decoded-data limit) and propagates conversion failure. Regular multipart poster uploads follow the installation's PHP upload limits.

## Destinations and refresh

Existing poster paths resolved by `Video::getSourceFile()` remain supported. If the requested orientation has no poster, the quick editor uses `Video::getPaths($filename, true)` and creates that orientation's `.jpg` or `_portrait.jpg`; it must not fall back to overwriting the opposite orientation.

Successful horizontal poster uploads return `posterURL` so the preview can refresh even when the row originally held a placeholder. Captured-frame requests always dismiss the waiting indicator on completion, including network failure.

`Video::getInfo()` merges current query data with cached details. Derived `descriptionHTML` must be regenerated from the current description. Current `externalOptions` must take precedence over cached options, including SEO fields. Cache invalidation can be rate-limited; reopening an editor must still show current values.

## Regression checks

- `tests/video-editor-upload.test.cjs`: delayed/failed draft reservation, cancellation and the upload ID.
- `tests/Security/VideoEditorThumbnailTest.php`: image destinations, invalid image data, conversion failure, upload preview response and permission/request guards. Filesystem/conversion effects and the permission decision are isolated test doubles; origin classification uses production helpers.
- `tests/Security/VideoInfoDescriptionCacheTest.php`: fresh HTML/plain descriptions and plugin options over cached values.
- Existing manager, metadata, visibility, playlist and playback suites cover adjacent contracts. Passing them does not establish every installed plugin or remote storage integration works.

Local browser checks use dedicated QA videos: direct upload, title and description save/reopen, unsaved-change confirmation, horizontal/portrait posters, animated WebP/GIF, frame capture, SEO fields and status. Authorization checks in isolated tests are not a substitute for browser tests with independent ordinary-user sessions. Password changes and permanent deletion are not part of this validation. No production deployment is implied.
