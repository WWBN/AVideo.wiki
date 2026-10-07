# MP4ThumbsAndGif plugin

MP4ThumbsAndGif creates the poster image (JPG) and the animated previews (GIF and WebP) for videos that did **not** go through the Encoder, such as files sent with **Direct upload**. Without it, those videos have no images until you upload them yourself.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

Videos uploaded with **Encode video and audio** do not need this plugin: the Encoder already creates their images. See [Automatic thumbnails for direct MP4 uploads](<Automatic-Thumbs-(JPG-GIF)-on-direct-uploaded-MP4-videos>).

## How it works

The plugin does not create the images on your site's server. It asks your **Encoder** to open the video on your site and send back the images:

- **JPG poster:** one frame from the middle of the video.
- **GIF and WebP previews:** a 3-second animation from the middle of the video.
- **Audio (MP3):** a sound-wave image.

So you need:

- an Encoder set in **Site Configurations → Advanced Configuration → Encoder URL** (see [Private Encoder](Private-Encoder));
- your site and the Encoder able to reach each other. A site on the public internet can use a public Encoder; a site on a local network needs its own Encoder on that network.

## When images are created

| Content | When | Images |
| --- | --- | --- |
| Video sent with **Direct upload** | When the upload finishes | JPG, GIF, WebP |
| Audio sent with **Direct upload** | When the upload finishes | Sound-wave JPG |
| Link added with **Embed a video link** | When it is saved | JPG, GIF, WebP (for YouTube links, only the JPG thumbnail) |

## Enable it

1. Install the plugin (see [How to install a new plugin](How-To-Install-a-new-Plugin)).
2. Open **Admin Panel → Plugins**, find **MP4ThumbsAndGif** and turn on its switch.
3. Optionally click **Edit parameters** to change the options below.

| Option | Default | What it does |
| --- | --- | --- |
| `defaultDuration` | `5` | Second of the video used for the images when the video length is unknown |
| `showGetJPGGIFButtonOnVideosManager` | on | Shows the **Get Jpeg/Gif** button for each video in **My videos** |
| `generateSpectrumThumbsFromMp3` | on | When videos are listed as audio, creates a sound-wave image from the video's MP3 |

## Choose another image

In **My videos**, click **Get Jpeg/Gif** on a video. A window shows several frames (JPG) and animations (WebP) taken from different moments of the video. Click the image or animation you want to use it.

## Create missing images for existing videos

**Advanced (server access needed).** Automatic images are made only for new uploads. To create the poster and GIF for every video that has no poster yet, open a terminal on the server (SSH) and run:

```bash
cd /var/www/html/AVideo/plugin/MP4ThumbsAndGif
sudo -u www-data php getAllMissing.php
```

It prints one line per video (`process` or `skip`) and `Done!` at the end. It can take a long time on a large site. At the end it also sets the owner of the files in the `videos` folder to `www-data` and their permissions to 755.

## Problems

| Problem | Fix |
| --- | --- |
| No images after a direct upload | Check that the plugin is on, the Encoder URL is set, and your site and the Encoder can reach each other (a site on a local network needs an Encoder on that network) |
| No **Get Jpeg/Gif** button | Turn on `showGetJPGGIFButtonOnVideosManager` |

| Related page | Why it helps |
| --- | --- |
| [Uploading videos](About-Video-Upload) | Choose between Encoder and direct upload |
| [VideoThumbnails](VideoThumbnails-Plugin) | More control over the images shown for videos |
| [VideoHLS](VideoHLS-Plugin) | Adaptive playback for changing viewer connections |
