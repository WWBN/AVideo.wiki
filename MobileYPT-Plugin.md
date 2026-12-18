# MobileYPT plugin documentation

MobileYPT connects your AVideo site to the **YPT Media** mobile app. The plugin is free and included in AVideo, and it needs the [API plugin](API-Plugin). See [YPT Media mobile app](YPT-Media-Mobile-app) for how users connect the app.

When enabled, the left menu shows a **Mobile** section with **Connect Mobile App**. The [app download](YPT-Media-Mobile-app#download) is listed as **Live Streamer** by YPT on Google Play and **YPT Media** on the App Store.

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
