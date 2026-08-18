# JustWatch feed plugin

The JustWatch plugin generates a partner feed at:

```text
https://YOUR-SITE/plugin/JustWatch/feed.json.php
```

It describes supported AVideo titles, links, packages, currency/country and metadata for a JustWatch integration. Enabling it does not automatically list a site on JustWatch; a separate commercial/partner agreement and validation may be required.

## Before enabling

- Open **Admin → Plugins → JustWatch → parameters**.
- Confirm you are authorized to distribute every title and territory represented.
- Create consistent tags for release year and crew, then set the corresponding tag-type IDs.
- Configure `country_iso`, `currency`, application stores and packages accurately.
- Test the feed while signed out and verify it does not expose private/unlisted content.

## Common questions

**Why is the title not on JustWatch?** A valid feed is only one part of onboarding, ingestion and review.

**Why is metadata blank/wrong?** Check the configured tag-type IDs and the tags assigned to that video.

**Can I include paid packages?** Only describe offers that really exist and match the country/currency/link shown to the viewer.

## Related catalog and sales plugins

| Plugin | Added value |
| --- | --- |
| [API](API-Plugin) | Connects AVideo metadata to other applications. |
| [Subscription](Subscription-Plugin) | Sells recurring packages. |
| [PayPerView](PayPerView-Plugin) | Sells individual titles. |
