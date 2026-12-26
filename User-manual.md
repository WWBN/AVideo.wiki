# AVideo User Manual

This guide is for viewers and content creators using an AVideo site that is already installed. Each site can enable different themes, plugins, registration rules, and menu names, so you may not see every feature described here.

## Create or access an account

### Create an account

1. Select **Login**, then **Sign up**.
2. Enter the requested information.
3. Choose a unique password that you do not use on another site.
4. Accept the site's terms if required.
5. Complete email verification if the site sends a verification message.

If registration is missing, the administrator may have disabled public sign-up. Contact the site owner; creating an account is not possible from the viewer side when registration is closed.

### Verification email did not arrive

Check spam/junk, confirm the email address was typed correctly, and wait a few minutes before requesting another message. If password recovery and verification messages both fail, the site's outgoing email may not be configured; contact its administrator.

### Sign in or recover a password

Select **Login**. If the password is forgotten, select **I forgot my password** and follow [Password Recovery](Reset-a-Password). Never send your password to a site administrator or include it in a screenshot.

After several wrong passwords, the site refuses new attempts for up to 15 minutes. Wait, then try again or recover the password.

## Profile and channel

Open the profile icon on the top menu and select **My Account**. The page has up to two tabs (the second one can be hidden by the site; plugins can add more tabs):

- **Basic Info**: Name, User/Email, New Password/Confirm New Password, Phone, Birth Date, Channel Name, Donation Link, Analytics Code, About (rich-text box), Profile Photo, and Channel Art.
- **Personal Info**: First Name, Last Name, Address, Zip Code, Country/Region/City, and **Upload a Document Image**.

Your login username, display Name, and **Channel Name** are three different fields — the Channel Name is the identifier used in your public channel URL. Changing your display name does not change the channel URL. See [User Identification](User-Identification).

### Update your profile photo and channel art

1. Open **My Account** > **Basic Info**.
2. Under **Profile Photo**, drag/select an image, use the crop box to select the square area, then select **Save Profile Photo**.
3. Under **Select new Channel Art**, upload a wide image; the crop tool shows TV/Desktop/Tablet guide lines so you can keep the important part of the image visible on every device. A source image close to `2560 x 1440` pixels avoids extra cropping. Select **Save Channel Art** when done.
4. Open **My Channel** to see what visitors see. If an old image remains, reload without browser cache or try a private window.

### Other fields on Basic Info

| Field | Where it shows |
| --- | --- |
| Channel Name | Your channel URL and video credits |
| About | Your channel page, under **My Channel** |
| Donation Link | Used only if the site allows donation links |
| Analytics Code | Lets you track your own videos with Google Analytics |
| Embed Player | A ready-to-copy `<iframe>` code for your live channel (only shown if you can upload or stream) |

## Upload a video

You need upload permission. If the upload menu (video camera icon at the top) is missing, ask the administrator whether your account is allowed to upload. If it shows **Only verified users can upload**, confirm your e-mail address first.

Follow the [visual upload guide](Upload-Visual-Guide) for animations and videos of each method, including direct upload and Local Encoder.

### Recommended method: Encode video and audio

1. Open the upload menu (video camera icon) and select **Encode video and audio**. The Encoder opens in a new window.
2. Choose an output such as **MP4**, then use **From File** to fill the title/category and select the source with **Add files...**. Click **Upload** and keep the page open until the source upload finishes.
3. Follow **Sharing Queue** while the Encoder converts and delivers the file. When it is done, check the lesson and actual playback in **My videos**; review release date, status and moderation too.
4. In **My videos**, select **Edit** on the video to complete its information (see the tabs below) and select **Save**.

The browser upload and the encoding are separate stages: closing the window during the upload interrupts it, but once the file is in the Encoder queue, encoding continues without that window.

### The video form

**Direct upload**, **Embed a video link**, and **Edit** in **My videos** open the video form. It has these tabs:

