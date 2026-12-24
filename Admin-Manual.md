# AVideo Administration Manual

This guide covers day-to-day administration in the AVideo web interface. Installing the server, Linux commands and database work are separate, advanced tasks.

Some menu items appear only for full administrators or only when a plugin is enabled. A site can also rename some labels (for example **My Channel** or **Categories**).

## Administrator responsibilities

An administrator can affect users, content, privacy, plugins, payments, storage, and site availability. Use a separate normal user account for testing what visitors see, and do not share an administrator account between people.

Before major changes:

1. Record the current setting.
2. Make a current backup when data or availability is at risk.
3. Change one thing at a time.
4. Test while signed out or as a normal user.
5. Check the log if the expected result does not occur.

## Access the administration area

1. Sign in with an administrator account. The installer creates the first administrator with the username `admin` and the password you chose during installation.
2. Open the **Main Menu** (the ☰ button at the top left).
3. In the **Admin Menu** section, select **Admin Panel**. You can also open `https://your-domain.com/admin/` (replace `your-domain.com` with your site address).

If there is no **Admin Menu** section, the account is not an administrator. Another administrator can turn on **is Admin** for it in **Contents** > **Users**.

The **Admin Menu** section of the Main Menu also has shortcuts:

| Item | What it does |
| --- | --- |
| **Admin Panel** | Opens the administration area described below |
| **Users**, **Users Groups**, **Categories** | The same managers found in the Admin Panel **Contents** menu |
| **Update version** | Shows pending database updates after new files were downloaded, with an **Update Now** button. See [Updates](#updates) |
| **Site Configurations** | The same page as **Settings** > **Site Settings** |
| **Plugins** | The same page as **Miscellaneous** > **Plugins** |
| **Clear Cache Directory** | Deletes AVideo's cached pages and data |
| **Log file** | Shows the AVideo log in the browser |
| **Generate Sitemap** | Rebuilds the sitemap used by search engines |

Users who are not administrators but received some admin tasks through the [Permissions Plugin](Permissions-Plugin) see an **Extra Permissions** section with only those items.

The Admin Panel left menu (menu item → what you find there):

- **Dashboard** — analytics reports: **Overview**, **Video performance**, **Views by channel**, **Comment reactions**, and **Video reactions**.
- **Settings**
  - **Remove Branding** — **Title and Logo** (website title and logo, 250x70) and, with the paid [Customize](Customize-Plugin) plugin, your own footer, About page, and meta description.
  - **General Settings** — three panels: **Users** (for example: users must verify their e-mail before login, new users can live stream automatically, hide the site from visitors who are not signed in), **Upload** (hide the Direct upload, Import, Encoder, or Embed buttons; the [Encoder Network](https://github.com/WWBN/AVideo-Encoder-Network) URL), and **Encoder** (block Low/SD/HD encoding, make videos Inactive or Unlisted after encoding). Each switch shows its technical name with a short explanation below it.
  - **Site Settings** — the **Site Configurations** page: title, logo, language, contact e-mail, Encoder URL, e-mail (SMTP) settings, and more. See [First configuration](#first-configuration).
  - **Social Login Settings** — the switches that disable the normal sign-up/sign-in forms, then one panel per provider: Facebook ([LoginFacebook](LoginFacebook-Plugin)), Google ([LoginGoogle](LoginGoogle-Plugin)), LinkedIn ([LoginLinkedin](LoginLinkedin-Plugin)), Twitter ([LoginTwitter](LoginTwitter-Plugin)), Yahoo ([LoginYahoo](LoginYahoo-Plugin)), and LDAP ([LoginLDAP](LoginLDAP-Plugin)); see also [Social Login Plugins](Social-Login-Plugins).
  - **S3, B2, FTP settings** — one panel per storage backend: S3 Storage ([AWS_S3](AWS_S3-Plugin)), B2 Storage ([Blackblaze_B2](Blackblaze_B2-Plugin)), and FTP ([FTP_Storage](FTP_Storage-Plugin)). These are paid add-ons.
  - **Payments Settings** — **Wallet** ([YPTWallet](YPTWallet-Usage)) and **PayPal** ([PayPalYPT](PayPalYPT-Plugin)) panels. Other gateways such as [Stripe](StripeYPT-Plugin), [AuthorizeNet](AuthorizeNet-Plugin), [BTCPayments](BTCPayments-Plugin), and [RazorPayYPT](RazorPayYPT-Plugin) are configured in **Miscellaneous** > **Plugins**.
- **Contents**
  - **Videos** — the video manager (search, edit, change status, delete).
  - **Live Stuff** — the settings of the [Live](Live-Plugin), Chat ([Chat2](Chat2-Plugin)), Live Users ([LiveUsers](LiveUsers-Plugin)), and Live Links ([LiveLinks](LiveLinks-Plugin)) plugins. See [Live-stream administration](#live-stream-administration).
  - **Users** — the user list (create, edit, deactivate, make administrator).
  - **Users Groups** — groups used to restrict videos and to give limited admin permissions.
  - **Categories** — create, edit, and reorder the categories offered on the **Details** tab of the video form.
  - **Backup** — the paid [Backup](Backup-Plugin) plugin and the free [Clone Site](Clone-Site-Plugin) plugin. See [Backups](#backups).
- **Design**
  - **First Page Style** — choose the home page style: **Default**, **Netflix** ([YouPHPFlix2](YouPHPFlix2-Plugin)), **Channel** ([FirstPageChannelList](FirstPageChannelList-Plugin)), or **Gallery** ([Gallery](Gallery-Plugin)).
  - **Player Skin** — the look of the video player.
  - **Themes** — the site theme, and whether dark or light is the default.
  - **Colors** — site colors; needs the paid [Customize](Customize-Plugin) plugin.
- **Monetize**
  - **Site Advertisement with VAST Video ads** — video ads from the [AD_Server](AD_Server-Plugin) plugin.
  - **Pay User per Video View** — [MonetizeUsers](MonetizeUsers-Plugin) and wallet settings: how much a creator earns per view.
  - **Create Subscription Plans** — paid plans from the [Subscription](Subscription-Plugin) plugin (paid add-on).
- **Miscellaneous**
  - **Plugins** — install, enable, and configure every plugin; see [Manage plugins](#manage-plugins).
  - **Email All Users** — send a message to all users, one address, or one user group; see [How to Send an Email to All Users](How-to-Send-an-Email-to-All-Users).
- **Health Check** — checks the PHP version, upload size limits, PHP extensions, Apache modules, HTTPS, XSendFile, and server programs (ffmpeg, git, exiftool, unzip, yt-dlp, ImageMagick...) and shows how to fix what is missing.
- **FFmpeg Monitor** — FFmpeg processes running on this server, with their CPU and memory use.

Most settings panels have an on/off switch at the top right that enables or disables the plugin the panel belongs to. If the plugin is not installed, the panel says **Sorry you do not have the plugin**.

![Example of the AVideo administration settings](https://user-images.githubusercontent.com/12404245/112874803-9aaa5580-9080-11eb-8d50-c60a13340dad.jpg)

![Admin menu items](https://platform.avideo.com/website/assets/151/images/admin_1.JPG)

![Make a user an administrator](https://platform.avideo.com/website/assets/151/images/admin_2.JPG)

## First configuration

Review these items before inviting users:

| Area | Where | Simple check |
| --- | --- | --- |
| Title, logo, favicon, description, language | **Settings** > **Site Settings** > **Regular Configuration** | The public home page shows them after saving |
| Contact e-mail | **Settings** > **Site Settings** > **Regular Configuration** > **E-mail** | Used as the site's notification address |
| Outgoing e-mail (SMTP) | **Settings** > **Site Settings** > **Advanced Configuration** > **Email Configuration** | **Test Email** reaches a real inbox. See [Email Setup](Setting-up-AVideo-Platform-to-send-emails) |
| Encoder | **Settings** > **Site Settings** > **Advanced Configuration** > **Encoder URL** | A short test upload finishes encoding |
| Time zone | **Plugins** > **CustomizeAdvanced** > **Edit parameters** > `timeZone` | Release dates and times are correct |
| Site address (URL) | Set during installation in `videos/configuration.php` | See [Change the URL of your installation](Change-the-URL-of-your-installation) |
| HTTPS | Your web server and certificate | **Health Check** shows **HTTPS is enabled**. See [Why use HTTPS](Why-use-HTTPS) |
| Sign-up and sign-in rules | **Settings** > **General Settings** > **Users** | E-mail verification and login rules match your plan |
| Who can upload, comment, see charts | **Settings** > **Site Settings** > **Regular Configuration** | A normal user sees what you expect |
| Users and groups | **Contents** > **Users**, **Users Groups** | Upload, live, and admin permissions match your plan |
| Scheduled tasks | Server cron job for the [Scheduler Plugin](Scheduler-Plugin) | See [Email and scheduled tasks](#email-and-scheduled-tasks) |
| Backups | **Contents** > **Backup**, or your own server backup | A copy exists away from the live server |

Follow the [Quick Start Guide](Quick-Start-Guide) for the first walkthrough.

## Manage users

Open **Contents** > **Users** to search, create, edit, or deactivate users. **Contents** > **Users Groups** manages the groups used to restrict videos and to give limited admin permissions.

### Common user actions

| Task | Simple path |
| --- | --- |
| Add an account | **Contents** > **Users** > **New User**; fill in the user, e-mail, name, and password; turn on only the permissions needed; select **Save changes** |
| Edit an account | Find the user, select **Edit**, make the change, and select **Save changes** |
| Block access without deleting | Edit the user and turn off **is Active** |
| Allow uploads or live streaming for one user | Edit the user and turn on **Can Upload Videos** or **Can Stream Videos** |
| Reset a forgotten password | Ask the user to use the normal password recovery; do not ask for the old password |
| Make an administrator | Edit the user, turn on **is Admin** only for a fully trusted operator, and save |
| Put a user in a group | Edit the user and check the group under **User Groups** |
| Create/edit a user group | **Contents** > **Users Groups** > **New User Groups** |
| Give limited admin tasks | Edit a user group and set its **Group Permissions** (for example **Videos Moderator** or **Users Admin**) from the [Permissions Plugin](Permissions-Plugin), then add the user to that group |

An account can be active without having upload or live-stream permission. Check the individual account, its user groups, and permission plugins when a menu is missing for only one user.

### Before granting permissions

Use the least privilege needed. Do not grant full administrator access merely so someone can moderate content or perform one operational task. Review [Users Permissions](Users-Permissions) and the [Permissions Plugin](Permissions-Plugin).

![Choose administrator permissions for a user group](https://user-images.githubusercontent.com/18009293/97605015-e7fc9b00-19ec-11eb-8340-bd4a3caf0429.png)

### User cannot sign in

Check:

- Correct username/email for this site
- Account is active (**is Active**)
- E-mail verification requirement (**General Settings** > **Users**); you can turn on **E-mail Verified** for the user
- Login plugin requirements such as LDAP, social login, OTP, or PGP
- Too many wrong passwords: after repeated failures AVideo refuses new attempts for up to 15 minutes
- Whether password recovery e-mail works
- The login error in the log (**Log file**)

Never ask a user to send their password. Use a reset workflow.

See [Reset a Password](Reset-a-Password) for e-mail recovery and the server-side emergency method.

### Deleting a user

Deleting a user also deletes their wallet, login history, live history, and similar records. It cannot be undone. A user who still owns videos may not be deletable: first move the videos to another owner (**Media Owner** on the video's **Advanced** tab) or delete them. When records must be kept, turn off **is Active** instead.

### Common permission questions

**Can a moderator approve videos without becoming a full administrator?** Yes. Give their user group the **Videos Moderator** permission (change video status) or **Videos Admin** (edit and delete any video).

**Why can an administrator see a page that another staff member cannot?** The page may require full admin status, a plugin-specific permission, or membership in a particular user group. Compare those three items.

## Manage videos

Open **Contents** > **Videos** (the video manager) to search and edit content, check status, correct information, change access, and find missing files. Select a video's **Edit** button to open the tabbed form used by creators: **Details**, **Thumbnails**, **Privacy**, **SEO**, and **Advanced** (the **Direct upload** tab appears only when adding a new direct upload). Administrators find **Playback access rules → Configure playback access** inside **Privacy**; those rules have their own **Save rule** control. See [Edit a video](Editing-Videos) for the visual walkthrough and quick editor. From the toolbar you can also change **Categories** and **Status**, **Add User Group**, **Remove User Group**, or **Delete** for all checked videos.

### What each status means

| Status | Meaning | How it is set |
| --- | --- | --- |
| Active | Published and visible to users, following category/group rules | **Privacy** tab > **Video Status** |
| Inactive | Hidden and not available to users | **Privacy** tab > **Video Status** |
| Unlisted | Not listed publicly, but playable via direct link | **Privacy** tab > **Video Status** |
| Unlisted but Searchable | Not listed while browsing, but found via search | **Privacy** tab > **Video Status** |
| Draft | Saved but not published | **Privacy** tab > **Video Status** |
| Unpublished | Not published and not visible to users | **Privacy** tab; only administrators and users with the **Videos Moderator** or **Videos Admin** permission |
| Scheduled Release Date | Hidden until the release date/time, then published automatically | Automatic, when a **Release Date** is set on the **Advanced** tab (needs the Scheduler cron job) |
| Active and Encoding / Encoding | Published (or not yet) while the Encoder is still processing it | Automatic |
| Encoding Error | Encoding failed; the video is not available | Automatic |
| Downloading / Transferring | The file is being fetched from an external source or moved between servers/storage | Automatic |
| Recording | Currently being recorded from a live stream | Automatic |
| FansOnly | Restricted to subscribers of the [FansSubscriptions plugin](FansSubscriptions-Plugin) | Automatic, when that plugin is enabled |
| Broken Missing files | One or more expected media files are absent; see [Broken/Missing Files](Understanding-the-Broken-Missing-Files-Status) | Automatic |

The status given to new videos is the CustomizeAdvanced option **Default video status**. To review every video before it is public, turn on `makeVideosInactiveAfterEncode` or `makeVideosUnlistedAfterEncode` in **Settings** > **General Settings** > **Encoder**.

### Approve or correct a video

1. Open **Contents** > **Videos** and find the video.
2. Preview it when review is required.
3. Select **Edit** to open the tabbed form; correct **Details** (title, category, description), **Thumbnails** (posters), **SEO** (**Clean Title**), or **Privacy** (status, password, user groups, download/share).
4. Set **Video Status** to **Active** (or use the toolbar's **Status** button for several checked videos) only after the content and files are ready.
5. Select **Save changes**, then test its direct URL as a normal viewer.

### A video is not visible

Review, in this order:

1. Encoding/job status
2. Video status and broken/missing-files indicator
3. Release date/time and the time zone setting
4. User-group or login restrictions (**Privacy** tab)
5. Category restrictions
6. Video password (**Privacy** tab) or paid-access plugins such as [FansSubscriptions](FansSubscriptions-Plugin) or [PayPerView](PayPerView-Plugin)
7. Whether the viewer is testing a direct link or only the home page

See [Video Statuses](Video-Statuses) and [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup).

### Editing and deleting

Metadata edits do not re-encode media. Deletion removes the video and may remove its files permanently, including from external storage. Use **Inactive** when temporary removal is enough, and back up important media before destructive actions.

### Broken/missing files

Do not change the status just to hide the warning. Confirm which expected file is absent and whether storage, encoding, migration, or manual deletion caused it. See [Broken/Missing Files](Understanding-the-Broken-Missing-Files-Status).

## Manage plugins

Open **Miscellaneous** > **Plugins** to manage every plugin. Plugins add features and may add database tables, scheduled jobs, external services, or permissions.

To find a plugin, type part of its name or description in the search box, or narrow the list with **All**, **Enabled**, **Disabled** or **Deprecated**. Open **Categories** for additional filters (selecting several categories shows plugins that have all of them). **Needs attention** appears when a plugin has a pending update, missing database tables, or a required plugin turned off. **Clear filters** shows everything again. Use **Group by** to organize the list by status, category or Free / Premium, or choose **No groups**. Deprecated plugins are always last.

Green **On** switches identify enabled plugins; gray **Off** switches and shaded rows identify disabled ones. Deprecated plugins have a red-tinted row, side stripe and warning, even if still enabled. Avoid them for new setups. Select **Plugin guide** for the installation guide or **Help** for the screen tour.

Some plugins are always on and show a locked switch: CustomizeUser, CustomizeAdvanced, Layout, PlayerSkins, Permissions, Scheduler, and UserNotifications. You still configure them with **Edit parameters**.

### Safe plugin workflow

1. Read the plugin page and prerequisites in the [Plugin Documentation Index](Plugin-Documentation-Index).
2. Back up before installing, updating, or resetting a plugin that stores data.
3. Install the plugin files (free plugins are already included; paid ones are uploaded with **Upload a Plugin**).
4. If a red **Install tables** button appears under the plugin name, select it.
5. Turn on the plugin's switch.
6. Select **Edit parameters**, set the required values, and select **Save changes**.
7. Test with an ordinary user.
8. Check the log if something fails.

Do not enable every plugin. If a feature fails, check what it requires before resetting it. Reset erases the plugin's saved settings.

See [Install a Plugin](How-To-Install-a-new-Plugin) and [Reset a Plugin](How-to-Reset-an-AVideo-Plugin).

### Plugin actions at a glance

| Action | Where | Important detail |
| --- | --- | --- |
| Install files | **Upload a Plugin** (ZIP) or copy the folder to `plugin/` on the server | A paid plugin is a ZIP from the [AVideo plugin marketplace](https://streamphp.com/marketplace/) |
| Install tables | Red **Install tables** button under the plugin name | Shown only when the plugin needs database tables that do not exist yet |
| Enable/disable | Switch in the **Status** column | Disabling keeps its settings and data |
| Configure | **Edit parameters** > **Save changes** | The top of the window shows whether the plugin is on, its version and its description with a **Help** link when the plugin has one. Each option shows its name, its key in grey (the name used in the **Code** tab) and, when the plugin provides one, an explanation. Some options appear only after you check **Show Advanced Options**. Type in the **Search** box to find an option by name, key or description; changed options are marked **Changed** until you save |
| Update | **Update** button under the plugin name, or **Update All Plugins** at the top (shown only when a plugin needs it) | Runs the plugin's database update after newer files were installed; it does not download files |
| Requirements | **Requires** / **Optional** under the plugin name | A red **Requires** means another plugin must be enabled first |
| Reset | **Edit parameters** > **Code** tab | Erases saved settings; back up first |

### Useful plugin combinations

| Goal | Plugins/services to consider | Business advantage |
| --- | --- | --- |
| Faster delivery to a large audience | [CDN](CDN-Plugin) | Adds edge delivery so one origin server does not handle every media request |
| More video space | [CDN Storage](CDN-Storage) | Adds managed remote storage and optional regional replication |
| Live events | [Live](Live-Plugin), [Restream](Restream), and [Record Live Stream](Record-Live-Stream) | Broadcast, send the live to other platforms, and keep the recording |
| Recorded videos shown as a live channel | [Rebroadcaster](Rebroadcaster-Plugin) (paid add-on) | Schedules recorded videos to play like a live stream |
| Branded design | [Customize](Customize-Plugin), [CustomizeAdvanced](CustomizeAdvanced-Plugin), and [Layout](Layout-Plugin) | Makes the service look like your own product |
| Notifications | [Notifications](Notifications-Plugin), [User Notifications](UserNotifications-Plugin), and [Notification Integrations](Notification-Integration-Plugins) | Brings viewers back when new content or events are available |
| Monetization | See [How to Make Money](How-To-Make-Money-on-AVideo-Platform) | Combines advertising, subscriptions, pay-per-view, promotion, and payment options |

## Encoder administration

The Encoder is a separate application, even when both run on one server. Its address is set in **Settings** > **Site Settings** > **Advanced Configuration** > **Encoder URL**. A new installation uses an Encoder installed in the `Encoder` folder of AVideo when one exists; otherwise it uses the public encoder `https://encoder1.wwbn.net/`.

For a healthy workflow:

- The Encoder can reach the public AVideo URL over HTTPS.
- Both systems have free disk space.
- FFmpeg and required tools are installed on the Encoder server.
- The selected resolutions and formats are the ones you need.
- Server time is reasonably synchronized.

When an upload fails, decide whether it failed in the browser upload, the Encoder queue, FFmpeg processing, or the transfer back to AVideo. Each stage has its own log.

See [About Video Upload](About-Video-Upload) and [Encoder Connection Error](Encoder-Error-We-could-not-found-your-streamer-site!).

Video owners are e-mailed automatically when their video fails or gets stuck, and administrators are warned about problems that affect every video. See [Encoder alerts](Encoder-Problem-Alerts) for who receives each alert and how to open the Encoder's **Monitor** tab.

### Test the complete upload path

1. Sign in as a normal user with upload permission.
2. Open the upload menu (video camera icon) and select **Encode video and audio**. The Encoder opens in a new window.
3. Upload a short video on the **From File** tab and confirm it appears in the Encoder queue.
4. Wait for the job to finish and return to AVideo.
5. Confirm that a thumbnail appears and the video plays while signed out if it is public.

| Where it stops | Most likely area to inspect |
| --- | --- |
| Browser never finishes sending the file | Browser network, upload limit, proxy, or PHP request size/time |
| Job never enters the queue | AVideo-to-Encoder URL, HTTPS/DNS, or firewall |
| Job enters the queue but fails | Encoder log, FFmpeg, source file, free disk, or selected resolutions |
| Encoding finishes but AVideo receives nothing | Encoder-to-AVideo HTTPS, permissions, or storage destination |
| Video returns but does not play | Generated files, web server, storage, CDN, or browser request error |

## Live-stream administration

Open **Contents** > **Live Stuff** to change the settings of the Live, Chat, Live Users, and Live Links plugins. Less common options are hidden: press **More options** at the end of a panel to show them (other settings panels with hidden options have the same button). Enabling the [Live plugin](Live-Plugin) does not install or configure the live server (NGINX with RTMP); that is a separate server task, see [Set up my own Stream Server](Set-up-my-own-Stream-Server). Protect stream keys, watch the free space of the HLS folder on the live server, and test with a normal viewer over HTTPS.

To send a live stream to other platforms at the same time, see [Restream](Restream). To keep the broadcast as a video afterward, see [Record Live Stream](Record-Live-Stream).

For incidents, distinguish:

- Broadcaster cannot connect
- Server receives the stream but creates no output
- AVideo does not show the live event
- Player cannot request the HLS playlist/segments
- Playback works locally but not through firewall/CDN/HTTPS

See [Live Plugin](Live-Plugin) and [Live Troubleshooting](What-to-do-if-your-live-does-not-play).

## Email and scheduled tasks

Password resets, e-mail verification, and many notifications need working e-mail. Enter the SMTP settings in **Settings** > **Site Settings** > **Advanced Configuration** > **Email Configuration**, save, then use **Test Email** and confirm the message reaches a real inbox. See [Email Setup](Setting-up-AVideo-Platform-to-send-emails) and [Notification Guide](Email-&-Push-Notification-Guide).

The [Scheduler Plugin](Scheduler-Plugin) is always on, but it works only when the server runs `plugin/Scheduler/run.php` every minute. It releases videos that have a **Release Date**, sends scheduled e-mails, rotates the log file every day, and runs the periodic tasks of other plugins. While the cron job is missing, the Scheduler row in the plugin list says **To use the Scheduler Plugin, you MUST add it on your crontab**.

**Advanced (server access needed).** Open a terminal on the server (SSH) and paste the command below. Replace `/var/www/html/AVideo` if AVideo is installed in another folder.

```bash
( sudo crontab -u www-data -l 2>/dev/null | grep -v 'plugin/Scheduler/run.php'; echo "* * * * * php /var/www/html/AVideo/plugin/Scheduler/run.php" ) | sudo crontab -u www-data -
```

It adds the job to the crontab of the web server user (`www-data`) and replaces any older Scheduler line. To check it, run `sudo crontab -u www-data -l`; the line must be listed. In the plugin list, the Scheduler's **Run now** button runs it once so you can see its output.

## Cache and design changes

When a setting appears unchanged:

1. Save and confirm there was no error.
2. Select **Clear Cache Directory** (Main Menu > **Admin Menu**, or **Site Settings** > **Advanced Configuration**).
3. Reload without browser cache.
4. Test in a private window.
5. Check whether a theme or custom CSS/JavaScript overrides it.

Avoid manually deleting folders on the server. Use **Clear Cache Directory** unless a troubleshooting guide names an exact cache path.

### Change the visible site identity

| Change | Where to start | Check after saving |
| --- | --- | --- |
| Website title, description, logo, favicon, language | **Settings** > **Site Settings** | Browser title, header, emails, and mobile view |
| Footer, About page, meta description | **Settings** > **Remove Branding** (paid [Customize](Customize-Plugin) plugin) | Signed-out pages and small screens |
| Home-page style | **Design** > **First Page Style** | Signed-out home page and mobile layout |
| Player appearance | **Design** > **Player Skin** | Player controls on desktop and mobile |
| Overall theme | **Design** > **Themes** | Login page, player page, menus |
| Color palette | **Design** > **Colors** (paid [Customize](Customize-Plugin) plugin) | Contrast/accessibility across pages |
| Custom CSS/JavaScript | See [Add Custom CSS or JavaScript](Add-Custom-CSS-or-JavaScript) | Login page, player page, menus |
| Home-page sections | [Gallery](Gallery-Plugin) or [Layout](Layout-Plugin) plugin options | Signed-out home page and mobile layout |
| Netflix-style presentation | [Netflix Clone Page](Configure-a-Netflix-Clone-Page) | Categories, images, and navigation on television/mobile screens |

**Remove Branding** asks for a 250x70 logo; use an image of that shape so it is not stretched.

## Updates

Back up the database and files first. Then:

1. **Advanced (server access needed):** run `git pull` in the AVideo folder and in the Encoder folder. If tracked local changes block the pull, follow the reset procedure in the update guide.
2. In AVideo, open the Main Menu > **Admin Menu** > **Update version** and select **Update Now** for every pending database update.
3. Open **Miscellaneous** > **Plugins** and select **Update All Plugins** (or the **Update** button under each plugin that shows **run the update**).
4. Test sign-in, upload, playback, and live.

See [Update AVideo Safely](How-to-Update-your-AVideo-Platform) for the commands and complete sequence.

## Backups

A complete recovery plan includes the database, `videos/configuration.php`, media wherever it is stored, paid plugins, and the Encoder and live-server configuration. Copy backups off the live server and test restoration.

See [Back Up and Restore AVideo](How-to-make-a-backup).

## Diagnose problems

Capture:

- Exact action and time
- Affected user/video/plugin
- Expected and actual result
- Browser console/network error for front-end failures
- AVideo, web server, Encoder, live-server, or Scheduler log lines from that time

Sanitize all logs. Remove passwords, database credentials, API keys, payment secrets, cookies, authorization headers, stream keys, and personal data.

See [How to Find Errors](How-to-find-errors-on-AVideo-Platform).

### Common paths in a standard installation

| Item | Common example | Important note |
| --- | --- | --- |
| AVideo log | `/var/www/html/AVideo/videos/avideo.log` | Also visible in the browser: Main Menu > **Admin Menu** > **Log file**. Older days are kept as `avideo.YYYY-MM-DD.log` |
| AVideo configuration | `/var/www/html/AVideo/videos/configuration.php` | Contains secrets; never share it |
| Encoder address | `https://your-domain.com/Encoder/` | Use the exact address saved in **Encoder URL** |
| Encoder log | `/var/www/html/AVideo/Encoder/videos/avideo.log` | Separate from the AVideo log even on the same server |
| Web server error log | `/var/log/apache2/error.log` | Ubuntu with Apache |

In Docker installations the logs are written to the container output instead of these files. Paths in hosting panels or custom installations can differ.

## Quick reference

| Task | Where to start |
| --- | --- |
| Open the administration area | Main Menu > **Admin Menu** > **Admin Panel** |
| Add or edit a user | **Contents** > **Users** |
| Create/edit a user group | **Contents** > **Users Groups** |
| Approve or edit a video | **Contents** > **Videos** |
| Install or enable a plugin | **Miscellaneous** > **Plugins** |
| Change title, logo, language | **Settings** > **Site Settings** |
| Change home page, player, theme | **Design** |
| Clear application cache | Main Menu > **Admin Menu** > **Clear Cache Directory** |
| Send a test email | **Settings** > **Site Settings** > **Advanced Configuration** > **Test Email** |
| Read the log | Main Menu > **Admin Menu** > **Log file** |
| Check server requirements | **Health Check** |
| Check an upload | **Contents** > **Videos** plus the Encoder queue and log |
| Check a live event | **Contents** > **Live Stuff**, the live server, then viewer playback |
| Apply database updates | Main Menu > **Admin Menu** > **Update version** |
| Create a recoverable backup | **Contents** > **Backup**, see [Back Up and Restore](How-to-make-a-backup) |

## Common administration questions

### Why does a saved setting appear unchanged?

Confirm that saving produced no error, select **Clear Cache Directory**, reload without browser cache, and check whether the active theme or custom CSS/JavaScript overrides the setting.

### Why is a menu or button missing?

Menu items depend on full-admin status, delegated permissions, enabled plugins, theme, and screen size. Compare the same page with a full administrator account before changing files.

### Should I enable every available plugin?

No. Enable the features your service needs. Each active plugin can add settings, dependencies, scheduled work, and update responsibilities.

### Can I delete cache files, users, videos, or plugin tables to fix a problem?

Do not use deletion as the first test. Identify the exact failure, make a backup, and use the application's clear, deactivate, or reset action only when its documentation calls for it.

### Why do password resets or notifications fail even though the site works?

Web playback and outgoing email are separate systems. Use **Test Email**, verify the SMTP credentials and sender address, then read the mail error in the log without exposing the password.

### What information should I ask a user to send?

Ask for the page URL, content ID/title, exact time, browser/device, exact visible message, and a screenshot with private information hidden. Never ask for passwords, cookies, stream keys, API keys, payment details, or database credentials.

## Related guides

| Task or symptom | Guide |
| --- | --- |
| Server size | [Hardware requirements](AVideo-Platform-Hardware-Requirements) |
| New server installation | [Ubuntu 24.x installation](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) or [Docker](Running-AVideo-with-Docker) |
| All plugin guides | [Plugin Documentation Index](Plugin-Documentation-Index) |
| Advanced site options | [CustomizeAdvanced](CustomizeAdvanced-Plugin) |
| Faster pages | [Speed up your page](Speed-up-your-page) and [Cache Plugin](Cache-Plugin) |
| LDAP/Active Directory login | [Configure LDAP](Configure-LDAP-Plugin) |
| Redirect every page to HTTPS | [Redirect HTTP to HTTPS](Redirect-http-to-https) |
| Live output resolutions | [Configure NGINX Stream Resolutions](Configure-NGINX-Stream-Resolutions) |
| Database errors | [MySQL Troubleshooting](Mysql-Troubleshooting) and [QUERY Packet Error](Error-while-sending-QUERY-packet-cpanel) |
| Rewrite/404 errors | [URL Rewrite Is Not Set](Message-when-rewrite-is-not-set) |
| A button fails silently | [Check the AJAX Response](Check-Ajax-answer) |

## Routine checklist

### Daily or automated

- Monitor site availability, HTTPS, disk space, encoding failures, and live/storage health.
- Confirm the Scheduler cron job runs.

### Weekly

- Review failed uploads, broken media, suspicious login activity, and backup completion.
- Test a public video and the most important user actions.

### Before every update or major plugin/storage change

- Create a backup and copy it off the server.
- Record versions and current settings.
- Plan rollback and a maintenance window.

For quick answers, use the [Frequently Asked Questions](Frequently-Asked-Questions).
