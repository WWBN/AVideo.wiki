# Importing an authorized playlist with the Encoder

The Encoder's **Import Video** tab imports one video per link; it does not import playlists. To import a whole playlist, download it on the Encoder server with `yt-dlp`, then add the files with **Bulk Encode**. Use it only for media you own or are allowed to copy.

## Before starting

- Install and test [yt-dlp](Install-yt‐dlp) (and Deno, for YouTube) on the Encoder server.
- You must be able to see the **Bulk Encode** tab in the Encoder (administrators always can).
- Make sure the Encoder server has free disk space for all the downloaded files plus the encoded copies.

## Download the playlist

**Advanced (server access needed).** Open a terminal on the Encoder server (SSH). Create a folder the Encoder can read, then run `yt-dlp` inside it as the web server user. Replace `PLAYLIST_URL` with the playlist link:

```bash
sudo mkdir -p /var/www/playlist-import
sudo chown www-data:www-data /var/www/playlist-import
cd /var/www/playlist-import
sudo -u www-data /usr/local/bin/yt-dlp --yes-playlist --continue --ignore-errors --no-overwrites \
  --restrict-filenames --download-archive downloaded.txt \
  -o '%(playlist_index)05d-%(title)s-%(id)s.%(ext)s' \
  "PLAYLIST_URL"
```

The command resumes interrupted downloads, skips unavailable items, does not overwrite finished files, and records the downloaded items in `downloaded.txt`, so you can run it again safely. Play one file before encoding.

## Add the files to the Encoder

1. In AVideo, click the upload button and choose **Encode video and audio**.
2. In the Encoder, open the **Bulk Encode** tab.
3. Type `/var/www/playlist-import` and click **List Files**.
4. Tick a few files first and click **Add on Queue**.
5. Check the result in AVideo (title, order, privacy, category), then add the rest.

Only files with a video or audio extension the Encoder accepts (such as `.mp4`, `.webm`, `.mkv`, `.mp3`) are listed.

## YouTube channels

A YouTube channel link in the form `https://www.youtube.com/channel/...` or `https://www.youtube.com/user/...` can be pasted directly in **Import Video**. The Encoder asks for a **Start Index** and **End Index** (default 0 to 100) and queues those videos. This needs the same permission as **Bulk Encode**.

## Cleanup

Wait until every video is encoded, sent to AVideo and plays. Then delete only that folder:

```bash
sudo rm -r /var/www/playlist-import
```

## Common problems

**Only one item downloads:** check that you used the playlist link, not a single video link.

**List Files shows nothing:** check the path, and that the files have a supported extension. In Docker, a folder on the host is not visible inside the container unless it is mounted.

**Items download twice:** keep `downloaded.txt` in the folder until the import is complete.

**"Unable to extract" or similar errors:** update yt-dlp; see [URL import errors](youtube-dl-failed-to-extract-signature).
