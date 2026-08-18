# Uploading videos and other content

This page helps you choose the safest upload method and solve the most common upload problems. The options you see may be different because an administrator can hide methods or restrict who may upload.

## Which method should I use?

| What you want to do | Recommended method | Important detail |
| --- | --- | --- |
| Upload a video from your computer | **Encode video and audio** | Best compatibility and can create multiple qualities and thumbnails. |
| Publish an already web-compatible file quickly | **Direct MP4/WebM upload** | Faster, but AVideo does not correct incompatible audio or video codecs. |
| Show a video hosted by another service | **Embed a link** | Saves local storage, but availability, ads and privacy depend on that service. |
| Send content from another application | **Third-party upload** | Intended for integrations; the application must be configured correctly. |

If you are unsure, use the Encoder.

## Detailed comparison: pros and cons

The four choices do different jobs. “Fastest” is not always “best,” because a video that uploads quickly but does not play on a phone creates more work later.

### 1. Encode video and audio — recommended

**Pros**

- **Better browser compatibility:** the Encoder converts supported source files into the codecs and formats selected by the administrator.
- **More viewer choices:** it can create several resolutions so people with fast and slow connections can both watch.
- **Automatic images:** it can create the poster image, thumbnails, and animated preview used by supported layouts/plugins.
- **Full ownership and control:** the video stays in the storage and access system chosen by the site owner.
- **Consistent workflow:** files from phones, cameras, screen recorders, and editing programs are handled in the same place.

**Cons**

- **Takes time:** the file must upload and then be processed.
- **Uses CPU/GPU:** encoding can make a small server busy, especially with 4K or several simultaneous jobs.
- **Uses temporary and final storage:** the source, working files, thumbnails, MP4/HLS versions, and optional retained original can exist at the same time.
- **Uses delivery bandwidth:** when videos are served from your own server, the site owner pays for the viewer traffic. [AVideo CDN](CDN-Plugin) can reduce repeated origin traffic.

### 2. Direct MP4 or WebM upload

**Pros**

- **Available sooner:** there is no normal re-encoding wait when the file is already prepared correctly.
- **Saves processing power:** the server does not need to convert the complete video.
- **Full ownership and control:** the site still controls its copy and access rules.

**Cons**

- **Compatibility is your responsibility:** `.mp4` describes a container, not the codecs inside it.
- **Only the uploaded quality is guaranteed:** the site cannot invent the missing lower resolutions without processing.
- **Images may require another feature:** thumbnails and animated previews can depend on [MP4ThumbsAndGif](MP4ThumbsAndGif-Plugin).
- **Storage and traffic still cost money:** direct upload avoids encoding, not hosting or delivery cost.

### 3. Embed a video link

**Pros**

- **Little or no AVideo media storage:** the external provider keeps the video file.
- **Little or no AVideo video bandwidth:** the provider normally sends the media to the viewer.
- **Quick publication:** no upload or encoding is needed when the provider permits embedding.

**Cons**

- **The outside provider controls availability:** deletion, account suspension, country rules, consent screens, or policy changes can break the embed.
- **Advertising and branding may be outside your control.**
- **Privacy rules differ:** an AVideo access page cannot always change what the external provider allows.
- **Provider changes can require maintenance:** an old embed format may stop working.

For a continuous TV/channel link, the streaming provider must supply a stable live URL. An optional program schedule must also come from that provider in a compatible format such as XMLTV; AVideo does not create the television signal or EPG schedule.

### 4. Third-party application upload

**Pros**

- Lets a mobile app, automation, or another trusted system send content to AVideo.
- Can reuse the Encoder workflow so uploaded sources still receive compatible outputs.

**Cons**

- Requires correct API/integration configuration and secure credentials.
- Upload limits, permissions, metadata, retries, and error handling must be implemented by the other application.
- Secrets placed inside public browser code or a distributed mobile application can be extracted.

See [Third-Party Uploads](Upload-videos-from-third-party-applications) and the [API guide](AVideo-Platform-API).

## Before uploading

