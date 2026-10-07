# JustWatch feed plugin

The JustWatch plugin publishes a JSON feed of your videos for [JustWatch](https://www.justwatch.com/), the streaming guide. The plugin is free and included in AVideo. The feed is at:

```text
https://your-domain.com/plugin/JustWatch/feed.json.php
```

Replace `your-domain.com` with your site address. The feed works only while the plugin is enabled.

Enabling the plugin does not list your site on JustWatch. You must contact JustWatch and become a partner; they decide whether and how they use the feed.

## What the feed contains

- Your site name and URL, plus the app store links and app packages you enter.
- Up to 5000 active videos (unlisted videos are not included). Each one is listed as a **movie**, offered **free** in HD, with its title, description, duration, link and images, in English.
- Release year and crew, read from [video tags](VideoTags-Plugin) (see below).

If your offer is not free, or not a movie catalog, check with JustWatch before sending the feed.

## Before enabling

1. Go to **Admin Panel → Plugins**, enable **JustWatch**, and click **Edit parameters**.
2. Replace the example app links in `application_stores` and `application_packages` with **your own** apps, or remove them. The defaults are JustWatch's own apps.
3. Set `country_iso` (default `US`) and `currency` (default `USD`).
4. Optional, with the [VideoTags](VideoTags-Plugin) plugin: create a tag type for the release year and one for the cast, tag your videos, and set their IDs in `release_year_tag_type_id` (default 8) and `crew_members_tag_type_id` (default 5). Without a year tag, the current year is used. Every crew tag is listed as an actor.
5. **Save**, then open the feed URL in a private browser window and check it.

## Common questions

**Why is the title not on JustWatch?** A valid feed is only one part. JustWatch onboarding and review are done by JustWatch.

**Why is the year or cast wrong?** Check the tag-type IDs in the plugin and the tags on that video.

**Can I include paid packages?** Not with the current feed: every video is listed as free.

## Related catalog and sales plugins

| Plugin | Added value |
| --- | --- |
| [API](API-Plugin) | Connects AVideo metadata to other applications. |
| [Subscription](Subscription-Plugin) | Sells recurring packages. |
| [PayPerView](PayPerView-Plugin) | Sells individual titles. |
