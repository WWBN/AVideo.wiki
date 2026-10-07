# User verification marks

AVideo can show small marks (icons) next to a user's name: one mark for a verified e-mail address and up to three marks that an administrator gives by hand. A mark is only a visual label. It does not give permissions, a subscription or administrator access.

The marks are part of the free [CustomizeUser plugin](CustomizeUser-Plugin), included with AVideo.

## The four marks

| Mark | How a user gets it | Default icon and tooltip |
| --- | --- | --- |
| E-mail verified | The user clicks the link in the verification e-mail, or an administrator turns on **E-mail Verified** for the user | Check circle, "E-mail Verified" |
| Checkmark 1 | An administrator turns it on for the user | Check, "Trustable User" |
| Checkmark 2 | An administrator turns it on for the user | Shield, "Official User" |
| Checkmark 3 | An administrator turns it on for the user | Spinning certificate, "Premium User" |

The e-mail mark only proves that the user opened a link sent to that address. It does not prove the person's name or identity.

You can give Checkmarks 1, 2 and 3 any meaning (for example "verified creator", "official account", "sponsor"). Explain on your site what each mark means, and use it the same way for every user.

The marks appear next to the user's name on video pages, live pages, channel pages and video lists.

## Change the marks

1. Go to **Admin Panel → Plugins**, find **CustomizeUser** and click **Edit parameters**.
2. Set the options below and save.

| Option | Default | What it does |
| --- | --- | --- |
| `showEmailVerifiedMark` | on | Shows the e-mail verified mark |
| `Checkmark1Enabled`, `Checkmark2Enabled`, `Checkmark3Enabled` | on | Makes each mark available. When off, the mark is hidden and cannot be given. |
| `Checkmark1HTML`, `Checkmark2HTML`, `Checkmark3HTML` | see table above | The HTML of the icon and its tooltip |

Example for a blue "Official" mark:

```html
<i class="fas fa-check-circle" style="color:blue" data-toggle="tooltip" data-placement="bottom" title="Official account"></i>
```

You can use any free [Font Awesome](https://fontawesome.com/icons) icon, or a plain symbol such as ★. Always add a `title` so visitors know what the mark means. Only administrators can edit this HTML; broken HTML can break your pages, so test after saving.

## Give a mark to a user

1. Go to **Admin Panel → Contents → Users**.
2. Edit the user.
3. Turn on **Checkmark 1**, **Checkmark 2** or **Checkmark 3** (and **E-mail Verified** if you confirmed the address yourself).
4. Save, then open one of the user's videos or the channel page to check.

Only administrators, and user groups given the **Users Admin** permission of the [Permissions plugin](Permissions-Plugin), can give marks.

## Automatic e-mail verification

For the e-mail mark to be set automatically, your site must be able to send e-mails. See [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails).

The CustomizeUser plugin also has options that block unverified users, for example `unverifiedEmailsCanNOTLogin`, `onlyVerifiedEmailCanUpload`, `unverifiedEmailsCanNOTComment` and `unverifiedEmailsCanNOTLiveStream`. These work separately from the mark.

## Problems

| Problem | What to do |
| --- | --- |
| The **Checkmark** switches are missing in the user form | Turn on `Checkmark1Enabled` (2, 3) in CustomizeUser and reload the Users page. |
| The mark does not show | Check that the mark is enabled and given to the user, then reload the page. Clear the cache if you use the [Cache plugin](Cache-Plugin). |
| I need more than three custom marks | Not available. Use [user groups and permissions](Users-Permissions) to organize users. |

If a mark means "paying member", the payment itself must be handled by a payment plugin such as [Subscription](Subscription-Plugin). The mark does not check payments.
