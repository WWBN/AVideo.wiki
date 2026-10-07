# Advanced Customization plugin (CustomizeAdvanced)

CustomizeAdvanced is a free plugin that is always enabled. It holds many site-wide switches: which upload buttons users see, which menu items appear, embed-code defaults, extra HTML slots, video list and search-engine options.

## Where to change it

- The most used upload and Encoder switches are also on **Admin Panel → Settings → General Settings** (panels **Upload** and **Encoder**).
- All options: open the left menu → **Plugins**, find **CustomizeAdvanced** and click **Edit parameters**.
  - Many options are hidden. Tick **Show Advanced Options** at the top of the form to see them.
  - Click **Save changes**.

Change one option at a time, write down the old value, and check the site in a private window (signed out).

## Common options

| Option | When turned on (or filled in) |
| --- | --- |
| `doNotShowUploadMP4Button` (**Disable direct upload**) | Users cannot upload files directly; they must use the Encoder. On by default. |
| `doNotShowImportMP4Button` | Hides **Direct Import Local Videos** (import files already on the server). On by default. |
| `doNotShowEncoderButton` | Hides **Encode video and audio** (the button that opens the Encoder). |
| `doNotShowEmbedButton` | Hides **Embed a video link**. |
| `doNotShowUploadButton` | Hides the whole upload menu in the top bar. |
| `doNotShowEncoderResolutionLow` / `doNotShowEncoderResolutionSD` / `doNotShowEncoderResolutionHD` | The Encoder does not offer that resolution. |
| `enableVideoModeration` (**Video moderation**) | New videos stay unpublished until an administrator or video moderator activates them. |
| `defaultVideoStatus` (**Default video status**) | The status a new video gets (for example Active or Unlisted). |
| `doNotShowLeftHomeButton`, `doNotShowLeftTrendingButton`, `doNotDisplayCategoryLeftMenu` | Hide Home, Trending and the category list from the left menu. |
| `disableHelpLeftMenu`, `disableAboutLeftMenu`, `disableContactLeftMenu` | Hide Help, About and Contact from the left menu. |
| `CategoryLabel` | Renames "Categories". |
| `disableComments`, `removeThumbsUpAndDown` | Hide comments, and the like/dislike buttons. |
| `doNotDisplayViews`, `doNotDisplayLikes` | Hide the view and like counters. |
| `embedCodeTemplate` | The HTML of the iframe embed code shown in the share window. See [Video Embed URL](Video-Embed-URL-for-AVideo). |
| `beforeNavbar`, `menuBarHTMLCode`, `underMenuBarHTMLCode`, `footerHTMLCode` | Your own HTML before the top bar, inside it, under it, and after the footer. |
| `robotsTXT` (**robots.txt file content**) | The content of your site's robots.txt. |
| `timeZone` | The site time zone. |

Other plugins can add their own options to this list.

## Sign-up and sign-in switches

`disableNativeSignUp` and `disableNativeSignIn` are not in this plugin. They belong to the **CustomizeUser** plugin and are shown on **Admin Panel → Settings → General Settings** (panel **Users**) and **Admin Panel → Settings → Social Login Settings**. See [CustomizeUser Plugin](CustomizeUser-Plugin).

Do not turn on `disableNativeSignIn` until another login method (social login or LDAP) works and you have tested an administrator account with it.

**Advanced (server access needed): locked out after turning on `disableNativeSignIn`.** Back up the database first. This resets **all** CustomizeUser options to their defaults. Open a terminal on the server (SSH) and run:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php resetPlugins.php
```

When it asks "Choose an option", type `2` (Reset CustomizeUser Plugin Parameters only) and press Enter. Then sign in again with your password.

## Common problems

| Problem | What to do |
| --- | --- |
| I cannot find an option | Tick **Show Advanced Options** in the **Edit parameters** form. |
| An upload button is missing | Check the `doNotShow...` options above, and that the user is allowed to upload. |
| A change has no effect | Clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. |

See also: [Site Design and Templates](Site-Design-and-Templates) · [Customize Plugin](Customize-Plugin) (footer, About page, colors)
