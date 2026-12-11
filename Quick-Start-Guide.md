# AVideo Quick Start Guide

## First steps

| I want to... | Do this | Details |
| --- | --- | --- |
| Sign in as administrator | Open your site and click **Login** (or open `https://your-site/user`). Username `admin` and the password chosen at installation; on a hosted site, use the ones your hosting provider gave you. | [Step 1](#1-sign-in-and-open-the-admin-panel) |
| Open the admin area | Click ☰ (top left) → **Admin Menu** → **Admin Panel**. No **Admin Menu**? The account is not an administrator. | [Admin Manual](Admin-Manual#access-the-administration-area) |
| Upload a video | Click the video-camera icon at the top → **Encode video and audio**, choose the file and keep the window open until the upload ends. | [Step 7](#7-upload-a-short-test-video), [Visual upload guide](Upload-Visual-Guide) |
| Go live | Click **LIVE** in the top bar and copy the server URL and key into OBS. Needs the Live plugin and a live server. | [Start a live stream](How-to-make-a-live-stream) |
| Charge for videos | Choose rentals, memberships or subscriptions. | [Access and payment guide](Video-Access-and-Payment-Guide) |
| Send e-mails (password recovery) | ☰ → **Site Configurations** → **Advanced Configuration** → **Email Configuration**. | [Step 3](#3-configure-e-mail) |
| Recover the admin password | Click **I forgot my password** on the login page, or reset it on the server. | [Reset a Password](Reset-a-Password) |

The rest of this page is the full first-day setup. For a new server, first follow the [Ubuntu 24.x installation guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform), then the [Installation Setup Page](Installation-Setup-Page). Some labels can be renamed by the site, and some menus appear only when a plugin is enabled.

## Watch: build your video business

Follow a real AVideo site walkthrough: watch the pointer open menus, click tabs, type a title and description, upload a poster, and review the resulting video. The same demonstration explores membership plans, individual rentals, live controls and VAST/VMAP advertising. The site stays on screen throughout; there are no presentation slides or promotional title cards.


https://github.com/user-attachments/assets/ffa3e747-eeb5-4e66-95e2-4277594e1455


[Open or download the video](images/quickstart/avideo-quick-start.mp4) · [English captions](images/quickstart/avideo-quick-start.en.vtt) · [Read the transcript](images/quickstart/avideo-quick-start-transcript.txt)

| Position | What you will see | Continue with |
| --- | --- | --- |
| 0:00 | Choose an upload method | [Visual upload guide](Upload-Visual-Guide) |
| 0:23 | Edit the video and viewing access | [Video information and privacy](User-manual#fill-in-the-video-information) |
| 0:49 | Add the preview image | [Add a poster](Upload-Visual-Guide#add-a-clear-poster) |
| 1:07 | Check playback | [Playback help](What-to-do-if-your-video-does-not-play) |
| 1:24 | Explore a membership plan | [Subscriptions](Subscription-Plugin) |
| 1:51 | Explore individual rentals | [Access and payment guide](Video-Access-and-Payment-Guide) |
| 2:15 | Prepare a live broadcast | [Start a live stream](How-to-make-a-live-stream) |
| 2:43 | Prepare an advertising campaign | [AD Server](AD_Server-Plugin) |
| 3:10 | Find VAST and VMAP integration | [VAST/VMAP integration](GoogleAds_IMA---Videos-Ads-on-your-page) |
| 3:37 | Return to your first video | [Your first successful setup](#your-first-successful-setup) |

The English presenter uses the synthetic **OpenAI Cedar** voice. Captured in the real local AVideo site, with chapter cuts and original Academy material. File selection happens through the browser's file-input control; sign-in and credentials are excluded or redacted. The lesson upload, information save, poster upload and playback are completed operations. Existing subscription/rental plans are reviewed without making a purchase. Live and ad campaign forms are unsaved previews; no broadcast or ad campaign is started. Some features require paid plugins, a live server, payment providers or other services. Ad delivery and business results depend on your setup and providers.

## What you need

- The address of your AVideo site
- The administrator password chosen during installation (the username of the first administrator is `admin`)
- A short test video you are allowed to publish
- The SMTP details of the e-mail account the site will send from (server, port, user, password)
- For the advanced steps: SSH access to the server

If you forgot the administrator password, see [Reset a Password](Reset-a-Password).

## Your first successful setup

| Goal | What success looks like |
| --- | --- |
| Brand the site | Your name and logo appear on the public home page |
| Publish a video | A short test video finishes processing and plays |
| Help users return | A real password-recovery email reaches an inbox |
| Keep the site running | The Scheduler cron job is installed |
| Protect the service | HTTPS works and an off-server backup exists |
| Prepare for growth | You have reviewed [CDN and storage choices](Storage-Options) |

## 1. Sign in and open the Admin Panel

1. Open your AVideo site and select **Login**.
2. Sign in as `admin` with the password chosen during installation.
3. Open the **Main Menu** (the ☰ button at the top left).
4. In the **Admin Menu** section, select **Admin Panel**.

If there is no **Admin Menu** section, the account is not an administrator. See [Access the administration area](Admin-Manual#access-the-administration-area).

## 2. Set the site identity

1. In the Admin Panel, open **Settings** > **Site Settings**.
2. On the **Regular Configuration** tab, set **Web site title**, **Your Logo**, **Favicon**, **Language**, and the contact **E-mail**.
3. Select **Save**, then reload the public home page.

If the change does not appear, select **Clear Cache Directory** (Main Menu > **Admin Menu**) and reload. Favicon or logo error when saving: see [Design FAQ](Design-Frequently-Asked-Questions#18-why-does-saving-the-favicon-show-an-error).

Other identity settings:

- **Time zone:** **Miscellaneous** > **Plugins**, find **CustomizeAdvanced**, select **Edit parameters**, set `timeZone`, and select **Save changes**.
- **Site address (URL):** chosen during installation. To change it, see [Change the URL of your installation](Change-the-URL-of-your-installation).
- **Home page style:** **Design** > **First Page Style**. For more design options, see [Site Design and Templates](Site-Design-and-Templates).

## 3. Configure e-mail

E-mail is needed for password recovery, e-mail verification, and many notifications.

1. Open **Settings** > **Site Settings** > **Advanced Configuration**.
2. In **Email Configuration**, turn on **Enable SMTP** and fill in the SMTP settings from your e-mail provider.
3. Select **Save**, then select **Test Email**.
4. Confirm the test message arrives (check the spam folder too).

Many providers require an "app password" instead of the normal mailbox password. See [Set Up Email Sending](Setting-up-AVideo-Platform-to-send-emails).

## 4. Install the Scheduler cron job (advanced, server access needed)

The [Scheduler plugin](Scheduler-Plugin) releases videos at their scheduled date, sends scheduled e-mails, rotates the log file, and runs the periodic tasks of other plugins. It works only if the server runs it every minute.

Open a terminal on the server (SSH) and paste this command. Replace `/var/www/html/AVideo` if AVideo is installed in another folder.

```bash
( sudo crontab -u www-data -l 2>/dev/null | grep -v 'plugin/Scheduler/run.php'; echo "* * * * * php /var/www/html/AVideo/plugin/Scheduler/run.php" ) | sudo crontab -u www-data -
```

To check it, run `sudo crontab -u www-data -l`; the Scheduler line must be listed. In **Miscellaneous** > **Plugins**, the Scheduler row no longer says **you MUST add it on your crontab**.

## 5. Check the server with Health Check

Open **Health Check** in the Admin Panel. It checks the PHP version and upload limits, PHP extensions, Apache modules, HTTPS, and programs such as ffmpeg, exiftool, and yt-dlp. Fix every item it marks as missing; each one shows a hint or command.

Browsers allow some features only on HTTPS sites, such as using the camera and microphone to go live from the browser and push notifications. See [Why use HTTPS](Why-use-HTTPS).

## 6. Choose how videos will be uploaded

The upload menu (video camera icon at the top) offers:

- **Encode video and audio:** recommended for files from phones, cameras, and editing software. It opens the Encoder, which converts the file and creates the resolutions and thumbnails.
- **Direct upload:** stores the file as it is, without conversion. Accepts MP4, MP3, PDF, images, and ZIP (each type can be turned off). Use it only when the file already plays in browsers.
- **Embed a video link:** plays a video that stays on YouTube, Vimeo, or another site.
- **Direct Import Local Videos:** imports files already copied to the server.

The Encoder address is in **Settings** > **Site Settings** > **Advanced Configuration** > **Encoder URL**. A new installation uses your own Encoder if it was installed in the `Encoder` folder of AVideo; otherwise it uses the public encoder `https://encoder1.wwbn.net/`. For better speed and privacy, use your own: see [Private Encoder](Private-Encoder).

To hide upload options from users, use **Settings** > **General Settings** > **Upload**. See [About Video Upload](About-Video-Upload).

## 7. Upload a short test video

1. Open the upload menu (video camera icon) and select **Encode video and audio**. The Encoder opens in a new window.
2. On the **From File** tab, select a short test file. Keep the window open until the upload finishes.
3. Wait for the job to finish in the Encoder queue.
4. Back in AVideo, open **My videos**, select **Edit** on the new video, and set the title, category (**Details** tab), and status (**Privacy** tab). Use **Unlisted** or **Inactive** while testing.
5. Select **Save changes**.

Encoding time depends on the video resolution, codec, server CPU, number of resolutions, and other jobs in the queue. A long wait does not mean the process failed.

### If the upload does not complete

Check these in order:

1. Does the browser show an upload error, or is the job waiting in the Encoder queue?
2. Can the Encoder open the AVideo site URL?
3. Does the server allow files as large as the selected video? (**Health Check** shows `upload_max_filesize` and `post_max_size`.)
4. Is there enough free disk space on both the AVideo and Encoder servers?
5. Does a very small test video work?

Continue with [About Video Upload](About-Video-Upload) or [the Encoder connection troubleshooting guide](Encoder-Error-We-could-not-found-your-streamer-site!).

## 8. Test playback before inviting users

Open the completed video in:

- A private/incognito browser window
- A phone, if available
- A second network, if the site is public

Confirm that the poster image appears, playback starts, seeking works, and audio is present. Testing while signed in as administrator can hide permission problems that ordinary viewers will experience.

If playback fails, use [What to Do if a Video Does Not Play](What-to-do-if-your-video-does-not-play).

## 9. Review access and security

Before opening the site to users:

- Confirm the site uses HTTPS.
- Decide who may sign up, upload, and live stream: **Settings** > **General Settings** > **Users** and **Settings** > **Site Settings** (**Authenticated users can upload videos**).
- Test a private video with an ordinary user account.
- Create a backup and store a copy away from the server.

Useful pages: [Users and Permissions](Users-Permissions), [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup), [Backups](How-to-make-a-backup), and [Security](AVideo-Platform-Security-Releases).

## 10. Add optional features one at a time

Enable one plugin, configure it, and test it before enabling another. This makes troubleshooting much easier.

1. Open **Miscellaneous** > **Plugins**.
2. Find the plugin by its technical name and read its requirements (**Requires** under the name).
3. If a red **Install tables** button appears, select it.
4. Turn on the switch next to the plugin name.
5. Select **Edit parameters**, set the required values, select **Save changes**, and test with a normal user.

To add a paid plugin ZIP, see [Install a New Plugin](How-To-Install-a-new-Plugin).

Already active after installation: **Gallery** (the home page style) and the plugins that are always on — CustomizeUser, CustomizeAdvanced, Layout, PlayerSkins, Permissions, Scheduler, and UserNotifications. They only need configuration.

| Business goal | Where to start |
| --- | --- |
| Faster delivery beyond one origin server | [AVideo CDN](CDN-Plugin) |
| A library that should not depend on one disk | [CDN Storage](CDN-Storage) for managed remote storage |
| Paid members or individual purchases | [Subscription](Subscription-Plugin), [PayPerView](PayPerView-Plugin), and [Wallet](YPTWallet-Usage) |
| Advertising | [Advertising overview](AVideo-Platform-Advertising), [AD Server](AD_Server-Plugin), and [AD Overlay](AD_Overlay-Plugin) |
| Live streaming | [Live](Live-Plugin), [Restream](Restream), and [Record Live Stream](Record-Live-Stream) |
| Recorded videos shown as a live channel | [Rebroadcaster](Rebroadcaster-Plugin) |
| Branded mobile access | [Mobile Manager](MobileManager-Plugin) and [Mobile app](MobileYPT-Plugin) |
| E-mail, push, and in-site engagement | [Notifications](Notifications-Plugin), [User Notifications](UserNotifications-Plugin), and [Notification Integrations](Notification-Integration-Plugins) |

Common next steps:

- [Customize the home page](Homepage-Layout-Options)
- [Enable live streaming](How-to-make-a-live-stream)
- [Embed videos on another website](Video-Embed-URL-for-AVideo)
- [Configure monetization](How-To-Make-Money-on-AVideo-Platform)
- [Choose storage](Storage-Options)

## Before you consider setup complete

- An administrator and an ordinary user can sign in.
- Password-recovery email reaches the inbox.
- The Scheduler cron job is installed.
- **Health Check** shows no missing items you need.
- A test upload finishes encoding.
- The test video plays for a signed-out viewer according to its status.
- HTTPS works without browser warnings.
- A current backup exists outside the server.

## Common first-day questions

**Why do I not see the Admin Menu?** The signed-in account is not an administrator. Users with limited admin permissions see an **Extra Permissions** section instead. See [No Admin Menu](Users-Permissions#i-am-signed-in-as-admin-but-there-is-no-admin-menu).

**Where do I download a plugin I bought?** In the [Marketplace](Marketplace-Login#download-a-plugin-you-bought), signed in with the account used to buy it.

**Why do I not see the upload menu?** The account cannot upload. Check **Can Upload Videos** on the user, **Authenticated users can upload videos** in **Site Settings**, and whether the site requires a verified e-mail before upload.

**Why is the home page empty after my upload?** The video may still be encoding, inactive, unlisted, scheduled for later, restricted to a user group, or excluded by the home page layout. Open the video's own page first.

**Can I use AVideo without the Encoder?** Yes, with **Direct upload** of files that already play in browsers, or with embedded links. The Encoder is still the recommended way for browser compatibility, thumbnails, and multiple qualities.

**Should I install every plugin now?** No. Begin with the features you need, verify each one, and then add the next.

For quick answers, continue with the [Frequently Asked Questions](Frequently-Asked-Questions).
