# Use the AWS S3 plugin with an S3-compatible provider

The AWS S3 plugin may work with providers that implement the required S3 operations, but compatibility is not guaranteed by the word “S3-compatible.” Test upload, playback, seeking, privacy, and deletion.

⚠️ **Important**: Compatibility with non-AWS providers is not guaranteed. Some features may not work as expected depending on how closely the provider follows the S3 API specification.

### 🔧 Wasabi Configuration

To use Wasabi with this plugin, fill in the fields as follows:

- `region` → `us-east-1` (recommended default)
- `profile` → Leave this field **blank**
- `endpoint` → Use the correct endpoint based on your chosen Wasabi region:

| Wasabi Region | Endpoint URL |
|---------------|--------------|
| `us-east-1`   | `https://s3.wasabisys.com` |
| `us-east-2`   | `https://s3.us-east-2.wasabisys.com` |
| `us-west-1`   | `https://s3.us-west-1.wasabisys.com` |
| `eu-central-1`| `https://s3.eu-central-1.wasabisys.com` |

These values are necessary because Wasabi requires an explicit `endpoint`, unlike AWS where the plugin can infer it from the region.

✅ Other fields like `bucket_name`, `key`, and `secret` should be filled as usual.

## Common questions

**Why does an S3-compatible provider reject the request?** Check endpoint, region, signature version, bucket policy, credentials, and server clock.

**Does S3 compatibility guarantee every AVideo format works?** No. Test MP4, HLS file layout, privacy, seeking, deletion, and delivery cost with the installed plugin/provider.
