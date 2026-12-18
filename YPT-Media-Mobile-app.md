# Live Streamer for Android and YPT Media for iOS

The AVideo mobile app has a different name in each store. You can watch videos and live streams, listen to audio, manage playlists, receive notifications and access supported pay-per-view content.

## Download

- **Android** — [Live Streamer by YPT on Google Play](https://play.google.com/store/apps/details?id=ypt.livestreamer)
- **iPhone and iPad** — [YPT Media on the App Store](https://apps.apple.com/us/app/ypt-media/id6446800479)

## Requirements

- The AVideo site must use HTTPS.
- The `MobileYPT` and `API` plugins must be enabled and configured.
- The user must have permission for the requested content/action.

## Connect the app in the UI

1. Open the AVideo site in a browser and sign in.
2. Open the left menu (☰).
3. In the **Mobile** section, select **Connect Mobile App**.
4. Keep the window open and note the temporary code (`XXXX-XXXX`).
5. If you need the app, scan the QR code with your phone camera or tap **Open App** on your phone. Install **Live Streamer** on Android or **YPT Media** on iOS. If you already have the app, open it directly.
6. On the app's login screen, select **Code** if prompted, enter the temporary code and tap **Login**.
7. Confirm that the expected site and account appear, then play a video.

If the code is generated while signed out, the app can connect to the site without linking a user account. Treat a signed-in connection code as private and do not post it in a support ticket.

## Standard app compared with a white-label app

| Option | Branding | Advertising | Distribution/setup |
| --- | --- | --- | --- |
| Standard app | Live Streamer on Android, YPT Media on iOS | May contain app advertising | Install the published Android/iOS app |
| White-label app | Customer name, icons, and supported branding | Defined by the purchased package | Requires a separate build/store/service agreement |

Current white-label availability is listed in the [Mobile Apps Marketplace](https://streamphp.com/marketplace/).

## Push notifications

A white-label app can show a push for every new video and live stream. Set it up with OneSignal and the Notifications plugin: see the [mobile app push notifications guide](Mobile-App-Push-Notifications-Guide).

## Common questions

**Why is Connect Mobile App missing?** Confirm the `MobileYPT` plugin is enabled, then look in the left menu under **Mobile**. The `API` plugin must also be enabled for the app to work.

**What is Connect Mobile App for?** It gives you a code to connect the app to your site. Once connected, you can watch videos and live streams in the app.

**The screen goes dark but no window shows.** The window is loaded from streamphp.com. Wait a few seconds. If it stays empty, open your site on a computer, click **Connect Mobile App**, and scan the QR code with your phone.

**Why is the code rejected?** Connection codes are temporary and work only once. Reopen **Connect Mobile App** to get a fresh code, enter it exactly and confirm the correct site and HTTPS certificate.

**Why does a video work on the website but not in the app?** Check media format, privacy/payment rights, HTTPS, API access, app version, and the failed request in AVideo logs.

**Why does Google Play show Live Streamer?** This is the Android name for the app. If an older QR code opens an unavailable listing, use the [download link above](#download) and generate a fresh connection code.
