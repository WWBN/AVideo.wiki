# AD_Server_Location plugin

This companion plugin lets an administrator choose where an **AD_Server** advertisement may be displayed. It does not create advertisements by itself and requires `AD_Server`.

## Setup

1. Configure and test [AD Server](AD_Server-Plugin) first.
2. Enable `AD_Server_Location`.
3. Edit a campaign/ad and select only the locations where it should appear.
4. Test each selected page/player while signed out and with an ad blocker disabled.

Available locations depend on the active layout and plugins. A selected location does not guarantee an impression: scheduling, targeting, frequency, browser policy and ad-blocking can still prevent delivery.

## Common questions

**Why is no location option shown?** Confirm `AD_Server` is installed, enabled and compatible, then reload the ad editor.

**Why does the ad appear somewhere else?** Clear relevant cache and confirm another ad plugin, theme slot or campaign is not producing it.

**Can I use it with GoogleAds IMA?** It is specifically a companion to `AD_Server`; other ad plugins have their own placement rules.

## Related advertising plugins

| Plugin | Added value |
| --- | --- |
| [AD Server](AD_Server-Plugin) | Creates and schedules the campaigns placed by this plugin |
| [AD Overlay](AD_Overlay-Plugin) | Adds a banner or compatible advertising code over the player |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Shows video ads before, during, or after content |
