# SlackBot plugin

SlackBot sends a Slack **direct message** to the subscribers of a channel when that channel publishes a new video. The plugin is free and included in AVideo.

It works only for subscribers who have a Slack account in your workspace with **the same e-mail address** as their AVideo account, and who have notifications turned on for that channel.

Read [Discord and Slack notification plugins](Notification-Integration-Plugins) for when messages are sent and common problems.

## Set up

1. In Slack, create an app for your workspace and give its bot the permissions to post messages and to look up users by e-mail. The plugin description lists `chat:write:bot`, `bot`, `users:read` and `users:read:email`; in current Slack apps the matching bot scopes are `chat:write`, `users:read` and `users:read.email`.
2. Install the app in your workspace and copy the **Bot User OAuth token**.
3. In AVideo, go to **Admin Panel → Plugins**, enable **SlackBot**, and click **Edit parameters**.
4. Paste the token into `bot_user_oauth_access_token` and **Save**.
5. Subscribe to a test channel with a user whose e-mail exists in Slack, then publish a video on that channel.

If a subscriber's e-mail is not found in Slack, the AVideo log shows `Slack id for user email: ... could not be found`.

Keep the token private. If it leaks, regenerate it in Slack and paste the new one.
