AVideo has four kinds of ads. Each kind is a plugin that you turn on in **Admin Panel → Plugins**.

| Kind of ad | Where it shows | Plugin |
| --- | --- | --- |
| Banners: AdSense (or similar) code, or your own images | Fixed places on the pages, such as the top of the page or beside the video | [ADs](ADs-plugin) (free) |
| Overlay: ad code or your own HTML | Over the video while it plays | [AD_Overlay](AD_Overlay-Plugin) (free, deprecated) |
| Video ads from an ad network (VAST/VMAP tags) | Before, during or after videos, and before lives | [GoogleAds_IMA](GoogleAds_IMA---Videos-Ads-on-your-page) (paid add-on from the [AVideo plugin marketplace](https://streamphp.com/marketplace/)) |
| Your own videos used as ads | Before, during or after videos, and before lives | [AD_Server](AD_Server-Plugin) (free) |

Helper plugins:

| Plugin | What it does |
| --- | --- |
| [AD_Server_Location](AD_Server_Location-Plugin) | Shows an AD_Server campaign only to viewers in the countries, regions or cities you choose. |
| [AdBlockerDetector](AdBlockerDetector-Plugin) | Hides the site from viewers who use an ad blocker until they turn it off. |
| [AdsForJesus](AdsForJesus-Plugin) | Plays free Christian video ads. You do not earn money from them. |

# The AdSense or Similar

An ad network such as Google AdSense gives you a piece of code for each ad unit. Paste that code in the [ADs plugin](ADs-plugin), one code per position.

If the network gives you a script that must go inside the page `<head>`, paste it in **Admin Panel → Settings → Site Settings**, tab **Script Code**, field **Head Code**, and save.

# ADs plugin

Shows banners in fixed positions on your pages. Each position can use ad code or your own images. Start with the [ADs beginner guide and three narrated walkthroughs](ADs-plugin): add your first image and link, divide a desktop banner between two sponsors, and check code/previews/mobile positions.

# AD_Overlay Plugin

**Deprecated: do not use it on a new site.** Shows ad code over the video while it plays. You can let creators use their own code. See [AD_Overlay plugin](AD_Overlay-Plugin).

# Google IMA plugin

Plays video ads from any VAST/VMAP ad server (not only Google) before, during or after your videos. See [GoogleAds_IMA](GoogleAds_IMA---Videos-Ads-on-your-page).

# Ad Server Plugin

Turns videos from your own library into video ads, with campaigns, limits and reports. You can also share its VMAP/VAST link to show your ads in other players. See [AD_Server plugin](AD_Server-Plugin).

GoogleAds_IMA and AD_Server can be enabled together: AD_Server then stops placing its own ads, and GoogleAds_IMA adds the active AD_Server campaigns to its list of ad tags.

## Who does not see ads

- Search engine bots.
- Viewers who paid:
  - a [PayPerView](PayPerView-Plugin) buyer, on the video they bought (PayPerView option `doNotShowAdsForPaidUsers`);
  - a [Subscription](Subscription-Plugin) member, on the videos of their plan's user groups;
  - a viewer whose active plan removes site-wide ads, when `doNotShowAdsForPaidUsers` is on in the ADs or GoogleAds_IMA plugin.
- Videos and channels where an admin turned on **Do NOT Show Video Ads on this video** or **Do NOT Show Video Ads on this channel** in the video edit form (needs the CustomizeAdvanced plugin).

## See the ad results

AD_Server and GoogleAds_IMA ad events (started, completed, skipped, clicked...) are shown in the [Video Ad Events Report](Video-Ad-Events-Report).
