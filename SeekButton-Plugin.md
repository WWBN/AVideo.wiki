# SeekButton plugin

SeekButton is a free plugin that adds "back" and "forward" buttons to the player's control bar.

## Turn it on

1. Open the left menu → **Plugins**, find **SeekButton** and turn it on.
2. To change the options, click **Edit parameters**, then **Save changes**.

| Option | Default | What it does |
| --- | --- | --- |
| `back` | 10 | Seconds to go back. |
| `forward` | 30 | Seconds to go forward. |
| `hideOnMobile` | on | Hides the buttons on phones. |

## Common problems

| Problem | What to do |
| --- | --- |
| The buttons do not appear on a phone | `hideOnMobile` is on by default. Untick it. |
| The buttons do not appear in a narrow browser window | PlayerSkins hides them on screens up to 768 pixels wide. Untick `hideButtonFromPlayerIfIsSmallSeek` in [Player Skins](Player-and-PlayerSkins-Plugin) to keep them. |

See also: [Player utility plugins](Player-Utility-Plugins) · [Hotkeys](Hotkeys-Plugin) (keyboard seeking)
