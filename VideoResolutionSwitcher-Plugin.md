# Video Resolution Switcher plugin

Video Resolution Switcher adds a quality menu to the player so viewers can choose among the resolutions that already exist for a video (for example 360p, 720p, 1080p). It works for on-demand videos in **MP4 or WebM**. It does not create resolutions; the Encoder does.

Video Resolution Switcher is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

For **HLS** videos this plugin does nothing: use the quality menu of the [VideoHLS plugin](VideoHLS-Plugin) (`qualitySelector`).

## Use it in the UI

1. Open **Admin Panel → Plugins**, find **VideoResolutionSwitcher** and enable it.
2. Optional: click **Edit parameters** to change the options below.
3. Play an MP4 video that has more than one resolution, open the player's quality menu and pick a value.

| Parameter | What it does | Default |
| --- | --- | --- |
| `DefaultRes` | Resolution that starts playing. Use one of the three labels below, or a number such as `480`. | `HD` (720p) |
| `LabelLow`, `LabelSD`, `LabelHD` | Names shown for older videos encoded as Low (360p), SD (480p) and HD (720p). | Low, SD, HD |

If a video has only one resolution, there is nothing to switch.

## Manual switching compared with adaptive HLS

| Feature | VideoResolutionSwitcher | [VideoHLS](VideoHLS-Plugin) |
| --- | --- | --- |
| Video format | MP4 / WebM | HLS |
| Viewer picks a quality | Yes | Yes, with `qualitySelector` |
| Quality changes automatically with the connection | No | Yes |
| Creates resolutions | No | No (the Encoder does) |

## Common questions

**Why is the quality menu missing?** The plugin is disabled, the video is HLS or audio, or the video has only one resolution.

**Why is 1080p not listed?** The 1080p file was not created (the original was smaller, or 1080p is not enabled in the Encoder or for the uploader's group, see [Resolutions by User Group](Resolutions-by-User-Group)), or it is missing from storage.

**Does a lower quality use less data?** Yes, lower resolutions are encoded with a lower bitrate.
