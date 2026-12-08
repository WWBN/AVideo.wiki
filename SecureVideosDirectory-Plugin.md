# SecureVideosDirectory plugin

SecureVideosDirectory stops people from playing or downloading your video files directly by their file address. Video files then play only from your site (or from sites and apps you allow). It can also control where your videos may be embedded and show a watermark with the viewer's details.

SecureVideosDirectory is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

It is access control, not DRM: a viewer who can watch a video can still record the screen.

## Requirements

- Apache with the **XSendFile** module enabled and allowed for the AVideo folder. Without it, Apache sends video files directly and this plugin cannot block them. Follow [Part 2 of Move and protect video files](Moving-videos-directory-and-securing-files-from-direct-access-to-the-video-source-file#part-2-protect-the-video-files) (server access needed). Nginx is not covered.
- Videos stored on your server. Files on CDN Storage, S3, B2 or FTP are served by that service, not through this plugin.

## Enable and test

1. Open **Plugins** (left menu), find **SecureVideosDirectory**, enable it.
2. On the plugin row, click **Test xsendfile**. You must see `"test": "VideosDirectory"`. A blank page means XSendFile is not working yet.
3. The **Configure Directory** button shows the XSendFile setup for your server and whether it is detected.
4. Play a video on your site: it must play normally.
5. In the browser's developer tools (F12 → **Network**), copy the address of the video file, remove the part that starts with `?`, and open it in a private window. It must show `Empty Token` instead of the video.
6. Test seeking, HLS and MP4 videos, subtitles, downloads and embeds that you use.

If videos stop playing, disable the plugin and check the log (**Log file** in the left menu). The log shows the file paths the plugin used, which helps when files were moved:

![Log example showing the paths used by SecureVideosDirectory](https://user-images.githubusercontent.com/18009293/89545475-c74feb00-d7d9-11ea-8936-12c32412d87a.png)

## Main settings

Open **Plugins** → **SecureVideosDirectory** → **Edit parameters**. Some settings are hidden until you tick **Show Advanced Options** or **Show Experimental Options** at the top of the form.

| Setting | What it does |
| --- | --- |
| **Enable Token on Videos URL** (advanced) | Video file addresses opened outside your site must carry a token, and a copied link stops working when its token expires. On by default. |
| **Token Timeout** (advanced) | How many seconds a token is valid. Default `21600` (6 hours). |
| **Disable embed mode** | Nobody can embed your videos, except sites in **Embed Sites Whitelist**. |
| **Play Only Whitelisted** | Videos play only when embedded on whitelisted sites or apps; normal playback on your own site is blocked. |
| **Embed Sites Whitelist** | Sites allowed to embed your videos (see below). |
| **Users can create embed whitelists on his videos** | Adds an **Embed Whitelist** button to each video in **My videos**, so the owner can limit where that video is embedded. |
| **User Agent Whitelist**, **HTTP_X_REQUESTED_WITH Whitelist** (advanced) | Allow a specific app that identifies itself with these headers. |
| **Screen protect** | Shows the viewer's IP address in random places when the browser tab loses focus. On by default. |
| **Dynamic watermark** (experimental) | Shows the user name and IP address over the video, moving around. Uses no server resources. |
| **Use encoder watermark** (experimental) | Burns the watermark into the video with the Encoder. Uses a lot of Encoder resources. The Encoder's `configuration.php` must contain `$global['watermarkDomainWhitelist'] = array('https://your-domain.com/');` (the plugin description shows the exact line for your site). |

## Embed whitelist

The site-wide **Embed Sites Whitelist** is used only when **Disable embed mode** or **Play Only Whitelisted** is checked. A per-video list (from the **Embed Whitelist** button) applies to that video even when both are unchecked. Your own site is always allowed unless **Play Only Whitelisted** is checked.

Add one site per line:

| Pattern | Allows | Example match |
| --- | --- | --- |
| `example.com` | Only that exact site | `example.com` |
| `*.example.com` | All subdomains | `video.example.com` |
| `example*.com` | Names that start with the text before `*` | `example-partner.com` |
| `*.example.*` | Any subdomain and any ending | `player.example.net` |

Use the narrowest pattern that works. After saving, test from an allowed and from a blocked page.

The two header whitelists use a JSON list, with brackets and quotes:

```json
["TrustedMobileApp/2.0", "com.example.android"]
```

The text matches if it appears anywhere in the header. These headers can be faked, so use them only when a specific app needs them, and never put passwords in them.

The whitelists only decide where this plugin allows playing and embedding. They never skip a video's password or its private/paid rules: since the 2026-12-08 correction, a whitelisted site, app or your own pages still show the password form and the private/purchase page like any other visitor. Older versions skipped those checks for whitelisted requests, so update your site.

## Common problems

| Problem | What to check |
| --- | --- |
| **Test xsendfile** shows a blank page | XSendFile is not installed or not allowed for the AVideo folder. See the requirements above. |
| Every video fails | Disable the plugin, confirm videos play, then run **Test xsendfile** again. |
| A direct file link still downloads | The link still has a valid token (wait for **Token Timeout**), **Enable Token on Videos URL** is off, the XSendFile test fails, or the file is on remote storage. |
| Embeds still work everywhere | Check **Disable embed mode**; the whitelist alone does nothing. A CDN or proxy may also be serving an old copy. |
| A partner site cannot embed | Add its exact address to **Embed Sites Whitelist** and test again. |

Related: [Video embed URL options](Video-Embed-URL-for-AVideo), [VideoHLS plugin](VideoHLS-Plugin).
