# MaintenanceMode plugin

MaintenanceMode is a free plugin that shows visitors a "we'll be back soon" page while you work on the site. Administrators keep using the site normally. Pages that stay open show a yellow bar with the message at the bottom.

## What visitors see

While the plugin is on, visitors who are not administrators get the maintenance page instead of:

- the home page, the channel pages, the channels list and the trending page;
- video pages, if `stopVideo` is on (default);
- RSS and other feeds, if `stopFeed` is on (default). Feeds are blocked for administrators too.

The login page is not blocked, so administrators can still sign in.

## Turn it on

1. Open the left menu → **Plugins**, find **MaintenanceMode** and click **Edit parameters**.
2. Set the options (below) and click **Save changes**.
3. Turn the plugin on.
4. Open your site in a private window to see what visitors see.
5. When you finish, turn the plugin off. The countdown does **not** turn it off for you.

| Option | What it does |
| --- | --- |
| `text` | The message. `{email}` is replaced with your site's contact e-mail. |
| `endIn` | Date and time shown in the countdown (format `2026-12-31 18:00:00`). |
| `hideClock` | Hides the countdown. |
| `backgroundImageURL` | Background picture of the maintenance page. |
| `facebookLink`, `twitterLink`, `googleLink`, `discordLink` | Social buttons on the maintenance page (empty = hidden). |
| `stopVideo` | Also block video pages. On by default. |
| `stopFeed` | Also block feeds. On by default. |
| `redirectHere` | Send visitors to another web address instead of showing the maintenance page. |

## Common problems

| Problem | What to do |
| --- | --- |
| I am locked out | Open `https://your-site.com/user` (replace `your-site.com` with your domain), sign in with an administrator account, then turn the plugin off in **Plugins**. |
| Visitors still see old pages | A CDN or the browser may be serving cached pages. Clear the CDN cache and test in a private window. |
| The plugin description says "Maintenance Mode is disabled on this site" | Advanced settings are disabled in this site's configuration file. The home, channel and trending pages are then not blocked; only `stopVideo` and `stopFeed` still work. |

Maintenance mode is not a security tool. If your site was hacked, block traffic at the server or firewall instead.

See also: [Scheduler](Scheduler-Plugin) · [Audit](Audit-Plugin)
