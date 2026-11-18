# A video does not play

Use this order to find out whether the problem is one viewer, access rules, a missing file, an incompatible file, or delivery from storage/CDN.

This guide covers messages such as **“The media playback was aborted”** and **“The media could not be loaded.”** Those messages are summaries from the player; the failed browser request and the server log usually show the real cause.

## 1. Define the scope

- Test another video that works on the same site.
- Test the affected video in a private browser window and on another network/device.
- Note whether the failure affects one quality or all qualities.
- Write down the exact time, the video ID and the visible error.

If only one browser fails, first disable extensions, clear the site data and update the browser. If every viewer fails on one video, continue below.

## 2. Check status and permission

In **My videos**, check the video status (see [Video Statuses](Video-Statuses)). It must not be **Encoding**, **Inactive**, **Encoding Error** or **Broken Missing files** (see [Broken/Missing Files status](Understanding-the-Broken-Missing-Files-Status)).

Test while signed out: administrators and owners can see content that normal viewers cannot. Check password, user-group, subscription, pay-per-view and country rules.

## 3. Inspect the media request

Open the browser developer tools, select **Network**, reload the page and filter for `m3u8`, `ts`, `key`, `mp4` or `webm`. Look at the first failed request:

| Result | Likely area |
| --- | --- |
| `401`/`403` | Token, permission, hotlink, CDN or firewall rule. A `403` on a `.key` file points to [VideoHLS download protection](VideoHLS-Plugin#download-protection). |
| `404` | Missing file, wrong path, incomplete transfer or stale cache. |
| `5xx` | Web server, PHP, storage/CDN origin or proxy failure. |
| Mixed-content/certificate error | The media uses HTTP or an invalid HTTPS certificate while the page is HTTPS. |
| Request succeeds but a decoder error appears | Codec/container problem or damaged media. |

A `200` response alone does not prove the response is a valid video; check its content type and size. Do not publish media URLs that contain access tokens.

In the page HTML, a player can contain one or more `<source>` elements. The `src` value must point to the real MP4 or HLS file, for example:

```html
<video controls>
  <source src="https://video.example.com/media/sample.mp4" type="video/mp4">
</video>
```

If `src` is empty, points to an old domain/path, returns an HTML error page, or contains an expired token, the player cannot load the video. Use the browser's Network panel to see the real request; do not assume this short example is the final URL used by every plugin.

## 4. Identify the source type

**Encoded video:** check that the media files exist in the video's folder inside `videos/` and that the web server can read them. Compare the Encoder completion time with the AVideo logs to find a failed transfer.

**Direct upload:** an `.mp4` file name does not guarantee browser-compatible codecs. Send the original through the Encoder (**Encode video and audio**).

**HLS:** the main `.m3u8` playlist, the quality playlists, the key and the pieces (`.ts`) must all load. A playlist can load while its pieces fail.

**Embedded video:** test it on the original provider. The provider can remove content, disable embedding, require consent, block countries or change its player.

**External storage/CDN:** test the origin and the CDN separately if the plugin allows it. Check credentials, bucket/object permissions, HLS support, cache and transfer status.

## Validate the media

**Advanced (server access needed).** To see the HTTP response and redirects of a public media or playlist URL, run:

```bash
curl -IL --max-time 30 "MEDIA_URL"
```

On a server with FFmpeg, inspect a local file or public URL with `ffprobe`:

```bash
ffprobe -v error -show_entries format=format_name,duration,size,bit_rate \
  -show_entries stream=index,codec_type,codec_name,width,height,sample_rate,channels \
  -of default=noprint_wrappers=1 "MEDIA_PATH_OR_URL"
```

Replace `MEDIA_URL` / `MEDIA_PATH_OR_URL` with the address or file path of the media.

| Result | What it tells you |
| --- | --- |
| Video stream shows `h264` and audio shows `aac` | Common browser-friendly codecs; delivery/access can still fail |
| No video or audio stream appears | The file may be empty, damaged, unsupported, or not really a media file |
| `ffprobe` reports invalid data | Re-encode from the original and check whether the upload/transfer was interrupted |
| URL returns HTML or a login/error page | The player is not receiving the media |
| HLS playlist opens but a piece fails | Check the failed piece's URL, status, token, storage and CDN cache |

For a direct upload with an uncommon codec, upload the original again through **Encode video and audio**. The Encoder creates browser-friendly files and the extra qualities set in its configuration.

## 5. Check server logs

Reproduce the problem once, then look at the same time in the AVideo, web server, Encoder and storage/CDN logs. See [How to find errors](How-to-find-errors-on-AVideo-Platform). The first error is usually more useful than repeated player messages.

## Before asking for help

Include the video ID (not a private token), the source type, the affected browsers, the HTTP status of the first failed request, whether another video works, and the relevant log lines with private data removed. Never share `videos/configuration.php`, cookies, storage keys or private media URLs.

## Common questions

### Why does the file play on my computer but not in the browser?

Desktop players support more formats. Browsers also need correct HTTPS, content type, byte-range support and access rules. Encode the original through AVideo when you are not sure.

### Why does it fail only on iPhone or iPad?

iPhone and iPad play videos with Apple's own player, which accepts fewer formats than other browsers. A direct upload is the usual cause: send the original through the Encoder (**Encode video and audio**) so it gets browser-friendly codecs (H.264 video, AAC audio). If encoded videos also fail, ask the viewer for the video and the time, and check the HLS playlists and pieces as in step 3.

### Why does only one quality fail?

That quality may be missing, damaged, not fully transferred, wrongly listed in the HLS playlist, or stale in a cache. Compare its request and file with a quality that works.

### Why does playback work for the administrator but not for visitors?

Administrators and video owners can bypass normal visibility rules. Test while signed out and review status, release date, groups, password, subscription, pay-per-view and country settings. For HLS videos, also see [VideoHLS download protection](VideoHLS-Plugin#download-protection). If you use the AVideo CDN or CDN Storage, check its balance ([CDN questions](CDN-Plugin#common-questions)).

### Should I clear the whole CDN cache first?

First find the exact failed URL and compare it with the origin. Purge only the affected file/path when a stale CDN copy is proven. A full purge increases the load on your server and does not repair a missing source file.

### Which plugins are related to playback and delivery?

See [VideoHLS](VideoHLS-Plugin), [CDN](CDN-Plugin), [CDN Storage](CDN-Storage), [Secure Videos Directory](SecureVideosDirectory-Plugin), [Subtitle Switcher](SubtitleSwitcher-Plugin) and [Player Utility Plugins](Player-Utility-Plugins).

For step-by-step help opening the browser tools used above, see [Browser Console Diagnostics](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors).
