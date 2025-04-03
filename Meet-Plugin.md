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

### 4. Types of Servers

The plugin allows you to host meetings on either custom servers or our managed infrastructure.

| Feature                           | Free Public Meet Server              | Premium Meet Server              | Custom Jitsi                         |
|-----------------------------------|--------------------------------------|----------------------------------|--------------------------------------|
| **Maximum Participants**          | 5 participants per meet              | Unlimited (hardware-dependent)   | Unlimited (hardware-dependent)       |
| **Simultaneous Livestreams**      | 1 livestream (shared)                | Unlimited (hardware-dependent)   | Not supported                        |
| **Livestream Time Limit**         | 10 minutes per livestream            | Unlimited                        | Not supported                        |
| **Wait Time for Inactive Servers**| Up to 2 minutes                      | No wait time                     | No wait time                         |
| **Custom Logo**                   | Supported                            | Supported                        | Not supported                        |
| **Recording Meetings**            | Not supported                        | Supported                        | Not supported                        |
| **Server Performance**            | Shared with other users              | Dedicated performance            | Depends on your setup                |
| **Monthly Cost**                  | Free                                 | Starts at $100/month             | Custom setup only (no monthly fee)   |

### Notes:

- **Free Public Servers** are great to get started, but have strong limitations: only **5 participants** per meeting and a **10-minute livestream** cap. You may also face delays due to inactivity.
- **Premium Servers** remove all limits: unlimited participants, no livestream time limits, and reliable performance.
- **Custom Jitsi Installations** are possible via [Jitsi Docker](https://github.com/jitsi/docker-jitsi-meet), but **livestream and recording features are not supported** unless you develop complex custom solutions.

If you're serious about hosting meetings and livestreaming, a **Premium Server** is the best choice:

- No participant or duration limits
- Full access to livestreaming and recording
- Better performance and no waiting times
- Brandable and stable infrastructure

![Meet Limits](https://user-images.githubusercontent.com/18009293/92112959-f51e5480-edc4-11ea-97b5-7c962b575a7f.png)

---

### 5. Premium Server Packages

We offer two Premium Server plans:

- **$100/month**: Use your own server with our optimized Jitsi configuration.
- **$120/month**: Use our fully managed server (recommended).

**Both include:**

- Unlimited meetings and livestreams
- No time or user limits
- High performance and uptime
- All features enabled (recording, livestream, branding, etc.)

➡️ Contact us to upgrade and unlock the full power of the Meet Plugin.
