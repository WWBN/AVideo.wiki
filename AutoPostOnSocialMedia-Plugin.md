# AutoPostOnSocialMedia plugin

AutoPostOnSocialMedia posts selected AVideo video links to X/Twitter. Despite the general plugin name, the current source describes Twitter/X support.

Provider API access, plans, permissions, and endpoint rules can change independently of AVideo.

## Configure it in the UI

1. Create an application in the [X/Twitter developer portal](https://developer.twitter.com/en/portal/dashboard).
2. Give it only the permission needed to create posts.
3. In AVideo, open **Admin → Plugins → AutoPostOnSocialMedia → parameters**.
4. Enter the API key, API key secret, access token, and access-token secret issued for that application.
5. Select the API version available to the provider account and compatible with the installed plugin.
6. Save and select **Autopost now** on the plugin row to test.

![AutoPostOnSocialMedia parameters](https://github.com/WWBN/AVideo/assets/18009293/6327bae9-15cc-4fca-920f-9823173d109e)

To post one video manually, open **Video Manager**, find the video, and select **Post On Twitter**.

| Setting | Purpose |
| --- | --- |
| `TwitterEnable` | Enables the X/Twitter integration |
| API/access-token fields | Authenticate the application/account; keep them private |
| `apiVersion` | Selects the provider API version used by the installed plugin |
| `postARandomVideoFromLastDays` | Limits the age range used for supported random reposting |
| `debugMode` | Adds diagnostic logging; disable after testing if it exposes excessive details |

## Common questions

**Why does the test return 401/403?** Check application permission, token/account pairing, API plan/version, and whether write access is approved.

**Why was the same video posted twice?** Review manual actions, scheduled jobs, and random-post configuration before retrying.

**Should I share the API response and keys with support?** Share the sanitized error and HTTP status, never tokens or secrets. Rotate any exposed credential.
