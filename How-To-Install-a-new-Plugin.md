# Installing or updating an AVideo plugin

Plugins add optional features such as subscriptions, pay-per-view, advertising, live events, mobile access, and remote storage. Availability and licensing vary; use the [Plugin Marketplace](https://streamphp.com/marketplace/) for current products.

| Business goal | Plugins to explore |
| --- | --- |
| Grow the audience and library | [CDN](CDN-Plugin) and [CDN Storage](CDN-Storage) |
| Earn recurring or one-time revenue | [Subscription](Subscription-Plugin) and [Pay Per View](PayPerView-Plugin) |
| Sell advertising | [Advertising options](AVideo-Platform-Advertising) |
| Add live and interactive services | [Live](Live-Plugin), [Meet](Meet-Plugin), and [WebRTC](WebRTC-plugin) |

Install plugins obtained from the official project or another source you trust: plugin code runs on your server and may access the database and files.

## Before installing

1. Confirm that the plugin supports your current AVideo version and required PHP extensions.
2. Read its documentation, price/license terms and dependencies.
3. Back up the database and application files.
4. Test on a staging site when the plugin affects login, payments, storage or video access.
5. Keep the downloaded ZIP private when it contains licensed code.

Commercial plugins are available from the [AVideo marketplace](https://streamphp.com/marketplace/). A purchase appearing in your account does not automatically install it on your server.

## Download a purchased plugin

After a successful purchase, open the plugin in your Marketplace account and use its **Download** button to save the ZIP file. Some commercial plugin files may be protected or encrypted to protect the source code; install the complete ZIP as supplied instead of trying to edit, rename, or combine its files.

Keep the original download and purchase record in a private backup. If a download button is missing, first confirm that you are signed in to the same Marketplace account used for the purchase.

## Method 1: upload through AVideo

1. Sign in as an administrator and open **Plugins**.
2. Use the plugin upload/install control and select the original ZIP.
3. Wait for extraction to finish; do not refresh during the upload.
4. Find the new plugin, activate it and open **Edit parameters**.
5. Configure it, save, and test the feature while signed out or in a private window.

The server needs ZIP support and temporary write access for this method. On Debian/Ubuntu, an operator may install the `unzip` package if it is missing:

```bash
sudo apt update && sudo apt install -y unzip
```

Do not make the whole application permanently writable merely to upload a plugin.

## Method 2: install the folder on the server

Extract the ZIP in a temporary location, inspect its contents, and place the resulting plugin folder under AVideo's `plugin/` directory. A common installation path is `/var/www/html/AVideo/plugin/`, but use the real AVideo directory on your server. The main file normally has the same name as its folder, for example:

```text
plugin/
└── VideoResolutionSwitcher/
    ├── VideoResolutionSwitcher.php
    └── ...
```

Preserve the ownership and permissions used by the rest of your AVideo source. Plugin source normally needs to be readable by the web server, not writable by every user. Exact owner/group values depend on how the site is deployed, so copy them from an existing working plugin rather than blindly applying recursive `chown` or `chmod` commands.

## Plugins that need other plugins

Some plugins only work when another plugin is also enabled. The **Plugins** list shows this under each plugin name:

| What you see | Meaning | What to do |
| --- | --- | --- |
| **No dependencies** | Works alone | Nothing |
| ✓ **Requires**: *name* | Needs another plugin, and it is already enabled | Nothing |
| ⚠ **Requires**: *name* (in red) | Needs another plugin that is **not** enabled | Enable the plugin named there |
| **Optional**: *name* | Works without it. That extra feature only works if the other plugin is enabled. | Enable it only if you want that feature |

The same warning appears at the top of the plugin's settings window: **This plugin requires other plugins that are not enabled**, followed by the list.

Before disabling a plugin, check whether another plugin lists it under **Requires**.

## Updating an existing plugin

1. Back up its saved parameters and files.
2. Disable it if its documentation requires this.
3. Replace the complete plugin folder with the new complete release; do not mix selected old and new files.
4. Preserve no local edits unless you deliberately maintain them and have reviewed the update diff.
5. Reload the Plugin Manager, run any requested update, reactivate and test.

Do not delete a working plugin folder until the backup and replacement archive have been verified. Removing a folder does not necessarily remove its database data, and reinstalling files does not necessarily reset its saved parameters.

## Common problems

**The plugin does not appear:** verify the folder nesting and main filename. A frequent mistake is `plugin/Name/Name/Name.php` instead of `plugin/Name/Name.php`.

**Upload says permission denied:** check the exact upload/temp/plugin path reported by the log and compare its owner and permissions with a working installation. Avoid `chmod 777`.

**The page becomes blank after activation:** disable the plugin, inspect `videos/avideo.log`, and confirm version and PHP dependencies.

**Old settings remain after reinstalling files:** plugin configuration is stored separately. See [Resetting a plugin](How-to-Reset-an-AVideo-Plugin), and back up before resetting it.

**A paid plugin asks for activation:** confirm the marketplace account, license/domain rules and server access required by that plugin. Never send license keys in a public ticket.

When asking for help, include the plugin name/version, AVideo version, installation method and the first relevant log error. Do not attach licensed ZIP files or secrets.
