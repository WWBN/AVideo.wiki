# BitLy plugin

The BitLy plugin creates a short [Bitly](https://bitly.com/) link for each video. The plugin is free and included in AVideo.

- The short link appears in the video's **Share** menu, in a field called **Bit.Ly**, with a copy button.
- The [AutoPostOnSocialMedia](AutoPostOnSocialMedia-Plugin) plugin uses it when posting on X.
- The link is created the first time the video page is shown, then saved with the video and reused.

## Setup

1. In your Bitly account, create an **access token** (the plugin description links to the Bitly API settings page).
2. In AVideo, go to **Admin Panel → Plugins**, enable **BitLy**, and click **Edit parameters**.
3. Paste the token into `AccessToken` and **Save**.
4. Open a public video, click **Share**, and test the **Bit.Ly** link while signed out.

The access token is a password for your Bitly account. If it leaks, delete it in Bitly and create a new one.

## Common questions

**Why is there no Bit.Ly field?** The token is missing or wrong, or Bitly refused the request (for example, your plan's link limit was reached).

**Does the short link bypass video privacy?** No. It only redirects to the normal video page, where AVideo's access rules still apply.

**Can I change or delete a short link?** Do that in your Bitly account. AVideo keeps using the link it saved for that video.

## Related promotion plugins

| Plugin | Added value |
| --- | --- |
| [AutoPostOnSocialMedia](AutoPostOnSocialMedia-Plugin) | Posts video links on X (Twitter). |
| [TopMenu](TopMenu-Plugin) | Places important campaigns and pages in the main navigation. |
| [PromoteVideos](PromoteVideos-Plugin) | Gives selected content more visibility on the AVideo site. |
