# A video does not play

Use this order to identify whether the problem is one viewer, access control, a missing file, an incompatible file or delivery from storage/CDN.

This guide covers messages such as **“The media playback was aborted”** and **“The media could not be loaded.”** Those messages are summaries from the player; the failed browser request and server log usually reveal the real cause.

## 1. Define the scope

- Test another known-good video on the same site.
- Test the affected video in a private browser window and on another network/device.
- Note whether the failure affects one quality or all qualities.
- Record the exact time, video ID and visible error.

If only one browser fails, first disable extensions, clear site data and update the browser. If every viewer fails on one video, continue below.

## 2. Check status and permission

In Video Manager, confirm encoding is complete and the video is not inactive or broken. Test with a normal signed-out user; administrators and owners can see content ordinary viewers cannot. Check password, user-group, subscription, pay-per-view and geographic rules.

## 3. Inspect the media request

Open the browser developer tools, select **Network**, reload the page and filter for `m3u8`, `ts`, `mp4` or `webm`. Inspect the first failed request:

| Result | Likely area |
| --- | --- |
| `401`/`403` | Token, permission, hotlink, CDN or firewall rule. |
| `404` | Missing file, wrong path, incomplete transfer or stale cache. |
| `5xx` | Web server, PHP, storage/CDN origin or proxy failure. |
| Mixed-content/certificate error | Media is HTTP or has invalid HTTPS while the page is HTTPS. |
| Request succeeds but decoder error appears | Codec/container or damaged media. |

A `200` response alone does not prove the response is a valid video; inspect its content type and size. Do not publish media URLs containing access tokens.

In the page HTML, a native player can contain one or more `<source>` elements. The `src` value must point to the real MP4 or HLS resource, for example:

```html
<video controls>
  <source src="https://video.example.com/media/sample.mp4" type="video/mp4">
</video>
```

If `src` is empty, points to an old domain/path, returns an HTML error page, or contains an expired token, the player cannot load the video. Use the browser's Network panel to inspect the actual generated request; do not assume the short HTML example is the final URL used by every plugin.

## 4. Identify the source type

**Encoded/local video:** verify the media files exist in the expected video directory and that the web service can read them. Compare the Encoder completion time with AVideo logs to detect a failed transfer.

**Direct upload:** an `.mp4` filename does not guarantee browser-compatible codecs. Re-encode the original through AVideo Encoder.

**HLS:** the master and quality `.m3u8` playlists and referenced segments must all be reachable. A playlist can load while its segments fail.

**Embedded video:** test the original provider. That provider can remove content, disable embedding, require consent, add a country restriction or change its player.

**External storage/CDN:** test origin and CDN separately if the plugin provides that option. Check credentials, bucket/object permissions, HLS support, cache and transfer status.

## Validate the media with one paste

Run this on a server with FFmpeg/`ffprobe`. Enter either a local media path or a public media/playlist URL. Do not paste a private signed URL into a public support ticket.

```bash
bash <<'AVIDEO_MEDIA_CHECK'
set -u
read -r -p "Local media path or public media URL: " MEDIA_INPUT
if [[ "$MEDIA_INPUT" == http://* || "$MEDIA_INPUT" == https://* ]]; then
  echo "--- Web response and redirects ---"
  curl -IL --max-time 30 "$MEDIA_INPUT" || true
fi
echo "--- Media information ---"
ffprobe -v error -show_entries format=format_name,duration,size,bit_rate -show_entries stream=index,codec_type,codec_name,width,height,sample_rate,channels -of default=noprint_wrappers=1 "$MEDIA_INPUT" || true
AVIDEO_MEDIA_CHECK
```

| Result | What it tells you |
| --- | --- |
| Video stream shows `h264` and audio shows `aac` | Common browser-friendly MP4 codecs; delivery/access can still fail |
| No video or audio stream appears | The file may be empty, damaged, unsupported, or not really a media file |
| `ffprobe` reports invalid data | Re-encode from the original source and check whether upload/transfer was interrupted |
| URL returns HTML or a login/error page | The player is not receiving the expected media object |
| HLS playlist opens but a segment fails | Inspect the failed segment URL, status, token, storage, and CDN cache |

For a direct upload that uses an uncommon codec, re-upload the original through **Encode video and audio**. That produces browser-oriented outputs and additional qualities according to the Encoder profiles.

## 5. Check server logs

Reproduce the problem once, then inspect the same timestamp in AVideo, web-server, Encoder and storage/CDN logs. See [How to find errors](How-to-find-errors-on-AVideo-Platform). The first error is usually more useful than repeated player messages.

## Before asking for help

Include the video ID (not a private token), source type, affected browsers, HTTP status of the first failed request, whether another video works, and relevant sanitized log lines. Never share `videos/configuration.php`, cookies, storage keys or private media URLs.

## Common questions

### Why does the file play on my computer but not in the browser?

Desktop players support more containers and codecs. Browsers also require correct HTTPS, content type, byte-range behavior, and access rules. Encode the original through AVideo when compatibility is uncertain.

### Why does only one quality fail?

That quality may be missing, damaged, incompletely transferred, incorrectly referenced by the HLS playlist, or stale in cache. Compare its request and file with a working quality.

### Why does playback work for the administrator but not for visitors?

Administrators and video owners may bypass normal visibility rules. Test while signed out and review status, release time, groups, password, subscription, pay-per-view, and geographic settings.

### Should I clear the whole CDN cache first?

First identify the exact failed URL and compare it with the origin. Purge only the affected object/path when a stale CDN object is proven. A broad purge can increase origin load and does not repair a missing source file.

### Which plugins are related to playback and delivery?

See [CDN](CDN-Plugin), [CDN Storage](CDN-Storage), [Secure Videos Directory](SecureVideosDirectory-Plugin), [Subtitle Switcher](SubtitleSwitcher-Plugin), and [Player Utility Plugins](Player-Utility-Plugins).

For step-by-step help opening the browser tools used above, see [Browser Console Diagnostics](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors).
