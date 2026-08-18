
# WebRTC plugin

The **AVideo WebRTC plugin** enables browser-based real-time streaming and can use the **WebRTC2RTMP server** to feed the Live system. Available video-call, stream-duration, watermark and concurrency features depend on the installed plugin/server version and current service plan.

## Key Features

| Feature | Benefit |
| --- | --- |
| WebRTC to RTMP conversion | Broadcast from a browser into the AVideo Live workflow |
| Video calls | Offer real-time conversations when the required network services are available |
| Automatic start | The WebRTC2RTMP service starts with the enabled plugin |
| Simple browser experience | Reduces the need for a separate broadcasting program for basic use |

## Prerequisite Plugins

The WebRTC plugin requires the following plugins to function properly:

1. [Live Plugin](Live-Plugin)
2. [Scheduler Plugin](Scheduler-Plugin)

Make sure these plugins are installed and activated before enabling the WebRTC plugin.

## How to Enable

1. Go to the **Plugin Manager** page.
2. Enable the **WebRTC plugin**.
3. Wait for about 1 minute, and the WebRTC2RTMP server will start automatically as part of the plugin.

## Configuration

The visible plugin form may be short, but production also requires HTTPS, firewall/NAT, browser permissions and server capacity. Review the current parameters, including the service port:

- By default, the server uses **port 3000**.
- To change the port, go to the WebRTC plugin settings in the Plugin Manager and set your desired port.

## Performance Note

The WebRTC2RTMP server consumes CPU, memory and network resources. Usage varies with codec, resolution, duration and concurrency; measure it on your server before an event.

## Choose the plan that fits your service

Plans and limits can change, so use the values shown in the plugin or Marketplace account when buying. The starter option is a low-risk way to test, while a paid plan can turn browser broadcasting into a professional product.

| Plan type | Good for | Reason to upgrade |
| --- | --- | --- |
| Starter/free option | A first test, demonstration, or occasional short broadcast | Confirm the browser, microphone, camera, and Live connection work |
| Paid service | Longer events, more simultaneous use, and branding options | Use limits and features available in the selected plan |

### Video Call Feature

Video-call capacity can grow with your business. Choose a plan and server capacity for the participant count and call duration you want to offer; viewer devices, connection quality, and TURN availability also affect the experience.

### Plan differences

Depending on the current plan, paid options may include:

- **Multiple Simultaneous Streams**: Run more than one supported stream at the same time.
- **Longer Stream Durations**: Depending on the current purchased plan.
- **Watermark-Free Streaming**: Remove the service watermark when the selected plan allows it.

See the [WebRTC2RTMP Marketplace](https://streamphp.com/marketplace/WebRTC2RTMP/) for current plan limits and prices.

## How to Use

You can find the live streaming options in two places:

1. **"Go Live" Menu**:
   - Look for an item called **"Go Live"** with a camera icon in the top menu. It is located alongside other options like "Encoder," "Upload," and "Meet."

![image](https://github.com/user-attachments/assets/6712b1b8-b280-41f6-b9f3-bfe1abce47be)

2. **Live Configuration Page**:
   - When you visit your live configuration page, you will see two options:
     1. **Live Stream with Software**:
        - This option provides your streaming credentials. Use these credentials with software like OBS to start your live stream.
     2. **Live Stream with Webcam**:
        - This option allows you to go live directly from your webcam. When you click on it, your webcam will open automatically, and you can start streaming immediately.

![chrome-capture-2025-0-13 (3)](https://github.com/user-attachments/assets/0a49aaf5-8ebf-4f7b-8105-52b0dbeae9d6)

Both options are designed to make live streaming simple. You can start a live stream with a single click, without needing to copy or paste any information.

## Troubleshooting

If something doesn't seem to be working, you can check the server status:

1. In the WebRTC plugin settings, click the **Server Status** button.
2. You will see detailed information about the server, including its current status and any errors.
3. If you need further help, check the **Log Section** on the Server Status page.

![image](https://github.com/user-attachments/assets/e84d6b4c-b547-4117-b71b-907bce5d0a5f)

![chrome-capture-2025-0-14](https://github.com/user-attachments/assets/08985363-cded-4728-a6a9-a9ebc1be4e42)

#### Forcing Stop, Update, and Restart of the WebRTC Server

If the WebRTC server is not functioning as expected or you need to update it manually, follow these steps:

1. **Run the maintenance tool with one copy and paste:**

   ```bash
   cd /var/www/html/AVideo/plugin/WebRTC/tools && php forceAll.php
   ```

   This tool stops, updates, and restarts the WebRTC server.

2. **Expected Output**:
   The script performs the following actions:
   - Searches for the WebRTC server's port (default: 3000 or configured port).
   - Stops the server if it's already running.
   - Checks and applies updates to ensure the latest version is running.
   - Restarts the server.

   Example output:
   ```plaintext
   Starting WebRTC Server
   Searching for port: 3000
   No Need to kill, port NOT found
   WebRTC::checkAndUpdate: You are already running the latest version.
   Starting WebRTC Server
   [15-Jan-2025 12:54:46 Africa/Abidjan] Socket error: Connection refused
   [15-Jan-2025 12:54:46 Africa/Abidjan] Port 3000 is not open, start the server
   execAsync Linux: nohup sh -c "/var/www/html/AVideo/plugin/WebRTC/WebRTC2RTMP --port=3000 > /var/www/html/AVideo/videos/WebRTC2RTMP.log  & echo \$!" > /dev/null 2>&1 &
   Command output: []
   Return value: 0
   ```

3. **Verify the Server Status**:
   After running the script, check the WebRTC server status to confirm it's running correctly.
   - Navigate to the **Server Status** section in the WebRTC plugin settings.
   - Look for confirmation that the server is active and ready to use.

4. **Log File**:
   If there are issues, consult `/var/www/html/AVideo/videos/WebRTC2RTMP.log` for more details.

5. **Important Notes**:
   - Ensure the configured port is not blocked by a firewall.
   - If the server still doesn't start, verify that the WebRTC plugin is enabled and properly configured.

### Common Issues

1. **Server Not Starting**:
   - Ensure the WebRTC plugin is enabled.
   - Wait at least 1 minute after enabling the plugin.
2. **Port Issues**:
   - Verify that the port (default: 3000) is not blocked by a firewall.

### Resolving Update Issues with Git Pull

If you encounter update conflicts or permission errors, follow [the update-failure checklist](How-to-Update-your-AVideo-Platform#if-the-update-fails) and review the WebRTC service account and file ownership before retrying.
