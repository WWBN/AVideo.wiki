This guide provides instructions for developers on how to accurately collect and send video and ad play statistics to AVideo. These statistics are crucial for generating accurate reports on user interactions and ad performance.

## 📊 Overview

AVideo tracks:
- **Video Play Statistics**: Monitors when videos start and end, and logs viewing duration.
- **Ad Play Statistics**: Captures events and interactions with ads to provide detailed insights.

---

## 1. **Video Play Statistics** 🎥

### Tracking Requirements
For video tracking, developers must capture two key events:
- **Play Event**: When the video starts.
- **End Event**: When the video finishes.

Additionally, while the video is playing, a request should be sent every **30 seconds** to log the current progress.

### Endpoint
**URL**: `{webSiteRootURL}/objects/videoAddViewCount.json.php`

### Parameters

| **Parameter**           | **Description**                                               | **Required** | **Example**       |
|------------------------|---------------------------------------------------------------|--------------|------------------|
| `id`                   | The unique ID of the video being watched.                     | Yes          | `4416`           |
| `currentTime`          | The current position in the video (in seconds).               | Yes          | `120`            |
| `seconds_watching_video` | Duration watched since the last log (in seconds).            | Yes          | `30`             |
| `PHPSESSID`            | The PHP session ID, identifying the user's session.           | Yes          | `ea0ga3uh3ej0hdlplbs706nva3` |
| `user`                 | The username for authentication.                              | Yes          | `username`       |
| `pass`                 | The password or token for authentication.                     | Yes          | `userpassword`   |

### Example API Call

**1. Initial Play Event**
When the video starts:
```json
POST {webSiteRootURL}/objects/videoAddViewCount.json.php
{
    "id": "4416",
    "currentTime": "0",
    "seconds_watching_video": "0",
    "PHPSESSID": "ea0ga3uh3ej0hdlplbs706nva3",
    "user": "username",
    "pass": "userpassword"
}
```

**2. Progress Tracking (Every 30 Seconds)**
Send the following request every 30 seconds while the video is playing:
```json
POST {webSiteRootURL}/objects/videoAddViewCount.json.php
{
    "id": "4416",
    "currentTime": "120",
    "seconds_watching_video": "30",
    "PHPSESSID": "ea0ga3uh3ej0hdlplbs706nva3",
    "user": "username",
    "pass": "userpassword"
}
```

**3. End Event**
When the video ends:
```json
POST {webSiteRootURL}/objects/videoAddViewCount.json.php
{
    "id": "4416",
    "currentTime": "600",
    "seconds_watching_video": "600",
    "PHPSESSID": "ea0ga3uh3ej0hdlplbs706nva3",
    "user": "username",
    "pass": "userpassword"
}
```

---

## 2. **Ad Play Statistics** 🛑

### Endpoint
**URL**: `{webSiteRootURL}/plugin/AD_Server/log.php`

### Parameters

| **Parameter**           | **Description**                                               | **Required** | **Example**       |
|------------------------|---------------------------------------------------------------|--------------|------------------|
| `label`                | The type of ad event (e.g., `AdStarted`, `AdMidpoint`).       | Yes          | `AdStarted`      |
| `videos_id`            | The ID of the video associated with the ad.                   | Yes          | `4416`           |
| `video_position`       | The timestamp in the video when the ad event occurred.        | Yes          | `0.00`           |
| `user`                 | The username for authentication.                              | Yes          | `username`       |
| `pass`                 | The password or token for authentication.                     | Yes          | `userpassword`   |

### Example API Call

```json
POST {webSiteRootURL}/plugin/AD_Server/log.php
{
    "label": "AdStarted",
    "videos_id": "4416",
    "video_position": "0.00",
    "user": "username",
    "pass": "userpassword"
}
```

### Ad Event Labels

| **Label**                     | **Description**                                | **Importance**      |
|------------------------------|------------------------------------------------|--------------------|
| `AdStarted`                  | When an ad starts playing.                     | **Important**      |
| `AdFirstQuartile`            | When the ad reaches 25% completion.            | **Important**      |
| `AdMidpoint`                 | When the ad reaches 50% completion.            | **Important**      |
| `AdThirdQuartile`            | When the ad reaches 75% completion.            | **Important**      |
| `AdCompleted`                | When the ad finishes playing.                  | **Important**      |
| `AdPaused`                   | When the ad is paused.                         | **Optional**       |
| `AdResumed`                  | When the ad resumes after a pause.             | **Optional**       |
| `AdSkipped`                  | When the ad is skipped.                        | **Optional**       |
| `AdClicked`                  | When the ad is clicked by the user.            | **Optional**       |
| `AdError`                    | When an error occurs during ad playback.       | **Important**      |
| `AdMuted`                    | When the ad is muted.                          | **Optional**       |
| `AdUnmuted`                  | When the ad is unmuted.                        | **Optional**       |
| `AdRewind`                   | When the ad is rewound.                        | **Optional**       |
| `AdFullscreen`               | When the ad is played in fullscreen mode.      | **Optional**       |
| `AdCreativeView`             | When the ad creative is viewed.                | **Optional**       |
| `AdExitFullscreen`           | When the ad exits fullscreen mode.             | **Optional**       |
| `AdAcceptInvitationLinear`   | When an invitation to interact with a linear ad is accepted. | **Optional**       |
| `AdCloseLinear`              | When a linear ad is closed.                    | **Optional**       |

### Notes:
- Events marked as **Important** are essential and should be logged to provide a comprehensive understanding of ad performance.
- Events marked as **Optional** provide additional insights but are not critical for the basic functioning of ad tracking.

### Important Notes 📝
- Always send the `user` and `pass` parameters to authenticate the user and link the event to their account.
- Errors during ad playback should be logged with the `AdError` event, providing details in the `video_position` parameter.

---

## 📱 Cross-Platform Implementation

Ensure the implementation is consistent across platforms:
- **Web Implementation**: Use the JavaScript guidelines detailed in the [AVideo JS event tracking guide](https://github.com/WWBN/AVideo/blob/master/plugin/PlayerSkins/events/playerAdsEvents.js) for tracking events in web players.
- **Mobile Platforms**: Adapt the API calls for iOS and Android using native video player APIs (e.g., AVPlayer for iOS and ExoPlayer for Android).
- **Smart TV Platforms**: Utilize the SDKs available for platforms like Roku and Android TV to implement similar tracking logic.
