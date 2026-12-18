# Shorts plugin

The Shorts plugin adds a **Shorts** row to the home page with your shortest videos. When a visitor clicks one, it opens in a full-screen player where they can like, share and move to the next short.

The plugin is free and included with AVideo. The **Shorts** row is part of the [Gallery](Gallery-Plugin) home page layout.

## Which videos are shorts

A video appears in the Shorts row when its duration is between the minimum and maximum set in the plugin (by default 2 to 60 seconds) and visitors are allowed to see it. Only the duration counts: the plugin does not check whether the video is vertical, and it does not crop landscape videos. For the best result, record or edit shorts in portrait format before uploading.

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **Shorts** and turn on its switch.
3. Optional: click **Edit parameters** to change the duration range.

| Option | Default | What it does |
| --- | --- | --- |
| `shortMinDurationInSeconds` | 2 | Shortest video, in seconds |
| `shortMaxDurationInSeconds` | 60 | Longest video, in seconds |

The Shorts row is ordered like the **Trending** list and loads more shorts as the visitor scrolls the row. In Gallery search results, it uses the same search term as the rest of the page. If no shorts match, the row and its controls disappear.

## Show or hide the row on the home page

The row is controlled by the [Gallery plugin](Gallery-Plugin). In **Admin Panel → Plugins → Gallery → Edit parameters**:

| Option | Default | What it does |
| --- | --- | --- |
| `Shorts` | on | Shows the Shorts row |
| `ShortsCustomTitle` | empty | Your own title for the row (empty = "Shorts") |
| `ShortsOrder` | 1 | Position of the row on the home page |

## Problems

| Problem | What to do |
| --- | --- |
| No Shorts row on the home page | Check that the Shorts plugin is enabled, that the home page uses the Gallery layout, and that the Gallery option `Shorts` is on. |
| A short video is missing | Check its duration against the minimum and maximum, and that it is **Active** and public. |
| Long videos appear as shorts | Lower `shortMaxDurationInSeconds`. |
| Shorts start without sound | Browsers often block autoplay with sound. See [Autoplay and browser policies](Autoplay-and-Browser-Policies). |
