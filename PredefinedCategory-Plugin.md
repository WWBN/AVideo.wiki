# PredefinedCategory plugin

The PredefinedCategory plugin chooses the category of new videos automatically (uploaded, encoded or embedded), and can also place every new video in one or more user groups.

The plugin is free and included with AVideo.

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **PredefinedCategory** and turn on its switch.
3. Click the **Default Category** button on the plugin row. All settings below are in that window and are saved as soon as you click them.

## Default category

Choose a site default or give a specific uploader a different default.

- **Site Default Category**: the category given to new videos.
- **Default Category per User**: type a name in **Search User** and select a result to enable the category list. Pick the category for that user. Clearing the search disables the list again. Choose **Use Site Default Category** to remove the user's own default.

| Rule | Applies to |
| --- | --- |
| Category per user | New videos of that user (the user must be allowed to upload) |
| Site default category | New videos of everyone else |

The default is used only when the new video has no category chosen. If the uploader picks a category (for example in the Encoder), that choice is kept. The uploader can also change the category later when editing the video.

## UserGroup predefinition

Under **Site Default User Group**, tick one or more [user groups](Create-non-public-videos-and-deal-with-user-groups). From then on, every new video is added to those groups, which means only members of those groups can watch it. Leave all boxes unticked to keep new videos public.

This rule applies to every new video on the site; it cannot be set per user. To make a video public again, edit it and remove the user groups.

Use this, for example, to make all new content available only to logged-in members or subscribers. See [Making content available only for logged users](Making-Content-Available-Only-for-Logged-Users-in-AVideo).

## Problems

| Problem | What to do |
| --- | --- |
| A new video got another category | The uploader chose a category, or that user has a per-user default. |
| New videos are not visible to visitors | A **Site Default User Group** is ticked. Untick it, and remove the groups from those videos. |
| The per-user category is ignored | The user must be allowed to upload videos. |
