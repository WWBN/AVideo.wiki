# FloatVideo plugin

FloatVideo is a free plugin. On a video page, when the viewer scrolls down past the player (for example to read comments), the video keeps playing in a small floating box. When they scroll back up, it returns to its place.

## Turn it on

Open the left menu → **Plugins**, find **FloatVideo** and turn it on. Reload a video page and scroll down.

| Option | Default | What it does |
| --- | --- | --- |
| `doNotFloatVideo` | off | Turns the floating box off without disabling the plugin. |

## Common problems

| Problem | What to do |
| --- | --- |
| The video does not float | Check that `doNotFloatVideo` is off, then clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. |
| The floating box covers part of the page | Turn on `doNotFloatVideo`, or turn the plugin off. |

See also: [Player utility plugins](Player-Utility-Plugins) · [TheaterButton](TheaterButton-Plugin)
