# LoginTwitter plugin

> **Deprecated.** For a new site, use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin): it needs no developer account, ID or key. If your users already sign in with this plugin, keep it: X does not confirm the email, so after a switch they would get a new account.

Adds a **Twitter / X** button to the AVideo sign-in page. Free and included in AVideo. The site must use HTTPS. Access to the X API depends on your X developer plan.

## Set it up

1. Create an app in the [X developer portal](https://apps.twitter.com/) and turn on user authentication with **OAuth 1.0a** (AVideo uses OAuth 1.0a for X).
2. Add this callback URL (replace `your-domain.com` with your site address, and add the sub-folder if AVideo is installed in one):
   `https://your-domain.com/objects/login.json.php?type=Twitter`
   AVideo sends this address, with `?type=Twitter`. The plugin description shows it without `?type=Twitter`; if X refuses the callback, register both forms.
3. In AVideo, go to **Admin Panel → Plugins**, turn on **LoginTwitter** and click **Edit parameters**:
   - **Consumer API Key** = the app's API Key (consumer key)
   - **Consumer API Key Secret** = the app's API Key Secret
4. Save, then test the button in a private browser window.

If X does not return an e-mail address, the account is tied to the person's X account, with a username like `Twitter_123456789`; see [Social and external login plugins](Social-Login-Plugins).

Only if you use the AVideo mobile app, also add `https://your-domain.com/plugin/MobileManager/oauth2.php?type=Twitter`.

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
