To broadcast live to your AVideo Platform, you’ll need an app or use the easiest way: **livestream directly from your browser**! This feature requires you to enable the [[WebRTC plugin](https://github.com/WWBN/AVideo/wiki/WebRTC-plugin)](https://github.com/WWBN/AVideo/wiki/WebRTC-plugin). With this setup, you can start a livestream with just a few clicks—no additional software needed!

AVideo also supports RTMP Publisher tools for more advanced users. These tools are sometimes called “live streaming video encoders” or “live video tools.”


# Livestreaming From Your Browser (The Easiest Way)

The simplest way to broadcast live is directly from your browser. To do this, you’ll need to enable the [[WebRTC plugin](https://github.com/WWBN/AVideo/wiki/WebRTC-plugin)](https://github.com/WWBN/AVideo/wiki/WebRTC-plugin) in your AVideo platform. Once enabled, you can start a livestream with a single click without needing to copy any stream keys or install additional software. This method is perfect for anyone looking for a quick and easy way to go live.

![chrome-capture-2025-0-13 (3)](https://github.com/user-attachments/assets/0a49aaf5-8ebf-4f7b-8105-52b0dbeae9d6)

# From PC

The best free way to make a live stream is to use the [[OBS Studio](https://obsproject.com/)](https://obsproject.com/). OBS is a free and open-source software for video recording and live streaming available for Windows, Mac, or Linux.

### More RTMP Publishers:

* OBS Studio
* Streamlabs OBS
* XSplit
* Wirecast
* vMix
* Nvidia Shadowplay
* Lightstream

Each of these software options comes with basic live streaming and recording features. This includes single-destination RTMP streaming, multiple video sources and layouts, chroma-key (i.e., green screen), live switching, and custom transitions. However, each software has its own advantages, disadvantages, and ideal use cases which are important to consider before making your selection.

We have an "old" [[video](https://tutorials.avideo.com/video/9/youphptube-video-stream-with-obs-and-vmix?channelName=yeshua)](https://tutorials.avideo.com/video/9/youphptube-video-stream-with-obs-and-vmix?channelName=yeshua) that shows how to make a live stream from the PC.

# Parameters

To livestream using third-party software, you’ll need to provide the **Server URL** and the **Stream name/key** from your **Devices Stream Info** section.

![image](https://github.com/user-attachments/assets/5b03ea50-c904-429b-b4fc-a16c7c390607)

Note: If you change your password, you will also change the **Server URL** parameter, so make sure you update the app when you change your password.

# Permissions

In order for your users to do live streams, you must grant them the correct permissions. To add the permission to make a stream:

1. Go to the **User Management Panel**.
2. Edit the user and enable live streaming permissions.

![image](https://user-images.githubusercontent.com/18009293/191079740-e5bc9289-64da-4fa0-8d17-3130e385ef82.png)

If you want to grant streaming permission automatically to every new user, you can do this via the **customizeUser plugin**.

![image](https://user-images.githubusercontent.com/18009293/191080083-29f9ca5e-8993-405a-9876-300d7fa476e0.png)

# Ideal Configuration for Live Streaming to Reduce Buffering

To ensure a smooth live stream with minimal buffering, it’s important to have an optimal configuration. Here are the recommended settings:

* **Video Resolution:** 1280x720
* **Video Bitrate:** 2500 to 4000 kbps
* **Audio Bitrate:** 128 to 256 kbps (stereo)
* **Encoder Preset:** "faster" or "veryfast"
* **Keyframe Interval:** 2 seconds

It’s also important to ensure that you have a good connection with the server you’re streaming to.

To ensure a successful broadcast, the live video must include both audio and video data, not exceed 8 hours, utilize recommended settings (example: must be H264/AAC), and not change settings mid-broadcast. Failure to meet these constraints can lead to unexpected termination of the stream, lower quality for viewers, and unexpected behavior.

### Video Settings

**Key Frame Size** — Recommended 2 seconds. Do not exceed 4 seconds.

**Resolution and Bitrate:**

| Resolution | Frame Rate | Dimensions   | Video Bitrate Range |
|------------|------------|--------------|---------------------|
| 1080p      | 60 FPS     | 1920x1080    | 4,500-9,000 Kbps    |
| 1080p      | 30 FPS     | 1920x1080    | 3,000-6,000 Kbps    |
| 720p       | 60 FPS     | 1280x720     | 2,250-6,000 Kbps    |
| 720p       | 30 FPS     | 1280x720     | 1,500-4,000 Kbps    |
| 480p       | 30 FPS     | 854x480      | 600-2,000 Kbps      |
| 360p       | 30 FPS     | 640x360      | 400-1,000 Kbps      |

**Protocol** — RTMPS Streaming

**Pixel Aspect Ratio** — Aim for 16:9; if you are too far from this ratio we may not be able to support your stream.

### Video Codec

* H.264, Level 4.1 for up to 1080p 30 FPS
* H.264, Level 4.2 for 1080p 60 FPS

### Audio Settings

* **Audio Codec** — AAC low complexity
* **Sample Rate** — 44.1kHz or 48kHz
* **Audio Bitrate** — 128 kbps (preferred) to 256 kbps (do not exceed)
* **Channel Layout** — Stereo

# From Mobile (Deprecated)

Using our mobile apps to stream is now considered deprecated. For the best experience, we recommend the **[YPT Media Live](https://github.com/WWBN/AVideo/wiki/YPT-Media-Mobile-app)** app.

### YPT Media Live

[YPT Media Live](https://github.com/WWBN/AVideo/wiki/YPT-Media-Mobile-app) is the best option if you’re looking for a white-label mobile app. It allows you to livestream directly from your phone to the AVideo platform without requiring the Meeting plugin. With this app, you can enjoy professional-quality streaming on the go.

### Other Mobile Apps

If you prefer other options, you can try [[Larix Broadcaster](https://softvelum.com/larix/)](https://softvelum.com/larix/), which offers excellent quality for both [[iOS](https://apps.apple.com/us/app/larix-broadcaster/id1042474385)](https://apps.apple.com/us/app/larix-broadcaster/id1042474385) and [[Android](https://play.google.com/store/apps/details?id=com.wmspanel.larix_broadcaster&hl=en)](https://play.google.com/store/apps/details?id=com.wmspanel.larix_broadcaster&hl=en).

![image](https://user-images.githubusercontent.com/18009293/99398614-68633d00-28c3-11eb-968f-a7aa8019b519.png)

![image](https://user-images.githubusercontent.com/18009293/99397062-49fc4200-28c1-11eb-9a3c-a71a1d3b1fdc.png)

> If you are the only one connected on the Meet, only your camera will appear on the Livestream.

The advantage of the browser-based method is that your users won’t need to copy and paste URLs or stream keys. Simply log in, click the camera button, and you’re live!