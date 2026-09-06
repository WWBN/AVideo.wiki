# Video Embed URL Guide

## URL options

The following aliases load the same embedded player:

- `/videoEmbed/(videos_id)`, for example `https://video.example.com/videoEmbed/78`
- `/videoEmbeded/(videos_id)`, for example `https://video.example.com/videoEmbeded/78`
- `/vEmbed/(videos_id)`, for example `https://video.example.com/vEmbed/78`

`videoEmbed` is used in the examples below. A clean title may follow the video ID, but it is optional:

```text
https://video.example.com/videoEmbed/78/welcome-to-avideo-platform
```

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
| `showinfo` | `0`, `1` | Shows the top information overlay by default. `0` hides the complete overlay, including title, owner image, owner controls, and link. |
| `disableOwnerImage` | `0`, `1` | Hides only the video owner's image while keeping the title/information overlay. |
| `disableCloseButton` | `0`, `1` | Hides the close button normally added inside an iframe. Takes precedence over `forceCloseButton`. |
| `forceCloseButton` | `0`, `1` | Forces the close button even when the player is not detected inside an iframe. Normally unnecessary for an iframe embed. |
| `closeOnEnd` | `0`, `1` | Runs the same close/back action when playback ends. In an iframe, AVideo sends `closeFullscreen` to the parent window, which must handle that message. |
| `disableShareButton` | `0`, `1` | Hides the PlayerSkins share control and its related context dropdown. |
| `hideAutoplaySwitch` | `0`, `1` | Hides the PlayerSkins autoplay toggle. |
| `showBigButton` | `0`, `1` | Shows the large play button when a started video is paused. |
| `modestbranding` | `0`, `1` | Hides the PlayerSkins player logo. Use `showinfo=0` separately to hide the information overlay. |
| `objectFit` | `cover`, `contain`, `fill`, `none`, `scale-down` | Controls how an HTML5 video fits its container. `cover` may crop; `contain` preserves the entire image and may leave empty space. |
| `t` | non-negative integer | Initial playback position in seconds, for example `t=90`. Invalid and negative values resolve to `0`. |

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

Site-wide autoplay and player appearance defaults are controlled by the AVideo and PlayerSkins settings. URL parameters override normal defaults where stated above. Administrator-enforced settings and browser media policies can still take precedence.

![Default embed parameters in CustomizeAdvanced](https://user-images.githubusercontent.com/18009293/156472206-9d68564e-4468-45f7-95bc-42080f55bc4d.png)

#### Control = 1 (All controls)

![image](https://user-images.githubusercontent.com/18009293/156479666-00c60d31-977f-46c5-b190-86512023a84a.png)

#### Control = -1 (Basic controls only)

Shows only essential controls: play/pause, volume, progress bar (seekable), resolution selector, and fullscreen button. Hides all other advanced controls.

![image](https://user-images.githubusercontent.com/18009293/156479700-a9d89d63-222b-4bb7-9bf0-d12ee40ee67a.png)

#### Control = -2 (Restrictive mode)

Hides the progress bar and play/pause button. Attempts to pause are automatically resumed. This is a user-interface restriction, not a security or proof-of-viewing mechanism.

#### Control = 0 (No controls)

Hides the player controls, big play button, information overlay, and seek background. This does not provide a security boundary against browser or script-based playback control.

## Getting the Embed Code

You can get the embed code from the video player page. The embed code includes predefined HTML code and the embed URL.

### Share Button

By default, on each video, you will find a share button. In the share button, you will see a "Share Code" tab, where you can copy and paste the embed code.

![image](https://github.com/user-attachments/assets/df882cdd-8439-4899-839e-99a6931cb47e)

#### Interactive Embed Options Menu

The Share Code tab includes an **interactive "Embed Options" menu** that allows you to customize the embed code without manually editing URL parameters. 
Select the options you want and the interface updates the embed code with the matching parameters.

![chrome-capture-2025-10-31](https://github.com/user-attachments/assets/3b572820-52c4-4c3f-aeb7-3ae9619faf14)

You can also see the same code if you right-click on the video itself.

### Videos Manager

You can also copy the embed code from the Videos Manager.

![chrome-capture-2024-6-12](https://github.com/user-attachments/assets/79171b2c-5fc1-4b74-91e8-0e6f46ce51f0)

### Customizing the HTML Code

If you want to customize the HTML code (the iframe), you can do it in the CustomizeAdvanced plugin, under the `embedCodeTemplate` parameter.

![image](https://github.com/user-attachments/assets/8c5f9953-767a-4230-a24f-d6d7151f9585)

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
