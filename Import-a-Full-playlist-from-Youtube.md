# Importing an authorized playlist with the Encoder

This workflow downloads playlist files on the Encoder server and then adds those local files to **Bulk Encode**. Use it only for media you own or are authorized to copy, and comply with the source service's terms and applicable law.

## Before starting

- Install and test [yt-dlp](Install-yt‐dlp) and FFmpeg on the Encoder server.
- Confirm **Bulk Encode** is enabled and restricted to trusted administrators.
- Estimate temporary space for all source files plus encoded outputs.
- Use a dedicated directory outside the public web root.

## Download to a dedicated directory

Create a directory on the Encoder server, enter it, and run `yt-dlp`. Replace `PLAYLIST_URL` with the authorized playlist URL:

```bash
mkdir -p /playList
cd /playList
yt-dlp --yes-playlist --continue --ignore-errors --no-overwrites \
  --restrict-filenames --download-archive downloaded.txt \
  -o '%(playlist_index)05d-%(title)s-%(id)s.%(ext)s' \
  "PLAYLIST_URL"
```

The command resumes partial transfers, skips unavailable items, avoids overwriting completed files, and records downloaded item IDs in `downloaded.txt`. Review the output and play a sample file before encoding. The Encoder/PHP service account must be able to read `/playList`.

## Add files to the Encoder

1. Sign in to the Encoder as administrator.
2. Open **Bulk Encode**.
3. Enter the exact absolute import directory.
4. Select **List Files**.
5. Review the detected files, choose a small first batch and add it to the queue.
6. Confirm titles, ordering, privacy and target Streamer before adding the rest.

The Encoder/PHP service account must be able to read the directory. Do not solve access errors by making it world-writable.

## Cleanup

Wait until every required job has completed, transferred to the Streamer and played successfully. Then archive or remove the **specific task directory** according to your retention policy. Never run a wildcard deletion from an unverified current directory.

## Common problems

**Only one item downloads:** confirm `--yes-playlist` and that the supplied URL is the playlist URL.

**Bulk Encode sees no files:** check the path from the Encoder's environment. A host path is not automatically visible inside Docker.

**Items repeat:** keep `downloaded.txt` with the task until the import is complete.

**Extractor/signature error:** update yt-dlp using the same installation method and see [URL extraction errors](youtube-dl-failed-to-extract-signature).
