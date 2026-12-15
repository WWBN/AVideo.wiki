# VideoHLS plugin

VideoHLS plays videos in HLS format: the Encoder splits each video into small encrypted pieces, in several resolutions, and the player switches quality automatically to match the viewer's connection. VideoHLS also protects these videos against download tools (see [Download protection](#download-protection)).

VideoHLS is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Requirements

- **VideoHLS enabled on your site** (**Admin Panel → Plugins**).
- **The video must be encoded as HLS**: choose **HLS** in the Encoder. The Encoder creates the playlists, the pieces, the resolutions and the encryption key. Videos uploaded as MP4 are not converted to HLS by this plugin.
- **PHP zip extension and the Apache headers module** on the site server. HLS videos arrive from the Encoder as a ZIP file.

The plugin description shows a warning only when PHP ZIP is missing or Apache reports that `headers` is disabled. With PHP-FPM or another server, PHP cannot inspect Apache's modules; ask the server administrator to verify header handling separately. An older VideoHLS build may always display the combined installation notice, even when both requirements are already met; update the plugin instead of repeatedly installing packages.

**Advanced (server access needed).** Only install or enable what is missing. On an Apache server, open a terminal (SSH) and run:

```bash
sudo a2enmod headers
sudo apt install php-zip
```

If the change requires an Apache reload or restart, arrange an approved maintenance window and check active broadcasts/jobs first. When both modules are already loaded, no installation or service restart is needed.

## HLS compared with separate MP4 files

