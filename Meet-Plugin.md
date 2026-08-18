# Meet plugin

Meet connects AVideo to a Jitsi meeting server. Users can create or schedule browser-based meetings and, when the selected server and AVideo Live configuration support it, send a meeting to a livestream.

Capacity, recording, livestreaming, branding, and limits come from the selected meeting server—not from enabling the plugin alone.

## Create or schedule a meeting in the UI

1. Enable **Meet** in **Admin → Plugins** and configure the meeting-server details.
2. Open **Meet** from the site's top menu.
3. Select **New Meet** to start now or **Schedule** to create a future meeting.
4. Enter the requested title, time, access, and other settings.
5. Save and copy the meeting link from the meeting panel or browser address bar.

![Meet interface](https://user-images.githubusercontent.com/18009293/92325091-3eb5ac00-f01e-11ea-9048-b1606076bbcc.png)

![Copying/sharing a meeting link](https://github.com/user-attachments/assets/6f0ca2cd-8b8b-4b58-81e1-5775a177aa53)

A signed-in participant normally joins with the AVideo profile name/photo. A guest may be asked for a display name, depending on the server and meeting rules.

## Meet page controls

| Control | Purpose |
| --- | --- |
| **Server Status** | Checks whether the selected meeting service is available |
| **Upcoming Meetings** | Lists scheduled meetings visible to the account |
| **New Meet** | Creates a meeting immediately |
| **Schedule** | Creates a meeting for a future time |
| **Start Livestream** | Appears only when the owner, server, and Live configuration meet the requirements |

## Choose a meeting server

| Option | Good for | You must verify |
| --- | --- | --- |
| Public/shared server | Testing and small non-critical meetings | Current participant, duration, queue, recording, and acceptable-use limits |
| Managed server | Organizations that want the meeting service operated for them | Quote, capacity, regions, recording/livestreaming, support, and data terms |
| Self-hosted Jitsi | Teams able to operate real-time infrastructure | Server sizing, updates, TURN/networking, monitoring, recording, and backups |

The following older image is retained for interface/history reference. Do not use numbers shown in an old screenshot as a current service guarantee.

![Historical Meet limits](https://user-images.githubusercontent.com/18009293/92112959-f51e5480-edc4-11ea-97b5-7c962b575a7f.png)

Self-hosting information is available from the [Jitsi Docker project](https://github.com/jitsi/docker-jitsi-meet). Managed deployment assistance is available through [professional support](mailto:developer@streamphp.com).

## Common questions

**Why is the Meet menu missing?** Confirm the plugin is enabled, the account has permission, and the active menu/theme has refreshed.

**Why does Server Status fail?** Check the meeting-server URL, HTTPS certificate, DNS, network access, credentials, and the server itself.

**Why is Start Livestream missing?** The account needs the required live permission, and both the meeting server and AVideo Live workflow must support the action.

**Why can users join but not hear or see each other?** Check browser permissions, HTTPS, firewall/NAT/TURN configuration, device selection, and the Jitsi server logs.

## Related features

| Plugin | Purpose |
| --- | --- |
| [Live](Live-Plugin) | Publishes a supported meeting as a live broadcast |
| [WebRTC](WebRTC-plugin) | Handles related browser real-time media workflows |
| [Chat2](Chat2-Plugin) | Adds AVideo chat/interaction |
| [Record Live Stream](Record-Live-Stream) | Saves a supported live broadcast for later viewing |
