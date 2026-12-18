# Layout plugin

Layout is a free plugin that is always enabled. It controls a few site-wide display helpers: the dark/light switch for visitors, category buttons, the accessibility toolbar and the page-loading animation.

It does not choose the home page layout. For that, see [Homepage Layout Options](Homepage-Layout-Options).

## Where to change it

Open the left menu → **Plugins**, find **Layout**, click **Edit parameters**, change an option and click **Save changes**.

## Using the left menu

1. Use the menu button at the top left to open or close the menu.
2. On a computer, choose **Compress Menu** at the bottom of the menu to show icons only. The expand icon in the same place restores the labels. Closing the menu and opening it again also restores the full menu.
3. On a phone or tablet, the menu opens over the page. Tap outside it, press **Esc** or choose a page to close it. Expanding categories or opening **Change theme** keeps the menu open.

The browser remembers the computer's menu choice. Opening or closing the phone/tablet drawer does not replace that preference.

## Options

| Option | When turned on |
| --- | --- |
| `canToogleDarkAndLightMode` | Shows a **Dark Mode** / **Light Mode** switch in the left menu. See [Dark and Light Themes](Dark-&-Light-Themes). |
| `categoriesTopButtons` | Shows a row of category buttons under the top bar. Not used when YouPHPFlix2 (Netflix layout) is on. |
| `categoriesTopButtonsShowOnlyOnFirstPage` | Shows those buttons only on the home page. On by default. |
| `categoriesTopButtonsShowVideosCount` | Adds the number of videos to each category button. |
| `categoriesTopButtonsFluid` | Lets the button row use the full page width. On by default. |
| `categoriesTopLeftMenu` | Shows the categories section in the left menu. On by default. |
| `showSearchOptionsBelowNavbar` | Shows tag search buttons under the top bar on the home page. Needs the [VideoTags](VideoTags-Plugin) plugin. |
| `enableAccessibility` | Adds an **Accessibility Tools** button with **Increase Text**, **Decrease Text**, **Grayscale**, **High Contrast**, **Readable Font** and more. |
| `pageLoader` | The animation shown while a page loads. **Random** picks a different one each time. |

## Common problems

| Problem | What to do |
| --- | --- |
| A change does not appear | Clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. |
| The category buttons do not appear | They are hidden when the YouPHPFlix2 plugin is on, and only show on the home page unless you untick `categoriesTopButtonsShowOnlyOnFirstPage`. |

See also: [Site Design and Templates](Site-Design-and-Templates) · [Advanced Customization](Advanced-Customization-Plugin) (hide menu items) · [Using the TopMenu plugin](How-to-use-TopMenu-Plug-in) (add menus)
