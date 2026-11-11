# Mandatory playback access rules

Use a mandatory rule when a category must require a particular membership even if the site also offers PPV or free viewing with ads. For example: ordinary movies may be rented for 72 hours, while an After Dark category requires the After Dark membership.

This is an additional requirement. Passing it does not make a paid video free, remove a password, or remove advertisements. Administrators keep their existing access.

## See the rule in action

Follow the [Academy Members OR Academy Partners example](Video-Access-and-Payment-Guide#3-always-require-one-of-the-selected-groups) for selecting groups, free partner access, subscription offers and the saved-rule test.

![Playback access rules with the lesson name, saved rule and selector visible](images/access-guides/mandatory-rule-overview.png)

![Saved-rule test showing a partner passing and a viewer without membership blocked](images/access-guides/test-group-access.webp)

[MP4 with playback controls](images/access-guides/test-group-access.mp4) · [Blocked visitor, still image](images/access-guides/mandatory-visitor-blocked.png). This tests only the saved membership prerequisite; it does not check every payment/password/playback condition. The viewer in this recording had not subscribed yet.

## Before you start

Update the Streamer and run its database update to **30.3**. If you use **VideoHLS**, update it to **25.10 or newer**; if you use **PayPerView**, update it to **11.16 or newer**. Sites using the custom FlixHouse app also need its matching API update. These plugins have separate releases; updating only the Streamer does not update them.

An installation without a configured mandatory rule keeps its existing behavior. Existing ordinary user-group selections are not automatically converted into mandatory rules.

## Set up a category once

1. Sign in as an administrator and open **Categories**.
2. Edit the category and click **Playback access rules** beside the category's save/close buttons. Save a new category before opening its rules.
3. Under **Mandatory playback rule**, choose **Require membership in selected user groups**.
4. Select the groups that should satisfy the requirement. A viewer needs **at least one**, not all, of the selected groups.
5. Click **Save**. Check **Current effective rule** at the top after the page reloads.

The rule covers the category's videos, its subcategories, and future videos added there. You do not need to edit every video.

For After Dark, select the **After Dark** group. Also select **All-Access Annual Pass** only if that plan is supposed to include After Dark. Do not select a general **Video Rental PPV** or registered-users group: that would deliberately let those members pass the requirement.

Keep the subscription plan linked to the appropriate group. The [Subscription plugin](Subscription-Plugin) supplies membership while a subscription is valid; do not manually assign a permanent group when access is meant to expire.

## Understand the three choices

| Choice | Result |
| --- | --- |
| **Inherit from category or parent category** | Use the nearest configured parent rule. A video starts with its own category. If there is no inherited rule, existing access rules apply. |
| **Require membership in selected user groups** | Require at least one selected group before considering existing payment/visibility permissions. Saving without a group is refused. |
| **Explicit exception: no mandatory group restriction** | Stop inheritance here. Existing visibility, payment and password restrictions still apply; this does not make the content public or free. |

Only administrators can save these rules, including video exceptions. Ordinary uploaders cannot remove a category requirement.

## Configure or inspect one video

Edit the saved video, then click **Playback access rules** at the bottom. The summary identifies the category or video that supplies the effective rule. Leave **Inherit** selected for normal maintenance. Choose a different requirement or an explicit exception only when the content should follow a different rule.

In **Test the saved mandatory rule for user ID**, enter a normal user's ID and click **Test**. Enter **0** to test a visitor. This tests the group prerequisite only; it does not purchase access or bypass the remaining checks. Unsaved changes are not included.

## Verify the result

- A visitor and a user who rented an unrelated movie must not receive the restricted player's source.
- A current member of an allowed group must pass the prerequisite. Verify their normal payment/password requirements and playback too.
- A user whose membership expired must be blocked unless another allowed membership remains. Check that no permanent manual group is still assigned.
- Ordinary PPV movies outside the restricted category must keep working. Their ad-free benefits are still decided by the existing PPV/ad settings.
- An unauthorized user must not be offered a normal PPV checkout for a restricted video. Already received provider payments must be reconciled with the wallet/checkout record, not charged again.
- An unauthorized user must see the **Unlock this content** page with only the plans that give an allowed group, on a phone and on a computer.

Restricted titles are left out of the public RSS, MRSS, Roku and Vizio feeds for everyone, including administrators. Playlist listings used by apps still show a restricted title and its images, but not its video or audio files, to someone who does not pass the rule.

The follow-up review also checks original media fields inside playlists, episodes, favorites and watch-later lists, as well as information previews, autoplay and gallery download links. Install the reviewed follow-up changes together with the initial feature; the initial commits alone do not include all these checks.

For protected HLS, the updated VideoHLS plugin checks the requirement before issuing tokens and before serving keys from its cache. A token for another video does not satisfy the rule. The token is added by the website player. Players without the site's login cookie never receive it: mobile/TV apps, Chromecast and AirPlay. Those players cannot open encrypted HLS videos that have a mandatory rule, even for members. Test your apps before enabling a rule on encrypted HLS videos. Also test downloading such a video as MP4: the server converts it itself, without the login cookie, so the download may fail even for members and administrators.

## What a viewer without the membership sees

When someone without an allowed group opens a restricted video, the site shows an **Unlock this content** page instead of an error. It shows the video's picture, title and description, and the offers that give access:

- Subscription plans linked to one of the selected groups.
- PayPerView plans linked to one of the selected groups.

A plan is listed only if buying it lets that person play the video: it must add an allowed group and satisfy the video's other access restrictions. Those restrictions can be satisfied by the video's user groups, access the viewer already owns, or a PPV plan that includes the title. A membership that does not unlock a paid-only title is not offered. Renting just that video is not offered, because a rental does not add the required group. Each button opens the plan's normal checkout. The plan marked **Most popular** in the Subscription plugin is highlighted. Visitors who are not signed in also see a **Sign In** button.

If no plan gives the required group, the page explains that the title is only for members of an authorized group. Link a Subscription or PPV plan to that group if you want to sell access.

Before selling access, test the plan as an ordinary viewer. If **Only for paid users** is enabled without any video/category user groups, adding membership alone may not grant access. The unlock page leaves out such plans; review the video's groups and the titles included in each PPV plan when configuring offers.

Moving a video into a restricted category can leave its old source in cached Roku/Vizio output until that cache expires. Custom plugin feeds need their own review. These delivery and cache limitations must be resolved or accepted before enabling rules on a production catalog.

These application rules are not DRM. Unencrypted files served directly by a web server/CDN, previously downloaded files and third-party media delivery need the appropriate storage/file protection. Review [video file protection](Moving-videos-directory-and-securing-files-from-direct-access-to-the-video-source-file) and test the actual delivery configuration.

See the [technical reference](Technical-Playback-Access) for storage, integration points and regression tests.
