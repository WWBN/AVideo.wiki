Here’s an updated and clearer version of your document with a new section on how to share a meeting link:

---

## Meet Plugin Documentation

This plugin is based on the [Jitsi platform](https://jitsi.org/).

### 1. Create a Meet

Once you enable this plugin, a **Meet** button will appear on the top menu. Clicking this button will redirect you to the **Meet** page.

On the **Meet** page, you can:
- Instantly create a new meet
- Schedule a future meet

If you are the meet owner and have the necessary permissions to live stream, you will see the **Start Livestream** button during the meet. Clicking this button allows you to go live with your configured livestream settings ([Premium Servers Only](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#premium-servers)).

![Meet interface](https://user-images.githubusercontent.com/18009293/92325091-3eb5ac00-f01e-11ea-9048-b1606076bbcc.png)

Additionally, if you have the [SendRecordedToEncoder](https://github.com/WWBN/AVideo/wiki/Record-Live-Stream) plugin enabled, your meet will automatically be recorded and saved to your video library.

---

### 2. The Meet Page Overview

#### 2.1 The Meet Button
Clicking this button will take you to the Meet page.

#### 2.2 Server Status
You can check the server status to see if it is ready for the meet. You can also switch servers from this button.

#### 2.3 Meetings List
Here, you will find meetings that you have created or are invited to join. You can start or join meetings from this list. You can also:
- Create new meets in the **New Meet** tab.
- Schedule future meets in the **Schedule** tab.

![Meet page](https://user-images.githubusercontent.com/18009293/92325048-d49d0700-f01d-11ea-8a4d-6b3ae04beac5.png)

---

### 3. Types of Servers

| Features                        | [Custom Jitsi](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#custom-jitsi) | [Premium Server](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#premium-servers) |
| ------------------------------- |:-------------:|:-----:|
| Control User Access              | x             | x     |
| Schedule Meet                    | x             | x     |
| Protect Meet with Password       | x             | x     |
| Live Stream                      |               | x     |
| Record                           |               | x     |
| Use the Meet Webcam to Live      |               | x     |
| Restream Meet                    |               | x     |
| Custom Logo                      |               | x     |

#### 3.1 Premium Servers

Premium servers come with additional features. With Premium, you don't need to install Jitsi; you can switch between servers for better performance. Servers are currently available in North America and Europe, with plans to expand.

![Server selection](https://user-images.githubusercontent.com/18009293/92111613-f189ce00-edc2-11ea-9fe8-0fa807c15198.png)

##### Benefits of Premium Servers:
- All the features of your own Jitsi installation
- Ability to broadcast live directly to your AVideo platform

**Check Meet limits here:**

![Meet Limits](https://user-images.githubusercontent.com/18009293/92112959-f51e5480-edc4-11ea-97b5-7c962b575a7f.png)

#### 3.2 Free/Public Servers

With free/public servers, you can:
- Hold unlimited meetings, but there are some restrictions:
  - **Maximum participants:** Default is 30.
  - **Streamer services:** Default is 1 simultaneous service.
  - **Stream time limit:** Default is 30 minutes per live stream.

If using free servers, there might be a short wait (~2 minutes) if the server has to restart after being inactive.

---

### 4. Premium Server Packages

We offer two Premium Server packages:

- **$100/month**: Use your own server.
- **$120/month**: Use our managed server.

Both packages offer unlimited meetings, with no wait times. The only limitation is the server’s hardware capacity.

---

### 5. Live Directly Through the Webcam

You can use your webcam to broadcast live. After starting your webcam stream, you can decide to share the live stream link or the meet link with others.

This feature requires the **Livestream Service** to enable live broadcasting.

![Webcam Livestream](https://user-images.githubusercontent.com/18009293/92117809-0cad0b80-edcc-11ea-9fc5-b3d83c94e254.png)

---

### 6. How to Share a Meeting Link

Sharing a meeting link is simple. Here’s how to do it:

- **Option 1:** Copy the meeting link from the meeting panel.
- **Option 2:** Copy the URL from the browser's address bar.

![chrome-capture-2024-9-1](https://github.com/user-attachments/assets/6f0ca2cd-8b8b-4b58-81e1-5775a177aa53)

If a user isn't logged in, they will be prompted to enter their name before joining the meeting. If they are logged in, the system will automatically use their site profile information (name and photo) for the meet.

---

### 7. Custom Jitsi

Our installation uses [Jitsi Docker](https://github.com/jitsi/docker-jitsi-meet). You can learn more about setting up a custom Jitsi installation by following [this tutorial](https://github.com/WWBN/AVideo/wiki/Custom-Jitsi).

---

This updated documentation is more organized and includes a new section explaining how to share meeting links, which simplifies the process for users.