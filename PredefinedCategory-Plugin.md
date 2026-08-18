# PredefinedCategory plugin

PredefinedCategory assigns a default category, and optionally a default user group, to newly submitted videos. Defaults can apply site-wide or to a specific uploader.

## Configure it in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins → PredefinedCategory**.
3. Select **Default Category**.
4. In the site-default column, choose the category used when no user-specific default exists.
5. In the user-default column, assign a different category to selected uploaders when needed.
6. Configure a default user group only when new videos must inherit that access group.
7. Save, upload a test video as a normal user, and inspect its category/privacy.

## Site default compared with user default

| Rule | Applies to | Priority |
| --- | --- | --- |
| Site default | Uploaders without a specific assignment | Fallback |
| User default | The selected uploader | Overrides the site default for that uploader |

The uploader may still be able to change the category later, depending on normal video-edit permissions. A user-group default affects access; it is not just an organizational label.

## Common questions

**Why did the video use another category?** Check whether that uploader has a user-specific default or changed the category after upload.

**Does a category make a video private?** Not by itself. Privacy comes from video status and user-group access rules.

**Can this sell access automatically?** It can assign a user group used by another workflow, but subscriptions/pay-per-view must be configured separately.
