# VideoTags plugin

The VideoTags plugin lets you add tags (keywords) to videos, grouped by **tag types** that you create, for example **Genre**, **Topic** or **Speaker**. Each tag has its own page listing its videos, and signed-in users can subscribe to a tag.

The plugin is free and included with AVideo.

## Enable it

1. Go to **Admin Panel → Plugins** and find **VideoTags**. If the row shows **Install tables**, click it first.
2. Turn on the switch.

## Create tag types

1. On the VideoTags row in **Admin Panel → Plugins**, click **Create Tag Type**.
2. Type a **Name** (for example "Genre") and click **Save**.
3. Repeat for each type you need.

Each tag type becomes a field in the video form.

## Tag a video

1. Open **My videos** and edit a video.
2. In the field of a tag type, type a tag and press **Enter**. Add as many as you need.
3. Save the video.

![Creating and assigning video tags](https://user-images.githubusercontent.com/18009293/172649073-40c4ad5b-a60d-49c3-8b74-159bc718229f.gif)

The tags appear on the video page. Clicking a tag opens its page (`/tag/` followed by the tag number and name) with all videos that have it.

## Subscribe to a tag

On a tag, signed-in users can click **Subscribe**. Their subscribed tags then appear as rows on the [Gallery](Gallery-Plugin) home page (Gallery option `SubscribedTags`). If the paid [Notifications plugin](Notifications-Plugin) is enabled, subscribers are also notified of new videos with that tag.

In a connected app, a subscribed tag can have an empty video list when none of its videos can be listed. The subscription stays active. The tag uses a placeholder image until a video is available in its list.

![Tag subscription/discovery example](https://user-images.githubusercontent.com/18009293/220410657-5e2ed78d-e8c7-4209-9ce0-939b2094408d.png)

## Options

Open **Admin Panel → Plugins**, find **VideoTags** and click **Edit parameters**.

| Option | Default | What it does |
| --- | --- | --- |
| `onlyAdminCanCreateTags` | off | When on, only administrators can create new tags; other users can only pick existing ones |
| `maxTags` | 100 | Maximum tags per field |
| `maxChars` | 100 | Maximum length of a tag |
| `disableTagsSubscriptions` | off | Hides the **Subscribe** button |
| `showTagsOnEmbed` | on | Shows the tags over embedded videos |
| `showTagsLabels` | on | Shows the tag type name (for example "Genre:") before the tags |

![Tags shown on an embedded video](https://github.com/WWBN/AVideo/assets/18009293/79b6e444-c7b1-47be-a5c7-5b61e14185d3)

## Problems

| Problem | What to do |
| --- | --- |
| No tag field in the video form | Create at least one tag type, and check that the plugin is enabled. |
| Users cannot add new tags | `onlyAdminCanCreateTags` is on. |
| Tags missing on embedded videos | Turn on `showTagsOnEmbed`, and check that the video has tags. |

Tags do not change who can watch a video. Privacy, user groups and payments work separately. For page keywords used by search engines, see [Tags and keywords](Tags-and-Keywords).
