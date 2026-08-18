# LiveUsers plugin

LiveUsers records/displays supported viewer-presence information for live streams and video-on-demand. Use it for operational audience counts, not as a guaranteed count of unique people.

## Configure and use it in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins → LiveUsers**.
3. Enable the plugin and review its visibility parameters.
4. Open a live stream or video in a normal browser session.
5. Open a second session and confirm that the displayed count changes as expected.

| Test | Why it matters |
| --- | --- |
| Signed-in and signed-out viewers | Visibility or counting can differ by session |
| Multiple tabs from one browser | A connection count is not always a unique-person count |
| Live and on-demand video | The plugin supports different playback contexts |
| Socket/reconnect behavior | Temporary disconnects can change real-time numbers |

## Common questions

**Why does the number differ from analytics?** Real-time connections, video views, and unique viewers are different measurements.

**Why does the count drop temporarily?** A browser may sleep, disconnect, reconnect, close the page, or lose network access.

**Can I use it for billing?** Do not bill solely from a live presence number. Use the reporting/payment records required by the business workflow.
