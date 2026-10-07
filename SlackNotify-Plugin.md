# SlackNotify plugin

SlackNotify posts a message in one Slack channel when a new video is published: uploader, video title, link and duration. The plugin is free and included in AVideo.

Read [Discord and Slack notification plugins](Notification-Integration-Plugins) for when messages are sent and common problems.

## Set up

1. In Slack, create an app with an **Incoming Webhook** for the channel you want, and copy the webhook URL.
2. In AVideo, go to **Admin Panel → Plugins**, enable **SlackNotify**, and click **Edit parameters**.
3. Paste the URL into `webhook_url` and **Save**.
4. Upload a short test video and check the channel.

The webhook URL is a secret. If it leaks, remove it in Slack and create a new one.

To send a private message to each subscriber instead, use [SlackBot](SlackBot-Plugin).
