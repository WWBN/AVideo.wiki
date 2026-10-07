# SocialMediaPublisher plugin — under development

SocialMediaPublisher uploads a copy of an AVideo video to a user's own social network account. The plugin is free and included in AVideo, but its code is tagged **under development**: do not rely on it for important channels yet.

Networks in the current code: **YouTube**, **Facebook**, **Instagram** and **LinkedIn**.

Account authorization and uploads go through an external service, `restream.ypt.me` (its Terms of Use and Privacy Policy links are shown on the authorization screen).

## If you evaluate it

1. Go to **Admin Panel → Plugins**, enable **SocialMediaPublisher** and click **Install tables** if shown.
2. Open **My videos**, find a video and click **Share on Social Media**.
3. Click the network button and authorize your account. Use a test account first.
4. Publish the test video and check title, privacy and the result on the network.
5. Instagram posts are confirmed by a background task that runs every minute, so the [Scheduler plugin](Scheduler-Plugin) and its cron job must be working. You get a message when the video is published.

Administrators can review connected accounts, user preferences and publishing logs with the **Edit** button on the plugin row.

## Common questions

**Why is a network missing?** Only the four networks above are in the current code.

**Why does AVideo say success but the post is not there?** The network may still be processing the upload. Check the publishing log (**Edit** on the plugin row).

**Does the video keep its AVideo privacy?** No. A copy is created on the other network under that network's rules.

## Related publishing plugins

| Plugin | Added value |
| --- | --- |
| [AutoPostOnSocialMedia](AutoPostOnSocialMedia-Plugin) | Posts video links on X (Twitter). |
| [BitLy](BitLy-Plugin) | Creates short links for videos. |
| [API](API-Plugin) | Connects external applications to AVideo. |
