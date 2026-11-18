# Automatically convert videos to MP4 and MP3

AVideo can keep an extra **MP4** copy of HLS videos (easy to download and to watch offline) and an **MP3** copy of videos (to listen with the screen off, like a podcast). Each copy uses extra disk space.

The automatic MP4 conversion of older videos needs the [Scheduler plugin](Scheduler-Plugin) and its cron job.

---

### HLS to MP4 Conversion

#### Why Convert to MP4?

- HLS videos are made for streaming and are split into many small files, so they are hard to download.
- An MP4 copy is one file that is easy to download and to watch offline.

#### How to Enable

This option belongs to the [VideoHLS plugin](VideoHLS-Plugin), a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

1. Open **Admin Panel → Plugins**, find **VideoHLS** and click **Edit parameters**.
2. Turn on `autoConvertToMp4` and save.

When it is on:

- the Encoder also creates the MP4 copy while it encodes a new HLS video;
- every minute, the Scheduler looks for HLS videos that still have no MP4 copy and converts them on your site's server. A failed conversion is tried again later.

The MP4 copy is saved as `index.mp4` in the video's folder.

#### How to Convert Manually

**Advanced (server access needed).** To convert all existing HLS videos now, open a terminal on the server (SSH) and run:

```bash
cd /var/www/html/AVideo/plugin/VideoHLS/tools
sudo -u www-data php convertToMP4.php
```

- Only active, unlisted, fans-only and scheduled videos are converted. Videos that already have an MP4 are skipped.
- To create the MP4 again even if it already exists, add `1`:

```bash
sudo -u www-data php convertToMP4.php 1
```

Running as `www-data` keeps the new files owned by the web server. This can take a long time on a large site.

---

### Video to MP3 Conversion

#### Why Convert to MP3?

- Viewers can listen to the audio only, for example podcasts, lectures or music.
- Mobile users can listen with the screen locked.

#### How to Enable

1. Open **Admin Panel → Plugins**, find **CustomizeAdvanced** and click **Edit parameters**.
2. Turn on `autoConvertVideosToMP3` and save.

The MP3 is created:

- by the Encoder while it encodes a new video;
- on your site's server when a new video finishes encoding or is uploaded with **Direct upload**;
- the first time the page of an existing video without MP3 is opened (for a long video the MP3 may appear only on a later visit).

To show an **MP3** download button, see [Enable MP3 Download](How-to-Enable-MP3-Download-on-AVideo).

To publish a file as audio only (no video), choose **Audio** in the Encoder when you upload it.

#### How to Convert All Videos Manually

**Advanced (server access needed).** Existing videos get their MP3 only when their page is opened. To create the MP3 for all videos now:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php getMp3FromAll.php
```

It creates the MP3 only for videos that do not have one yet and prints `success` or `fail` for each video.

#### How to Convert a Specific Video

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php getMp3FromVideo.php
```

The script asks `Enter the video ID:`. If the MP3 already exists, it asks `Do you want to remove and try again? (y/n):`. At the end it prints `Conversion successful!` or `Conversion failed.`, the steps it ran, and the MP3 duration.

#### Check for MP3 Errors

This script checks every video and creates the MP3 again when it is missing or its length differs from the video by more than 10% (up to four tries per video). It can take a long time:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php verifyAllMP3Lengths.php
```

---

### Benefits of These Features

- **Easier downloads:** with an MP4 copy, HLS videos can be downloaded as one file. See [Enable Video Download](Enable-Video-Download).
- **Offline viewing:** see [VideoOffline plugin](VideoOffline-Plugin).
- **Listen anywhere:** MP3 works for podcasts, lectures and in the car. See also the [mobile app](YPT-Media-Mobile-app).

---

### How It Works Automatically

| Copy | Created during encoding | Created later on your site |
| --- | --- | --- |
| MP4 (`autoConvertToMp4`) | Yes, for new HLS videos | Every minute by the Scheduler, for HLS videos without an MP4 |
| MP3 (`autoConvertVideosToMP3`) | Yes | When the video finishes encoding, and when a video page without MP3 is opened |

### Problems

| Problem | Fix |
| --- | --- |
| Old HLS videos never get an MP4 | Check that the [Scheduler](Scheduler-Plugin) cron job runs, or run `convertToMP4.php` |
| Old videos have no MP3 | Open the video page once, or run `getMp3FromAll.php` |
| The scripts print `Command Line only` | Run them in a terminal, not in the browser |
| MP3 has the wrong length | Run `verifyAllMP3Lengths.php` |
| New videos open as audio only (the address shows `/audio/`) | Update AVideo and the Encoder, click **Clear Cache Directory** and restart the web server (PHP can keep old files in memory). Videos encoded before the update stay marked as audio: encode them again. |
| I do not want MP3 copies | Turn off `autoConvertVideosToMP3`. MP3 files already created stay until you delete them. |
| Extra MP4/MP3 download buttons | See [Why are there several MP4 and MP3 buttons?](Enable-Video-Download#why-are-there-several-mp4-and-mp3-buttons) |

---

### Additional Resources

- [Enable Video Download](Enable-Video-Download)
- [Enable MP3 Download](How-to-Enable-MP3-Download-on-AVideo)
- [Command lines in the install directory](Command-lines-on-install-directory)
