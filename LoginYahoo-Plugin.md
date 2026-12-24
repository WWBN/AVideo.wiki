# LoginYahoo plugin

> **Deprecated.** For a new site, use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin): it needs no developer account, ID or key. It does not offer Yahoo, so keep this plugin if your users sign in with Yahoo.

Adds a **Yahoo** button to the AVideo sign-in page. Free and included in AVideo. The site must use HTTPS.

## Set it up

1. Create an app in the [Yahoo developer network](https://developer.yahoo.com/apps).
2. Set its redirect URI to (replace `your-domain.com` with your site address, and add the sub-folder if AVideo is installed in one):
   `https://your-domain.com/objects/login.json.php?type=Yahoo`
3. In AVideo, go to **Admin Panel → Plugins**, turn on **LoginYahoo** and click **Edit parameters**:
   - `id` = the Yahoo **Client ID** (consumer key)
   - `key` = the Yahoo **Client Secret** (consumer secret)
4. Save, then test the Yahoo button in a private browser window.

You can also fill in these fields in **Admin Panel → Settings → Social Login Settings**.

Only if you use the AVideo mobile app, also add `https://your-domain.com/plugin/MobileManager/oauth2.php?type=Yahoo`.

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
