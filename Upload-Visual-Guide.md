# Add videos: watch the upload methods

Choose where the video should live and where it should be converted. These demonstrations use original **AVideo Academy** lessons and the real interface in English. Your site's permissions and plugins can change the available buttons.

The current video editor calls its main tabs **Details** and **Thumbnails**; earlier recordings may show **Meta Data** and **Images** for those same sections. See [Edit a video](Editing-Videos) for the current layout, **Save changes** and the privacy/access controls.

| What you have | Choose | What happens |
| --- | --- | --- |
| A video file from your phone or editor | **Encode video and audio** | The Web Encoder receives the source, converts it and sends the results to AVideo. |
| A video file you want to prepare on your computer | **Use Local Encoder on your computer** | Local Encoder converts it locally, then uploads the results. |
| A web-ready MP4 or WebM | **Direct upload** | The file goes straight to AVideo without conversion. |
| An authorized video URL that you want to copy | Web Encoder **Import Video**, or Local Encoder **Link** | The Encoder downloads and converts the source. |
| A hosted video that should stay on its original service | **Embed a video link** | AVideo plays the hosted source; it does not copy the video. |
| Several files on your computer | Local Encoder **Files** or **Folder** | Select the videos and add them to its queue. |
| Several files already on the Encoder server | Web Encoder **Bulk Encode** | List that server folder and choose which files to queue. |

**Uploading, converting and publishing are separate stages.** A progress bar reaching 100% does not necessarily mean that viewers can already watch the video.

## Find the starting point

Open the **camera icon** in the top bar, with tooltip **Submit your videos**. The animation keeps the surrounding page visible so you can locate the menu:

![Opening the camera menu and locating direct upload, Local Encoder and the Web Encoder](images/upload-guides/choose-an-upload-method.webp)

