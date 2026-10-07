# UserOTPLogin plugin

UserOTPLogin adds a second sign-in step: after the password, users type a 6-digit code from an authenticator app on their phone (time-based one-time password, TOTP). It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Turn it on (administrator)

1. Go to **Admin Panel → Plugins**, find **UserOTPLogin** and turn it on. If the row shows a red **Install tables** button, click it.
2. There are no parameters to set.

From then on, every signed-in user, administrators included, is sent to the page **One-Time Password (OTP) Setup** until they either set up OTP or click **Skip OTP Setup**. Set up your own administrator account first.

## Set up OTP (each user)

1. Install an authenticator app on your phone, for example [Google Authenticator](https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2) ([iPhone](https://apps.apple.com/us/app/google-authenticator/id388497605)), [Microsoft Authenticator](https://www.microsoft.com/en-us/security/mobile-authenticator-app), [FreeOTP](https://freeotp.github.io/) or another TOTP app.
2. In the app, add a new account and scan the QR code shown by AVideo. If you cannot scan it, type the key shown below the QR code.
3. Type the 6-digit code from the app and click **Validate**. OTP is now active for your account.

If you click **Skip OTP Setup**, your account does not use OTP. You can set it up later in **My Account** → tab **One-Time Password**.

![Manage One-Time Password settings](https://github.com/user-attachments/assets/1f69b7e6-7557-4187-a096-b75a2f19f2a0)

## Signing in

After the password, the page **One-Time Password (OTP) Verification** asks for the current code from the app. The browser is then remembered, so the code is asked again on a new device or browser, or after **Invalidate OTP Sessions on This Device**.

## Manage OTP

In **My Account** → tab **One-Time Password**:

| Button | What it does |
| --- | --- |
| **Reset OTP Key** | Creates a new secret key. Codes from the old app entry stop working; scan the new QR code. |
| **Invalidate OTP Sessions on This Device** | Signs you out on this device; you need the password and a code again. |
| **Skip OTP Setup** | Stops using OTP for your account. |

## Lost phone

- **Normal user:** an administrator goes to **Admin Panel → Plugins** → **UserOTPLogin** row → **Edit** → tab **User Otp**, and deletes the row of that user (column **Users Id**). On the next sign-in the user sees the setup page again and scans a new QR code.
- **The only administrator, Advanced (server access needed):** back up the database first ([How to make a backup](How-to-make-a-backup)). Then open a terminal on the server (SSH) and run the command below. Replace `your_database_name` with the value of `$mysqlDatabase` in `/var/www/html/AVideo/videos/configuration.php`, and `1` with your user ID:

  ```bash
  sudo mysql your_database_name -e "DELETE FROM user_otp WHERE users_id = 1;"
  ```

  If your MySQL `root` user has a password, use `mysql -u root -p your_database_name -e "..."` instead. On the next sign-in you will see the setup page again.

## Problems

| Problem | What to do |
| --- | --- |
| Every code is rejected | The phone's time is wrong. Set date and time to automatic on the phone (and make sure the server time is correct), then try a new code. |
| The QR code or key was seen by someone else | Click **Reset OTP Key** and scan the new QR code. |
