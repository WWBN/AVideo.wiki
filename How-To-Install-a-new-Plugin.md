# Installing or updating an AVideo plugin

Plugins add optional features such as subscriptions, pay-per-view, advertising, live events, mobile access, and remote storage.

- **Free plugins** are already included in AVideo. You only enable and configure them.
- **Paid plugins** are add-ons from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). You download a ZIP file and install it as described below.

| Business goal | Plugins to explore |
| --- | --- |
| Grow the audience and library | [CDN](CDN-Plugin) and [CDN Storage](CDN-Storage) |
| Earn recurring or one-time revenue | [Subscription](Subscription-Plugin) and [Pay Per View](PayPerView-Plugin) |
| Sell advertising | [Advertising options](AVideo-Platform-Advertising) |
| Add live and interactive services | [Live](Live-Plugin), [Meet](Meet-Plugin), and [WebRTC](WebRTC-plugin) |

Install plugins only from the official marketplace or another source you trust: plugin code runs on your server and can access the database and files.

## Where plugins are managed

Open **Admin Panel** > **Miscellaneous** > **Plugins** (or Main Menu > **Admin Menu** > **Plugins**). The **Installed Plugins** tab lists every plugin on your server; the **Plugins Store** tab shows what is available in the marketplace.

Use the search box to find a name, description or category. The status buttons show **All**, **Enabled**, **Disabled** or **Deprecated** plugins. **Needs attention** appears when there is a pending database update, missing tables or a missing required plugin. Open **Categories** for additional filters; several selected categories must all match. **Clear filters** returns to the full list.

**Group by** organizes the list: **Status** (enabled first, then disabled), **Category**, **Free / Premium** or **No groups**. Deprecated plugins are always last, even if they are enabled. Click a group title to close or open it. Your browser remembers these choices. While you search or filter, every group stays open.

| Row appearance | What it means |
| --- | --- |
| Green switch and **On** | Enabled |
| Gray switch, **Off** and a gray-shaded row | Disabled; its saved settings and data are kept |
| Red-tinted row, red side stripe and **Deprecated** warning | No longer recommended; avoid enabling it for new setups. Deprecation is separate from On/Off: an old plugin may still be enabled |
| Locked **On** switch | Required by AVideo and always enabled; you can still edit its parameters |

The **Free** label means included in AVideo; **Premium** means distributed separately. The **Plugin guide** button opens this page, the **Setup guide** button beside each plugin's name opens that plugin's own guide, and **Help** starts a short tour of the controls.

![Find disabled and deprecated plugins, then open category filters](images/visual-guides/plugin-manager-filters.webp)

To repeat the demonstration: select **Disabled** to see gray Off rows, select **Deprecated** to check the warning, then return to **All**. Open **Categories** to narrow the list further. These filters do not enable or disable anything.

## Before installing

1. Read the plugin's page in the [Plugin Documentation Index](Plugin-Documentation-Index) and check what it requires.
2. Back up the database and the AVideo files.
3. Test on a staging site first when the plugin affects login, payments, storage, or video access.
4. Keep a paid plugin's ZIP private; do not share it.

## Download a purchased plugin

