# LoginApple plugin

> **Deprecated.** Use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) instead: it needs no developer account, ID or key. Sites that already use this plugin can keep it. See [how to switch](LoginSocialPlatforms-Plugin#switch-from-the-older-login-plugins).

Adds a **Sign in with Apple** button to the AVideo sign-in page. Free and included in AVideo. You need a paid Apple Developer account, and the site must use HTTPS.

## Set it up

1. In your [Apple Developer account](https://developer.apple.com/account/resources/certificates/list), create a **Services ID** with **Sign in with Apple** turned on, and configure it with:
   - **Domains and Subdomains**: your site host, for example `your-domain.com`
   - **Return URLs**: `https://your-domain.com/objects/login.json.php?type=Apple` (add the sub-folder if AVideo is installed in one). Only if you use the AVideo mobile app, also add `https://your-domain.com/plugin/MobileManager/oauth2.php?type=Apple`.
2. Create a **key** for Sign in with Apple and download it (a `.p8` file). Note its **Key ID**.
3. In AVideo, go to **Admin Panel → Plugins**, turn on **LoginApple** and click **Edit parameters**:

| Field | What to enter |
| --- | --- |
| **Apple ID** | The identifier of the Services ID you created |
| **Team id** | Your Apple Team ID (shown in your Apple Developer account information) |
| **Key ID** | The ID of the key from step 2 |
| **Apple Private key** | The full content of the `.p8` file, including the `BEGIN` and `END` lines |

4. Save, then test the Apple button in a private browser window.

The plugin row in **Admin Panel → Plugins** shows the exact domain and return URLs for your site. More help: [Hybridauth Apple provider](https://hybridauth.github.io/providers/apple.html).

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
