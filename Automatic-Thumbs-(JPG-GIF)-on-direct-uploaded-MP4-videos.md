# Automatic thumbnails (JPG/GIF) on uploaded videos

Every video needs a poster image (JPG) and, for the mouse-over preview, an animated image (GIF and WebP). Whether they are created automatically depends on how the video was added. See [Uploading videos](About-Video-Upload) to choose a method.

## Encoder

Videos uploaded with **Encode video and audio** get their images automatically. Use a [private Encoder](Private-Encoder) (recommended) or a public one, such as `https://encoder1.wwbn.net/` (suggested in **Site Configurations → Advanced Configuration → Encoder URL**).

The Encoder:

1. accepts most video formats and converts them for web playback (MP4, HLS or WebM);
2. creates several resolutions, from 240p up to 2160p, without upscaling;
3. can also download videos from YouTube and other sites (tab **Import Video**);
4. creates the JPG poster and the GIF and WebP previews from the middle of the video.

## Direct Upload MP4

Files sent with **Direct upload** are not converted, and **no images are created automatically**. You can:

- upload the images yourself: in **My videos**, edit the video and open the **Thumbnails** tab (**Poster**, **Mouse Over Poster (WebP)**, **Mouse Over Poster (GIF)**, and the portrait versions); or
- install the [MP4ThumbsAndGif plugin](MP4ThumbsAndGif-Plugin), a paid add-on that asks your Encoder to create the images for you.

MP4ThumbsAndGif uses the Encoder to extract the images, so your site and the Encoder must be able to reach each other. With a public Encoder, your site must have a public address. If your site is on a local network, install an Encoder on that network.

Installation tutorial: [Streamer and Encoder](https://tutorials.avideo.com/video/streamer-and-encoder).
