# VideoPlaylistScheduler plugin

VideoPlaylistScheduler turns playlists into a TV-style schedule. On a weekly calendar you book time slots for a playlist (a "show"); at each slot, AVideo plays the next video (episode) of that playlist as a live stream.

![Calendar](https://github.com/user-attachments/assets/488cc015-928b-4269-b3d3-ae86d4dfd832)

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Requirements

All of these must be enabled in **Admin Panel → Plugins**:

- [Live](Live-Plugin), with a working live server.
- [PlayLists](PlayLists-Plugin): the shows are playlists.
- [Rebroadcaster](Rebroadcaster-Plugin) (paid): it sends each episode to the live server.
- [Scheduler](Scheduler-Plugin), with its cron job running every minute. Slots start at the full hour and the half hour.

## Open the calendar

- Admins: **Admin Panel → Plugins**, **VideoPlaylistScheduler** row, button **Calendar**. Admins can schedule any playlist.
- Other users: open **Organize Program** in the left menu (the name follows the PlayLists plugin setting) and click **Schedule to play live**. They can schedule only their own playlists, and only if allowed (see below).

The calendar shows times in each viewer's time zone.

## Create a show

1. In the calendar, select one or more time slots (30-minute steps).
2. In the **Playlist Show** tab on the right, choose the playlist (**Select a playlist**), and set **Title**, **Description** and **Color**.
3. Choose the **Playback Mode**:
   - **Play One Episode Per Timeslot**: each slot plays the next single episode.
   - **Play Sequentially to Fill Timeslot**: episodes play one after another until the slot ends.
4. Choose **On finish** (what happens after the last episode): **Loop** (start again from the first), **Stop**, or **Repeat Last**.
5. Click **Save**.

![Playback mode](https://github.com/user-attachments/assets/2b7a2d9e-9466-4a07-8df2-d89d688179b6)

Episodes play in the playlist order. A show continues from the next episode in its next slot, even on another day. Playlists whose episodes have similar lengths (for example all 30 minutes) fit the slots best.

The **Note** tab adds a text note (HTML allowed) to selected slots.

## Let other users schedule playlists

This needs the [Permissions plugin](Permissions-Plugin).

1. Open **Admin Panel → Contents → Users Groups** and create or edit a group.
2. Under **Group Permissions**, tick **Can use calendar** (VideoPlaylistScheduler) and save.
3. Add the users to that group.

![Can use calendar permission](https://github.com/user-attachments/assets/d8b1b555-233e-4498-b915-8b09cc10ba9d)

![Schedule to play live button](https://github.com/user-attachments/assets/4b3abd69-4bd9-4738-b348-6304f92ce4c3)

## Plugin options

**Admin Panel → Plugins**, **VideoPlaylistScheduler** row, **Edit parameters**:

| Option | Default | What it does |
| --- | --- | --- |
| **After the video play in a show change its status** | Active | Status given to each video after it plays in a show: **Do Not Change**, **Active**, **Unlisted**, **Unlisted but Searchable**, **FansOnly** or **Inactive**. |
| `playCalendarLive` | on | Turns the scheduled playback on or off. |
| **Rebroadcast to Users_Id** | 0 | If set to a user ID, every scheduled episode is also broadcast on that user's channel. |

![Plugin options](https://github.com/user-attachments/assets/4e5ef2c1-2129-4b98-8b08-ea48b2b0031a)

## Common questions

**Nothing plays at the scheduled time.** Check that the Scheduler cron runs, that `playCalendarLive` is on, and that Rebroadcaster works for a single video ([Rebroadcaster](Rebroadcaster-Plugin)).

**The wrong episode is playing.** Check the playlist order, the **Playback Mode** and **On finish**.

**There is a gap or an overlap.** Compare the real video lengths with the slot lengths.

**A user cannot schedule a playlist.** The user's group needs **Can use calendar**, and the playlist must belong to that user.
