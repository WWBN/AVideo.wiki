# Configure a Netflix-style home page

The free **YouPHPFlix2** plugin turns your home page into a Netflix-style catalog: a large featured title at the top and rows of posters that scroll sideways (Suggested, Trending, Date added, categories, playlists, and more).

## Turn it on

1. Open the left menu → **Admin Panel → Design → First Page Style**.
2. Turn on **Netflix**.
   This turns on YouPHPFlix2, turns off the other home page layouts and makes the dark **Netflix** theme the default.
3. Clear the cache (left menu → **Clear Cache Directory**) and open your home page in a private window.

You can change the theme later in **Admin Panel → Design → Themes** ([Dark and Light Themes](Dark-&-Light-Themes)).

## Change the rows and the look

Open the left menu → **Plugins**, find **YouPHPFlix2**, click **Edit parameters**, change the options and click **Save changes**. Each option shows its name, a short explanation and, in grey, its key (the name used in the **Code** tab).

| Option (key) | What it does |
| --- | --- |
| **Suggested row**, **Trending row**, **Newest videos row**, **Most popular row**, **Most watched row**, **Alphabetical row**, **Category rows**, **Channel rows**, **Series and playlists rows** (`Suggested`, `Trending`, `DateAdded`, `MostPopular`, `MostWatched`, `SortByName`, `Categories`, `Channels`, `PlayList`) | Turn each row on or off. The alphabetical row is off by default. |
| **... row title** (for example `TrendingCustomTitle`) | Your own title for that row. |
| **Slide the ... row automatically** (for example `TrendingAutoPlay`) | The row moves to the next page every 10 seconds. |
| **Continue watching** (`ContinueWatching`) | Show the signed-in viewer's unfinished videos first. Enabled by default. See [Continue watching](YouPHPFlix2-Plugin#continue-watching). |
| **Favorites row**, **Watch Later row** (`Favorites`, `WatchLater`) | Rows with the logged-in user's Favorites and Watch Later lists. |
| **Videos per row** (`maxVideos`) | How many videos each row loads (default 20). |
| **Only suggested categories** (`CategoriesShowOnlySuggested`) | Show only categories marked as suggested. |
| **Featured video at the top** (`BigVideo`) | The large featured title at the top. **Hide the featured video description** (`RemoveBigVideoDescription`) hides its description. |
| **Landscape posters** (`landscapePosters`) | Use wide (landscape) images. Turn it off to use portrait posters when the video has one. |
| **Video title on posters**, **Title over the poster** (`titleLabel`, `titleLabelOverPoster`) | Show the video title under or over the poster. |
| **Play videos over the first page** (`playVideoOnFullscreenOnIframe`) | Clicking a video plays it in a full-window layer over the home page. On by default. |
| **Open videos in the player-only page** (`playVideoOnFullscreen`) | Clicking a video opens a page with only the player. Used when the option above is off. |
| **Hide the play button when the video cannot be watched** (`hidePlayButtonIfCannotWatch`) | Hides the play button on titles the visitor is not allowed to watch. |
| **Hide private videos** (`hidePrivateVideos`) | Hide videos restricted to user groups from the rows. Off by default (they are listed, but only allowed users can play them). |
| **Gallery layout on category pages** (`useGalleryModeOnCategory`) | Category pages use the Gallery layout. On by default. |

**Featured video bottom margin** and **Background color (RGB)** are no longer used; they appear only with **Show Deprecated Options**.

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
