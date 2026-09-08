# Homepage Layout Options

[← Back to Site Design and Templates](Site-Design-and-Templates)

AVideo supports built-in homepage layouts and a separate React frontend. The built-in layouts run inside the main AVideo installation and are selected through plugins. The React option is a standalone application that uses the AVideo API; it is not another first-page plugin.

## Available Layouts

### 1. Gallery Style

The **Gallery** plugin creates a YouTube-like homepage with configurable sections such as trending, recently added, most watched, categories, playlists, channels, and live videos.

🔗 [Open the live Gallery sample](https://tutorials.avideo.com/)

> 📸 **Screenshot placeholder — Gallery homepage:** add a full-page screenshot of the live Gallery sample here.

### 2. Netflix (Flix) Style

The **YouPHPFlix2** plugin creates a cinematic homepage with a featured title, large artwork, and horizontal content rows.

🔗 [Open the live Flix sample](https://flix.avideo.com/)

> 📸 **Screenshot placeholder — Netflix (Flix) homepage:** add a full-page screenshot of the live Flix sample here.

### 3. Channel-Focused Style

The **FirstPageChannelList** plugin makes channels the main entry point and groups each channel with its videos. Use it when viewers should discover creators before individual videos.

🔗 [Open a representative channel-list view](https://tutorials.avideo.com/view/channels.php)

> 📸 **Screenshot placeholder — Channel-Focused homepage:** add a full-page screenshot of a site using `FirstPageChannelList` here.

> The public link above shows the same channel-list view used by the plugin, but that demonstration site currently uses Gallery on its homepage.

### 4. Player First Page

The default player-oriented page puts a video player first, followed by the video information and the next-video list. AVideo uses this fallback when no enabled first-page plugin claims the homepage.

🔗 [Open a representative player view](https://tutorials.avideo.com/video/184/installing-avideo-for-ubuntu-24-tutorial)

> 📸 **Screenshot placeholder — Player First Page:** add a full-page screenshot of a site using the player-oriented homepage here.

> The public link above demonstrates the player-oriented view; it is not configured as the homepage of the demonstration site.

### 5. React Frontend

The [AVideo React Sample](https://github.com/WWBN/AVideo-React-Sample) is a modern, responsive reference frontend built with React, Vite, and Tailwind CSS. It uses the AVideo API for browsing, search, authentication, reactions, favorites, comments, and playlists, while using the AVideo embed player for playback.

🔗 [Open the live React demo](https://react.tutorials.avideo.com/)

📖 [Read the setup and deployment guide](Build-Your-Own-Frontend)

> 📸 **Screenshot placeholder — React frontend:** add a full-page screenshot of the live React demo here.

> React is deployed separately from the PHP application. You configure it with the URL of your AVideo instance and customize or host it as its own frontend. It does not appear as a selectable layout in the AVideo Plugin Manager.

## Which Option Should I Use?

| Option | Best for | How it is enabled |
| --- | --- | --- |
| Gallery | General video portals and configurable content sections | Enable and configure **Gallery** |
| Netflix (Flix) | Subscription catalogs and cinematic browsing | Enable and configure **YouPHPFlix2** |
| Channel-focused | Creator- or organization-led portals | Enable **FirstPageChannelList** |
| Player first page | Sending viewers directly into a featured viewing experience | Disable plugins that replace the first page and use the default player-oriented page |
| React frontend | A fully custom interface, independent deployment, or modern frontend development | Deploy **AVideo React Sample** separately and connect it to the AVideo API |

## How to Change a Built-in Layout

1. Open the AVideo **Plugin Manager**.
2. Enable the first-page plugin you want to use: **Gallery**, **YouPHPFlix2**, or **FirstPageChannelList**.
3. Disable other plugins that claim the first page. Only one should control the homepage.
4. Open the selected plugin's parameters and configure its sections and appearance.
5. Clear the first-page cache, then test the homepage while signed out and on a mobile screen.

Depending on the AVideo version, related design settings may also appear under **Admin Panel → Customize Advanced → Design → First Page Style**.

📸 Example of the design settings:

![AVideo first-page design settings](https://github.com/user-attachments/assets/31806aca-96f4-43a7-ad70-b708f77ba89d)

## Related Documentation

- [Build Your Own Frontend](Build-Your-Own-Frontend)
- [AVideo Platform API](AVideo-Platform-API)
- [Gallery Plugin](Gallery-Plugin)
- [Configure a Netflix Clone Page](Configure-a-Netflix-Clone-Page)
- [Dark and Light Themes](Dark-&-Light-Themes)
- [Add Custom CSS or JavaScript](Add-Custom-CSS-or-JavaScript)
