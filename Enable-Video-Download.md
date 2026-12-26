# Enable Video Download

By default, viewers cannot download videos. When downloads are allowed, a **Download** button appears under the video player and lists the files that can be saved.

## Allow downloads on the whole site

1. Open **Site Configurations** (or **Admin Panel → Settings → Site Settings**).
2. Open the **Advanced Configuration** tab.
3. Turn on **Allow download video** and save.

![Site Configurations, Advanced Configuration tab: Allow download video turned on](images/download-guides/allow-download-video.webp)

This is the main switch. When it is off, videos and audio cannot be downloaded from the video page, and the options below have no effect.

## Limit who can download

These options are in **Admin Panel → Plugins → CustomizeUser → Edit parameters**.

![CustomizeUser parameters filtered by download: nonAdminCannotDownload, userCanAllowFilesDownload and userCanAllowFilesDownloadSelectPerVideo](images/download-guides/customizeuser-download-options.webp)

### nonAdminCannotDownload

Only administrators can download.

### userCanAllowFilesDownload

Each content owner decides whether all of their videos can be downloaded, with the switch **Allow Download My Videos** (shown in **My Account** and at the top of **My videos**). It is off until the owner turns it on.

![My videos with the Allow Download My Videos switch at the top](images/download-guides/allow-download-my-videos.webp)

### userCanAllowFilesDownloadSelectPerVideo

The content owner must allow each video separately: edit the video, open the **Privacy** tab and turn on **Allow Download This media**. The switch appears only when **Allow Download My Videos** is also on for that owner.

![Video settings, Privacy: Allow Download This media under Sharing and downloads](images/download-guides/allow-download-this-media.webp)

### Categories

Each category has an **Allow Download** setting (**Admin Panel → Contents → Categories**, edit the category). It is **Yes** by default. When it is **No**, videos in that category cannot be downloaded.

## Why can a video not be downloaded?

Administrators can open a checker that lists every rule for one video. In **My videos**, open the video's **More Options (…) → Download File → Check downloads**. This is a diagnostic checklist, not a download action. It replaces the old **Download disabled** label and crossed-out icon; its presence does not mean that downloads are disabled. See [Edit a video](Editing-Videos#check-download-availability). You can also open this address (replace the domain and the video ID):

`https://your-domain.com/view/downloadChecker.php?videos_id=123`

The **Download** button is also hidden when the **CustomizeAdvanced** option `disableShareAndPlaylist` is on (it hides the Share and Download buttons).

To also offer an MP3 of each video, see [How to Enable MP3 Download](How-to-Enable-MP3-Download-on-AVideo).

## Why are there several MP4 and MP3 buttons?

The **Download** list shows every file the video has: one button per quality, plus the MP3 if there is one (marked **Direct download**). For HLS videos, VideoHLS adds **MP4** and **MP3** buttons marked **Convert HLS**: they build the file on request. Without CDN Storage, they are not added when the converted file already exists on your disk.

There is no setting to hide single buttons. To hide all **Convert HLS** buttons, add this CSS ([Add custom CSS](Site-Design-and-Templates#add-a-custom-css-or-javascript)):

```css
.downloadBtnMP3, .downloadBtnMP4 {
    display: none;
}
```

# Download HLS files

## Understanding HLS Format

HLS videos are stored as many small encrypted pieces, so there is no single file to download. To download an HLS video, the site first converts it to one MP4 (or MP3) file. This needs the [VideoHLS plugin](VideoHLS-Plugin). The download rules above still apply, except that administrators can always use the **Download** button in **My videos**.

## Downloading Your HLS Video

- **On the video page:** for HLS videos, the **Download** button also lists **MP4** and **MP3**.
- **In My videos:** click **Download** on the video row.

The conversion runs on your server when someone asks for it. It can take several minutes, depending on the video length and your server's CPU. Once a converted file exists, the next downloads start right away.

## Steps to Convert and Download

1. Open **My videos**.
2. On the video row, click **Download**. A new window opens.
3. Choose:
   - **Download MP4**: converts the video to MP4 (if needed) and downloads it.
   - **Download MP3**: extracts the audio as MP3 (if needed) and downloads it.
   - **Delete**: shown when a converted MP4 already exists and you can edit the video. It removes the converted files to free space (currently this works only for videos stored on [CDN Storage](CDN-Storage)).
4. Keep the window open. The download starts automatically when the conversion finishes.

![chrome-capture-2024-0-26](https://github.com/WWBN/AVideo/assets/18009293/f01d187d-c12e-465b-812c-e7dae428440e)

To prepare MP4 copies in advance, turn on `autoConvertToMp4` in **VideoHLS → Edit parameters**. New HLS videos then get an MP4 copy automatically, and existing videos are converted in the background (this needs the [Scheduler plugin](Scheduler-Plugin) cron job). MP4 copies use extra disk space.
