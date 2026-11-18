# User permissions: upload, live stream and comments

This page explains who can upload videos, make live streams and comment, and where to change it. Settings are in three places:

- **Site settings**: **Admin Panel → Settings → Site Settings** (also the left menu **Site Configurations**).
- **CustomizeUser plugin**: **Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters**.
- **Each user**: left menu **Users** (or **Admin Panel → Contents → Users**) → edit the user.

![Site settings](https://user-images.githubusercontent.com/18009293/88409707-b5b71e00-cdab-11ea-8031-1feeca53db06.png)

![CustomizeUser options](https://user-images.githubusercontent.com/18009293/88409809-d7180a00-cdab-11ea-8454-dc84548d4d8f.png)

![Editing a user](https://user-images.githubusercontent.com/18009293/88410253-8228c380-cdac-11ea-824b-057621834301.png)

## Upload videos

| You want | Do this |
| --- | --- |
| Every signed-in user can upload | Site settings → **Authenticated users can upload videos** = **Yes**. The **Can Upload Videos** box of each user is then ignored. |
| Only chosen users can upload | Set **Authenticated users can upload videos** = **No**, then tick **Can Upload Videos** when you edit each chosen user. |
| A whole user group can upload | Give the group the **Upload Videos** permission ([Permissions plugin](Permissions-Plugin)). If a [Subscription](Subscription-Plugin) plan adds paying users to that group, upload rights follow the subscription. |
| Limit disk space per user and sell more | [DiskUploadQuota](DiskUploadQuota-plugin) (paid add-on) |

## Live stream

| You want | Do this |
| --- | --- |
| New users can stream | CustomizeUser → turn on `newUsersCanStream`. It only affects accounts created after you turn it on. |
| Only chosen users can stream | Leave `newUsersCanStream` off, then tick **Can Stream Videos** when you edit each chosen user. |
| A whole user group can stream | Give the group the **Live Stream** permission ([Permissions plugin](Permissions-Plugin)). |

![Can Stream Videos in the user form](https://user-images.githubusercontent.com/18009293/88410636-067b4680-cdad-11ea-9798-3693ae7286f8.png)

## Comments

Site settings → **Authenticated users can comment videos** = **Yes** lets every signed-in user comment. There is no per-user comment permission. To let staff edit or delete any comment, give their group the **Comments Admin** permission.

## Require a verified e-mail

CustomizeUser options:

| Option | Default | Effect |
| --- | --- | --- |
| `onlyVerifiedEmailCanUpload` | off | Users must verify their e-mail before uploading |
| `unverifiedEmailsCanNOTComment` | off | Users must verify their e-mail before commenting |
| `unverifiedEmailsCanNOTLiveStream` | **on** | Users must verify their e-mail before streaming (administrators too) |
| `unverifiedEmailsCanNOTLogin` | off | Users cannot sign in until they verify their e-mail (administrators are not blocked) |
| `sendVerificationMailAutomatic` | off | Sends the verification e-mail right after sign-up |

An administrator can mark an e-mail as verified by ticking **E-mail Verified** when editing the user. Sending verification e-mails needs working e-mail: [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails).

## Let users create categories

Turn on `usersCanCreateNewCategories` in **CustomizeUser**. Every user who can upload then gets a **Categories** item in the left menu and can create categories and edit their own. Administrators can edit all of them. If a new category does not show up at once, clear the cache (left menu → **Clear Cache Directory**).

## Problems

### I am signed in as admin but there is no Admin Menu

The **Admin Menu** section of the left menu (☰) appears only for administrators.

1. Check the account: another administrator opens **Users**, edits it and ticks **is Admin**. With server access, see [Make an existing user an administrator](Reset-a-Password#make-an-existing-user-an-administrator) or [Create a new administrator](Reset-a-Password#create-a-new-administrator), then sign out and in again.
2. Sites opened with `http://` (no HTTPS) lost the admin session on versions older than April 2026: [update AVideo](How-to-Update-your-AVideo-Platform), clear the browser cookies for the site and sign in again.
3. Users with only some admin tasks see **Extra Permissions** instead; that comes from the [Permissions plugin](Permissions-Plugin).

### Other problems

| Problem | What to check |
| --- | --- |
| A user with **Can Stream Videos** cannot go live | The user's e-mail is not verified and `unverifiedEmailsCanNOTLiveStream` is on. Tick **E-mail Verified** on the user, or turn the option off. |
| Unticking **Can Upload Videos** does not stop a user from uploading | **Authenticated users can upload videos** is **Yes**, or one of the user's groups has the **Upload Videos** permission. |
| A change does not apply at once | The user may need to sign out and in again. |
