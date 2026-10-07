# Audit plugin

The Audit plugin records every change AVideo makes to its database (every insert, update and delete), with the date, the signed-in user and the IP address. It helps you find out who changed something and when. It is free and included in AVideo.

## Turn it on

1. Go to **Admin Panel → Plugins**, turn on **Audit**. If the row shows a red **Install tables** button, click it.
2. Click **Check Log** on the plugin row to see the records: **Class**, **Method**, **Statement**, **Format**, **Values**, **Created**, **User** and **IP**. Only administrators can open it.
3. Make a test change (for example edit a video title) and check that it appears.

## Good to know

- **The table grows fast**: every database write is recorded, except cache and rate-limit writes. Watch your database size.
- **Old records:** if **Edit parameters** on the plugin row shows `autoDeleteAuditOlderThanDays`, records older than that number of days are deleted when an administrator browses the site (once per session). If the option is not shown, nothing is deleted automatically.
- **The records contain sensitive data**: the **Values** column holds the data that was saved, which can include e-mail addresses and stored password hashes. Give administrator access only to people you trust.
- It records only changes made through AVideo. It does not record SSH, direct database or web-server changes; use your server logs for those.

## Delete old records by hand, Advanced (server access needed)

Back up the database first ([How to make a backup](How-to-make-a-backup)). Open a terminal on the server (SSH) and run (replace `your_database_name` with the value of `$mysqlDatabase` in `/var/www/html/AVideo/videos/configuration.php`; `90` keeps the last 90 days):

```bash
sudo mysql your_database_name -e "DELETE FROM audit WHERE created < NOW() - INTERVAL 90 DAY;"
```

If your MySQL `root` user has a password, use `mysql -u root -p your_database_name -e "..."` instead.

Related: [Security and incident response](AVideo-Platform-Security-Releases), [MaintenanceMode](MaintenanceMode-Plugin).
