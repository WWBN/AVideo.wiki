This plugin is based on the [Jitsi platform](https://jitsi.org/).

### 1. Overview

The Meet Plugin allows you to create, schedule, and join meetings directly from your AVideo platform. Once enabled, a **Meet** button will appear on the top menu, providing access to the Meet page, where you can manage meetings, start live streams, and more.

---

### 2. How to Use the Meet Plugin

#### 2.1 Create a Meet

Once the plugin is enabled, you can create a meeting by:
- Clicking the **Meet** button on the top menu, which will redirect you to the **Meet Page**.
- On the **Meet Page**, you can either:
  - Create a new meet instantly by clicking the **New Meet** tab.
  - Schedule a future meet by using the **Schedule** tab.

![Meet interface](https://user-images.githubusercontent.com/18009293/92325091-3eb5ac00-f01e-11ea-9048-b1606076bbcc.png)

If you are the meet owner and have the necessary live streaming permissions, you will see the **Start Livestream** button. This allows you to broadcast the meet live using your livestream configurations ([Premium Servers Only](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#premium-servers)).

#### 2.2 How to Share a Meeting Link

Sharing a meeting link is straightforward:
- **Option 1:** Copy the meeting link directly from the meeting panel.
- **Option 2:** Copy the URL from your browser’s address bar.

![chrome-capture-2024-9-1](https://github.com/user-attachments/assets/6f0ca2cd-8b8b-4b58-81e1-5775a177aa53)

If a user is not logged in, they will be prompted to enter their name before joining the meeting. If they are logged in, their site profile name and photo will be automatically used in the meeting.

---

### 3. The Meet Page Overview

#### 3.1 The Meet Button
Clicking the **Meet** button will take you to the Meet Page, where you can manage your meetings.

#### 3.2 Server Status
On the Meet Page, you can check the status of your server to see if it is ready to host meetings. If needed, you can switch to another server directly from this button.

#### 3.3 Meetings List
This section displays:
- **Upcoming Meetings**: Meetings that you have scheduled or can attend.
- **New Meet Tab**: Create a new meet instantly.
- **Schedule Tab**: Schedule a meet for the future.

![Meet page](https://user-images.githubusercontent.com/18009293/92325048-d49d0700-f01d-11ea-8a4d-6b3ae04beac5.png)

---

### 4. Live Streaming with Your Webcam

You can use your webcam to broadcast live directly from the meet:
- Simply start your webcam, and then you can share either the **Live Link** or the **Meet Link** with others.

This feature requires the **Livestream Service** to enable live broadcasting.

![Webcam Livestream](https://user-images.githubusercontent.com/18009293/92117809-0cad0b80-edcc-11ea-9fc5-b3d83c94e254.png)

---

### 5. Types of Servers

The plugin allows you to host meetings on either custom servers or our Premium servers.



| Feature                           | Public Meet Server                      | Premium Meet Server         | Custom Jitsi                           |
|-----------------------------------|-----------------------------------------|---------------------------------------|----------------------------------------|
| **Maximum Participants**          | 30 participants per meet               | Unlimited (hardware-dependent)       | Unlimited (hardware-dependent)        |
| **Simultaneous Livestreams**      | 1 livestream service                   | Unlimited (hardware-dependent)       | Not supported        |
| **Livestream Time Limit**         | 30 minutes per livestream              | Unlimited                            | Not supported                              |
| **Wait Time for Inactive Servers**| 2 minutes if server restarts           | No wait time                         | No wait time                          |
| **Custom Logo**                   | Supported                              | Supported                            | Not supported                             |
| **Recording Meetings**            | Not supported                          | Supported                            | Supported                             |
| **Server Performance**            | Shared server with other users         | Dedicated server for better performance | Depends on the server infrastructure  |
| **Monthly Cost**                  | Free                                   | Starts at $100/month                | Custom setup costs only (no monthly fees) |

### Notes:
- **Custom Jitsi**: Requires technical knowledge to set up and manage using tools like [Jitsi Docker](https://github.com/jitsi/docker-jitsi-meet). No recurring fees but depends on your server's infrastructure and maintenance. 
- **Premium Meet Server **: Offers the best convenience and performance but comes with a higher cost. 
- **Public Meet Server**: Free to use but with significant limitations on features and performance.

---

### 6. Premium Servers

#### 6.1 Benefits of Premium Servers

With **Premium Servers**, you don’t need to install Jitsi yourself. You can switch between servers for better performance, and we currently offer servers in North America and Europe, with more regions to be added soon.

![Server selection](https://user-images.githubusercontent.com/18009293/92111613-f189ce00-edc2-11ea-9fe8-0fa807c15198.png)

##### Premium Server Benefits:
- All the features of your own Jitsi installation.
- Ability to broadcast live directly to your AVideo platform.

**Check Meet limits here:**

![Meet Limits](https://user-images.githubusercontent.com/18009293/92112959-f51e5480-edc4-11ea-97b5-7c962b575a7f.png)

---

### 7. Free/Public Servers

With **free/public servers**, you can host unlimited meetings. However, some restrictions apply:
- **Maximum participants per meet**: Default is 30 participants.
- **Streamer services**: Default allows 1 simultaneous livestreaming service.
- **Livestream time limit**: Default is 30 minutes per livestream.

If you’re using free servers, there may be a 2-minute wait time if the server has to restart after being inactive.

---

### 8. Premium Server Packages

We offer two Premium Server packages:

- **$100/month**: Use your own server.
- **$120/month**: Use our managed server.

Both packages allow unlimited meetings without wait times, limited only by the server’s hardware capacity.

---

### 9. Custom Jitsi Installation

If you prefer to use your own Jitsi installation, we support it through [Jitsi Docker](https://github.com/jitsi/docker-jitsi-meet). You can follow [this tutorial](https://github.com/WWBN/AVideo/wiki/Custom-Jitsi) to set up your custom Jitsi environment.
