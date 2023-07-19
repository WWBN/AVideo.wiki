The VideoOffline Plugin allows users to save videos locally for offline viewing in popular web browsers on both PC and mobile devices. This plugin takes into account the storage limits imposed by the browser.

> This feature is not available in the mobile app

## Features

- Works in major web browsers on PC and mobile devices.
- Allows users to save videos for offline viewing.
- Converts HLS videos to MP4 format and stores them locally.
- Utilizes browser storage for efficient video caching.

## How it Works

The VideoOffline Plugin converts HLS videos into MP4 format and saves the corresponding blob code locally, ensuring compatibility across different browsers and devices.

Please note that the maximum file size limit is determined by the browser. While the specific maximum file size may vary, successful tests have shown the capability to store 2-hour-long videos.

## Expiration Time

The VideoOffline Plugin provides the option to set an expiration time for offline videos. Users will need to renew the offline availability after the predefined expiration period.

## Usergroup Privileges

You can configure the VideoOffline Plugin to grant offline privileges only to specific user groups. By selecting certain user groups, such as those with a subscription through the [Subscription Plugin](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin), you can provide offline benefits to eligible users.