The **GoogleAds_IMA** plugin plays video ads before, during and after your videos, and before lives. It uses the Google IMA SDK, but it is **not limited to Google**: it works with any ad server that gives you a VAST or VMAP ad tag (a URL).

GoogleAds_IMA is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). See all ad types in the [advertising overview](AVideo-Platform-Advertising).

## Configuration and Usage

1. Get a video ad tag (VAST or VMAP URL) from your ad network. With Google, follow their approval process; see [Google's help](https://support.google.com/adsense/answer/1705823). Any other VAST ad server also works.
2. Go to **Admin Panel → Plugins**, find **GoogleAds_IMA** and click **Edit parameters**.
3. Paste your tag in **AD Tag URL** (`adTagUrl`). Also fill **AD Tag URL For Kids** (`adTagUrlForKids`), used for videos marked "made for kids".
4. Choose when ads play (see below) and click **Save changes**.
5. Open a video in a private window, without an ad blocker, to check.

The plugin comes with a sample Google test tag (it contains `adtest=on`). Use it to check that ads play on your site, then replace it with your own tag. Real tags must not contain `adtest=on`.

You can put more than one tag in a field: separate them with a semicolon (`;`). All of them are added to each ad break, in order, so a second tag can fill the break when the first returns no ad.

```plaintext
https://company1.example/vast.xml;https://company2.example/vast.xml
```

## Configuration Parameters

| Label (option) | What it does | Default |
| --- | --- | --- |
| **AD Tag URL** (`adTagUrl`) | Your main ad tag(s) | Google test tag |
| **AD Tag URL For Kids** (`adTagUrlForKids`) | Tag(s) used for videos marked "made for kids" | Google test tag |
| **Pre AD Tag** (`preAdTagUrl`) | A tag played first in every ad break | empty |
| **Do not show ads for paid users** (`doNotShowAdsForPaidUsers`) | Users with an active [Subscription](Subscription-Plugin) plan see no ads | on |
| **Disable VAST Proxy** (`disableVastProxy`) | When unchecked, tags from other domains are loaded through your server (helps when the browser blocks the ad server) | on |
| **Show AD on Start** (`start`) | Ad before the video | on |
| **Show AD on 25% / 50% / 75% of the video** (`mid25Percent`, `mid50Percent`, `mid75Percent`) | Ads in the middle of the video | on |
| **Show AD at the end of the video** (`end`) | Ad after the video | on |
| **Show AD in a specific time** (`timeIntervalInSeconds`) | Extra ad times in seconds, see below | `0,600,-1` |
| **Users can set their own video Ads VAST URL** (`usersCanSetTheirOwnVideoAdsVASTURL`) | Lets creators use their own tag, see below | off |

### Show ad in a specific time

**Show AD in a specific time** adds ad times, in seconds, separated by commas. These times are added to the positions you checked (start, 25%, 50%, 75%, end). If you want only these times, uncheck the percentage positions.

Special values: `0` = before the video (pre-roll), `-1` = after the video (post-roll).

| You type | Ads play |
| --- | --- |
| `60` | Every 60 seconds (at 60, 120, 180...) |
| `0,60` | Before the video, then every 60 seconds |
| `0,600,-1` (default) | Before the video, every 600 seconds, and after the video |
| `-1,60` | Every 60 seconds and after the video |
| `10,60,130,190` | Only at 10, 60, 130 and 190 seconds (no repeat) |

The rules:

- **One number**: ads repeat every that many seconds.
- **Two or three numbers**: `0` and `-1` work as above. The last number that is not `-1` is the repeat interval (put it last). Other numbers are single ad times.
- **Four or more numbers**: ads play only at those exact seconds and do not repeat. Do not use `-1` in this case.

On **lives**, only these rules apply (the percentage positions are ignored), and a pre-roll is always added. If you previously disabled **Pre Roll Live Stream**, review your ad policy before upgrading. That switch no longer applies to live streams or LiveLinks. Paid-user exemptions still apply.

### Different ad tags

You can create up to 10 extra tags (**Tag 1** to **Tag 10**) to use different ads in different places, for example a mobile app, a TV app or a partner site. Each extra tag has:

| Option | What it does |
| --- | --- |
| `optionalAdTagUrlN` (for example `optionalAdTagUrl2`) | The tag(s) for Tag N |
| `optionalAdTagUrlNFallBack` | If Tag N is empty, use the main **AD Tag URL** (on by default) |
| `optionalAdTagUrlNForKids` and its fall back option | The same for "made for kids" videos |
| `timeIntervalInSeconds_N` | The ad times for Tag N, with the same rules as above (default `10,60,130`) |

To use Tag N, add `optionalAdTagUrl=N` to the address:

- On a video or embed page: `https://your-site.com/video/123?optionalAdTagUrl=2`
- For apps, through the [API plugin](API-Plugin): `https://your-site.com/plugin/API/get.json.php?APIName=vmap&videos_id=123&optionalAdTagUrl=2` (returns the VMAP with Tag 2).

Replace `your-site.com`, `123` and `2` with your site, video ID and tag number. These options are in the advanced options: check **Show Advanced Options** in the parameters window.

## User Customization

To let creators use their own ad tag on their videos:

1. Turn on **Users can set their own video Ads VAST URL**.
2. Give the permission **Can set their own video Ads VAST URL** to the creators' user group (needs the [Permissions plugin](Permissions-Plugin)). Admins always have it.
3. The creator opens **My Account**, tab **VAST ADS URL**, pastes the tag and clicks **Save**.

The creator's tag replaces your tag on that creator's videos.

## Paid User Exemption

With **Do not show ads for paid users** on, users with an active [Subscription](Subscription-Plugin) plan see no ads. [PayPerView](PayPerView-Plugin) buyers also see no ads on the videos they bought. Admins can turn ads off for one video or one channel in the video edit form (**Do NOT Show Video Ads on this video / on this channel**).

## How These Parameters Are Updated

Your tag can contain placeholders. AVideo replaces them before sending the tag to the ad server (upper or lower case both work):

| Placeholder | Replaced with |
| --- | --- |
| `{ip}` | Viewer's IP address |
| `{content_page_url}`, `{{ENCODED_URL}}` | Address of the video page |
| `{content_id}` | Video ID |
| `{video_duration}`, `{{DURATION}}` | Video length in seconds |
| `[VIDEO-TITLE-HERE]` | Video title (as in its URL) |
| `{Category}` | Video category (URL-encoded) |
| `{ChannelName}` | Channel name (URL-encoded) |
| `{cb}`, `[ADS-TRACKING-ID]`, `{{CACHEBUSTER}}` | Current time number (cache buster) |
| `{device_id}` | Viewer's device ID |
| `[DEVICE-USER-AGENT]` | Viewer's browser user agent (URL-encoded) |
| `{os}` | Viewer's operating system |
| `{Country}` | Viewer's country (needs the [User_Location](User_location-Plugin) plugin) |
| `{width}`, `[CONTENT-DISPLAY-WIDTH]`, `{{WIDTH}}` | `1024` (fixed value) |
| `{height}`, `[CONTENT-DISPLAY-HEIGHT]`, `{{HEIGHT}}` | `720` (fixed value) |
| `[LIMIT-TRACKING]` | `0` (fixed value) |
| `{lat}`, `{lon}`, `{u_paln}`, `{ifa}`, `{ifa_type}` | The value of the same parameter sent by an app (empty on the website) |
| `{adunit}` | `preroll`, `midroll` or `postroll` |
| `{timeOffset}` | Time of the ad break |
| `{ivid}` | A unique ID for each ad break |

## Ad Performance Reports

Go to **Admin Panel → Plugins**, find **GoogleAds_IMA** and click **Advertising Reports**. It shows the ad events (started, quartiles, completed, skipped, clicked...) recorded by the player. The report belongs to the AD_Server plugin: enable **AD_Server** and click its **Install tables** button, even if you do not use its campaigns. See the [Video Ad Events Report](Video-Ad-Events-Report).

## Troubleshooting

### No ad appears

| What you see | What to check next |
| --- | --- |
| The sample test tag works, but your tag does not | Ask your ad provider: is the tag approved, are there ads for this country and device (no "no-fill")? |
| No tag works | Is the plugin enabled? Is an ad blocker on? Is the viewer a paid user? Is a percentage position or time checked? Look at errors in the browser console. Try unchecking **Disable VAST Proxy**. |
| Ads appear for one account but not another | The other account may be a paid user (Subscription or PayPerView). |
| Ads on videos but not on lives | Live streams and LiveLinks use the same IMA setup. Check your ad tag and the paid-user exemption. |
| Ads work on phones but not on a computer | Usually an ad blocker or browser privacy setting on the computer. Test in a private window without extensions. |
| Ads stopped after an update | Update AVideo and **every** plugin (download paid plugins again from the marketplace). An outdated plugin can break the player's JavaScript; look for errors in the browser console. |
| A video or channel never shows ads | Check **Do NOT Show Video Ads on this video / on this channel** in the video edit form. |

Use a normal test account to test. Do not disable payment plugins on a live site to test ads.

### Where do I put the AD Server link?

Nowhere. When [AD Server](AD_Server-Plugin) and GoogleAds_IMA are both enabled, GoogleAds_IMA adds the active AD Server campaigns to its ad tags automatically, after the tags in **AD Tag URL**. Remove the sample test tag from **AD Tag URL** if you want only your campaigns.

### Multiple ad tags

Separate several tags with `;`. They are tried in the order you wrote them. A second tag can raise the chance of getting an ad, but no tag can guarantee an ad for every viewer. If a tag fails, send your ad provider the time, page and device, and the error from the browser console.
