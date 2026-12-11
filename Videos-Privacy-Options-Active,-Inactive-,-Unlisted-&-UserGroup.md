# Choosing who can see a video

For illustrated examples of free groups, strict membership, PPV rentals and subscriptions, use the [visual access and payment guide](Video-Access-and-Payment-Guide).

Open **My videos → Edit → Privacy** to find publication status, password and visibility controls together. Administrators also find **Playback access rules → Configure playback access** on this tab. Main video changes use **Save changes**; the separate mandatory-rule window uses **Save rule**. Follow [the current editor walkthrough](Editing-Videos#who-can-watch-use-privacy) to see the controls in context.

Three things decide who can see a video: its **Video Status**, its **user groups**, and optional plugins (password, payment, geo-blocking). "Hidden from lists" and "protected from viewing" are different things, so always test with a signed-out browser and with a normal user account, not only as administrator.

## Video Status

Set it when you edit the video (**My videos**, or **Admin Panel → Contents → Videos**), field **Video Status**:

| Status | Shown in lists and search? | Who can open it |
| --- | --- | --- |
| **Active** | Yes | Everyone, unless a group or plugin restricts it |
| **Unlisted** | No | Anyone with the link, subject to the other access rules |
| **Unlisted but Searchable** | Only in search results | Anyone with the link/search result, subject to the other access rules |
| **Inactive** | No | Administrators only |
| **Draft** | No | Not published yet |
| **Unpublished** (administrators and Videos Moderators only) | No | Waiting for moderation; only administrators and [Videos Moderators](Permissions-Plugin) can publish it |

Other statuses are set automatically, for example **Active and Encoding**, **Scheduled Release Date** (the video has a future publish date) or **Encoding Error**. See [Video statuses](Video-Statuses).

If **Video moderation** (`enableVideoModeration`) is on in the [CustomizeAdvanced](CustomizeAdvanced-Plugin) plugin, every new video starts as **Unpublished**.

An unlisted link is not a secret once it has been forwarded or posted. Add a password, a user group or a payment rule when the content must be protected.

### Preview a status change

1. Open **My videos**, edit the video and select **Privacy**.
2. Choose the intended **Video Status**. For example, **Unlisted** is useful when sharing a direct link without listing the video publicly.
3. Review the remaining access rules and select **Save** to apply the change.

![Privacy tab with Video Status set to Unlisted and an empty Password Protected field](images/visual-guides/video-privacy.png)

This short browser recording previews **Active**, **Draft** and **Unlisted**. It does not save the selections:

![Animated walkthrough previewing the video status choices in the Privacy tab](images/visual-guides/choose-video-status.webp)

[Download the MP4 walkthrough](images/visual-guides/choose-video-status.mp4) and open it in your video player for playback controls. The cropped view focuses on status and password; user-group and payment controls remain separate settings below it.

## Restrict by user group

In the video form, turn off **Public Media** and choose the groups under **Groups that can see this video**. Ordinary group matching accepts at least one video/category group; payment plugins can also grant access. To always require one of your selected groups, configure [mandatory playback access rules](Playback-Access-Rules). Administrators keep their existing access.

![Privacy tab with payment, Public Media and groups controls in context](images/access-guides/video-privacy-overview.png)

See [Private videos with user groups](Create-non-public-videos-and-deal-with-user-groups) and [Making content available only for signed-in users](Making-Content-Available-Only-for-Logged-Users-in-AVideo).

## Password, payment and country

- Per-video password: [Protect a video with a password](Protect-Video-with-a-Password).
- Payment: [PayPerView](PayPerView-Plugin), [PayPerView Live](PayPerView-Live-Plugin), [Subscription](Subscription-Plugin).
- Countries: [Video Location Block](Video_Location_Block-Plugin).

A mandatory playback rule is checked before payment/ordinary visibility grants. Passing it does not remove passwords or other restrictions. Ordinary groups and plugin grants are not all independent requirements that must each pass. Test a signed-out visitor, a new user, a user with access and, for payments, an expired purchase.

## Hiding items from galleries

Hiding a video from the home page does not stop people who have its link. Set the access rules first, then the listings. For example, the Gallery plugin option `hidePrivateVideos` hides group-restricted videos that the viewer cannot watch from lists such as the home page and channel pages.

![Hide restricted videos with the Gallery plugin](https://user-images.githubusercontent.com/52116577/102792046-964f0c00-43b0-11eb-8511-ff902d32314c.png)

![Listing option example](https://user-images.githubusercontent.com/52116577/102792247-eb8b1d80-43b0-11eb-865c-8c3435773316.png)

## Troubleshooting access

**Advanced (server access needed).** AVideo has a command that explains why a user can or cannot watch a video. It only reads; it changes nothing. Open a terminal on the server (SSH) and run:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php canWatchVideo.php
```

Type the user ID and the video ID when asked. The answer looks like this:

```text
Can User ID 2 watch Video ID 920?
Yes
Reason: User is in the required user group id 3

ADs: Can User ID 2 watch Video ID 920?
Yes
Reason: canWatchVideoWithAds: User is allowed to watch the video
```

The first answer covers status, owner and user groups; the second ("ADs") also counts plugins that allow watching with ads. The password of a video is not checked by this command.

Common reasons for **No**: "Video is inactive", "Video owner is inactive", "User is not logged in", "User is not in any required user groups", or a reason given by a payment plugin.

## Common questions

**Is Unlisted private?** No. Anyone with the link can open it.

**Why can I watch as administrator when the customer cannot?** Administrators can watch everything. Test with a normal account that has the same groups and purchases as the customer.

**A user was added to a group but still cannot watch.** Access can take up to 10 minutes to change, or the user can sign out and in again.

**Can I hide a video from the home page but still share its link?** Yes: use **Unlisted**.
