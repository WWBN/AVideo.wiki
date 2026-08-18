# UserConnections plugin

UserConnections lets users send, accept, reject, and remove connection requests. Connected users can use compatible chat, notification, and calling features when their required plugins are enabled.

## User workflow in the UI

1. Open another user's profile.
2. Select **Send Friend Request/Connect**.
3. The recipient opens the connection notification or connection list.
4. The recipient accepts or rejects the request.
5. Either user can later remove the connection from their profile/connections area.

## Related features

| Feature | Required plugin/service |
| --- | --- |
| Connection requests and list | UserConnections |
| Direct chat between supported users | [Chat2](Chat2-Plugin) |
| Real-time connection notifications | [YPTSocket](YPTSocket-Plugin) |
| Audio/video call workflow | [Meet](Meet-Plugin) plus YPTSocket call support |

## Common questions

**Why is the Connect button missing?** Confirm UserConnections is enabled, both accounts are eligible, and the active theme/profile page exposes the control.

**Why can connected users not chat or call?** A connection does not enable those features by itself. Check Chat2, Meet, YPTSocket, HTTPS, permissions, and the socket connection.

**Can an administrator see or remove connections?** Use the management controls available in the installed version and follow the site's privacy policy before inspecting user relationships.
