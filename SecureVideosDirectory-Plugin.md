# SecureVideosDirectory plugin

SecureVideosDirectory helps AVideo authorize media delivery instead of allowing every file URL to be used directly. It is one layer of access control, not DRM: an authorized viewer can still record or capture delivered content.

## Before enabling it

- Make a backup and test on staging.
- Confirm normal local playback works first.
- Identify whether the site uses Apache, Nginx, a proxy, CDN or external storage.
- Confirm the web server supports the protected-file method used by your deployment, such as Apache XSendFile.
- Keep a normal public test video and a protected test video for comparison.

| What you need | Why it is needed |
| --- | --- |
| AVideo administrator account | Enables and configures the plugin |
| Server administrator or root access | Installs and configures Apache XSendFile when local Apache storage is used |
| A known real video path | Prevents XSendFile from authorizing the wrong directory |
| A backup and test video | Gives you a safe way to undo and verify the change |

## Apache XSendFile

For Debian or Ubuntu with Apache, follow [Install Apache XSendFile](Install-Apache-XSendFIle). That page provides one copy-and-paste block that installs the module, checks the configuration, and reloads Apache.

The trusted media path must be the real location used by this installation. Nginx and container deployments require different configuration; Apache instructions do not apply to them.

## Enable and test

1. Open **Plugins**, enable **SecureVideosDirectory**, and review its parameters.
2. Test an authorized video from the normal player.
3. Copy the media request URL and test it while signed out.
4. Test an unauthorized user, an authorized group member and an administrator.
5. Test seeking, HLS/MP4, subtitles, downloads, embeds and CDN/storage combinations you use.
6. Inspect failed requests and `videos/avideo.log` before changing permissions.

The log can show the real media path used by the plugin. This is helpful when a file was moved or an XSendFile path is wrong.

![Log example showing the paths used by SecureVideosDirectory](https://user-images.githubusercontent.com/18009293/89545475-c74feb00-d7d9-11ea-8936-12c32412d87a.png)

## Restricting embeds

The plugin can use `embedWhiteList` and request-header allowlists. Treat them as compatibility controls, not strong identity proof: `User-Agent` and `X-Requested-With` headers can be forged by a client.

For `embedWhiteList`, add only domains you control or trust. Wildcards increase scope; prefer exact hostnames when possible. After saving, test from both an allowed and a disallowed page.

Add one pattern per line:

| Pattern | What it allows | Example match |
| --- | --- | --- |
| `example.com` | Only that exact domain | `example.com` |
| `*.example.com` | All subdomains below that domain | `video.example.com` |
| `example*.com` | Names beginning with the text before `*` | `example-partner.com` |
| `*.example.*` | Any subdomain and any ending around that name | `player.example.net` |

Example:

```text
*.mycompany.com
partner1.com
partner*.net
*.trusted.*
```

Use the narrowest pattern that works. For example, `partner1.com` is safer than `*.partner1.*` because it allows fewer unrelated hosts.

Header allowlists such as `userAgentWhitelist` and `HTTP_X_REQUESTED_WITHWhitelist` should be used only when a specific trusted application requires them. Do not put passwords or API keys in these fields.

These two fields use a JSON array, including square brackets and quotation marks:

```json
["TrustedPlayer/1.0", "TrustedMobileApp/2.0"]
```

```json
["com.example.android", "com.example.ios"]
```

`userAgentWhitelist` checks the browser/app identification text. `HTTP_X_REQUESTED_WITHWhitelist` checks a request header commonly sent by mobile apps. Both headers can be copied or forged, so they are compatibility filters, not passwords.

## Common problems

**Every video returns 403:** disable the plugin temporarily, verify XSendFile/real paths and inspect the authorization log. Do not make all directories world-writable.

**Local files work but CDN files fail:** confirm whether the selected CDN/storage integration supports this protection flow; origin authorization does not automatically protect an external public object.

**Embed works everywhere despite a whitelist:** verify the request actually uses the protected embed path and that proxy/CDN caching is not serving an old public response.

**Seeking/download fails:** check range-request handling and the response headers from the web server/proxy.

## Related delivery products

| Product or plugin | Added value |
| --- | --- |
| [Install Apache XSendFile](Install-Apache-XSendFIle) | Efficient protected delivery for supported local Apache setups |
| [VideoHLS](VideoHLS-Plugin) | Adaptive playback for changing viewer connections |
| [CDN](CDN-Plugin) | Faster, more reliable delivery to viewers in many locations |
| [CDN Storage](CDN-Storage) | Managed remote capacity for a growing video library |

Also review [video embed URL options](Video-Embed-URL-for-AVideo) when protected videos will be shown on another website.
