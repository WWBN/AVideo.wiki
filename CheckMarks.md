# User verification marks

AVideo can show one e-mail-verification mark and up to three administrator-assigned marks next to a username. A mark is a visual label; by itself it does not grant permissions, a subscription or administrator access.

## What a checkmark is

A checkmark is a small icon and tooltip shown near a user's name on supported channel, video, or account views. It helps visitors understand a label that the site owner has defined.

Depending on the active layout, marks can appear on video pages, comments, channel pages, search results, and user/account lists. Test every location used by your site because a theme must support displaying the mark there.

| A mark can communicate... | A mark does **not** automatically... |
| --- | --- |
| The e-mail address completed verification | Prove a person's legal identity |
| Your staff reviewed a creator/account | Give that creator administrator permission |
| The account belongs to an official organization | Add the user to a protected group |
| The user has a premium/partner label | Charge for or renew a subscription |

If a mark means “Premium,” the payment/subscription system must still independently decide whether access is active.

## Available marks

| Mark | How it is assigned | Typical meaning |
| --- | --- | --- |
| E-mail verified | Set after successful e-mail verification, or manually by an administrator | The e-mail address was verified. It does not prove the person's identity. |
| Checkmark 1 | Assigned manually by an administrator | For example, identity reviewed. |
| Checkmark 2 | Assigned manually by an administrator | For example, official organization. |
| Checkmark 3 | Assigned manually by an administrator | For example, premium or partner account. |

Your site should publish what each custom mark means. Do not describe an account as “identity verified” if you only verified its e-mail address.

### E-mail verified mark

This mark can appear after the user successfully opens the verification link sent to the registered e-mail address. It confirms control of that mailbox at that moment; it does not confirm the person's real name, company, age, or authority.

Outgoing e-mail must be configured for automatic verification. An administrator can inspect/change the e-mail-verification field, but should not mark it verified without actually confirming the address.

### Checkmark 1, 2, and 3

These three positions are controlled by an administrator and can have meanings chosen by the site owner. They can use different icons, colors, and tooltips. Define the meaning before assigning them, and use the same meaning for every user.

### Simple ways to use the three custom marks

| Mark | Example public meaning | Useful for |
| --- | --- | --- |
| Checkmark 1 | Verified creator | A person or channel reviewed by your team |
| Checkmark 2 | Premium member | A customer level that you want viewers to recognize |
| Checkmark 3 | Official account | Staff, partner, school, church, company, or other official channel |

These are examples, not fixed meanings. You can use the marks for another purpose, but keep one meaning consistent across the site.

## Configure the marks

1. Sign in as an administrator.
2. Open **Plugins → CustomizeUser → Edit parameters**.
3. Use `showEmailVerifiedMark` to control the e-mail mark.
4. Use `Checkmark1Enabled`, `Checkmark2Enabled` and `Checkmark3Enabled` to make the custom choices available.
5. Review `Checkmark1HTML`, `Checkmark2HTML` and `Checkmark3HTML`, which define how each mark looks and the tooltip shown to visitors.
6. Save, then reload the page before assigning a mark.

The HTML fields are intended for a trusted administrator. Invalid or unsafe HTML can break the page or create a security problem. A simple Font Awesome icon and a plain-language tooltip are easier for visitors to understand.

### Icon examples

| Purpose | Simple example |
| --- | --- |
| Verified | `✓` or `<i class="fas fa-check-circle" title="Verified"></i>` |
| Premium | `★` or `<i class="fas fa-star" title="Premium"></i>` |
| Official | `◆` or `<i class="fas fa-certificate" title="Official"></i>` |
| Blue account mark | `🔵` or `<i class="fas fa-check-circle" style="color:blue" title="Reviewed account"></i>` |
| Crown/VIP | `👑` with a clear tooltip explaining the VIP level |
| Diamond/supporter | `💎` with a clear tooltip explaining what the supporter mark means |

The icon class works only when the active theme loads that Font Awesome icon. Plain Unicode symbols are simpler and do not require an icon library. Add a short tooltip/title so a visitor does not need to guess what the symbol means. See the [Font Awesome icon list](https://fontawesome.com/icons) for more choices.

## Assign a custom mark

Quick path: **Admin → Users → Edit the user → Checkmark options → Save**.

1. Open **Admin → Users**.
2. Edit the intended account.
3. Find the user options for Checkmark 1, 2 and 3.
4. Select only the applicable marks and save.
5. Open one of that user's videos or channel pages to confirm the result.

Menu wording and the places where marks appear depend on the active layout and plugins. If the user option is missing, confirm that the corresponding mark is enabled in CustomizeUser and reload the User Manager.

## E-mail verification

For automatic verification, outgoing e-mail must work and the user must open the verification link. See [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails). An administrator can also inspect the **E-mail Verified** field in User Manager, but should mark it only after independently confirming the address.

Other CustomizeUser settings can require verified e-mail before login, upload, comments or live streaming. Those restrictions are separate from merely displaying the mark.

## Common questions

**Does a mark change permissions?** No. Use user permissions, groups and the relevant plugin settings for access control.

**Can a user have several marks?** Yes, when each one is enabled and assigned.

**Why is the mark not visible everywhere?** The active layout must call the mark display in that location. Confirm it on a standard video/channel page before assuming the saved value was lost.

**Can users assign their own marks?** The three custom options are administrator-controlled in the normal interface. Protect administrator accounts and do not accept unverified requests automatically.

**Can a user request a mark?** Your business can create a request and review process, but the standard mark is still assigned by an administrator. Publish the evidence required and never promise approval before review.

**Can I use a mark for something completely different?** Yes. A mark can identify a sponsor, instructor, employee, event speaker, or another category. Explain its meaning publicly and do not use a design that could mislead viewers.

**Can I create more than the e-mail mark plus three custom marks?** The normal CustomizeUser configuration provides those four positions. More marks require a separate plugin or custom development; first consider whether user groups, labels, or the [Permissions Plugin](Permissions-Plugin) solve the need more clearly.

See also [User permissions](Users-Permissions), [Permissions Plugin](Permissions-Plugin), and [CustomizeUser](Customize-Plugin).

If a mark represents a paying member, use the [Subscription plugin](Subscription-Plugin) to control payment and access; the mark remains only the visible label. See [User Identification](User-Identification) when usernames, display names, and channel IDs are being confused.
