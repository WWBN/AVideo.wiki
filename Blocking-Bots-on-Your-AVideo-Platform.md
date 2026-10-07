# Blocking bots on your AVideo site

AVideo can refuse requests from unwanted bots (scrapers, scanners, aggressive crawlers) before it opens the database or a session, so they cost almost nothing. It decides by the `User-Agent` header, the name each browser or program sends. You turn it on with two lists in `videos/configuration.php`.

This needs server access (**Advanced (server access needed)**). Bots can fake their `User-Agent`, so this stops only bots that identify themselves honestly.

## How it works

1. If the `User-Agent` contains a word from `$global['stopBotsList']` (upper or lower case does not matter), the request is stopped.
2. Unless it also contains a word from `$global['stopBotsWhiteList']`: then it is allowed (with at most 5 seconds of processing time).
3. Requests with no `User-Agent` are not checked.

A stopped request gets a short text page, for example:

```text
Bot Found [bot] 2026-01-31 10:00:00 Mozilla/5.0 (compatible; MegaIndexBot/1.0)
```

The word in brackets is the first word of the list that matched.

The check runs only for requests handled by AVideo (pages, API, video files sent through AVideo). Images and other files that Apache sends directly are not checked.

## Turn it on

1. Open a terminal on the server (SSH) and make a backup of the configuration file (it contains your database password, so keep the copy private):

   ```bash
   sudo cp /var/www/html/AVideo/videos/configuration.php /root/configuration.php.backup
   sudo nano /var/www/html/AVideo/videos/configuration.php
   ```

2. Find the line that contains `objects/include_config.php` (usually near the end) and paste these lines **just above it**:

   ```php
   $global['stopBotsList'] = array('headless', 'bot', 'spider', 'rouwler', 'Nuclei', 'MegaIndex', 'NetSystemsResearch', 'CensysInspect', 'slurp', 'crawler', 'curl', 'fetch', 'loader');
   $global['stopBotsWhiteList'] = array('google', 'facebook', 'bing', 'yahoo', 'yandex', 'twitter');
   ```

   Lines placed after `include_config.php` have no effect. Do not change anything else in the file.

3. Save (**Ctrl+O**, **Enter**, **Ctrl+X**) and check the file for mistakes:

   ```bash
   sudo php -l /var/www/html/AVideo/videos/configuration.php
   ```

   It must print `No syntax errors detected`. If not, fix the line or restore the backup: `sudo cp /root/configuration.php.backup /var/www/html/AVideo/videos/configuration.php`.

4. Test (replace `your-domain.com` with your site address):

   ```bash
   curl -A "MegaIndexBot/1.0" https://your-domain.com/
   curl -s -A "Mozilla/5.0 (compatible; Googlebot/2.1)" https://your-domain.com/ | grep -c "Bot Found"
   ```

   The first command must print `Bot Found [bot] ...`. The second pretends to be Googlebot, which is whitelisted; it must print `0` (the page was not blocked).

## Choose your lists

The example lists are a starting point. Adjust them for your site:

- `bot` also matches link-preview bots such as `Discordbot`, `TelegramBot`, `LinkedInBot` and `Slackbot`. If you want link previews in those apps, add `discord`, `telegram`, `linkedin` or `slack` to the whitelist.
- `curl`, `fetch` and `loader` also block command-line tools, uptime monitors and some apps that use them. Remove those words if a service you use stops working.
- To find which bots visit your site, look at the user agents in your web server's access log.

## Related options

- `$global['stopHeadRequests'] = 1;` (also above the `include_config.php` line) answers every `HEAD` request with an empty page, for all clients.
- AVideo also refuses, on its own, requests whose address contains many `;` characters, a trick used by some scrapers to bypass caches.

To turn bot blocking off, remove the two lines (or restore the backup).
