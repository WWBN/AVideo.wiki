# Gallery plugin

Gallery is a free plugin that turns the home page into a YouTube-style page made of rows (sections): a big featured video, Suggested, Trending, Date added, Most watched, Shorts, playlists, categories and more.

## Browsing the gallery

- Choose **Now Playing** or **Featured** above the videos. Use the arrow beside these buttons to collapse the highlights. Choose **Play** to open the current player and use **Esc** or the close button to return.
- Open **Display options** (the sliders on a phone). Choose **Comfortable** for large previews or **Compact** for more videos. The phone's compact layout places details beside the thumbnail.
- **Relative time** is the default. **Date** shows the calendar date. **Date and time** uses the site's configured format. **Site default** follows the human timing switch in CustomizeAdvanced. These choices appear when the site shows video dates.
- Use the arrow beside a section to collapse or reopen it. **View all** opens the full list or expands a personal selection.
- The home page shows repeated videos by default. To hide videos you can already see above, open **Display options** and clear **Show repeated videos**. Gallery keeps your previous choice when you return in the same browser.
- If every video in a section appears above, the section keeps its title and controls. Choose **Show repeated videos** beside the message to open just that section, then **Hide repeated videos** to close it. This choice lasts for the current page and leaves your display preference unchanged.
- When repeats are hidden, the visible featured video counts as shown. Collapsing a section makes its videos available below. Automatic rotation leaves the rows in place. Choosing a featured video with the arrows or dots updates them. **Continue watching** always keeps unfinished videos available.
- Open the three dots beside a title for available actions, including **Download** when allowed. If the site displays actions directly, the original download control stays available. With a keyboard, press **Enter** on the three dots, move with the arrow keys and press **Esc** to close.

Display preferences are saved in the current browser. Playback progress belongs to the signed-in account.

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
| Combined highlights | `combineHighlights` | Shows a switch between the player and featured carousel. Turn this off to show them separately. |
| Continue watching | `ContinueWatching` | Signed-in viewers can resume videos with more than five seconds remaining. The section disappears when there are no suitable videos. |
| For you | `ForYou` | Recent videos from channels or categories in the viewer's recent history. Only appears when there are matches. |
| Suggested | `Suggested` | Videos you marked as **Suggested** (star) in **My videos**. |
| Trending | `Trending` | Videos with the most views in the last days. See [How trending works](How-trending-works). |
| Date added | `DateAdded` | Newest videos. |
| Most watched | `MostWatched` | Videos with the most views. |
| Most popular | `MostPopular` | Videos with the most likes. |
| Sort by name | `SortByName` | Videos in alphabetical order. Off by default. |
| Shorts | `Shorts` | Short videos. Needs the [Shorts](Shorts-Plugin) plugin. Searches show only matching shorts. |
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

## Browse channels and categories

Open **Channels** to search for a creator. Select the name or avatar to visit the channel, or open a video directly. Open **Categories** and type part of a category name to narrow the list. Clear the search box to show all available categories again. The number on each cover shows the category count.

## How Continue watching and For you choose videos

Both rows appear only for signed-in viewers, and only on the home page. They are not shown in search results, category pages, listing pages such as **Date added**, page 2 and later, channel pages, or the mobile app. Each viewer sees only their own rows.

**Where the history comes from.** Each time a signed-in viewer watches a video, AVideo saves where they stopped. The rows read the account's last 100 of these records. From them, AVideo keeps the 24 most recent videos that were actually played and that the viewer can still watch.

**Continue watching** lists those videos when more than five seconds are left, most recent first. A video watched to the end does not appear. The [Netflix layout](YouPHPFlix2-Plugin#continue-watching) has its own switch for this same history.

**For you** suggests new videos from the categories and channels in that history:

1. AVideo takes the 36 newest videos the viewer is allowed to see (unlisted videos are not included).
2. It skips every video found in the viewer's last 100 records, even one opened for only a moment.
3. Each remaining video gets one point for every history video in the same category and one point for every history video from the same channel.
4. Videos with no points are left out. The others are sorted by points; with equal points, the newest comes first.

The row first shows `ForYouRowCount` videos (two on a phone, four on a tablet). **View all** shows up to 12 videos, or `ForYouRowCount` if it is larger. Clearing **Show repeated videos** in **Display options** also filters this row.

Nothing new is saved for recommendations: the row is worked out again from the viewing history. Change its title with `ForYouCustomTitle` and its position in **Sort Sections**, or turn it off with `ForYou`.

| Question | Answer |
| --- | --- |
| Why is **For you** missing? | The viewer is not signed in, has not played any videos yet, or none of the 36 newest videos shares a category or channel with their history. It also disappears when they have already opened all the matches. |
| Why does it suggest only one channel? | The viewer's recent history is mostly from that channel or its categories. Watching other videos changes the suggestions. |
| Can other people see my rows? | No. They are built for each account and never shared or sent to the app. |

## Listing and category pages

Section links such as **Date added** (`/recently-added`) and the category links (`/cat/...`) open full pages with the same cards. A listing page has **Go Back** and buttons for the other sections that are turned on in **Sort Sections**. A category page shows its name, the number of videos and the category description at the top. Edit the description in **Admin Panel → Contents → Categories**.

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
