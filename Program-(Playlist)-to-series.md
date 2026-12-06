# Programs, playlists and series

A **program** is a playlist: a list of videos in the order you choose. Programs come from the free [PlayLists plugin](PlayLists-Plugin), which must be enabled. ("Program" is the default name; the administrator can rename it with the plugin's `name` option.)

A program can also become a **series**: AVideo creates one item in your video list that represents the whole program, with its own title, thumbnail, category and status. Visitors open the series and watch the videos in order.

![Programs and Series](https://user-images.githubusercontent.com/18009293/184966791-78cad513-120b-4d3a-ae75-6a2b1152de8c.gif)

## Create a program

1. Sign in and click **Organize Program** in the left menu.
2. Click the **+** button (tooltip **New**), type the program title and confirm.

## Add videos to a program

### Create a program from a video

1. Open a video and select **Add to** below the player.
2. Search for an existing program first. If it does not exist, expand **Create a New Program**.
3. Enter a clear collection name, such as **AVideo Academy | Creator Essentials**.
4. Review **Make it public** before selecting **Create a New Program**. Turn it off when the collection should be private.

![Create a New Program form with the English example AVideo Academy Creator Essentials and the Make it public option](images/visual-guides/create-playlist.png)

The image is an unsaved example. A public program does not make a restricted video public; each video's access rules still apply.

### Add to an existing program

- On any video page or video list, click **Add to** and tick the program. You can also create a new one there with **Create a New Program**.
- Or open the program and click **Add** to search your videos, or **Encode** to upload a new one.

![Adding a Video to a Program](https://user-images.githubusercontent.com/18009293/191516192-d8f6b24f-040a-4724-8086-cbb9886bfeab.gif)

On the program you can also use **Auto Sort** (alphabetical or by date), **Rename**, **Delete**, **Play All**, and copy the embed code. The privacy icon (lock, globe or crossed eye) switches the program between private, public and unlisted.

Adding a video to a program does not change who can watch it. Each video keeps its own privacy, user group and payment rules.

## Turn a program into a series

1. Open the program and click the **Serie** button (tooltip **Add this playlist in your video library**).
2. In the window that opens, click **Create**.
3. A new item appears in **My videos**. Edit it like any video: title, description, thumbnail, category and status.

Turning a program into a series does not change the program's own privacy setting. For apps, the [series-details API endpoints](AVideo-Platform-API) return a private program's members only to its owner, an administrator or a trusted integration with a valid API secret. The same applies when someone adds the series to another program: the program player lists the series' videos only to people who can see that series' program (it is public or unlisted, or they are its owner or an administrator). Videos outside the viewer's user groups are omitted just as when the program is opened directly. The Netflix-style home page (YouPHPFlix2) follows the same rule: when someone opens the series there, or the home page lists programs, a private program's videos appear only for its owner and administrators. Marking a program with **Add to first page** does not override its privacy: the Gallery and YouPHPFlix2 home pages still check who can see it, including after a public program becomes private. The search-engine version of a series page (PlayerSkins) also lists the program's videos as related videos only under this rule.

Changing the series item's type or link does not make the program public. Its related-video lists still respect the program's privacy while the item remains associated with that program.

To undo it, click **Serie** again and choose **Delete**. Only the series item is removed; the program and its videos stay unchanged.

## Play a program live

You can broadcast a program as a live stream, one video after the other.

You need:

- the paid [Rebroadcaster plugin](Rebroadcaster-Plugin) enabled, with the [Live plugin](Live-Plugin) and a working live server;
- an account that is allowed to live stream;
- the [Scheduler plugin](Scheduler-Plugin) enabled, with its every-minute cron job installed. The scheduled live starts only when the Scheduler runs.

Steps:

1. Click **Organize Program** in the left menu.
2. On the program, click the broadcast-tower button (tooltip **Play Live**).

![Play Live button](https://github.com/WWBN/AVideo/assets/18009293/9743880d-9fac-4d49-85c1-a0d1158965cc)

3. Fill in the form and click **Save**:
   - **Name** and **Description** of the live.
   - **Start** and **Finish** date and time.
   - **Loop**: **Yes** plays the program again from the start until the finish time.
   - **Repeat**: **Never**, **Daily**, **Weekly** or **Monthly**.

The live starts within about a minute after the start time. If the paid [VideoPlaylistScheduler plugin](VideoPlaylistScheduler-plugin) is enabled, you also get a loop button (infinity icon) and a **Schedule to play live** calendar on the **Organize Program** page.

## Problems

| Problem | What to do |
| --- | --- |
| **Organize Program** is missing | Enable the PlayLists plugin and sign in. |
| **Play Live** button is missing | Check that Rebroadcaster is enabled, that your account can stream, and that the PlayLists option `showPlayLiveButton` is on. |
| The scheduled live never starts | Check that the Scheduler cron job is running: see [Scheduler plugin](Scheduler-Plugin). Then check the [live server](What-to-do-if-your-live-does-not-play). |
| **Serie** button is missing | Only users who can upload videos see it. |
