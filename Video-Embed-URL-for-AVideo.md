# The Video Embed URL 

There are some options for the URL, all of them will run the same script

/videoEmbeded/(videos_id) I.E.: https://tutorials.avideo.com/videoEmbeded/78

OR 

/videoEmbed/(videos_id) I.E.: https://tutorials.avideo.com/videoEmbed/78

OR 

/vEmbed/(videos_id) I.E.: https://tutorials.avideo.com/vEmbed/78

## Parameters

The embed URL allows you to customize some parameters.

I.E.: https://tutorials.avideo.com/videoEmbed/78/welcome-to-avideo-platform?showinfo=0&autoplay=a&controls=1&loop=1&mute=1&t=15

### Default parameters

there are some default values for the embed mode on the CustomizeAdvanced plugin.

![image](https://user-images.githubusercontent.com/18009293/156472206-9d68564e-4468-45f7-95bc-42080f55bc4d.png)

### Parameters on the URL

You can also add some parameters to the URL to overwrite those values

* autoplay = autoplay the video [1 = active, 0 = inactive]
* controls = Show the control player bar [1 = show, 0 = not show, -1 = show only basic controls, -2 = (show only basic controls + do not allow pause the video)]
* loop = autoplay the video or not [1 = active, 0 = inactive]
* mute = The video will start muted [1 = muted]
* showinfo = Show the top bar with the video info (title, creator, etc) [1 = show, 0 = not show]
* t = Time in seconds which the video will start [Integer with number of seconds]

#### Control = 1 (All controls)

![image](https://user-images.githubusercontent.com/18009293/156479666-00c60d31-977f-46c5-b190-86512023a84a.png)

#### Control = -1 (Basic controls)

![image](https://user-images.githubusercontent.com/18009293/156479700-a9d89d63-222b-4bb7-9bf0-d12ee40ee67a.png)

# Regular video URL inside an HTML IFrame

This is not the correct way to use embedded videos. and we will automatically convert the youtube mode video into an embedded video.