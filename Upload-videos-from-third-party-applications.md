# Upload videos from third-party applications

A mobile app, a script or another system can send a file to AVideo with one HTTP `POST` request to:

```
https://your-domain.com/plugin/MobileManager/upload.php
```

Replace `your-domain.com` with your site address. Video and audio files are sent to your Encoder for conversion; images are published right away. A sample project is available at [WWBN/Upload-Sample](https://github.com/WWBN/Upload-Sample).

The [AVideo API](AVideo-Platform-API) has no file-upload method. Use it after the upload if you need to change the video details (method `video_save`).

---

## Before you start

- The account must be allowed to upload. See [Who can upload?](About-Video-Upload#who-can-upload).
- An Encoder must be set in **Site Configurations → Advanced Configuration → Encoder URL**, and your site and the Encoder must be able to reach each other: the Encoder downloads the file from your site to convert it. See [Private Encoder](Private-Encoder).
- Use **HTTPS**. The account password is sent with the request.
- The whole file is sent in one request, so your site's upload limits must be larger than your biggest file. See [Server limits](#important-notes-on-server-configuration).

---

## Uploading the File

Send a `multipart/form-data` `POST` with these fields:

| Field | Required | What to send |
| --- | --- | --- |
| `user` | Yes | The user name of an account that can upload |
| `pass` | Yes | That account's password |
| `upl` | Yes | The file |
| `title` | No | The title (default: the file name) |
| `description` | No | The description |
| `categories_id` | No | The category ID (the API method `categories` lists them) |
| `can_share` | No | `1` to allow sharing |
| `video_password` | No | Viewers must type this password to watch |
| `base64PNG` | No | A poster image as base64 PNG data |
| `encodedPass` | No | `1` only if `pass` contains the encrypted password instead of the real one |

Send `user` and `pass` as form fields, not in the URL: URLs are saved in server logs.

**Accepted file types:** mp4, avi, mov, mkv, flv, mp3, wav, m4v, webm, wmv, mpg, mpeg, f4v, m4a, m2p, rm, vob (sent to the Encoder) and jpg, jpeg, gif, png, webp (published as images). MP3 and WAV become audio items.

### Using `curl`

```bash
curl -X POST \
  --form-string "user=USERNAME" \
  --form-string "pass=PASSWORD" \
  -F "upl=@/path/to/your/video.mp4" \
  --form-string "title=Your Video Title" \
  --form-string "description=A short description of the video" \
  --form-string "categories_id=1" \
  "https://your-domain.com/plugin/MobileManager/upload.php"
```

Replace `USERNAME`, `PASSWORD`, the file path, the title, the description, the category ID and `your-domain.com` with your own values. `--form-string` sends the text exactly as written (safe for passwords with special characters); `-F "upl=@..."` attaches the file.

### Using PHP

```php
<?php
$uploadUrl = "https://your-domain.com/plugin/MobileManager/upload.php";
$filePath  = "/path/to/your/video.mp4";

$postData = [
    'user'          => 'USERNAME',
    'pass'          => 'PASSWORD',
    'upl'           => new CURLFile($filePath, mime_content_type($filePath), basename($filePath)),
    'title'         => 'Your Video Title',
    'description'   => 'A short description of the video',
    'categories_id' => 1,
];

$ch = curl_init($uploadUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
if ($response === false) {
    die('Upload failed: ' . curl_error($ch));
}
curl_close($ch);

echo $response;
```

### The response

The answer is JSON. A successful video upload looks like this:

```json
{"error":false,"videos_id":123,"msg":"We sent your video to the encoder","posterSent":false}
```

- `videos_id` is the new video's ID. The video stays in **Encoding** status until the Encoder finishes.
- For an image the message is `your image was posted`.
- `posterSent` is `true` when a `base64PNG` poster was saved. The Encoder keeps that poster instead of making its own.

---

## Video Metadata Parameters

After the upload you can change the title, description, category, privacy and more with the API method `video_save` and the `videos_id` you received. See [AVideo Platform API](AVideo-Platform-API).

---

## Webhooks and Notifications

The [Notifications plugin](Notifications-Plugin) (a paid add-on from the [AVideo plugin marketplace](https://streamphp.com/marketplace/)) has the option `notifyVideoUploadWebhook`: AVideo posts the video's data to that URL when a new video is published (after encoding).

---

## Important Notes on Server Configuration

This section needs server access.

- The upload limit for this method is the smaller of PHP's `upload_max_filesize` and `post_max_size` on your site. Open `https://your-domain.com/status` and look at `max_file_size` to see the current value.
- Apache 2.4.54 and newer also refuse requests larger than 1 GB unless `LimitRequestBody` is raised.

The commands to raise both limits on Ubuntu 24.04 and 26.04 are in [Raise the limits](About-Video-Upload#raise-the-limits--advanced-server-access-needed).

---

## Problems

| Response or symptom | Cause and fix |
| --- | --- |
| `You need a user` | `user` or `pass` is missing. |
| `You can not upload [0]` | Wrong user name or password, the account is inactive or not verified, or too many failed logins (wait 15 minutes). |
| `You can not upload [123] name` | The account exists but is not allowed to upload. |
| `File extension error (...)` | The file type is not in the accepted list. |
| Empty response | The file did not arrive, usually because it is larger than the server limits above. |
| `Sorry, your storage limit has run out.` | The site's total video-minutes limit is reached. |
| Upload succeeds but the video stays in **Encoding** | The Encoder URL is wrong, or the Encoder cannot open your site. Check the Encoder's **Sharing Queue**. |

Older versions of this page asked you to get an encrypted password from `objects/encryptPass.json.php`. That page now only works for a signed-in administrator, and you do not need it: send the normal password over HTTPS.
