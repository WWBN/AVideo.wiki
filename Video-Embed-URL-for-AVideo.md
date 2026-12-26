# Video Embed URL Guide

The embed address opens a video player without the rest of your site, ready to be placed in an `<iframe>` on another web page. Replace `video.example.com` with your domain and `78` with the video ID in all examples below.

## URL options

These addresses load the same embedded player:

- `/videoEmbed/(videos_id)`, for example `https://video.example.com/videoEmbed/78`
- `/vEmbed/(videos_id)`, for example `https://video.example.com/vEmbed/78`

`videoEmbed` is used in the examples below. A clean title may follow the video ID, but it is optional:

```text
https://video.example.com/videoEmbed/78/welcome-to-avideo-platform
```

The embed code that AVideo generates may look different. These forms work too:

- With the channel name (used when the CustomizeUser option `addChannelNameOnLinks` is on, the default): `https://video.example.com/channel/MyChannel/videoEmbed/78/welcome-to-avideo-platform`
- When **Make the videos ID harder to guess** (`makeVideosIDHarderToGuess` in CustomizeAdvanced) is on, the ID is a code that starts with a dot, for example `/videoEmbed/.aBc123`.
- Audio files and articles use `audioEmbed` and `articleEmbed` instead of `videoEmbed` in the generated code.

The video ID is the number in the normal video address (`/video/78/...`).

## HTML example

```html
<iframe
    src="https://video.example.com/videoEmbed/78?autoplay=1&mute=1"
    width="560"
    height="315"
    frameborder="0"
    allow="autoplay; fullscreen; picture-in-picture"
    allowfullscreen>
</iframe>
```

Include the `allow="autoplay"` permission so autoplay is permitted for cross-origin embeds. Most browsers also require an autoplaying video to be muted, so use `autoplay=1&mute=1` together.

## URL parameters

Add the first parameter with `?` and additional parameters with `&`:

```text
https://video.example.com/videoEmbed/78?showinfo=0&autoplay=1&mute=1&loop=1&t=15
```

Unless stated otherwise, `1` enables an option and `0` disables it.

| Parameter | Accepted values | Behavior |
| --- | --- | --- |
| `autoplay` | `0`, `1` | Starts playback automatically. An explicit `0` overrides the site's normal autoplay default, except when PlayerSkins `forceAlwaysAutoplay` is enabled by an administrator. |
| `mute` | `0`, `1` | Starts muted when set to `1`. Recommended with autoplay. |
| `loop` | `0`, `1` | Replays the video continuously when set to `1`. |
| `controls` | `1`, `0`, `-1`, `-2` | `1` or omitted: all controls. `0`: no controls. `-1`: basic controls. `-2`: restrictive basic mode without progress or play/pause; attempts to pause are resumed automatically. |
| `showinfo` | `0`, `1` | Shows the top information overlay by default. `0` hides the complete overlay, including title, owner image, owner controls, and link. It also hides the player logo, like `modestbranding=1`. |
| `disableOwnerImage` | `0`, `1` | Hides only the video owner's image while keeping the title/information overlay. |
| `disableCloseButton` | `0`, `1` | Hides the close button normally added inside an iframe. Takes precedence over `forceCloseButton`. |
| `forceCloseButton` | `0`, `1` | Forces the close button even when the player is not detected inside an iframe. Normally unnecessary for an iframe embed. |
| `closeOnEnd` | `0`, `1` | Runs the same close/back action when playback ends. In an iframe, AVideo sends `closeFullscreen` to the parent window, which must handle that message. |
| `disableShareButton` | `0`, `1` | Hides the PlayerSkins share control and its related context dropdown. |
| `hideAutoplaySwitch` | `0`, `1` | Hides the PlayerSkins autoplay toggle. |
| `disableContextMenu` | `0`, `1` | Blocks the right-click (or long-press) menu on the video. |
| `showBigButton` | `0`, `1` | Shows the large play button when a started video is paused. |
| `modestbranding` | `0`, `1` | Hides the PlayerSkins player logo. Use `showinfo=0` separately to hide the information overlay. |
| `objectFit` | `cover`, `contain`, `fill`, `none`, `scale-down` | Controls how an HTML5 video fits its container. `cover` may crop; `contain` preserves the entire image and may leave empty space. |
| `t` | non-negative integer | Initial playback position in seconds, for example `t=90`. Negative values become `0`. Without `t` (or with `t=0`), a signed-in viewer may resume where they stopped, or the video starts at its own configured start time. |

PlayerSkins-dependent options have no visible effect when the corresponding PlayerSkins feature is disabled. Some parameters apply only to the native HTML5/Video.js player. Videos backed by an external embed provider may support only parameters AVideo explicitly forwards, such as autoplay.

### Common combinations

Minimal autoplaying background-style video:

```text
https://video.example.com/videoEmbed/78?autoplay=1&mute=1&loop=1&controls=0&showinfo=0&disableCloseButton=1&modestbranding=1
```

