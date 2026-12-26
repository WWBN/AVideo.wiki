# ImageGallery plugin

The ImageGallery plugin turns an image post into a photo gallery. You upload one image to create the post, then add more images (and short MP4 clips) to it. Visitors see a slideshow they can browse.

The plugin is free and included with AVideo.

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **ImageGallery** and turn on its switch.

## Create a gallery

1. Upload one image as a new post: open the upload menu at the top of the site (tooltip **Submit your videos**) and click **Direct upload**. Choose a JPG, PNG, GIF or WEBP file.
   The post is saved with the type "image".
2. Open **My videos** and edit that post.
3. Open the **Image Gallery** tab. This tab only appears for image posts.
4. Click **Browse files** (or drag a file into the box) and add the other images, one at a time. Accepted files: JPG, PNG, GIF, WEBP and MP4.
5. Set the title, category and status as for any video, and save.

Open the post: instead of a single image, visitors see the gallery slideshow. Clicking an image opens it larger.

## Problems

| Problem | What to do |
| --- | --- |
| The **Image Gallery** tab is missing | The post must be an image post (created by uploading an image file), and the plugin must be enabled. |
| The post shows only one image | No extra images were added in the **Image Gallery** tab, or the plugin is disabled. |
| A file is refused | Only JPG, PNG, GIF, WEBP and MP4 files are accepted. The file type is checked, not only the extension. |
| **Direct upload** does not accept images | Image uploads can be turned off with the `disableImageUpload` option of the [CustomizeAdvanced plugin](CustomizeAdvanced-Plugin). |

Gallery images are stored on your server with the post's files. Large photos use disk space and bandwidth: resize them before uploading, and include the `videos` folder in your [backups](How-to-make-a-backup).

## Related pages

- [Articles plugin](Articles-Plugin)
- [Uploading videos and other content](About-Video-Upload)
