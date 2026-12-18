# MobileManager plugin documentation

MobileManager holds the settings that the older AVideo mobile apps read from your site (tabs, theme, upload, EULA, store links). It also sets how your site looks when visitors install it from the browser as a web app. The plugin is free and included in AVideo, and it needs the [API plugin](API-Plugin).

For the current **YPT Media** app, use the [MobileYPT plugin](MobileYPT-Plugin) instead.

## Settings

Go to **Admin Panel → Plugins**, find **MobileManager**, and click **Edit parameters**.

| Option | What it does |
| --- | --- |
| `doNotAllowAnonimusAccess` | The app requires sign-in. |
| `doNotAllowUpload` | Hides upload in the app. |
| `hideCreateAccount` | Hides account creation in the app. |
| `hideTabTrending`, `hideTabLive`, `hideTabSubscription`, `hideTabChat2`, `hideTabPlayLists` | Hide those tabs in the app. |
| `hideViewsCounter`, `hideLikes`, `disableComments` | Hide those items in the app. |
| `EULA` | End-user license text shown in the app. |
| `themeDark`, `portraitImage`, `netflixStyle` and the `netflix...` options | Look of the app's home screen. |
| `playStoreApp`, `appleStoreApp` | Store links used in the web app manifest. The default Android link opens [Live Streamer by YPT](YPT-Media-Mobile-app#download). Keep your own store links if you have a branded app. |
| `pwa_background_color`, `pwa_display`, `pwa_scope` | Background color, display mode and scope of your site's web app manifest (used when a visitor installs the site from the browser). |

Use HTTPS. Never put administrator passwords or the API secret inside an app you distribute.

See also [Third-party video uploads](Upload-videos-from-third-party-applications) and [AVideo API](AVideo-Platform-API).

## Related mobile plugins

| Plugin | Added value |
| --- | --- |
| [MobileYPT](MobileYPT-Plugin) | Connects AVideo with the YPT Media mobile application |
| [Notifications](Notifications-Plugin) | Push notifications through OneSignal |
| [VideoOffline](VideoOffline-Plugin) | Adds supported offline-viewing benefits |
