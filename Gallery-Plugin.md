# Gallery plugin

Gallery is a free plugin that turns the home page into a YouTube-style page made of rows (sections): a big featured video, Suggested, Trending, Date added, Most watched, Shorts, playlists, categories and more.

## Turn it on

The easiest way: open the left menu → **Admin Panel → Design → First Page Style** and turn on **Gallery**. This also turns off the other home page layouts. See [Homepage Layout Options](Homepage-Layout-Options).

## Change the settings

1. Open the left menu → **Plugins**.
2. Find **Gallery** and click **Edit parameters**.
3. Change the options and click **Save changes**.
4. Clear the cache (left menu → **Clear Cache Directory**) and check the home page in a private window.

## Sections

Each section has an on/off option. Most also have `...CustomTitle` (your own title), `...RowCount` (how many videos) and `...Order` (position).

| Section | Option | What it shows |
| --- | --- | --- |
| Big video | `BigVideo` | A large featured video at the top. With `useSuggestedVideosAsCarouselInBigVideo` (on by default) it shows your suggested videos as a carousel. |
| Live box | `BigVideoLive` (**Big Video Live**) | A live player at the top. **Show Live and VOD**: always shown (plays the latest video when nobody is live). **Show Live Only**: only while someone is live. **Disable**: never. |
| Suggested | `Suggested` | Videos you marked as **Suggested** (star) in **My videos**. |
| Trending | `Trending` | Videos with the most views in the last days. See [How trending works](How-trending-works). |
| Date added | `DateAdded` | Newest videos. |
| Most watched | `MostWatched` | Videos with the most views. |
| Most popular | `MostPopular` | Videos with the most likes. |
| Sort by name | `SortByName` | Videos in alphabetical order. Off by default. |
| Shorts | `Shorts` | Short videos. Needs the [Shorts](Shorts-Plugin) plugin. |
| Playlists | `PlayLists` | Playlists (programs). Needs the [PlayLists](PlayLists-Plugin) plugin. |
| Private content | `PrivateContent` | Videos restricted to user groups, with a lock icon. |
| Subscribed channels / tags | `SubscribedChannels`, `SubscribedTags` | For logged-in users: new videos from channels and tags they follow. |
| Categories | `Categories` | One row per category. `CategoriesShowOnlySuggested` limits it to suggested categories. |

Other useful options:

| Option | What it does |
| --- | --- |
| **Big Video Live on First Page Only** (`BigVideoLiveOnFirstPageOnly`) | Shows the live box only on the home page. On by default. |
| **Big Video Live will appear only if the user is logged** (`BigVideoLiveForLoggedUsersOnly`) | Hides the live box from visitors who are not signed in. |
| `hidePrivateVideos` | Off by default: videos restricted to user groups are listed (title and thumbnail) so visitors can see what they could buy or join, but only allowed users can play them. Turn it on to hide them from the lists. |
| `screenColsLarge`, `screenColsMedium`, `screenColsSmall`, `screenColsXSmall` | How many videos per row on large, medium, small and very small screens. |
| `playVideoOnFullscreen` | Opens videos from the home page in a full-screen player. |
| **Show Subcategories** (`SubCategorys`) | On a category page, shows links to its subcategories at the top. |
| **Show Switch theme button** (`allowSwitchTheme`) | Shows **Change theme** to logged-in users. See [Dark and Light Themes](Dark-&-Light-Themes). |

## Sort Sections

1. Open the left menu → **Plugins**.
2. On the **Gallery** row, click **Sort Sections**.
3. Drag the sections into the order you want, and use the switch on each line to turn a section on or off.

![chrome-capture-2024-9-16 (1)](https://github.com/user-attachments/assets/da11968f-cf3e-416f-b770-b5f94cb54379)

## Show a channel on the home page

As an administrator, open a channel page and click **Add to first page**. That channel gets its own row in the Gallery and appears in **Sort Sections**. Click **Remove first page** to take it off.

## Common problems

| Problem | What to do |
| --- | --- |
| A section does not appear | Check that it is on (in **Edit parameters** or **Sort Sections**), that there are videos for it (for example, Suggested needs videos marked as Suggested), and clear the cache. |
| The Gallery does not show at all | Another layout is on. Use **Admin Panel → Design → First Page Style** → **Gallery**. When YouPHPFlix2 is on, it wins over Gallery. |
| I see more videos than my visitors | Administrators can see more content. Test in a private window while signed out. |

## Advertisement banners

Use the [ADs editor](ADs-plugin) to configure the home page banners. In Gallery 1.1, the top banner also fits narrow screens when divided into two ads. Category pages intentionally omit this top banner.
