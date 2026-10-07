# “The media playback was aborted” or “The media could not be loaded”

These player errors are covered by the complete playback guide:

➡️ [What to Do if a Video Does Not Play](What-to-do-if-your-video-does-not-play)

Quick checks:

1. Does another video on your site play? If not, the problem is site-wide (server, storage, CDN or HTTPS).
2. Is the video published (for example **Active** or **Unlisted**)? A video that is still encoding or marked **Broken Missing files** cannot play. See [Video Statuses](Video-Statuses).
3. In the browser's Network panel, which media request fails first, and with which status code (`403`, `404`, `5xx`)?

Before asking for help, write down the video URL, the exact time, the browser/device, whether other videos work, and the failed media request. Do not share cookies, authorization headers or protected media URLs publicly.
