# AD_Server_Location plugin

AD_Server_Location lets you show an [AD Server](AD_Server-Plugin) campaign only to viewers in the countries, regions or cities you choose. The viewer's location is estimated from their IP address. The plugin is free and has no options of its own.

## What you need

- The [AD_Server](AD_Server-Plugin) plugin, with at least one working campaign.
- The [User_Location](User_location-Plugin) plugin, with its IP location tables installed (the plugin description in **Admin Panel → Plugins** shows how). It finds the viewer's country.

## Setup

1. Go to **Admin Panel → Plugins**, enable **AD_Server_Location** and click **Install tables**.
2. Open the **Advertising Manager** (**Admin Panel → Monetize → Site Advertisement with VAST Video ads**).
3. Create or edit a campaign. Below the campaign fields, choose a **Country**, then a **Region** and a **City** (or leave **All**).
4. Click **Add Location Restriction**. Repeat for each place you want.
5. Click **Save**.

## How it decides

| Campaign settings | Who sees the campaign |
| --- | --- |
| No location added | Everyone |
| Country chosen, Region **All** | Viewers in that country |
| Country and Region chosen, City **All** | Viewers in that region |
| Country, Region and City chosen | Viewers in that city |

If the viewer's country cannot be found, location rules are ignored and all campaigns can play.

## Common questions

| Problem | What to check |
| --- | --- |
| No **Country** list in the campaign form | Is AD_Server_Location enabled, and are the User_Location IP tables installed? |
| The ad plays in the wrong country | IP location is an estimate. VPNs, proxies and mobile networks can show another country. |
| No ad plays at all | First check the campaign itself: see the common questions on the [AD Server](AD_Server-Plugin) page. |

## Related advertising plugins

| Plugin | Added value |
| --- | --- |
| [AD Server](AD_Server-Plugin) | Creates the campaigns this plugin filters |
| [AD Overlay](AD_Overlay-Plugin) | Adds ad code over the player (deprecated) |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Shows video ads from an ad network |
