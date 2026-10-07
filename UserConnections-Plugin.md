# UserConnections plugin

UserConnections lets users add each other as friends. It is free and included in AVideo. It has no settings.

Turn it on in **Admin Panel → Plugins**. If the row shows a red **Install tables** button, click it.

## How users connect

1. Sign in and open the other user's channel page.
2. Click **Send Friend Request**. The button changes to **Friend Request Sent, Awaiting Approval**, and the other user gets the notification "New Friend Request Received".
3. The other user opens the sender's channel and clicks **Friend Request Pending Your Approval** to accept. Both now see **Friend Added**, and the sender gets the notification "Friend Request Accepted".
4. To remove a friend or cancel a request, click **Friend Added** (or **Friend Request Sent, Awaiting Approval**) and confirm.

Each user's friends are listed in **My Account** → tab **My Friends**, and in the **Friends** button shown on every page for signed-in users.

## With other plugins

| Feature | Needs |
| --- | --- |
| Chat button next to each friend | [Chat2](Chat2-Plugin) (paid add-on) |
| Notifications of requests | [UserNotifications](UserNotifications-Plugin) (on by default) |
| Online status of friends | [YPTSocket](YPTSocket-Plugin) |

## Administrators

**Admin Panel → Plugins** → **UserConnections** row → **Edit** shows all connections and lets you delete one.

## Problems

| Problem | What to check |
| --- | --- |
| No **Send Friend Request** button | The plugin is on, you are signed in, and you are on someone else's channel (not your own). |
| No chat button next to friends | Turn on [Chat2](Chat2-Plugin). |
