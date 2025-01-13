The AVideo WebRTC plugin enables real-time streaming and includes the WebRTC2RTMP server as a core component. This plugin is designed to facilitate seamless integration of WebRTC-based live streaming with platforms that rely on RTMP protocols.

## Key Features

- **WebRTC to RTMP Conversion**: Real-time conversion of WebRTC streams into RTMP streams via the WebRTC2RTMP server.
- **Automatic Start**: The WebRTC2RTMP server starts automatically when the WebRTC plugin is enabled.
- **User-Friendly**: Simple setup and minimal configuration.

## Prerequisite Plugins

The WebRTC plugin requires the following plugins to function properly:

1. [[Live Plugin](https://github.com/WWBN/AVideo/wiki/Live-Plugin)](https://github.com/WWBN/AVideo/wiki/Live-Plugin)
2. [[Scheduler Plugin](https://github.com/WWBN/AVideo/wiki/Scheduler-Plugin)](https://github.com/WWBN/AVideo/wiki/Scheduler-Plugin)

Make sure these plugins are installed and activated before enabling the WebRTC plugin.

## How to Enable

1. Go to the **Plugin Manager** page.
2. Enable the **WebRTC plugin**.
3. Wait for about 1 minute, and the WebRTC2RTMP server will start automatically as part of the plugin.

## Configuration

No complex configurations are required. The only configurable option is the port number:

- By default, the server uses **port 3000**.
- To change the port, go to the WebRTC plugin settings in the Plugin Manager and set your desired port.

## Performance Note

The WebRTC2RTMP server, as part of the WebRTC plugin, does consume some CPU resources, but the usage is minimal for most setups. The number of live streams you can run simultaneously depends on your server's capacity. Ensure your server has sufficient resources if you plan to host multiple live streams at the same time.

## How to Use

You can find the live streaming options in two places:

1. **"Go Live" Menu**:
   - Look for an item called **"Go Live"** with a camera icon in the top menu. It is located alongside other options like "Encoder," "Upload," and "Meet."

2. **Live Configuration Page**:
   - When you visit your live configuration page, you will see two options:
     1. **Live Stream with Software**:
        - This option provides your streaming credentials. Use these credentials with software like OBS to start your live stream.
     2. **Live Stream with Webcam**:
        - This option allows you to go live directly from your webcam. When you click on it, your webcam will open automatically, and you can start streaming immediately.

Both options are designed to make live streaming simple. You can start a live stream with a single click, without needing to copy or paste any information.

## Troubleshooting

If something doesn't seem to be working, you can check the server status:

1. In the WebRTC plugin settings, click the **Server Status** button.
2. You will see detailed information about the server, including its current status and any errors.
3. If you need further help, check the **Log Section** on the Server Status page.

### Common Issues

1. **Server Not Starting**:
   - Ensure the WebRTC plugin is enabled.
   - Wait at least 1 minute after enabling the plugin.
2. **Port Issues**:
   - Verify that the port (default: 3000) is not blocked by a firewall.

