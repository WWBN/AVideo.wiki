# SocialMediaPublisher plugin

SocialMediaPublisher sends a copy of an AVideo video to your own account on **YouTube**, **Facebook**, **Instagram** or **LinkedIn**. The plugin is free and included in AVideo. It is still marked **under development** in the plugin list, so try it with a test account first.

Your account is connected through the `restream.ypt.me` service (its Terms of Use and Privacy Policy links are shown above the connect buttons). Your site does not need its own Google or Facebook developer keys.

## Set it up (administrator)

1. Go to **Admin Panel → Plugins**, enable **SocialMediaPublisher** and click **Install tables** if shown.
2. Make sure the [Scheduler plugin](Scheduler-Plugin) cron job works. It resumes YouTube uploads that stopped (for example after a server restart) and confirms Instagram posts.
3. YouTube uploads run in the background on your server. PHP must be allowed to start background tasks (the PHP `exec` function); most servers allow it. If it is blocked, the upload shows a message saying so.

Users can publish only videos they are allowed to edit.

## Publish a video on YouTube

1. Open **My videos**, find the video and click **Share on Social Media**.
2. Click **YouTube** and sign in to your Google account in the window that opens. Allow the access. The account then appears in the list as **Connected**.
3. Check the video details on the left: **Title**, **Description**, **Privacy** (Private, Unlisted or Public), **Tags** and **YouTube category**. Tags and category are used only on YouTube.
4. Click **Publish** next to your YouTube account.
5. Follow the upload in **Publishing history**. You can close the window: the upload continues on the server. If the [Socket plugin](YPTSocket-Plugin) is enabled you also get a message when it ends.
6. When the status is **Published on YouTube**, click **Open on YouTube**.

If the video was already published to the same account, AVideo asks before sending a second copy.

### What the status means

| Status | Meaning |
| --- | --- |
| Waiting to start / Preparing the video file | The upload is about to begin. Videos stored only in HLS format are converted to MP4 first, which can take a while. |
| Uploading to YouTube | The bar shows how much was sent. **Cancel upload** stops it; nothing is published. |
| Uploaded. YouTube is processing the video | YouTube received the file and is preparing it. This usually takes a few minutes. |
| Published on YouTube | Done. |
| The upload was interrupted | The connection or the server stopped. Click **Resume**: it continues from where it stopped. The Scheduler also retries a few times by itself. |
| Error message in red | Read the message. **Try again** appears when retrying can help, **Reconnect** when the account must be connected again. |

### What is sent to YouTube

- Title up to 100 characters, description up to 5000 characters, tags up to 500 characters in total. HTML and the `<` `>` characters are removed.
- The best MP4 of the video. Videos on remote storage (S3, B2, etc.) are downloaded to the server first.
- Embedded videos (links to other sites), audio, articles and other non-video media cannot be published.
- Your AVideo privacy is not copied: YouTube uses the **Privacy** you choose on this page.

## Common problems

| Message | What to do |
| --- | --- |
| Reconnection needed / Your YouTube authorization expired or was revoked | Click **Reconnect** and sign in again, then **Try again**. |
| This Google account does not have a YouTube channel yet | Create a channel on YouTube with that Google account, then try again. |
| The daily YouTube upload quota of this website was reached | YouTube limits how many videos can be uploaded per day through this service. Try again after midnight Pacific Time. |
| Your YouTube channel reached its daily upload limit | YouTube's own limit for your channel. Try again in 24 hours. |
| YouTube rejected the video because it is longer than your channel allows | Verify your YouTube account (YouTube Studio) to upload videos longer than 15 minutes. |
| YouTube did not accept the title (or description, tags, category) | Edit that field and click **Publish** again. |
| The video file could not be found on this server | The video is still encoding or its file is missing. Wait for the encoding to finish, or upload the video again. |
| This server cannot run background tasks | Ask the administrator to allow the PHP `exec` function. |

**Disconnect** removes the account from this site. To remove the permission completely, also remove it in your Google Account security settings (third-party connections).

## Facebook, Instagram and LinkedIn

Connect the account the same way and click **Publish**. These networks are sent right away, not in the background, so keep the window open until the message appears. Instagram posts are confirmed by the Scheduler cron job; you get a message when the video is published.

## For administrators

The **Edit** button on the plugin row (**Admin Panel → Plugins**) shows your connected accounts and the publishing logs of all users.

## Related publishing plugins

| Plugin | Added value |
| --- | --- |
| [AutoPostOnSocialMedia](AutoPostOnSocialMedia-Plugin) | Posts video links on X (Twitter). |
| [VimeoAPI](VimeoAPI-Plugin) | Uploads videos to a Vimeo account. |
| [YouTubeAPI](YouTubeAPI-Plugin) | Shows YouTube search results on your home page (does not upload). |
| [BitLy](BitLy-Plugin) | Creates short links for videos. |
