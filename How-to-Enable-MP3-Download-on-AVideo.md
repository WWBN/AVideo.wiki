# How to Enable MP3 Download

AVideo can create an MP3 (audio only) copy of your videos and show an **MP3** button so viewers can download the audio.

## Before you start

MP3 download follows the same rules as video download. First allow downloads: see [Enable Video Download](Enable-Video-Download). If a viewer cannot download a video, they cannot download its MP3 either.

## Steps to Enable MP3 Download

1. Open **Admin Panel → Plugins**, find **CustomizeAdvanced** and click **Edit parameters**.
2. Turn on `autoConvertVideosToMP3`. AVideo then creates an MP3 for each video stored on your site (not for embedded videos).
3. Check that `allowDownloadMP3` is on (it is on by default). It shows the **MP3** button.
4. Save.

## When is the MP3 created?

The MP3 is created by FFmpeg on your server:

- when a new video finishes encoding (for HLS videos the Encoder creates it), or
- the first time an existing video's page is opened. For long videos this can take a while, so the button may only appear on a later visit.

Each MP3 uses extra disk space.

## Result

When the MP3 exists, an **MP3** button appears under the video, and the MP3 is also listed in the **Download** button. For HLS videos, the MP3 may appear only in the **Download** list.

![image](https://github.com/user-attachments/assets/10a31acf-f99a-4109-9461-ba2fd3de4a1e)

For HLS videos, the **Download** button can also convert the video to MP3 on request (needs the [VideoHLS plugin](VideoHLS-Plugin)). See [Download HLS files](Enable-Video-Download#download-hls-files).

## Problems

| Problem | What to check |
| --- | --- |
| No **MP3** button | Look in the **Download** list too. Check that downloads are allowed for this video ([checker](Enable-Video-Download#why-can-a-video-not-be-downloaded)), `allowDownloadMP3` is on, and the video was opened at least once after enabling `autoConvertVideosToMP3`. |
| The MP3 is never created | The video type is video or audio (not an embed), and FFmpeg works on the server. Check the logs: [How to find errors](How-to-find-errors-on-AVideo-Platform). |
