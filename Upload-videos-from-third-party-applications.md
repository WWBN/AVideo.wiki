# Uploading Files to AVideo (AVideo) for Third-Party Apps

This tutorial provides step-by-step instructions for third-party applications to upload files to AVideo, ensuring secure authentication and detailed video metadata submission.

## Obtaining the Password Hash

To interact with AVideo's API, you'll need to use an encrypted password. This is how you can obtain it:

### 1. **Locate the Encryption Script**:  
Each AVideo installation comes with a script to encode passwords. It can vary, especially if the installation uses a salt for enhanced security. Typically, you would access it like so:

```
https://yourSite/objects/encryptPass.json.php?pass=YOUR_PASSWORD
```

Replace `yourSite` with your AVideo installation URL and `YOUR_PASSWORD` with the actual password you wish to encrypt.

### 2. **Encrypt Your Password**:  
Navigate to the URL from step 1. This will return your encrypted password in JSON format. For example, using a browser or a tool like `curl`:

```bash
curl https://yourSite/objects/encryptPass.json.php?pass=123
```

This request returns an encrypted password that looks like this:

```json
{"encryptedPassword":"ENCRYPTED_PASSWORD_HERE"}
```

## Uploading the File

To upload files, use the Mobile Plugin Upload File endpoint. Here’s how:

### 1. **Construct the Upload URL**:  
Your URL will include your username and the encrypted password obtained previously:

```
yourSite/plugin/MobileManager/upload.php?user=USERNAME&pass=ENCRYPTED_PASSWORD
```

Replace `yourSite` with your AVideo site URL, `USERNAME` with your actual username, and `ENCRYPTED_PASSWORD` with the encrypted password you received.

### 2. **Submit the File Using `curl`**:  

Here’s an example of a `curl` command to upload the file:

```bash
curl -X POST \
  -F "upl=@/path/to/your/video.mp4" \
  -F "title=Your Video Title" \
  -F "description=A brief description of the video" \
  -F "categories_id=1" \
  -F "can_share=1" \
  -F "video_password=YourVideoPassword" \
  "https://yourSite/plugin/MobileManager/upload.php?user=USERNAME&pass=ENCRYPTED_PASSWORD"
```

#### Explanation of the Parameters:
- **`-X POST`**: Specifies that the request is a POST request.
- **`-F`**: Sends form data.
  - `upl=@/path/to/your/video.mp4`: Replace `/path/to/your/video.mp4` with the full path to your video file.
  - `title=Your Video Title`: Replace `Your Video Title` with the desired title of the video.
  - `description=A brief description of the video`: Replace `A brief description of the video` with your video description.
  - `categories_id=1`: Replace `1` with the category ID for the video.
  - `can_share=1`: Set to `1` if the video can be shared; otherwise, omit this field or set it to `0`.
  - `video_password=YourVideoPassword`: If the video requires a password, include it here; otherwise, omit this field.

### 3. **Video Metadata Parameters**:  
You can also send additional metadata alongside your file using either GET or POST parameters:
- `title`: The title of the video.
- `description`: A brief description of the video.
- `categories_id`: The ID for the video category.
- `can_share`: Set this to `1` to allow sharing of the video.
- `video_password`: If you wish to protect the video with a password.

## Webhooks and Notifications

AVideo supports webhooks through the Notifications Plugin for events like new video uploads. For setup and more details, refer to the [[Notifications Plugin documentation](https://github.com/WWBN/AVideo/wiki/Notifications-Plugin#webhooks)](https://github.com/WWBN/AVideo/wiki/Notifications-Plugin#webhooks).