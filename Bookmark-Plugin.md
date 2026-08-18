# Bookmark plugin

Bookmark adds named time points (chapters) to a video. A viewer can select a chapter to jump to that moment, and a shared URL can start at the selected time.

## Add bookmarks in the UI

1. Sign in and open **Video Manager/My Videos**.
2. Find a video you can edit and select **Add Bookmark**.

![Add Bookmark button](https://github.com/WWBN/AVideo/assets/18009293/dbbcb6d9-7d43-4fd8-bdc8-d9f1e7ef2ea1)

3. Play or seek to the desired time.
4. Enter the time and a short chapter title.
5. Select **Add** and repeat for the remaining chapters.

![Bookmark editor](https://github.com/WWBN/AVideo/assets/18009293/cbeb90ee-ecd6-43a0-bbec-179ed7bcc062)

## Use bookmarks in the player

Open the chapters/bookmarks control in the player or select a timestamp listed on the video page. The player seeks to that moment and the URL can include a `t=` time value.

![Chapter selection in the player](https://github.com/WWBN/AVideo/assets/18009293/7f346ede-5e10-4e5b-9d8b-fd20925cced5)

## Common questions

**Why is Add Bookmark missing?** Confirm the plugin is enabled and that the account can edit the video.

**Why does a chapter start slightly early or late?** Check the saved time and the source video's seeking/keyframe behavior.

**Can I share one chapter?** Open the chapter and copy the updated video URL. The recipient must still have permission to watch the video.
