# Importing an authorized playlist with the Encoder

This workflow downloads playlist files on the Encoder server and then adds those local files to **Bulk Encode**. Use it only for media you own or are authorized to copy, and comply with the source service's terms and applicable law.

## Before starting

- Install and test [yt-dlp](Install-yt‐dlp) and FFmpeg on the Encoder server.
- Confirm **Bulk Encode** is enabled and restricted to trusted administrators.
- Estimate temporary space for all source files plus encoded outputs.
- Use a dedicated directory outside the public web root.

## Download to a dedicated directory

Paste this once. It asks for the authorized playlist URL, creates a dedicated directory, and downloads safe filenames while remembering completed items.

```bash
set -e
read -r -p "Authorized playlist URL: " PLAYLIST_URL
sudo install -d -m 0750 /var/lib/avideo-import/playlist-001
cd /var/lib/avideo-import/playlist-001
yt-dlp --yes-playlist --continue --ignore-errors --no-overwrites \
  --restrict-filenames --download-archive downloaded.txt \
  -o '%(playlist_index)05d-%(title)s-%(id)s.%(ext)s' \
  "$PLAYLIST_URL"
```

Review the output for skipped, private, or failed items and play a sample file locally before encoding.

### What the download options mean

| Option in the one-paste command | Plain-language meaning |
| --- | --- |
| `--yes-playlist` | Downloads the playlist, not only one item from it |
| `--continue` | Continues a partially downloaded file when possible |
| `--ignore-errors` | Skips an unavailable item and continues with the remaining authorized items |
| `--no-overwrites` | Does not replace a completed file with the same name |
| `--restrict-filenames` | Uses simpler server-friendly filenames |
| `--download-archive downloaded.txt` | Records completed item IDs so a later run does not download them again |
| `-o ...` | Names files with playlist order, title, item ID, and extension |

The old command used `-f best`; current yt-dlp already selects an appropriate best available result by default. Add an explicit format rule only when you understand the source formats and Encoder requirements.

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
