# LiveSearch plugin

The LiveSearch plugin shows matching videos while a visitor types in the site search box. Each suggestion shows the thumbnail, title, channel and category; clicking it opens the video.

![Live search suggestions for "garden": thumbnail, title, channel and category of each video](images/livesearch/livesearch-results.webp)

LiveSearch is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). In the plugin list its name is **Livesearch**.

## Enable it

1. Go to **Admin Panel → Plugins** and find **Livesearch**. If the row shows **Install tables**, click it first.
2. Turn on the switch.
3. Click **Recreate Search Table** on the plugin row. This builds the search list from all your existing videos.
4. Open your site and type part of a video title in the search box.

After this, new and edited videos are added to the search list automatically.

## What it searches

Suggestions match the video title, channel name, category, tags and description. Only videos with the status **Active** or **Unlisted but Searchable** are suggested.

## Options

Open **Admin Panel → Plugins**, find **Livesearch** and click **Edit parameters**.

| Option | Default | What it does |
| --- | --- | --- |
| `ResultsShown` | 5 | Number of suggestions shown |
| `BlockEnter` | on | Pressing Enter does not open the normal search results page; the visitor picks a suggestion. Turn it off to keep the normal search page. |

## Problems

| Problem | What to do |
| --- | --- |
| No suggestions at all | Check that the plugin is enabled, then click **Recreate Search Table**. |
| An old video is missing from the suggestions | Click **Recreate Search Table**. |
| A video is missing | Check that its status is **Active** or **Unlisted but Searchable**. |
| Pressing Enter does nothing | `BlockEnter` is on. Turn it off if you want Enter to open the search results page. |