1. **Direct upload** — only when adding a new direct upload: browse or drag the file here.
2. **Details** — **Title**, **Category**, and **Description**.
3. **Thumbnails** — **Choose frame**, plus optional **Poster**, **Portrait Poster**, and mouse-over previews (**WebP**/**GIF**).
4. **Privacy** — grouped into **Visibility** (**Video Status**, **Public Media** and the user groups that can see the video), **Protection** (an optional **Password Protected** field and, when allowed, **Only Paid Users Can see**) and **Sharing and downloads** (**Allow Download This media**/**Allow Share This media**, if your account allows it).
5. **SEO** — a search result preview and the **Clean Title**, used to build the video's URL.
6. **Advanced** — **Publishing** (such as **Release Date**), **Audience**, **Owner and statistics**, **Playback** and fields added by enabled plugins.

Fill in the tabs and select **Save changes**. The left column previews the title, status and link as you edit; see [Edit a video](Editing-Videos) for the full layout.

### Fill in the video information

Use **Details** for the title, category and description. This example describes the lesson clearly without putting technical file names in the title:

![Meta Data tab with the AVideo Academy Publishing Your First Video lesson and a concise English description](images/visual-guides/video-metadata.png)

Use **Thumbnails** separately to upload a poster. **Portrait Poster** and the mouse-over previews have their own tabs; choosing an ordinary poster does not fill every image type.

![Images tab with the original Publish with confidence poster and separate portrait and animated preview tabs](images/visual-guides/video-poster.png)

Complete the relevant tabs, then select **Save**. The fields below explain what each value does.

