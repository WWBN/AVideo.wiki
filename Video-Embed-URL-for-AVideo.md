# Video Embed URL Guide

## URL Options

You have several options for the video embed URL, all of which will run the same script:

- `/videoEmbeded/(videos_id)` e.g., https://tutorials.avideo.com/videoEmbeded/78
- `/videoEmbed/(videos_id)` e.g., https://tutorials.avideo.com/videoEmbed/78
- `/vEmbed/(videos_id)` e.g., https://tutorials.avideo.com/vEmbed/78

## Parameters

The embed URL allows you to customize various parameters.

Example: https://tutorials.avideo.com/videoEmbed/78/welcome-to-avideo-platform?showinfo=0&autoplay=a&controls=1&loop=1&mute=1&t=15

### Default Parameters

There are some default values for the embed mode in the CustomizeAdvanced plugin.

![image](https://user-images.githubusercontent.com/18009293/156472206-9d68564e-4468-45f7-95bc-42080f55bc4d.png)

### URL Parameters

You can add parameters to the URL to overwrite the default values:

- `autoplay`: Autoplay the video [1 = active, 0 = inactive]
- `controls`: Show the control player bar [1 = show, 0 = not show, -1 = show only basic controls, -2 = (show only basic controls + do not allow pause)]
- `loop`: Autoplay the video in a loop [1 = active, 0 = inactive]
- `mute`: The video will start muted [1 = muted]
- `showinfo`: Show the top bar with the video info (title, creator, etc.) [1 = show, 0 = not show]
- `t`: Time in seconds at which the video will start [Integer with the number of seconds]

#### Control = 1 (All controls)

![image](https://user-images.githubusercontent.com/18009293/156479666-00c60d31-977f-46c5-b190-86512023a84a.png)

#### Control = -1 (Basic controls)

![image](https://user-images.githubusercontent.com/18009293/156479700-a9d89d63-222b-4bb7-9bf0-d12ee40ee67a.png)

## Getting the Embed Code

You can get the embed code from the video player page. The embed code includes predefined HTML code and the embed URL.

### Share Button

By default, on each video, you will find a share button. In the share button, you will see a "Share Code" tab, where you can copy and paste the embed code.

![image](https://github.com/user-attachments/assets/df882cdd-8439-4899-839e-99a6931cb47e)

You can also see the same code if you right-click on the video itself.

### Videos Manager

You can also copy the embed code from the Videos Manager.

![chrome-capture-2024-6-12](https://github.com/user-attachments/assets/79171b2c-5fc1-4b74-91e8-0e6f46ce51f0)

### Customizing the HTML Code

If you want to customize the HTML code (the iframe), you can do it in the CustomizeAdvanced plugin, under the `embedCodeTemplate` parameter.

![image](https://github.com/user-attachments/assets/8c5f9953-767a-4230-a24f-d6d7151f9585)

This guide should help you understand how to embed videos and customize the embed settings to suit your needs.