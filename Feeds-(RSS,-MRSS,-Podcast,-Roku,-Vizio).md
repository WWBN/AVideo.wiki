# Feeds (RSS, MRSS, Podcast, Roku, Vizio)

AVideo can generate several machine-readable feeds of your videos, so third-party apps, podcast
directories, TV platforms, and search engines can list your content automatically. All feeds are
built from the same engine (`feed/index.php`) and support the same set of filters (whole site,
one channel, one category, or one playlist/program) — only the output *format* changes.

This page explains what feeds exist, how to build the URL for each scope, and the query
parameters you can combine.

## Feed formats available

| Format | Clean URL | Query-string form | Typical use |
| --- | --- | --- | --- |
| RSS 2.0 + iTunes podcast tags | `/rss` | `/feed?` (or any URL below without `mrss`/`roku`/`vizio`) | Podcast apps, RSS readers, Apple Podcasts, Spotify |
| Media RSS (MRSS) | `/mrss` | `...&mrss=1` | Video aggregators/players that understand `media:content` |
| Roku Direct Publisher JSON | `/roku.json` | `...&roku=1` | Roku channel content feed |
| Roku Search JSON | `/roku.search.json` | `...&rokuSearch=1` | Roku universal search |
| Vizio JSON | `/vizio.json` | `...&vizio=1` | VIZIO SmartCast content feed |

All of the clean URLs above are rewritten internally to `feed/index.php` (see `.htaccess`), so
`https://yoursite.com/rss` and `https://yoursite.com/feed/index.php` return the same content.

> Podcast apps only understand the RSS format (`/rss`). Roku/Vizio JSON feeds are for those
> specific platforms, not for podcast directories.

## Scope: whole site, channel, category or playlist

By default a feed lists every viewable video on the site, most recent first. You can narrow it
down with the parameters below (combine with any format above):

> Videos protected by a video password, and videos that require a
> [mandatory playback group](Playback-Access-Rules), never appear in any feed. Feeds give apps the
> media file itself and cannot ask for the password, so those videos are only watchable on the site.

### Whole site

```
https://yoursite.com/rss
https://yoursite.com/roku.json
```

### One channel

```
https://yoursite.com/channel/{channelName}/rss
https://yoursite.com/channel/{channelName}/feed
https://yoursite.com/channel/{channelName}/mrss
https://yoursite.com/channel/{channelName}/roku.json
```

`{channelName}` is the channel's identification (visible in the channel URL). Only that user's
videos are listed, the channel's own name/photo/about text are used for the feed's title,
image and description.

You can also do this with a query parameter on any base URL:

```
https://yoursite.com/rss?channelName={channelName}
```

### One category

Add `catName` with the category's **clean name** (the slug used on `/cat/{clean_name}`):

```
https://yoursite.com/rss?catName=default
https://yoursite.com/roku.json?catName=default
```

- `catName` can be repeated as an array (`catName[]=a&catName[]=b`) to combine categories.
- `doNotShowCatChilds=1` excludes videos from child categories (children are included by default).
- `doNotShowCats=1` inverts the filter: every category **except** the one(s) listed in `catName`.

The categories admin page also has a button to copy the feed URL for a given category.

### One playlist/program

Turn a [Program (Playlist)](<Program-(Playlist)-to-series>) into its own feed with `program_id`:

```
https://yoursite.com/rss?program_id=123
```

The playlist's videos are returned in the order configured for the program/series, using the
playlist name and description for the feed metadata. Go to **My Channel > Program** tab to get a
ready-made link/button for this instead of building the URL by hand.

If the ordinary feed opens but a program feed returns HTTP 500, check the server's PHP
error log. Older installations may report `Class "PlayList" not found`: update the core
feed entry point to a revision that explicitly loads the playlist dependency. This fix
applies to both fresh and cached program feeds and keeps playlist access checks in place.
An HTTP 200 from the ordinary feed alone does not verify a program feed.

### Tag

```
https://yoursite.com/rss?tags_id=12
```

(requires the `VideoTags` plugin)

## Other useful parameters

| Parameter | Effect |
| --- | --- |
| `rowCount` | Maximum number of videos returned (default 1000, or the site-wide `$global['rowCount']` if set; use e.g. `rowCount=10` for only the 10 latest videos) |

Feeds are always sorted newest first, except playlist/program feeds, which keep the program order.

## Podcast (RSS) specifics

The RSS feed (`/rss`) includes the standard `<itunes:*>` tags podcast directories expect:

- `<itunes:author>` — the channel/site display name.
- `<itunes:image>` — the channel/site logo, used as podcast cover art.
- `<itunes:summary>` / `<description>` — the channel or video description.
- `<enclosure>` on each `<item>` — the actual downloadable media file (prefers `.mp3`, then
  `.mp4`, then any other playable file found for the video).

When submitting your feed to Apple Podcasts, Spotify, or another directory, use the whole-site
`/rss` URL, or a channel-scoped `.../channel/{channelName}/rss` URL if only one person's videos
should be published as the podcast.

## MRSS and HLS videos

MRSS needs one file per video. For an HLS video without an MP4 copy, building the MRSS feed
converts the video to MP4 (`index.mp4`) on the main site's server, even when `autoConvertToMp4`
(VideoHLS) is off. The copy is kept and reused, but the first feed request after new HLS videos
can use a lot of CPU. To have the Encoder create the MP4 while it encodes new HLS videos, turn on
`autoConvertToMp4` (see [Automatically convert videos to MP4 and MP3](Automatically-Convert-Videos-to-MP4-and-MP3)).

## Caching

Feeds are cached for 12 hours (43200 seconds) per unique combination of query parameters (and,
for logged-in users, per user, because each user can see different videos), so a
new video may take up to that long to appear. To refresh sooner, an administrator can click
**Clear Cache Directory** in the left menu (**Admin Menu**). This keeps feed generation fast even
for large sites.

Password protection is checked again when cached videos are used. Adding a video password
removes that video from newly requested feeds, including previously cached feeds; removing
the password makes it eligible again. Videos that require a mandatory playback group stay
excluded. Third-party apps and directories may keep their own copies of an earlier feed.

### MRSS opens but a feed reader rejects it

An HTTP 200 response does not guarantee valid XML. Older MRSS templates can emit an
unescaped `&` in a channel or video title, or in a media URL with query parameters.
The reader then rejects the document even though the website opens normally.
Update the MRSS template to the XML-escaping correction and validate the affected
channel feeds with an XML parser. Titles and media URLs must retain their original
meaning after parsing; removing characters from video titles is not required.
The correction regenerates MRSS caches without clearing the entire site's cache.

## Disabling feeds

An administrator can turn off every feed listed on this page: go to **Admin Panel → Plugins**,
find **CustomizeAdvanced**, click **Edit parameters** and turn on the option `disableFeeds`.
When enabled, all feed URLs return a "Feeds are disabled" (403) response.

## Related pages

- [Roku JSON Feed](Roku-JSON-Feed)
- [Program (Playlist) to series](<Program-(Playlist)-to-series>)
- [AVideo Platform API](AVideo-Platform-API)
