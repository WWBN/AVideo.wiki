# Bulk upload videos

To add many videos at once, copy the files to the server first (with SFTP, for example) and then add them all to the Encoder queue with **Bulk Encode**. This avoids uploading large files one by one through the browser.

If the files are still on your **own computer**, consider Local Encoder **Files** or **Folder** instead. Its queue prepares and uploads them without requiring SFTP or a server folder. See [the visual comparison](Upload-Visual-Guide).

## Step 1: Copy the files to your Encoder's server

**Server access needed.**

- The files must be on the server where the **Encoder** runs (not on your computer). If your site and Encoder run on the same server, that is the same machine.
- Use a folder of your own, for example `/home/your-user/videos-to-encode/`. Use SFTP rather than plain FTP: it is encrypted.
- The web server user (`www-data`) must be able to read the folder and the files. To check, open a terminal on the server (SSH) and run (replace the path with yours):

```bash
sudo -u www-data ls /home/your-user/videos-to-encode/
```

It must list your files. If it says `Permission denied`, the Encoder cannot read them either.

- The Encoder works on a **copy** of each file, so you need free disk space for the copies and the converted videos. Your original files are not deleted.

## Step 2: Add the files to the queue

1. On your site, click the camera icon → **Encode video and audio** to open the Encoder.
2. Choose the output at the top (**HLS**, **MP4**, **WEBM** or **Audio**), as for a normal upload.
3. Open the tab **Bulk Encode**.
4. Type the full path of the folder, for example `/home/your-user/videos-to-encode/`, and click **List Files**.
5. Turn on the switch of each file you want (the two buttons next to **List Files** select or clear all). Optionally choose a category and a release date: they apply to all the files.
6. Click **Add on Queue**. Each added file shows a green **Added on queue** label.

The jobs then appear in the **Sharing Queue** tab. The file name becomes the video title; change titles and descriptions later in **My videos**.

![Listing and selecting original Academy lessons from a Web Encoder server folder](images/upload-guides/bulk-encode-server-folder.webp)

This real browser recording is a **selection preview**; **Add on Queue** is not pressed. It uses this local installation's server path. Use your own path and review the selected files before submitting. The source files are on the Encoder server, not on the browser user's computer.

## Other ways to add many videos

| What you have | Use |
| --- | --- |
| MP4 files that are already web-ready, inside your site's `videos/` folder | **Direct Import Local Videos** (see below) |
| YouTube videos to embed (not copy) | [BulkEmbed plugin](BulkEmbed-Plugin) |
| A YouTube playlist to copy | [Import a full playlist from YouTube](Import-a-Full-playlist-from-Youtube) |
| A channel on another AVideo site | [Import Channel (command line)](Import-Channel-command-line) |
| An app or script that sends files | [Upload from third-party applications](Upload-videos-from-third-party-applications) |

### Direct Import Local Videos

This imports MP4 files that are already on your **site's** server, without encoding (like a [direct upload](About-Video-Upload#direct-mp4-or-webm-upload)).

1. Turn it on: **Admin Panel → Plugins**, **CustomizeAdvanced**, **Edit parameters**, tick **Show Advanced Options**, untick `doNotShowImportMP4Button`, save.
2. Copy the MP4 files into a folder **inside** your site's `videos` folder, for example `/var/www/html/AVideo/videos/import/`. Other folders are refused, and so are the folders of existing videos, unless you can edit that video (its owner, an admin or a Videos Admin). Make sure `www-data` can read (and, to delete them after import, write) the files.
3. Click the camera icon → **Direct Import Local Videos**, type the folder path and click **List Files**.
4. Select the files and click **Direct Import all**.

Notes:

- Only `.mp4` files are listed.
- Importing an existing video's MP4 directly from the `videos/` folder also requires permission to edit that video. Use a separate staging folder such as `videos/import/` for new files.
- **Delete files after submit** is ticked by default: the files are removed from the folder after import. Untick it to keep them.
- If a `.txt`, `.html` or `.htm` file has the same name as a video, its content becomes the description, and its first characters (100 by default) become the title.

## Problems

| Problem | Fix |
| --- | --- |
| No **Bulk Encode** tab | Encoder administrators always see it. For other users it can be turned off in the Encoder's configuration (`$global['disableBulkEncode']`). |
| **List Files** shows nothing | Wrong path, the folder is on another server, or `www-data` cannot read it (see Step 1). Only video and audio types accepted by the Encoder are listed. |
| **Add on Queue** fails with "This file address is not allowed" | The file is inside the Encoder's own `videos` folder (it holds the Encoder's working files), is not a video or audio type, or your account cannot use **Bulk Encode**. Move the files to a folder of your own (see Step 1). |
| No **Direct Import Local Videos** item | `doNotShowImportMP4Button` is still on, or your account cannot upload. |
| **Direct Import Local Videos** lists nothing or reports access denied | The folder is outside your site's `videos` folder, belongs to a video you cannot edit, has no `.mp4` files, or `www-data` cannot read it. |
