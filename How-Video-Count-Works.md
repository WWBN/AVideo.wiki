Our video platform categorizes videos into two types:

1. **Embedded Videos**: These are videos from other sites that are displayed on our platform.
2. **Native Videos**: These are videos that are stored and played directly from our server.

### Native Videos

For Native Videos, a view is counted each time the play button is triggered.

### Embedded Videos

Since we don't have control over when the play button is activated on Embedded Videos, a view is counted each time a page with an embedded video is loaded.

### View Count Mechanism

Every 30 seconds, our platform sends a request to count the video view. This view count is also stored in a cookie, and with each subsequent page view, another video view count request is sent.

We have implemented measures to avoid duplicate counts. When a view count request is received, we perform checks to identify the origin of the request. If we detect that the same video has been accessed more than once, we will only count it as a single view. 

We identify the request source using the following methods:

1. We check the user's ID.
2. If the user is not logged in, we check the session ID (Note: Session IDs do not work on iframes).
3. If the session is different, we check the client's IP address.

If a video view is already registered, we only update the video progress, indicating how long the user has watched the video. 

### Checking the Functionality

To verify if the view count mechanism is working correctly, you can check your browser's console log for a request to this URL:

`https://yoursite.com/objects/videoAddViewCount.json.php`

A successful response will look like this:

```json
{
    "seconds_watching_video": 12,
    "status": true,
    "count": 38,
    "videos_id": 42217,
    "countHTML": "38",
    "resp": 436090,
    "users_id": 1,
    "session_id": "211f9b7fb59300c08195e02f8296deac"
}
```

![image](https://github.com/WWBN/AVideo/assets/18009293/272e355f-b10e-4476-b4d2-eaf482ca8663)

If you receive a response that differs from the example, there may be an issue with the video view count mechanism.