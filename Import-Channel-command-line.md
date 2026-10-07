# Import a channel from another AVideo site (command line)

The script `install/importChannel.php` copies the videos of one channel from another AVideo site into a user account on your site. It is useful when you move content between sites. The imported videos get new IDs and new links on your site.

## What is imported

The script reads the source channel through that site's API, so the **API** plugin must be enabled on the source site. Only videos the public can see there are imported. All videos go to the category set as default on your site.

| Video type on the source site | Result on your site |
| --- | --- |
| MP4 or MP3 | Information, images and the media files are downloaded |
| Embedded link | Works as on the source site |
| HLS and other formats | Only the information and images. To make them play, copy the video's folder from the source site's `videos/` folder into yours, with the same folder name |

Running the script again does not duplicate videos: it updates the information of videos that were already imported.

## Run it

**Advanced (server access needed).** Open a terminal on your AVideo server (SSH) and paste:

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php importChannel.php
```

The script runs as the web server user, so the new files belong to it. It asks three questions:

1. **Enter a Channel URL to import:** the channel address on the source site. It must contain `/channel/`, for example `https://other-site.com/channel/ChannelName`.
2. **Enter username or user ID:** the account on your site that will own the videos. Type the number (user ID). If you type a name, the script lists matching users with their IDs, and asks again.
3. **Do you want to limit the max of videos imported?** Type a number, or press Enter to import all.

Example of a successful start:

```text
Enter a Channel URL to import: https://demo.avideo.com/channel/MovieclipsTrailers
importChannel: start https://demo.avideo.com/ MovieclipsTrailers
Enter username or user ID:1
Do you want to limit the max of videos imported? just press enter for unlimited:2
importChannel: SUCCESS https://demo.avideo.com/plugin/API/get.json.php?APIName=video&channelName=MovieclipsTrailers&rowCount=50&current=1
importChannel: JSON SUCCESS totalRows=7
importChannel: Video NOT found
importChannel: Saving video
importChannel: Video saved 59 downloading poster and images ...
```

`Video NOT found` is normal: it means the video was not imported before, so it is created now. At the end the script prints `Channel Import Finished` (or `Channel Import Limit reached` when you set a limit).

## Problems

| Message | What to do |
| --- | --- |
| `content is empty, check if the API plugin is enabled` | Enable the **API** plugin on the source site, and check that your server can open the source site. |
| `JSON ERROR` | The source site did not return a video list. Check the channel URL. |
| `Enter a valid channel URL` | The URL must contain `/channel/`. |
| `Command line only` | Run the script in the terminal, not in the browser. |
| Imported HLS videos do not play | Copy their folders from the source site, as explained above. |

To copy a whole site instead of one channel, see [Clone Site Plugin](Clone-Site-Plugin).
