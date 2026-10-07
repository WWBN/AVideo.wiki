# DiscordNotify plugin

DiscordNotify posts a message in a Discord channel when a new video is published. The message shows the uploader's name, the video title, link, duration and thumbnail. The plugin is free and included in AVideo.

Read [Discord and Slack notification plugins](Notification-Integration-Plugins) for when messages are sent and common problems.

## Set up

1. In Discord, open the channel settings and create a **webhook** (Integrations → Webhooks). Copy its URL.
2. In AVideo, go to **Admin Panel → Plugins**, enable **DiscordNotify**, and click **Edit parameters**.
3. Fill in:

| Option | What to enter |
| --- | --- |
| `webhook_url` | The Discord webhook URL (required). |
| `bot_username` | Name shown as the sender, also used as footer text. Optional. |
| `avatar_url` | Image URL for the sender's picture. Optional. |
| `footer_image` | Small image URL shown in the message footer. Optional. |

4. **Save** and upload a short test video.

The webhook URL is a secret. If it leaks, delete the webhook in Discord and create a new one.
