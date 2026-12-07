# LiveLinks plugin

LiveLinks lists a live stream that is hosted somewhere else (Wowza, another streaming service or another server) as a live event on your AVideo site. You give it an HLS address (`.m3u8`); the outside server sends the video, and AVideo shows it with its own player, title, poster and schedule.

The plugin is free and included in AVideo. It requires the [Live plugin](Live-Plugin) to be enabled.

## Enable it

1. Open **Admin Panel → Plugins**, enable **Live** and **LiveLinks**. If the LiveLinks row shows **Install tables**, click it.
2. Optional, in **Edit parameters**:
   - `onlyAdminCanAddLinks` (on by default): only admins can add links. Turn it off to let users with live permission add their own.
   - `buttonTitle` (default `Add a Live Link`): text of the menu item.
   - **Hide Top Button** (`hideTopButton`, on by default): when off, a button is also shown in the top menu bar.

## Add an external live event

1. Open the upload menu and click **Add a Live Link**.
2. Fill in the form:
   - **Title** and **Description**.
   - **Link (m3u8)**: the HLS address of the outside stream.
   - **Starts on** and **End on**: the event appears only during this time.
   - **Category**, **Type** (**Public**, **Unlisted** or **Logged Users Only**), **Status** (Active/Inactive) and, optionally, **User Groups** and a poster image.
3. Click **Save**.
4. Sign out (or use a private window) and check that the event plays during its scheduled time.

Only HLS links work. A normal YouTube or Facebook page address is not an HLS link.

If the link starts with `http://`, AVideo plays it through its own proxy (`plugin/LiveLinks/proxy.php`) so browsers on your HTTPS site do not block it. Use an `https://` link when you can: it does not load your server.

## Problems

| Problem | What to check |
| --- | --- |
| The event is listed but the player stays black | Open the `.m3u8` link in a new tab: it must download a playlist. The outside server must allow other sites to load it (CORS). Links with an expiry token stop working when the token expires. |
| The proxy says "URL targets restricted network" | Use a publicly reachable stream address. The proxy blocks private, loopback, shared-address (CGNAT), cloud-platform, documentation and benchmarking destinations. A link that works only inside your network may therefore be refused. |
| The event does not appear | Check **Status**, **Starts on**/**End on**, the site time zone and **Type**. |
| Visitors get "Live is private" | The link is **Inactive** (only its owner and administrators can open it, and PayPerView 11.21 or later does not sell it), or it has **User Groups** the visitor is not in. |
| Users cannot add links | `onlyAdminCanAddLinks` is on, or the user has no live permission. |
| Does AVideo record a LiveLink? | No. Recording works only for streams sent to your own live server ([Record Live Stream](Record-Live-Stream)). |
