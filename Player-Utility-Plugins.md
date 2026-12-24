# Player utility plugins

These small plugins add buttons or behaviors to the video player. All are free and included in AVideo, except VideoHLSOverlay.

To use one: open the left menu → **Plugins**, find it, turn it on, and (if it has options) click **Edit parameters** → change options → **Save changes**. Then reload a video page. Turn on one plugin at a time and test on a computer and on a phone.

| Plugin | What it does | Options |
| --- | --- | --- |
| [FloatVideo](FloatVideo-Plugin) | When the viewer scrolls down past the player, the video keeps playing in a small floating box. | `doNotFloatVideo` turns the floating off. |
| [Hotkeys](Hotkeys-Plugin) | Keyboard shortcuts: Space (play/pause), Left/Right arrows (seek), Up/Down arrows (volume), M (mute), F (full screen), 0–9 (jump to 0%–90%). Double-click toggles full screen. | None. |
| [NextButton](NextButton-Plugin) | Adds a "next video" button to the control bar when there is a next video to play. | None. |
| [SeekButton](SeekButton-Plugin) | Adds "back" and "forward" buttons to the control bar. | `back` (default 10 seconds), `forward` (default 30 seconds), `hideOnMobile` (default on). |
| [TheaterButton](TheaterButton-Plugin) | Adds a button that switches the video page between the normal layout and a wide "theater" layout. Not shown on phones or in embedded players. | `show_switch_button` (default on), `compress_is_default` (see the plugin page). |
| [VideoLandscapeFullscreen](VideoLandscapeFullscreen-Plugin) | On phones and tablets, goes full screen when the device is turned sideways. | **Enter on Rotate**, **Always in Landscape Mode**, **iOS**. |
| [VideoLogoOverlay](VideoLogoOverlay-Plugin) | Shows a logo over the video. | Logo image, position, opacity, link, `useUserChannelImageAsLogo`. |
| [VideoHLSOverlay](VideoHLSOverlay-Plugin) | Shows images and text over HLS videos. Separate add-on, not in the marketplace at the moment. | See its page. |
| [VR360](VR360-Plugin) | Plays 360° videos so viewers can look around. You turn it on per video. | None. |

## Common questions

**Why does a button appear on some videos and not others?** Some buttons need a specific situation: for example, the next button needs a next video, and some buttons are hidden on live streams or on screens up to 768 pixels wide (see [Player and PlayerSkins](Player-and-PlayerSkins-Plugin)).

**Why does full screen not start by itself?** Browsers only allow full screen after the viewer taps or clicks. A plugin cannot get around that, and iPhones are the most limited.

**Does a logo over the video stop copying?** No. It is only a picture on top of the video.

See also: [Player and PlayerSkins plugin](Player-and-PlayerSkins-Plugin)
