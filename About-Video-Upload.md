# How to Submit/Upload

For this, you have 4 options

1. Encode video and audio     
1. Upload an MP4 or WebM video 
1. Embed a video link 
1. From Third-party ([Instructions](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications))

To find those options click on the Camera Icon on the top right on the navbar.

## Other formats

We also support you to submit, PDFs, Images (Gif, PNG, JPG, Webp) and MP3 files.

Also instead submit files you can use the Article option so you can directly edit the text in the videos manager area, and this content will be displayed as a video.

# Who can Upload

1. Only Admin
1. Admin and Any authenticated User
1. Only Admin and selected users

The default is **only Admin** can Upload, but on the site configuration menu you will find an option to let any **authenticated users** upload the video.

Or you can disable it and **select only the user** you want to let him upload, go to Admin Menu->Users and mark the option for let them Upload Videos

# Information

Always give preference to using the encoder.

With the encoder you will have different resolutions of the video, the initial image (poster) and animated GIF will be extracted automatically. in addition to the encoder, we will ensure that your MP4 file uses the correct codec.

The direct upload of an MP4 file does not guarantee that you are using a codec compatible with the current browsers and you will only have the resolution sent from the file

# Know Problems

## Cloudflare

**EDITED: Cloudflare is not a problem anymore if you are using the encoder. encoder and streamer transfer files between them in chunks, so the max upload file limit does not restrict us anymore. But the problem still for direct uploads**

Enable Cloudflare on AVideo sites, makes the site useless as long as Cloudflare limit the max upload file limit to 100 MB

But you still can use Cloudflare for your videos and images https://github.com/WWBN/AVideo/wiki/Using-CDN-for-Videos-Only

> Depending on the plan your domain is subscribed to, Cloudflare limits data uploads to the following sizes:

> * 100MB Free
> * 100MB Pro
> * 200MB Business
> * 500MB Enterprise

> The upload limits apply only if you have Cloudflare enabled (Orange cloud next to the DNS records on the DNS settings page). For example, if your domain is subscribed to the Pro plan, a visitor to your website can upload data up to 100MB, per request. This limit overrides any upload limit you may have set over a 100MB at your origin.

## RAM Memory

There is a script calculation..., your maximum file size can be only 50% of your RAM memory because the script needs to copy files between locations and handles it on the virtual memory. 

In Example, if you want to upload a 4GB file you will need to have at least 8 GB Ram on the server otherwise you will have a **Memory Leaks - Allowed memory size of # bytes exhausted** error.