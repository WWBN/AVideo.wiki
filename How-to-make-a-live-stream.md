# How to start a live stream

AVideo supports live broadcasting from a web browser, a mobile device, or encoder software such as OBS. The best method depends on how much control the broadcaster needs.

## Compare the methods

| Method | Best for | What the broadcaster does | Main limitation |
| --- | --- | --- | --- |
| Browser with WebRTC | A quick webcam or screen broadcast | Signs in and selects **Go Live** | Requires the WebRTC and Live services to be healthy |
| YPT Media Live | Broadcasting from a phone or tablet | Signs in, selects the camera, and starts | Requires a compatible mobile device |
| OBS or another encoder | Multiple sources, scenes, overlays, and detailed control | Copies the server URL and stream key into the encoder | Requires software setup |

## Before the first broadcast

An administrator should:

1. Open **Admin → Plugins** and enable/configure **Live**.
2. Enable **WebRTC** only if users will broadcast directly from a browser.
3. Open **Admin → Users**, edit the broadcaster, and grant live-stream permission.
4. Confirm the site uses HTTPS and that the live server status is healthy.
5. Run a private test before announcing an event.

![image](https://user-images.githubusercontent.com/18009293/191079740-e5bc9289-64da-4f7b-8d17-3130e385ef82.png)

To give new accounts live permission by default, review the relevant option in **CustomizeUser**. Grant it only when new users should be allowed to broadcast.

![image](https://user-images.githubusercontent.com/18009293/191080083-29f9ca5e-8993-405a-9876-300d7fa476e0.png)

## Broadcast from a browser

1. Sign in with an account that has live permission.
2. Open **Go Live**.
3. Choose the webcam/browser option.
4. Allow access to the camera and microphone.
5. Check the preview, then start the broadcast.

The browser workflow requires the [WebRTC plugin](WebRTC-plugin). It avoids copying stream credentials, but the WebRTC-to-live service still uses server resources.

![chrome-capture-2025-0-13 (3)](https://github.com/user-attachments/assets/0a49aaf5-8ebf-4f7b-8105-52b0dbeae9d6)

## Broadcast from YPT Media Live

The older mobile streaming apps are deprecated. Use [YPT Media Live](YPT-Media-Mobile-app) on a compatible mobile device:

1. Open the app and sign in to the AVideo site.
2. Select the camera/live option.
3. Check camera, microphone, orientation, and network connection.
4. Start the live stream.

A [white-label version](https://streamphp.com/marketplace/?tab=mobile) is available when the application must use your own name and branding.

## Broadcast with OBS or another encoder

1. In AVideo, open **Go Live** and choose the software/encoder option.
2. Find **Devices Stream Info**.
3. Copy the current **Server URL** and **Stream name/key**.
4. Paste them into the streaming settings of OBS or the selected encoder.
5. Start the encoder and confirm that AVideo receives the stream before sharing the watch page.

![image](https://github.com/user-attachments/assets/5b03ea50-c904-429b-b4fc-a16c7c390607)

Treat the stream key as a password. Do not put it in screenshots or support tickets. If account or live settings change, copy the current values from AVideo again.

## Safe starting settings for OBS

Start with a moderate profile and increase quality only after a complete test:

| Setting | Starting value |
| --- | --- |
| Video | H.264 |
| Audio | AAC, 128 Kbps |
| Resolution | 1280 × 720 |
| Frame rate | 30 FPS |
| Video bitrate | About 2,500 Kbps |
| Keyframe interval | 2 seconds |
| Aspect ratio | 16:9 |

Available upload speed, live-server capacity, transcoding, and viewer connections can require a lower bitrate. A higher number is not automatically better.

## Common questions

**Why is Go Live missing?** Confirm that Live is enabled and that the signed-in user has live permission. Browser broadcasting also requires WebRTC.

**Why does the camera or microphone not open?** Use HTTPS, allow browser permission, close other applications using the device, and test a supported browser.

**Why does AVideo not receive the OBS stream?** Copy the current server URL and stream key again, then check the live-server status, firewall, protocol, and the first related log error.

**Why does the stream buffer?** Lower the video bitrate or resolution and test the broadcaster's upload speed as well as live-server capacity.

**Why is there video but no sound?** Confirm that the encoder is sending an AAC audio track and that the correct microphone/source is not muted.

**Should I publish the event before testing?** No. Test the complete broadcaster-to-viewer path, preferably with an unlisted/private event and a second device.
