# WWBNIndex plugin

WWBNIndex submits your AVideo site to [SearchTube](https://searchtube.com/), the video search engine of WWBN, so your videos can be found there. The plugin is free and included in AVideo, and its description marks it as a **Beta version**.

It does not submit your site to Google or Bing. For those, see the [site indexing guide](Indexing-your-AVideo-Platform-instance).

## Before enabling

- Your site must be reachable from the internet with a real domain name. It does not work on `localhost` or on an IP address.
- An account is created on WWBN with your site title and the site contact **E-mail** (**Site Configurations → Regular Configuration**). Make sure that address is correct, because a verification code is sent to it.
- Your site's public content, title, logo and icon are used by SearchTube.

## Set it up

All actions are buttons on the WWBNIndex row in **Admin Panel → Plugins** (this plugin has no **Edit parameters**). Refresh the page if a button seems not to work.

Use an administrator account and open the panel at your site's configured address. The action endpoints reject non-administrators and browser requests from untrusted domains. If your session expires, sign in again and reload the panel before retrying.

1. Enable **WWBNIndex**.
2. Click **Authenticate**. An account is created for your site.
3. Click **Verify Email** and enter the code sent to your site contact e-mail.
4. Click **Submit Index** and confirm.
5. The status changes to **In Review**, then to **Approved** (active) or **Index Inactive**. If it shows **Index Inactive**, click it to read the terms and submit again.

Other buttons:

- **Unindex** removes your site from the index.
- **Request Reset** requests new keys if the connection between your site and WWBN breaks.
- **Pending Account** means the WWBN account is not active yet.

## Common questions

**"Site not accessible"?** Your site is on `localhost`, an IP address, or cannot be opened from the internet.

**Why is the site not visible immediately?** Each site is reviewed before it is indexed.

**Can I remove my site later?** Yes, click **Unindex**. Disabling the plugin also attempts to unindex an already indexed site, depending on its WWBN status. If the request fails, confirm the status in WWBN before assuming the site was removed.

## Related discovery plugins

| Plugin | Added value |
| --- | --- |
| [Video Tags](VideoTags-Plugin) | Adds useful keywords to organize and describe content |
| [JustWatch](JustWatch-Plugin) | Publishes a feed for the JustWatch streaming guide |
| [Notifications](Notifications-Plugin) | Brings existing viewers back when content is published |
