# Chat2 plugin

The Chat2 plugin adds a chat to live streams, channel pages and video pages. Viewers can also send private messages to each other. Chat owners and moderators can run polls, ban users and allow or block image attachments.

Chat2 is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Before you start

- Enable the [YPTSocket plugin](YPTSocket-Plugin) and make sure its server is running. With it, messages arrive instantly. Without it, the chat only checks for new messages from time to time and feels slow.
- Voice and video calls between users also need YPTSocket, with calls enabled in both plugins.
- The **Ban From Site** action in the chat needs the paid [User_Controll plugin](User_Controll-plugin).

## Enable it

1. Go to **Admin Panel → Plugins** and find **Chat2**. If the row shows **Install tables**, click it first.
2. Turn on the switch.
3. Click **Edit parameters** to choose where the chat appears.

| Option (label) | Default | What it does |
| --- | --- | --- |
| **Show on Live Streams** | on | Chat on live pages |
| **Show on Channel Pages** | on | Chat on user channel pages |
| **Show on Video Pages** | on | Chat on video pages |
| **Replay Live Chat on Recordings** | on | Play the public conversation alongside a linked live recording |
| **Estimate Timing for Older Recordings** | on | Allow a labeled estimate for a single recording with a matching duration and chat |
| **Show on Embedded Videos** | off | Chat when a video is embedded on another site |
| **Show on Mobile Devices** | on | Chat on phones and tablets |
| **Start Minimized** / **Start Minimized on Mobile** | off | The chat opens closed |
| **Show Chat Only for Logged Users** | off | Visitors who are not signed in do not see the chat |
| **Allow Direct Messages** | on | Users can send private messages to each other |
| **Enable Voice/Video Calls** | on | Users can call each other (needs YPTSocket) |
| **Disable Multiple Chat Rooms** | off | Removes the **More Chat Rooms** option from the chat menu |
| **Disable Chat Sounds** | off | No sound for new messages |

On a desktop channel page, opening chat makes room for the panel on the right. Minimize it to get the full width back. On screens up to 768 px wide, chat opens over the channel. A hidden chat leaves no empty column.

The Chat2 row in **Admin Panel → Plugins** also has these buttons: **Chat Rooms** (list of rooms), **Manage Attachments** and **API**.

## Customize the chat

Messages appear in bubbles. Your own messages are on the right, in the site color. Messages from other people are on the left, with their picture and name. When someone sends several messages in a row, the name and picture appear only on the first one. Every person keeps the same name color. The channel owner's name is highlighted with a crown and moderators have a shield. The transparent OBS overlay and the replay show one line per message.

Select the **Appearance** sliders in the header. Set the text size, choose **Compact layout** or hide avatars and timestamps. Changes appear immediately and stay in this browser. **Reset** restores the site defaults. Use the **…** button on a message to see its available actions.

Every message shows a **Like** and a **Dislike** button with their totals on the lower edge of the bubble. Click to vote, and click the same button again to remove your vote. The totals change on everyone's screen right away when the [YPTSocket plugin](YPTSocket-Plugin) is running. You must be signed in to vote. Visitors who are not signed in only see the totals. On your own messages you only see the totals. The transparent OBS overlay does not show them.

Scroll up to read earlier messages. **Latest messages** shows the unread count and takes you back to the conversation.

Administrators can set the default font size, compact layout, avatars, timestamps and overlay opacity under **Plugins → Chat2 → Edit parameters**. Leave **Chat Accent Color** empty to use the site theme or enter a color such as `#265EA9`. Existing custom styles still apply.

## Show a transparent chat in OBS

1. Open the public room for your stream and choose **Appearance**.
2. Under **Transparent overlay**, set **Message background**. Use 0% to leave just the text and avatars over the video.
3. Click **Copy link**. In OBS, add a **Browser** source and paste the link into its URL field. Other publishers with a browser source can use the same link.
4. Check the preview and send a test message from the site. Use the link for the correct live session when you start another stream.

The link omits account credentials. A restricted room still requires access in the browser source. To preview additional embed options, use the chat iframe builder and select **Transparent OBS overlay**.

## Watch the chat on a recording

Update Chat2 to **26.0** and SendRecordedToEncoder to **13.7**. Apply the Chat2 table update in **Admin Panel → Plugins**. Enable **Show on Video Pages** and **Replay Live Chat on Recordings**. Record a live stream with the local Chat2 room enabled.

Open the resulting video. **Live chat replay** follows the player when you pause, jump to another point or change speed. The replay is read-only. Private messages stay out of the recording. Scroll up to read earlier messages and use **Follow playback** to catch up.

**Approximate timing** means the exact recording start could not be verified. Older videos qualify only when a single recording is linked to the session, its duration matches within five seconds and public chat exists in that interval. A regular upload, a title containing “live” or a split recording without timing data cannot establish a replay.

On sites with age verification, viewers must complete it before they can read a live chat or its replay. The broadcaster always sees the chat of their own live.

The recorder's **Live Chat to Comments** feature is separate. You can leave it off when you only want synchronized chat.

## Chat menu for owners and moderators

The channel owner, the chat moderators and administrators see extra actions in the chat menu (the **⋮** button at the top of the chat), under **Channel Admin**:

