# Rebroadcaster plugin

The Rebroadcaster plugin plays a video you already uploaded as a live stream (a "fake live"). It is the base for scheduled lives, programs played live and 24/7 channels.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Which option do I need?

| You want | Use | Needs |
| --- | --- | --- |
| One video live at a set time | **Schedule Broadcast** (this page) | Rebroadcaster |
| A program (playlist) live, one video after the other, between a start and a finish time | **Play Live** on the program: [Programs and playlists](<Program-(Playlist)-to-series#play-a-program-live>) | Rebroadcaster, PlayLists |
| A weekly TV grid: shows booked in time slots that repeat every week (24/7 if you fill the week) | [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin) calendar | Rebroadcaster, PlayLists, VideoPlaylistScheduler (paid) |
| One program in an endless loop, as one live that never stops | **Play Live Loop** on the program ([below](#play-a-program-in-an-endless-loop)) | Rebroadcaster, PlayLists, VideoPlaylistScheduler (paid) |

All of them are real lives on your live server. None of them creates a TV guide (EPG).

## Requirements

1. The [Live plugin](Live-Plugin) with a working live server. **First test a normal live with OBS** ([how](How-to-make-a-live-stream)). If OBS does not work, the Rebroadcaster cannot work either.
2. The [Scheduler plugin](Scheduler-Plugin) with its cron job running every minute. It starts the scheduled broadcasts.
3. The video must be stored on your site. External or embedded videos (YouTube links, embeds) cannot be scheduled.
4. The user needs live permission (**Can Stream Videos**), or must be an admin.

## Schedule a video

1. Open **My videos** (or, as an admin, **Admin Panel → Contents → Videos**).
2. On the video's row, click **Schedule Broadcast** (broadcast-tower icon).
3. In the **Schedule Broadcast** panel, set:
   - **Start Time**: date and time of the broadcast.
   - **Status**: **Active** (will run) or **Inactive** (kept but not run).
4. Click **Save**.

![Schedule Broadcast](https://github.com/user-attachments/assets/715f9eca-b584-4a91-815f-6046a8d2feca)

The Scheduler checks every minute. A broadcast with a start time in the past or now starts within about one minute. When it starts, its status changes to **Executed** automatically (you cannot choose **Executed** yourself). To play the video again, add a new schedule.

What happens:

- The live appears on the channel of the user who **created the schedule**. An admin who schedules another user's video broadcasts it on the admin's own channel.
- The live title is the video title. Your other lives and the **Title** in your live **Stream Settings** keep their own titles (with current Rebroadcaster and Live plugins; older versions replaced the **Stream Settings** title with the video title).
- The video plays once, from start to end, then the live ends.
- The broadcast is not recorded again as a new video.

## See all scheduled broadcasts

- Admins: **Admin Panel → Plugins**, **Rebroadcaster** row, button **Edit**. The page shows **Admin View — All Users** and lists every user's schedules.
- Broadcasters: the same page at `https://your-site.com/plugin/Rebroadcaster/View/editor.php` shows your own schedules.

The **Scheduled Broadcasts** table shows **Start Time**, **Video**, **Status** (and **User** for admins), with edit and delete buttons. Use the **Filters** (**Status**, **From Date**, **To Date**) to find a broadcast; choose **All Statuses** or **Executed** to see broadcasts that already started.

An **Active** schedule whose time has passed is marked **Scheduled time has passed** in red. This usually means the Scheduler cron is not running.

## Play a program in an endless loop

With the VideoPlaylistScheduler plugin enabled, each program on **Organize Program** gets a second live button with an infinity icon (tooltip **Play Live Loop**).

1. Click it. The **FFmpeg Process Manager** window opens.
2. Click **Start**. The videos of the program play one after the other, then again from the first, as one continuous live on the program owner's channel.
3. Click **Stop** to end it.

Good to know:

- Only videos that have an MP4 file are included.
- The video list is read when you click **Start**. After changing the program, click **Stop** and **Start** again.
- The output is 1280×720, 30 FPS.
- It is not recorded and sends no live notifications.

This is the only option with no break between videos. In the others, each video is sent as a new connection, so viewers and restream destinations can see a short break between videos.

## Output quality and server load

**Admin Panel → Plugins**, **Rebroadcaster** row, **Edit parameters**, option `ffmpegParameters`: the FFmpeg settings used to send the video. The default sends 1280×720, 30 FPS, about 2800 Kbps, AAC audio. Change it only if you know FFmpeg: a value with options that are not allowed is ignored, and the default is used.

Each broadcast is one FFmpeg process that re-encodes the video, by default on your AVideo server. Several at once can use all the CPU. To run them on another machine, set up an [External FFmpeg server](External-FFMPEG-Server-Setup). With [adaptive mode](Adaptive-Bitrates-on-Livestream) on, the live server also re-encodes every broadcast into three qualities.

## Restream to YouTube, Facebook and others

A rebroadcast is a normal live, so it is sent to the channel's [Restream](Restream) destinations. Between two videos the destination sees the live stop and start again, and some platforms end the live at that moment. For a feed that never stops, use [Play Live Loop](#play-a-program-in-an-endless-loop).

## Problems

| Problem | What to check |
| --- | --- |
| The broadcast did not start | The Scheduler plugin is enabled and its cron runs (see [Scheduler plugin](Scheduler-Plugin)); the schedule is **Active**; the time is right for your time zone. |
| It started but nothing plays | A normal OBS live works on the same channel; the video plays normally on the site. |
| The schedule says **Executed**, but this video never appeared live | Check the video itself, including picture and sound. **Executed** records that the broadcast process was launched; an incomplete encoded video can still make it stop. Re-encode that video from its original recording, then create a new schedule after playback works. |
| I see no live at all, no **LIVE** button | The Live plugin is disabled or has no live server. Rebroadcaster needs both. |
| One video in a program never plays | Play it on the site. A video that does not play there cannot be broadcast: re-encode or remove it. |
| The server CPU is at 100% | See [Output quality and server load](#output-quality-and-server-load). Encoder jobs on the same server also use the CPU. |
| My live title changed by itself | An older Rebroadcaster or Live plugin replaced it with the video title of a rebroadcast. Update both plugins, then change it in **Stream Settings** and click **Save Stream Settings**. |
| Logs | `videos/Rebroadcaster.log` and the files in `videos/rebroadcastVideoLogs/` (kept for 24 hours). |
