# Meet plugin

The **Meet** plugin adds video meetings to your site, using a Jitsi meeting server. Users can start a meeting now or schedule one, invite others with a link, and broadcast a meeting as a live stream. The plugin is free and included in AVideo.

## Choose the meeting server

In **Admin Panel → Plugins**, **Meet** row, **Edit parameters**, option `server`:

| Choice | What it means |
| --- | --- |
| **Default public server** | The free shared server `meet.ypt.me`. Good for tests and small meetings. It is shared with other AVideo sites, so do not use it for private or confidential meetings. Limits: a meeting broadcast as a live stops after **10 minutes**, and meeting recording is not available. |
| **Custom Jitsi** | Your own Jitsi server. Needed for private meetings and full control. See [Custom Jitsi](Custom-Jitsi). |

The **Check Servers** button on the Meet row shows whether the server answers. For longer meeting lives and recording, use your own Jitsi server or a premium meeting server; help with either is available as a [professional service](mailto:developer@streamphp.com).

## Who can create meetings

- Admins.
- A user with **Can create meet** enabled (**Admin Panel → Contents → Users**, edit the user).
- Members of a user group with the permission **Can create meetings** (needs the [Permissions plugin](Permissions-Plugin)).

Other signed-in users can join meetings they are invited to.

## Create or schedule a meeting

1. Open the upload menu and click **Meet** (or open `https://your-site.com/plugin/Meet/`). To also show a **Meet** button in the top menu bar, turn off **Hide Top Button** in the plugin parameters.
2. The page has the tabs **Meetings**, **Schedule** and **New Meet**.
   - **New Meet** starts a meeting right away.
   - **Schedule** opens a form: **Meet Topic**, **Meet Password** (optional), who can join (**Public**, **Logged Users Only** or **Specific User Groups**), **When** (**Now** or **Schedule** with a start time). Click **Save**.
3. The **Meetings** tab lists **Today**, **Upcoming** and **Past** meetings, with buttons to **Join**, **Copy Link** and **Copy Invitation**.

![Meet interface](https://user-images.githubusercontent.com/18009293/92325091-3eb5ac00-f01e-11ea-9048-b1606076bbcc.png)

![Copying a meeting link](https://github.com/user-attachments/assets/6f0ca2cd-8b8b-4b58-81e1-5775a177aa53)

If a meeting has a password, guests type it before they join. After 10 wrong passwords in 5 minutes from the same network, the site asks them to wait a few minutes before trying again. The owner and admins do not need the password.

Signed-in participants join with their AVideo name and photo. The meeting owner is the moderator; other participants may wait in the lobby until admitted.

The invitation text comes from the `invitation` parameter (placeholders `{UserName}`, `{topic}`, `{meetLink}`, `{password}`).

## Broadcast a meeting live

A user who can create meetings and has **Can Stream Videos** sees **Start a Live Stream Meeting** on the live page (**LIVE** button). The meeting is sent to your live server like any live. This needs the [Live plugin](Live-Plugin), and the Live option **Disable Meet camera** must be off.

## Common questions

**The Meet menu item is missing.** The plugin must be enabled and the user signed in.

**New Meet and Schedule are missing.** The user cannot create meetings (see "Who can create meetings").

**Check Servers fails.** Check the server choice, and for Custom Jitsi the domain, HTTPS certificate and JWT values ([Custom Jitsi](Custom-Jitsi)).

**Users join but cannot see or hear each other.** Use HTTPS, allow camera and microphone in the browser, and check the Jitsi server's network (firewall, UDP ports, TURN).

**The meeting live stops after 10 minutes.** That is the limit of the default public server. Use your own Jitsi server or a premium meeting server (see "Choose the meeting server").

**Which firewall ports does a meeting server need?** Meetings run on the Jitsi server, not on your AVideo server. A standard Jitsi server needs TCP 443 (and TCP 80 for the Let's Encrypt certificate) and UDP 10000 for audio and video. With the default public server you open nothing.

## Related features

| Plugin | Purpose |
| --- | --- |
| [Live](Live-Plugin) | Broadcast a meeting as a live stream |
| [Socket (YPTSocket)](Socket-Plugin) | Direct user-to-user calls (option **Enable Meeting Calls**) |
| [Chat2](Chat2-Plugin) | Chat on the site |
| [Record Live Stream](Record-Live-Stream) | Save a broadcast as a video |
