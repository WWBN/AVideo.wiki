# Rebroadcaster plugin

The Rebroadcaster plugin plays a recorded video as a live stream at a time you choose. Viewers see it on your channel as a live broadcast, and restreaming to other platforms works as for any live. You can schedule the same video again at other times.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Requirements

- [Live plugin](Live-Plugin) with a working live server. The AVideo server sends the video to it with FFmpeg.
- [Scheduler plugin](Scheduler-Plugin) with its cron job running every minute. It starts the scheduled broadcasts.
- The video must be stored on your site. External or embedded videos (YouTube links, embeds) cannot be scheduled.
- The user needs live permission (**Can Stream Videos**), or must be an admin.

## Schedule a video

1. Open **My videos** (or, as an admin, **Admin Panel → Contents → Videos**).
2. On the video's row, click **Schedule Broadcast** (broadcast-tower icon).
3. In the **Schedule Broadcast** panel, set:
   - **Start Time**: date and time of the broadcast.
   - **Status**: **Active** (will run) or **Inactive** (kept but not run).
4. Click **Save**.

![Schedule Broadcast](https://github.com/user-attachments/assets/715f9eca-b584-4a91-815f-6046a8d2feca)

The Scheduler checks every minute. A broadcast with a start time in the past or now starts within about one minute. When it starts, its status changes to **Executed** automatically (you cannot choose **Executed** yourself).

## See all scheduled broadcasts

- Admins: **Admin Panel → Plugins**, **Rebroadcaster** row, button **Edit**. The page shows **Admin View — All Users** and lists every user's schedules.
- Broadcasters: the same page at `https://your-site.com/plugin/Rebroadcaster/View/editor.php` shows your own schedules.

The **Scheduled Broadcasts** table shows **Start Time**, **Video**, **Status** (and **User** for admins), with edit and delete buttons. Use the **Filters** (**Status**, **From Date**, **To Date**) to find a broadcast; choose **All Statuses** or **Executed** to see broadcasts that already started.

An **Active** schedule whose time has passed is marked **Scheduled time has passed** in red. This usually means the Scheduler cron is not running.

## Output quality

**Admin Panel → Plugins**, **Rebroadcaster** row, **Edit parameters**, option `ffmpegParameters`: the FFmpeg settings used to send the video. The default sends 1280×720 at about 2800 Kbps with AAC audio. Change it only if you know FFmpeg.

## Rebroadcast a playlist

To play a whole playlist live, see [Programs and playlists](<Program-(Playlist)-to-series#play-a-program-live>) and the [VideoPlaylistScheduler plugin](VideoPlaylistScheduler-plugin). Both use this plugin.

## Problems

| Problem | What to check |
| --- | --- |
| The broadcast did not start | The Scheduler plugin is enabled and its cron runs (see [Scheduler plugin](Scheduler-Plugin)); the schedule is **Active**; the time is right for your time zone. |
| It started but nothing plays | The live server works for a normal OBS live; the video plays normally on the site. |
| Logs | `videos/Rebroadcaster.log` and the files in `videos/rebroadcastVideoLogs/` (kept for 24 hours). |
