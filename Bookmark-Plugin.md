# Bookmark plugin

The Bookmark plugin adds chapters (named time points) to a video or audio file. Viewers see the chapters on the player progress bar and in a **Chapters** list under the video, and can click one to jump to that moment.

The plugin is free and included with AVideo.

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **Bookmark**. If the row shows **Install tables**, click it first.
3. Turn on the switch.

## Add chapters to a video

You can add chapters to any video you are allowed to edit.

1. Open **My videos**.
2. On the video row, click **Add Bookmarks**.

![Add Bookmark button](https://github.com/WWBN/AVideo/assets/18009293/dbbcb6d9-7d43-4fd8-bdc8-d9f1e7ef2ea1)

3. Play or move the player to the moment where the chapter starts. The **Current Time** field follows the player.
4. Type the chapter name in **Text** and click **Add**.
5. Repeat for each chapter. Use the edit and trash buttons in the list to change or remove a chapter.

![Bookmark editor](https://github.com/WWBN/AVideo/assets/18009293/cbeb90ee-ecd6-43a0-bbec-179ed7bcc062)

Administrators can also manage the chapters of any video with the **Edit** button on the Bookmark row in **Admin Panel → Plugins** (time is entered in seconds there).

## What viewers see

- Each chapter is a marked segment on the player progress bar. Hover over it to see its name.
- Under the video description, a **Chapters** list shows each start time and name. Clicking a time jumps to that moment and adds `t=` (the time in seconds) to the page address, so the link can be shared and opens at that point.

![Chapter selection in the player](https://github.com/WWBN/AVideo/assets/18009293/7f346ede-5e10-4e5b-9d8b-fd20925cced5)

## Problems

| Problem | What to do |
| --- | --- |
| **Add Bookmarks** is missing | Check that the plugin is enabled and that your account can edit that video. |
| A chapter starts a little early or late | Edit the chapter and correct its time. |
| A shared chapter link does not open for someone | The person must still be allowed to watch the video (privacy, user groups, payment). |
