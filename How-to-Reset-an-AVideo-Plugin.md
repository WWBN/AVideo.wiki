# Resetting an AVideo plugin

Reset a plugin only when its saved parameters are damaged or you deliberately want to return to defaults. A reset removes configuration; it does not repair missing plugin files or database tables.

## Before resetting

1. Make a current [backup](How-to-make-a-backup).
2. Take screenshots or copy the plugin's current parameters to a private place.
3. Note any credentials, webhooks and callback URLs. Do not put secrets in a support ticket.
4. Try disabling and enabling the plugin first if the problem began after a temporary error.

## Reset one plugin from the interface

1. Sign in as an administrator and open **Plugins**.
2. Find the plugin and open **Edit parameters**.
3. Copy the current value from the **Code** tab as a backup.
4. Clear the saved parameter data and save.
5. Reopen the plugin settings. AVideo should recreate its default parameters.
6. Configure the plugin again and test it while signed out or in a private browser window.

The **Code** tab contains the plugin's saved configuration data; it is not the plugin's PHP source code. Never paste untrusted HTML or JSON there.

## Recovery from the command line

If the administration page cannot be used, an operator with shell access can run:

```bash
cd /var/www/html/AVideo/install
php resetPlugins.php
```

The script currently offers:

1. Reset the saved parameters of **all** plugins.
2. Reset only the saved parameters of **CustomizeUser**.
3. Delete all plugin records, which also deactivates the plugins.

Choose option 2 when only CustomizeUser is broken. Options 1 and especially 3 affect the entire site and should be used only after a database backup. The script also clears the AVideo cache.

## Common questions and problems

- A missing or incompatible plugin file: update or reinstall the correct version.
- A database migration error: inspect the update and database logs.
- A license, API key or third-party account problem: verify it with that provider.
- A theme or browser-cache problem: test another browser and clear the relevant cache.
- A plugin conflict: enable plugins one at a time to identify the combination.

If the site stops loading after changing one plugin, include that plugin's name, the time of the change and the first relevant error from `videos/avideo.log` when requesting help.
