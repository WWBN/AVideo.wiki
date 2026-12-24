# Social and external login plugins

These plugins add "Sign in with ..." buttons (or an extra sign-in form) to the AVideo sign-in page. They are free and included in AVideo, except **LoginLDAP**, a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/), and **LoginLDAP_DYNA**, which is not in the marketplace at the moment.

**For a new site, use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin).** The separate Google, Facebook, Apple, LinkedIn, Twitter and Yahoo plugins are deprecated. They still work on sites that use them. See [how to switch](LoginSocialPlatforms-Plugin#switch-from-the-older-login-plugins).

After signing in, open your profile picture to see which provider you used. [Learn how the sign-in indicator works](LoginSocialPlatforms-Plugin#which-account-did-i-use).

| Plugin | Users sign in with |
| --- | --- |
| [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) | Choose which available YPT Login providers to offer in **Edit parameters**. No developer credentials are needed on your site. |
| [LoginGoogle](LoginGoogle-Plugin) | Google (deprecated) |
| [LoginFacebook](LoginFacebook-Plugin) | Facebook (deprecated) |
| [LoginApple](LoginApple-Plugin) | Apple (deprecated) |
| [LoginLinkedin](LoginLinkedin-Plugin) | LinkedIn (deprecated) |
| [LoginTwitter](LoginTwitter-Plugin) | Twitter / X (deprecated) |
| [LoginYahoo](LoginYahoo-Plugin) | Yahoo (deprecated) |
| [LoginWordPress](LoginWordPress-Plugin) | WordPress.com, or your own WordPress site |
| [LoginLDAP](LoginLDAP-Plugin) | LDAP / Active Directory (see [Configure LDAP](Configure-LDAP-Plugin)) |
| [LoginLDAP_DYNA](LoginLDAP_DYNA-Plugin) | Not a sign-in button: creates users and groups from a CSV file |

## Before you start

- The site must use **HTTPS** with a valid certificate, on its final domain. Providers refuse most `http://` and `localhost` addresses.
- Keep the normal administrator sign-in working. Do not turn on `disableNativeSignIn` (CustomizeUser) until the new login has been tested.

## Set up a provider

1. Go to **Admin Panel → Plugins**, find the plugin (for example **LoginGoogle**) and turn it on. The description on its row shows a link to the provider's developer page and the exact redirect address for your site.
2. In the provider's developer dashboard, create an app (OAuth client) for a website and add the redirect address from the table below.
3. Back in AVideo, click **Edit parameters** on the plugin row. Put the provider's client/app ID in `id` and the client/app secret in `key`, then save. (LoginApple and LoginTwitter use other field names; see their pages.)
4. Open the sign-in page in a private browser window and test the new button with a normal account.

Facebook, Google, LinkedIn, Twitter and Yahoo can also be turned on and filled in on one page: **Admin Panel → Settings → Social Login Settings**. The same page has the CustomizeUser options `disableNativeSignUp` (no sign-up form), `disableNativeSignIn` (no normal sign-in form) and `userMustBeLoggedIn` (visitors see only a sign-in form).

## Redirect (callback) address

Register this address at the provider. Replace `your-domain.com` with your site address. If AVideo is installed in a sub-folder, include it, for example `https://your-domain.com/AVideo/objects/login.json.php?type=Google`. Write the part after `type=` exactly as shown: capital letters matter.

| Provider | Redirect address |
| --- | --- |
| Google | `https://your-domain.com/objects/login.json.php?type=Google` |
| Facebook | `https://your-domain.com/objects/login.json.php?type=Facebook` |
| Apple | `https://your-domain.com/objects/login.json.php?type=Apple` |
| LinkedIn | `https://your-domain.com/objects/login.json.php?type=LinkedIn` |
| Twitter / X | `https://your-domain.com/objects/login.json.php?type=Twitter` |
| Yahoo | `https://your-domain.com/objects/login.json.php?type=Yahoo` |
| WordPress.com | `https://your-domain.com/objects/login.json.php?type=WordPress` |

Only if you use the AVideo mobile app, also register `https://your-domain.com/plugin/MobileManager/oauth2.php?type=Google` (with the same `type=` value as above).

## What happens when someone signs in

- The e-mail address sent by the provider becomes the AVideo username, unless the provider reports that it is unverified. If an AVideo account with that username already exists, it is selected for sign-in. Otherwise a new account is created and added to the CustomizeUser default user group (`userDefaultUserGroup`). Web sign-in marks the account as verified; mobile sign-in does not automatically mark a new account as verified, so the site's verification restrictions may still block it.
- If the provider sends no e-mail (common with X, and with Facebook when the person does not share it), or Google, Yahoo or WordPress.com reports the e-mail as unverified, the account is tied to that person's provider account, not to their name. The username is the provider name and their provider ID, for example `Twitter_123456789`; very long IDs use a shortened account name. Their display name is still shown as their name. Once linked, the person keeps the same account even after changing their name or photo. Someone whose earlier Google/Yahoo/WordPress.com login used an unverified e-mail may receive a separate account instead of their old e-mail-named account.
- Older accounts created without an e-mail used the display name as username. The person gets that account back the first time they sign in again only if the account has no e-mail, is not an administrator and still has the same non-default profile photo address as the provider. Once reattached, that account remains linked when their name changes. Otherwise they get a new account, and an administrator can give the old one a password or e-mail so they can sign in to it.
- New accounts get the same rights as any other new user (see [User permissions](Users-Permissions)). They never become administrators.
- Someone who already has an account under a different username can end up with a second account.
- Accounts created this way skip the sign-up form, so they do not see [SignUpAgreement](SignUpAgreement-Plugin) checkboxes.

## Common problems

| Problem | What to do |
| --- | --- |
| `redirect_uri_mismatch`, "URL blocked" or a similar callback error at the provider | The registered address must match exactly: `https`, the same host (with or without `www`), sub-folder, path and `type=` value. AVideo builds the address from the host the visitor typed, so use the same host you registered. |
| The address AVideo sends starts with `http://` although the site uses HTTPS | Your proxy, CDN or load balancer does not tell PHP that the visitor used HTTPS. It must send the header `X-Forwarded-Proto: https`. |
| "Google ERROR: You must set an ID on config" (or "... a KEY on config"; the provider name changes) | `id` or `key` is empty in **Edit parameters**. |
| "Apple Login is disabled" | Turn on **LoginApple**. |
| You come back to the AVideo sign-in page with an error message | The message comes from the provider. Check the secret, that the provider app is live (not in test mode), and that it may share the e-mail address. |
| The button does not appear | Check that the plugin is on, then use **Clear Cache Directory** in the left menu. |
| "Too many failed login attempts. Try again later." | See [Reset a password](Reset-a-Password). |

Always keep one administrator who can sign in without the outside provider. A provider outage or an expired secret must not lock every administrator out.
