# AVideo — Email & Notification Guide

This guide explains **which e-mails and notifications exist in AVideo**, **when they happen**, and **where to configure them**.

---

# Important — Email Must Be Configured First

E-mails will **not work until e-mail sending is configured**. Follow [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails) and use **Test Email** before anything else.

If this step is not done, **no e-mails will be sent**, even if notifications are enabled in the plugins.

---

# Where to Configure Notifications

All of these are in **Admin Panel → Plugins**: find the plugin and click **Edit parameters**.

| Plugin | What it controls |
| --- | --- |
| CustomizeUser (free) | E-mail verification and password-recovery e-mails |
| [Notifications](Notifications-Plugin) (paid add-on) | E-mails for new videos, comments, replies, live streams and sign-ups; bell notifications for new videos/lives; OneSignal push; webhook |
| [UserNotifications](UserNotifications-Plugin) (free) | The bell icon in the top menu |

The site's own **E-mail** address (**Site Configurations → Regular Configuration**) is the sender of every e-mail and receives the admin messages.

---

# Encoder Problem Alerts

The Encoder asks your AVideo site to e-mail a video's owner when processing fails, takes too long, or waits too long to start. Accounts marked as **Admin** in the Encoder receive alerts about low disk space, a stalled queue, or many failures.

These alerts use the site's normal e-mail settings. Their limits and enable/disable settings are configured in the **Encoder**, separately from the notification plugins listed above.

See [Encoder alerts: who receives them and what to do](Encoder-Problem-Alerts) for the default limits, instructions for video owners, and administrator setup.

---

# Email Verification

Configured in **Admin Panel → Plugins → CustomizeUser → Edit parameters**.

The three most used options are also in **Admin Panel → Settings → General Settings**, panel **Users**.

AVideo can require users to **verify their e-mail after registering**.

## How it works

1. A user creates an account.
2. If `sendVerificationMailAutomatic` is on, AVideo sends a verification e-mail right away.
3. The e-mail contains a verification button.
4. When the user clicks it, the e-mail is marked as verified.

The verification link uses `objects/userVerifyEmail.php?code=...`.

AVideo sends at most one verification e-mail every **30 minutes** per user.

Users can also resend it from their account page with the **Verify e-mail** button.

---

## Verification Settings

| Option (as shown in Edit parameters) | What it does |
| --- | --- |
| `sendVerificationMailAutomatic` | Sends the verification e-mail right after sign-up |
| `unverifiedEmailsCanNOTLogin` | Users cannot sign in until the e-mail is verified (a verification e-mail is sent when they try) |
| `unverifiedEmailsCanNOTComment` | Unverified users cannot comment |
| `unverifiedEmailsCanNOTLiveStream` | Unverified users cannot live stream (on by default) |
| `onlyVerifiedEmailCanUpload` | Unverified users cannot upload videos |
| `autoDeleteUnverifiedUsersAfterDays` | Deletes accounts that never verified after the chosen number of days (default **Do not Delete**) |
| `showEmailVerifiedMark` | Shows a verified mark next to verified users (on by default) |

---

## Verification Email Text

These options control the content of the verification e-mail.

| Option | Default |
| --- | --- |
| `verificationMailTextLine1` | "Just a quick note to say a big welcome and an even bigger thank you for registering" |
| `verificationMailTextLine2` | "Cheers, %s Team." (`%s` = site title) |
| `verificationMailTextLine3` | "You are just one click away from starting your journey with %s!" |
| `verificationMailTextLine4` | "All you need to do is to verify your e-mail by clicking the link below" |
| `verificationMailButtonLabel` | "Verify" |

---

# Password Recovery Email

Configured in **Admin Panel → Plugins → CustomizeUser → Edit parameters**.

Sent when a user asks to recover a forgotten password. The e-mail contains a **Reset password** button.

| Option | What it is |
| --- | --- |
| `recoverPassSubject` | Subject (the site title is added after it) |
| `recoverPassText` | Text shown above the reset button |

