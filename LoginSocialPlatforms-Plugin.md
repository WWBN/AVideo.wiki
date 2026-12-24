# LoginSocialPlatforms plugin (YPT Login)

If you already use social sign-in through YPT Login, update AVideo to keep your settings and connected accounts. You do not need to install a second plugin.

Let visitors sign in with the providers available through **YPT Login**. The plugin is free and included in AVideo. You don't need developer accounts, app IDs or secrets.

The shared service at [auth.ypt.me](https://auth.ypt.me/) confirms the visitor's identity and sends it back to your site. If the service lists no active providers, the plugin shows no buttons.

## Turn it on

1. Go to **Admin Panel → Plugins**, find **LoginSocialPlatforms** and turn it on.
2. Choose **Edit parameters**. Leave the providers you want switched on and turn the others off. Save your changes.
3. Open the sign-in page in a private browser window to check the buttons.
4. Choose a button and complete sign-in with a regular account. Once you return to your site, open **My Account** to confirm that you are signed in. Starting with a private window keeps your administrator session open.

**To offer only Google through LoginSocialPlatforms**, leave **Google** on and turn off every other provider. When Google is available, visitors see one full-width **Sign in with Google** button. With several providers, the buttons share the available space. With all switches off, the YPT Login section disappears.

New installations start with all switches on. Version 1.2 adds **X (Twitter)**. If you had turned off any provider before upgrading, X starts off too. Check [active providers](https://auth.ypt.me/) before enabling it. A switch alone cannot make an unavailable provider appear.

To show **LinkedIn**, leave its switch on. If **LoginLinkedin** is already enabled, it supplies the button instead. Username and password sign-in and separate login plugins keep their own settings.

Your site caches the shared provider list for up to an hour. If a provider shows an app restriction after you click its button, you can switch off just that provider in **Edit parameters** while the issue is resolved.

Requirements:

- Your site must be reachable on the internet at the address in its configuration, and be listed (not private) in the AVideo site directory. The first sign-in registers the site there automatically.
- HTTPS is strongly recommended.

## Which account did I use?

Open your profile picture in the top right. Under the account name and email, look for **Signed in with Facebook**, **Signed in with Google** or **Signed in with password**. When the provider confirms an email, the menu also shows a masked address such as `a***@example.org`. It may differ from your AVideo email.

This line describes the current session. Other accounts you have linked are not listed. If an older or automatically restored session has no label, sign out and sign in again.

## How accounts work

- **Same verified email = same account.** If someone signs in with Google and later with Facebook using the same confirmed email, both buttons open the same AVideo account. An existing account whose username or email is that address is used.
- **Microsoft** does not guarantee the email, so a Microsoft sign-in is linked only to that Microsoft account, never to another account by email.
- If an account was registered with an email address that was **never confirmed**, the first person who proves they own that address through a provider gets the account. Its password is replaced with a random one, so whoever created it without owning the address loses access. The real owner can set a new password with **I forgot my password**.
- **Administrator accounts cannot use these buttons**: they must sign in with username and password.
- If two-step verification (LoginControl) is on, it is still required.
- Name, first and last name, email and photo are filled in only where the account has them empty. Nothing the user already set is overwritten.

## Limitations

- If your site already has its own login plugin for a provider (LoginGoogle, LoginFacebook, LoginApple, LoginLinkedin...), the YPT Login button for that provider is hidden, so there are never two "Google" buttons.
- Facebook, Apple and Microsoft give each app a different user ID. If you later switch from YPT Login to your own app for one of them, users will find their account again only when it has the same verified email.
- People who choose **Hide My Email** with Apple get an `@privaterelay.appleid.com` address. Your site cannot send email to it.
- The AVideo mobile app does not use these buttons yet.
- If YPT Login disables sign-in for a site (for example a site banned from the AVideo directory), its visitors see a message that this sign-in is disabled. Normal username and password sign-in keeps working.

Technical details: [Technical LoginSocialPlatforms (YPT Login)](https://github.com/WWBN/AVideo/wiki/Technical-LoginSocialPlatforms-YPT-Login). Other login plugins: [Social and external login plugins](Social-Login-Plugins).
