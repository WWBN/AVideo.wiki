# AD Overlay plugin

> **Deprecated.** Do not start using it on a new site. Use [ADs](ADs-plugin) for banners on the page, or [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) for video ads. Neither shows a banner over the video. Sites that already use AD Overlay can keep it.

AD Overlay shows ad code (for example a Google AdSense banner) over the video player while the video plays. The viewer can close it with the **x** button. You can also let creators use their own ad code on their videos. The plugin is free.

Compare all ad types in the [AVideo advertising overview](AVideo-Platform-Advertising).

## Before you start

- The **ADs** plugin must be enabled (AD Overlay depends on it).
- Go to **Admin Panel → Plugins**, find **AD_Overlay** and click **Install tables** once (needed for creator ads).

## Set up a site-wide overlay

1. Create a banner ad unit with your ad network. A 468 x 60 pixel banner fits most players. Google explains how in its [AdSense display-ad guide](https://support.google.com/adsense/answer/6002575?hl=en).
2. Go to **Admin Panel → Plugins**, find **AD_Overlay** and click **Edit parameters**.
3. Replace the sample code in **adText** (computers) and **mobileAdText** (phones) with your own code. You can also use your own HTML, for example an image with a link.
4. Click **Save changes**.
5. Open a video in a private window, on a computer and on a phone, to check it.

A new ad unit can stay blank for a while until the ad network starts serving it.

| Option | What it does |
| --- | --- |
| `adText` / `mobileAdText` | The code shown on computers / on phones |
| `align` | Where the overlay appears: `top-left`, `top`, `top-right`, `right`, `bottom-right`, `bottom`, `bottom-left` (default) or `left` |
| `showBackground` | Shows a dark background behind the overlay |
| `attachToControlBar` | Moves a bottom overlay up and down with the player controls |
| `allowUserAds` | Lets creators enter their own code (on by default) |
| `AdminMustApproveUserAds` | Creator code stays hidden until an admin approves it (on by default) |

## Let creators use their own ads

Users who can upload videos have an **Ad Overlay** tab in **My Account**. When `allowUserAds` is on, they paste their code there and click **Save Ad Code**. The tab shows **Ads Active** or **Ads Inactive**.

![Advertisement code field in a creator profile](https://github.com/user-attachments/assets/a09ecccf-0554-44ee-b24d-c99939e5bd3e)

When a visitor watches a video, the video owner's approved code is used. If the owner has no approved code, your site-wide code is used.

Each time a creator saves code, the site owner receives an e-mail. With `AdminMustApproveUserAds` on, the new or changed code stays inactive until you approve it.

To review a creator's code:

1. Go to **Admin Panel → Contents → Users**.
2. Click the yellow **Ad Code** button on the user's row.

![Ad Code button in the user manager](https://github.com/user-attachments/assets/b8742bf7-38a5-4d00-b531-277c4db549b5)

3. Edit the code if needed, then click **Approve Ad Code**, **Disapprove Ad Code** or **Disapprove and Delete Ad Code**.

![Advertisement approval window](https://github.com/user-attachments/assets/0cfec545-2d9c-4bcd-b660-9a23205270a4)

Ad code runs on your pages. Approve only code from creators you trust.

## Related advertising plugins

| Plugin | Use it for |
| --- | --- |
| [ADs](ADs-plugin) | Banners in fixed places on your pages |
| [AD Server](AD_Server-Plugin) | Your own videos played as video ads |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Video ads from an ad network before, during or after videos |
| [Ad Blocker Detector](AdBlockerDetector-Plugin) | Blocking visitors who use an ad blocker |

## Common questions

| Problem | What to check |
| --- | --- |
| The overlay does not appear | Is the plugin enabled, and is your code saved in `adText`/`mobileAdText`? Is an ad blocker on? Is the viewer a paying user who does not see ads? Look for errors in the browser console. |
| A creator's ad does not appear | Check that the creator's tab says **Ads Active**. If not, approve the code in **Users → Ad Code**. |
| An ad I do not know appears | The plugin comes with sample code. Replace it with your own code. |
