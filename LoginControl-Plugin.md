# LoginControl plugin

LoginControl adds sign-in security features: a login history, e-mail confirmation of new devices (e-mail 2FA), [PGP two-factor login](PGP-2FA-Login) and single-device login. It is free and included in AVideo.

## Turn it on

1. Go to **Admin Panel → Plugins**, find **LoginControl** and turn it on. If the row shows a red **Install tables** button, click it.
2. Click **Edit parameters** and choose the features below. Change one at a time and test with a normal account while you stay signed in as administrator in another browser.

| Setting | Default | What it does |
| --- | --- | --- |
| **Allow login from a single device only** (`singleDeviceLogin`) | off | When a user signs in on a new device or browser, the user's other sessions are signed out and see which device, IP and location caused it. Administrators are not affected. With the [YPTSocket](YPTSocket-Plugin) plugin on, this happens at once; without it, on the next page the other session opens. |
| **Enable e-mail 2FA** (`enable2FA`) | off | Adds the switch **Enable 2FA Login** to each user's **My Account** page. Users who turn it on must confirm every new device or browser by clicking a link sent to their e-mail. |
| `textFor2FASubject`, `textFor2FABody` | English text | Subject and text of that e-mail. You can use `{user}`, `{siteName}`, `{userIP}`, `{userAgent}` and `{confirmationLink}`. |
| **Enable PGP 2FA** (`enablePGP2FA`) | off | See [PGP two-factor login](PGP-2FA-Login). |

## E-mail 2FA: what the user sees

1. The user signs in on a new device and gets the message "Please check your email for 2FA confirmation".
2. The user opens the e-mail and clicks the link. The site shows "Your device is confirmed".
3. The user signs in again. That device is not asked again.

E-mail 2FA needs working e-mail ([Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails)). If the e-mail cannot be sent, the sign-in is refused with "2FA is required but the confirmation email could not be sent, please contact the site administrator".

## Login history

- Each user: **My Account** → tab **Login History** (date, IP, device and type of each sign-in).
- Administrator: **Admin Panel → Plugins** → **LoginControl** row → **Edit** → tab **Users Login History**.

## Problems

| Problem | What to do |
| --- | --- |
| The 2FA e-mail never arrives | Fix the site's e-mail settings. Until then, the user can turn off **Enable 2FA Login** from a device already confirmed, or the administrator can turn off **Enable e-mail 2FA** for everyone. |
| Users are signed out all the time | **Allow login from a single device only** is on and the same account is used on two devices or browsers. |
| "Too many failed login attempts. Try again later." | See [Reset a password](Reset-a-Password). |

Related: [UserOTPLogin (authenticator app codes)](UserOTPLogin-Plugin), [CustomizeUser](CustomizeUser-Plugin), [Permissions](Permissions-Plugin).