**Live**, **Go Live** and **Add a Live Link** start live-stream workflows. They are not file-upload buttons. If a method is missing, check [upload permissions and administrator options](About-Video-Upload#who-can-upload).

## 1. Upload and convert with the Web Encoder

Use this when the source needs conversion, you want server-generated qualities, or you do not want to install a desktop program.

1. Choose **Encode video and audio**. The Web Encoder opens, usually in a new tab. If it asks you to sign in, enter your **AVideo site address** and the account you use on that site.
2. Under **Basic**, choose the output. The recording uses **MP4**. **HLS** offers adaptive streaming when the site supports it; **Audio** extracts sound. These are outputs, not descriptions of the file you must select.
3. Open **From File**, enter a clear **Title** and **Description**, and choose a **Category**. Leave the release option at **Now** unless you intend to schedule the lesson.
4. Click **Add files...**, select the source file and review its name. Click **Upload**. Unlike direct upload, selecting a file here does not replace the **Upload** step.
5. Keep the page open until the source upload finishes. Then follow the conversion and delivery in **Sharing Queue**. After the file has reached the server, conversion can continue without your browser remaining open.
6. Open **My videos** on your AVideo site. Review the title, image, duration, status and playback before sharing.

[Watch the Web Encoder file-upload walkthrough (MP4)](images/upload-guides/web-encoder-from-file.mp4)

The recording submits a real source file. Conversion and delivery were checked separately on the site; the recording is not a claim that conversion is instantaneous. The red **Encoder monitor** banner below the form belongs to this test installation's existing monitor configuration, not to the newly uploaded lesson.

| What you see | What to do |
| --- | --- |
| Source file uploading | Keep the page and connection open. |
| Job waiting in **Sharing Queue** | Wait for an available Encoder worker. |
| Downloading / encoding / transferring | The server is still processing or delivering the video. |
| Video appears in **My videos** | Check the actual player and viewing access. Listing alone is insufficient. |
| Scheduled, inactive or awaiting moderation | Review the release date/status or ask the moderator; uploading does not publish it automatically. |

Do not repeatedly upload the same file because a conversion takes longer than expected. Check the existing job first. See [Encoder problem alerts](Encoder-Problem-Alerts) for failed or stalled jobs, and [Web Encoder outputs and resolutions](About-Video-Upload#resolutions) for more detail.

## 2. Prepare and upload with Local Encoder

Local Encoder runs on your computer and opens a control page in your browser. It complements the Web Encoder; keep the site's **Encoder URL** pointing to a working Web Encoder.

1. Download and open Local Encoder using the [installation guide](Local-Encoder#get-started).
2. Enter the AVideo site address, username and password, then **Connect**. Check the connected site before adding files. The recording starts after sign-in and contains no password entry.
3. Choose **Files**, select the video, and optionally enter its title, category and description.
4. Click **Add to queue**. Follow **Download**, **Convert** and **Send** on the job card. Leave advanced choices at their defaults unless you need a specific output.
5. Keep the program and computer running until the card says **Sent** and **The video is on your site.** Select **Open video** and check playback.

[Watch the Local Encoder upload from file to Sent (MP4)](images/upload-guides/local-encoder-from-file.mp4)

This is a real upload. **99% is still processing**: wait for **Sent**, rather than closing the app when the progress bar is almost full. Use the video's playback controls to pause or seek through the waiting stage.

**Other inputs on the same page:**

- **Link** downloads an authorized individual video URL before conversion.
- **Files** accepts several selected videos or files dropped into the upload area.
- **Folder** lists videos in a folder on your computer; choose the items you want to queue.

A folder on your computer belongs in Local Encoder's **Folder** workflow. The Web Encoder's **Bulk Encode** path refers to a folder on its server. These can be different machines.

If sending fails and the job offers **Try again**, use that action on the existing job. Do not assume you must download and convert the source again. See [Local Encoder](Local-Encoder) for supported formats, updates and limitations.

## 3. Direct upload: send a ready-to-play file

Use this for an already compatible file. A safe MP4 choice is H.264 video with AAC audio when the video has sound; the `.mp4` extension alone does not prove compatibility.

1. Open the camera menu and choose **Direct upload**.
2. Click **Browse files** and select the file, or drag one file into the box. **The upload starts immediately.** There is no separate Upload button for the video file on this screen.
3. Wait for **Upload done**. Open **Details** and review the title, description and category.
4. Open **Privacy**, review **Video Status** and the other access rules, then **Save changes**. The example uses **Unlisted** so the lesson can be reviewed by link before it is listed publicly.

[Watch the direct upload, metadata and privacy walkthrough (MP4)](images/upload-guides/direct-upload-and-save.mp4)

Direct upload skips conversion and does not create a ladder of smaller qualities. If playback fails on another browser or phone, use an Encoder to convert the source. Poster generation depends on your plugins; you can add an original image yourself in the next step.

### Add a clear poster

Edit the lesson and choose **Thumbnails → Poster**. Drag an original or authorized image onto the box, or click the box and pick it. It is saved right away: wait for **Thumbnail saved**.

![The Thumbnails tab with an empty box ready for an image](images/editor-guides/video-thumbnail-upload.png)

Uploading the poster is a separate action from uploading the video. Review [video information and images](User-manual#fill-in-the-video-information) for the other fields.

## 4. Import a URL: download a copy

In the Web Encoder, open **Import Video**, paste a supported, authorized video URL and review the output and release/category choices. **Share** starts the import; follow its download, conversion and delivery in **Sharing Queue**.

![Web Encoder Import Video tab with an original authorized video URL entered](images/upload-guides/import-a-video-link.webp)

**This animation is a form preview: Share is not pressed.** Its URL points to an original Academy MP4; it is not a YouTube download demonstration. Provider availability and restrictions can change. If an individual link fails on the Web Encoder, try Local Encoder's **Link** input when offered.

Importing a link creates hosted copies and uses your Encoder and site storage. For playlists or channels, use the [playlist/channel guide](Import-a-Full-playlist-from-Youtube); pasting a playlist into a single-video form does not make it a full playlist import.

## 5. Embed a link: keep the video on its host

Choose **Embed a video link** from the camera menu. Enter the **Video Link**, review the title, description and category, choose the viewing access in **Privacy**, then **Save changes**.

Leave **EPG XML Link** empty for an ordinary lesson; that field is for a TV/program-guide workflow.

![Saving a hosted-video link with its title and Unlisted status](images/upload-guides/link-to-a-hosted-video.webp)

This example saves a working link to an original hosted MP4. Playback was checked; no video copy was uploaded to that link record. A YouTube or Vimeo page uses the supported provider's player/embedding behavior, which may differ from this direct MP4 example. The host must permit embedding and remain available.

**Import versus embed:** importing downloads and converts the source; embedding keeps the source on its host. Making an embedded item private on AVideo does not make a publicly available source private on its original service. See [access and payment choices](Video-Access-and-Payment-Guide).

## 6. Bulk Encode: select a server folder

This is an administrator/advanced workflow for files already copied to the **Web Encoder server**. It is not a way to browse a folder on an ordinary visitor's computer.

1. Open **Bulk Encode**, enter the full server folder path and click **List Files**.
2. Select the files. Review the output, category and release settings: they apply to the selected jobs.
3. Click **Add on Queue** when you are ready, then follow **Sharing Queue** and verify the results on AVideo.

![Listing and selecting two Academy MP4 files in a Web Encoder server folder](images/upload-guides/bulk-encode-server-folder.webp)

**This animation lists and selects the demonstration files; Add on Queue is not pressed.** Its path is an example from this test installation. Use your actual server path, not the path of a folder on your PC. See [Bulk upload](Bulk-Upload-Videos) for SFTP, read permissions and direct-import alternatives.

For automated apps and scripts, use the separate [third-party upload guide](Upload-videos-from-third-party-applications). It is an integration workflow, not another camera-menu button.

## Before sharing any result

Check the lesson in **My videos**, then open its real player:

- The title and poster identify the right lesson.
- The duration and expected qualities appear, and picture/sound work where the source contains them.
- The release date and **Video Status** match your intent; check whether moderation is required.
- Groups, passwords and paid access are correct. **Unlisted** hides a listing; it does not stop someone forwarding the link.
- Test the viewing account you intend to serve, including a signed-out visitor when appropriate.

If something is missing, [find the upload problem](About-Video-Upload#why-was-my-upload-rejected) and check the existing job before starting another upload.

## About the recordings

Recorded in Chrome on **November 12, 2026**, on local **vlu.me**, using original 12-second Academy material. The examples are silent; sound playback was not demonstrated. The new hosted lessons/link were kept **Unlisted**, and one preparation record remains a draft.

The direct upload, Web Encoder file upload, Local Encoder file upload and hosted-MP4 link were exercised on the real local installation. Import-by-URL submission and bulk submission were not performed in these previews. The existing Encoder monitor warning and an unrelated older failed job were preserved; monitoring/cron repair was outside this documentation task.

The recordings retain page/tab context and readable controls. They contain no sign-in/password entry. Short interactions use optimized WebP below **10 MB**; longer file-upload flows use MP4 for pause/seek controls. The captured site has more administrator options than an ordinary uploader may see. No production upload or wiki publication is implied.