| Feature | HLS (VideoHLS) | Separate MP4 files |
| --- | --- | --- |
| Quality changes automatically | Yes, when several resolutions exist | No |
| Viewer can pick a quality | Yes, with `qualitySelector` | Yes, with [VideoResolutionSwitcher](VideoResolutionSwitcher-Plugin) |
| Encrypted, with download protection | Yes | No |
| Direct file download | Needs a conversion to MP4 first (see [Enable Video Download](Enable-Video-Download#download-hls-files)) | Yes, when downloads are allowed |

## Configure it in the UI

1. Open **Admin Panel → Plugins**, find **VideoHLS** and enable it.
2. Click **Edit parameters**.
3. Change only what you need (see the table), then save.
4. Encode a short test video as **HLS** and test it in a private browser window, signed out.

Some options are hidden: tick **Show Advanced Options** at the top of the parameters window to see them.

| Parameter | What it does | Default |
| --- | --- | --- |
| `qualitySelector` | Shows a quality menu in the player for HLS videos. | On |
| `downloadProtection` | Turns on [download protection](#download-protection). | On |
| `verifyTokenIP` | The protection token only works from the IP address that opened the page. | On |
| `completeTokenVerification` | Checks the token's video, IP and age. When off, any genuine token is accepted and requests without a token are allowed (much weaker protection). | On |
| `verifyTokenTimeout` | Also refuses old tokens. | Off |
| `AlwaysAllowChromeCast` | Chromecast can play without a token. | On |
| `whitelistAndroid` | Android devices can play without a token. | On |
| `autoConvertToMp4` | Creates an MP4 copy of each HLS video, so it can be downloaded without waiting. Uses extra disk space. | Off |
| `saveMP4CopyOnCDNStorageToAllowDownload`, `saveMP3CopyOnCDNStorageToAllowDownload` | Show the **Download** button (MP4/MP3) for HLS videos in **My videos**. | On |
| `p2p_media_loader` | Loads a peer-to-peer loader so viewers share video pieces with each other. Test before using it in production. | Off |
| `IPWhitelist`, `RefferWhitelist`, `UserAgentWhitelist` (advanced) | IP addresses, referrers and user agents (JSON lists) that are always allowed to get the key. | `127.0.0.1`, `localhost`; `avideo.com`; `AVideoMobileApp` |
| `DenyIfUserAgentIsNotWhitelist` (advanced) | Refuses the key to every user agent not in `UserAgentWhitelist` (administrators excepted). | Off |
| `TSFilesCDN` (advanced) | Optional address used to load the video pieces (`.ts` files) from a CDN. | Empty |
| `LabelLow`, `LabelSD`, `LabelHD` (advanced) | Names shown in the quality menu for older Low/SD/HD HLS videos. | Low, SD, HD |

## Download protection

Download protection makes it hard to save your HLS videos with browser extensions and download tools. It is on by default (`downloadProtection`).

How it works:

1. The Encoder encrypts every HLS video with its own key.
2. The player on your site asks for that key with a short-lived token created for the viewer and the video. With `verifyTokenIP` on, the token only works from the viewer's IP address.
3. Your site gives the key only to requests that come from your own pages and carry a valid token. A download tool can copy the video pieces, but without the key they cannot be played.

Always allowed without a token (their players cannot send it, or you allowed them): the AVideo mobile app, Safari and iPhone/iPad, Android (`whitelistAndroid`), Chromecast (`AlwaysAllowChromeCast`), Roku and ExoPlayer-based apps, and anything listed in `IPWhitelist`, `RefferWhitelist` or `UserAgentWhitelist`.

Install the key-handler [whitelist correction dated **2026-12-07**](https://gitlab.com/danielnetoDotCom/VideoHLS/-/commit/d77a23467a15e63531a3776b69a799d6219dff42) when using [mandatory playback rules](Playback-Access-Rules). These same approved clients are intentionally allowed to receive HLS keys for group-restricted categories such as After Dark. Earlier handlers checked the mandatory group before the whitelist and returned 403 even for approved Android/TV clients. Website pages, API source listings and payment checks retain their own access rules.

Limits:

- It is not DRM. It cannot stop screen recording.
- It does not control your site's own **Download** button. Who can download is set separately: see [Enable Video Download](Enable-Video-Download).
- It only protects HLS videos. MP4 files are not encrypted.

**If HLS videos stop playing for visitors** (often with a `403` on a `.key` file in the browser's Network panel): your site is probably behind a proxy or CDN (such as Cloudflare) that hides the visitor's real IP. Configure the proxy to pass the real visitor IP, or turn off `verifyTokenIP`. To confirm protection is the cause, turn off `downloadProtection`, clear the cache and test again.

**If Chromecast connects but the TV stays blank:** the Streamer needs the PlayerSkins Chromecast correction, and the paid VideoHLS plugin needs version 25.13 or newer when distributed. Keep `AlwaysAllowChromeCast` enabled. The TV requests playlists, audio, segments and encryption keys from Google's receiver, so the key's CORS response must also allow that receiver; a successful HTTP status alone is not enough. Version 25.13 also lets the TV get the key without the site address the TV never sends (before it, sites without `ByPassRefererCheck` refused the key). Test a real TV after updating both components. Disabling download protection is not required by the CORS correction. See [Cast a video to a TV](Player-and-PlayerSkins-Plugin#cast-a-video-to-a-tv).

## Add another audio track in the UI

You can add extra audio tracks (for example, other languages) to an HLS video. The video must have been encoded as HLS by Encoder 6.0 or later, and you must be allowed to edit it.

1. Open **My videos**.
2. On the video row, click **Upload Audio Tracks**.
3. Click **Select MP3**, enter a **Language Name** (for example `eng` or `spanish`), and tick **Set as default** if this track should play first.
4. Click **Upload and Save**, then test the track in the player.

In the same window you can rename or delete existing tracks.

![Upload an HLS audio track](https://github.com/user-attachments/assets/c30f0b25-3ec9-49a8-b644-560865c9d9a8)

![Select an audio track in the player](https://github.com/user-attachments/assets/41e31944-9748-4603-b264-d448c5c5e09d)

If the video's files were already moved to remote storage (only a placeholder file is left on your server), the new track is saved only on your server and will not play. Add tracks before the files are moved.

The [AI plugin](AI-Plugin) can also create a translated (dubbed) audio track.

## Common questions

**Why does the player show only one quality?** The Encoder created only one resolution, usually because the original video is small (the Encoder does not upscale) or only one resolution is enabled in the Encoder. See also [Resolutions by User Group](Resolutions-by-User-Group).

**Why does HLS play for an administrator but not for visitors?** Check the video status and privacy, then look at the first failed request in the browser's Network panel. A `403` on a `.key` file points to download protection (see above).

**What does the error on the `.key` request mean?** Open the failed `.key` request in the Network panel and read its answer:

| Answer | Cause |
| --- | --- |
| `Token does not match` | The token was made for another IP (proxy or CDN in front of the site, or the viewer's IP changed), or it expired (`verifyTokenTimeout`). See the proxy note above, or turn off `verifyTokenIP`. |
| `Key File does not exists` | The video's key is missing on the server: the transfer from the Encoder was incomplete or the files were moved. Encode the video again. |
| `Invalid H*P_R*R` | The request did not come from a page of your site (missing or foreign referrer, for example a privacy extension or the file opened directly). |
| `Playback requires membership in an authorized user group` | The viewer is not in a group allowed to watch this video. |

**Why can people still download the MP4 of an HLS video?** Download protection covers only the encrypted HLS pieces. An MP4 or MP3 copy is a normal file. Copies exist when `autoConvertToMp4` is on, when someone used **Download MP4** (the converted file stays), when the [MRSS feed](Feeds-(RSS,-MRSS,-Podcast,-Roku,-Vizio)#mrss-and-hls-videos) was requested, or when the video also has MP4 files from the Encoder. To stop this, turn off `autoConvertToMp4`, restrict downloads ([Enable Video Download](Enable-Video-Download)) and encode new videos as HLS only.

**Why is HLS not offered in the Encoder?** Check that VideoHLS is enabled on your site, and that HLS is not hidden by the **CustomizeAdvanced** options `doNotShowEncoderHLS` and `doNotShowEncoderAutomaticHLS`. When HLS is greyed out in the Encoder, point at the warning icon next to it to see the reason.

**Why is an uploaded audio track silent or out of sync?** Use a normal MP3 with the same length as the video, and check the storage note above.

**Can I store HLS anywhere?** Not every storage plugin handles HLS (many small files plus the key). Test one video with your storage before moving everything.
