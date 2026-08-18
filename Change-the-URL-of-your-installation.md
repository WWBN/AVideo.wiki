# Changing the domain or URL of an AVideo installation

Changing the public URL affects sign-in, Encoder callbacks, live hooks, embeds, storage/CDN links, payment webhooks, mobile apps and search engines. Plan a maintenance window and keep the old URL available long enough to verify redirects.

## Before the change

1. Back up the database, `videos/`, `.env` if used, and all application/Encoder configuration.
2. Lower DNS TTL in advance when you control it.
3. Create DNS records for the new domain and obtain a valid HTTPS certificate.
4. Inventory integrations that contain the old URL: Encoder, Live/NGINX hooks, Socket/WebRTC, CDN/storage, OAuth, payments, SMTP links, mobile apps and external embeds.
5. Decide whether the installation is also moving to a different directory/server. A path move is separate from a domain change.

## Change the main AVideo URL

Update `webSiteRootURL` in:

```text
[AVideo directory]/videos/configuration.php
```

Use the complete public base URL, including HTTPS, any subfolder and the final slash, for example:

```php
$global['webSiteRootURL'] = 'https://video.example.com/';
```

Do not post the rest of this file publicly; it contains database credentials.

![Example of the main AVideo URL in configuration.php](https://user-images.githubusercontent.com/18009293/94989297-f8cf0380-0549-11eb-86e4-053e1331001f.png)

If the filesystem location also changed, verify `systemRootPath` in the same file. Use the real absolute directory and preserve its trailing directory separator as expected by the generated configuration.

## Update surrounding services

- Change the Encoder's Streamer/site URL and test a small upload.

  ![Change the Encoder URL in AVideo](https://user-images.githubusercontent.com/18009293/94989365-a80bda80-054a-11eb-918a-858b9fa1ee63.png)

- Change AVideo's configured Encoder URL if the Encoder address changed.
- Update NGINX RTMP callback hooks and Live plugin player/stats/control addresses.
- Review CustomizeAdvanced and other plugins for hard-coded domains.

  ![Review hard-coded URLs in CustomizeAdvanced](https://user-images.githubusercontent.com/18009293/94989406-f7520b00-054a-11eb-9ff4-bc00fb4eadd8.png)

- Update Apache/Nginx virtual host, reverse proxy, CORS, Content-Security-Policy and trusted-proxy configuration.
- Update CDN origins, object-storage public URLs and cache rules.
- Update OAuth redirect URIs, payment webhooks and other third-party callbacks in both AVideo and the provider dashboard.
- Update cron jobs, systemd services, mobile apps and external iframe/embed code.

  ![Change the Streamer URL in the Encoder configuration](https://user-images.githubusercontent.com/18009293/94989341-64b16c00-054a-11eb-99a7-f75b4d45c59d.png)

Search the application configuration and database-backed plugin parameters for the old hostname, but do not run a blind database-wide text replacement: serialized/JSON data, historical descriptions and signed URLs can be damaged.

## Redirect the old address

After the new site works, configure a permanent redirect from the old public URL to the matching new URL when appropriate. Keep internal RTMP hooks and webhooks in mind: some clients do not follow redirects correctly, so update their configured endpoints instead of relying on the redirect.

Avoid redirect loops between the CDN/proxy and origin. Ensure the application receives the correct original HTTPS protocol.

## Verification checklist

- Sign in and sign out with a normal user.
- Request a password-reset e-mail and inspect its link.
- Play MP4 and HLS while signed out.
- Upload and encode a small test file.
- Publish and watch a short live test if Live is used.
- Test protected/unlisted/group/paid content.
- Test external storage/CDN, thumbnails, subtitles and downloads.
- Test iframe embeds on an allowed external domain.
- Verify OAuth, payment and notification callbacks.
- Inspect browser console/network and AVideo/Encoder/web-server logs for the old hostname.

Only retire the old host/certificate after traffic and logs show that required clients have moved.
