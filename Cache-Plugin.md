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

## Delete old cache files every day (Advanced (server access needed))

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

How much faster the site gets depends on the pages and the traffic; turn on `logPageLoadTime` to measure.
