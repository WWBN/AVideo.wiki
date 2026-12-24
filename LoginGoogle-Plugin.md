# LoginGoogle plugin

> **Deprecated.** Use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) instead: it needs no developer account, ID or key. Sites that already use this plugin can keep it. See [how to switch](LoginSocialPlatforms-Plugin#switch-from-the-older-login-plugins).

Adds a **Google** button to the AVideo sign-in page. Free and included in AVideo. The site must use HTTPS.

## Set it up

1. Open the [Google Cloud Console credentials page](https://console.developers.google.com/apis/credentials) and create an **OAuth client ID** of type **Web application**.
2. In **Authorized redirect URIs**, add (replace `your-domain.com` with your site address, and add the sub-folder if AVideo is installed in one):
   `https://your-domain.com/objects/login.json.php?type=Google`
3. In AVideo, go to **Admin Panel → Plugins**, turn on **LoginGoogle** and click **Edit parameters**:
   - `id` = the Google **Client ID**
   - `key` = the Google **Client secret**
4. Save, then test the Google button in a private browser window.

You can also fill in these fields in **Admin Panel → Settings → Social Login Settings**.

Only if you use the AVideo mobile app, also add `https://your-domain.com/plugin/MobileManager/oauth2.php?type=Google` as a redirect URI.

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
