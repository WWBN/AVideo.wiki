# VideoThumbnails plugin

The VideoThumbnails plugin shows a small preview picture when a viewer moves the mouse over the player progress bar or drags it, so they can see where they are going in the video.

![Timeline thumbnail preview](https://github.com/WWBN/AVideo/assets/18009293/fa706cd8-f62b-4072-99fa-42ccf91afb33)

VideoThumbnails is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## How it works

For each video, AVideo asks your [Encoder](Private-Encoder) to build one image (a "sprite") with many small frames of the video. This happens when the Encoder finishes the video, or the first time someone opens a video that has no sprite yet. The sprite is saved next to the video files (`<video name>_thumbsSprit.jpg`) and reused afterwards.

The Encoder must be able to download the video from your site. The Encoder address is the **Encoder URL** field in **Site Configurations**.

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **VideoThumbnails** and turn on its switch.
3. Open a video, wait a moment, reload, and move the mouse over the progress bar.

## Options

Open **Admin Panel → Plugins**, find **VideoThumbnails** and click **Edit parameters**.

| Option | Default | What it does |
| --- | --- | --- |
| `width` | 150 | Width of the preview picture, in pixels |
| `totalClips` | 100 | Number of frames in the sprite. More frames = more precise preview, but a bigger image to download. |
| `cacheFiles` | on | Reuses the sprite. Keep it on: when off, the sprite is requested from the Encoder again on every page view. |

Changing `width` or `totalClips` does not rebuild existing sprites.

The **Delete Thumbnails** button on the plugin row deletes sprite files saved directly in the `videos` folder (the storage layout of older AVideo versions). It never deletes videos.

## Problems

| Problem | What to do |
| --- | --- |
| No preview on the progress bar | Wait a moment after the first view and reload. Check that the Encoder is online and can reach your site. |
| Preview missing for embedded (YouTube, Vimeo) videos | Previews are made only for videos hosted on your site. |
| Previews are missing on many videos | Look for `createStprits` lines in the AVideo log: see [How to find errors](How-to-find-errors-on-AVideo-Platform). |