---

# Notifications Plugin

The [Notifications plugin](Notifications-Plugin) (a paid add-on) handles:

- E-mail notifications
- Bell notifications inside the site (together with UserNotifications)
- Push notifications (OneSignal)
- A webhook for new videos

Its option names and placeholders are listed on the [Notifications plugin page](Notifications-Plugin). In short:

---

# New Video Published

Sent once per video, when the upload or encoding finishes (or the video is set to **Active**).

- E-mail to the owner, channel subscribers, tag subscribers and an extra address (each can be turned on or off).
- Also: bell notification, OneSignal push and the webhook.
- Placeholders: `{user}`, `{videoName}`, `{videoLink}`.

---

# New Comment on Video

Sent when a **new comment is posted on a video**: e-mail to the video owner and an optional extra address. The e-mail includes the comment text. Placeholders: `{user}`, `{videoName}`, `{videoLink}`.

---

# Reply to a Comment

Sent when someone **replies to a comment**: e-mail to the video owner, the authors of the earlier comments in the thread, and an optional extra address. Placeholders: `{user}`, `{videoName}`, `{videoLink}`.

---

# Live Stream Started

Sent when someone **starts a public live stream**, only if `notifySubscribersWhenSomeoneGoesLive` is on (off by default).

- E-mail to channel subscribers, sent in batches of 100.
- At most once every **5 minutes** per channel; reconnections do not send it again.
- Also: bell notification and OneSignal push.
- Placeholders: `{user}`, `{siteURL}`, `{siteTitle}` (the subject supports `{user}`).

---

# New User Registration (Admin Notification)

When a **new user creates an account**:

- If `notifyNewUserSignUp`, `signUpRequestUploadRights` or `signUpRequestLivestreamRights` is on, the sign-up form data is e-mailed to the site's **E-mail** address.
- If `signUpAutoResponseMessage` has text, it is sent to the new user as a welcome e-mail. Placeholders: `{user}`, `{siteURL}`, `{siteTitle}`.

---

# Message to Your Subscribers

Users who can upload open **My Subscribers** in the user menu, write a message and click **Notify Subscribers**. It goes to their channel subscribers (an admin's message goes to every subscriber of the site).

- Bold, italic, colors, alignment, links, lists, tables and images (by web address) are kept.
- E-mail programs cannot play videos, so a video added with the media button is sent as a link.
- Anything else (scripts, forms, embedded pages) is removed.

---

# Web Push Notifications (OneSignal)

Push notifications to browsers and the mobile app, sent to **everyone subscribed to your OneSignal app**. Setup steps: [Notifications plugin → OneSignal](Notifications-Plugin#onesignal).

---

# Bell Notifications (Inside the Site)

The bell icon in the top menu shows notifications to signed-in users. It needs the **UserNotifications** plugin.

| Event | Who receives it | Needs |
| --- | --- | --- |
| Like or dislike on a video | Video owner | UserNotifications |
| New comment | Video owner | UserNotifications |
| Reply to a comment | Comment author | UserNotifications |
| New channel subscriber | Channel owner | UserNotifications |
| New video published | Channel subscribers (and the owner, if the owner e-mail option is on) | UserNotifications + Notifications (`bellNotificationEnabled`) |
| Live stream started | Channel subscribers | UserNotifications + Notifications (`bellNotificationEnabled`) |

With the [YPTSocket](YPTSocket-Plugin) plugin, new notifications pop up immediately; without it they appear after a page reload.

---

# Variables Available in Messages

| Variable | Meaning | Where |
| --- | --- | --- |
| `{user}` | Name of the user who triggered the action | All texts |
| `{videoName}` | Video title | New video, comment, reply |
| `{videoLink}` | Link to the video | New video, comment, reply |
| `{siteURL}` | Site URL (live stream: the live page) | Live stream, welcome e-mail |
| `{siteTitle}` | Site title | Live stream, welcome e-mail |
