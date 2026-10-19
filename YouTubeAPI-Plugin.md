# YouTubeAPI Plugin

The YouTubeAPI plugin adds a **YouTube Videos** section to your home page. It shows YouTube search results (embeddable videos only), and the videos play on your site through the YouTube player. The plugin is free and included in AVideo.

- The section appears on the home page of the [Gallery](Gallery-Plugin) layout.
- When a visitor searches your site, the section shows YouTube results for the same words.
- Results are cached for one hour by default, to save API quota.

Google changes its Cloud Console screens over time. Use Google's current YouTube Data API documentation for the console steps.

## For public YouTube search/listing

1. Create or select a project in the [Google Cloud Console](https://console.cloud.google.com/).
2. Enable **YouTube Data API v3** for the project.
3. Create an **API key**, and restrict it to the YouTube Data API.
4. In AVideo, go to **Admin Panel → Plugins**, enable **YouTubeAPI**, and click **Edit parameters**.
5. Paste the key into `developer_key` and **Save**.
6. Open your home page. Administrators see a red **YouTubeAPI Error** box there if the key or quota is wrong.

| Option | What it does |
| --- | --- |
| `developer_key` | Your API key (required). |
| `developer_key1` … `developer_key9` | Optional extra keys. If a request fails, the next key is tried. |
| `keyword` | Search words used for the section when the visitor has not searched. |
| `maxResults` | Number of videos per page (default 12). |
| `cacheTimeout` | Seconds to keep results before asking YouTube again (default 3600). |
| `showGallerySection` | Shows or hides the section (on by default). |
| `gallerySectionTitle` | Title of the section (default "YouTube Videos"). |
| `regionCode` | Not used by the current code. |

Every request counts against your Google API quota. Extra keys do not change Google's terms.

## For uploads to YouTube

This plugin does **not** upload videos. To publish your AVideo videos on your YouTube channel, use the [SocialMediaPublisher plugin](SocialMediaPublisher-Plugin#publish-a-video-on-youtube): **My videos → Share on Social Media → YouTube**. It needs no API key on your site.

## Security and troubleshooting

- The API key is a credential. Restrict it in Google Cloud and do not post it in screenshots.
- **quotaExceeded** errors mean the daily quota of the key was used. Wait, increase `cacheTimeout`, or add another key.
- The section is empty for normal visitors but shows an error for admins: read the error text in the red box.

## Related video-import plugins

| Plugin | Added value |
| --- | --- |
| [BulkEmbed](BulkEmbed-Plugin) | Adds many YouTube videos to your site as embedded videos. |
| [PlayLists](PlayLists-Plugin) | Organizes content into playlists, programs, and series. |
| [API](API-Plugin) | Connects trusted applications to AVideo. |
