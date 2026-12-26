# VideosStatistics plugin

Every time someone watches a video, AVideo saves a statistics record: who watched (or the IP address for visitors who are not signed in), when, and how far they got. The VideosStatistics plugin adds pages and tools for these records:

- a **Videos History** item in the left menu and a **Videos History** tab in **My Account**, where each signed-in user sees the videos they watched;
- an automatic daily clean-up of old records, which keeps the database small and the site fast.

The plugin is free and included with AVideo. AVideo saves the statistics records even when this plugin is disabled.

## Enable it

1. Go to **Admin Panel → Plugins** and find **VideosStatistics**. If the row shows **Install tables**, click it first.
2. Turn on the switch.

## Automatic clean-up

Click **Edit parameters** on the plugin row and choose **Auto clean statistics table**: **Do not delete**, or delete records older than 1 week, 1 month, or 2, 4, 6, 8 or 10 months. The default is 2 months.

- The clean-up runs once a day through the [Scheduler plugin](Scheduler-Plugin), so the Scheduler cron job must be installed.
- The **Clean Old Records** button on the plugin row runs it immediately.
- **Do not delete** keeps every record. AVideo versions older than October 2026 deleted **all** records with this choice: [update AVideo](How-to-Update-your-AVideo-Platform) before you choose it.

These records are also used by other features. Keep them long enough for what you use:

| Feature | Uses the records of |
| --- | --- |
| [Trending](How-trending-works) | the last 1 to 60 days (CustomizeAdvanced option **Trending Days**) |
| View counting (one view per user or visitor) | all kept records; see [How video count works](How-Video-Count-Works) |
| [CertifyComplete](CertifyComplete-Plugin) course progress | all kept records of the course videos |
| Resume playback where the viewer stopped | the viewer's last record |

## Watch history for users

Signed-in users open **Videos History** in the left menu (or the **Videos History** tab in **My Account**). Use **Search** to find a video by title. Remove a single entry from its row. **Delete All** clears your entire history, even when search results are filtered.

Deleting history removes those statistics records for that user. Their saved playback position for those videos is lost, and their CertifyComplete course progress can go down.

## Related pages

- [How video count works](How-Video-Count-Works)
- [How trending works](How-trending-works)
- [Collecting video and ad playback statistics (for developers)](Developer-Guide-Collecting-Video-and-Ad-Play-Statistics)
