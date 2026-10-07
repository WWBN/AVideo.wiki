# BulkEmbed plugin

The BulkEmbed plugin searches YouTube and adds many YouTube videos to your site at once, as embedded videos. The videos are not downloaded: they still play from YouTube, so YouTube controls their availability, ads and embedding rules.

The plugin is free and included with AVideo. It needs your own YouTube Data API v3 key (from Google, free of charge within Google's usage limits).

## Get a YouTube API key

1. Open the [Google Cloud Credentials page](https://console.cloud.google.com/apis/credentials) and select or create a project.
2. Open the [YouTube Data API v3 page](https://console.cloud.google.com/apis/library/youtube.googleapis.com) and click **Enable**.
3. Back in **APIs & Services → Credentials**, click **Create credentials → API key** and copy the key.
4. Recommended: restrict the key to **YouTube Data API v3**. Never publish the key.

## Set up the plugin

1. Go to **Admin Panel → Plugins**, find **BulkEmbed** and turn on its switch.
2. Click **Edit parameters** and paste your key in `API_KEY`. Save.

| Option | Default | What it does |
| --- | --- | --- |
| `API_KEY` | empty | Your YouTube Data API v3 key. Bulk Embed does not work without it. |
| `onlyAdminCanBulkEmbed` | on | Only administrators can use Bulk Embed. |
| `useOriginalYoutubeDate` | on | Imported videos keep their original YouTube publish date. |

To let other users use it, turn off `onlyAdminCanBulkEmbed`, then give their user group the **Can Bulk Embed** permission in **Admin Panel → Contents → Users Groups** (this needs the [Permissions plugin](Permissions-Plugin)).

## Import videos

1. Open the upload menu at the top of the site (tooltip **Submit your videos**) and click **Bulk Embed**.
   Administrators can also use the **Search** button on the BulkEmbed row in **Admin Panel → Plugins**.
2. Type search words and search. Results show up to 50 videos per page, only videos whose owners allow embedding.
3. Tick the videos you want and click **Embed Selected**, or click **Embed All**.
   Videos already on your site show an **Already embedded** button instead of a checkbox.

The imported videos are published right away, with the YouTube title, description, duration and thumbnail.

## Problems

| Problem | What to do |
| --- | --- |
| The search box is disabled | `API_KEY` is empty or invalid. Paste your own key. |
| **Bulk Embed** is missing from the upload menu | Only administrators see it while `onlyAdminCanBulkEmbed` is on. Otherwise give the user group the **Can Bulk Embed** permission. |
| Some videos do not play | The video may be private, removed, blocked in the viewer's country, or the owner may have disabled embedding on YouTube. |
| Searches stop working during the day | Your Google API daily quota may be used up. Check the quota in Google Cloud. |

Bulk Embed does not copy videos to your server. To host your own copies (only for videos you have the right to copy), see [Import a full playlist from YouTube](Import-a-Full-playlist-from-Youtube).
