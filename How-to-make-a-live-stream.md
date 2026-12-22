# How to start a live stream

You can broadcast live on AVideo from streaming software such as OBS, from the browser webcam, or from a phone.

| Method | Best for | Needs |
| --- | --- | --- |
| OBS or other streaming software | Scenes, overlays, best quality and control | Live plugin and a [live server](Set-up-my-own-Stream-Server) |
| Browser webcam | A quick broadcast without installing anything | Also the [WebRTC plugin](WebRTC-plugin) |
| Phone | Broadcasting on the go | The [YPT Media app](YPT-Media-Mobile-app) |

## Before the first broadcast (admin)

1. Set up the [Live plugin](Live-Plugin) and its live server. Use HTTPS on the site.
2. Give the broadcaster permission: **Admin Panel → Contents → Users**, edit the user, enable **Can Stream Videos**.

   ![Can Stream Videos option](https://user-images.githubusercontent.com/18009293/191079740-e5bc9289-64da-4f7b-8d17-3130e385ef82.png)

3. Optional: to let every new account broadcast, enable **newUsersCanStream** in the **CustomizeUser** plugin (**Admin Panel → Plugins**, **CustomizeUser** row, **Edit parameters**).

   ![newUsersCanStream option](https://user-images.githubusercontent.com/18009293/191080083-29f9ca5e-8993-405a-9876-300d7fa476e0.png)

4. Do a private test before announcing an event.

## Broadcast with OBS

1. Sign in and click the **LIVE** button in the top menu. This opens your live page.
2. Fill in **Title**, **Description** and the other fields in **Stream Settings**, then click **Save Stream Settings**. Turn on **Make Stream Publicly Listed** if the live should appear in the site lists.
3. In **RTMP Settings**, copy the **Server URL** and the **Stream name/key**. (If the WebRTC plugin is enabled, open the **Stream Software** tab first.)
4. In OBS open **Settings → Stream**, choose **Service: Custom**, paste the Server URL into **Server** and the Stream name/key into **Stream Key**.
5. Click **Start Streaming** in OBS. After a few seconds the live appears on your channel.

![RTMP settings on the live page](https://github.com/user-attachments/assets/5b03ea50-c904-429b-b4fc-a16c7c390607)

Treat the stream key like a password. To change it, click **Reset Key** on the live page, then copy **both** the Server URL and the new key into OBS again: the Server URL contains a code that must match the key.

Set the **Title** and **Description** and click **Save Stream Settings** before you start streaming in OBS.

### Several lives at the same time

With **Allow Multiple Lives Per User** on (the default), you can broadcast more than one live at a time, for example one camera per room. Each live uses your stream key with a different number at the end (for example `-2`).

The **Default title** in **Stream Settings** is used by every live that has no title of its own. Those lives show their number after the title, for example *My Show (2)*. If the default title is empty, your channel name is shown instead.

To give one live its own title:

1. On your live page, find the **Individual Stream Titles** box under **Stream Settings**. It lists the lives that are on now, the ones that already have a title and the next one you can start.
2. Click **Edit** next to the live, type the title and click **Save** (or press Enter). The live keeps broadcasting; viewers see the new title on the site.
3. To go back to the default title, click **Use default title**.

A title stays with that number: it is used again the next time you broadcast on it, also after **Reset Key** or on another live server. Lives started by a schedule, a playlist or the [Rebroadcaster](Rebroadcaster-Plugin) keep the title those features give them.

### Good starting settings for OBS

| Setting | Value |
| --- | --- |
| Video encoder | H.264 (x264 or hardware) |
| Audio | AAC, 128 Kbps |
| Resolution | 1280 × 720 |
| Frame rate | 30 FPS |
| Video bitrate | about 2,500 Kbps |
| Keyframe interval | 2 seconds |

Your upload speed must be clearly higher than the video bitrate. Raise quality only after a full test.

## Broadcast from the browser webcam

This needs the [WebRTC plugin](WebRTC-plugin).

1. Sign in and click **Go Live** in the top menu, or open your live page (**LIVE** button) and choose the **Webcam** tab.
2. Allow the browser to use the camera and microphone.
3. Check the preview and start the broadcast.

![Webcam broadcast](https://github.com/user-attachments/assets/0a49aaf5-8ebf-4f7b-8105-52b0dbeae9d6)

The camera only works on HTTPS sites.

## Broadcast from a phone

Use the [YPT Media app](YPT-Media-Mobile-app): sign in to your site in the app, choose the live option and start. A [white-label version](https://streamphp.com/marketplace/?tab=mobile) with your own name and logo is available.

## Common problems

| Problem | What to check |
| --- | --- |
| The **LIVE** button is missing | The user needs **Can Stream Videos**. The Live option **Hide Top Live Settings Button** must be off. |
| No option to go live from the webcam (no **Webcam** tab, no **Go Live** button) | Enable the [WebRTC plugin](WebRTC-plugin) and check that its server runs. The **Go Live** button also needs the WebRTC option **Enable Quick Go Live** on. The user needs **Can Stream Videos**. |
| OBS cannot connect | Check that the live server runs and port 1935 is open. See [Common NGINX RTMP errors](Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It). |
| OBS connects, then disconnects after a few seconds | AVideo refused the stream: copy **both** the Server URL and the key again from the live page (after **Reset Key** the old Server URL no longer works). Then [check the callback](Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It#check-that-the-callback-reaches-avideo). |
| OBS is connected but nothing plays | See [A live stream does not play](What-to-do-if-your-live-does-not-play). |
| All my simultaneous lives have the same title with a number | Give each live its own title in **Individual Stream Titles** (see [Several lives at the same time](#several-lives-at-the-same-time)). |
| The title or description does not change | Click **Save Stream Settings** and reload the page. If the title changes back by itself, a [Rebroadcaster](Rebroadcaster-Plugin) broadcast on your channel replaced it with a video title. |
| The camera or microphone does not open | Use HTTPS, allow the browser permission, close other apps using the camera. |
| Viewers see buffering | Use 720p, 30 FPS, about 2,500 Kbps (table above); test the broadcaster's upload speed. More: [Viewers say the live buffers](What-to-do-if-your-live-does-not-play#viewers-say-the-live-buffers-or-keeps-loading). |
| Video but no sound | The OBS audio source is muted or not selected; the audio must be AAC. |
| The live was not saved as a video | Recording needs the SendRecordedToEncoder plugin and NGINX setup: [Record Live Stream](Record-Live-Stream). |
