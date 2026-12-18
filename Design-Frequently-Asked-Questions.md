# Design Frequently Asked Questions

[← Back to Site Design and Templates](Site-Design-and-Templates)

Short answers to the most common questions about the look of your AVideo site.

## Table of Contents

1. [How do I change my site logo?](#1-how-do-i-change-my-site-logo)
2. [How do I change the site colors/theme?](#2-how-do-i-change-the-site-colorstheme)
3. [How do I add custom CSS?](#3-how-do-i-add-custom-css)
4. [How do I change the homepage layout?](#4-how-do-i-change-the-homepage-layout)
5. [How do I hide certain menu items?](#5-how-do-i-hide-certain-menu-items)
6. [How do I add my own JavaScript?](#6-how-do-i-add-my-own-javascript)
7. [How do I create a Netflix-style layout?](#7-how-do-i-create-a-netflix-style-layout)
8. [How do I customize the video player?](#8-how-do-i-customize-the-video-player)
9. [How do I change the footer text?](#9-how-do-i-change-the-footer-text)
10. [Where can I find free themes?](#10-where-can-i-find-free-themes)
11. [Can I build a fully custom frontend with React?](#11-can-i-build-a-fully-custom-frontend-with-react)
12. [Why does my theme keep switching back?](#12-why-does-my-theme-keep-switching-back)
13. [How do I add or remove items in the left menu?](#13-how-do-i-add-or-remove-items-in-the-left-menu)
14. [Why are my categories not shown in the left menu?](#14-why-are-my-categories-not-shown-in-the-left-menu)
15. [How do I edit the About page or add new pages?](#15-how-do-i-edit-the-about-page-or-add-new-pages)
16. [How do I choose which rows appear on the home page?](#16-how-do-i-choose-which-rows-appear-on-the-home-page)
17. [Which AVideo file can I edit without losing it on update?](#17-which-avideo-file-can-i-edit-without-losing-it-on-update)
18. [Why does saving the favicon show an error?](#18-why-does-saving-the-favicon-show-an-error)

---

## 1. How do I change my site logo?

1. Open the left menu → **Admin Panel → Settings → Site Settings**.
2. On the **Regular Configuration** tab, in **Logo and Title**, click **Choose a logo** and pick your image. You can also change the **Favicon** there.
3. Click **Save**.

Use a PNG with a transparent background. The upload box shows the recommended size.

---

## 2. How do I change the site colors/theme?

- **Pick a ready-made theme:** **Admin Panel → Design → Themes**. See [Dark & Light Themes](Dark-&-Light-Themes).
- **Change individual colors:** **Admin Panel → Design → Colors**. This needs the paid [Customize](Customize-Plugin) plugin.
- **Anything else:** add your own CSS (next question).

---

## 3. How do I add custom CSS?

1. Open the left menu → **Admin Panel → Settings → Site Settings** → tab **Script Code**.
2. In **Head Code**, paste your CSS inside `<style>` tags.
3. Click **Save**.

```html
<style>
  /* Change the top bar color */
  .navbar { background-color: #1a1a2e !important; }
</style>
```

Details: [Add a custom CSS or JavaScript](Site-Design-and-Templates#add-a-custom-css-or-javascript).

---

## 4. How do I change the homepage layout?

Open **Admin Panel → Design → First Page Style** and turn on **Default** (video player), **Netflix**, **Channel** or **Gallery**. To fine-tune the Gallery sections, open **Plugins** → **Gallery** → **Edit parameters**.

See [Homepage Layout Options](Homepage-Layout-Options) and [Gallery Plugin](Gallery-Plugin).

---

## 5. How do I hide certain menu items?

Use the **CustomizeAdvanced** plugin: **Plugins** → **CustomizeAdvanced** → **Edit parameters** (tick **Show Advanced Options** to see all options).

| To hide | Option |
| --- | --- |
| Home and Trending in the left menu | `doNotShowLeftHomeButton`, `doNotShowLeftTrendingButton` |
| Categories in the left menu | `doNotDisplayCategoryLeftMenu` |
| Help, About, Contact in the left menu | `disableHelpLeftMenu`, `disableAboutLeftMenu`, `disableContactLeftMenu` |
| The upload menu in the top bar | `doNotShowUploadButton` |

More options: [Advanced Customization Plugin](Advanced-Customization-Plugin). To **add** your own menus and links, use the [TopMenu plugin](How-to-use-TopMenu-Plug-in).

---

## 6. How do I add my own JavaScript?

Same place as custom CSS: **Admin Panel → Settings → Site Settings** → tab **Script Code** → **Head Code**. Put the code inside `<script>` tags and click **Save**.

```html
<script>
  console.log('Custom JS loaded');
</script>
```

> ⚠️ **Warning:** a mistake in your JavaScript can break buttons on every page. If that happens, remove the code and save again.

---

## 7. How do I create a Netflix-style layout?

Open **Admin Panel → Design → First Page Style** and turn on **Netflix**. This turns on the free YouPHPFlix2 plugin and the dark Netflix theme.

See [Configure a Netflix Clone Page](Configure-a-Netflix-Clone-Page).

---

## 8. How do I customize the video player?

| To change | Where |
| --- | --- |
| Player look (skin) | **Admin Panel → Design → Player Skin** |
| Player buttons, speeds, share and right-click menu | **Plugins** → **PlayerSkins** → **Edit parameters** |
| Autoplay | **Admin Panel → Settings → Site Settings** → **Autoplay Video on Load Page** |
| A logo over the video | [VideoLogoOverlay](VideoLogoOverlay-Plugin) plugin |
| Extra buttons (seek, next, theater, keyboard shortcuts) | [Player utility plugins](Player-Utility-Plugins) |

See [Player and PlayerSkins Plugin](Player-and-PlayerSkins-Plugin) and [Autoplay and Browser Policies](Autoplay-and-Browser-Policies).

---

## 9. How do I change the footer text?

The default footer says "Powered by AVideo ® Platform". To replace it you need the paid [Customize](Customize-Plugin) plugin:

1. Open **Admin Panel → Settings → Remove Branding**.
2. Write your text in **Text for Footer** (you can add links and formatting).
3. Click **Save**.

Without Customize, you can add extra HTML **after** the footer with the CustomizeAdvanced option `footerHTMLCode`, but the default footer stays.

---

## 10. Where can I find free themes?

AVideo already includes free themes, based on the free [Bootswatch](https://bootswatch.com/) themes for Bootstrap 3: open **Admin Panel → Design → Themes**. For further changes, add your own CSS ([question 3](#3-how-do-i-add-custom-css)).

Paid plugins and services: [StreamPHP Marketplace](https://streamphp.com/marketplace/).

---

## 11. Can I build a fully custom frontend with React?

Yes. Use the AVideo API with the AVideo React reference project.

The [AVideo React Sample on GitHub](https://github.com/WWBN/AVideo-React-Sample) is a working implementation built with React, Vite, and Tailwind CSS. It demonstrates video browsing, search and playback; login and registration; likes, favorites and comments; playlists; dark mode; and responsive UI. [Open the live demo](https://react.tutorials.avideo.com/) to see the viewer experience.

Read [Build Your Own Frontend](Build-Your-Own-Frontend) for setup and deployment, and the [AVideo Platform API](AVideo-Platform-API) for endpoints and authentication.

---

## 12. Why does my theme keep switching back?

Your browser remembers its own choice. The **Change theme** button (left menu and profile menu) and the **Dark Mode**/**Light Mode** switch save the visitor's choice in a browser cookie, and that choice wins over the site theme in that browser.

1. Set the site theme in **Admin Panel → Design → Themes** (one dark theme, one light theme, and which one is the default).
2. Check it in a private/incognito window, or clear your browser's cookies for the site.
3. To remove the **Change theme** button for everyone: **Plugins** → **Gallery** → **Edit parameters** → turn off `allowSwitchTheme`.

---

## 13. How do I add or remove items in the left menu?

- **Add** items (links, pages): [TopMenu plugin](How-to-use-TopMenu-Plug-in), menu **Type** = **Left**. Delete or edit old items in the same place (**Plugins** → **TopMenu** → **Create Menus**).
- **Remove** built-in items: CustomizeAdvanced options (see [question 5](#5-how-do-i-hide-certain-menu-items)).
- **Open and close**: use the menu button at the top left. On a computer, choose **Compress Menu** at the bottom of the left menu for icons only; use the expand icon in the same place to restore the labels. Closing the menu with the top-left button and opening it again restores the full menu. On phones and tablets the menu opens over the page and closes when you tap outside it, press Esc or choose an item. These drawer actions keep your computer's menu preference.

The **Contact** item opens a form; the address shown in it is the visitor's own. Messages go to the **E-mail** in **Site Settings → Regular Configuration**.

---

## 14. Why are my categories not shown in the left menu?

Check, in this order:

1. **Plugins** → **Layout** → **Edit parameters**: `categoriesTopLeftMenu` must be on (default).
2. **Plugins** → **CustomizeAdvanced** → **Edit parameters** (tick **Show Advanced Options**): `doNotDisplayCategoryLeftMenu` must be off, and `CategoryShowOnlySuggested` off unless you want only suggested categories.
3. A category appears only when it has at least one video the visitor can see. Sub-categories appear under their main category.
4. Clear the cache (left menu → **Clear Cache Directory**) and reload.

---

## 15. How do I edit the About page or add new pages?

- **About page and footer text:** **Admin Panel → Settings → Remove Branding**. Needs the paid [Customize](Customize-Plugin) plugin.
- **New pages** (Terms, FAQ, Contact us...): [TopMenu plugin](How-to-use-TopMenu-Plug-in), item **Type** = **Page**.
- **Hide the About item:** CustomizeAdvanced `disableAboutLeftMenu`.

---

## 16. How do I choose which rows appear on the home page?

With the Gallery home page: **Plugins** → **Gallery** → **Edit parameters**. Each row has its own switch, for example `BigVideo`, `Shorts`, `Suggested`, `PlayLists`, `Trending`, `DateAdded`, `MostWatched`, `MostPopular`, `SubscribedChannels`, `Categories`. Turn off the rows you do not want, save, and clear the cache. See [Gallery Plugin](Gallery-Plugin).

For the Netflix layout, use **Plugins → YouPHPFlix2 → Edit parameters → Continue watching**. See [Continue watching in Flix](YouPHPFlix2-Plugin#continue-watching).

In Gallery, the **Continue watching** and **For you** rows are built for each signed-in viewer from their own viewing history. See [How Continue watching and For you choose videos](Gallery-Plugin#how-continue-watching-and-for-you-choose-videos).

---

## 17. Which AVideo file can I edit without losing it on update?

None. `git pull` restores AVideo's own files, and an edited file can also block the update. Put CSS and JavaScript in **Head Code** ([question 3](#3-how-do-i-add-custom-css)). To find what to change (for example a white bar in the footer), right-click it in the browser, choose **Inspect**, note its class, and target that class in your CSS.

---

## 18. Why does saving the favicon show an error?

- **Settings saved, but favicon.ico could not be generated. Check ImageMagick.** The favicon was saved; only the `.ico` copy failed. The server administrator installs ImageMagick (`sudo apt install -y imagemagick`; **Health Check** shows if it is missing), then you save again.
- **Settings saved, but an image could not be saved. Please try again.** Choose the image again and save. If it repeats, the web server cannot write to the `videos` folder: see [Secure file permissions](Secure-File-Permissions).

Use a square PNG; the box shows the recommended size (512 × 512).

---

## General Questions

### Can I hire you to create a design for me?

No, we currently do **not** offer design customization services.

### Can I hire you to teach me to code?

No, we do **not** provide coding instruction.
However, you can use our [GitHub Issues](https://github.com/WWBN/AVideo/issues) to ask technical questions.

### Can I ask for technical help?

Yes, please use GitHub or the community forums.

---

## Related Documentation

- [Site Design and Templates](Site-Design-and-Templates)
- [Homepage Layout Options](Homepage-Layout-Options)
- [Dark & Light Themes](Dark-&-Light-Themes)
- [Advanced Customization Plugin](Advanced-Customization-Plugin)
- [Customize Plugin](Customize-Plugin)
- [Build Your Own Frontend](Build-Your-Own-Frontend)
