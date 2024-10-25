This document provides an overview of the AVideo API, including usage examples and authentication methods. The API enables third-party applications to interact with the AVideo platform. You can use this API to build custom applications or integrate with our mobile application.

## 1. Enabling the API Plugin

Ensure the **API plugin** is enabled on your AVideo installation. Access the **Info** button within the plugin settings to explore available resources. You must have admin privileges to access this information. Here’s an example from the demo site: [API Info](https://demo.avideo.com/plugin/API/info.php).

![chrome-capture-2023-1-8](https://user-images.githubusercontent.com/18009293/217550724-0aa59b4d-3f7d-46ad-abdb-eb1da0a80c79.gif)

## 2. Authentication

Most API calls require user authentication. You can submit either a raw password or an encoded password:

- **Raw Password**: Use the plain password directly.
- **Encoded Password**: Use a hashed password. Password hashes are unique per website. To generate a hash for a password, you can use the `encryptPass` endpoint. Example:

    ```
    https://demo.avideo.com/objects/encryptPass.json.php?pass=123
    ```

The response will provide the hash:

```json
{
    "hash": "f321d14cdeeb7cded7489f504fa8862b"
}
```

### Example API Calls

- **Raw Password**:
  ```
  https://demo.avideo.com/plugin/API/get.json.php?APIName=signIn&user=admin&pass=123
  ```

- **Encoded Password**:
  ```
  https://demo.avideo.com/plugin/API/get.json.php?APIName=signIn&user=admin&pass=f321d14cdeeb7cded7489f504fa8862b&encodedPass=true
  ```

## 3. Uploading Videos

The API allows you to upload videos from third-party applications. The Streamer handles all security, permissions, and encoding tasks. Follow the detailed [guide for uploading videos](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications) to learn how to set up video uploads.

## 4. Sample API Call Video Response

Below is an example output from calling the API:

```
https://demo.avideo.com/plugin/API/get.json.php?APIName=video&catName=default&rowCount=1
```

```json
{
    "error": false,
    "response": {
        "rowCount": 1,
        "totalRows": 60,
        "rows": [
            {
                "id": 7618408,
                "isLive": 1,
                "user": "movieclips",
                "name": "Daniel Neto",
                "type": "Live",
                "title": "Live 24 hours",
                "poster": "https://demo.avideo.com/plugin/Live/getImage.php?live_servers_id=0&u=movieclips&format=jpg",
                "views_count": 0,
                "duration": "Live",
                "videoLink": "https://demo.avideo.com/live/0/MovieclipsTrailers",
                ...
            }
        ]
    }
}
```

## 5. Collecting Video and Ad Play Statistics

To implement and collect statistics, you can follow the detailed [Developer Guide: Collecting Video and Ad Play Statistics](https://github.com/WWBN/AVideo/wiki/Developer-Guide:-Collecting-Video-and-Ad-Play-Statistics). This guide covers how to:

- Track how many times each video is played.
- Monitor how long each user watches a video and capture their last viewing position.
- Record ad play events to generate reports.
- Implement these features for different platforms, including web, mobile, and other devices.

### Important Details

- **Video Statistics**: Collects data on user interactions with videos, such as total play count, watch duration, and last watched position. Ensure you configure your API calls to send this data correctly.
- **Ad Statistics**: Requires tracking ad events such as impressions, clicks, and completions. Integration can vary based on the platform (e.g., web, mobile).

## 6. Additional Resources

- **API Plugin Documentation**: [AVideo API Plugin Documentation](https://github.com/WWBN/AVideo/wiki/API)
- **Video Upload Guide**: [Upload Videos from Third-Party Applications](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications)
- **Statistics Guide**: [Collecting Video and Ad Play Statistics](https://github.com/WWBN/AVideo/wiki/Developer-Guide:-Collecting-Video-and-Ad-Play-Statistics)
