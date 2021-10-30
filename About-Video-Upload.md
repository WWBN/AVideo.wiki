# How to Submit/Upload

For this, you have 4 options

1. Encode video and audio (Enable/Disable on CustomizeAdvanced plugin)
1. Upload an MP4 or WebM video (Enable/Disable on CustomizeAdvanced plugin)
1. Embed a video link (Enable/Disable on CustomizeAdvanced plugin)
1. From Third-party ([Instructions](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications))

To find those options click on the Camera Icon on the top right on the navbar.

## Other formats

We also support you to submit, PDFs, Images (Gif, PNG, JPG, Webp), and MP3 files.

Also instead submit files you can use the Article option so you can directly edit the text in the videos manager area, and this content will be displayed as a video.

# Who can Upload

1. Only Admin
1. Admin and Any authenticated User
1. Only Admin and selected users

The default is **only Admin** can Upload, but on the site configuration menu, you will find an option to let any **authenticated users** upload the video.

Or you can disable it and **select only the user** you want to let him upload, go to Admin Menu->Users and mark the option for let them Upload Videos

# Information

Always give preference to using the encoder.

With the encoder you will have different resolutions of the video, the initial image (poster) and animated GIF will be extracted automatically. in addition to the encoder, we will ensure that your MP4 file uses the correct codec.

The direct upload of an MP4 file does not guarantee that you are using a codec compatible with the current browsers and you will only have the resolution sent from the file

# Resolutions

## Predefined resolutions

That is the old way we encode our videos, all uploaded videos will be encoded in 3 resolutions defined on the encoder configuration, on the image below for example will always encode any video to 360p, 540p, and 720p

![image](https://user-images.githubusercontent.com/18009293/120319139-0eeaba80-c2b7-11eb-8bb6-f642361230db.png)

To enable this option you MUST uncheck the automatic options

![image](https://user-images.githubusercontent.com/18009293/120319726-b536c000-c2b7-11eb-8196-ff221cf9a58c.png)

## Automatic resolutions (Default and Recommended)

This is the newest way we use to encode your videos. It will automatically detect the source resolution and encode the videos to all selected resolutions on the configuration. 

![image](https://user-images.githubusercontent.com/18009293/120319771-c41d7280-c2b7-11eb-886b-6e8767bed226.png)

With the automatic HLS encoding activated, we will automatically convert the video to the following resolutions.

* 2160p
* 1440p
* 1080p
* 720p
* 540p
* 480p
* 360p
* 240p

But, to make sure we will not waste disk space and bandwidth we will examine the file source, before encoding, and we will not upconvert the video.

for example, if you upload a 720p video, we will only convert it into 720p, 480p, 360p, and 240p so it will guarantee the best experience for your users. even a slower connection will be able to play a 240p video and also we will not waste your resources.

## Video Format

### MP4

This is the most compatible format, to be able to switch resolutions on this format you will need the VideoResolutionSwitcher plugin, you can purchase it on the [Marketplace](https://youphp.tube/marketplace/)

In some cases, MP4 format will be necessary

#### Storage

Basically, you can use MP4 with all types of [storage](https://github.com/WWBN/AVideo/wiki/Storage-Options). you can use Local, FTP, S3, B2 and YPTStorage

### HLS (Recommended)

This is the most secure and modern format, with this you can prevent video download (DRM). Also, you will have the adaptive bitrate feature that will help you to avoid video buffering while watching.

To enable this format you will need the [VideoHLS Plugin](https://github.com/WWBN/AVideo/wiki/VideoHLS-Plugin)

Just to be clear we cannot prevent screen capture.

#### Storage

Because the HLS format can generate thousands of small files the [storage](https://github.com/WWBN/AVideo/wiki/Storage-Options) type is limited only to Local and [YPTStorage](https://github.com/WWBN/AVideo-Storage)

# Know Problems

## RAM Memory

There is a script calculation..., your maximum file size can be only 50% of your RAM memory because the script needs to copy files between locations and handles them on the virtual memory. 

In Example, if you want to upload a 4GB file you will need to have at least 8 GB Ram on the server otherwise you will have a **Memory Leaks - Allowed memory size of # bytes exhausted** error.

## Cloudflare

**EDITED: Cloudflare is not a problem anymore if you are using the encoder. encoder and streamer transfer files between them in chunks, so the max upload file limit does not restrict us anymore. But the problem still for direct uploads**

Enable Cloudflare on AVideo sites, makes the site useless as long as Cloudflare limit the max upload file limit to 100 MB

But you still can use Cloudflare for your videos and images https://github.com/WWBN/AVideo/wiki/Using-CDN-for-Videos-Only

> Depending on the plan your domain is subscribed to, Cloudflare limits data uploads to the following sizes:

> * 100MB Free
> * 100MB Pro
> * 200MB Business
> * 500MB Enterprise

> The upload limits apply only if you have Cloudflare enabled (Orange cloud next to the DNS records on the DNS settings page). For example, if your domain is subscribed to the Pro plan, a visitor to your website can upload data up to 100MB, per request. This limit overrides any upload limit you may have set over 100MB at your origin.

