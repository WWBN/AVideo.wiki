# Technical plugin framework

Audience: developers. Baseline reviewed: 2026-10-29. [Plugin catalog](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-Index).

## Loading and ownership

`AVideoPlugin::loadPlugin($name, $forceReload = false)` normalizes the plugin name and loads its class file from `plugin/<name>/<name>.php`. `loadPluginIfEnabled()` adds the enabled-state decision. Loading a class and enabling its behavior are different operations.

`PluginAbstract` supplies the contract and defaults; `objects/plugin.php` supplies plugin registry/dependency types. Installed plugin data is tracked through the `plugins` table, including UUID, directory, status, version and serialized settings. Some plugins have independent repositories and are distributed separately. The documentation remains in this wiki while linking back to each actual source owner.

Use the [source references](https://github.com/WWBN/AVideo/wiki/Technical-Reference-Index) for exact signatures; preserve external/community plugins when changing shared dispatch behavior.

## Hook families

| Family | Examples | Meaning |
| --- | --- | --- |
| Page assets and markup | `getHeadCode`, `getFooterCode`, `getHTMLBody` | Add content at defined render stages |
| Navigation and presentation | `getHTMLMenuLeft`, `getPluginMenu`, `getFirstPage` | Supply navigation/admin links or a first-page implementation |
| Video lifecycle | `onNewVideo`, `onUploadIsDone`, `onEncoderNotifyIsDone`, `afterNewVideo` | React to distinct stages, not interchangeable completion events |
| Account/access integration | `userCanUpload`, `userCanWatchVideo`, `getDynamicUserGroupsId` | Contribute capability/group/access decisions |
| Live callbacks | `on_publish`, `on_publish_done` | React to publish/session events from the live integration |
| Periodic work | `executeEveryMinute`, `executeEveryHour`, `executeEveryDay`, `executeEveryMonth` | Run through scheduled dispatch |
| Media delivery | `modifyURL`, `xsendfilePreVideoPlay` | Participate in URL/file delivery |

Hook dispatchers differ in how they combine results. Read the specific dispatcher before assuming the first, last, boolean or merged result wins. An override can also be intentionally empty; the generated inventory records its existence, not a guarantee of behavior.

## Settings

`getEmptyDataObject()` constructs defaults. `PluginAbstract::getDataObject()` merges them with stored settings and adjusts structured option definitions/types. `getDataObjectHelper()` exposes field descriptions supplied with `addDataObjectHelper()`.

The plugin manager's **Edit parameters** window (`view/managerPlugins_body.php`, styles `view/css/pluginParametersForm.css`) is built in the browser by `jsonToForm()` in `view/js/form2JSON.js` from the `data_object`, `data_object_helper` and `data_object_info` (`getDataObjectInfo()`: the advanced/experimental/deprecated lists) that `objects/pluginsAvailable.json.php` sends for each plugin. The value shape picks the control: boolean → switch, number → number input, string or `null` → text input (a textarea when it has line breaks or more than 120 characters), `{type: 'textarea', value}` → textarea, `{type: {key: label} or [labels], value}` → select, `{type: '<input type>', value}` → that input (unknown types such as `encrypted` → text), and anything else (arrays, other objects) → read-only, editable only in the **Code** tab. A `avideoPluginHTML_*` string is shown as written and is not sent back; a `avideoPluginDescription` helper entry becomes the intro box. The plugin's `getDescription()` (the `description` of the row, passed as the fourth `jsonToForm()` argument) is shown above the settings, and the title shows on/off, Free/Premium and version (`pluginParamsModalMeta()`). A setting without a helper name gets a plain-text label made from its key (`pluginParamHumanizeKey()`: `hidePrivateVideos` → "Hide private videos", known acronyms such as URL/CSS/RTMP stay in capitals); the key is shown next to any label that differs from it. Each row has the name, key, badges and description on the left and the control on the right; multi-line and read-only values use the whole width, and on small screens the control goes below the name (switches stay on the right). Advanced, experimental and deprecated settings are hidden until their **Show ... Options** toggle is on; the search box looks in every setting. `formToJson()` starts from a copy of the data object and replaces only the edited values, keeping keys, order and value types. Saving posts it to `objects/pluginAddDataObject.json.php`; from the **Code** tab the text is sent as typed, and an empty text is the documented reset. `createTable()`/`jsonToFormElements()` in `admin/functions.php` are a separate PHP renderer for the fixed admin settings pages (`admin/live.php`, `payments_settings.php`, `socialLogin_settings.php`, `monetize_*`, `general_settings_*`, `backup.php`); they use the same plugin texts (`getAdminPluginFieldTexts()`: `getDataObjectHelper()` and `getDataObjectInfo()`), the same readable label (`getAdminPluginFieldLabel()`, the PHP copy of `pluginParamHumanizeKey()`; change both together) and the same row layout (styles in `view/css/adminLayout.css`). A description given in the page's `$filter` wins over the helper. Without a `$filter`, advanced/experimental/deprecated rows are hidden behind a **More options** button (`view/js/adminSettings.js`); they stay in the form and in `pluginsList`, so a save keeps their values. With a `$filter` every listed row is shown, with its badge. Regression rules: `tests/plugin-parameters-form.test.cjs` and `tests/Unit/AdminPluginSettingsTest.php`.

The plugin list itself (styles `view/css/managerPlugins.css`) is one DataTable with paging off: every plugin row stays in the DOM and `applyPluginFilters()` hides rows (`hidden` class) for the search box, the status buttons (All/Enabled/Disabled/Needs attention) and the category buttons (`PluginTags`; every selected one must match). It runs again after every draw, so a sort or reload keeps the filters. Cell HTML is built only for the `display` render type, because the switch formatter enables an on-by-default plugin (`AVideoPlugin::getPluginsOnByDefault()`) that is still off. Contracts other code relies on: the switch is `#enable<uuid>.pluginSwitch` with `data-pname`; the edit button is `.command-edit[data-pname]` (WWBNIndex removes its own); `tooglePluginDescription(el)` toggles the `pluginDescription` class on the parent of `el` (the Scheduler description calls it); a plugin's `getPluginMenu()` HTML is shown only while it is active. `processShow()`/`totalVisible()` remain as aliases of `applyPluginFilters()`.

The Visual form validates both plain numbers and structured `{type: 'number', value}` inputs. A stored value that the declared input type cannot represent falls back to text; an untouched `null` remains `null`. Boolean-valued selects retain booleans when switching between `true` and `false` options, while selects with array/object values are read-only. CR-only and CRLF text keep their original line endings when untouched. The immediate post-save grid cache preserves submitted setting order and special keys, retaining display-only section headings in their original positions. Boolean switches keep a visually hidden native checkbox in the Tab order, with a visible focus outline; Space toggles it.

`AVideoPlugin::getObjectData()` is an alias into the plugin data path; enabled-only accessors should be distinguished from unconditional loading. The `createTable()` administration helper builds existing plugin configuration UI rather than requiring a custom renderer for every field.

A generated field table records literal source assignments. It does not execute the constructor, resolve branches, expand globals or expose saved installation values. Inspect runtime consumers for the effective behavior.

The list also offers a dedicated Deprecated status filter, using the existing `isDeprecated` field from `Plugin::getAvailablePlugins()`. Categories are inside a collapsible group. The On/Off control keeps the existing `.pluginSwitch`, UUID-based ID and delegated change handler; `.plugin-toggle` normalizes its track to 42×24 CSS pixels across themes. Native checkboxes stay in the Tab order, with Space activation and a focus outline. Required plugins show checked, disabled controls with a lock; plugins needing tables show a disabled control with an explanation. `.plugin-row-disabled` and `.plugin-row-deprecated` style the whole row independently, with deprecation taking visual precedence. Failed switch requests restore the previous checked value and release the loading overlay. The help tour is `view/managerPlugins.help.json`; Plugin guide links to the basic installation page.

Each row and the title of its **Edit parameters** window show a **Setup guide** link (`pluginGuideLink()`) when the row has a `wikiURL`. `Plugin::getWikiURL($dir)` builds it from `Plugin::$wikiGuides` in `objects/plugin.php`, keyed by plugin folder, so premium plugins get the link without a release of their own. Customer-specific, test and unsold plugins are not in the list. For rows with a guide, `pluginDescriptionHTML()` removes the wiki **Help** link that many `getDescription()` texts carry, so the link is not repeated; other links stay. A new public or Marketplace plugin needs its wiki page, a row in `Plugin-Documentation-Index` and an entry in `$wikiGuides`; `tests/Unit/PluginDistributionTagsTest.php` fails for a core plugin without one. Rendering rules: `tests/plugin-manager-guide-link.test.cjs`.

## Dependencies

`getPluginDependencies()` returns `PluginDependency` declarations used by shared dependency-warning UI. A declaration marked optional is different from a mandatory prerequisite. A literal `AVideoPlugin::getObjectData()` or `loadPlugin()` call is a runtime reference and does not automatically prove a hard dependency.

## Schema lifecycle

Plugin SQL is owned by that plugin. `PluginAbstract::updateScript()` discovers versioned `updateV*.sql` files and compares versions through the plugin framework. Plugins can override update logic. Read the actual implementation and installed state before discussing automatic installation or migration behavior.

Released migrations are historical records. New schema changes need a new migration and compatibility with upgraded-in-place installations. Do not run every historical SQL file manually as a diagnostic step.
