# Local Encoder: prepare videos on your own computer

[Local Encoder](https://github.com/YPT-ME/Local-Encoder) is a desktop application that downloads or reads a video, converts it on your computer, creates preview images, and uploads the finished files to your AVideo site. It is available for Windows, macOS and Linux, with a browser interface in English, Portuguese and Spanish.

**Local Encoder complements the Web Encoder. Your AVideo site still needs a working Web Encoder configured.** We recommend Local Encoder as an additional option for everyday video uploads and single-video URL imports, where it can offer faster encoding and more reliable downloads. The Web Encoder is the public or self-hosted AVideo Encoder opened by **Encode video and audio**; it also provides media services used by AVideo and its plugins.

## Why choose Local Encoder?

- **Encoding can be faster.** It uses your computer's processor and, when supported, its graphics card (NVIDIA, Intel, AMD or Apple). You also avoid waiting in a shared Encoder server's queue. Actual speed depends on your hardware, the video and the output qualities.
- **Less work for the server.** Conversion happens on your computer; the finished videos and preview images are then uploaded to AVideo. Your site still needs storage and bandwidth for those files.
- **A useful alternative for YouTube downloads.** The download uses your own internet connection instead of the Encoder server's IP address. This can improve reliability when YouTube rejects requests from a hosting server. The ready-to-use program includes yt-dlp, FFmpeg and Deno, the tools used to download and process videos.
- **Simple daily use.** Add a video link, select files, drag and drop several videos, or choose videos from a folder on your computer. Follow download, conversion and upload progress on the page. If sending fails, **Try again** can reuse the work already done.

YouTube and other sites change frequently. Download a new Local Encoder release when an update is offered; the project publishes releases when its yt-dlp dependency is updated. Your installed copy still needs to be updated. Downloads remain subject to the source site's availability and restrictions: private, removed or region-blocked videos may still fail. Only import media you are allowed to publish. See also the [yt-dlp FAQ](https://github.com/yt-dlp/yt-dlp/wiki/FAQ).

## Why the Web Encoder is still required

Keep **Site Configurations → Advanced Configuration → Encoder URL** pointing to a working Web Encoder, even when you prepare your uploads with Local Encoder. AVideo still calls that server for the following features, according to the plugins and workflows enabled on your site:

| AVideo feature | What still uses the Web Encoder |
| --- | --- |
| [Live](Live-Plugin) and [LiveLinks](LiveLinks-Plugin) preview images | Capture frames and animated previews from live streams. |
| [MP4ThumbsAndGif](MP4ThumbsAndGif-Plugin) | Generate or choose JPG/GIF/WebP images for existing videos and direct uploads, and create audio waveform images. |
| [VideoThumbnails](VideoThumbnails-Plugin) | Build the image sheet used for previews when viewers move over the player's progress bar. Local Encoder's poster and animated previews do not replace this image sheet. |
| [Recorded live streams and DVR clips](SendRecordedToEncoder-Plugin) | Send recordings and saved moments to the server's encoding queue. |
| [Meet](Meet-Plugin), [Zoom cloud recordings](ZoomMeetingRecorder-Plugin) and [mobile uploads](MobileManager-Plugin) | Send recordings or uploaded media to the Web Encoder through AVideo's server-side upload and queue flow. |
| [Playlists played live and the TV guide](PlayLists-Plugin) | Start the playlist-to-live process and retrieve its program guide (EPG). Ordinary playlist playback is a separate feature. |
| Adding an external video with **Embed a video link** | Retrieve the title, duration, description and thumbnail for supported external page links. |

Local Encoder sends the videos you add to its own queue. It does not provide these server endpoints or take over AVideo's requests to them. Using it for uploads does not make the Web Encoder optional.

## Which tool should I use for each task?

| Your task | Recommended approach |
| --- | --- |
| Convert video files from your computer and publish them on AVideo | Try Local Encoder, especially if your computer has a supported graphics card or the Web Encoder queue is busy. |
| Import one YouTube or other supported video link | Try Local Encoder, especially when downloads fail on the Web Encoder server. |
| Process videos while your computer is switched off | Use the Web Encoder; it runs on the server. |
| Handle jobs sent automatically by AVideo or its plugins | Keep the Web Encoder configured. Local Encoder does not receive the server's Encoder queue jobs. |
| Use audio-only input, WebM output or other features not yet supported locally | Use the Web Encoder and check the project's [feature status](https://github.com/YPT-ME/Local-Encoder/blob/main/docs/encoder-parity.md) before switching that workflow. |
| Import a whole YouTube playlist or channel | Follow [Playlist and channel imports](Import-a-Full-playlist-from-Youtube). Local Encoder currently accepts individual video links, not playlist or channel imports. |

Local Encoder prepares MP4 or HLS video according to what the AVideo site accepts; HLS playback needs the [VideoHLS plugin](VideoHLS-Plugin). It does not yet cover every Web Encoder feature.

## Site administrator controls

On updated AVideo sites, the upload menu and upload form link to a download guide hosted on your own site at `plugin/CustomizeAdvanced/localEncoder.php`. It offers direct downloads for Windows, macOS and Linux. An updated Web Encoder also recommends this guide when an individual video-link import fails, either during the initial lookup or later in the download queue.

To hide the promotion, open **Admin Panel → Plugins → CustomizeAdvanced → Edit parameters**, turn off **Show Local Encoder** (`showLocalEncoder`, enabled by default) and save. Reload the upload or Web Encoder page after changing it. The download guide, menu links and import-failure recommendations are hidden when the option is off. This setting does not disable the Web Encoder or change upload permissions. Update both AVideo and the Web Encoder for the full integration; older sites without this option do not show the Encoder recommendation.

## Watch a complete file upload

[Watch Local Encoder from file selection to Sent (MP4)](images/upload-guides/local-encoder-from-file.mp4). This real local upload starts after a successful connection; no password entry is recorded.

The project's [first-upload walkthrough](https://github.com/YPT-ME/Local-Encoder#watch-your-first-upload) adds English AI narration and captions, explains the connection screen and checks playback on AVideo. Its [user guide](https://github.com/YPT-ME/Local-Encoder/blob/main/docs/user-guide.md#connect-and-send) compares **Files**, **Folder** and **Link** and provides the same steps in writing.

Select **Files**, choose the source, fill the optional details and select **Add to queue**. Keep the program and computer running through **Download**, **Convert** and **Send**. Wait for **Sent → The video is on your site. → Open video**. A progress bar at 99% has not finished yet. The [visual guide](Upload-Visual-Guide#2-prepare-and-upload-with-local-encoder) also explains Files, Folder and Link.

Finishing may take much longer when the site moves videos to external storage. In the reviewed local changes (2026-11-24; not a released-version guarantee), **Cancel** stops Local Encoder waiting, while the site may continue its storage work. **Try again** keeps the same site, account and destination. Once the video has arrived, it retries pending preview/audio uploads and completion without converting or sending the video again. Reconnect if access expired; check upload/edit permissions if access is refused. If the destination was deleted, add a new video explicitly. Failed attempts keep local files. See the [technical completion notes](https://github.com/WWBN/AVideo/wiki/Technical-Encoding#local-encoder-completion-recovery).

## Get started

1. Open the [Local Encoder project](https://github.com/YPT-ME/Local-Encoder#download) and follow **Download**, or choose the package for your computer in the [latest release](https://github.com/YPT-ME/Local-Encoder/releases/latest). Use the ready-to-use program, rather than GitHub's **Code** or **Source code** downloads. Python and a separate FFmpeg installation are not needed for these packages.
2. Extract the whole package and open **LocalEncoder** (**LocalEncoder.exe** on Windows). Keep the extracted files together. The program opens its control page in your browser.
3. Enter your **AVideo site address**, **username** and **password**, then click **Connect**. Use an account with [upload permission](About-Video-Upload#who-can-upload). Your computer must be able to reach the site.
4. Add a single video link or choose **Files** or **Folder**. Optionally set a title, description and category. Leave advanced options at their defaults to let the program choose compatible formats and qualities.
5. Click **Add to queue** and keep the computer and Local Encoder running until the job says **Sent** and **The video is on your site.** You can close and reopen the browser page while the program keeps working; quitting the program stops processing.
6. Open **My videos** on your AVideo site and check playback, preview images and qualities.

Keep your site's **Encoder URL** pointing to a working Web Encoder. Do not replace it with the Local Encoder page address or remove the Web Encoder when you start using Local Encoder. The local browser page controls the program on your computer; it does not provide the Web Encoder services listed above.

## Update Local Encoder

The update notice opens the download page; it does not install the update automatically.

[Watch a Windows update from 2.1.3 to 2.1.4 (MP4, 1:21)](images/upload-guides/local-encoder-update-windows.mp4). This real recording follows the notice to GitHub, stops the old version, downloads and extracts the new release into a new folder, gets past the Windows SmartScreen warning (**More info → Run anyway**), and checks the new version number. The Windows menus in the recording are in Portuguese; English captions name each step. No password is entered.

1. Wait for every queued video to finish. The queue is cleared when Local Encoder closes, so update between batches.
2. Click **Stop Local Encoder** at the top of the control page and confirm. You can then close the browser tab. Alternatively, choose **Quit** from the app's icon near the Windows clock or in the Mac menu bar.
3. Choose the latest program for your computer from the [project's download table](https://github.com/YPT-ME/Local-Encoder#download).
4. Extract the whole download into a new folder. On Windows, right-click the ZIP and choose **Extract All…**. Keep the old folder until the new version works.
5. Open **LocalEncoder.exe** on Windows or **LocalEncoder** on Mac from the new folder; on Linux, run `./LocalEncoder` there. Keep all extracted files together.
6. Check that the version at the top of the app's control page matches the release you downloaded. Connect again if asked, update any desktop shortcut to use the new copy, and open the new copy once before launching it from AVideo again.

Saved sites, preferences and send history stay on this computer, separately from the program folder. Videos already published stay on AVideo. If the old version still opens, see the [detailed update checks](https://github.com/YPT-ME/Local-Encoder/blob/main/docs/user-guide.md#update).

## Related guides

- [Upload methods and permissions](About-Video-Upload)
- [Set up your own Web Encoder](Private-Encoder)
- [Fix YouTube signature and URL import errors](youtube-dl-failed-to-extract-signature)
- [Install yt-dlp on a Web Encoder server](Install-yt‐dlp)
