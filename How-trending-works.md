# How trending works

The **Trending** list shows the videos that are getting the most views right now. Visitors find it in the **Trending** item of the left menu (the `/trending` page) and in the **Trending** row of the home page.

## How the list is ordered

AVideo uses the viewing statistics of the last *N* days (30 by default):

1. First come the videos **added in the last N days** that were watched in that period, the most viewed first.
2. Then come the other videos, ordered by number of likes.

So an old video does not appear at the top of Trending, even if it is still watched a lot. A video's views are counted as explained in [How video count works](How-Video-Count-Works).

## Change the period

1. Go to **Admin Panel → Plugins**, find **CustomizeAdvanced** and click **Edit parameters**.
2. Set **Trending Days** to 1 Day, 10, 15, 20, 25, 30 or 60 Days.
3. Save.

A short period makes the list change often; a long period keeps the same videos on top for longer.

![Trending Days option](https://github.com/WWBN/AVideo/assets/18009293/efad1473-b470-424c-b7bb-e1234d0e0a29)

## Show or hide Trending

| Where | How to change it |
| --- | --- |
| **Trending** item in the left menu | CustomizeAdvanced option `doNotShowLeftTrendingButton` |
| **Trending** row on the home page ([Gallery](Gallery-Plugin) layout) | Gallery options `Trending` (show/hide), `TrendingCustomTitle`, `TrendingRowCount`, `TrendingOrder` |
| **Trending** row on the Netflix-style home page ([YouPHPFlix2](YouPHPFlix2-Plugin)) | YouPHPFlix2 options `Trending`, `TrendingCustomTitle` |

## Problems

| Problem | What to do |
| --- | --- |
| Trending looks the same as "most liked" | No video added in the last *N* days has views in that period. Increase **Trending Days** or wait for new videos to be watched. |
| A popular old video is not in Trending | Only videos added in the last *N* days are ranked by views. |
| Views do not count | See [How video count works](How-Video-Count-Works). If you use the [VideosStatistics](VideosStatistics-Plugin) clean-up, keep records for at least as long as **Trending Days**. |
