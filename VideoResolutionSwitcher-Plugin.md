# Video Resolution Switcher plugin

Video Resolution Switcher adds a player control for manually choosing among the video qualities that already exist. It does not create missing resolutions.

## Use it in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins** and enable **VideoResolutionSwitcher**.
3. Play a video that has more than one encoded quality.
4. Open the player's quality/resolution control and select a value such as 360p, 720p, or 1080p.

If only one quality exists, there is nothing for the plugin to switch.

## Manual switching compared with adaptive HLS

| Feature | VideoResolutionSwitcher | [VideoHLS](VideoHLS-Plugin) |
| --- | --- | --- |
| Viewer selects a quality | Yes | Usually available |
| Player changes quality automatically | No | Yes, when adaptive variants exist |
| Creates additional resolutions | No | No; the Encoder creates them |
| Best use | Giving the viewer direct control | Playback on connections that change speed |

## Common questions

**Why is the button missing?** Confirm the plugin is enabled and the video has multiple valid resolutions.

**Why is 1080p not listed?** The 1080p file was not created, was not returned by storage, or is unavailable to that viewer.

**Does selecting a lower quality save data?** Usually yes, provided the selected source has a lower bitrate.
