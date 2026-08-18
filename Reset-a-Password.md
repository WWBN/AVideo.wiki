# Resetting an AVideo password

Use the normal e-mail recovery first. Command-line recovery is for the site owner or server administrator when e-mail recovery is unavailable.

## Reset by e-mail

1. Open the AVideo sign-in page.
2. Select the forgotten-password option.
3. Enter the username or e-mail requested by the page.
4. Check the inbox and spam folder, then open the most recent recovery message.
5. Choose a new, unique password.

If no message arrives, wait a few minutes and request it only once more. Repeated requests can invalidate an older link. The administrator should then check the site's outgoing-email configuration and mail logs. See [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails).

## Reset from the server

You need shell access to the AVideo installation. The recovery script can only run from the command line.

```bash
cd /var/www/html/AVideo/install
php recoverPassword.php
```

Enter the exact username, type a strong new password, confirm it and answer whether the user's e-mail should also be marked as verified. Only answer `yes` when the address really belongs to that user.

The installation path may be different on your server. Do not put the password directly in the command: command arguments can be stored in shell history or visible to other processes. The interactive prompts are safer.

After the reset:

- sign in and confirm the account works;
- do not send the password through a public ticket or chat;
- investigate unexpected password changes as a possible security incident;
- configure outgoing e-mail so the normal recovery process works next time.

## Common questions

**Why did the recovery message not arrive?** Check the spam folder, confirm the account address, wait a few minutes, and request one new message. The administrator should test [outgoing e-mail](Setting-up-AVideo-Platform-to-send-emails) and inspect the matching mail/application error.

**Why does the newest link say it is invalid?** Recovery links can expire or be replaced by a later request. Use only the newest message and confirm that the website URL, HTTPS, and server time are correct.

**Can an administrator see the old password?** No. A secure password is not stored in readable form. Reset it through the supported workflow instead of asking the user to reveal it.

**Should I mark the e-mail as verified in the command-line script?** Only when you independently know that address belongs to the user. Password recovery and e-mail identity verification are separate decisions.

**What if an administrator account changed unexpectedly?** Treat it as a possible security incident: preserve logs, disable or isolate affected access, rotate credentials from a clean device, and follow the [security checklist](AVideo-Platform-Security-Releases).

## This is different from resetting plugins

`recoverPassword.php` changes one user's password. `resetPlugins.php` changes plugin configuration and can deactivate plugins; it does not recover a user account. See [Resetting an AVideo plugin](How-to-Reset-an-AVideo-Plugin) before using it.

The server-side plugin reset menu historically offered these choices:

| Choice | Effect | Risk |
| --- | --- | --- |
| Reset all plugin parameters | Returns saved plugin parameters to defaults | Removes configuration for payments, storage, login, ads, and other features |
| Reset only CustomizeUser parameters | Limits the reset to CustomizeUser | Still removes that plugin's custom settings |
| Reset all plugins and deactivate them | Resets parameters and disables plugins | Can immediately remove business and access features from the site |

Do not choose an option while troubleshooting a password. Back up the database and record plugin settings first.
