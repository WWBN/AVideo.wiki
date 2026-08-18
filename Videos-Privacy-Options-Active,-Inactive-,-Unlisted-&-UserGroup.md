# Choosing who can see a video

AVideo has visibility statuses and optional access-control plugins. “Hidden from lists” and “protected from viewing” are different things, so test the final result with a signed-out browser and with a normal user account.

## Main statuses

| Status | Listed publicly? | Who can open it? |
| --- | --- | --- |
| **Active** | Normally yes | Anyone, unless a group/plugin adds a restriction. |
| **Active and encoding** | May be listed | The item is published but some files/qualities are still being processed. |
| **Inactive** | No | Normal viewers cannot watch it. Owners/admins may still manage it. |
| **Unlisted** | Normally no | Anyone who has the direct link, unless another restriction applies. |
| **Unlisted but searchable** | Search only | Users can find it through search and open it, unless restricted. |

An unlisted link is not a secret after it has been forwarded, logged or posted. Use a password, user group or other access plugin when the content must be protected.

![Add a password to an unlisted video](https://user-images.githubusercontent.com/18009293/99549342-4daec800-2998-11eb-8023-0e95f2e33262.png)

## Restrict by user group

Assign one or more permitted user groups to the video. A normal viewer must sign in and belong to an allowed group. Administrators may bypass ordinary checks, so do not test only with an admin account.

See [Create non-public videos and use groups](Create-non-public-videos-and-deal-with-user-groups) and [User permissions](Users-Permissions).

## Password and paid access

- For a per-video password, see [Protect a video with a password](Protect-Video-with-a-Password).
- For recorded-video payment, see [PayPerView](PayPerView-Plugin).
- For live-event payment, see [PayPerView Live](PayPerView-Live-Plugin).

Payment, password and group restrictions can interact. Test a new user, an authorized user, an unauthorized user and an expired purchase before publishing.

## Hiding items from galleries

Gallery and layout settings control which statuses appear on home/category pages and in sitemaps. Hiding a card does not prevent direct playback. Configure access rules first, then configure listings.

![Hide restricted videos with the Gallery plugin](https://user-images.githubusercontent.com/52116577/102792046-964f0c00-43b0-11eb-8511-ff902d32314c.png)

![Hide restricted videos with CustomizeAdvanced](https://user-images.githubusercontent.com/52116577/102792247-eb8b1d80-43b0-11eb-865c-8c3435773316.png)

## Troubleshooting access

An operator with command-line access can run AVideo's diagnostic:

```bash
cd /var/www/html/AVideo/install
php canWatchVideo.php
```

Enter the numeric user and video IDs. The script checks both ordinary playback and playback-with-ads and explains the decision. Run it as a diagnostic only; it does not change permissions.

A successful diagnostic looks similar to this (the exact reason depends on your plugins):

```text
Can User ID 2 watch Video ID 920?
Yes
Reason: User is allowed to watch the video
```

If the answer is **No**, use the reported reason as the starting point. Do not change several privacy plugins at once.

Common causes of an unexpected denial are inactive video/owner, missing login, wrong group, expired payment/subscription, password protection or another plugin. If everyone can watch unexpectedly, verify that you did not merely hide the video from a gallery.

## Common questions

**Is Unlisted private?** No. Anyone who receives the direct link can normally open it. Add a password, user-group rule, payment rule, or another access product when the link alone is not enough.

**Why can I watch as administrator when the customer cannot?** Administrators and owners may bypass ordinary rules. Test with a normal account that has the same groups, purchase, and subscription state as the customer.

**Can a video require both login and payment?** Yes, depending on the enabled access plugins. Test every intended state, including a new user, valid purchase, expired access, and logged-out visitor.

**Can I hide a video from the home page but still share its link?** Yes. Listing/layout controls can hide the card while an Active/Unlisted direct page remains available. Remember that hiding is not protection.

**Which plugins can add access or sales options?** Start with [Protect Video with a Password](Protect-Video-with-a-Password), [PayPerView](PayPerView-Plugin), [PayPerView Live](PayPerView-Live-Plugin), [SecureVideosDirectory](SecureVideosDirectory-Plugin), and the [Permissions Plugin](Permissions-Plugin).
