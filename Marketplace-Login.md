# Sign in to the AVideo Marketplace

Paid plugins are bought and downloaded at the [AVideo Marketplace](https://streamphp.com/marketplace/).

## Which account do I use?

The Marketplace has no password of its own. In **Sign in** you can use:

- **Continue with Google** or **Continue with Facebook** (GitHub where offered), or
- **Username** and **Password** of your account on **tutorials.avideo.com**. The **Register** button in your site's **Plugins** → **Plugins Store** tab creates this account. Your own AVideo site's admin login does **not** work here.

Sign-ins with the same provider-verified e-mail open the same Marketplace account. Accounts created earlier with different e-mails are not merged automatically. When you are signed in, the top bar shows **Sign out** and **Account #...**; use that number when you contact support.

## Create a free account

1. Click **Sign in**, then **Create a free account**. The form opens inside the Marketplace.
2. Enter your name, email, a username and a password with at least 12 characters. Confirm the password and click **Create account**.
3. Check your email for the verification link, then choose **Continue to sign in**.

This account also works on AVideo Tutorials. If the username or email is already
in use, sign in with your existing account or use **Forgot password?**.

## Edit your profile or sign-in settings

Click **My profile** in the top bar:

- **Profile:** edit your name, phone and website, then click **Save profile**.
- **Sign-in & security:** for an AVideo username, enter your current password and
  a new email or password, then click **Save sign-in settings**. Leave the new
  email empty when changing only your password. Verify a new email and sign in
  again before the Marketplace uses it.
- If you sign in with Google, GitHub or Facebook, manage that provider's email,
  password and two-factor authentication with the provider. You can still edit
  your Marketplace profile here; **Sign-in & security** is hidden.

The native security tab appears after signing in with your AVideo username. If
your session was restored automatically, use **sign in with your AVideo account**
in the Profile tab to show those settings again.

Changing your password here ends Marketplace sessions when global sign-out is
available and asks you to sign in again. If other sessions could not be ended,
the message says so. Your account number, purchases and wallet stay with your
existing account. Password recovery continues through **Forgot password?**.

## Stay signed in and sign out

The **Keep me signed in on this device** box is selected by default and applies
to the tutorials username/password and Google, GitHub and Facebook buttons.
Leave it selected on your own device to return without signing in again after
closing the browser. Clear it on a shared computer.

Click **Sign out** in the top bar, then choose:

- **Sign out on this device** to end this browser's login.
- **Sign out of all devices** to end your Marketplace logins on other browsers
  and computers too. Their sessions end on the next request.

Persistent sign-in and signing out of all devices require the Marketplace's
database update. If global sign-out reports that it is unavailable, you remain
signed in; ask the operator to apply the update, or sign out on this device.
Changing a tutorials/provider password alone does not end Marketplace logins.

## I forgot my Marketplace password

1. In the Marketplace **Sign in** window, click **Forgot password?**. It opens the tutorials.avideo.com sign-in page.
2. Click **I forgot my password**, type your **username** and the captcha. The reset link goes to the e-mail of that tutorials.avideo.com account; check the spam folder.
3. Set the new password and sign in to the Marketplace again.

If you used Google or Facebook before, just use the same button again: no password is needed. If you no longer have access to the account's e-mail, [contact support](mailto:developer@streamphp.com) with your **Account #** or the payment receipt reference. Never send passwords.

## Buy a plugin

1. Sign in **before** you buy.
2. Find the plugin in the Marketplace list and click **Add to cart**. The **Buy This Plugin** button inside your site's Plugins Store only opens the Marketplace; it does not add anything to the cart, so the cart starts empty.
3. Check out with PayPal or **Pay by card**.

PayPal purchases are released at once. Card purchases are released by hand and can take up to 24 hours.

## Download a plugin you bought

1. Sign in to the [Marketplace](https://streamphp.com/marketplace/) with the account used for the purchase.
2. In the plugin list, bought plugins are marked **Purchased** and show a green **Download** button instead of **Add to cart**.
3. Click **Download** and install the ZIP: see [Install a plugin](How-To-Install-a-new-Plugin).

The Marketplace is the permanent place for your downloads, so you can always come back here for the latest version. The receipt does not contain download links.

## Problems

### I paid but there is no Download button

- **Paid by card:** wait up to 24 hours.
- **Paid without signing in, or with an e-mail that has no Marketplace account:** the purchase cannot be attached to an account automatically. Create the account (see above), sign in once, then reply to the purchase e-mail (check spam) or [contact support](mailto:developer@streamphp.com) with the payment reference and your **Account #**.
- **Signed in with a different provider than at purchase:** sign out and sign in with the provider or username used when you bought.

Do not pay again to get the download.

### The page still shows Sign in after I approved Google/Facebook

The sign-in did not complete. Try again in the same browser; if it keeps failing, report the provider, the time and the error shown. Do not send passwords, access tokens or app secrets.

### The "Update Available" label in my Plugins list

A yellow **Update Available: v...** label means the Marketplace has a newer ZIP. Download it as above and install it over the old one.

## Marketplace payment receipts

For the **Send Money** card checkout, open the receipt in the same browser used to start the payment. The receipt checks the payment with Stripe and shows only the confirmed amount and transaction; an old link, another browser or an expired session cannot open it. A receipt confirms the payment only: the plugin is released separately (see above). Values or an approved status written into a URL or an older e-mail are not proof of payment.

For administrators: [Marketplace login configuration and diagnosis](Technical-Marketplace-Login).
