# Scheduler plugin

Scheduler runs recurring AVideo tasks such as scheduled releases, notifications, cache work, and plugin cleanup. Enabling the plugin in the UI is not enough: the server must call its runner regularly.

## Enable it in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins → Scheduler** and enable it.
3. Save any parameters required by the plugins that use scheduled tasks.

## Configure the server runner

This step requires the server administrator. Run the Scheduler script every minute with cron, using the real AVideo installation path:

```cron
* * * * * php /var/www/html/AVideo/plugin/Scheduler/run.php
```

Do not copy `/var/www/html/AVideo` unless that is the actual installation directory. Use the PHP CLI version compatible with the site and prevent duplicate scheduler entries.

## UI compared with cron

| Part | Purpose |
| --- | --- |
| Scheduler enabled in Plugin Manager | Makes scheduled plugin hooks available |
| Cron/system scheduler entry | Calls the runner every minute |
| Individual plugin settings | Decide which task runs and at what logical interval |

## Common questions

**Why do scheduled tasks never run?** Check the cron entry, exact PHP/path, permissions, CLI errors, and whether the Scheduler plugin is enabled.

**Why did a task run twice?** Look for duplicate cron entries or multiple servers calling the same site's Scheduler.

**How do I test it?** Run the same PHP command manually as the intended service user, inspect its output/logs, then confirm the expected task state in AVideo.
