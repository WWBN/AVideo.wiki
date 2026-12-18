# CustomizeUser plugin

CustomizeUser holds most options about user accounts: sign-up and sign-in, e-mail verification, what users may do with their videos, channel pages and donations. It is free, included in AVideo and always on.

Options: **Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters**. Options without a label are shown by their name, as in the tables below. The **Edit** button on the plugin row opens three extra tabs: **Categories Has Users Groups**, **Users Extra Info** and **Users Affiliations**.

Test changes with a normal account in another browser while you stay signed in as administrator: some options can stop users, or you, from signing in.

## Sign-up and sign-in

| Option | Default | What it does |
| --- | --- | --- |
| `disableNativeSignUp` | off | Removes the sign-up form |
| `disableNativeSignIn` | off | Removes the normal sign-in form (only social/LDAP logins remain). See [Social and external login plugins](Social-Login-Plugins) first. |
| `userMustBeLoggedIn` | off | Visitors who are not signed in see only a sign-in form. See [Making content available only for logged users](Making-Content-Available-Only-for-Logged-Users-in-AVideo) for its limits. |
| `userDefaultUserGroup` | Default | User group given to every new account (sign-up, social or LDAP login, or created by an administrator). After choosing it, create a test account and check that it got the right group. |
| `forceLoginToBeTheEmail` | off | Users sign in with their e-mail address |
| `emailMustBeUnique` | off | Two accounts cannot use the same e-mail |
| `requestCaptchaAfterLoginsAttempts` | 0 (never) | Asks for a captcha after this many sign-in attempts in a session |
| `afterLoginGoToMyChannel`, `afterLoginGoToURL`, `afterLogoffGoToURL`, `afterSignUpGoToURL` | off / empty | Where users go after signing in, signing out or signing up |
| `messageToAppearBelowLoginBox`, `messageToAppearAboveSignUpBox` | empty | Your own text on the sign-in and sign-up pages |
| **On Sign Up Subscribe To Channels Ids** | `[]` | User IDs of channels every new user follows, for example `[1,5]` |

## E-mail verification

| Option | Default | What it does |
| --- | --- | --- |
| `sendVerificationMailAutomatic` | off | Sends the verification e-mail right after sign-up |
| `unverifiedEmailsCanNOTLogin` | off | Unverified users cannot sign in (administrators can) |
| `onlyVerifiedEmailCanUpload` | off | Unverified users cannot upload |
| `unverifiedEmailsCanNOTComment` | off | Unverified users cannot comment |
| `unverifiedEmailsCanNOTLiveStream` | **on** | Unverified users cannot live stream, administrators included |
| `autoDeleteUnverifiedUsersAfterDays` | Do not Delete | **Dangerous.** Once a day (needs the [Scheduler](Scheduler-Plugin) cron), deletes **every** account whose e-mail is not verified and that is older than this, administrators included. If you never used e-mail verification, that can be most of your users. |
| `verificationMailTextLine1` ... `Line4`, `verificationMailButtonLabel`, `recoverPassSubject`, `recoverPassText` | English text | Texts of the verification and password-recovery e-mails |

More: [User permissions](Users-Permissions).

## Videos

| Option | Default | What it does |
| --- | --- | --- |
| `userCanProtectVideosWithPassword` | on | Shows the **Password Protected** field when editing a video. Keep it on if any video has a password; see [Protect a video with a password](Protect-Video-with-a-Password). |
| `nonAdminCannotDownload` | off | Only administrators can download videos |
| `nonAdminCannotDeleteVideo` | off | Only administrators can delete videos |
| `userCanAllowFilesDownload`, `userCanAllowFilesShare` | off | Users can allow download or sharing of their own videos ([Enable video download](Enable-Video-Download)) |
| `userCanChangeVideoOwner` | off | Users can change the **Media Owner** of their videos |
| `usersCanCreateNewCategories` | off | Users can create categories |
| `userCanNotChangeCategory`, `userCanNotChangeUserGroup` | off | Users cannot change the category or the user groups of their videos |
| **Auto save new videos on category selected User Groups** | off | New videos get the user groups chosen for their category (plugin **Edit** → tab **Categories Has Users Groups**) |
| **Enable Resolutions by User Group** | off | See [Resolutions by user group](Resolutions-by-User-Group) |
| **Hide Video Group Tags** | off | Hides the user group icons on videos |

## Profile and channel

| Option | Default | What it does |
| --- | --- | --- |
| **Do NOT identify user by Name / Email / Username** | off | See [User identification](User-Identification) |
| **Enable user affiliation** | off | See [User affiliates and companies](User-Affiliates-and-Companies) |
| **Enable user extra info** | off | Extra profile fields, defined in plugin **Edit** → tab **Users Extra Info** |
| `userCanChangeUsername` | on | Users can change their username |
| `showChannelHomeTab`, `showChannelVideosTab`, `showChannelLiveTab`, ... | on | Tabs shown on channel pages |
| `MyChannelLabel` | My Channel | Name of the "My Channel" menu item |
| **Enable** *social network* (one option per network) | on | Users can add that social network link to their channel |
| `Checkmark1Enabled` ... `Checkmark3HTML` | on | Verification marks; see [CheckMarks](CheckMarks) |
| `allowDonationLink`, `allowWalletDirectTransferDonation` | off | Donation buttons; see [YPTWallet: donation from wallet](YPTWallet-Usage#donation-from-wallet) |
| `donationLinkWhoCanUse` (**Who can use the Donation Link**) | All Users | With **Selected user groups**, only admins and members of user groups with the permission **Can use Donation Link** ([Permissions plugin](Permissions-Plugin)) can set a donation link and show its button |
| `donationButtonLabel`, `donationWalletButtonLabel`, `defaultDonationMessage` | Donation / Donate from your wallet / Thank you for your great content! | Texts of the donation buttons and the default donation message |
| `UsersCanCustomizeWalletDirectTransferDonation` | off | Lets creators set suggested wallet amounts, labels, thank-you messages and icons in **My Account → Donations Options**. Viewers confirm the amount separately. |
| `disableCaptchaOnWalletDirectTransferDonation` | off | Removes the captcha from wallet donations |

## Locked out after changing an option

If an option (for example `disableNativeSignIn`) stops you from signing in, an administrator with server access can return **all** CustomizeUser options to their defaults. Other plugins are not changed.

**Advanced (server access needed).** Back up the database first ([How to make a backup](How-to-make-a-backup)). Open a terminal on the server (SSH) and run:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php resetPlugins.php
```

At "Choose an option:", type `2` (**Reset CustomizeUser Plugin Parameters only**) and press Enter. Do not choose `1` or `3`: they reset, or turn off, every plugin. The script also empties the cache folder. Then sign in and set your CustomizeUser options again. See also [How to reset an AVideo plugin](How-to-Reset-an-AVideo-Plugin) and [Reset a password](Reset-a-Password).

Related: [SignUpAgreement](SignUpAgreement-Plugin) (terms on the sign-up form), [LoginControl](LoginControl-Plugin) (sign-in security), [Permissions](Permissions-Plugin) (staff permissions).
