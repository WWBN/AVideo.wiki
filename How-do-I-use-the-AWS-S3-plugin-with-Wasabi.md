# Use the AWS S3 plugin with an S3-compatible provider

The [AWS_S3 plugin](Use-AWS-S3-on-AVideo-Platform) (paid add-on from the [AVideo plugin marketplace](https://streamphp.com/marketplace/)) also works with many S3-compatible providers, such as Wasabi. "S3-compatible" does not guarantee that everything works, so test upload, playback, seeking and deletion with an unimportant video first.

The difference from Amazon S3: you **must** fill the `endpoint` setting, and `region` must be the region of your bucket.

## Wasabi settings

Open **Admin Panel → Settings → S3, B2, FTP settings** (or **Plugins** → **AWS_S3** → **Edit parameters**) and fill in:

| Setting | Value |
| --- | --- |
| `region` | The region of your Wasabi bucket, for example `us-east-1` |
| `bucket_name` | Your bucket name |
| `key` / `secret` | The access key and secret key created in Wasabi |
| `endpoint` | The endpoint of that region, starting with `https://` (see below) |
| `profile` | Leave empty |

Examples of Wasabi endpoints:

| Wasabi region | `endpoint` |
| --- | --- |
| `us-east-1` | `https://s3.wasabisys.com` |
| `us-east-2` | `https://s3.us-east-2.wasabisys.com` |
| `us-west-1` | `https://s3.us-west-1.wasabisys.com` |
| `eu-central-1` | `https://s3.eu-central-1.wasabisys.com` |

For other regions, use the endpoint listed in your Wasabi account. Region and endpoint must belong to the same region.

Save, then click **Upload Test** on the **AWS_S3** row in **Plugins**.

## Common problems

| Problem | What to check |
| --- | --- |
| The test fails with an endpoint error | `endpoint` must be the full address starting with `https://`. |
| The test fails with a signature or region error | `region` does not match the bucket's region or the endpoint. |
| Access denied | Key and secret, and the permissions of that key on the bucket. |
| Links stop working or return 403 | Check the server clock: signed links depend on the correct time. |

HLS files are not stored by this plugin; see [Storage options](Storage-Options).
