# YouTubeAPI Plugin

The YouTubeAPI plugin can use the YouTube Data API to list YouTube content and, in configurations that expose OAuth settings, authorize uploads to a YouTube account.

Google changes its Cloud Console screens and OAuth requirements over time. Use Google's current YouTube Data API documentation for the console steps; do not follow old instructions that say to choose an OAuth application type named “Other.”

## For public YouTube search/listing

1. Create or select a Google Cloud project.
2. Enable **YouTube Data API v3**.
3. Create an API key.
4. Restrict the key to the YouTube Data API and to the server/application usage supported by Google.
5. Add the key to the plugin's `developer_key` field.
6. Save and test the gallery/search feature.

The plugin supports multiple developer-key fields so another key may be tried when a configured key reaches a quota/error condition. Multiple keys do not remove Google's terms or quota rules.

## For uploads to YouTube

Upload requires OAuth client authorization, not only an API key. If your plugin version exposes `client_id` and `client_secret`, the authorized redirect URI used by AVideo is:

```text
https://YOUR-AVIDEO-SITE/plugin/YouTubeAPI/redirect.json.php
```

It must exactly match the HTTPS site URL and the redirect URI registered in Google Cloud. If the OAuth fields are not present in your plugin settings, do not add credentials directly to PHP files; confirm that your installed plugin version supports the upload workflow.

## Security and troubleshooting

- API keys and OAuth client secrets are credentials; never post them in logs or screenshots.
- A quota error is different from an authentication or redirect-URI error.
- The Google account used for authorization must have access to the intended YouTube channel.
- Review Google's consent-screen and application-verification requirements for your audience.
- Revoking access in Google stops future authorized API actions but does not delete videos already uploaded.

## Related video-import plugins

| Plugin | Added value |
| --- | --- |
| [BulkEmbed](BulkEmbed-Plugin) | Adds many authorized YouTube references as embedded items. |
| [PlayLists](PlayLists-Plugin) | Organizes imported content into playlists, programs, and series. |
| [API](API-Plugin) | Connects trusted applications to AVideo. |
