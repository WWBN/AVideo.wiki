# VimeoAPI plugin

VimeoAPI copies your AVideo videos to your Vimeo account. The plugin is free and included in AVideo.

- Only **self-hosted MP4** videos can be sent. The highest-resolution MP4 file on your server is uploaded. Embedded videos and HLS-only videos cannot be sent.
- The title and description are copied. Privacy on Vimeo: a video with a password gets the same password; a video restricted to user groups becomes private ("nobody"); every other video, including unlisted ones, becomes public on Vimeo.
- Each video is uploaded only once. AVideo remembers the Vimeo link.

## Setup

1. Create an app at [developer.vimeo.com/apps](https://developer.vimeo.com/apps/).
2. Generate an **authenticated** access token for your account with the **Private** and **Upload** scopes (as the plugin description says).
3. In AVideo, go to **Admin Panel → Plugins**, enable **VimeoAPI**, click **Install tables** if shown, then **Edit parameters**.
4. Fill in `client_id`, `client_secret` and `access_token`, and **Save**.
5. Leave `automaticallyUploadToVimeo` off for now.
6. Open **My videos**, find a short MP4 video and click **Upload** (tooltip "Upload to Vimeo"). Wait for the message with the Vimeo link.
7. If it works, you can turn on `automaticallyUploadToVimeo` to send every new video when it finishes uploading or encoding.

To send all existing videos, click **Upload All Videos** on the VimeoAPI row in **Admin Panel → Plugins** (administrators only). Large libraries take a long time and use your Vimeo upload quota.

Keep the client secret and token private. Revoking the token in Vimeo stops new uploads but does not delete videos already copied.

## Common questions

**Why does the upload fail with "Video MP4 File was not found"?** The video has no MP4 file on this server (for example, it is HLS-only, embedded, or stored elsewhere).

**The Upload button gives a server error.** The current upload scripts load a file from the [MP4ThumbsAndGif plugin](MP4ThumbsAndGif-Plugin) (a paid add-on). If that plugin is not installed, the upload stops with a PHP error. Check the AVideo log.

**Why does it finish in AVideo but not play on Vimeo yet?** Vimeo processes the video after the upload. Wait and check in your Vimeo account.

**Does deleting in AVideo delete the Vimeo copy?** No. Delete it in Vimeo.

## Related integration plugins

| Plugin | Added value |
| --- | --- |
| [API](API-Plugin) | Connects AVideo to trusted applications. |
| [SocialMediaPublisher](SocialMediaPublisher-Plugin) | Uploads copies to YouTube, Facebook, Instagram or LinkedIn (under development). |
| [BitLy](BitLy-Plugin) | Creates short links for shared video pages. |