- **Show Super Chats Only**
- **Poll Opinions** (see below)
- **Moderators**: choose users who can moderate your chat
- **Ban From Chat** / **Remove Ban From Chat**, and **Manage Bans**
- **Clear Chat** asks for confirmation. It removes public messages from the current conversation, including its replay. Private messages and other live sessions are preserved.
- **Allow Attachments**: allow or block images in your room
- **Embed Codes** and **Links**: copy the code or link to show the chat on another page

## Create a poll

1. Open the chat menu (**⋮**) and select **Poll Opinions**.
2. Fill in **Poll Question** and at least two **Poll Options**. Click **Add Option** for more answers. You can drag the answers to change their order.

![Poll form](https://github.com/user-attachments/assets/4271bd17-8ba3-4aff-b319-5d7b2ff50a63)

3. Click **Create Poll**, then open the **My Polls** tab.
4. Click the green **Add to Chat Room** button next to the poll. The poll appears in the chat and viewers vote in real time.

![Poll in the chat](https://github.com/user-attachments/assets/f98e8c48-0340-4697-a29b-80cb157124b9)

![Add to Chat Room button](https://github.com/user-attachments/assets/c34154a3-e969-42a2-aef2-e9cb36610cd7)

## Ignore a user

Any signed-in viewer can hide the messages of another user:

1. Open **…** on one of that user's messages and click **Ignore User**.
2. Their messages are hidden and replaced by "*name* ignored".
3. To show them again, click **Unignore User** on one of the hidden messages.

This only affects your own view. Other people still see the messages.

![Ignoring and unignoring a user](https://github.com/user-attachments/assets/666166bd-2873-42b3-921a-1ff24a40e723)

## Donations in the chat

Click the **heart** in the chat header to [donate from your wallet](YPTWallet-Usage#donation-from-wallet) when the site offers this option. Picking an amount fills in the form. Check the channel and the total, then choose **Confirm donation**. A separate external donation link can also appear when the channel owner sets one and the site enables `allowDonationLink`.

After a successful wallet donation, the public chat shows the viewer's name, amount and optional message on a card. The channel's thank-you appears below it. The card and its brief animation use the site's primary color or the **Chat Accent Color** you chose. Larger amounts have a slightly stronger side border and background tint. Editing the message or voting on it does not restart the animation. If your device requests reduced motion, you still see the card.

In a recording with **Live chat replay**, the card follows the video time. Seeking back shows it again without replaying the celebration. A new donation made on the recording page stays out of the original live timeline.

## Image attachments

Users can send JPG, JPEG, GIF and PNG images in the chat.

### Site settings

In **Admin Panel → Plugins → Chat2 → Edit parameters**:

- **Disable Attachments Globally**: no attachments anywhere.
- `maxUploadFilesize`: largest image allowed, in MB (default 2 MB).
- **Use User Groups for Attachments**: when off (default), every signed-in user can attach images in rooms that allow it. When on, only user groups with the **Can attach files** permission can.
- **No Attachment Permission Message**: the text shown to users who are not allowed.

![Attachment settings](https://github.com/user-attachments/assets/8bba8fb6-b8f9-4fdd-a1f3-c59e628de6b5)

### Allow a user group to attach images

This needs **Use User Groups for Attachments** on and the [Permissions plugin](Permissions-Plugin) enabled.

1. Go to **Admin Panel → Contents → Users Groups**.
2. Create or edit a group.
3. Tick **Can attach files** (shown with a **Chat2** button) and save.
4. Add the users to that group.

![Can attach files permission](https://github.com/user-attachments/assets/847f2690-b9fc-4a61-862d-5a2dca8ace17)

Administrators and the owner of a room do not need this permission.

### Allow or block images in your room

Room owners open the chat menu (**⋮**) and use the **Allow Attachments** checkbox. When it is off, nobody can send images in the room, including the owner and administrators.

![Allow Attachments checkbox](https://github.com/user-attachments/assets/c5e3cfdc-aff6-40f6-9c8b-f6290fe3273a)

### Delete a user's images

- In your room, open **…** on a message from that user and click the paperclip button (**Delete User Attachments in this Chat**). This removes all of that user's images from your room.

![Delete attachments in a room](https://github.com/user-attachments/assets/8c2ce0d8-7c22-4d6a-ad84-34c713a634a8)

- **Everywhere (administrators)**: in **Admin Panel → Plugins**, click **Manage Attachments** on the Chat2 row, choose the user and click **Delete ALL Attachments**. This removes all of that user's images from every chat and cannot be undone.

![Delete all attachments of a user](https://github.com/user-attachments/assets/87a1f25a-31a5-420a-8a6f-5e139a62fd7f)

## Problems

| Message or problem | What to do |
| --- | --- |
| Messages appear late | Enable [YPTSocket](YPTSocket-Plugin) and check that the socket server is running. |
| "You don't have permission to attach files" | Add the user to a group with **Can attach files**, or turn off **Use User Groups for Attachments**. |
| "Attachments disabled for this chat room" | The room owner must tick **Allow Attachments**. |
| "Attachment disabled globally" | Turn off **Disable Attachments Globally**. |
| "File size exceeds the maximum allowed limit" | Use a smaller image or raise `maxUploadFilesize`. |
| "File extension error" | Only JPG, JPEG, GIF and PNG are accepted. |
