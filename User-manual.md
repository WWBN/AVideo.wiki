# AVideo User Manual

This guide is for viewers and content creators using an AVideo site that is already installed. Each site can enable different themes, plugins, registration rules, and menu names, so you may not see every feature described here.

## Create or access an account

### Create an account

1. Select **Sign Up**, **Register**, or **Create Account**.
2. Enter the requested information.
3. Choose a unique password that you do not use on another site.
4. Accept the site's terms if required.
5. Complete email verification if the site sends a verification message.

If registration is missing, the administrator may have disabled public sign-up. Contact the site owner; creating an account is not possible from the viewer side when registration is closed.

### Verification email did not arrive

Check spam/junk, confirm the email address was typed correctly, and wait a few minutes before requesting another message. If password recovery and verification messages both fail, the site's outgoing email may not be configured; contact its administrator.

### Sign in or recover a password

Use **Login** or **Sign In**. If the password is forgotten, use the recovery link and follow [Password Recovery](Reset-a-Password). Never send your password to a site administrator or include it in a screenshot.

## Profile and channel

Open the profile icon on the top menu and select **My Account**. The page has up to two tabs (the second one can be hidden by the site):

- **Basic Info**: Name, User/Email, New Password/Confirm New Password, Phone, Birth Date, Channel Name, Donation Link, Analytics Code, About (rich-text box), Profile Photo, and Channel Art.
- **Personal Info**: First Name, Last Name, Address, Zip Code, Country/Region/City, and a Document Image upload (used for identity/company verification).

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
| Donation Link | Shown on your channel when the site enables it |
| Analytics Code | Lets you track your own videos with Google Analytics |
| Embed Player | A ready-to-copy `<iframe>` code for your live channel (only shown if you can upload or stream) |

## Upload a video

You need upload permission. If the camera/upload menu is missing, ask the administrator whether your account is allowed to upload.

### Recommended method

Select the upload/camera icon on the top menu (or **My Videos** > the add-video button) to open the video form. It is a modal window with these tabs:

