# Discord and Slack notification plugins

These free plugins post a message to Discord or Slack when a new video is published on your site. They send the title, link, duration and (Discord) the thumbnail. They do not upload the video file.

| Plugin | Where the message goes | What you need |
| --- | --- | --- |
| [DiscordNotify](DiscordNotify-Plugin) | One Discord channel | A Discord channel **webhook URL** |
| [SlackNotify](SlackNotify-Plugin) | One Slack channel | A Slack **incoming webhook URL** |
| [SlackBot](SlackBot-Plugin) | A direct message to each subscriber of the uploader who has a Slack account with the same e-mail | A Slack app **bot token** |

## When a message is sent

- When a direct upload finishes, when the Encoder finishes a video, or when a new embedded/linked video is added.
- The plugins **do not check the video's privacy**. A message is also sent for unlisted, private or inactive videos, and the link is posted as is. Viewers still need permission to watch the video.

## Set up

1. Create the webhook or the Slack app in Discord or Slack (see the plugin page).
2. Go to **Admin Panel → Plugins**, enable the plugin, and click **Edit parameters**.
3. Paste the webhook URL or token, then **Save**.
4. Upload a short test video and check the channel.

Webhook URLs and bot tokens work like passwords: anyone who has one can post as your integration. Do not show them in screenshots or public posts. If one leaks, delete it in Discord or Slack, create a new one and paste it in AVideo.

## Problems

| Problem | What to check |
| --- | --- |
| No message | The plugin is enabled, the URL/token is complete, and the video finished uploading or encoding. Look for errors in the AVideo log. |
| The same video is announced twice | More than one of these plugins (or two webhooks) post to the same channel. |
| The link shows "access denied" | The video is private, password-protected or paid. The message does not bypass access rules. |

## Related plugins

| Plugin | What it adds |
| --- | --- |
| [Notifications](Notifications-Plugin) | E-mail, bell, OneSignal push and a generic webhook. |
| [UserNotifications](UserNotifications-Plugin) | The notification bell inside AVideo. |
| [AutoPostOnSocialMedia](AutoPostOnSocialMedia-Plugin) | Posts video links on X (Twitter). |
