# Resetting an AVideo plugin

Resetting a plugin erases its saved settings (the values you changed in **Edit parameters**) so it goes back to its default values. Do it only when the saved settings are damaged or you deliberately want the defaults. A reset does not repair missing plugin files or database tables, and it does not delete the plugin's other data.

## Before resetting

1. Make a current [backup](How-to-make-a-backup).
2. Take screenshots or copy the plugin's current settings to a private place.
3. Note any credentials, webhooks, and callback URLs; you will need to enter them again. Do not put secrets in a support ticket.
4. If the problem began after a temporary error, first try turning the plugin off and on again.

## Reset one plugin from the interface

1. Sign in as an administrator and open **Admin Panel** > **Miscellaneous** > **Plugins**.
2. Find the plugin and select **Edit parameters**.
3. Open the **Code** tab. It shows all the saved settings as text.
4. Copy all the text and save it in a private file. This is your backup of the settings.
5. Delete all the text in the **Code** tab and select **Save changes**.
6. Select **Edit parameters** again. The plugin now shows its default values.
7. Configure the plugin again and test it while signed out or in a private browser window.

The **Code** tab contains the plugin's saved settings; it is not the plugin's program code. To restore your backup, paste the saved text back into the **Code** tab and select **Save changes**. Never paste text from an untrusted source there.

## Recovery from the command line (advanced, server access needed)

Use this when the administration pages cannot be opened, for example after a wrong setting in CustomizeUser locks everyone out. Open a terminal on the server (SSH) and run (replace `/var/www/html/AVideo` if AVideo is in another folder):

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php resetPlugins.php
```

The script asks you to choose an option:

1. **Reset all plugins Parameters** — erases the saved settings of **all** plugins.
2. **Reset CustomizeUser Plugin Parameters only** — erases only the CustomizeUser settings (sign-up, sign-in, and user options).
3. **Reset all plugins (Will also inactivate the plugins)** — deletes every plugin record: all settings are erased and all plugins are turned off.

Type the number and press Enter. Any other answer exits without changing plugins. The script always clears the AVideo cache folder, even when you exit.

Choose option 2 when only CustomizeUser is broken. Options 1 and especially 3 affect the entire site; use them only after a database backup. After option 3, open **Plugins** and turn on again every plugin you use.

## Common questions and problems

| Problem | What to do instead of a reset |
| --- | --- |
| A missing or incompatible plugin file | Update or reinstall the correct version, see [Install a Plugin](How-To-Install-a-new-Plugin) |
| The plugin shows **run the update** | Select its **Update** button or **Update All Plugins** |
| A red **Install tables** button | Select it to create the plugin's tables |
| A license, API key, or third-party account problem | Check it with that provider |
| A theme or browser-cache problem | Select **Clear Cache Directory** and test in another browser |
| A plugin conflict | Turn plugins off one at a time to find the combination |

If the site stops loading after changing one plugin, include that plugin's name, the time of the change, and the first relevant error from the AVideo log when requesting help. See [How to Find Errors](How-to-find-errors-on-AVideo-Platform).
