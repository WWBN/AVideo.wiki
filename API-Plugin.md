# API plugin documentation

The API plugin lets other applications (mobile apps, your own website, scripts) read and change data on your AVideo site. It is free and included in AVideo, and it must be enabled for the mobile apps.

Full developer guide:

- [AVideo API](AVideo-Platform-API) — endpoints, authentication, examples
- [Third-party video uploads](Upload-videos-from-third-party-applications)

## Settings

Go to **Admin Panel → Plugins**, find **API**, and click **Edit parameters**.

| Option | What it does |
| --- | --- |
| `APISecret` | The server-wide secret for trusted integrations. If you never saved it, the default is derived from the site's installation salt. On sites first installed with version 29.0 or older, set your own long random value (see [GHSA-cgxg-w55c-w2m3](https://github.com/WWBN/AVideo/security/advisories/GHSA-cgxg-w55c-w2m3)). Change it if it leaks, then update the integrations that use it. |
| `documentationAllowedIPs` (**Documentation allowed IPs**) | IP addresses that may open the API documentation without signing in. Empty = administrators only. It does not give access to the API itself. |
| `standAloneFFMPEG` | Address of an external FFmpeg server, if you use one (see [External FFmpeg server](External-FFMPEG-Server-Setup)). |

Buttons on the plugin row:

- **Info** opens the interactive API documentation (`https://your-domain.com/plugin/API/`).
- **FFmpeg Process** and **Test Remote FFmpeg** are for the external FFmpeg server.

Use **FFmpeg Process** from the site's administrative interface to stop a process. The local security patch reviewed on 2026-11-28 is not a complete CSRF fix: a known exception for local requests can also accept a malicious request forwarded by a proxy on the same server. That exception was explicitly retained and remains a release blocker. See the [technical API plugin reference](Technical-Plugin-API) for the affected conditions and validation limits.

API secrets must remain in trusted server-side applications; never put them in iframe URLs, public JavaScript, mobile packages or tickets.

## Related integration plugins

| Plugin | Added value |
| --- | --- |
| [Mobile Manager](MobileManager-Plugin) | Settings for the AVideo mobile app |
| [Notifications](Notifications-Plugin) | Sends a webhook when a new video is published |
| [Video HLS](VideoHLS-Plugin) | Adds adaptive video workflows for connected applications |
