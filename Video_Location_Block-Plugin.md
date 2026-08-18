# Video Location Block plugin

Video Location Block limits a video to selected countries. It depends on the **User_Location** plugin to determine the viewer's country.

## Configure a video in the UI

1. Sign in as an administrator or video owner with permission to edit the video.
2. Open **Video Manager** and edit the video.
3. Open the **Geo-blocking** tab.
4. Select the countries where the video may be watched, or select **Worldwide** to remove the restriction.
5. Save the video.
6. Test with a normal user from an allowed location and, when possible, from a blocked location.

| Selection | Viewer result |
| --- | --- |
| Worldwide/no country rule | The plugin does not add a country restriction |
| One or more countries | Only viewers detected in one of those countries are allowed |
| Administrator account | Administrators bypass this availability check |

## Common questions

**Why does it have no effect?** Confirm that both Video Location Block and User_Location are enabled, then verify the country detected for the viewer.

**Is country detection exact?** No. It is based on network location and can be wrong or affected by VPNs and proxies.

**Does this replace privacy or payment rules?** No. Use video privacy, user groups, subscriptions, or pay-per-view separately. A viewer must pass every applicable rule.
