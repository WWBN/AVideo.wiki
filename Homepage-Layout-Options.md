# Homepage Layout Options

[← Back to Site Design and Templates](Site-Design-and-Templates)

AVideo supports built-in homepage layouts and a separate React frontend. The built-in layouts run inside the main AVideo installation and are chosen in **Admin Panel → Design → First Page Style**. The React option is a standalone application that uses the AVideo API; it is not another first-page plugin.

## Available Layouts

### 1. Gallery Style

The **Gallery** plugin creates a YouTube-like homepage with configurable sections such as trending, recently added, most watched, categories, playlists, channels, and live videos.

🔗 [Open the live Gallery sample](https://tutorials.avideo.com/)

<img alt="image" src="https://github.com/user-attachments/assets/dc08da9b-6106-41b8-9ce3-ea3d37b97494" />

### 2. Netflix (Flix) Style

The **YouPHPFlix2** plugin creates a cinematic homepage with a featured title, large artwork, and horizontal content rows.

🔗 [Open the live Flix sample](https://flix.avideo.com/)

<img alt="image" src="https://github.com/user-attachments/assets/3ad5b4be-4739-4d9e-9f94-b22ca0aced46" />


### 3. Channel-Focused Style

The **FirstPageChannelList** plugin makes channels the main entry point and groups each channel with its videos. Use it when viewers should discover creators before individual videos.

🔗 [Open a representative channel-list view](https://tutorials.avideo.com/view/channels.php)

<img alt="image" src="https://github.com/user-attachments/assets/5bf652e8-b0f4-4de0-8915-2c608ed2a76e" />

> The public link above shows the same channel-list view used by the plugin, but that demonstration site currently uses Gallery on its homepage.

### 4. Player First Page

The default player-oriented page puts a video player first, followed by the video information and the next-video list. AVideo uses this fallback when no enabled first-page plugin claims the homepage.

🔗 [Open a representative player view](https://tutorials.avideo.com/video/184/installing-avideo-for-ubuntu-24-tutorial)

<img alt="image" src="https://github.com/user-attachments/assets/534f35b8-7389-4ceb-a5af-add93de055d8" />

> The public link above demonstrates the player-oriented view; it is not configured as the homepage of the demonstration site.

### 5. React Frontend

The [AVideo React Sample](https://github.com/WWBN/AVideo-React-Sample) is a modern, responsive reference frontend built with React, Vite, and Tailwind CSS. It uses the AVideo API for browsing, search, authentication, reactions, favorites, comments, and playlists, while using the AVideo embed player for playback.

🔗 [Open the live React demo](https://react.tutorials.avideo.com/)

📖 [Read the setup and deployment guide](Build-Your-Own-Frontend)

<img alt="image" src="https://github.com/user-attachments/assets/f193e4a1-6387-46a8-9a5c-7030684e83b3" />

> React is deployed separately from the PHP application. You configure it with the URL of your AVideo instance and customize or host it as its own frontend. It does not appear in **First Page Style**.

## Which Option Should I Use?

| Option | Best for | Switch in **First Page Style** | Plugin |
| --- | --- | --- | --- |
| Gallery | General video portals with configurable sections | **Gallery** | Gallery (free) |
| Netflix (Flix) | Movie and series catalogs | **Netflix** | YouPHPFlix2 (free) |
| Channel-focused | Sites where viewers pick a creator first | **Channel** | FirstPageChannelList (free) |
| Player first page | Sending viewers straight to a video | **Default** | none |
| React frontend | A fully custom interface, deployed separately | — | Deploy **AVideo React Sample** and connect it to the AVideo API |

## How to Change a Built-in Layout

1. Open the left menu → **Admin Panel → Design → First Page Style**.
2. Turn on **Default**, **Netflix**, **Channel** or **Gallery**.
   AVideo turns on the matching plugin and turns off the other layout plugins for you.
3. To fine-tune the layout, open the left menu → **Plugins**, find the plugin (**Gallery** or **YouPHPFlix2**) and click **Edit parameters**.
4. Clear the cache (left menu → **Clear Cache Directory**), then check the home page signed out and on a phone.

![AVideo first-page design settings](https://github.com/user-attachments/assets/31806aca-96f4-43a7-ad70-b708f77ba89d)

Good to know:

- **First Page Style** also changes the theme: **Netflix** makes the dark Netflix theme the default; **Default**, **Channel** and **Gallery** make the light Default theme the default. You can change the theme afterwards in **Admin Panel → Design → Themes** ([Dark and Light Themes](Dark-&-Light-Themes)).
- If you turn plugins on by hand in **Plugins**, keep only one layout plugin on. When YouPHPFlix2 is on, it wins over Gallery and FirstPageChannelList.

## Related Documentation

- [Gallery Plugin](Gallery-Plugin)
- [Configure a Netflix Clone Page](Configure-a-Netflix-Clone-Page)
- [FirstPageChannelList Plugin](FirstPageChannelList-Plugin)
- [Dark and Light Themes](Dark-&-Light-Themes)
- [Add a custom CSS or JavaScript](Site-Design-and-Templates#add-a-custom-css-or-javascript)
- [Build Your Own Frontend](Build-Your-Own-Frontend)
- [AVideo Platform API](AVideo-Platform-API)
