# LoginFacebook plugin

> **Deprecated.** Use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) instead: it needs no developer account, ID or key. Sites that already use this plugin can keep it. See [how to switch](LoginSocialPlatforms-Plugin#switch-from-the-older-login-plugins).

Adds a **Facebook** button to the AVideo sign-in page. Free and included in AVideo. The site must use HTTPS.

## Set it up

1. Open [Facebook for Developers → My Apps](https://developers.facebook.com/apps) and create an app that uses **Facebook Login**.
2. In the Facebook Login settings, add this address to **Valid OAuth Redirect URIs** (replace `your-domain.com` with your site address, and add the sub-folder if AVideo is installed in one):
   `https://your-domain.com/objects/login.json.php?type=Facebook`
3. In AVideo, go to **Admin Panel → Plugins**, turn on **LoginFacebook** and click **Edit parameters**:
   - `id` = the Facebook **App ID**
   - `key` = the Facebook **App Secret**
4. Save, then test the Facebook button in a private browser window. AVideo asks Facebook for the user's e-mail address; the app must be allowed to share it and must be live, not in development mode, for other people to sign in.

You can also fill in these fields in **Admin Panel → Settings → Social Login Settings**.

Only if you use the AVideo mobile app, also add `https://your-domain.com/plugin/MobileManager/oauth2.php?type=Facebook`.

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
