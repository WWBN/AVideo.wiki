## Chat2 Plugin – Interactive Communication for Creators and Viewers

The **Chat2 plugin** serves as a vital communication bridge between content creators and viewers, offering a real-time space for interaction during live streams, video playback, and more. Additionally, it allows users to chat with each other, enhancing community engagement on your platform.

### Key Features

* 📺 **Multi-Location Display**: Embed the chat on **Channels**, **LiveStreams**, the **Main Video Player page**, and **Embedded Videos**.
* ⚙️ **Customizable Placement**: Choose where the chat is displayed by enabling/disabling it per your platform's needs.
* 📱 **Mobile App Support**: We are working on bringing full Chat2 functionality to the mobile app (in development).

---

## 💸 Integrating Wallet Donation Buttons in Chat

You can allow users to send donations directly through the chat interface.

To enable this:

1. Activate the donation feature via the [[CustomizeUser Plugin](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage#donation-from-wallet)](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage#donation-from-wallet).
2. Ensure the user wallet is funded and the donation button will appear alongside their chat messages.

---

## ⚡ The [[Sockets Plugin](https://github.com/WWBN/AVideo/wiki/Socket-Plugin)](https://github.com/WWBN/AVideo/wiki/Socket-Plugin): Required for Performance

The **Sockets plugin** is essential for enabling and optimizing real-time features such as:

* Chat message delivery
* Live status updates
* Real-time interactions

**Without it, the chat may not function or may perform poorly.** Installation and proper configuration are highly recommended.

---

## 🙈 Ignoring Users in Chat

The Chat2 plugin allows users to **ignore specific users** in the chat interface. This feature is useful to mute unwanted messages without affecting the experience of others.

### How It Works

* Each chat message includes an "Ignore".
* When clicked, the sender’s messages are visually **muted**: the text is hidden and the message appears with a faded or gray style, indicating it's from an ignored user.
* A tooltip or placeholder such as *"Message from ignored user"* is shown instead of the original content.
* This behavior is **local to the user** — it doesn’t affect what other users see.

### Unignoring a User

* To reverse the action, click the **"Unignore"** on any muted message.
* The previously hidden messages will be restored instantly in the chat.


### Visual Example

In the animation below, you can see:

* Normal chat messages being rendered.
* A user being ignored, causing their messages to fade and show a placeholder.
* The same user being unignored, restoring their full message text.


![chrome-capture-2025-5-3 (1)](https://github.com/user-attachments/assets/666166bd-2873-42b3-921a-1ff24a40e723)

## How to Create a Poll

Admins can create polls and display them in the chat to gather viewer opinions.

### Step-by-step:

1. Click the **Actions menu** (⋮) at the top-right corner of the chat.
2. Select **Poll Opinions**.
3. You will see a form like this:

![image](https://github.com/user-attachments/assets/4271bd17-8ba3-4aff-b319-5d7b2ff50a63)

* **Poll Question**: Type your question.
* **Poll Options**: Add at least two answer options.
* Use drag-and-drop to reorder options if needed.
* Click **+ Add Option** to insert more choices.

4. Navigate to the **My Polls** tab.
5. Click the green **Add to Chat Room** button next to the poll.

The poll will appear immediately in the current chat and users will be able to vote in real time.

![chrome-capture-2025-5-3 (2)](https://github.com/user-attachments/assets/f98e8c48-0340-4697-a29b-80cb157124b9)

#### Add the Poll in the chat

make sure you click this button to add the poll into the chat

![image](https://github.com/user-attachments/assets/c34154a3-e969-42a2-aef2-e9cb36610cd7)

















































# 📎 Chat2 Plugin – File Attachments

The **Chat2 plugin** allows users to share images in chat conversations. Users can upload JPG, JPEG, GIF, and PNG files to enhance their communication.

---

## 🔧 Admin Configuration

### Global Settings

**To configure attachments for your site:**

1. Go to **Admin Menu** → **Plugins** → **Chat2**
2. Configure these settings:

- **Disable Attachments Globally**: Turn this ON to completely disable file sharing across all chats
- **Maximum Upload File Size**: Set the maximum file size users can upload (in MB)
- **No Attachment Permission Message**: Customize the message shown to users who don't have permission to attach files in chat.

![chrome-capture-2025-10-21 (1)](https://github.com/user-attachments/assets/8bba8fb6-b8f9-4fdd-a1f3-c59e628de6b5)

---

## 👥 Setting User Group Permissions

**To control who can attach files:**

1. Go to **Admin Menu** → **User Groups**
2. Create or edit a user group (e.g., "Premium Users")
3. Go to **Admin Menu** → **Permissions** → **User Groups Permissions**
4. Select your user group
5. Find **Chat2** in the list
6. Enable **"Can Attach Files"** permission

**Permission levels:**
- **Admins**: Always can attach files
- **Users with permission**: Can attach files in rooms that allow it
- **Chat owners**: Can enable/disable attachments in their own chat rooms
- **Regular users**: Can only attach files if they have permission AND the room allows it

---

## 🏠 Chat Room Settings

### For Chat Room Owners

**To enable/disable attachments in your chat room:**

1. Open your chat room
2. Click the actions menu (⋮) at the top
3. Look for "Attachment Settings"
4. Toggle attachments on/off for your room

![chrome-capture-2025-10-21 (4)](https://github.com/user-attachments/assets/c5e3cfdc-aff6-40f6-9c8b-f6290fe3273a)

---

## 🗑️ Managing Attachments

### Delete User Attachments in Your Room

**For chat room owners:**

1. Find a message from the user in your chat
2. Use the moderation options on their message
3. Select "Delete attachments in this room"
4. Confirm to remove all their attachments from your chat room

![chrome-capture-2025-10-21 (3)](https://github.com/user-attachments/assets/8c2ce0d8-7c22-4d6a-ad84-34c713a634a8)

### Delete All User Attachments (Admin Only)

**For administrators:**

1. Go to **Admin Menu** → **Chat2** → **Attachment Management**
2. Search for and select the user
3. Click "Delete ALL Attachments"
4. Confirm the action

⚠️ **Warning**: This removes ALL attachments from the user across your entire site!

![chrome-capture-2025-10-21 (2)](https://github.com/user-attachments/assets/87a1f25a-31a5-420a-8a6f-5e139a62fd7f)

---

## � File Requirements

**Allowed file types:**
- JPG, JPEG images
- GIF images (including animated)
- PNG images

**File size**: Limited by your admin's settings

---

## ❓ Common Issues

**"You don't have permission to attach files"**
→ Contact your admin to add you to a user group with attachment permissions

**"Attachments disabled for this chat room"**
→ Contact the chat room owner to enable attachments

**"File size too large"**
→ Resize your image or contact admin about the file size limit

**"Attachments disabled globally"**
→ The site admin has disabled all file attachments



