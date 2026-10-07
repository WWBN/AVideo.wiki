# Configure a Netflix-style home page

The free **YouPHPFlix2** plugin turns your home page into a Netflix-style catalog: a large featured title at the top and rows of posters that scroll sideways (Suggested, Trending, Date added, categories, playlists, and more).

## Turn it on

1. Open the left menu → **Admin Panel → Design → First Page Style**.
2. Turn on **Netflix**.
   This turns on YouPHPFlix2, turns off the other home page layouts and makes the dark **Netflix** theme the default.
3. Clear the cache (left menu → **Clear Cache Directory**) and open your home page in a private window.

You can change the theme later in **Admin Panel → Design → Themes** ([Dark and Light Themes](Dark-&-Light-Themes)).

## Change the rows and the look

Open the left menu → **Plugins**, find **YouPHPFlix2**, click **Edit parameters**, change the options and click **Save changes**.

| Option | What it does |
| --- | --- |
| `Suggested`, `Trending`, `DateAdded`, `MostPopular`, `MostWatched`, `SortByName`, `Categories`, `Channels`, `PlayList` | Turn each row on or off. `SortByName` (alphabetical) is off by default. |
| `...CustomTitle` (for example `TrendingCustomTitle`) | Your own title for that row. |
| `...AutoPlay` (for example `TrendingAutoPlay`) | The row scrolls by itself every few seconds. |
| `Favorites`, `WatchLater` | Rows with the logged-in user's Favorites and Watch Later lists. |
| `maxVideos` | How many videos each row loads (default 20). |
| `CategoriesShowOnlySuggested` | Show only categories marked as suggested. |
| `BigVideo` | The large featured title at the top. `RemoveBigVideoDescription` hides its description. |
| `landscapePosters` | Use wide (landscape) images. Untick it to use portrait posters when the video has one. |
| `titleLabel`, `titleLabelOverPoster` | Show the video title under or over the poster. |
| `playVideoOnFullscreen` | Opens videos in a full-screen player. On by default. |
| `hidePlayButtonIfCannotWatch` | Hides the play button on titles the visitor is not allowed to watch. |
| `hidePrivateVideos` | Hide videos restricted to user groups from the rows. Off by default (they are listed, but only allowed users can play them). |
| `useGalleryModeOnCategory` | Category pages use the Gallery layout. On by default. |

## Series

A playlist that you turn into a series appears as one title, with its episodes. See [Program (Playlist) to series](<Program-(Playlist)-to-series>).

## Add a channel row

As an administrator, open a channel page and click **Add to first page**. Click **Remove first page** to take it off.

## Selling access

The layout only changes how the catalog looks. To charge for videos, add [Subscription](Subscription-Plugin) or [Pay Per View](PayPerView-Plugin) (both paid add-ons), and test with a normal user account.

## Common problems

| Problem | What to do |
| --- | --- |
| The home page did not change | Another layout plugin may still be on. Use **First Page Style** → **Netflix**, then clear the cache. |
| A row is empty or missing | Check the row option is on and that there are videos for it (for example, Suggested needs videos marked as Suggested). |
| The page is dark and I want it light | Choose a light theme as default in **Admin Panel → Design → Themes**. |

See also: [Homepage Layout Options](Homepage-Layout-Options) · [Gallery Plugin](Gallery-Plugin)
