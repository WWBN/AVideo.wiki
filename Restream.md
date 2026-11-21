# Restream

Restream sends a live broadcast from your AVideo site to other platforms (YouTube, Facebook, Twitch, LinkedIn, another AVideo site or any RTMP/RTMPS address) at the same time. It is part of the free [Live plugin](Live-Plugin).

## Before you start

- Ordinary live streaming already works: [Live plugin](Live-Plugin).
- FFmpeg is installed on the server that runs the restreamer (by default, the AVideo server). The Ubuntu `ffmpeg` package supports RTMPS, which Facebook and YouTube use. You do not need to compile FFmpeg.
- **Advanced (server access needed):** the restreamer writes its logs to `/var/www/tmp`. On the AVideo server, create it once:

  ```bash
  sudo mkdir -p /var/www/tmp
  sudo chown www-data:www-data /var/www/tmp
  ```

## Who can restream

In **Admin Panel → Plugins**, **Live** row, **Edit parameters**:

| Setting | What it does |
| --- | --- |
| **Disable Restream** | Turns restreaming off for everyone. |
| **Who can Restream** | **All Users** (who can stream) or **Selected user groups**. With selected groups, give the permission **Can Restream** to a user group (requires the [Permissions plugin](Permissions-Plugin)). |
| **Restream Output Resolution** | 480p, 720p (default) or 1080p, re-encoded with settings for each platform. **Passthrough** sends the original stream without re-encoding (saves CPU, but the source must already meet every platform's rules). |

Admins always see the **Restream** tab.

## Add a destination

1. Click the **LIVE** button in the top menu to open your live page.
2. Open the **Restream** tab.
3. Either click **Facebook**, **YouTube** or **Twitch** (a window from the restream.ypt.me service opens, you connect your account there and the form is filled for you), or fill in the form by hand:
   - **Name**: any name, for example "My YouTube".
   - **Stream Url**: the server address given by the platform (for example `rtmps://...`).
   - **Stream Key**: the key given by the platform.
   - **Status**: **Active**.
4. Click **Save**. The destination appears in the table below.
5. Click **Test** to check the restreamer.

![Restream panel](https://user-images.githubusercontent.com/18009293/92393101-b60a3f00-f0f5-11ea-85c0-0df0aee3e725.png)

Treat stream keys as passwords.

## How it works

- Restreaming starts automatically when you start your live. Every **Active** destination receives the stream.
- If a destination disconnects while you are still live, the **Restream Watchdog** restarts it (option **Enable Restream Watchdog**, on by default; it tries 3 times in 15 minutes by default).
- A YouTube destination connected with the **YouTube** button gets a new YouTube video each time a live starts. If it reconnects during the same live, it continues the same YouTube video while YouTube still shows it as live. YouTube ends that video shortly after the stream stops, so a longer interruption starts a new video. If you run the restreamer on another server, update its AVideo copy too.
- A temporary error checking YouTube does not deliberately create a different video: recovery retries instead. Updated components also check a reused video's status shortly after the restream starts; if YouTube ended it during startup, recovery requests a new video. Check playback on YouTube after a long interruption. Clicking **Stop** and then **Start** manually requests a new video.
- The **Active Lives** button on the Restream tab shows the running restreams.
- Admins see all restreams and their logs in **Admin Panel → Plugins**, **Live** row, **Edit Live Servers**, tabs **Live Restreams** and **Live Restreams Logs**.

For ordinary users, the Active Lives start/stop, status and log actions require both their own destination and a live belonging to them or to an affiliate whose live history names their account as the company. Owning a destination does not grant control of another user's live. Administrator controls and automatic restream recovery have separate access rules.

## Run the restreamer on another server (advanced)

By default, AVideo calls `plugin/Live/standAloneFiles/restreamer.json.php` on its own server (option **Restreamer URL**, under **Show Advanced Options**). To move the FFmpeg work to another server:

1. On the other server, install a web server with PHP, FFmpeg and a copy of AVideo (`git clone https://github.com/WWBN/AVideo.git`). The restreamer uses files from the AVideo code, so copying only `restreamer.json.php` does not work.
2. If that copy has no `videos/configuration.php`, create `videos/standalone.configuration.php` with your main site address, and let `www-data` write to that `videos` folder (the restreamer creates its own `configuration.php` from this file the first time):

   ```php
   <?php
   $global['webSiteRootURL'] = 'https://your-site.com/';
   ```

3. Create `/var/www/tmp` there, owned by `www-data`.
4. In the Live plugin, set **Restreamer URL** to that server's address of `plugin/Live/standAloneFiles/restreamer.json.php`.
5. Click **Test** on the Restream tab.

The restreamer uses `/usr/local/bin/ffmpeg` if it exists, otherwise `/usr/bin/ffmpeg`.

## Problems

| Problem | What to check |
| --- | --- |
| Restream does not start | **Disable Restream** is off, the destination is **Active**, the user may restream, `/var/www/tmp` exists and is writable. |
| One platform rejects the stream | Check the stream key and URL on that platform. Try **Restream Output Resolution** 720p instead of **Passthrough**. |
| **Reconnect your YouTube account** (or Facebook/Twitch) appears when you start a restream | The connection made with the **YouTube**, **Facebook** or **Twitch** button expired or was cancelled, or a permission box was left unchecked. Click **Reconnect YouTube** in that message (or the **YouTube** button on the Restream tab), sign in with the account that manages the channel and keep every permission box checked, then click **Start** again. Signing in with the same account updates the destination; a different account adds a new one, so delete the old one. The green check in the destinations table does not prove the connection still works. If the restreamer runs on another server, update its AVideo copy too, or the message appears without the button. |
| YouTube restream goes to the wrong channel | Google connects the account you choose on its sign-in screen. First click **Stop** for that destination in **Active Lives**: deleting a destination does not stop a restream that is already running. Then delete the destination, click **YouTube** again and pick the account that manages the right channel; if Google lists channels or brand accounts, pick the right channel. If Google answers that the account is not enabled for live streaming, enable live streaming for that channel in YouTube Studio (the first activation can take up to 24 hours). To remove the old permission, open [Google Account permissions](https://myaccount.google.com/permissions) with the old account and remove the app. |
| A YouTube destination filled in by hand never starts | Older versions failed to start every manually filled YouTube destination (log: `Object of class stdClass could not be converted to string` in `restreamProfiles.php`). Update AVideo, and the restreamer server's copy if it runs on another server. |
| Restream keeps stopping | Check the server CPU and upload bandwidth: each destination is a separate upload. Read the log in **Live Restreams Logs**. |
| Logs | `/var/www/tmp/ffmpeg_restreamer_*.log` on the restreamer server, and the AVideo log (`videos/avideo.log`). |