Sign in to the [marketplace](https://streamphp.com/marketplace/) with the account used for the purchase. Bought plugins are marked **Purchased** and have a **Download** button; you can download them again at any time, so a lost e-mail or receipt is not a problem. No **Download** button, or you cannot sign in? See [Sign in to the Marketplace](Marketplace-Login).

Install the ZIP as supplied: do not rename it, unpack and re-pack it, or mix files from different versions. Keep a copy of the ZIP and of the purchase record in a private backup.

## Method 1: upload the ZIP in AVideo

1. Open **Plugins** and select **Upload a Plugin**.
2. Select the plugin ZIP and wait until the upload finishes. AVideo extracts it into the `plugin/` folder.
3. Find the new plugin in the list. If a red **Install tables** button appears under its name, select it.
4. Turn on the switch next to the plugin name.
5. Select **Edit parameters**, configure it, and select **Save changes**.
6. Test the feature while signed out or in a private window.

What AVideo checks in the ZIP:

- It must contain one folder named like the plugin, with the main file inside: `PluginName/PluginName.php`.
- Hidden files, scripts such as `.sh` or `.py`, and paths outside that folder are refused.
- If a plugin with the same folder name already exists, **its folder is deleted and replaced** by the new one. Back up first.

### Addressing permission issues for plugin uploads

**Advanced (server access needed).** The upload works only when the web server user (`www-data`) can write to the `plugin` folder. If it cannot, the upload window shows **You need to make the plugin dir writable before upload**. Servers installed with the [Ubuntu 24.04/26.04 guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) or set up as in [Secure file permissions](Secure-File-Permissions) show this message on purpose: a web server that can write to `plugin` could also replace any plugin. Use Method 2 there, and do not run the command the window shows.

Never use `chmod 777`. The administrator can turn off plugin upload completely with `$global['disableAdvancedConfigurations']` in `videos/configuration.php`; then use Method 2.

<a name="method-2-uploading-the-unzipped-folder"></a>

## Method 2: copy the folder on the server (advanced, server access needed)

Use this method when the upload is disabled or fails, or when an uploaded update does not change the plugin version. Open a terminal on the server (SSH). Replace `PluginName.zip` with your file name and `/var/www/html/AVideo` with your AVideo folder if it is different.

```bash
cd /tmp
unzip PluginName.zip -d plugin-new
ls plugin-new
```

`ls` must show one folder named like the plugin (for example `VideoHLS`), containing a file with the same name plus `.php` (for example `VideoHLS/VideoHLS.php`).

If you are **updating**, first move the old folder out of the way, so old and new files are not mixed (its settings stay in the database):

```bash
sudo mv /var/www/html/AVideo/plugin/PluginName /tmp/PluginName-old
```

Then copy the new folder. The web server only needs to read it:

```bash
sudo cp -r /tmp/plugin-new/PluginName /var/www/html/AVideo/plugin/
sudo chown -R root:root /var/www/html/AVideo/plugin/PluginName
sudo chmod -R u+rwX,go+rX,go-w /var/www/html/AVideo/plugin/PluginName
```

The result must look like this:

```text
plugin/
└── VideoHLS/
    ├── VideoHLS.php
    └── ...
```

Then continue with step 3 of Method 1 (**Install tables**, switch, **Edit parameters**). If `unzip` is missing, install it with `sudo apt install -y unzip`.

## Plugins that need other plugins

Some plugins only work when another plugin is also enabled. The **Plugins** list shows this under each plugin name:

| What you see | Meaning | What to do |
| --- | --- | --- |
| No **Requires** or **Optional** line | No dependencies declared by the plugin | Nothing |
| ✓ **Requires**: *name* | Needs another plugin, and it is already enabled | Nothing |
| ⚠ **Requires**: *name* (in red) | Needs another plugin that is **not** enabled | Enable the plugin named there |
| **Optional**: *name* | Works without it. That extra feature only works if the other plugin is enabled. | Enable it only if you want that feature |

The same warning appears at the top of the plugin's settings window: **This plugin requires other plugins that are not enabled**, followed by the list.

Before disabling a plugin, check whether another plugin lists it under **Requires**.

## Updating a plugin

- **Free plugins** are updated together with AVideo when you update it (`git pull`). See [Update AVideo](How-to-Update-your-AVideo-Platform).
- **Paid plugins:** `git pull` does not update them. A yellow **Update Available: v...** label in the plugin list means a newer ZIP is in the [Marketplace](Marketplace-Login#download-a-plugin-you-bought). Download it and install it again with Method 1 or Method 2. Upload replaces the whole plugin folder; do not keep old and new files mixed.

After the new files are in place, the plugin list shows **Installed version (old), the files are version (new): run the update** under the plugin name, and **Needs attention** counts it. Select the **Update** button below that text to run its database update, or select **Update All Plugins** at the top of the list to update every plugin that needs it. These buttons do not download files; they only apply the database changes of files you already installed.

Saved settings stay after an update. Removing a plugin folder does not remove its database tables or saved settings.

## Common problems

| Problem | What to do |
| --- | --- |
| The upload finishes but the plugin does not appear in the list | The ZIP was refused or has the wrong layout. It must be `Name/Name.php`, not `Name/Name/Name.php`; download the original ZIP again. The exact reason is in the upload's answer, see [Check the AJAX Response](Check-Ajax-answer) |
| **You need to make the plugin dir writable** | Use Method 2. On a server set up as in [Secure file permissions](Secure-File-Permissions) this message is expected |
| The upload of an update says it is done, but the plugin keeps the old version | The web server could not replace the old folder (its files belong to another user). Use Method 2: move the old folder away, copy the new one, then select **Update** on the plugin. Reload the list with **Ctrl+F5** |
| The site's **Buy This Plugin** button opens an empty cart | That button only opens the Marketplace. Add the plugin there with **Add to cart**; see [Buy a plugin](Marketplace-Login#buy-a-plugin) |
| I lost the download link of a plugin I bought | Sign in to the Marketplace and use **Download**; see [Download a plugin you bought](Marketplace-Login#download-a-plugin-you-bought) |
| **Make sure you have the unzip app on your server** | Run `sudo apt install -y unzip` on the server |
| The switch cannot be changed | Select **Install tables** first if shown. A locked On switch means the plugin is always enabled (CustomizeUser, CustomizeAdvanced, Layout, PlayerSkins, Permissions, Scheduler, UserNotifications) |
| The site breaks after enabling a plugin | Turn the plugin off again, then read the AVideo log (Main Menu > **Admin Menu** > **Log file**); see [How to Find Errors](How-to-find-errors-on-AVideo-Platform) |
| Old settings remain after reinstalling the files | Settings are stored in the database, not in the files. See [Resetting a plugin](How-to-Reset-an-AVideo-Plugin) |

When asking for help, include the plugin name and version, the AVideo version, the installation method, and the first relevant log error. Do not attach paid plugin ZIP files or secrets.
