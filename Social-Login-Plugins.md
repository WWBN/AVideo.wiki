# Social and external login plugins

These plugins add "Sign in with ..." buttons (or an extra sign-in form) to the AVideo sign-in page. They are free and included in AVideo, except **LoginLDAP** and **LoginLDAP_DYNA**, which are paid add-ons available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

| Plugin | Users sign in with |
| --- | --- |
| [LoginGoogle](LoginGoogle-Plugin) | Google |
| [LoginFacebook](LoginFacebook-Plugin) | Facebook |
| [LoginApple](LoginApple-Plugin) | Apple |
| [LoginLinkedin](LoginLinkedin-Plugin) | LinkedIn |
| [LoginTwitter](LoginTwitter-Plugin) | Twitter / X |
| [LoginYahoo](LoginYahoo-Plugin) | Yahoo |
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

- The e-mail address sent by the provider becomes the AVideo username. If the provider sends no e-mail, the person's display name is used.
- If an AVideo account with that username already exists, the person is signed in to it. If not, a new account is created with its e-mail marked as verified, and it is added to the CustomizeUser default user group (`userDefaultUserGroup`).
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
