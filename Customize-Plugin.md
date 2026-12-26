# Customize Plugin

Customize lets you replace the "Powered by AVideo" footer, write your own About page, set the site description used by search engines, change the site colors and replace the default placeholder images.

Customize is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Install it

1. Install the plugin: [How To Install a new Plugin](How-To-Install-a-new-Plugin).
2. Open the left menu → **Plugins**, find **Customize** and turn it on.
3. If a red **Install tables** button appears on the plugin row, click it.

## Where to change things

| What | Where |
| --- | --- |
| About page, footer, description | **Admin Panel → Settings → Remove Branding** → panel **Customize Footer, About and Meta Description** → **Save** |
| Public policies | **Plugins** → **Customize** → **Customize Site** → tab **Metadata** → **Public Policies** |
| Site colors | **Admin Panel → Design → Colors** |
| Everything in one place | **Plugins** → **Customize Site** button on the Customize row (tabs **Metadata**, **Images**, **Colors**) |

The **Customize Site** window has three tabs:

![Customize Site, Metadata tab](images/customize-guides/customize-metadata.webp)

![Customize Site, Images tab](images/customize-guides/customize-images.webp)

![Customize Site, Colors tab with Reset and Save](images/customize-guides/customize-colors.webp)

## What each setting does

| Setting | Result |
| --- | --- |
| **Text for About Page** | The text of your site's About page. |
| **Public Policies** | The content of the public page at `/policies`. It starts with a general video-site policy template and account-deletion instructions. Review and adapt the template to the site's actual practices and applicable requirements before publishing; it is not legal advice. If the saved content is empty, the default template is shown. The deletion section can be linked directly with `/policies#account-and-data-deletion`. |
| **Text for Footer** | Replaces the default footer "Powered by AVideo ® Platform" on every page. Leave it empty to show the default footer again. |
| **MetaTag Description** | The short description of your site that search engines and link previews can show. |
| **Colors** | Select a swatch or type a color code. **Brand Primary** controls buttons and links. Click **Save** to use the **Default** light theme with these colors. Your dark theme stays unchanged. Click **Reset** and confirm to restore the original colors. |
| **Images** | Choose an **Image type**, upload a picture or pick one from the library, adjust the crop and click **Save**. When the status shows **Custom image**, **Restore default image** removes that replacement after confirmation. The button stays disabled for a **Default image**. |

The site title and logo are not part of this plugin. Change them in **Admin Panel → Settings → Site Settings** (section **Logo and Title**). The same panel **Title and Logo** is also on **Remove Branding**.

## Publish your policies

Open **Customize Site → Metadata**. Review **Public Policies** before enabling Customize. An enabled plugin shows the template when there is no saved policy or the saved content is empty. Start each section with a **Heading 2** title (toolbar menu **Paragraph** → **Heading 2**) and write normal paragraphs below it; the page lists those titles automatically in its **On this page** index. Choose **Save Policies** to change only this page. The separate **Save** button above it updates About, Footer and Description.

While Customize is off, you can save a draft. The public page shows the built-in default template if no saved policy is available; custom saved content is shown when Customize is enabled. To publish custom content, enable Customize and open **View the Policies page** in a signed-out window. Visitors can read `/policies` before signing in or completing the site age check. If you clear the editor and choose **Save Policies**, the default template is shown again.

If the editor reports that the text is too long, shorten it or remove formatting and save again. The previous version remains available.

## Common problems

| Problem | What to do |
| --- | --- |
| My change does not appear | Clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. |
| My colors do not appear | Check that Customize is enabled and **Edit parameters** has `showCustomCSS` on. Custom colors appear on the **Default** light theme. Check **Admin Panel → Design → Themes**, and test in a private window (a visitor may have picked another theme or dark mode). |
| **Remove Branding** shows "Buy the Customize plugin now" | The plugin is not installed. |
| The page layout broke after saving the footer or About text | The HTML in that text is broken. Edit the text again and remove the broken part. |

See also: [Site Design and Templates](Site-Design-and-Templates) · [Dark and Light Themes](Dark-&-Light-Themes)