Check these items first:

- You are signed in with an account allowed to upload.
- The file plays correctly on your computer.
- The title and category are ready.
- The server has enough free storage for the original file, temporary files and converted versions.
- The Encoder is installed and connected when you choose an encoding option.

The upload menu is normally under the camera icon. Names and positions can vary with the theme and enabled plugins.

## Recommended method: use the Encoder

1. Sign in and open the camera/upload menu.
2. Choose **Encode video and audio**.
3. Select the file and complete the information requested by the site.
4. Start the upload and keep the page open until the file transfer finishes.
5. Wait for the encoding queue to finish. You may leave the page after the upload itself is complete.
6. Open the video and confirm that image, sound and available qualities are correct.

| Field | What a beginner should enter |
| --- | --- |
| Title | A short, clear name that tells viewers what the video contains |
| Description | A helpful explanation, links you are allowed to share, and optional chapter times |
| Category | The closest subject area so viewers can find the video |
| Tags/keywords | A few accurate search words; do not add unrelated popular words |
| Thumbnail | A clear image representing the content, when custom thumbnails are enabled |
| Privacy/access | Public, unlisted, inactive, user group, password, or paid access according to the real audience |

Encoding time cannot be predicted from video duration alone. It depends on the input codec, resolution, selected outputs, current queue and the CPU/GPU available to the Encoder. A long wait is not automatically an error; check whether the job is still progressing before retrying it.

As a simple planning example, a **10-minute video may take about 5–15 minutes** on a suitable server. A fast private Encoder can finish sooner; 4K content, HLS, several output qualities, or a busy queue can take much longer.

| Upload choice | Processing and cost advantage |
| --- | --- |
| Private Encoder | Gives you dedicated processing capacity that can grow with demand |
| Direct compatible MP4 | Avoids encoding time when the file is already prepared correctly |
| External embed | Uses the outside provider's storage and delivery, subject to its rules |
| Encoder + CDN Storage | Creates compatible formats and moves supported media to managed remote storage |

The Encoder can normalize codecs, create thumbnails and generate only the output qualities allowed by its configuration. It normally avoids creating a quality higher than the source because upscaling consumes resources without restoring detail.

## Resolutions

Resolution is the number of picture lines, such as 720p or 1080p. A higher number can look sharper, but it also needs more encoding time, storage, and viewer bandwidth. It cannot restore detail missing from the original recording.

### Automatic resolutions — default and recommended

The Encoder reads the source and creates the enabled qualities at or below the useful source size. This gives viewers smaller choices without wasting resources on fake higher-quality copies.

| Resolution | Common name | Best suited to | Plain-language note |
| ---: | --- | --- | --- |
| 2160p | 4K/UHD | Large 4K screens and high-detail originals | Highest listed quality; needs substantial processing, storage, and bandwidth |
| 1440p | 2K/QHD | High-resolution screens, gaming, or professional material | Sharper than 1080p, but much heavier than ordinary HD |
| 1080p | Full HD | General high-quality video and television screens | Common premium quality when the source is truly 1080p or higher |
| 720p | HD | Web video, laptops, tablets, and embeds | Good balance between clarity and data use |
| 540p | SD/intermediate | Mobile viewing and moderate connections | Useful middle step on some profiles |
| 480p | SD | Smaller screens and lower bandwidth | Uses less data, with less detail |
| 360p | Low | Slow connections and older devices | Can look soft or pixelated on a large screen |
| 240p | Very low | Extremely limited connections | Lowest detail, but may remain watchable when larger qualities buffer |

The exact list depends on the qualities enabled by the administrator and Encoder profile. A site does not have to create all eight versions.

### What happens with a standard source

If a standard **720p** source is uploaded and the lower profiles are enabled, automatic selection can create **720p, 480p, 360p, and 240p**. It normally avoids 1080p, 1440p, and 2160p because increasing the pixel count does not improve the original detail.

### What happens with a non-standard source

