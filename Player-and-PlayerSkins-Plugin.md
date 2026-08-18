# Player and PlayerSkins plugin

AVideo uses [Video.js](https://videojs.com/) for its integrated player. PlayerSkins changes the supported visual skin and context-menu options; it does not replace the playback engine.

## Configure it in the UI

1. Open **Admin → Plugins → PlayerSkins → parameters**.
2. Select one of the skins available in the installed version.
3. Review the context-menu options.
4. Save, clear cache, and test MP4, HLS, live, mobile, fullscreen, captions, ads, and iframe playback.

![PlayerSkins context-menu settings](https://user-images.githubusercontent.com/18009293/94491948-95e31280-01bf-11eb-9d61-035e9e88a093.png)

## Common questions

**Can I replace Video.js from this plugin?** No. Playback, security checks, ads, and statistics are integrated with the AVideo player. A separate frontend should use the [AVideo API](AVideo-Platform-API).

**Why did the selected skin not appear?** Clear AVideo/browser cache and check whether custom CSS, the theme, or another player plugin overrides it.

**Why is a player button missing?** Controls appear only when the plugin, media type, permissions, browser, and selected skin support them.