1. **Direct upload**/**Encode video and audio** (the first tab, label depends on the option chosen) — browse or drag the source file here.
2. **Images** — optional **Poster**, **Portrait Poster**, and the mouse-over preview (**WebP**/**GIF**).
3. **Meta Data** — **Title**, **Category**, and **Description** (required).
4. **SEO** — **Clean Title**, used to build the video's URL.
5. **Privacy** — **Video Status**, an optional **Password Protected** field, **User Groups** checkboxes, and (if your account allows it) **Allow Download**/**Allow Share** switches.
6. **Advanced** — extra fields added by enabled plugins.

Fill in the tabs and select **Save**. The browser upload and server encoding are separate stages: closing the page during the browser upload can interrupt it, but once the file reaches the Encoder queue, processing continues without keeping that page open.

### Fill in the video information

| Field | Tab | What to enter |
| --- | --- | --- |
| Title | Meta Data | A short, clear name for the video |
| Category | Meta Data | The closest subject offered by the site (hidden if the site fixed your category) |
| Description | Meta Data | A plain explanation, useful links, chapters, or timestamps |
| Clean Title | SEO | The text used inside the video's URL |
| Poster / Portrait Poster | Images | The thumbnail shown in listings; portrait poster is used by mobile/vertical layouts |
| Video Status | Privacy | See [Understand video access](#understand-video-access) below |
| Password Protected | Privacy | Requires the viewer to type this password before playing (see [Protect Video with a Password](Protect-Video-with-a-Password)) |
| User Groups | Privacy | Check one or more groups to restrict the video to their members; leaving every group unchecked makes it public |
| Allow Download / Allow Share | Privacy | Only shown if your account/plan is allowed to toggle them per video |

### Choosing an upload option

| Option | What happens | Use it when... |
| --- | --- | --- |
| Encode video and audio | The file is sent to the configured Encoder, which converts it and can generate multiple resolutions/qualities and thumbnails | You want the safest browser compatibility, or the source is a phone/camera/screen recording |
| Direct upload | The file is stored and served as-is, with no conversion | The file is already a web-compatible MP4/WebM/MP3/OGG/PDF/image and the administrator has not disabled this option |
| Import (local storage) | Imports files already sitting on the server's disk, without going through the browser upload | You (or the administrator) already copied files to the server outside the browser |
| Embed link | AVideo stores only the external video URL/iframe and plays it through that provider's embed player | The media should remain hosted by YouTube/Vimeo/another external provider |

Direct upload does not mean “faster encoding”; it skips encoding entirely. An MP4 filename alone does not guarantee that its internal video and audio codecs work in every browser. Any of these options can be hidden by the administrator.

See [About Video Upload](About-Video-Upload).

### Processing takes a long time

Duration is only one factor. Resolution, source codec, number of output qualities, Encoder workload, CPU, and disk speed affect the time. Check whether the job is queued, processing, completed, or failed before uploading it again.

### Video is uploaded but not visible

Check the video manager for its status, release date, category, access groups, and broken/missing-file warning. Test the video while signed out if it should be public.

## Edit and organize your content

Open **My Videos** or the video manager to edit content you own. Available actions may include:

- Change title, description, category, and tags
- Replace or select a thumbnail
- Change visibility or user-group access
- Allow or prevent download/sharing
- Schedule a release
- Add subtitles
- Delete or deactivate the video

Deleting a video may remove files permanently. If you only want to hide it temporarily, use an inactive/restricted status when available.

### Playlists and programs

Playlists (also called Programs) are provided by the [PlayLists plugin](PlayLists-Plugin), enabled on most sites:

1. Open a video and select the **Add to Playlist** button/popover.
2. Type a name in the search box to find an existing playlist, or use the **Create new playlist** option inside the same popover to create one without leaving the page.
3. Check the playlist(s) that should contain the video.
4. Open **My Channel** > **Playlists** (or **Programs**) to manage a playlist afterwards: rename it, reorder videos by dragging them, remove videos, or delete the playlist.
5. Each playlist has its own privacy icon/button to switch between **Private**, **Public**, and **Unlisted** — select it to change who can open the playlist link.

See [Programs and Series](<Program-(Playlist)-to-series>) for advanced scheduling of a playlist as a channel/series.

### My Videos

**My Videos** is the creator's main content list. Use it to find your uploads, correct information, change access, review statistics, or remove content. If you cannot find a recent upload, clear any search or status filter and check whether it is still encoding.

See [Programs and Series](<Program-(Playlist)-to-series>) for advanced organization.

## Understand video access

The **Video Status** field on the **Privacy** tab is the setting that controls who can find and play a video. Do not assume that “not listed on the home page” means private — check the actual status. The statuses you can normally choose yourself are:

| Status | Meaning |
| --- | --- |
| Active | The video is published and visible to users, following the site's category/group rules |
| Inactive | The video is hidden and not available to users |
| Unlisted | Not listed publicly, but can be played by anyone who has the direct link |
| Unlisted but Searchable | Not shown while browsing, but can be found through the site's search |
| Scheduled Release Date | Stays hidden, then automatically switches to **Active** on the date/time you set |
| Draft | Saved but not published yet, useful while you are still filling in the video form |

A few statuses are set automatically by the system rather than chosen by you: **Active and Encoding**, **Encoding**, **Encoding Error**, **Downloading**, **Transferring**, and **Recording** (all part of the upload/encoding pipeline), plus **Broken Missing files** if the site can no longer find the video's file. **FansOnly** is set automatically when the [FansSubscriptions plugin](FansSubscriptions-Plugin) is enabled and the video is restricted to paying subscribers. **Unpublished** is generally reserved for administrators.

On top of the status, two independent controls narrow access further:

- **User Groups** (Privacy tab): restricts playback to members of the checked group(s); leaving every group unchecked keeps the video open to anyone the status already allows.
- **Password Protected** (Privacy tab): requires visitors to type the configured password before the player loads — see [Protect Video with a Password](Protect-Video-with-a-Password).

See [Video Statuses](Video-Statuses) and [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup) for more background.

## Watch videos

The player can show play/pause, volume, timeline, quality, speed, captions, picture-in-picture, casting, and fullscreen controls. Only controls supported and enabled for that video appear.

### Watch Later and Favorites

These lists have different purposes:

| List | Use it for | How to add or remove a video |
| --- | --- | --- |
| Watch Later | A video you plan to watch later | Select the clock or **Watch Later** button; select it again to remove the video |
| Favorites | A video you want to keep easy to find | Select the heart or **Favorite** button; select it again to remove the video |
| Playlist | A named collection you organize or share | Select **Add to Playlist** and choose a list |

Open the profile or side menu to find **Watch Later**, **Favorites**, and **Playlists**. These entries may be hidden when the site has disabled the related feature.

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

Common keyboard shortcuts include **Space** for play/pause, **M** for mute, **F** for fullscreen, and the **left/right arrow keys** to move backward or forward when supported. Shortcuts can vary by player and may not work while you are typing in a form.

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

To like a video, select the thumbs-up or **Like** button below the player. To comment, open the comments area, enter the message, and select **Post** or **Comment**. Use **Reply** below a comment when you want your answer to stay in that conversation.

If the button is missing, the site owner or video owner may have disabled that feature. Some sites also require you to sign in or verify your email first.

### Follow a channel

1. Open the creator's channel or one of their videos.
2. Select **Follow**, **Subscribe**, or the equivalent button near the channel name.
3. Open **Following** or **Subscriptions** in your menu to see the channels you follow.
4. To stop following, select the active **Following/Subscribed** button and confirm when asked.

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

Your theme may use a side menu, a top menu, or icons. These are the most common destinations:

| Menu item | What you can do there |
| --- | --- |
| My Account/Profile | Change your personal details, password, photo, banner, and preferences |
| My Channel | View the public channel page that other people see |
| My Videos | Manage the videos you uploaded |
| Upload/Camera | Add or import a video when your account has permission |
| Watch Later | Return to videos saved for later |
| Favorites | Find videos marked as favorites |
| Playlists/Organize Program | Create lists and set their order |
| Following/Subscriptions | Find channels you follow |
| Notifications | Review notices created by enabled notification features |

## Common questions

### Why do I not see the Upload button?

The administrator may have disabled uploads for your account or user group. Sign in, check the camera/profile menus, and ask the site owner whether you have upload permission.

### Can I close the browser after uploading?

Keep the page open until the file finishes uploading to the Encoder. After the site says the job was accepted and processing started, the server can usually continue without that page.

### Why does my video say Encoding or Processing?

The server is converting it into browser-friendly formats and possibly creating multiple qualities and thumbnails. Wait for the current job; uploading the same file again can create duplicates and more work.

### Why can I see my video but another person cannot?

You may be seeing it as its owner. Check status, release date, user groups, password protection, and paid-access rules, then test the direct link in a private window.

### Is Unlisted the same as Private?

No. An unlisted video can normally be watched by anyone who receives its link. Use a restricted status, selected user group, or password feature when the content must be protected.

### Why is a quality, subtitle, download, comment, or cast button missing?

The video may not have that resource, or the site owner may have disabled the control. Player features can also depend on the browser and device.

### Why did my profile or thumbnail image get cropped?

The site fits images into fixed shapes. Use a square image for a profile photo and a wide image for a banner or thumbnail, keeping important content away from the edges.

### Where can I see what visitors see?

Open **My Channel**, then also test while signed out or in a private browser window. This avoids administrator/owner permissions hiding an access problem.

## When contacting the site administrator

Include the page URL, video title or ID, time of the problem, browser/device, exact message, and whether it happens while signed out. Never include your password, cookies, payment details, API keys, or stream key.

For additional short answers, see the [Frequently Asked Questions](Frequently-Asked-Questions).