The original guide used a **718p** source as an example. Because it is slightly below the standard 720p height, automatic selection may skip 720p and create the next enabled lower qualities, such as 480p, 360p, and 240p. Exporting from the video editor at a standard size such as 720p or 1080p avoids this surprise.

| Source example | Likely automatic result when those profiles are enabled |
| --- | --- |
| 2160p source | 2160p plus enabled lower qualities |
| 1080p source | 1080p plus enabled lower qualities; no useful 1440p/2160p upscaling |
| 720p source | 720p plus enabled lower qualities |
| 718p non-standard source | May skip 720p and start at the next lower enabled standard quality |

### Why multiple resolutions help

- A phone on a slow connection can select a smaller quality instead of stopping to buffer.
- A television or desktop on a fast connection can use the larger quality.
- HLS can change between available qualities while the video is playing.
- The site owner can balance quality against encoding, storage, and delivery cost.

### Choosing automatic, fixed, or one quality

| Choice | Advantage | Cost/tradeoff |
| --- | --- | --- |
| Automatic resolutions | Recommended; adapts to each source and avoids useless upscaling | Exact output list can vary by source |
| Several fixed qualities | Predictable list for viewers | Can upscale a small/non-standard source and consume unnecessary resources |
| One fixed quality | Fastest and uses the least final storage | Viewers on slow connections have no lower-quality option |
| HLS adaptive qualities | Player can change quality as the connection changes | More segments/files and more encoding/storage work |

### Change or disable automatic resolution selection

Disabling automatic selection is possible, but it is not recommended for a normal mixed library.

1. Open **Plugins → CustomizeAdvanced → Edit parameters**.
2. To show manual/non-automatic Encoder choices, clear `showOnlyEncoderAutomaticResolutions`.
3. To hide a specific group from the upload choices, review these original settings:

| Setting | Resolution hidden by the original guide |
| --- | --- |
| `doNotShowEncoderResolutionLow` | 360p/low option |
| `doNotShowEncoderResolutionSD` | 540p/SD option |
| `doNotShowEncoderResolutionHD` | 720p/HD option |

Setting names and profile behavior can change between releases. Record the old value, test one short standard and one non-standard video, and confirm every desired quality before applying the change to users.

### Resolution recommendations

1. Export source videos at a standard size such as 720p, 1080p, 1440p, or 2160p.
2. Keep automatic selection enabled unless your business has a measured reason not to.
3. Do not upscale a low-quality source merely to display a larger number.
4. Create only the qualities your audience needs; every extra quality costs processing, storage, and delivery.
5. Consider [CDN](CDN-Plugin) when origin bandwidth becomes a limit and [CDN Storage](CDN-Storage) when the library should not depend on one local disk.

## Direct MP4 or WebM upload

Use direct upload only when you know that the file is suitable for web playback. The `.mp4` extension alone does not guarantee compatibility: the video and audio codecs inside the file also matter.

Common symptoms of an incompatible direct upload are:

- audio without image, or image without audio;
- playback working on one browser but not another;
- a video that never starts on phones;
- seeking that behaves incorrectly.

Encoding the original file again through the AVideo Encoder is usually the simplest fix. An administrator can show or hide the direct-upload option in **CustomizeAdvanced**; the current setting is named `doNotShowUploadMP4Button`.

## Embedded videos

An embedded video remains hosted by its original provider. AVideo does not copy it or control whether the provider removes it, adds advertising, blocks a country, requires consent, or forbids embedding. Test the finished page while signed out before sharing it.

Only embed content you are authorized to publish. For a continuous TV or live URL, the stream and any XMLTV/EPG schedule must come from your provider; AVideo does not create those sources.

## MP4 or HLS?

MP4 and HLS are delivery formats, not source-file quality levels. Both can work well, but their files, player behavior, and storage needs differ.

