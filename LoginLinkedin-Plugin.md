# LoginLinkedin plugin

> **Deprecated.** Use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) instead: it needs no developer account, ID or key. Sites that already use this plugin can keep it. See [how to switch](LoginSocialPlatforms-Plugin#switch-from-the-older-login-plugins).

Adds a **LinkedIn** button to the AVideo sign-in page. Free and included in AVideo. The site must use HTTPS.

## Set it up

1. Create an app in the [LinkedIn developer portal](https://www.linkedin.com/secure/developer).
2. In the app's authentication settings, add this redirect URL (replace `your-domain.com` with your site address, and add the sub-folder if AVideo is installed in one):
   `https://your-domain.com/objects/login.json.php?type=LinkedIn`
   Write `LinkedIn` with a capital **I**. (The **Social Login Settings** page shows `type=Linkedin`; use `LinkedIn`.)
3. In AVideo, go to **Admin Panel → Plugins**, turn on **LoginLinkedin** and click **Edit parameters**:
   - `id` = the LinkedIn **Client ID**
   - `key` = the LinkedIn **Client Secret**
4. Save, then test the LinkedIn button in a private browser window.

AVideo asks LinkedIn for the permissions (scopes) `r_liteprofile r_emailaddress w_member_social`. Your LinkedIn app must have the LinkedIn products that grant them; otherwise LinkedIn refuses the sign-in.

Only if you use the AVideo mobile app, also add `https://your-domain.com/plugin/MobileManager/oauth2.php?type=LinkedIn`.

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
