# LoginWordPress plugin

> **Deprecated.** This plugin will be removed in a future AVideo version. Do not start using it on a new site.

Lets people sign in to AVideo with a WordPress account. Free and included in AVideo. It works in two ways, which you can use separately or together:

| Way | What the visitor sees | Main option |
| --- | --- | --- |
| **WordPress.com accounts** | A **WordPress** button | `globalWordpressLogin` (label **Use the global Wordpress login**, on by default) |
| **Your own WordPress site** | An extra user/password form on the sign-in page | `customWordPressSite` (label **My Custom WP Site**) |

Options are in **Admin Panel → Plugins** → **LoginWordPress** → **Edit parameters**.

## WordPress.com accounts

1. Create an app at [developer.wordpress.com/apps](https://developer.wordpress.com/apps/).
2. Set its redirect URL to (replace `your-domain.com`, and add the sub-folder if AVideo is installed in one):
   `https://your-domain.com/objects/login.json.php?type=WordPress`
3. In AVideo, turn on **LoginWordPress**, then in **Edit parameters** put the app's client ID in `id` and its client secret in `key`. Keep **Use the global Wordpress login** checked.
4. Test the **WordPress** button in a private browser window.

## Your own WordPress site

1. In **Edit parameters**, set **My Custom WP Site** to your WordPress address, for example `https://mywordpresssite.com/`. `id` and `key` are not needed for this.
2. If you do not want the WordPress.com button, uncheck **Use the global Wordpress login**.
3. Optional fields:

| Field | What it does |
| --- | --- |
| **Save the password on AVideo the database** (default on) | Also saves the WordPress password in AVideo. If off, AVideo saves a random password instead. |
| **Check the database if the wordpress login fail** (default off) | If WordPress rejects the user, try the normal AVideo account with the same user and password. Turn this on if local AVideo accounts (such as your administrator) must still sign in through this form. |
| `customWordPressSiteForgotMyPasswordURL` | Link for the "I forgot my password" button of the form |
| `customWordPressSiteSignUpURL` | Link for the sign-up button of the form |
| **Auto add new users on UserGroup** | User group for accounts created on their first sign-in |
| `buttonLabel` | Text of the WordPress.com button |

AVideo checks the user name and password by calling `https://mywordpresssite.com/wp-json/wp/v2/users/me` on your WordPress site with HTTP Basic authentication. Your WordPress site must accept that login on its REST API; test it with a real WordPress user before relying on it.

On the first sign-in, AVideo creates an account with the WordPress user name and links it to that WordPress user. After that, the person always gets the same account, even after changing the WordPress password.

If an AVideo account with that name already exists and is not linked yet, it is linked only when the password typed is also that account's AVideo password. Otherwise the sign-in is refused: the person signs in with the normal AVideo login form instead. This stops anyone who registers a matching name on WordPress (for example `admin`) from entering someone else's AVideo account.

An account already linked to a different WordPress user cannot be linked again through this form. The link also identifies the WordPress installation, including its subfolder and any custom port. Changing **My Custom WP Site** to another installation does not transfer the old links. Signing in while an AVideo session is already open cannot link another person's account.

Keep an administrator who can sign in to AVideo without WordPress.

How accounts are created, and common errors: [Social and external login plugins](Social-Login-Plugins).
