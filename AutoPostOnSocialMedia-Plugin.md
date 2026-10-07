# AutoPostOnSocialMedia plugin

AutoPostOnSocialMedia posts links to your videos on **X (Twitter)**. Despite its name, X is the only network it supports. The plugin is free and included in AVideo.

It can post:

- one video, on demand, from **My videos** (admins only);
- a random video, with **Autopost now**;
- a random video on a weekly schedule.

The post contains only the video link. If the [BitLy](BitLy-Plugin) plugin is enabled, the Bitly short link is used.

## Configure it in the UI

1. Create a project and an app in the [X developer portal](https://developer.twitter.com/en/portal/dashboard). Give the app **Read and write** permission, then generate the API key/secret and the access token/secret for the account that will post.
2. In AVideo, go to **Admin Panel → Plugins**, enable **AutoPostOnSocialMedia**, and click **Edit parameters**.
3. Fill in the options below and **Save**.
4. Click **Autopost now** on the plugin row to test.

![AutoPostOnSocialMedia parameters](https://github.com/WWBN/AVideo/assets/18009293/6327bae9-15cc-4fca-920f-9823173d109e)

| Option | What to enter |
| --- | --- |
| `TwitterEnable` | Turns posting on (on by default). |
| `TwitterAPIKey`, `TwitterAPIKeySecret` | The app's API key and secret. |
| `TwitterAccessToken`, `TwitterAccessTokenSecret` | The access token and secret of the posting account. |
| `TwitterBearerToken` | Not needed for posting. |
| `apiVersion` | API version 1, 1.1 (default) or 2. |
| `postARandomVideoFromLastDays` | Random posts pick a video published in this period (default 12 months). |
| `debugMode` | Writes the X response to the AVideo log (on by default). Turn it off after testing. |

The plugin posts with the X API `statuses/update` call. X has restricted its older API for many account types. If every test fails with error 401 or 403, check your X developer account's access level and the app permissions.

## Post one video

Open **My videos**, find the video and click **Post On Twitter**. This button is shown to administrators only.

## Post on a schedule

1. Enable and configure the [Scheduler plugin](Scheduler-Plugin), including its cron job.
2. On the AutoPostOnSocialMedia row in **Admin Panel → Plugins**, click **Edit**.
3. Tick the days and hours when a random video should be posted, then click **Save**.

## Common questions

**Why does the test return 401/403?** The keys do not match the account, the app has no write permission, or your X access level does not allow this API call.

**Why was the same video posted twice?** Random posts can pick the same video again. Use a longer `postARandomVideoFromLastDays` period, or post manually.

**Can I share the error with support?** Share the HTTP code and message only, never keys or tokens. If a key was exposed, regenerate it in the X developer portal.
