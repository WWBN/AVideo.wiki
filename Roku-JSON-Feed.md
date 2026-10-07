# Roku JSON feed

AVideo generates two JSON feeds for Roku:

| Feed | URL | Use |
| --- | --- | --- |
| Content feed | `https://your-domain.com/roku.json` | The video catalog of a Roku channel. It follows Roku's [Direct Publisher JSON feed specification](https://developer.roku.com/docs/specs/direct-publisher-feed-specs/json-dp-spec.md). |
| Search feed | `https://your-domain.com/roku.search.json` | Roku Search: a single JSON file with the metadata of your catalog (ID, title, description, duration, artwork and so on). |

Replace `your-domain.com` with your site address.

Roku has retired its Direct Publisher tool. To show these feeds on Roku today you need a Roku channel built with Roku's current tools that reads this feed format. Check Roku's developer documentation.

> AVideo also generates RSS/Podcast, MRSS and Vizio JSON feeds using the same channel/category/playlist filters described below. See [Feeds (RSS, MRSS, Podcast, Roku, Vizio)](<Feeds-(RSS,-MRSS,-Podcast,-Roku,-Vizio)>) for the full list of formats and parameters.

# Whole site feed

The complete site feed uses your own domain, for example `https://video.example.com/roku.json`.

If you have too many videos on your platform you can limit the total used videos with the `rowCount` parameter on the URL.

For example, to display only the latest 10 videos, use `https://video.example.com/roku.json?rowCount=10`.

The feed is cached for 12 hours, so new videos can take that long to appear.

# Category feed

You can also filter your feed by category and create multiple channels: add the `catName` parameter with the category clean name.

For example `https://video.example.com/roku.json?catName=default`

The categories page (**Admin Panel → Contents → Categories**) also has a **ROKU** button for each category.

![image](https://user-images.githubusercontent.com/18009293/188640716-9fbeb9fa-792a-4ac7-8e1f-59b55c663bb6.png)

# Channel feed

To list only one user's videos, use `https://video.example.com/channel/CHANNEL_NAME/roku.json` (replace `CHANNEL_NAME` with the channel name shown in the channel URL).

# Playlist feed

To control the video order, use [programs](<Program-(Playlist)-to-series>). The feed keeps the program's order.

Once you have a program, go to **My Channel → Program** tab. Each program has a feed menu where you can select the Roku feed for that playlist.

![image](https://user-images.githubusercontent.com/18009293/188641551-bff4cc9b-d042-42a9-a056-1ee61f9c744a.png)
