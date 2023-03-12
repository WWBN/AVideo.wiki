For this, you have 4 options

1. Encode video and audio *
1. Upload an MP4 or WebM video *
1. Embed a video link *
1. From Third-party ([Instructions](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications))

> *Enable/Disable on CustomizeAdvanced plugin

To find those options click on the Camera Icon on the top right on the navbar.

## Other formats

We also support you to submit, PDFs, Images (Gif, PNG, JPG, Webp), and MP3 files.

Also instead submit files you can use the Article option so you can directly edit the text in the videos manager area, and this content will be displayed as a video.

# Who can Upload

1. Only Admin
2. Admin and Any authenticated User
3. Only Admin and selected users

By default, only Admin can upload videos. However, in the site configuration menu, there is an option to allow any authenticated user to upload videos. If this option is enabled, regular users who have permission to upload videos will have their own channel and can manage their own videos. Admins, on the other hand, can manage all the videos on the site.

![chrome-capture (1)](https://user-images.githubusercontent.com/18009293/140549084-75252598-70e2-4678-b2ed-97724f940576.gif)

Alternatively, you can disable this option and select only the user(s) you want to allow to upload videos. To do this, go to the Admin Menu -> Users and mark the option to let them upload videos. 

## Give upload permission manually 

![chrome-capture](https://user-images.githubusercontent.com/18009293/140518536-c6d8a928-40e0-48f6-83f5-fb8ad6903834.gif)

# Information

## Always give preference to using the encoder.

With the encoder you will have different resolutions of the video, the initial image (poster) and animated GIF will be extracted automatically. in addition to the encoder, we will ensure that your MP4 file uses the correct codec.

## Direct Upload

The direct upload of an MP4 file does not guarantee that you are using a codec compatible with the current browsers and you will only have the resolution sent from the file, is very common to see direct uploaded files fail on some devices like mobile or in some browsers.

### Enable Direct File Upload

If you are sure you want to directly upload your own MP4 files you can enable it by unchecking the doNotShowUploadMP4Button on the customizeAdvanced plugin

![image](https://user-images.githubusercontent.com/18009293/147837736-38a61321-741a-48ec-b85e-faa8f15e2883.png)

# Resolutions

## Automatic Resolutions (Default and Recommended)

With the automatic HLS encoding activated, AVideo will automatically convert your video to the following resolutions:

- 2160p (4K) &#x1F3AC;
- 1440p (2K) &#x1F3AC;
- 1080p (FHD) &#x1F3AC;
- 720p (HD) &#x1F3AC;
- 540p &#x1F4FA;
- 480p &#x1F4FA;
- 360p &#x1F4FA;
- 240p &#x1F4FA;

To ensure we do not waste disk space and bandwidth, we will examine the file source before encoding and will not upconvert the video. For example, if you upload a 720p video, we will only convert it into 720p, 480p, 360p, and 240p. This guarantees the best experience for your users, as even those with slower connections will be able to play a 240p video. It also ensures that we do not waste your resources on unnecessary encoding. 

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

Because the HLS format can generate thousands of small files, the [storage](https://github.com/WWBN/AVideo/wiki/Storage-Options) type is limited to Local, [YPTStorage](https://github.com/WWBN/AVideo-Storage), and [CDN storage](https://github.com/WWBN/AVideo/wiki/CDN-Storage). It is recommended to use a storage option that supports the HLS format, as other storage types may not be able to handle the large number of files generated.

# Know Problems

## RAM Memory

There is a script calculation..., your maximum file size can be only 50% of your RAM memory because the script needs to copy files between locations and handle them on the virtual memory. 

In Example, if you want to upload a 4GB file you will need to have at least 8 GB Ram on the server otherwise you will have a **Memory Leaks - Allowed memory size of # bytes exhausted** error.
