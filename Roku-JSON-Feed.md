# Roku JSON feed

Channels participate in Roku Search by creating and submitting a search feed. The search feed is a single JSON file that includes the content metadata for a channel's video catalog. Content metadata includes the unique ID, title, description, duration, rating, language, artwork, and so on.

This feed is made following the specification on [this link](https://developer.roku.com/pt-br/docs/specs/direct-publisher-feed-specs/json-dp-spec.md)

For more information check this [Direct Publisher quick start guide](https://developer.roku.com/pt-br/docs/direct-publisher/getting-started.md)

> AVideo also generates RSS/Podcast, MRSS and Vizio JSON feeds using the same channel/category/playlist filters described below. See [Feeds (RSS, MRSS, Podcast, Roku, Vizio)](<Feeds-(RSS,-MRSS,-Podcast,-Roku,-Vizio)>) for the full list of formats and parameters.

# Whole site feed

The complete site feed uses your own domain, for example `https://video.example.com/roku.json`.

If you have too many videos on your platform you can limit the total used videos with the `rowCount` parameter on the URL.

For example, to display only the latest 10 videos, use `https://video.example.com/roku.json?rowCount=10`.

# Category feed

You can also filter your feed by category and create multiple channels, you just need to add the `catName` parameter with the category clean name

For example http://192.168.1.4/YouPHPTube/roku.json?catName=default

You can also find a button on the categories page

![image](https://user-images.githubusercontent.com/18009293/188640716-9fbeb9fa-792a-4ac7-8e1f-59b55c663bb6.png)

# Playlist feed

To control video order, use [programs](<Program-(Playlist)-to-series>).
to sort them.

Once you have a playlist made. go to My Channel ->  Program Tab and you will see a Feed menu, where you can select the Roku feed for that playlist

![image](https://user-images.githubusercontent.com/18009293/188641551-bff4cc9b-d042-42a9-a056-1ee61f9c744a.png)



