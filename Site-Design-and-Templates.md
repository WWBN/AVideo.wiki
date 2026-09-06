# AVideo Design and Customization

Start with built-in settings and plugins before editing CSS, JavaScript, PHP, or templates. Built-in changes are easier to update and troubleshoot.

## Choose the right guide

| Goal | Guide |
| --- | --- |
| Change homepage sections and layout | [Homepage Layout Options](Homepage-Layout-Options) |
| Configure dark and light appearance | [Dark and Light Themes](Dark-&-Light-Themes) |
| Change About text, footer, or description | [Customize Plugin](Customize-Plugin) |
| Understand available customization areas | [Design FAQ](Design-Frequently-Asked-Questions) |
| Add carefully scoped CSS or JavaScript | [Custom CSS or JavaScript](Add-Custom-CSS-or-JavaScript) |
| Build a separate front end using the API | [Build Your Own Frontend](Build-Your-Own-Frontend) |

Developers choosing a separate frontend can start with the [AVideo React Sample on GitHub](https://github.com/WWBN/AVideo-React-Sample) and compare it with the [live demo](https://react.tutorials.avideo.com/). It demonstrates a responsive catalog, search, playback, authentication, favorites, comments, and playlists backed by an AVideo installation.

## Safe workflow

1. Take screenshots and copy current settings.
2. Make one change.
3. Clear AVideo and browser cache.
4. Test desktop, mobile, signed-in, and signed-out pages.
5. Check video playback, login, menus, dialogs, and accessibility.
6. Keep custom code in the supported customization location, not by editing core files.

If a change disappears after an update, it was probably made in a core file or overridden by a theme/plugin. See the [Design FAQ](Design-Frequently-Asked-Questions).
