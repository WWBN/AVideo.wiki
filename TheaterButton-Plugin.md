# TheaterButton plugin

TheaterButton is a free plugin that adds a button to the player's control bar. It switches the video page between the normal layout (video with the list of videos beside it) and a wide "theater" layout (video across the full width). The button is not shown on phones or in embedded players.

## Turn it on

1. Open the left menu → **Plugins**, find **TheaterButton** and turn it on.
2. To change the options, click **Edit parameters**, then **Save changes**.

| Option | Default | What it does |
| --- | --- | --- |
| `show_switch_button` | on | Shows the button in the player. |
| `compress_is_default` | off | Off: pages open in the wide theater layout. On: pages open in the normal layout. |

Each viewer's last choice is remembered in their browser and wins over `compress_is_default`.

## Common problems

| Problem | What to do |
| --- | --- |
| The button does not appear | It is not shown on phones, in embedded players, or when `show_switch_button` is off. |
| I changed `compress_is_default` but my page did not change | Your browser remembers your last choice. Test in a private window. |

See also: [Player utility plugins](Player-Utility-Plugins) · [FloatVideo](FloatVideo-Plugin)
