# Scheduler plugin

The Scheduler plugin runs AVideo's background tasks. Many features depend on it, for example:

- publishing videos at their **Release Date**;
- sending queued e-mails (such as reminders);
- starting scheduled live broadcasts of programs ([Rebroadcaster](Rebroadcaster-Plugin), [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin));
- the timed tasks of other plugins, for example [Subscription](Subscription-Plugin) renewals, [Gift](Gift-Plugin) e-mails, [MonetizeUsers](MonetizeUsers-Plugin) rewards, [AI](AI-Plugin) batch jobs, backups, statistics clean-up and certificate progress;
- daily clean-up of old temporary files and logs;
- restarting the socket server or the live server if they stop responding.

The plugin is free and included with AVideo.

**Enabling the plugin is not enough.** The server must run the Scheduler every minute with a cron job. Without the cron job, these tasks never run.

## Enable it

1. Go to **Admin Panel → Plugins** and find **Scheduler**. If the row shows **Install tables**, click it first.
2. Turn on the switch.

## Install the cron job (required)

**Advanced (server access needed).** If you use the official AVideo Docker image, this cron job is already included: skip this section.

1. Open a terminal on the server (SSH).
2. Paste this command. Replace `/var/www/html/AVideo` if your site is installed in another folder.

```bash
( sudo crontab -u www-data -l 2>/dev/null | grep -v 'plugin/Scheduler/run.php'; echo "* * * * * php /var/www/html/AVideo/plugin/Scheduler/run.php" ) | sudo crontab -u www-data -
```

It adds one line to the crontab of the web server user (`www-data`), keeping its other lines and removing any older Scheduler line, so the task is never added twice. From now on the Scheduler runs every minute.

3. Check that the line is there:

```bash
sudo crontab -u www-data -l
```

You should see `* * * * * php /var/www/html/AVideo/plugin/Scheduler/run.php`.

4. Optional: run it once by hand to see that it works:

```bash
sudo -u www-data php /var/www/html/AVideo/plugin/Scheduler/run.php
```

The output lists the steps it ran, ending with lines such as `Scheduler executeEveryMinute done`.

Use the **www-data** crontab, not root's. The plugin checks for the cron job by reading the web server user's crontab, and tasks started as root can create files the website cannot change later. If you added this line to root's crontab in the past (`sudo crontab -e`), remove it there.

If the `crontab` command is not found, install cron first: `sudo apt install cron`.

## Check that it is working

- In **Admin Panel → Plugins**, the Scheduler row shows **Scheduler plugin cront tab found** when the Scheduler has run in the last 10 minutes, or **Scheduler plugin cront tab NOT found** when it has not.
- If the plugin cannot find the line in the web server user's crontab, the row also shows the message "To use the Scheduler Plugin, you MUST add it on your crontab" with the command to add. (In the Docker image the job runs from another crontab, so this message can appear even though the Scheduler works. Trust the found / NOT found label.)
- **Admin Panel → Health Check** shows "Scheduler plugin crontab is runing" or "Scheduler plugin crontab is NOT runing".

## The "Run now" button

The **Run now** button on the Scheduler row runs all tasks once, immediately, and shows the result in a window. Use it to test or to force a task to run.

It does not replace the cron job. Running it also marks the Scheduler as "found" for the next 10 minutes, so after using it, wait more than 10 minutes and check again to be sure the cron job itself works.

## Options and other buttons

Click **Edit parameters** on the Scheduler row:

| Option | Default | What it does |
| --- | --- | --- |
| **Disable Release Date** | off | Hides the **Release Date** field in the video form |
| `sendEmails` | on | Sends the queued e-mails |
| `watchDogSocket` | on | Restarts the socket server if its port is closed |
| `watchDogLiveServer`, `watchDogLiveServerSSL` | on | Restarts the NGINX live server (installed in `/usr/local/nginx` on the same machine) if its port is closed or its SSL certificate is invalid |
| `deleteOldUselessVideos` | on | Every day, deletes videos created more than 30 days ago that are still stuck in a failed or unfinished status (broken/missing files, downloading, encoding, encoding error, transferring). Turn it off to keep them. |
| **Delete old original_v_* files** | on | Deletes old original upload files |
| **Days to keep original_v_* files (default: 7)** | 7 | How long to keep them |

The **Edit** button opens the lists of scheduled commands and queued e-mails.

## Release a video at a set time

With the Scheduler enabled, the advanced part of the video form (in **My videos**) has a **Release Date** field: **Now**, **1 hour**, or **Specific date and time**. The video stays hidden until that time, then the Scheduler publishes it automatically.

## Problems

| Problem | What to do |
| --- | --- |
| Row shows **cront tab NOT found** | Install the cron job as shown above, then wait one or two minutes and reload. |
| Cron is installed but tasks do not run | Run the test command above as `www-data` and read the error. Check that the path to `run.php` is correct. |
| "Scheduler is disabled" when testing | Enable the plugin in **Admin Panel → Plugins**. |
| "Scheduler is already running" | Another run is still working. This is normal for a short time; the next minute it runs again. |
| Scheduled videos are not published | The cron job is missing or not running, or **Disable Release Date** is on. |
