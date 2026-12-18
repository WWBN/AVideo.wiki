# YPT Media mobile app

YPT Media is a mobile client for compatible AVideo sites. It supports video/audio playback, playlists, notifications, supported pay-per-view content, and mobile live workflows.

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
4. A small window opens with a QR code and a temporary code in the format `XXXX-XXXX` (a code is valid for 10 minutes). On a phone, the window also shows an **Open App** button.
   - On a computer, scan the QR code with your phone camera or copy the temporary code.
   - On a phone, tap **Open App**.
5. If the store opens, install the app or tap **Open**. To connect manually, enter the temporary code in the app's **Code** field and tap **Login**.
6. Confirm that the expected site/account appears, then test a normal video.

If the code is generated while signed out, the app can connect to the site without linking a user account. Treat a signed-in connection code as private and do not post it in a support ticket.

## Standard app compared with a white-label app

| Option | Branding | Advertising | Distribution/setup |
| --- | --- | --- | --- |
| Standard YPT Media | YPT Media branding | May contain app advertising | Install the published Android/iOS app |
| White-label app | Customer name, icons, and supported branding | Defined by the purchased package | Requires a separate build/store/service agreement |

Current white-label availability is listed in the [Mobile Apps Marketplace](https://streamphp.com/marketplace/).

## Push notifications

A white-label app can show a push for every new video and live stream. Set it up with OneSignal and the Notifications plugin: see the [mobile app push notifications guide](Mobile-App-Push-Notifications-Guide).

## Common questions

**Why is Connect Mobile App missing?** Confirm the `MobileYPT` plugin is enabled, then look in the left menu under **Mobile**. The `API` plugin must also be enabled for the app to work.

**What is Connect Mobile App for?** It links the YPT Media app to your site, so people can watch your videos and lives in the app. It does nothing else on the website.

**The screen goes dark but no window shows.** The window is loaded from streamphp.com. Wait a few seconds. If it stays empty, open your site on a computer, click **Connect Mobile App**, and scan the QR code with your phone.

**Why is the code rejected?** Codes expire after 10 minutes and work only once. Generate a new code, enter it exactly, and confirm the correct site/HTTPS certificate.

**Why does a video work on the website but not in the app?** Check media format, privacy/payment rights, HTTPS, API access, app version, and the failed request in AVideo logs.

**Why does Google Play show Live Streamer?** This is the Android name for the app. If an older QR code opens an unavailable listing, use the [download link above](#download) and generate a fresh connection code.