| Field | Tab | What to enter |
| --- | --- | --- |
| Title | Meta Data | A short, clear name for the video |
| Category | Meta Data | The closest subject offered by the site (hidden if the site fixed your category) |
| Description | Meta Data | A plain explanation, useful links, chapters, or timestamps; on the watch page a time written as 1:05 or 1:02:30 becomes a link that jumps the player to that moment |
| Clean Title | SEO | The text used inside the video's URL |
| Poster / Portrait Poster | Images | The thumbnail shown in listings; portrait poster is used by mobile/vertical layouts |
| Video Status | Privacy | See [Understand video access](#understand-video-access) below |
| Password Protected | Privacy | Requires the viewer to type this password before playing (see [Protect Video with a Password](Protect-Video-with-a-Password)) |
| User groups | Privacy | Turn on one or more groups to restrict the video to their members; with no group selected the video is public |
| Allow Download / Allow Share | Privacy | Only shown if your account/plan is allowed to toggle them per video |
| Release Date | Advanced | **Now**, **1 hour**, or **Specific date and time**: the video stays hidden until then |

### Choosing an upload option

| Option | What happens | Use it when... |
| --- | --- | --- |
| Encode video and audio | The file is sent to the Encoder, which converts it and can create several resolutions and thumbnails | You want the safest browser compatibility, or the source is a phone/camera/screen recording |
| Direct upload | The file is stored and served as it is, with no conversion. Accepts MP4, MP3, PDF, images, and ZIP | The file already plays in browsers |
| Direct Import Local Videos | Imports files already sitting on the server's disk, without a browser upload | You (or the administrator) already copied files to the server |
| Embed a video link | AVideo stores only the external video address and plays it with that provider's player | The video should stay on YouTube, Vimeo, or another site |
| Add Article | Creates a text article instead of a video | Only when the site uses the [Articles plugin](Articles-Plugin) |

Direct upload does not mean “faster encoding”; it skips encoding entirely. An MP4 filename alone does not guarantee that its internal video and audio codecs work in every browser. The administrator can hide any of these options or rename them.

See [About Video Upload](About-Video-Upload).

### Processing takes a long time

Duration is only one factor. Resolution, source codec, number of output qualities, Encoder workload, CPU, and disk speed affect the time. Check whether the job is queued, processing, completed, or failed before uploading it again.

### Video is uploaded but not visible

Check the video manager for its status, release date, category, access groups, and broken/missing-file warning. Test the video while signed out if it should be public.

## Edit and organize your content

Open **My videos** (profile menu or Main Menu) to edit content you own. Select **Edit** on a video to:

- Change title, description, and category (**Details**)
- Replace the poster images (**Thumbnails**)
- Change the status or user-group access (**Privacy**)
- Allow or prevent download/sharing (**Privacy**, when your account allows it)
- Schedule a release (**Advanced** > **Release Date**)

Use **Delete** in the form or in the list to remove a video. Deleting may remove the files permanently; to hide a video temporarily, set it to **Inactive** instead. Subtitles and other extras appear only when the site has the related plugin.

### Playlists and programs

Playlists are provided by the [PlayLists plugin](PlayLists-Plugin). By default the site calls them **Program**; the administrator can rename this.

1. Open a video and select **Add to** below the player.
2. Use the search box to find one of your playlists, or open **Create a New Program**, type a name, choose **Make it public** if others may see it, and create it.
3. Check the playlist(s) that should contain the video.
4. To manage your playlists, open **Organize Program** in the Main Menu (or the **Program** tab of your channel): rename, reorder, remove videos, or delete a playlist.
5. Each playlist has a privacy button that switches between private, public, and unlisted.

See [Programs and Series](<Program-(Playlist)-to-series>) for advanced scheduling of a playlist as a channel/series.

### My videos

**My videos** is the creator's main content list. Use it to find your uploads, correct information, change access, review statistics, or remove content. If you cannot find a recent upload, clear any search or status filter and check whether it is still encoding.

Type part of the title in **Search**. In this example, **Academy** finds the prepared lessons. **Search Fields** lets you choose where the search looks, such as the video title or description.

![My videos search for Academy with the Publishing Your First Video lesson in the results](images/visual-guides/my-videos-search.png)

Use **All Statuses** when you want only drafts, encoding jobs or another status. This [filter changes the list, not the video's status](Video-Statuses#filter-without-changing-a-video). Select **Edit** on the matching video to change its information.

Administrators and users allowed to moderate videos see every user's videos in this list. To see only your own, open the **All users** menu and choose **My videos**; choose **All users** again to see everything. Other users always see only their own videos, so they do not have this menu.

**More filters** opens more ways to narrow the list. Choose a value in any box; the list updates right away and keeps only the videos that match every choice:

| Filter | Shows |
| --- | --- |
| **Suggested** (administrators) | Videos marked, or not marked, as suggested (the star). |
| **Pin On Channel** | Videos pinned, or not pinned, on their channel. |
| **Who can watch** | **Public (no user groups)**, **Only user groups**, or one specific group. User groups set on the video's category count too. |
| **Only for paid users**, **Made for kids**, **Downloads**, **Sharing** | Videos with that option on or off in the editor. |
| **Series** | Videos that are, or are not, part of a series. |
| **Views** | **Not watched yet** or **Watched**. |
| **Duration** | **Under 1 minute**, **1 to 20 minutes**, **Over 20 minutes**, or **Unknown** (duration not read yet). |

Each active filter appears as a chip below the panel, and the **More filters** button shows how many are on. Click a chip to remove that filter.

The list keeps the video title, thumbnail, status and duration together. A colored badge beside the thumbnail identifies the status with an icon and text; hover over it for an explanation. Duration appears in the thumbnail's lower corner when available (for example, **3:24**). Open **Details** beside the status to expand the owner, category, access groups, storage, formats and other information below the title. On narrow phones, this button appears as an information icon. Open **PlayLists** in the same group to manage playlist membership. On phones and smaller tablets, each video appears as a card with its editing actions grouped in a footer; use **Sort by** to order by creation date (down for newest first, up for oldest first) or title (A–Z or Z–A).

- **Edit** opens the full video editor (privacy, category, groups and every other setting). The icons after it are playback, **Copy embed URL**, **Copy embed code**, status switch, featured-placement star, **Edit Likes** (thumbs up/down) and **Delete**, then the three-dot **More Options** menu. Available buttons depend on your account and the video's status. Hover over an icon to see its action. **More Options** stays last: **Title and Description** there is a quick editor for just those fields; it also keeps thumbnails, downloads and enabled plugin tools. If the administrator hides the full editor from your account, **Edit** opens the quick editor instead. Status, Details and PlayLists stay together beside the thumbnail, keeping each row short. Administrators also see a **Live recording** chip with a broadcast icon when a video is linked to its original live session. It opens that broadcast's title, start/end times, recording duration and recorded audience peak without leaving the list. Missing history shows an unavailable message. An absent chip does not prove a normal upload: older or imported recordings may have no saved link.
- **Pin an action** you use often: open a video's **More Options (…)** and select the pin button beside the action (for example **Custom Thumbnail**). It then appears with the icons of every video that has it, before **Delete**, and stays there on other computers you sign in to. You can pin up to 3 actions. Select the pin again to unpin it, or **Restore default** to remove all pins. Pinning only changes the buttons you see; it does not change any video.
- Tick a video's checkbox to show the **Bulk actions** toolbar and selection count. The top checkbox selects or deselects the videos on the current page. Changing pages, searching or refreshing clears the selection; check the count before applying a change.
- **Clear filters** clears the search, category, status, type, owner, date and **More filters** choices and enables all search fields. It returns to the first page. **Columns** controls additional statistics; **Compact Mode** shows about twice as many videos on screen: smaller thumbnails, one-line titles and all row buttons on one line (Edit becomes a pencil icon). The choice is remembered for 7 days.
- The page's top **More Options** contains statistics, sorting and administrative tools available to your account. Upload, Encoder and external-link buttons remain at the top.
- Video administrators see **Show first** in **More Options**. It opens **Videos shown first**: search a video by title to add it, drag it (or use the arrows) to set its position, then select **Save order**. Lists sorted by newest first (home page, channels, categories and **My videos**) show these videos first, in that order; every other video follows, newest first. A video moves up only in lists where it already appears. An unlisted video added there also appears in those lists; inactive, draft or processing videos stay hidden. Lists sorted another way (most popular, most watched, title) do not change. The **X** button only takes a video off that list, it does not delete it. This is not the same as **Pin On Channel**, which only affects the channel page.
- **Update all videos disk usage** (also in **More Options**, for video administrators) measures the files of every video and audio again and corrects the **Size** column and the disk total above the list. It shows its progress (for example *50 / 538*) and, at the end, how many sizes changed. Files on external storage (CDN, S3, B2) are included. The final message also says how many videos could not be measured.

For the full tab-by-tab editor guide, including **Privacy → Configure playback access**, separate save controls and **Check downloads**, see [Edit a video](Editing-Videos).

### Schedule a release

1. Edit the video and open **Advanced**.
2. Under **Release Date**, choose **Specific date and time**.
3. Enter the intended date and time in the displayed format. Check the site's time zone before saving.
4. Review the video and select **Save** when you want the schedule to take effect.

![Release Date set to Specific date and time, with an example of December 1, 2026 at 09:00](images/visual-guides/schedule-release.png)

The short walkthrough previews these fields. Its example date is not a saved schedule:

![Animated browser walkthrough selecting a specific release date and entering the example date and time](images/visual-guides/schedule-video-release.webp)

[Download the MP4 walkthrough](images/visual-guides/schedule-video-release.mp4) and open it in your video player for playback controls.

Automatic publication requires the site's [Scheduler](Scheduler-Plugin) to be running. If publication does not happen, ask the administrator to check it; choosing a date alone does not prove that the scheduled task works.

## Understand video access

The **Video Status** field on the **Privacy** tab is the setting that controls who can find and play a video. Do not assume that “not listed on the home page” means private — check the actual status. The statuses you can normally choose yourself are:

| Status | Meaning |
| --- | --- |
| Active | The video is published and visible to users, following the site's category/group rules |
| Inactive | The video is hidden and not available to users |
| Unlisted | Not listed publicly, but can be played by anyone who has the direct link |
| Unlisted but Searchable | Not shown while browsing, but can be found through the site's search |
| Draft | Saved but not published yet, useful while you are still filling in the video form |

To publish later, set **Release Date** on the **Advanced** tab. Until that date the video shows the status **Scheduled Release Date**; then the site publishes it automatically. If a scheduled video is never published, tell the site administrator (the site's scheduled task may not be running).

A few statuses are set automatically by the system rather than chosen by you: **Active and Encoding**, **Encoding**, **Encoding Error**, **Downloading**, **Transferring**, and **Recording** (all part of the upload/encoding pipeline), plus **Broken Missing files** if the site can no longer find the video's file. **FansOnly** is set automatically when the [FansSubscriptions plugin](FansSubscriptions-Plugin) is enabled and the video is restricted to paying subscribers. **Unpublished** can be chosen only by administrators and moderators.

On top of the status, two independent controls narrow access further:

- **User groups** (Privacy tab): restricts playback to members of the selected group(s); with no group selected, the video is open to anyone the status already allows.
- **Password Protected** (Privacy tab): requires visitors to type the configured password before the player loads — see [Protect Video with a Password](Protect-Video-with-a-Password).

See [Video Statuses](Video-Statuses) and [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup) for more background.

## Watch videos

The player can show play/pause, volume, timeline, quality, speed, captions, picture-in-picture, casting, and fullscreen controls. Only controls supported and enabled for that video appear.

### Watch Later and Favorites

These lists have different purposes:

| List | Use it for | How to add or remove a video |
| --- | --- | --- |
| Watch Later | A video you plan to watch later | Select **Add to** below the player and check **Watch Later** (clock icon); uncheck it to remove the video |
| Favorite | A video you want to keep easy to find | Select **Add to** below the player and check **Favorite** (heart icon); uncheck it to remove the video |
| Playlist | A named collection you organize or share | Select **Add to** and choose a list |

Open the profile menu or the Main Menu to find **Watch Later**, **Favorite**, and **Organize Program**. These entries may be hidden when the site has disabled the related feature.

### Player controls

| Control | What it does |
| --- | --- |
| Play/Pause | Starts or pauses playback |
| Volume/Mute | Changes or turns off the sound |
| Progress bar | Moves to another point in the video |
| Quality | Changes resolution, such as 720p or 1080p, when more than one is available |
| Speed | Plays faster or slower when the player supports it |
| Captions/Subtitles | Shows available text tracks |
| Picture-in-picture | Keeps a small player visible over other windows when supported by the browser |
| Cast | Sends playback to a compatible device when available |
| Fullscreen | Uses the full screen |

When the site enables the Hotkeys plugin: **Space** plays/pauses, **M** mutes, **F** toggles fullscreen, the **left/right arrow keys** move backward or forward, the **up/down arrow keys** change the volume, and the number keys **0**–**9** jump to 0%–90% of the video. Shortcuts do not work while you are typing in a form.

### A video does not play

Try these quick checks:

1. Reload the page once.
2. Confirm you are signed in if the content is restricted.
3. Try a private/incognito window to rule out stale cookies or extensions.
4. Check whether another video on the same site plays.
5. Check device volume and the player's mute control.
6. Record the exact error instead of repeatedly clicking play.

Then use [Video Playback Troubleshooting](What-to-do-if-your-video-does-not-play).

### Autoplay starts muted or does not start

This is often browser policy, not an AVideo error. Browsers commonly block automatic playback with sound. Interact with the page or press play, and see [Autoplay and Browser Policies](Autoplay-and-Browser-Policies).

## Interact with creators

Depending on enabled features, you may be able to like, dislike, comment, bookmark a moment, save to a playlist, or follow a channel.

Following a channel is normally free. It is different from purchasing a paid Subscription plan. If comments or likes are missing, the site or video owner may have disabled them.

Be careful with links and personal information in comments. Use the site's report/block controls for abuse rather than posting private information publicly.

### Like or comment

To like a video, select the thumbs-up button below the player. To comment, type the message in the comments area below the video and select **Comment**. Use the reply option below a comment when you want your answer to stay in that conversation.

If the button is missing, the site owner or video owner may have disabled that feature. Some sites also require you to sign in or verify your email first.

### Follow a channel

1. Open the creator's channel or one of their videos.
2. Select **Subscribe** near the channel name. It changes to **Subscribed**.
3. Select the bell next to it to choose whether you are notified of every new video.
4. To stop following, select **Subscribed**.

Depending on the site's layout, channels you subscribe to can also appear in their own section on the home page.

The word “subscribe” can mean two different things. Following a channel is normally free and helps you find new videos. A paid subscription or membership is a separate purchase and should show a price before payment.

## Notifications

Email, browser push, and in-site notifications are separate. Receiving one does not mean all are enabled. Browser push requires permission on that browser/device, while email requires a valid address and working site mail configuration.

See [Email and Push Notifications](Email-&-Push-Notification-Guide).

## Account security

- Use a unique password.
- Enable OTP/2FA if the site offers it.
- Sign out on shared devices.
- Do not share stream keys, video passwords, or recovery links.
- Review connected sessions or applications when available.
- Contact the site owner if your email or channel changes unexpectedly.

To delete an account, read [Delete Your User Account](How-to-Delete-Your-User-Account-from-AVideo) first; deletion can affect uploaded content and may not be reversible.

## Menu guide

Most items are in the profile menu (your photo at the top right) and in the **Main Menu** (☰ at the top left). These are the most common destinations:

| Menu item | What you can do there |
| --- | --- |
| My Account | Change your personal details, password, photo, and channel art |
| My Channel | View the public channel page that other people see |
| My videos | Manage the videos you uploaded (only if you can upload) |
| Upload menu (video camera icon) | Add, import, or embed a video when your account has permission |
| Dashboard | Statistics of your videos, when the site allows it |
| My Subscribers | People who subscribed to your channel (only if you can upload) |
| My Comments | Read your comments and, if you can upload, comments on your videos. Use **Download** to export a list as HTML or CSV. |
| Watch Later | Return to videos saved for later |
| Favorite | Find videos marked as favorites |
| Organize Program | Create playlists and set their order |
| Notifications (bell icon) | Notices about likes, comments, and new subscribers |

The site can rename or hide some of these items.

## Common questions

### Why do I not see the Upload button?

The administrator may have disabled uploads for your account or user group, or the site may require a verified e-mail before uploading. Sign in, check the video camera icon and the profile menu, and ask the site owner whether you have upload permission.

### Can I close the browser after uploading?

Keep the window open until the file finishes uploading to the Encoder. Once the job is in the Encoder queue, encoding continues without that window.

### Why does my video say Encoding or Processing?

The server is converting it into browser-friendly formats and possibly creating multiple qualities and thumbnails. Wait for the current job; uploading the same file again can create duplicates and more work.

### Why can I see my video but another person cannot?

You may be seeing it as its owner. Check status, release date, user groups, password protection, and paid-access rules, then test the direct link in a private window.

### Is Unlisted the same as Private?

No. An unlisted video can normally be watched by anyone who receives its link. Use a restricted status, selected user group, or password feature when the content must be protected.

### Why is a quality, subtitle, download, comment, or cast button missing?

The video may not have that resource, or the site owner may have disabled the control. Player features can also depend on the browser and device.

### Why did my profile or thumbnail image get cropped?

The site fits images into fixed shapes. Use a square image for a profile photo and a wide image for channel art (about 2560 x 1440 pixels) and video posters, keeping important content away from the edges.

### Where can I see what visitors see?

Open **My Channel**, then also test while signed out or in a private browser window. This avoids administrator/owner permissions hiding an access problem.

## When contacting the site administrator

Include the page URL, video title or ID, time of the problem, browser/device, exact message, and whether it happens while signed out. Never include your password, cookies, payment details, API keys, or stream key.

For additional short answers, see the [Frequently Asked Questions](Frequently-Asked-Questions).
