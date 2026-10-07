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