Keep the title but hide the owner image and close button:

```text
https://video.example.com/videoEmbed/78?disableOwnerImage=1&disableCloseButton=1
```

Start at 60 seconds with basic controls:

```text
https://video.example.com/videoEmbed/78?t=60&controls=-1
```

Site-wide autoplay and player appearance defaults are controlled by the AVideo and PlayerSkins settings ([Autoplay and Browser Policies](Autoplay-and-Browser-Policies), [Player and PlayerSkins](Player-and-PlayerSkins-Plugin)). URL parameters override normal defaults where stated above. Administrator-enforced settings and browser media policies can still take precedence.

The CustomizeAdvanced plugin also has embed options (`embedControls`, `embedAutoplay`, `embedLoop`, `embedStartMuted`, `embedShowinfo`) used for some embed links AVideo builds. The parameters in the embed address are what the player actually reads.

![CustomizeAdvanced embed options: embedControls, embedAutoplay, embedLoop, embedStartMuted, embedShowinfo](images/embed-guides/customizeadvanced-embed-options.webp)

#### Control = 1 (All controls)

![Embedded player with controls=1: all buttons in the control bar](images/embed-guides/controls-all.webp)

#### Control = -1 (Basic controls only)

Shows only essential controls: play/pause, volume, progress bar (seekable), resolution selector, and fullscreen button. Hides all other advanced controls.

![Embedded player with controls=-1: only play/pause, volume, progress and fullscreen](images/embed-guides/controls-basic.webp)

#### Control = -2 (Restrictive mode)

Hides the progress bar and play/pause button. Attempts to pause are automatically resumed. This is a user-interface restriction, not a security or proof-of-viewing mechanism.

#### Control = 0 (No controls)

Hides the player controls, big play button, information overlay, and seek background. This does not provide a security boundary against browser or script-based playback control.

## Getting the Embed Code

You can get the embed code from the video player page. The embed code includes predefined HTML code and the embed URL.

### Share Button

By default, each video has a share button. Open it and go to the **Share Code** tab to copy the embed code (**Embed (Iframe)**).

![Share panel, Share Code tab with the Embed (Iframe) code and Copy to Clipboard](images/embed-guides/share-code-tab.webp)

#### Interactive Embed Options Menu

The Share Code tab includes an **interactive "Embed Options" menu** that allows you to customize the embed code without manually editing URL parameters. 
Select the options you want and the interface updates the embed code with the matching parameters.

![Embed Options menu in the Share Code tab](images/embed-guides/embed-options-menu.webp)

You can also copy the embed code by right-clicking on the video itself (when the PlayerSkins option `contextMenuCopyEmbedCode` is on).

### Videos Manager

In **My videos**, each video has a **Copy embed code** button and a **Copy embed URL** button. They use the `/vEmbed/VIDEO_ID` address. The administrator can hide them with the CustomizeAdvanced option `disableCopyEmbed`.

![My videos row actions, including the embed code button](images/embed-guides/copy-embed-buttons.webp)

### Customizing the HTML Code

To change the HTML of the embed code (the iframe), open the left menu → **Plugins** → **CustomizeAdvanced** → **Edit parameters**, tick **Show Advanced Options**, and edit `embedCodeTemplate`. Keep the placeholders: `{embedURL}` is replaced with the embed address and `{videoLengthInSeconds}` with the video length.

![CustomizeAdvanced parameters filtered by embed, showing embedCodeTemplate](images/embed-guides/embed-code-template.webp)

## Common questions

**How do I hide the owner's image but keep the title?** Add `disableOwnerImage=1` to the embed URL.

**How do I hide the close button?** Add `disableCloseButton=1`. If a close button still appears outside the video, it belongs to the page or modal containing the iframe and must be disabled there.

**Why does autoplay not start?** Use `autoplay=1&mute=1` and include `allow="autoplay"` on the iframe. The browser can still block autoplay.

**Why did a parameter have no visible effect?** Confirm that the iframe uses `/videoEmbed/VIDEO_ID`, not the normal watch page. Some options also require PlayerSkins or the native AVideo player and may not affect an external video provider.

**Does hiding controls protect the video?** No. It only changes the interface. Use AVideo privacy, user-group, password, or payment controls for access restrictions.

## Additional information

- Parameters can be combined in any order
- Unsupported `objectFit` values are ignored; invalid or negative start times become `0`
- Video access and embedding permissions are still enforced

Use `/videoEmbed/VIDEO_ID` instead of putting the regular watch-page URL inside an iframe. The embed route removes the normal site layout and initializes the player in embed mode.

For a working React implementation, see the [AVideo React Sample player component](https://github.com/WWBN/AVideo-React-Sample/blob/main/src/components/Video/VideoPlayer.jsx). The complete project combines the embedded player with an API-driven custom catalog; see [Build Your Own Frontend](Build-Your-Own-Frontend) for an overview and setup notes.
