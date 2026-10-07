# Dark & Light Themes

[← Back to Site Design and Templates](Site-Design-and-Templates)

AVideo has built-in themes. You choose one dark theme and one light theme, and which of the two visitors see first. You can also let visitors switch between them.

## How to Set the Default Theme

1. Open the left menu → **Admin Panel → Design → Themes**.
2. In the **Dark is Default** column, turn on the dark theme you want (Cyborg, Darkly, Netflix, Slate, Solar or Superhero).
3. In the **Light is Default** column, turn on the light theme you want (for example Default, Cerulean, Flatly or Yeti).
4. Turn on the switch in the header of **Dark is Default** or **Light is Default**. That theme is what visitors see first.

Each switch saves immediately.

![Themes Panel](https://github.com/user-attachments/assets/87b4106d-d124-4344-ba9e-aac958cbc3f5)

**Note:** **Admin Panel → Design → First Page Style** also changes the theme. Choosing **Netflix** makes the dark Netflix theme the default; choosing **Default**, **Channel** or **Gallery** makes the light Default theme the default. Pick the layout first, then the theme.

## How to Enable the Theme Toggle for Users

1. Open the left menu → **Plugins**, find **Layout** and click **Edit parameters**.
2. Tick `canToogleDarkAndLightMode` and click **Save changes**.
3. A **Dark Mode** switch (or **Light Mode**, when dark is the default) now appears in the left menu. Each visitor's choice is kept in their browser.

![Dark Mode](https://github.com/user-attachments/assets/08cd12be-f47d-491d-90e5-1f502b5c9028)
![Plugin Settings](https://github.com/user-attachments/assets/80f563ac-5b67-4578-a72f-5e42df30139a)

## Let logged-in users pick any theme

When the **Gallery** plugin is enabled, logged-in users see **Change theme** in their profile menu and in the left menu. It lists every built-in theme.

- To remove it: **Plugins** → **Gallery** → **Edit parameters** → untick **Show Switch theme button** (`allowSwitchTheme`).
- To hide or rename one theme in that list, use the options **Show *Name* Option** and ***Name* Theme Label**.

## Common problems

| Problem | What to do |
| --- | --- |
| The theme did not change | Clear the cache (left menu → **Clear Cache Directory**) and reload with **Ctrl+F5**. |
| One user still sees an old theme | They chose a theme with **Change theme** or the dark/light switch. Their browser keeps that choice until they change it or clear cookies. |
| Colors from the Customize plugin disappeared | Those colors are used only while the light **Default** theme is shown. See [Customize Plugin](Customize-Plugin). |

See also: [Homepage Layout Options](Homepage-Layout-Options) · [Add a custom CSS or JavaScript](Site-Design-and-Templates#add-a-custom-css-or-javascript)