| Question | MP4 | HLS |
| --- | --- | --- |
| How the video is stored | Usually one file for each quality | A playlist plus many small segment files for each quality |
| Browser compatibility | Very broad when the internal codecs are compatible | Broad modern streaming support through the configured player |
| Adaptive quality | Requires the appropriate multiple-quality/player configuration | Designed to switch among available qualities during playback |
| Seeking | Uses byte-range requests against the MP4 file | Requests the segment that contains the selected time |
| Storage operations | Fewer, larger objects | Potentially thousands of small objects |
| Protection | Access rules can protect the URL, but an authorized viewer still receives media | Can work with protected playlist/segment delivery, but HLS alone is not DRM |
| Best simple use | Prepared downloads, broad compatibility, and storage providers that handle ordinary files well | Adaptive streaming and viewers whose connection quality changes |

### MP4

MP4 is the simplest and most widely compatible choice when it contains browser-friendly codecs. If several MP4 qualities are created, the appropriate resolution-switching/player feature must present them to the viewer. See [Video Resolution Switcher](VideoResolutionSwitcher-Plugin).

MP4 works with the broadest range of storage choices, including local disk, FTP, S3-compatible storage, B2, and supported storage plugins. Each provider still needs correct permissions, HTTPS, range requests, CORS, and deletion behavior.

### HLS — recommended for adaptive streaming

HLS divides the video into playlists and segments. When several qualities exist, the player can move to a smaller quality during a slow connection and return to a larger quality when conditions improve. This reduces buffering and is a strong viewing advantage.

HLS is **not DRM**. It can make direct-file use less simple and can be combined with authorization, but an authorized viewer or screen-recording tool can still capture delivered content. Use the correct access-control or DRM product when contractual protection is required.

Because HLS can create thousands of small files, use a storage integration that explicitly supports its playlists, segments, permissions, and cleanup. Local storage, supported AVideo storage services, and [CDN Storage](CDN-Storage) are designed choices; test other object/FTP integrations before moving a production HLS library.

[VideoHLS](VideoHLS-Plugin) adds the HLS workflow, while [CDN](CDN-Plugin) can reduce repeated traffic on the main server.

## Other content types

Depending on enabled features, the content area can also accept items that are not conventional videos:

| Content | Common source | What viewers receive |
| --- | --- | --- |
| Audio | MP3 or another supported audio source | An audio player and normal title/category page |
| Image | GIF, PNG, JPG/JPEG, or WebP | An image presented through the site's content catalog |
| Document | PDF when the applicable feature is enabled | A document/download or document-style content page |
| Article | Text entered directly in the manager | A written page that can appear in the same catalog as videos |

These options depend on installed plugins, permissions, and current configuration. See [Articles](Articles-Plugin), [Image Gallery](ImageGallery-Plugin), and [Video Documents](VideoDocuments-Plugin).

## Who can upload?

Administrators can choose one of three common policies:

| Policy | Who sees the upload feature | Good for |
| --- | --- | --- |
| Administrators only | Only site administrators | A company-controlled catalog |
| Administrators and authenticated users | Signed-in users who pass the site's other rules | A public creator/community platform |
| Administrators and selected users | Only approved creator accounts | Schools, businesses, ministries, partners, or moderated publishers |

A signed-in user may still be blocked by an inactive account, missing e-mail verification, user-group rule, storage quota, or plugin setting. Upload permission does not give administrator access.

