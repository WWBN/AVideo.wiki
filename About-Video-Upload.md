# How to Submit/Upload

For this you have 3 options

1. Encode video and audio     
1. Upload a MP4 video 
1. Embed a video link  

To find those options click on the camera Icon on the top right on navbar.

# Who can Upload

1. Only Admin
1. Admin and Any authenticated User
1. Only Admin and selected users

The default is **only Admin** can Upload, but on site configuration menu you will find a option to let any **authenticated users** upload the video.

Or you can disable it and **select only the user** you want to let him upload, go to Admin Menu->Users and mark the option for let them Upload Videos

# Information

Always give preference to using the encoder.

With the encoder you will have different resolutions of the video, the initial image (poster) and animated GIF will be extracted automatically. in addition to the encoder we will ensure that your MP4 file uses the correct codec.

The direct upload of an MP4 file does not guarantee that you are using a codec compatible with the current browsers and you will only have the resolution sent from the file

# Know Problems

## Cloudflare

Enable Cloudflare on YouPHPTube sites, makes the site useless as long as cloudflare limit the max upload file limit to 100 MB

## RAM Memory

There is a script calculation..., your maximum file size can be only 50% of your RAM memory, because the script needs to copy files between locations and handles it on the virtual memory. Do if you want to upload a 4GB file you will need to have at least 8 GB Ram