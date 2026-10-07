# Resetting an AVideo password

Users can reset their own password by e-mail. If e-mail does not work, or the administrator account is lost, the server administrator can use the command-line tools below.

## Reset by e-mail

1. Open the sign-in page.
2. Type your **user name** in the **User** field (or your e-mail, if the site signs in by e-mail).
3. Click **I forgot my password**, fill in the captcha and confirm.
4. Open the newest message in your inbox (check the spam folder) and click **Reset password**.
5. Choose a new password.

Each request creates a new link and the older links stop working; a link is valid for 24 hours. If no message arrives, ask the site administrator. For administrators: the site must be able to send e-mail ([Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails)). No e-mail is sent, although the page says "E-mail sent", when the account is inactive or has no e-mail address.

## Too many failed login attempts

After too many wrong passwords, AVideo stops checking passwords for a while and shows **"Too many failed login attempts. Try again later."**, even if the next password is right:

- 10 failed attempts for the same account from the same IP address, or
- 100 failed attempts from the same IP address for any accounts,

within 15 minutes. Wait up to 15 minutes and try again with the right password. Resetting the password does not remove the block sooner.

Many users behind one IP address (a school or office network) share the 100-attempt limit. Advanced: an administrator can raise the limits in `videos/configuration.php`, for example `$global['failedLoginMaxPerAccount'] = 20;` and `$global['failedLoginMaxPerIP'] = 300;` (back up the file first).

## Reset from the server, Advanced (server access needed)

Open a terminal on the server (SSH). These scripts only run from the command line. If AVideo is not in `/var/www/html/AVideo`, change the path.

### Change a user's password

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php recoverPassword.php
```

The script asks for:

1. the **user name** (exact);
2. the new password, then the same password again (it is visible while you type, so make sure nobody is watching);
3. whether to also mark the user's e-mail as verified: type `yes` only if you know the address belongs to that user.

It answers "Your new password was saved". It also makes the account active if it was inactive. "User (...) Not found" means the user name is wrong.

The script also accepts the user name and password as arguments, but do not use that: the password would stay in the shell history.

### Make an existing user an administrator

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php makeAdmin.php
```

Type the user name. The script answers "Your user ... is admin now" and also makes the account active.

### Create a new administrator

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php createAdminUser.php
```

Type a new user name and a password. The account gets the placeholder e-mail `username@username.com`: sign in and change it in **My Account**. If the user name already exists, the script answers "User already exists" and changes nothing.

## Common questions

**Can an administrator see a user's old password?** No. AVideo stores only a scrambled (hashed) form. Reset it instead.

**Someone changed an administrator account without permission?** Treat it as a possible break-in: see [Security and incident response](AVideo-Platform-Security-Releases).

**Is `resetPlugins.php` a password tool?** No. It erases plugin settings and can turn off every plugin. Do not use it to recover an account; see [How to reset an AVideo plugin](How-to-Reset-an-AVideo-Plugin).
