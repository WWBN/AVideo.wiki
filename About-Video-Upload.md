# Uploading videos and other content

This page explains the ways to add content to AVideo, which one to choose, and how to fix the most common upload problems. An administrator can hide some options, so your menu may show fewer items.

**Common problems:** [file too big / raise the size limit](#how-do-i-upload-bigger-files-size-limit) · [upload rejected](#why-was-my-upload-rejected) · [upload or encoding never finishes](Private-Encoder#a-video-is-stuck-or-never-finishes-check-in-this-order) · [YouTube or other link import fails](youtube-dl-failed-to-extract-signature) · [who can upload](#who-can-upload)

## Watch the upload methods

Start with the [visual upload guide](Upload-Visual-Guide): real browser demonstrations of Web Encoder, Local Encoder, direct upload, hosted links and server-folder selection. It shows which actions start uploading immediately and which need **Upload**, **Share** or **Add to queue**.

**Three separate stages:** send the source → convert/deliver when needed → review and publish. A bar at **100%** is not, by itself, proof that the video is ready for viewers.

## Which method should I use?

| What you want to do | Where to start | Important detail |
| --- | --- | --- |
| Prepare video files or import a single video link on your own computer | [Local Encoder](https://github.com/YPT-ME/Local-Encoder) | Recommended desktop option alongside the required Web Encoder. Can encode faster with supported hardware and improve YouTube download reliability. See the [Local Encoder guide](Local-Encoder). |
| Upload a video or audio file through the Web Encoder | **Encode video and audio** | The Web Encoder converts the file on a server and creates several qualities and preview images. Use it for audio-only input and workflows not yet supported locally. |
| Copy a video from YouTube or another site using the Web Encoder | **Encode video and audio** → tab **Import Video** | The Encoder downloads it (it needs [yt-dlp](Install-yt‐dlp)). Only import videos you are allowed to publish. |
| Publish a file that is already web-ready (MP4, WebM, MP3, OGG), an image or a PDF | **Direct upload** | Fast, no conversion. Hidden by default (see [Direct MP4 or WebM upload](#direct-mp4-or-webm-upload)). |
| Show a video hosted by another service | **Embed a video link** | Nothing is stored on your server. |
| Add many files at once | — | See [Bulk upload](Bulk-Upload-Videos). |
| Send files from an app or a script | — | See [Upload from third-party applications](Upload-videos-from-third-party-applications). |

The upload menu is the camera icon in the top bar. Depending on your settings and enabled plugins it can also show **Add Article** ([Articles](Articles-Plugin)), **Bulk Embed** ([BulkEmbed](BulkEmbed-Plugin)) and **Direct Import Local Videos** (see [Bulk upload](Bulk-Upload-Videos)).

The Web Encoder your site uses is set by an administrator in **Site Configurations → Advanced Configuration → Encoder URL**. That page suggests the public Encoder `https://encoder1.wwbn.net/`; your own Encoder is faster and private. See [Private Encoder](Private-Encoder). Keep it pointing to a working Web Encoder even if you use Local Encoder: AVideo still needs it for live preview images, thumbnails, timeline previews, recordings and server-side uploads ([why](Local-Encoder#why-the-web-encoder-is-still-required)).

## Find the upload menu

Open the **camera icon** in the top bar. This example shows a site with the Web Encoder, Direct upload, Local Encoder and live options available:

![Opening the upload menu with the surrounding page visible and comparing the available methods](images/upload-guides/choose-an-upload-method.webp)

Live-stream buttons start a different workflow. Your administrator can hide or rename options.

See the [illustrated video form](User-manual#fill-in-the-video-information) for the title, description and poster you add after uploading, or browse all [Visual Guides](Visual-Guides).

## Detailed comparison: pros and cons

### 1. Local Encoder — recommended desktop option

[Local Encoder](https://github.com/YPT-ME/Local-Encoder) prepares videos on your computer and sends the finished files and preview images to your site.

**Pros**

- Can encode faster using your processor or a supported graphics card, without waiting for a shared server queue.
- Moves conversion work off the Encoder server.
- Downloads YouTube and other supported links through your own connection, which can help when the source site blocks the Encoder server's IP address.
- Ready-to-use downloads for Windows, macOS and Linux; no separate Python or FFmpeg installation needed.

**Cons**

- Your computer and the program must stay running until processing and upload finish.
- Speed depends on your computer and connection; YouTube restrictions can still prevent a download.
- A working Web Encoder is still required for AVideo's media services; Local Encoder does not replace it. Audio-only input and WebM output also remain Web Encoder workflows.

See [Local Encoder: download, setup and when to use it](Local-Encoder).

### 2. Encode video and audio — Web Encoder

If the Web Encoder asks for a valid audio or video file, open the original in a player and check it before uploading again. Changing a filename to end in `.mp4` does not convert the file. For **Import Video**, paste the video page or media link. An image link won't work.

On a public demo with shared accounts, you may see **Too many requests** after several uploads. Wait up to ten minutes before starting another video. Existing videos can still finish processing.

**Pros**

- Accepts most video and audio formats from phones, cameras and editing programs.
- Creates several qualities, so viewers with slow and fast connections can both watch.
- Creates the poster image (JPG) and the animated previews (GIF and WebP) from the middle of the video.
- Can create MP4, HLS, WebM or audio-only (MP3) versions.

**Cons**

- Takes time: the file is uploaded, then converted.
- Uses a lot of CPU on the Encoder server, especially for 4K or many jobs at once.
- Uses more disk space: every quality is a separate copy.

### 3. Direct MP4 or WebM upload

**Pros**

- The video is available right away; there is no conversion.
- Uses no CPU for encoding.

**Cons**

- The file must already be web-compatible. `.mp4` is only a container: the video and audio codecs inside also matter. MP4 with H.264 video and AAC audio is the safe choice.
- Only the uploaded quality exists; there are no lower qualities for slow connections.
- No poster or animated preview is created automatically. Upload them yourself (tab **Thumbnails** when you edit the video) or install the [MP4ThumbsAndGif](MP4ThumbsAndGif-Plugin) plugin.

### 4. Embed a video link

**Pros**

- No storage and no video traffic on your server.
- Quick: no upload or conversion.

**Cons**

- The other service controls the video: it can delete it, block countries, add its own ads or forbid embedding.
- Privacy rules of the other service apply.

### 5. Third-party application upload

- Lets a mobile app, a script or another system send files to AVideo. Video files still go through the Encoder.
- The application must handle the account password safely, retries and errors.

See [Upload from third-party applications](Upload-videos-from-third-party-applications) and the [API guide](AVideo-Platform-API).

## Before uploading

- You are signed in with an account that can upload (see [Who can upload?](#who-can-upload)).
- The file plays correctly on your computer.
- The server has enough free disk space for the original file, temporary files and the converted versions.
- An Encoder is set when you use **Encode video and audio**.

## Use the Web Encoder

1. Click the camera icon and choose **Encode video and audio**. The Encoder opens (usually in a new browser tab) and signs you in with your site account.
2. At the top, choose the output: **HLS**, **MP4**, **WEBM** or **Audio**. The Encoder remembers your choice.
   - **HLS** gives adaptive quality; playing HLS needs the [VideoHLS](VideoHLS-Plugin) plugin on your site.
   - **Audio** keeps only the sound (MP3).
3. In the tab **From File**, type the title and description and choose a category (and a release date if the field is shown).
4. Click **Add files...**, choose the file(s), then click **Upload**. Keep the page open until the upload reaches 100%.
5. The job appears in the **Sharing Queue** tab. After the upload is complete you can close the page; the Encoder keeps working.
6. When the job is done, the video appears in **My videos**. Open it and check picture, sound and qualities. Change tags, privacy and other details by editing the video there.

[Watch the actual Web Encoder file upload (MP4)](images/upload-guides/web-encoder-from-file.mp4). The source upload was performed; the converted lesson was verified separately in AVideo. Read the [visual steps and queue stages](Upload-Visual-Guide#1-upload-and-convert-with-the-web-encoder) before treating upload completion as publication.

How long encoding takes depends on the source file, the outputs chosen, the queue and the Encoder server's CPU. A long wait is not automatically an error: check in **Sharing Queue** that the job is still progressing before you upload again. If it is not, follow [A video is stuck: check in this order](Private-Encoder#a-video-is-stuck-or-never-finishes-check-in-this-order).

## Resolutions

Resolution is the height of the picture, such as 720p or 1080p. A higher number looks sharper but needs more encoding time, storage and viewer bandwidth. It cannot add detail that the original recording does not have.

### Automatic resolutions — default and recommended

The Encoder reads the source and creates only the enabled resolutions that are **not larger** than the source. It never upscales.

| Resolution | Common name | Plain-language note |
| ---: | --- | --- |
| 2160p | 4K/UHD | Highest quality; needs a lot of processing, storage and bandwidth |
| 1440p | 2K/QHD | Sharper than 1080p, much heavier than ordinary HD |
| 1080p | Full HD | Good for large screens when the source is really 1080p or more |
| 720p | HD | Good balance between clarity and data use |
| 540p | SD | Middle step for mobile viewing |
| 480p | SD | Less data, less detail |
| 360p | Low | Slow connections and older devices |
| 240p | Very low | Very slow connections |

The Encoder administrator chooses which of these are created in the Encoder, tab **Configurations → Resolutions**. A site administrator is not automatically an Encoder administrator: see [Encoder administrators](Private-Encoder#encoder-administrators-are-not-site-administrators). To add a resolution to a video that is already published, see [lower resolution for a published video](Private-Encoder#common-questions).

### What happens with a standard source

A **720p** source creates 720p and the enabled lower resolutions (for example 480p, 360p and 240p). It never creates 1080p, 1440p or 2160p from it.

### What happens with a non-standard source

A **718p** source is slightly below 720p, so 720p is skipped and the Encoder starts at the next lower enabled resolution (for example 540p or 480p). Export your videos at a standard size such as 720p or 1080p to avoid this.

For automatic MP4 and WebM, the CustomizeAdvanced option **Save the original video resolution** (`saveOriginalVideoResolution`) adds one more file at the source size in such cases.

### Why multiple resolutions help

- A phone on a slow connection can play a smaller quality instead of buffering.
- A TV or desktop on a fast connection can play the larger quality.
- With HLS, the player switches quality automatically while the video plays.

### Choosing automatic, fixed, or one quality

| Choice | Advantage | Cost/tradeoff |
| --- | --- | --- |
| Automatic resolutions (default) | Adapts to each source, never upscales | The list of qualities can differ between videos |
| Fixed **Low / SD / HD** (360p / 540p / 720p MP4) | Same list for every video | A small source is upscaled, which wastes resources |
| One quality: **Save MP4 videos in a single resolution** | Fastest, least storage | No lower quality for slow connections |
| HLS | The player changes quality as the connection changes | Many small files; more encoding work |

### Change or disable automatic resolution selection

Disabling automatic selection is not recommended for a normal site.

1. Open **Admin Panel → Plugins**, find **CustomizeAdvanced** and click **Edit parameters**.
2. Tick **Show Advanced Options** (most of these settings are advanced).
3. Change the settings you need and save:

| Setting | What it does |
| --- | --- |
| `showOnlyEncoderAutomaticResolutions` | On (default): the Encoder shows the automatic **HLS / MP4 / WEBM / Audio** choices. Off: the Encoder's **Advanced** tab shows **Multi Bitrate HLS**, **Low**, **SD**, **HD**, **Extract Audio**, **Create Video Spectrum** and **Extract WebM Video** instead. |
| `doNotShowEncoderResolutionLow` | Hides **Low** (360p) |
| `doNotShowEncoderResolutionSD` | Hides **SD** (540p) |
| `doNotShowEncoderResolutionHD` | Hides **HD** (720p) |
| `doNotShowEncoderHLS` | Hides **Multi Bitrate HLS** |
| `doNotShowEncoderAutomaticHLS`, `doNotShowEncoderAutomaticMP4`, `doNotShowEncoderAutomaticWebm`, `doNotShowEncoderAutomaticAudio` | Hide one of the automatic choices |
| **Save MP4 videos in a single resolution** (`singleResolution`) | Saves MP4 in one resolution, up to the maximum you pick; needs automatic resolutions |

The Encoder reads these settings from your site; reload the Encoder page (wait about a minute) to see a change. Test with one short video before telling your users.

### Resolution recommendations

1. Export source videos at a standard size such as 720p, 1080p, 1440p or 2160p.
2. Keep automatic resolutions on.
3. Do not upscale a low-quality source just to show a bigger number.
4. Enable only the resolutions your audience needs; each one costs processing, storage and traffic.
5. Consider [CDN](CDN-Plugin) when your server's bandwidth becomes a limit and [CDN Storage](CDN-Storage) when your disk is too small.

## Direct MP4 or WebM upload

Use direct upload only when you know the file is ready for web playback.

**Turn it on** (it is off by default):

1. Open **Admin Panel → Plugins**, find **CustomizeAdvanced**, click **Edit parameters** and tick **Show Advanced Options**.
2. Untick **Disable direct upload** (`doNotShowUploadMP4Button`) and save.

![Show the direct MP4 upload button](https://user-images.githubusercontent.com/18009293/147837736-38a61321-741a-48ec-b85e-faa8f15e2883.png)

**Accepted files:** MP4 and WebM (video), MP3 and OGG (audio), PDF, JPG, JPEG, PNG, GIF and WebP (images), and ZIP (off by default). Each type can be turned off with `disableMP4Upload`, `disableMP3Upload`, `disablePDFUpload`, `disableImageUpload` and `disableZipUpload`. Rename the menu item with `uploadMP4ButtonLabel`.

**Upload:** click the camera icon → **Direct upload**, click **Browse files** (or drag the file into the box on a computer) and choose the file. The upload starts at once and shows its progress; if the site refuses the file, the reason appears next to its name. Wait for **Upload done**, then review **Details**, **Thumbnails** and **Privacy**, and click **Save changes**.

[Watch direct upload, metadata and privacy (MP4)](images/upload-guides/direct-upload-and-save.mp4). The example saves an original lesson as **Unlisted**. Add a poster separately under **Thumbnails → Poster**; see the [animated poster upload](Upload-Visual-Guide#add-a-clear-poster).

Common signs of an incompatible file:

- sound without picture, or picture without sound;
- plays in one browser but not in another;
- never starts on phones;
- seeking does not work well.

The simplest fix is to upload the original file again with **Encode video and audio**.

## Embedded videos

An embedded video stays on the other service. AVideo does not copy it and cannot stop that service from removing it, adding ads, blocking a country or forbidding embedding. Open the video page while signed out to test it before you share it.

Only embed content you are allowed to publish.

Open the camera menu → **Embed a video link**, enter **Video Link**, review **Details** and **Privacy**, then **Save changes**. See the [hosted-MP4 link animation](Upload-Visual-Guide#5-embed-a-link-keep-the-video-on-its-host).

To **download a copy** instead, use the Web Encoder's **Import Video** tab: paste an authorized URL, review the output/category/release options and click **Share**. Follow **Sharing Queue** afterward. The [URL import animation](Upload-Visual-Guide#4-import-a-url-download-a-copy) previews that form without submitting it. Importing and embedding are different workflows.

## MP4 or HLS?

MP4 and HLS are ways to deliver the video, not quality levels.

| Question | MP4 | HLS |
| --- | --- | --- |
| How it is stored | One file per quality | A playlist plus many small segment files per quality |
| Quality switching | Several MP4 qualities are offered with the [VideoResolutionSwitcher](VideoResolutionSwitcher-Plugin) plugin | Built in: the player switches automatically |
| Downloads | Easy to offer as a download | Make an MP4 copy to offer a simple download (see [Convert videos to MP4 and MP3](Automatically-Convert-Videos-to-MP4-and-MP3)) |
| Storage | Few, larger files | Many small files |
| Needs | Nothing extra | The [VideoHLS](VideoHLS-Plugin) plugin |

### MP4

MP4 is the simplest and most widely compatible choice when it contains browser-friendly codecs. It works with every storage option.

### HLS — recommended for adaptive streaming

HLS splits the video into small pieces. When several qualities exist, the player moves to a smaller quality on a slow connection and back to a larger one when the connection improves. This reduces buffering.

HLS is **not DRM**. It makes direct copying harder and can be combined with access control, but a viewer who is allowed to watch can still record the screen.

Because HLS creates many small files, use a storage option that supports it, such as local disk or [CDN Storage](CDN-Storage). [CDN](CDN-Plugin) can reduce traffic on your server.

## Other content types

| Content | How to add it | What viewers see |
| --- | --- | --- |
| Audio | MP3 or OGG with **Direct upload**, or any audio/video file with the Encoder's **Audio** option | An audio player |
| Image | JPG, PNG, GIF or WebP with **Direct upload** | The image in your catalog |
| Document | PDF with **Direct upload** | The document |
| Article | **Add Article** ([Articles](Articles-Plugin) plugin) | A written page in the same catalog as videos |

See also [Image Gallery](ImageGallery-Plugin) and [Video Documents](VideoDocuments-Plugin) (attach documents to videos).

## Who can upload?

Administrators can always upload. To let other people upload:

| Who | Where |
| --- | --- |
| Every signed-in user | **Site Configurations → Regular Configuration → Authenticated users can upload videos** = **Yes** |
| One user | **Users**, edit the user, turn on **Can Upload Videos** |
| A user group | [Permissions](Permissions-Plugin) plugin, permission **Upload Videos** |

![Allow signed-in users to upload](https://user-images.githubusercontent.com/18009293/140549084-75252598-70e2-4678-b2ed-97724f940576.gif)

![Give upload permission to one user](https://user-images.githubusercontent.com/18009293/140518536-c6d8a928-40e0-48f6-83f5-fb8ad6903834.gif)

A user can still be blocked by:

- the CustomizeUser option `onlyVerifiedEmailCanUpload` (only users with a verified e-mail can upload);
- a full storage quota from the [DiskUploadQuota](DiskUploadQuota-plugin) plugin.

Upload permission does not give administrator access. Do not make someone an administrator only so they can upload.

## Why was my upload rejected?

### How do I upload bigger files? (size limit)

AVideo has no "maximum video size" option. The limit is set in PHP on the server that receives the file. To go from, for example, 100 MB to 500 MB, set `upload_max_filesize` and `post_max_size` to `500M` or more on that server ([commands below](#raise-the-limits--advanced-server-access-needed)). Which server depends on the method:

- **Encode video and audio:** the browser sends the file to the Encoder in 5 MB pieces, so the total size is limited only by free disk space on the Encoder. Each piece must still fit in PHP's limits on the Encoder server: a fresh Ubuntu allows only 2 MB per file (`upload_max_filesize = 2M`), which is too small. Set at least `100M` there. The Encoder then sends the finished files to your site by itself, in pieces, so your site's PHP limits do not matter for encoded videos. On a public Encoder, only its operator can change its limits.
- **Direct upload** and **third-party app upload:** the whole file goes to your site in one request. The limit is the smaller of PHP's `upload_max_filesize` and `post_max_size` on your site. Apache 2.4.54 and newer also refuse any request larger than 1 GB unless `LimitRequestBody` is raised.
- A proxy, firewall or CDN in front of your site (for example Cloudflare) can have its own, smaller upload limit.

To see your site's current limit, open `https://your-domain.com/status` (replace `your-domain.com` with your site) and look at `max_file_size`. For the Encoder server's own limit, open the Encoder's **Advanced** tab: **Streamer info → Max File Size**.

### Raise the limits — Advanced (server access needed)

Run this on the server that receives the file: your site's server for direct uploads, the Encoder server for **Encode video and audio** (once if both run on the same server). Back up first: the commands save a copy of `php.ini`.

Open a terminal on the server (SSH) and paste:

```bash
PHPV=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
INI="/etc/php/$PHPV/apache2/php.ini"
sudo cp "$INI" "$INI.bak"
sudo sed -i -E 's/^upload_max_filesize *=.*/upload_max_filesize = 10G/; s/^post_max_size *=.*/post_max_size = 10G/' "$INI"
grep -E '^(upload_max_filesize|post_max_size)' "$INI"
```

It sets both limits to 10 GB (the value AVideo's Docker image uses; replace `10G` with the size you need). The last command must print `post_max_size = 10G` and `upload_max_filesize = 10G`.

For files larger than 1 GB sent directly to your site, also raise Apache's request limit:

```bash
echo 'LimitRequestBody 10737418240' | sudo tee /etc/apache2/conf-available/avideo-upload.conf
sudo a2enconf avideo-upload
sudo apache2ctl configtest
```

`configtest` must print `Syntax OK`. Do not add a comment on the same line as `LimitRequestBody`: Apache refuses to start. Then apply all changes:

```bash
sudo systemctl restart apache2
```

To undo: `sudo a2disconf avideo-upload`, copy `php.ini.bak` back over `php.ini`, and restart Apache.

### Problems

| If you see... | Check first |
| --- | --- |
| Upload rejected immediately | Upload permission, file type (see accepted files), the size limits above |
| Encoder upload fails on every file, even small ones | `upload_max_filesize` on the Encoder server is smaller than 5 MB |
| Progress stops before 100% | Internet connection, proxy/CDN limit, Apache `LimitRequestBody`, free disk space |
| "Sorry, your storage limit has run out" | Your site has a total-minutes limit (`$global['videoStorageLimitMinutes']` in `videos/configuration.php`) |
| Upload reaches 100% but no Encoder job appears, or the job never finishes | Follow [A video is stuck: check in this order](Private-Encoder#a-video-is-stuck-or-never-finishes-check-in-this-order) |
| Encoder job fails | Source codec, free disk and CPU/RAM on the Encoder, the error in the queue (see the [message table](Private-Encoder#a-video-is-stuck-or-never-finishes-check-in-this-order)); see also [Encoder problem alerts](Encoder-Problem-Alerts) |
| **Your site is banned** or **We could not find your streamer site!** in the Encoder | See [Encoder cannot find the Streamer](Encoder-Error-We-could-not-found-your-streamer-site!) |
| Video finishes but has no image | For direct uploads, see [MP4ThumbsAndGif](MP4ThumbsAndGif-Plugin) or upload the image in the **Thumbnails** tab |

Uploading the same large file again and again creates duplicate jobs and uses more disk space. Check the queue first.

When asking for help, include the upload method, the file size, the time of the failure and the related lines from the logs (see [How to find errors](How-to-find-errors-on-AVideo-Platform)). Never publish passwords, API keys or the contents of `videos/configuration.php`.

## Common upload questions

**Is a direct upload always faster?** It skips encoding, so the video is available sooner, but only plays everywhere if the file is already web-compatible.

**Does the `.mp4` extension mean every browser can play it?** No. MP4 is a container; the codecs inside matter.

**Why do I use more disk space than the original file?** Each quality is a separate copy, plus HLS files, images and temporary files. See [Hardware Requirements](AVideo-Platform-Hardware-Requirements).

**Why does the Encoder not create 1080p from my 720p source?** It never upscales: a bigger copy would cost more without adding detail.

**Does HLS stop downloads?** No. HLS is not DRM.

**Can users upload from another app?** Yes. See [Upload from third-party applications](Upload-videos-from-third-party-applications).

## Related pages

| Page or plugin | Why it helps |
| --- | --- |
| [Local Encoder](Local-Encoder) | Encode on your computer and upload the finished videos to AVideo. |
| [Private Encoder](Private-Encoder) | Install and connect your own Web Encoder. |
| [Bulk upload](Bulk-Upload-Videos) | Add many files at once. |
| [Upload videos from third-party applications](Upload-videos-from-third-party-applications) | Send files from apps and scripts. |
| [VideoHLS plugin](VideoHLS-Plugin) | Adaptive-quality HLS playback (paid add-on). |
| [MP4ThumbsAndGif plugin](MP4ThumbsAndGif-Plugin) | Images for direct uploads (paid add-on). |
| [Convert videos to MP4 and MP3](Automatically-Convert-Videos-to-MP4-and-MP3) | Downloadable MP4 and MP3 copies. |
| [DiskUploadQuota plugin](DiskUploadQuota-plugin) | Storage allowance per user (paid add-on). |
| [CDN Storage](CDN-Storage) | Move media to remote storage. |
| [How to find errors](How-to-find-errors-on-AVideo-Platform) | Where to find useful error details. |
