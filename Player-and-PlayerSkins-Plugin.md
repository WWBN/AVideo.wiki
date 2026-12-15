# Player and PlayerSkins plugin

AVideo plays videos with the [Video.js](https://videojs.com/) player. **PlayerSkins** is a free plugin, always enabled, that changes how the player looks and which buttons it shows. It does not replace the player.

## Choose a skin

1. Open the left menu → **Admin Panel → Design → Player Skin**.
2. Each box shows a preview. Turn on the skin you want: **Default** or one of the others (for example Avideo, Facebook, Twitch, Youtube).
3. Reload a video page to see it.

## Player options

Open the left menu → **Plugins**, find **PlayerSkins**, click **Edit parameters**, change options and click **Save changes**.

| Option | What it does |
| --- | --- |
| `skin` | The skin name (same as **Player Skin** above). |
| `playbackRates` | The speeds viewers can choose. |
| `showLoopButton`, `showPictureInPicture` | Show the loop and picture-in-picture buttons. |
| `showFullscreenToggle` | Show the full-screen button on all devices, mobile only or desktop only. |
| `showShareSocial` | Show the share button in the player. |
| `showShareAutoplay` | Show the autoplay switch in the player. |
| `forceAlwaysAutoplay` | Always try to start videos automatically, and hide the autoplay switch. See [Autoplay and Browser Policies](Autoplay-and-Browser-Policies). |
| `showLogo`, `showLogoOnEmbed` | Add a logo button to the player's control bar that opens your site (on all players / only on embedded players). |
| `disableEmbedTopInfo` | Hide the title bar on embedded players. |
| `contextMenuLoop`, `contextMenuCopyVideoURL`, `contextMenuCopyVideoURLCurrentTime`, `contextMenuCopyEmbedCode`, `contextMenuShare` | Items of the right-click menu on the player. |
| `chromeCast`, `airPlay` | Show the Chromecast and AirPlay buttons. Off by default. See [Chromecast and AirPlay](#chromecast-and-airplay). |

![PlayerSkins context-menu settings](https://user-images.githubusercontent.com/18009293/94491948-95e31280-01bf-11eb-9d61-035e9e88a093.png)

More player buttons come from small separate plugins: see [Player utility plugins](Player-Utility-Plugins).

## Chromecast and AirPlay

1. Open the left menu → **Plugins**, find **PlayerSkins**, click **Edit parameters**.
2. Turn on `chromeCast` and/or `airPlay` and click **Save changes**.
3. If you use the **VideoHLS** plugin, open the left menu → **Plugins**, find **VideoHLS**, click **Edit parameters** and turn on `AlwaysAllowChromeCast`, then click **Save changes**. Without it, the TV may not play HLS videos. See [VideoHLS plugin](VideoHLS-Plugin).

## Cast a video to a TV

1. Connect the computer and the Chromecast to the same network, then open a video in Chrome on the computer.
2. Click the **Cast** button inside the video player and select the TV.
3. Start playback and check that both picture and sound appear on the TV. Disconnect Cast to return playback to the browser.

**Chromecast connects, but the video does not play on the TV.** The Chromecast does not play what is on your screen: it downloads the video from your server by itself, without the viewer's login or cookies. AirPlay can work while Chromecast fails. Check:

1. `AlwaysAllowChromeCast` is on in **VideoHLS** (see [Chromecast and AirPlay](#chromecast-and-airplay)).
2. If your videos come from another server (a CDN or a storage server), that server must send the header `Access-Control-Allow-Origin` for `.m3u8`, `.ts`, `.key` and `.mp4` files. Videos on your own AVideo server already send it.
3. Your site must open with **https**, and the phone or computer must be on the same network as the Chromecast.

If the TV connects but stays blank, update the Streamer with the PlayerSkins Chromecast correction. For encrypted HLS, also install VideoHLS 25.13 or newer when it is available from your plugin distribution. These are separate components; updating only the Streamer does not update a paid plugin. See [VideoHLS download protection](VideoHLS-Plugin#download-protection) and ask the administrator to check the first failing playlist, audio, segment or key request. HTTP 200 alone does not prove the TV can read the response.

## Common questions

**Can I replace Video.js with another player?** No. Playback, access checks, ads and statistics are built into the AVideo player. A separate front end can use the embed player and the [AVideo API](AVideo-Platform-API).

**Why did the skin not change?** Clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. Custom CSS in **Head Code** can also override the skin.

**Why is a player button missing?** Some buttons appear only for some content: for example, the autoplay switch is not shown on live streams. On screens up to 768 pixels wide, the picture-in-picture, logo, seek, loop and autoplay buttons are hidden; untick the matching `hideButtonFromPlayerIfIsSmall...` option to keep one.
