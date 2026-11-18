# AVideo Design and Customization

Use the built-in settings first. They stay in place when you update AVideo. Changes made directly in AVideo's own files are lost on the next update.

## Choose the right guide

| Goal | Where to click | Guide |
| --- | --- | --- |
| Site title, logo and favicon | **Admin Panel → Settings → Site Settings** (section **Logo and Title**) | — |
| Home page layout | **Admin Panel → Design → First Page Style** | [Homepage Layout Options](Homepage-Layout-Options) |
| Rows shown on the home page | **Plugins** → **Gallery** → **Edit parameters** | [Design FAQ 16](Design-Frequently-Asked-Questions#16-how-do-i-choose-which-rows-appear-on-the-home-page) |
| Dark and light themes | **Admin Panel → Design → Themes** | [Dark and Light Themes](Dark-&-Light-Themes) |
| Player look | **Admin Panel → Design → Player Skin** | [Player and PlayerSkins](Player-and-PlayerSkins-Plugin) |
| Site colors | **Admin Panel → Design → Colors** (needs the paid Customize plugin) | [Customize Plugin](Customize-Plugin) |
| Footer, About page, site description | **Admin Panel → Settings → Remove Branding** (needs the paid Customize plugin) | [Customize Plugin](Customize-Plugin) |
| Add menus, links and pages (left or top menu) | TopMenu plugin | [Using the TopMenu plugin](How-to-use-TopMenu-Plug-in) |
| Hide buttons and menu items | CustomizeAdvanced plugin | [Design FAQ 5](Design-Frequently-Asked-Questions#5-how-do-i-hide-certain-menu-items), [Advanced Customization](Advanced-Customization-Plugin) |
| Your own CSS or JavaScript | **Site Settings → Script Code** | [Add a custom CSS or JavaScript](#add-a-custom-css-or-javascript) |
| A separate front end built on the API | — | [Build Your Own Frontend](Build-Your-Own-Frontend) |

More answers: [Design FAQ](Design-Frequently-Asked-Questions).

## Add a custom CSS or JavaScript

AVideo has one field for your own code: **Head Code**. What you paste there is added inside the `<head>` of the site pages.

1. Open the left menu → **Admin Panel → Settings → Site Settings** (the left menu item **Site Configurations** opens the same page).
2. Open the **Script Code** tab.
3. Paste your code in **Head Code**:
   - CSS must be inside `<style>` … `</style>`.
   - JavaScript must be inside `<script>` … `</script>`.
4. Click **Save**.
5. Reload the site with **Ctrl+F5**. If nothing changes, clear the cache: left menu → **Clear Cache Directory**.

![Head Code](https://user-images.githubusercontent.com/18009293/112020724-59a9c280-8b0f-11eb-8cdd-b4fddb9c337f.png)

Example:

```html
<style>
  /* Change the top bar color */
  .navbar { background-color: #1a1a2e !important; }
</style>
<script>
  console.log('My custom script loaded');
</script>
```

Good to know:

- The same field is used for analytics code (for example Google Analytics).
- The Head Code is not sent to search-engine robots.
- A mistake in your JavaScript can break buttons on every page. If that happens, remove the code from **Head Code** and save again.
- Keep a copy of your code. It is saved in the database, so a database backup also keeps it.

### Other places for HTML code

The CustomizeAdvanced plugin has four more fields for HTML code. Open the left menu → **Plugins** → **CustomizeAdvanced** → **Edit parameters**, then tick **Show Advanced Options**.

| Option | Where the code appears |
| --- | --- |
| `beforeNavbar` | Before the top bar |
| `menuBarHTMLCode` | Inside the top bar |
| `underMenuBarHTMLCode` | Under the top bar |
| `footerHTMLCode` | After the page footer |

![Plugin Custom Code](https://user-images.githubusercontent.com/18009293/112020594-3c74f400-8b0f-11eb-913c-eea77ddc80e1.png)

## Separate front end

Developers can build a separate site on top of the AVideo API. Start with the [AVideo React Sample on GitHub](https://github.com/WWBN/AVideo-React-Sample) and its [live demo](https://react.tutorials.avideo.com/). See [Build Your Own Frontend](Build-Your-Own-Frontend).

## Safe workflow

1. Take screenshots and write down the current settings.
2. Make one change.
3. Clear the AVideo cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**.
4. Test on desktop and mobile, signed in and signed out.
5. Check video playback, login, menus and dialogs.

## Common problems

| Problem | What to do |
| --- | --- |
| My change disappeared after an update | It was made in an AVideo file. Move it to **Head Code** or to a plugin setting. |
| My CSS has no effect | Check that it is inside `<style>` tags, add `!important`, clear the cache and reload with **Ctrl+F5**. |
| The site broke after adding a script | Remove the script from **Head Code** and click **Save**. |
| The theme keeps switching back | Your browser remembers its own theme choice. See [Design FAQ 12](Design-Frequently-Asked-Questions#12-why-does-my-theme-keep-switching-back). |
| Categories are missing from the left menu | See [Design FAQ 14](Design-Frequently-Asked-Questions#14-why-are-my-categories-not-shown-in-the-left-menu). |
| Error when saving the favicon or logo | See [Design FAQ 18](Design-Frequently-Asked-Questions#18-why-does-saving-the-favicon-show-an-error). |
| An area has the wrong color (for example a white bar in the footer) | Right-click it, choose **Inspect**, note its class and override it in **Head Code** CSS. |
