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

With the **YouTube** button, Google asks which account to use. After you sign in, a page shows the YouTube channel that was connected (name, @handle and picture). Click **Use this channel** to save it, or **Choose another account** to sign in again. Google only offers channels you own or manage as a Brand Account; a channel you were only invited to manage in YouTube Studio is not offered ([YouTube Help: users invited with channel permissions can't access YouTube APIs](https://support.google.com/youtube/answer/9481328)), so fill in that channel's stream URL and stream key by hand. Connecting a channel that is already in the list updates that destination instead of adding a copy.

**Facebook** and **Twitch** work the same way: after you sign in, a page shows the Facebook page (or your own profile) or the Twitch channel that was connected, with its picture and link. Click **Use this page** / **Use this channel**, or **Choose another page** / **Choose another account**. Twitch connects the account logged in on twitch.tv in that browser; to connect another channel, use **Not you?** on the Twitch screen or log out of twitch.tv first.

### Facebook: no Page appears

If the destination screen shows **No Facebook Pages available**, click **Review Facebook access**. On Facebook, choose **Edit settings** if offered, select the Page, and also select the **Business Portfolio that owns or manages it**. Check the portfolio selector and business assets in Meta Business Suite before choosing: allowing an unrelated portfolio can leave the Page list empty even when business access was granted. Confirm that your Facebook account can create content on the Page and finish the connection. Open **Still need help?** for additional checks and the manual connection option.

**My Profile** is a personal-profile destination; it does not select a Facebook Page. If Facebook does not offer business access, the app owner needs to check the app permissions and Meta App Review status. You can also open Live Producer for the Page and add its stream URL and stream key by hand in **Live → Restream**. Keep the stream key private.

## Check a destination before the live

The **Health** column of the destinations table shows, for each destination:

- the YouTube channel, Facebook page or Twitch channel it sends to (under the name, with its picture and a link);
- whether the last live connected there, with a link to it, or why it could not start (connection expired, channel that cannot go live yet, other error);
- a warning when two destinations send to the same channel (each one sends its own copy of the live);
- a reminder for YouTube destinations filled in by hand: the stream key decides the channel.

Nothing here needs anyone at live time: scheduled lives start on their own, and the column shows what happened afterwards. **Active Lives** also shows the channel under each destination name.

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
| YouTube restream goes to the wrong channel | Check the channel shown under the destination name. Delete that destination (a live still being sent there is stopped first; if it cannot be stopped, the destination is kept and you are asked to stop it in **Active Lives**). Click **YouTube** again and pick the account that owns the right channel, or its Brand Account, then confirm the channel. If the channel is not offered because you were only invited in YouTube Studio, ask the owner to connect it or fill in its stream key by hand. To remove the old permission, open [Google Account permissions](https://myaccount.google.com/permissions) with the old account and remove the app. |
| **Health** says the channel cannot go live | YouTube refused to create a live on that channel. Turn on live streaming in YouTube Studio (the first activation can take up to 24 hours), or connect a channel that can go live. |
| A YouTube destination filled in by hand never starts | Older versions failed to start every manually filled YouTube destination (log: `Object of class stdClass could not be converted to string` in `restreamProfiles.php`). Update AVideo, and the restreamer server's copy if it runs on another server. |
| Restream keeps stopping | Check the server CPU and upload bandwidth: each destination is a separate upload. Read the log in **Live Restreams Logs**. |
| Logs | `/var/www/tmp/ffmpeg_restreamer_*.log` on the restreamer server, and the AVideo log (`videos/avideo.log`). |
