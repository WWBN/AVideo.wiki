# How video count works

This page explains when AVideo adds a view to a video, why a view is sometimes not added, and how to check it.

## When a view is counted

- **Videos and audio played on your site**: when the viewer starts playing. While the video plays, the player also reports the watch time (on play, pause, at the end, and every 30 seconds of video).
- **Embedded videos (YouTube, Vimeo, other links), articles, images, PDF files and series**: when the page is opened, because AVideo cannot see the play button of an external player.

## One view per viewer

AVideo counts **one view per viewer for each video**:

- For a signed-in user: one view per account. Watching again later, on any device, does not add a view.
- For a visitor who is not signed in: one view per IP address or browser session.

Later visits only update the viewer's watch time and position. AVideo decides this from the saved viewing statistics, so if old statistics are deleted (for example by the [VideosStatistics](VideosStatistics-Plugin) clean-up), the same viewer can be counted again.

Visitors who share an IP address (an office, a school, a mobile network) and are not signed in may be counted as one viewer.

## When a view is not counted

| Reason | Message in the response |
| --- | --- |
| The request comes from a search engine or other bot | `Bot Not Allowed` |
| No video ID was sent | `Permission denied` |
| The browser blocks cookies (common when the video is embedded on another website) | `Cookie is disabled` |
| This viewer already has a view for this video | `View not added, the user already have a view in this session`, or `You already watched this video ...` |
| The same moment was reported twice within a few seconds | `Duplicate view count ignored` |
| The viewer is not allowed to watch the video | the request is refused |

## Check it in your browser

1. Open a video and press **F12** to open the developer tools, then the **Network** tab. See [Using your browser console](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors).
2. Play the video and look for a request to `objects/videoAddViewCount.json.php`.
3. Open its response. A working response looks like this:

```json
{
    "seconds_watching_video": 12,
    "currentTime": 30,
    "status": true,
    "count": 38,
    "videos_id": 42217,
    "countHTML": "38",
    "users_id": 1,
    "session_id": "211f9b7fb59300c08195e02f8296deac"
}
```

`count` is the current number of views. When the view was not added, a `msg` field explains why (see the table above).

![Expected Response Image](https://github.com/WWBN/AVideo/assets/18009293/272e355f-b10e-4476-b4d2-eaf482ca8663)

## For developers: send views from your own player

Send a `POST` request to `https://your-domain.com/objects/videoAddViewCount.json.php` with:

| Parameter | Value |
| --- | --- |
| `id` | The video ID |
| `currentTime` | Current position in the video, in seconds |
| `seconds_watching_video` | Seconds of playback since your previous request |

Rules:

- The request must carry the AVideo session cookie. Requests without it are refused with `Cookie is disabled` (the AVideo mobile apps are the only exception). Keep the cookie between requests, or send the `session_id` from the previous response as the `PHPSESSID` URL parameter.
- To count signed-in users, the session must belong to a signed-in user.
- Requests are rate limited (about 240 per minute).

Example from a web page on the same site (jQuery):

```javascript
var seconds_watching_video_to_send = seconds_watching_video;
seconds_watching_video = 0; // reset the counter after each request
$.ajax({
    url: 'https://your-domain.com/objects/videoAddViewCount.json.php',
    method: 'POST',
    data: {
        id: videos_id,
        currentTime: currentTime,
        seconds_watching_video: seconds_watching_video_to_send
    },
    success: function(response) {
        PHPSESSID = response.session_id;
    }
});
```

See also [Collecting video and ad playback statistics](Developer-Guide-Collecting-Video-and-Ad-Play-Statistics) and [How trending works](How-trending-works).
