# YPT Media mobile app

YPT Media is a mobile client for compatible AVideo sites. It supports video/audio playback, playlists, notifications, supported pay-per-view content, and mobile live workflows.

## Requirements

- The AVideo site must use HTTPS.
- The `MobileYPT` and `API` plugins must be enabled and configured.
- The user must have permission for the requested content/action.

## Connect the app in the UI

1. Open the AVideo site in a browser and sign in.
2. Open the left menu (☰).
3. In the **Mobile** section, select **Connect Mobile App**.
4. Copy the temporary code in the format `XXXX-XXXX` (a code is valid for 10 minutes).
5. Open YPT Media and use that code for the first connection.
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

**Why is the code rejected?** Codes expire after 10 minutes and work only once. Generate a new code, enter it exactly, and confirm the correct site/HTTPS certificate.

**Why does a video work on the website but not in the app?** Check media format, privacy/payment rights, HTTPS, API access, app version, and the failed request in AVideo logs.

## Download

- [Android](https://play.google.com/store/apps/details?id=ypt.media)
- [iOS](https://apps.apple.com/us/app/ypt-media/id6446800479)
