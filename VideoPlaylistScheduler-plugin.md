# VideoPlaylistScheduler plugin

VideoPlaylistScheduler turns playlists into a TV-style schedule. On a weekly calendar you book time slots for a playlist (a "show"); at each slot, AVideo plays the playlist's videos (episodes) as a live stream. Booked slots repeat every week.

![Calendar](https://github.com/user-attachments/assets/488cc015-928b-4269-b3d3-ae86d4dfd832)

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). To compare it with the other ways of playing videos live, see [Which option do I need?](Rebroadcaster-Plugin#which-option-do-i-need)

## Requirements

All of these must be enabled in **Admin Panel → Plugins**:

- [Live](Live-Plugin), with a working live server. Test a normal OBS live first.
- [PlayLists](PlayLists-Plugin): the shows are playlists.
- [Rebroadcaster](Rebroadcaster-Plugin) (paid): it sends each episode to the live server.
- [Scheduler](Scheduler-Plugin), with its cron job running every minute.

## Open the calendar

- Admins: **Admin Panel → Plugins**, **VideoPlaylistScheduler** row, button **Calendar**. Admins can schedule any playlist.
- Other users: open **Organize Program** in the left menu (the name follows the PlayLists plugin setting) and click **Schedule to play live**. They can schedule only their own playlists, and only if allowed (see below).

The calendar shows your local time zone. The list under the calendar changes it; **UTC (Scheduler Timezone)** is the time the server uses.

## Create a show

1. In the calendar, select one or more time slots (30-minute steps).
2. In the **Playlist Show** tab on the right, choose the playlist (**Select a playlist**), and set **Title**, **Description** and **Color**.
3. Choose the **Playback Mode**:
   - **Play One Episode Per Timeslot**: each booked slot plays one episode only, even if the slot is longer.
   - **Play Sequentially to Fill Timeslot**: episodes play one after another until the slot ends. No new episode starts after the end of the slot.
4. Choose **On finish** (what happens after the last episode): **Loop** (start again from the first), **Stop**, or **Repeat Last**.
5. Click **Save**.

![Playback mode](https://github.com/user-attachments/assets/2b7a2d9e-9466-4a07-8df2-d89d688179b6)

The **Note** tab adds a text note (HTML allowed) to selected slots.

## How the time slots work

- A slot starts only at its start time, on the full hour or half hour. **The start time must be after the red "now" line.** A slot that already started this week waits until the same day and time next week.
- Every slot repeats each week on the same day and time. A show booked only for a few hours plays only those hours; book the whole week for a 24/7 channel.
- Episodes play in the playlist order. A show continues from the next episode in its next slot, even on another day.
- A slot plays only the time you booked. Make slots at least as long as the longest episode, or use playlists whose videos have similar lengths (for example all 30 minutes).
- A video that fails to play is skipped and the next one is tried.

## What viewers see

- The live appears on the channel of the playlist owner, titled "*show title*: *episode title*".
- If **Rebroadcast to Users_Id** is set (see options), each episode is also broadcast on that user's channel.
- Calendar lives are not recorded as new videos and do not send live notifications.

For one program that loops forever without a schedule, use **Play Live Loop** instead: [Rebroadcaster](Rebroadcaster-Plugin#play-a-program-in-an-endless-loop).

## Make a 24/7 channel

1. Create a playlist (program) with the videos, in the order you want.
2. Open the calendar and select every slot of every day of the week, starting after the "now" line.
3. Choose **Play Sequentially to Fill Timeslot** and **On finish: Loop**, then **Save**.
4. Wait for the next full or half hour and open the owner's channel.

## Let other users schedule playlists

This needs the [Permissions plugin](Permissions-Plugin).

1. Open **Admin Panel → Contents → Users Groups** and create or edit a group.
2. Under **Group Permissions**, tick **Can use calendar** (VideoPlaylistScheduler) and save.
3. Add the users to that group. They also need **Can Stream Videos**.

![Can use calendar permission](https://github.com/user-attachments/assets/d8b1b555-233e-4498-b915-8b09cc10ba9d)

![Schedule to play live button](https://github.com/user-attachments/assets/4b3abd69-4bd9-4738-b348-6304f92ce4c3)

Users can edit and delete only the shows they created.

## Plugin options

**Admin Panel → Plugins**, **VideoPlaylistScheduler** row, **Edit parameters**:

| Option | Default | What it does |
| --- | --- | --- |
| **After the video play in a show change its status** | Active | Status given to each video after it plays in a show: **Do Not Change**, **Active**, **Unlisted**, **Unlisted but Searchable**, **FansOnly** or **Inactive**. |
| `playCalendarLive` | on | Turns the scheduled playback on or off. |
| **Rebroadcast to Users_Id** | 0 | If set to a user ID, every scheduled episode is also broadcast on that user's channel. |

![VideoPlaylistScheduler parameters: afterCompleteChangeStatusTo, playCalendarLive and rebroadcastAlltoUsersId](images/live-guides/videoplaylistscheduler-options.webp)

## Common questions

**Nothing plays at the scheduled time.** Check that the slot starts after the "now" line, that the Scheduler cron runs, that `playCalendarLive` is on, and that Rebroadcaster works for a single video ([Rebroadcaster](Rebroadcaster-Plugin)).

**It played for a few hours and stopped.** Only the booked slots play. Book more slots, or set **On finish** to **Loop** if the playlist ended.

**The times are wrong.** Check the time zone in the list under the calendar.

**The wrong episode is playing.** Check the playlist order, the **Playback Mode** and **On finish**.

**There is a gap or an overlap.** Compare the real video lengths with the slot lengths.

**A user cannot schedule a playlist.** The user's group needs **Can use calendar**, the user needs **Can Stream Videos**, and the playlist must belong to that user.

**The server CPU is high.** Every episode is re-encoded by FFmpeg: see [Output quality and server load](Rebroadcaster-Plugin#output-quality-and-server-load).
