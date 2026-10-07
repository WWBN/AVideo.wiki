# UserNotifications plugin

UserNotifications adds the **bell** icon to the top menu. Signed-in users see their latest notifications there (the 10 most recent) and can delete them with **Delete All**.

This plugin is free and included in AVideo.

## What appears in the bell

| Event | Who gets it |
| --- | --- |
| Someone likes or dislikes a video | The video owner |
| New comment on a video | The video owner |
| Reply to a comment | The author of the comment |
| New channel subscriber | The channel owner |
| New video or live stream | Subscribers (only with the paid [Notifications](Notifications-Plugin) plugin and its option `bellNotificationEnabled`) |

Users never get a bell notice for their own actions.

## Set up

1. Go to **Admin Panel → Plugins** and enable **UserNotifications**.
2. If the plugin row shows **Install tables**, click it once.
3. Optional: enable the [YPTSocket](YPTSocket-Plugin) plugin. New notifications then pop up right away. Without it they appear after the page reloads.

Administrators can see and edit all stored notifications with the **Edit** button on the plugin row.

## Problems

| Problem | What to check |
| --- | --- |
| No bell in the menu | The plugin is disabled, or the user is not signed in. |
| No bell notice for new videos | The **Notifications** plugin is missing or its `bellNotificationEnabled` option is off. |
| Notices appear only after a reload | Enable and configure the [YPTSocket](YPTSocket-Plugin) plugin. |

See also: [E-mail and push notifications](Email-&-Push-Notification-Guide).
