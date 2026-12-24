# Cache plugin

The Cache plugin saves the pages AVideo generates and serves the saved copy to the next visitors for a while, so the server does much less work when many people visit at once. The plugin is free and included in AVideo.

## What is cached

- Pages for signed-out visitors.
- The home page, also for signed-in users (a separate copy per user).
- Other pages for signed-in users only if **enableCacheForLoggedUsers** is on.
- Video pages and live pages are never served from this page cache.

## Configure it

1. Open **Plugins** (left menu), enable **Cache**, and click **Edit parameters**.
2. Start with the defaults (signed-out visitors only, `cacheTimeInSeconds` = `600`, 10 minutes).
3. Click **Clear Cache Directory** in the left menu.
4. Test the home page, categories, sign in and out, comments, private videos and purchases.
5. Change one setting at a time and test again.

| Setting | What it does |
| --- | --- |
| `cacheTimeInSeconds` | How long a saved copy is used. Default `600`. Other AVideo caches use the same time. |
| `enableCacheForLoggedUsers` | Also cache pages for signed-in users. Test personal pages carefully. Off by default. |
| `enableCachePerUser` | Keep a separate copy per visitor session. Uses more disk and helps less. Off by default. |
| `cacheDir` | Folder for cache files. Default `videos/cache/`. |
| `logPageLoadTime` | Writes page load times to the log, to compare before and after. |
| `deleteStatisticsDaysOld` | Used by the **Delete Old Statistics** button. Default `180` days. |

**Delete Old Statistics** (on the **Cache** row) permanently deletes video view statistics older than `deleteStatisticsDaysOld` days, to keep the database small. It cannot be undone.

## Automatic cleanup of CachesInDB

**Can AVideo clean this table automatically?** Yes. When the [Scheduler](Scheduler-Plugin) runs, the Cache plugin removes up to 5,000 entries older than one day and separately removes expired entries in batches. You do not need to schedule a full cache clear.

1. In **Admin Panel → Plugins**, check that **Cache** and **Scheduler** are both enabled.
2. Check **Admin Panel → Health Check** for the Scheduler status. The server must [run the Scheduler every minute](Scheduler-Plugin#install-the-cron-job-required). **Run now** only runs it once and can make the status look active for 10 minutes.
3. If you use an older installation, [update AVideo and apply pending plugin updates](How-to-Update-your-AVideo-Platform). Cache **10.0** added batch cleanup of expired entries. Later AVideo updates also improved how cached pages expire.

Search for **Scheduler plugin** and expand its description. The green **found** message means the Scheduler ran recently. In Docker, you may also see the setup reminder because the job runs from a different crontab. Check the existing job before adding another one.

![Installed Plugins showing Scheduler switched on and the green status message below the cron instructions](images/visual-guides/cache-scheduler-status.png)

**Can I empty the table at any time?** Yes. Use **Clear Cache Directory** in the admin menu. This clears the database cache along with other cached data. Your videos, accounts and settings stay intact. AVideo rebuilds cached data as people visit, so the first requests may be slower and server load may rise temporarily. On a busy site, choose a quieter time if possible.

If you manage the database directly, empty the rows and keep the table structure. Avoid **Delete Old Statistics** for this task. It permanently removes older view statistics.

**Why is the table still large?** AVideo sets no fixed limit in GB for this table. New entries can arrive faster than cleanup removes old ones. Compare the row count over time with disk usage. [InnoDB can reuse freed space](https://dev.mysql.com/doc/refman/8.4/en/innodb-file-space.html) without immediately shrinking the file. If rows keep accumulating, check the Scheduler logs for errors and include your AVideo and Cache versions when reporting the problem.

## Delete old cache files every day

This optional job cleans **files on disk**. The Scheduler handles the database table separately.

The plugin description recommends a daily job that deletes cache files older than 3 days. Open a terminal on the server (SSH) and paste:

```bash
( sudo crontab -u www-data -l 2>/dev/null | grep -v 'plugin/Cache/crontab.php'; echo "0 2 * * * php /var/www/html/AVideo/plugin/Cache/crontab.php" ) | sudo crontab -u www-data -
sudo crontab -u www-data -l
```

This adds the job (every day at 02:00) to the web server user's schedule without touching your other jobs; the second command shows the schedule so you can check it.

## Common problems

| Problem | What to check |
| --- | --- |
| An old version of a page is still shown | Click **Clear Cache Directory**, or wait `cacheTimeInSeconds`. |
| A signed-in user sees someone else's details | Turn off `enableCacheForLoggedUsers` and click **Clear Cache Directory**. |
| View counts, likes or menus update late | Expected for cached pages; lower `cacheTimeInSeconds`. |
| The disk fills with cache files | Add the daily job above. |
| The `CachesInDB` database table keeps growing | [Check automatic cleanup and the Scheduler](#automatic-cleanup-of-cachesindb). |

How much faster the site gets depends on the pages and the traffic; turn on `logPageLoadTime` to measure.
