# TopMenu Plugin Guide

TopMenu is a free plugin that adds your own menus to the site: in the top bar, in the left menu, as buttons on the video page, as a floating button, or in the mobile app. Each menu holds items, and each item opens a link, a page inside an iframe, or a page with your own text.

## Turn it on

1. Open the left menu → **Plugins**.
2. Find **TopMenu** and turn it on.
3. If a red **Install tables** button appears on the plugin row, click it.

## Creating a Menu

1. On the **TopMenu** row, click **Create Menus**.
2. On the **Menu** tab, click **New Menu**.
3. Fill in **Name**, **Order**, **Status** (Active/Inactive), **Type** (see below) and **Icon**.
4. Click **Save Menu**. The menu appears in **Menus Available** on the right.
5. Click a menu in **Menus Available** to load it. You can then use **Edit Menu Items** or **Delete Menu**.

### Menu Types

| Type | Where it appears |
| --- | --- |
| **Left** | In the left menu. |
| **Top** | In the top bar. |
| **Action** | A button among the buttons under the video player, the same on every video. |
| **Action Per Video** | A button under the video player that opens a different link for each video. |
| **Action Per Video For Logged Users Only** | Same, only for signed-in users. |
| **Action Per Video For Users That can Watch Video** | Same, only for users allowed to watch the video (for example, bonus material). |
| **Action Per Video For Users That can NOT Watch Video** | Same, only for users not allowed to watch it (for example, a link to your store). |
| **Mobile Tab Menu** / **Mobile Left Menu** | Tab menu or left menu of the AVideo mobile app. The link opens inside the app. |
| **Mobile Tab Menu in a Browser** / **Mobile Left Menu in a Browser** | Same, but the link opens in the phone's web browser. |
| **Float Menu** | A round button floating in the bottom-right corner of the page. |

### Action Per Video types

When you have a menu of any **Action Per Video** type, a **Menu items** button appears on each video in **My videos**. Click it to type the link for that video. Each video can have a different link.

## Creating Menu Items

1. Load the menu (click it in **Menus Available**) and click **Edit Menu Items**. The **Menu Items** tab opens.
2. Click **New Menu Item**.
3. Fill in **Title**, **Order**, **Status** and **Icon**. **SEO friendly url** is optional: with `about-us`, the item can be opened at `https://your-site.com/menu/about-us`.
4. Choose the item **Type**:
   - **URL**: opens the link you type.
   - **URL Iframe**: opens the link inside your site, in a frame.
   - **Page**: opens a page with the text you write (for example Terms, FAQ or Contact us). You can use HTML; the site uses Bootstrap 3 styles.
5. Click **Save Menu Item**.

### Organizing Menu Items

Drag the items in **Menu Items Order** to change their order. Each item there has an edit (pencil) button and a delete (trash) button.

### Change or delete old menus

**Plugins** → **TopMenu** → **Create Menus**, click the menu in **Menus Available**, then:

- **Delete Menu** removes the whole menu from the site;
- **Edit Menu Items** opens its items: use the pencil to change one, the trash to delete it.

Menus that are not yours (Home, Trending, Categories, About, Contact...) are built in: hide them with CustomizeAdvanced, see [Design FAQ 5](Design-Frequently-Asked-Questions#5-how-do-i-hide-certain-menu-items).

## Plugin options

Open **Plugins** → **TopMenu** → **Edit parameters**:

| Option | What it does |
| --- | --- |
| `show_menu_items` | Shows the **Menu items** button in **My videos** (needed for the Action Per Video types). On by default. |
| `compactMenuIfIsGreaterThen` | When the top bar has more menus than this number, they are grouped into one button. Default: 4. |
| `showBackToTopButton` | Shows a "back to top" button. On by default. |

## Common problems

| Problem | What to do |
| --- | --- |
| Visitors get "Page not found" on a menu page | The item or its menu has **Status** Inactive. Inactive items, and every item of an Inactive menu, open only for administrators, so you can prepare a page before publishing it. Set both to Active. |
| My menu does not appear | Check that the menu and its items have **Status** Active, that the menu has at least one item, and clear the cache (left menu → **Clear Cache Directory**). |
| Menus are not saved | If the TopMenu row shows a red **Install tables** button, click it. |
| An iframe item shows a blank page | Many sites do not allow being shown inside a frame. Use the **URL** type instead. |

Only paste HTML you trust into a **Page** item.

See also: [Site Design and Templates](Site-Design-and-Templates) · [Advanced Customization](Advanced-Customization-Plugin) (hide built-in menu items)
