# Cache plugin

Cache stores generated page output for a limited time so repeated compatible requests require less PHP/database work. Do not enable it without testing signed-in, private, payment, and layout behavior.

## Configure it in the UI

1. Open **Admin → Plugins → Cache → parameters**.
2. Start with caching for signed-out users only.
3. Set a short `cacheTimeInSeconds`, save, and clear existing cache.
4. Test public pages, login/logout, comments, likes, private videos, purchases, and layout changes.
5. Increase the cache time only after the test is correct.

| Setting | Effect |
| --- | --- |
| `enableCachePerUser` | Creates separate cache entries per user; uses more cache and reduces sharing |
| `enableCacheForLoggedUsers` | Caches pages for signed-in users; test personalized/private data carefully |
| `cacheTimeInSeconds` | How long a cache entry remains valid |
| `cacheDir` | Directory used for cache files |
| `logPageLoadTime` | Writes timing information to the log for comparison |

## Common questions

**Why does an old page remain visible?** Clear cache and check `cacheTimeInSeconds` after content, layout, or permission changes.

**Why did view counts or dynamic controls update late?** Cached output can remain until expiration. Exclude/disable caching for workflows that require immediate state.

**Does cache increase server capacity by a fixed amount?** No. Improvement depends on the page, hit rate, database work, user personalization, storage, and traffic pattern. Measure before and after.
