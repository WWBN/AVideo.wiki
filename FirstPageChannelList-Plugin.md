# FirstPageChannelList plugin

This plugin makes the home page show a channel list instead of the usual video gallery. It is a layout/navigation choice and does not change channel permissions or video privacy.

## Setup

1. Confirm several channels have a name, image and public content.
2. Enable `FirstPageChannelList`.
3. Open the home page while signed out and on mobile.
4. Test pagination/search and a channel with no public videos.

Only enable one plugin/layout rule that claims the first page. `Gallery`, `YouPHPFlix2`, custom themes and cache can otherwise compete for the same route.

## Common questions

**Why is the old homepage still visible?** Clear the AVideo/CDN/browser cache and check another homepage/layout plugin is not taking precedence.

**Why is a channel missing?** Check its owner status, public videos and any layout filters. Administrator visibility can differ from visitor visibility.

## Related layout plugins

| Plugin | Best use |
| --- | --- |
| [Layout](Layout-Plugin) | Control the site's general page presentation. |
| [Gallery](Gallery-Plugin) | Create a familiar video-gallery home page. |
| [YouPHPFlix2](YouPHPFlix2-Plugin) | Create a streaming-catalog or series-style layout. |
