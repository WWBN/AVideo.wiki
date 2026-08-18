# AD Overlay plugin

AD Overlay displays an image or compatible advertising code over the video player. The administrator can configure a site-wide overlay and may allow eligible creators to configure their own.

First review the [AVideo advertising overview](AVideo-Platform-Advertising) to compare all available ad products.

## Available overlay sources

| Option | What it does |
| --- | --- |
| Site-wide overlay | The site owner controls one advertising position across the platform |
| Sponsor image | A simple way to sell a visible banner without an advertising network |
| AdSense or compatible code | Use an existing advertising account and reporting system |
| Creator ads | Give uploaders another earning benefit while the administrator keeps approval control |

## Set up a site-wide overlay

1. Open **Plugins**, choose **AD Overlay**, and open its settings.
2. Create the banner or advertising code with your provider. A 468 x 60 pixel banner is a practical starting size for smaller screens.
3. Paste the code into **adText**.
4. Save, then open a video while signed out to test it.
5. Test on both a phone and a computer before selling the position.

Google explains how to create a fixed-size display unit in its [AdSense display-ad guide](https://support.google.com/adsense/answer/6002575?hl=en). The previous guide warned that a newly created network advertisement could take up to 24 hours to appear. Use that as planning guidance and check the provider's current status/policy if it remains blank.

## Let creators use their own ads

Enable **allowUserAds** when uploaders should be able to enter their own advertising code. Enable **AdminMustApproveUserAds** when an administrator must review that code before visitors see it.

| Setting | Result |
| --- | --- |
| `allowUserAds` off | Only the site-wide advertisement is used |
| `allowUserAds` on | Eligible uploaders can enter their own code |
| `AdminMustApproveUserAds` on | New or changed creator code stays hidden until approved |

In the user manager, the yellow **Ad Code** button opens the creator's submitted code.

![Ad Code button in the user manager](https://github.com/user-attachments/assets/b8742bf7-38a5-4d00-b531-277c4db549b5)

The administrator can edit, approve, or reject the code.

![Advertisement approval window](https://github.com/user-attachments/assets/0cfec545-2d9c-4bcd-b660-9a23205270a4)

Creators with upload permission find the advertisement box in their profile.

![Advertisement code field in a creator profile](https://github.com/user-attachments/assets/a09ecccf-0554-44ee-b24d-c99939e5bd3e)

Changing approved code requires a new approval when **AdminMustApproveUserAds** is enabled. Test the complete creator-and-administrator process with a normal account.

## Related advertising plugins

| Plugin | Use it for |
| --- | --- |
| [AD Server](AD_Server-Plugin) | Sell and schedule your own video advertising campaigns |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Show video advertisements before, during, or after content |
| [Ad Blocker Detector](AdBlockerDetector-Plugin) | Respond when a viewer blocks advertising |
| [Customize User](CustomizeUser-Plugin) | Control creator permissions and account options |

## Common questions

**Why is the overlay missing?** Check plugin status, ad content, schedule/permission, player size, ad blocker, and browser console.

**Does it work in an iframe?** Test the embed route separately; iframe size, plugin parameters, and outside-page policy can change what is shown.

**Can creators paste any JavaScript?** Grant that permission only to trusted creators. Advertising code can affect privacy, security, and page behavior.
