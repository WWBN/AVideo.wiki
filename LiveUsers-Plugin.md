# LiveUsers plugin

LiveUsers shows how many people are watching right now (**Watching Now**) and the total views (**Total Views**) on live streams, LiveLinks and normal videos. The browser of each viewer sends a small signal ("heartbeat") to count them.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). It requires the [Live plugin](Live-Plugin). The "watching now" counters use the real-time [Socket plugin (YPTSocket)](Socket-Plugin).

## Enable it

1. Open **Admin Panel → Plugins**, find **LiveUsers** and enable it. If the row shows **Install tables**, click it.
2. Click **Edit parameters** and choose what to show.

| Setting | Default | What it does |
| --- | --- | --- |
| **Hide Total Views and Live Viewers** | off | Hides both counters (the plugin still collects the data). |
| **Hide Total Views Only** | off | Hides only the total views. |
| **Hide Live Viewers Only** | off | Hides only "watching now". |
| **Show Live users only for admin** | off | Only admins see "watching now". |
| **Show Live users on Livestreams** | on | "Watching now" on live streams. |
| **Show Live users on VOD videos** | on | "Watching now" on normal videos. |
| **Show Live users on LiveLinks** | on | "Watching now" on [LiveLinks](LiveLinks-Plugin) events. |
| **Save Total Views When Save a Recorded Live** | on | Copies the live's view count to the recorded video. |
| **Count Only Current Live Session Users** | on | Counts only viewers of the current broadcast, not earlier broadcasts with the same stream key. |

## Check that it works

1. Start a live or open a video.
2. Open the same page in a second browser or a private window.
3. The **Watching Now** number should go up within a few seconds, and go down after the second window is closed.

## Common questions

**Why does the number differ from the view count?** "Watching now" counts open players at this moment; views count plays over time.

**Why does the count drop for a moment?** A phone went to sleep, the network dropped or the page was reloaded.

**Is one number one person?** Not always: two tabs or two devices of the same person can count twice.
