# Video Location Block plugin

Video Location Block (geo-blocking) lets you choose in which countries each video can be watched. It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

It needs the free [User_Location](User_location-Plugin) plugin, **with its IP database imported**, to know the viewer's country.

## Set it up

1. Install and test [User_Location](User_location-Plugin).
2. Go to **Admin Panel → Plugins**, turn on **Video_Location_Block**. If the row shows a red **Install tables** button, click it.

## Choose the countries of a video

1. Open **My videos** (or **Admin Panel → Contents → Videos**) and edit the video.
2. Open the tab **Geo-blocking**.
3. Choose one:
   - **Worldwide**: no restriction (default);
   - tab **Whitelist**: tick the countries where the video can be watched. The switches at the top select groups of countries at once (**United States Only**, **North America**, **European Union**, **Africa**, ...);
   - tab **BlackList**: tick the countries to block; every other country stays allowed.
   **Show Selected only** and the search box help in the long country list.
4. Save the video.

| Viewer | Result |
| --- | --- |
| In an allowed country | Watches normally |
| In a blocked country | Sees "The video you have requested is not available in your territory"; the video is also hidden from lists and search |
| Country not found (for example a private network address, or User_Location database not imported) | The video is **not** blocked |
| Administrator | Never blocked |

The rule also applies when the video is embedded on another site.

## Problems

| Problem | What to check |
| --- | --- |
| The block has no effect | User_Location is on and its database is imported: test the viewer's IP with **TestIP** on the User_Location plugin row. Test with a normal account, not an administrator. |
| Viewers in the right country are blocked | IP location is an estimate; VPNs and proxies change the detected country. Behind a CDN or proxy, see the User_Location problems table. |
Geo-blocking works together with the other rules (privacy, user groups, payment): a viewer must pass all of them. See [Video privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup).
