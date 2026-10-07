# CDN for Videos Only — Legacy Method

> **Old method.** This page describes the `videosCDN` setting, used before the AVideo [CDN plugin](CDN-Plugin) existed to put a third-party CDN in front of your files. For a new setup use the [CDN plugin](CDN-Plugin) or [CDN Storage](CDN-Storage) instead. See also [Storage options](Storage-Options).

## What `videosCDN` does

`videosCDN` is an option of the **CustomizeAdvanced** plugin: **Plugins** (left menu) → **CustomizeAdvanced** → **Edit parameters**, tick **Show Advanced Options**. When it contains an address (for example `https://media.your-domain.com/`), AVideo uses that address instead of your site address for video files **and** for static files such as images, CSS and JavaScript.

It does not copy or upload any file. The other address must serve exactly the same files as your site; usually it is a "pull" CDN or proxy whose origin is your AVideo site.

The old guide used this because some proxy/CDN plans rejected large uploads: the site (and uploads) stayed on the main domain, and only the delivery went through a separate media domain. A proxy can limit request size, duration or number of requests, so uploads through any proxy must be tested.

## Important

- If you use the AVideo [CDN plugin](CDN-Plugin), leave `videosCDN` empty: when it is filled, it replaces the CDN plugin's address.
- Private, paid or password-protected videos can be exposed if the CDN caches them publicly. Test access rules before using it.
- 360° videos of the VR360 plugin are not served through this address.

## Test before using it

1. Play an MP4 video and seek near the end.
2. Play an HLS video in every quality.
3. Check images, styles and scripts load (the page looks normal).
4. Test a private or paid video while signed out: it must not play.
5. Delete or replace a test video and check the CDN does not keep serving the old file.
6. Upload a large video and check it reaches the Encoder and plays.

To undo, empty `videosCDN` and click **Clear Cache Directory** in the left menu.
