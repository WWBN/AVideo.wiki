# AVideo Quick Start Guide

Use this guide after AVideo has been installed and you can open the site in a browser. It covers the first configuration and first upload. It does not cover Linux installation; for a new server, use the [Ubuntu 24.x installation guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

Menu names can vary slightly by theme, screen size, and enabled plugins.

## What you need

- The URL of your AVideo site
- The administrator username and password created during installation
- A short test video you are allowed to publish
- Access to the email account you want the site to use, if you plan to send password resets or notifications

If you do not know the administrator credentials, do not assume the username is `admin`. Use [Password Recovery](Reset-a-Password) or contact the person who installed the site.

## Your first successful setup

| Goal | What success looks like |
| --- | --- |
| Brand the site | Your name and logo appear on the public home page |
| Publish a video | A short test video finishes processing and plays |
| Help users return | A real password-recovery email reaches an inbox |
| Protect the service | HTTPS, permissions, and an off-server backup are ready |
| Prepare for growth | You have reviewed [CDN and storage choices](Storage-Options) |

## A 10-minute first pass

After AVideo is installed, a basic first setup can often be completed in about ten minutes. Email-provider approval, DNS, large uploads, and server troubleshooting can take longer.

| First task | Planning time |
| --- | ---: |
| Sign in as administrator | 1 minute |
| Add the site name and identity | 2 minutes |
| Enter the email settings | 2 minutes |
| Enable the first essential plugins | 2 minutes |
| Start a short test upload | 3 minutes |

## 1. Sign in and confirm administrator access

1. Open your AVideo site.
2. Select **Sign In** or **Login**.
3. Enter the credentials created during installation.
4. Open the user menu and look for **Admin**, **Administration**, or a gear icon.

If the administration option is missing, the account is not an administrator. Signing in successfully does not automatically grant administration access.

## 2. Set the site identity

In the administration area, open the site configuration page and review:

- Website title
- Site URL
- Logo and favicon
- Language and time zone
- Contact or support information

Save a small change and reload the public home page to confirm it took effect. If it does not appear, clear the AVideo cache before changing the setting again.

For design changes, start with [Site Design and Templates](Site-Design-and-Templates). Avoid adding custom CSS or JavaScript until the normal settings have been tested.

## 3. Decide how videos will be uploaded

AVideo offers more than one upload path:

- **Encode video and audio:** recommended for files from phones, cameras, and editing software. The Encoder converts the file for browser compatibility.
- **Direct upload:** appropriate only when the file is already in a compatible format and you understand which thumbnails and resolutions must exist.
- **Import from a URL or supported service:** depends on the Encoder and tools such as `yt-dlp`.

If you are unsure, use **Encode video and audio**. See [About Video Upload](About-Video-Upload) before enabling uploads for other users.

## 4. Upload a short test video

1. Open the camera/upload menu.
2. Choose **Encode video and audio**.
3. Select a short test file.
4. Enter a clear title and choose a category.
5. Keep the video private or unlisted if it is only a test.
6. Start the upload and leave the page open until the upload finishes.
7. Wait for the Encoder queue to complete.

Encoding time cannot be predicted from video duration alone. Resolution, codec, server CPU, queue size, and selected output formats all affect it. A long wait does not necessarily mean the process failed.

### If the upload does not complete

Check these in order:

1. Does the browser show an upload error, or is the job waiting in the Encoder queue?
2. Can the Encoder open the AVideo site URL?
3. Does the server allow files as large as the selected video?
4. Is there enough free disk space on both the AVideo and Encoder servers?
5. Does a very small test video work?

Continue with [About Video Upload](About-Video-Upload) or [the Encoder connection troubleshooting guide](Encoder-Error-We-could-not-found-your-streamer-site!).

## 5. Test playback before inviting users

Open the completed video in:

- A private/incognito browser window
- A phone, if available
- A second network, if the site is public

Confirm that the poster image appears, playback starts, seeking works, and audio is present. Testing while signed in as administrator can hide permission problems that ordinary viewers will experience.

If playback fails, use [What to Do if a Video Does Not Play](What-to-do-if-your-video-does-not-play).

## 6. Configure email

Email is needed for password recovery and many notifications. Follow [Set Up Email Sending](Setting-up-AVideo-Platform-to-send-emails) and send a test message.

Do not use a normal mailbox password when the provider requires an app password. A successful “save” only stores the settings; it does not prove the mail server accepted a message.

## 7. Review access and security

Before opening the site to users:

- Confirm the site uses HTTPS.
- Change any temporary installation passwords.
- Decide who may upload, live stream, or administer the site.
- Test a private video with an ordinary user account.
- Create a backup and confirm where it is stored.
- Enable only the plugins you actually need.

Useful pages: [Users and Permissions](Users-Permissions), [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup), [Backups](How-to-make-a-backup), and [Security](AVideo-Platform-Security-Releases).

## 8. Add optional features one at a time

Plugins are not all required. Enable one feature, configure it, and test it before enabling another. This makes troubleshooting much easier.

### Open the Plugin Manager

1. Sign in as administrator.
2. Open **Admin → Plugins** or the plugin entry shown by your layout.
3. Search for the exact technical plugin name.
4. Read its requirements before selecting **Enable**.
5. Open **Edit parameters/Settings**, save the required values, and test with a normal user.

For ZIP download, upload, folder structure, permissions, and update behavior, see [Install a New Plugin](How-To-Install-a-new-Plugin).

### Common foundation plugins

| Plugin | Why a new administrator may use it | First test |
| --- | --- | --- |
| Gallery | Controls common home/category video listings in installations that use it | Confirm public, unlisted, and restricted videos appear only where intended |
| [Customize](Customize-Plugin) | Changes About/footer/site description content | Change one sentence and check the signed-out site |
| [CustomizeAdvanced](CustomizeAdvanced-Plugin) | Provides many site-wide switches | Record the old value and change only one option at a time |
| Cache | Improves repeated page/data work in supported setups | Confirm pages update after using the plugin's supported clear-cache action |
| [Layout](Layout-Plugin) | Adjusts menus and presentation in supported themes | Check desktop, phone, signed-in, and signed-out views |

“Essential” depends on your service. Do not enable Gallery, Cache, or another plugin only because an old tutorial listed it; confirm the active theme/version uses it.

### Add business features after the foundation works

| Business goal | Recommended starting products |
| --- | --- |
| Faster delivery beyond one origin server | [AVideo CDN](CDN-Plugin) |
| A library that should not depend on one disk | [CDN Storage](CDN-Storage) for managed remote storage |
| Paid members or individual purchases | [Subscription](Subscription-Plugin), [PayPerView](PayPerView-Plugin), and supported wallet/payment plugins |
| Advertising | [Advertising overview](AVideo-Platform-Advertising), [AD Server](AD_Server-Plugin), and [AD Overlay](AD_Overlay-Plugin) |
| Live and reusable event content | [Live](Live-Plugin), [Rebroadcaster](Rebroadcaster-Plugin), and [Record Live Stream](Record-Live-Stream) |
| Branded mobile access | [Mobile Manager](MobileManager-Plugin) and [Mobile app](MobileYPT-Plugin) |
| E-mail, push, and in-site engagement | [Notifications](Notifications-Plugin), [User Notifications](UserNotifications-Plugin), and [Notification Integrations](Notification-Integration-Plugins) |

Common next steps:

- [Customize the home page](Homepage-Layout-Options)
- [Enable live streaming](How-to-make-a-live-stream)
- [Embed videos on another website](Video-Embed-URL-for-AVideo)
- [Configure monetization](How-To-Make-Money-on-AVideo-Platform)
- [Choose storage](Storage-Options)

| If your next goal is... | Start with... | Advantage |
| --- | --- | --- |
| Add your brand and layout | [Customize](Customize-Plugin), [CustomizeAdvanced](CustomizeAdvanced-Plugin), and [Layout](Layout-Plugin) | Gives viewers a consistent, professional experience |
| Reach more viewers | [CDN](CDN-Plugin) | Edge delivery without making one web server deliver every repeated media request |
| Keep a growing video library | [CDN Storage](CDN-Storage) | Managed remote capacity without repeatedly moving to larger local disks |
| Broadcast events | [Live](Live-Plugin), [Rebroadcaster](Rebroadcaster-Plugin), and [Record Live Stream](Record-Live-Stream) | Turns live events into both real-time and reusable content |
| Bring viewers back | [Notifications](Notifications-Plugin) and [User Notifications](UserNotifications-Plugin) | Alerts users about content and activity supported by your setup |
| Earn revenue | [Monetization options](How-To-Make-Money-on-AVideo-Platform) | Adds advertising, subscriptions, pay-per-view, promotion, and payment choices |

## Before you consider setup complete

- An administrator and an ordinary user can sign in.
- Password-recovery email reaches the inbox.
- A test upload finishes encoding.
- The test video plays for a signed-out viewer according to its privacy setting.
- HTTPS works without browser warnings.
- A current backup exists outside the live AVideo directory.

## Common first-day questions

**Why do I not see the Admin menu?** The signed-in account is not a full administrator or does not have the required delegated permission.

**Why do I not see the Upload button?** Check the account's upload permission, e-mail-verification requirement, user group, and upload-related plugin settings.

**Why is the home page empty after my upload?** The video may still be encoding, inactive, scheduled for later, restricted, or excluded by the current home-page/category layout. Test the direct video page first.

**Can I use AVideo without the Encoder?** You can use embeds and prepared direct-upload formats where enabled, but the Encoder is the recommended path for consistent browser compatibility, thumbnails, and multiple qualities.

**Should I install every plugin now?** No. Begin with the business features you need, verify each one, and then add the next. This keeps settings and troubleshooting understandable.

**How do I know the site is ready for real users?** Complete the checklist above with an ordinary account and a signed-out browser, not only as the administrator.

For quick answers, continue with the [Frequently Asked Questions](Frequently-Asked-Questions).
