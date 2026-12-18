# UserConnections plugin

UserConnections lets users add each other as friends. It is free and included in AVideo. It has no settings.

Turn it on in **Admin Panel → Plugins**. If the row shows a red **Install tables** button, click it.

## How users connect

1. Sign in and open the other user's channel page.
2. Click **Send Friend Request**. The button changes to **Friend Request Sent, Awaiting Approval**, and the other user gets the notification "New Friend Request Received".
3. The other user opens the sender's channel and clicks **Friend Request Pending Your Approval** to accept. Both now see **Friend Added**, and the sender gets the notification "Friend Request Accepted".
4. To remove a friend or cancel a request, click **Friend Added** (or **Friend Request Sent, Awaiting Approval**) and confirm.

## Find someone in the Friends panel

1. Sign in and select **Friends** on the left edge of the page.
2. Type part of a name in **Search**. The number beside **Friends** shows how many entries match. Clear the search to see everyone again.
3. Select a photo or name to open the channel. When available, use the chat icon to send a message or the phone icon to call an online contact.

To find new people, select **Browse Channels** (the person with a plus sign) if your site shows it. You can also manage connections under **My Account → My Friends**.

## With other plugins

| Feature | Needs |
| --- | --- |
| Chat button next to each friend | [Chat2](Chat2-Plugin) (paid add-on) |
| Notifications of requests | [UserNotifications](UserNotifications-Plugin) (on by default) |
| Online status of friends | [YPTSocket](YPTSocket-Plugin) |
| Phone button for online friends | [YPTSocket](YPTSocket-Plugin) with calls enabled |

## Administrators

**Admin Panel → Plugins** → **UserConnections** row → **Edit** shows all connections and lets you delete one.

## Problems

| Problem | What to check |
| --- | --- |
| No **Send Friend Request** button | The plugin is on, you are signed in, and you are on someone else's channel (not your own). |
| No chat button next to friends | Turn on [Chat2](Chat2-Plugin). |
