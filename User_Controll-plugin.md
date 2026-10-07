# User_Controll plugin

User_Controll lets administrators ban users and IP addresses, records the IP of each sign-in, and limits how many videos the members of a user group can upload per hour. It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

Turn it on in **Admin Panel → Plugins**. If the row shows a red **Install tables** button, click it. The plugin row has two buttons: **Manage Bans** and **Limit Uploads (1h)**.

## Ban a user or an IP address

1. Open **Users** in the left menu (or **Admin Panel → Contents → Users**).
2. Click **Ban** on the user's row. The window **Ban User From the Site** lists the IP addresses this user signed in from.
3. Choose what to do:
   - click **Ban IP *address*** next to an address to block that IP (click it again to remove the ban);
   - click **Ban User** to ban the account.

You can also click **Ban From Site** on the user's channel page (administrators only).

| Ban | Result |
| --- | --- |
| **Ban User** | The account is made inactive, so it cannot sign in. If the user is live, AVideo asks the live server to stop the broadcast (see below). |
| **Ban IP** | Every request from that IP gets an empty page, for every visitor using it. |

**Manage Bans** (plugin row, or the button in the ban window) lists all bans. There you can add an IP by hand (**Save IP**) or delete a ban.

Deleting a user ban does not make the account active again: edit the user and tick **is Active**.

## Stop the live stream of a banned user

AVideo calls the `control` address of the NGINX RTMP live server to drop the user's stream. Settings in **Edit parameters**:

| Option | Default | What it is |
| --- | --- | --- |
| `nginxServer` | `http://your-domain.com:8080/` (`https://your-domain.com:444/` on HTTPS sites) | Address of your live server's HTTP port |
| `hls_path` | `/HLS/live` | Not used in the current version |
| `logLoginActivity` | on | Records the IP of each sign-in (used for the IP list in the ban window) |

The live server must have the [NGINX RTMP control module](https://github.com/arut/nginx-rtmp-module/wiki/Control-module) and a `/control` location that accepts requests from the AVideo server. The AVideo live server configuration (`nginx.conf`) only allows `/control` from `127.0.0.1`, so this works out of the box only when AVideo and the live server are on the same machine.

## Limit uploads per hour

1. **Admin Panel → Plugins** → **User_Controll** row → **Limit Uploads (1h)**. The tab **Max Uploads per Hour** opens.
2. In **Create**, choose the **Max Uploads per Hour** and the **User Groups**, then click **Save**.

How the limit works:

- It counts the videos the user created in the last 60 minutes.
- If the user is in several limited groups, the highest limit applies.
- Users who are in no limited group have no limit. Administrators are not exempt.
- When the limit is reached, the upload is refused with a message such as "Upload limit reached (5 uploads allowed per hour). You uploaded 5 in the last hour. Please wait ... before uploading again".

Example:

| Group | Limit | Result |
| --- | --- | --- |
| Free | 5 uploads per hour | Each member can upload 5 videos in any 60 minutes |
| Premium | 20 uploads per hour | A member of both Free and Premium can upload 20 |

## Problems

| Problem | What to check |
| --- | --- |
| The live stream of a banned user does not stop | `nginxServer` address and port, and that the live server's `/control` location accepts requests from the AVideo server. |
| A whole office or school cannot open the site | One of its users' IPs was banned. Delete that IP in **Manage Bans**. |
| The IP list in the ban window is empty | `logLoginActivity` was off, or the user has not signed in since the plugin was turned on. |
