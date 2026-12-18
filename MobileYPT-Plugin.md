# MobileYPT plugin documentation

MobileYPT connects your AVideo site to a compatible Android or iOS app. The plugin is free and included in AVideo, and it needs the [API plugin](API-Plugin). See [Connect the mobile app](YPT-Media-Mobile-app) for the steps viewers follow.

When enabled, the left menu shows **Mobile → Connect Mobile App**. The [standard downloads](YPT-Media-Mobile-app#download) are **Live Streamer** by YPT on Google Play and **YPT Media** on the App Store.

## Use your own app

1. Go to **Admin Panel → Plugins → MobileYPT → Edit parameters**.
2. For Android, enter **Android app name** and paste your app's **Google Play URL**. For iPhone and iPad, enter **iOS app name** and paste the **App Store URL**. Use the full HTTPS link from the app listing. Each platform can have a different name.
3. Save, then reopen **Mobile → Connect Mobile App**. Check the name under each badge and open each link. Scan the QR with a phone to check its store destination. If the old settings are still visible, sign out and back in to refresh the menu.

You can customize just one platform. A blank URL uses that platform's custom [MobileManager](MobileManager-Plugin) store link if available, otherwise the standard app. A custom link with no name shows **Android** or **iOS**. These settings change the download options for this site only.

## Settings

Go to **Admin Panel → Plugins**, find **MobileYPT**, and click **Edit parameters**.

| Option | What it does |
| --- | --- |
| `doNotAllowAnonimusAccess` | The app requires sign-in. |
| `doNotAllowUpload` | Hides upload in the app. |
| `hideCreateAccount` | Hides account creation in the app. |
| `EULA` | End-user license text shown in the app. |
| `enableLivePublisher` | Lets users go live from the app (on by default). |
| `enableAudioPlayer` | Audio mode in the app (on by default). AVideo creates an MP3 copy of each video when it is published or watched, which uses disk space and server time. |
| `privacyPolicyURL` (**Privacy policy URL**) | Link shown in the app (Settings > About). Empty hides it. |
| `termsOfUseURL` (**Terms of use URL**) | Link shown next to the EULA. Empty hides it. |

Never distribute administrator or API-secret credentials inside a mobile application package.

## Related mobile plugins

| Plugin | Added value |
| --- | --- |
| [Mobile Manager](MobileManager-Plugin) | Settings for the older AVideo mobile apps |
| [Notifications](Notifications-Plugin) | Push notifications through OneSignal |
| [Pay Per View](PayPerView-Plugin) | Sells access to individual content in supported apps |
