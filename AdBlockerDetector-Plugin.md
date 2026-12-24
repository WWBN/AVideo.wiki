# AdBlockerDetector plugin

AdBlockerDetector checks whether the visitor's browser blocks ads. If it does, the page content is removed and the visitor sees a full page that says **We see you're using an ad blocker** with a **Refresh Page** button. The visitor must turn off the ad blocker and refresh to use the site. The plugin is free.

## Before enabling

- It blocks the **whole site** (every page), not only the videos. There is no "polite message only" mode.
- It has no options and no exceptions: paying users, logged-in users and admins are blocked too while their ad blocker is on.
- Detection can make mistakes. Some privacy tools and browser protections are detected as ad blockers. Some ad blockers are not detected.

## Turn it on

1. Go to **Admin Panel → Plugins**.
2. Find **AdBlockerDetector** and enable it.
3. Open your site in a private window with an ad blocker turned on. You should see the blocking page.
4. Turn the ad blocker off and click **Refresh Page**. The site should open normally.
5. Also test on a phone.

To stop blocking visitors, disable the plugin.

## Common questions

| Problem | What to check |
| --- | --- |
| A visitor without an ad blocker is blocked | A privacy extension, antivirus or browser protection may block the detection files. Ask the visitor to allow your site in those tools. |
| I am locked out of my own site | Turn off your ad blocker for your site, or disable the plugin from another browser. |
| An ad blocker is not detected | Detection is not perfect and ad blockers change often. |

## Related advertising plugins

| Plugin | Added value |
| --- | --- |
| [AD Server](AD_Server-Plugin) | Run your own video ad campaigns |
| [AD Overlay](AD_Overlay-Plugin) | Show ad code over videos (deprecated) |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Add video ads from an ad network |
