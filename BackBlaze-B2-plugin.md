# Configuring Backblaze B2 cloud storage in AVideo

The **Blackblaze_B2** plugin stores your video files in a [Backblaze B2](https://www.backblaze.com/) bucket instead of your server's disk. Blackblaze_B2 is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). (The plugin name keeps the historical spelling "Blackblaze".)

A video tutorial is linked in the plugin description: <https://tutorials.wwbn.net/v/111>.

## What it stores

- MP4, WebM and MP3 files, and HLS files, of new videos are uploaded to the bucket when the Encoder delivers them. The local files are replaced by tiny placeholder files that AVideo needs; do not delete them.
- When you delete a video in AVideo, its files are deleted from the bucket too.

## 1. Prepare Backblaze

1. Create a B2 account and a bucket. Write down the bucket name and the bucket's **Endpoint** (shown on the bucket, for example `s3.us-west-004.backblazeb2.com`).
2. Get your **Master Application Key**: its **keyID** and **applicationKey**. The plugin works with the master key only; keys restricted to one bucket are not supported yet. The application key is shown only once, so copy it. Generating a new master key invalidates the old one, so do not do it if another service already uses it.

## 2. Configure the plugin

Open **Admin Panel → Settings → S3, B2, FTP settings** (or **Plugins** → **Blackblaze_B2** → **Edit parameters**), enable the plugin and fill in:

| Setting | What to enter |
| --- | --- |
| `bucket_name` | The bucket name, exactly as in Backblaze |
| `keyId` | The master key's keyID |
| `applicationKey` | The master application key |
| `Endpoint` | The bucket's endpoint, without `https://`. Replace the default `s3.us-west-000.backblazeb2.com` with yours |
| `CDN_Link` | Optional. Address of a CDN in front of the bucket, for example [Cloudflare](https://help.backblaze.com/hc/en-us/articles/217666928-Using-Backblaze-B2-with-the-Cloudflare-CDN) |
| `useDirectLink` | Keep checked (default): the player loads files straight from B2. If unchecked, your site redirects each request to B2, which needs Apache XSendFile |
| `presignedRequestSecondsTimeout` | How long each access link works, in seconds. Default `43200` (12 hours) |
| `usePublicBucket` | Check only if the bucket is public. Links then have no access token |

![Bucket name](https://user-images.githubusercontent.com/18009293/104764727-8f64b080-5746-11eb-9bcb-15dfc157f4b7.png)

![Where the keyID is shown](https://user-images.githubusercontent.com/18009293/104764932-d5217900-5746-11eb-8d75-ffda15f365ea.png)

![Where the application key is shown](https://user-images.githubusercontent.com/18009293/104764961-df437780-5746-11eb-8b37-df013b44b70a.png)

![Plugin settings](https://user-images.githubusercontent.com/18009293/104765009-faae8280-5746-11eb-9839-0803b78922e3.png)

Click **Save changes**.

## 3. Test

1. In **Plugins**, click **Test it** on the **Blackblaze_B2** row. It uploads a small test file and shows the upload result, a download link and the total storage used. Open the link; you should see the test file.
2. Upload a short video, wait until it is encoded, and play it while signed out. In the browser's developer tools (F12 → **Network**) the video file should come from B2 (or from your `CDN_Link`).

## Existing videos

Only videos encoded after you enable the plugin go to B2. Videos that were already on your server stay there and keep playing from your server.

## Common problems

| Problem | What to check |
| --- | --- |
| **Test it** shows an error | `keyId` and `applicationKey` must be the master key; `bucket_name` must match exactly. |
| You receive an e-mail "BackBlaze fail" | AVideo could not connect to B2 after several tries. Check the keys and the server's internet access. |
| Upload works but the video does not play | Check `Endpoint`, `usePublicBucket` (only for public buckets), `CDN_Link`, and the server clock. |

Only one storage plugin should be enabled at a time; see [Storage options](Storage-Options).