![Allow signed-in users to upload](https://user-images.githubusercontent.com/18009293/140549084-75252598-70e2-4678-b2ed-97724f940576.gif)

For a single user, open **Admin → Users**, edit the account and inspect its upload permission. Menu wording can differ by layout. Do not grant administrator access merely to allow uploads.

![Give upload permission to one user](https://user-images.githubusercontent.com/18009293/140518536-c6d8a928-40e0-48f6-83f5-fb8ad6903834.gif)

If you want to offer fast direct MP4 uploads, an administrator can clear `doNotShowUploadMP4Button` in **CustomizeAdvanced**. The Encoder remains the best default because it prepares files for more browsers and devices.

![Show the direct MP4 upload button](https://user-images.githubusercontent.com/18009293/147837736-38a61321-741a-48ec-b85e-faa8f15e2883.png)

## Why was my upload rejected?

Large-file limits are not calculated from RAM by one universal rule. The effective limit can come from several layers:

- browser or reverse-proxy limits;
- PHP settings such as `upload_max_filesize` and `post_max_size`;
- web-server timeouts;
- free space and permissions in temporary and video folders;
- Encoder limits and available storage;
- CDN, firewall or hosting-provider restrictions.

### The older “50% of RAM” limit

The original guide documented an upload path that calculated a maximum file size of approximately **50% of server RAM** because the script copied data between locations in memory. Under that older rule, a **4 GB** upload could require at least **8 GB RAM** and otherwise report an error similar to **“Allowed memory size of … bytes exhausted.”**

Do not treat that as a universal modern formula. Chunked uploads, PHP versions, proxies, containers, the Encoder, and different upload methods can use memory differently. It remains useful when diagnosing an older installation or that exact memory-exhaustion message.

| If you see... | Check first |
| --- | --- |
| Upload rejected immediately | Account permission, extension/type rule, proxy/PHP maximum size |
| Progress stops before 100% | Browser connection, proxy timeout/limit, PHP request limits, temporary disk |
| “Allowed memory size exhausted” | PHP memory limit, upload method, old 50%-of-RAM calculation, and application log |
| Upload reaches 100% but no Encoder job appears | Streamer-to-Encoder URL, credentials, queue, and logs |
| Encoder job fails | Source codec, FFmpeg error, CPU/RAM, temporary/free disk, and output profile |
| Video finishes but has no quality/image | Encoder profile, generated files, transfer back to AVideo, and related plugins |

If the progress stops before reaching 100%, check the transfer limits. If it reaches 100% but never becomes playable, check the Encoder queue and logs. Repeatedly uploading the same large file can create duplicate jobs and consume more space.

When requesting help, include the upload method, approximate file size, time of failure, job status and the relevant Streamer and Encoder log lines. Never publish passwords, API keys or the contents of `videos/configuration.php`.

## Common upload questions

**Does a direct upload always finish faster?** It skips normal encoding, so publishing can be faster, but only when the file is already browser-compatible and the needed thumbnail/quality behavior is available.

**Does the `.mp4` extension mean every browser can play it?** No. MP4 is a container. The video/audio codecs, file structure, web-server response, and browser support also matter.

**Why did one source create files larger than the original?** Multiple resolutions, MP4/HLS outputs, thumbnails, temporary files, and optional original-file retention all add space. See the measured example in [Hardware Requirements](AVideo-Platform-Hardware-Requirements).

**Why does the Encoder not create 1080p from my 720p source?** The normal automatic behavior avoids upscaling because it increases processing and storage without recreating detail that the source does not contain.

**Is HLS a way to stop downloading?** No. HLS improves adaptive delivery but is not DRM. Use the appropriate access-control or DRM product for protected content.

**How much RAM permits a particular upload size?** There is no universal file-size-to-RAM rule. Browser/proxy/PHP limits, temporary disk, free storage, timeouts, Encoder profiles, and concurrent jobs all contribute.

**Can users upload from another app?** Yes, through the supported integration/API workflow. Start with [Upload from Third-Party Applications](Upload-videos-from-third-party-applications) and [AVideo Platform API](AVideo-Platform-API).

## Related pages

| Page or plugin | Why it helps |
| --- | --- |
| [Upload videos from third-party applications](Upload-videos-from-third-party-applications) | Connects mobile apps and other systems to the upload workflow. |
| [VideoHLS plugin](VideoHLS-Plugin) | Creates adaptive-quality HLS video for smoother playback. |
| [MP4ThumbsAndGif plugin](MP4ThumbsAndGif-Plugin) | Adds thumbnails and animated previews to direct MP4 uploads. |
| [DiskUploadQuota plugin](DiskUploadQuota-plugin) | Lets administrators give each user a storage allowance. |
| [CDN Storage](CDN-Storage) | Moves supported media to managed remote storage. |
| [How to find errors](How-to-find-errors-on-AVideo-Platform) | Shows where to find useful error details. |
