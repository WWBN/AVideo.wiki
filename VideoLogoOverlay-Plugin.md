# VideoLogoOverlay plugin

VideoLogoOverlay is a free plugin that shows a logo on top of the video while it plays. The logo can link to a page of your choice.

## Set it up

1. Open the left menu → **Plugins**, find **VideoLogoOverlay** and turn it on.
2. **Important:** by default the plugin shows the **channel owner's photo** (linking to their channel), not your logo. To show your own logo, click **Edit parameters**, untick `useUserChannelImageAsLogo` and click **Save changes**.
3. On the plugin row, click **Edit Logo**.
4. Click **Upload a logo** and choose your image, then set **Position** (Center, Top, Bottom, Top Left, Bottom Left, Top Right, Bottom Right), **URL** (the page opened when someone clicks the logo) and **Opacity**. At 0% the logo is invisible. At 100% it is fully opaque.
5. Click **Save** and reload a video page.

## Common problems

| Problem | What to do |
| --- | --- |
| The channel's photo shows instead of my logo | Untick `useUserChannelImageAsLogo` (step 2). |
| There is no logo | Upload and save an image, then check that **Opacity** is above 0%. The player skips the overlay when no channel image or saved logo is available. |
| The old logo still shows | Reload the video page after saving. Current code changes the logo's image URL when the file changes. If the page itself is cached, clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. |
| No logo shows at all after saving in **Edit Logo** | Older versions saved the position wrongly and the logo ended up hidden below the video. Install the AVideo fix for issue #10697 and reload the video page; it also recognizes positions saved by the old editor, without saving again. |

The logo is only a picture over the video. It does not stop anyone from copying or recording the video.

See also: [Player utility plugins](Player-Utility-Plugins) · [AD Overlay](AD_Overlay-Plugin)
