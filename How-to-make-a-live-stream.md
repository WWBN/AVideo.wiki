To broadcast live to your AVideo Platform, you’ll need an app. This will take your video and audio and broadcast it to the platform which in turn will broadcast it out to your audience.

AVideo requires you to use an RTMP Publisher tool. These tools are called a variety of fancy names such as “live streaming video encoders” and “live video tools”.

On a basic level, they take your video (for example your camera or a pre-recorded video) and stream it to your destination. It’s quite an intensive process and you’ll need a reasonably powerful computer or phone to do this.

# From PC

The best free way to make a live stream we recommend you to download the [OBS Studio](https://obsproject.com/). OBS is a free and open-source software for video recording and live streaming available for Windows, Mac, or Linux.

### More RTMP Publishers:

* OBS Studio
* Streamlabs OBS
* XSplit
* Wirecast
* vMix
* Nvidia Shadowplay
* Lightstream

Each of these software options comes with basic live streaming and recording features. This includes single-destination RTMP streaming, multiple video sources, and layouts, chroma-key (i.e. green screen), live switching, and custom transitions. However, each software has its own advantages, disadvantages, and ideal use cases which are important to consider before making your selection.

We have an "old" [video](https://tutorials.avideo.com/video/9/youphptube-video-stream-with-obs-and-vmix?channelName=yeshua) that shows how to make a live stream from the PC

# From Mobile

You can use our mobile APPs to directly stream into your site using our meet app

if you will use the public meet server, make sure you are aware of [the limits](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#limits)

![image](https://user-images.githubusercontent.com/18009293/99398614-68633d00-28c3-11eb-968f-a7aa8019b519.png)

![image](https://user-images.githubusercontent.com/18009293/99397062-49fc4200-28c1-11eb-9a3c-a71a1d3b1fdc.png)

> If you are the only one connected on the Meet, only your camera will appear on the Livestream

The advantage of this is that your users will not need to copy and paste the URL and keys to make a live stream. once you log in you just click on the camera button and enjoy.

you can also purchase your White label APP [here](https://youphp.tube/mobile/)

### Other mobile apps

There are many other apps you can use, also with good quality. 

For example, you can try [Larix Broadcaster](https://softvelum.com/larix/), that offers a version for [iOS](https://apps.apple.com/us/app/larix-broadcaster/id1042474385) and also [Android](https://play.google.com/store/apps/details?id=com.wmspanel.larix_broadcaster&hl=en)


# Parameters

Basically, all you need to Livestream, from third parties software are on the **Devices Stream Info**

You must provide the **Server URL** and the **Stream name/key**

![image](https://user-images.githubusercontent.com/18009293/96920406-7f10a280-1483-11eb-956e-2bb87430093b.png)

Note: if you change your password you will also change the **Server URL** **p** parameter, so make sure you update the parameters in the app when you change the password


# Permissions

In order for your users to be able to do live streams, it is necessary that you give them the correct permissions. To add the permission to make a stream go to the user management panel and edit a user to add

![image](https://user-images.githubusercontent.com/18009293/191079740-e5bc9289-64da-4fa0-8d17-3130e385ef82.png)

If you want to give the stream permission, automatically, to every new user, you can do it on the customizeUser plugin

![image](https://user-images.githubusercontent.com/18009293/191080083-29f9ca5e-8993-405a-9876-300d7fa476e0.png)

