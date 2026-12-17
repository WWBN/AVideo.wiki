# ReportVideo plugin

The ReportVideo plugin adds two buttons under each video: **Report**, to tell the site team that a video is inappropriate, and **Block User**, to hide a channel's content from yourself. A report does not hide or delete the video; an administrator decides what to do.

The plugin is free and included with AVideo.

## Before you start

Reports are sent by e-mail. Make sure your site can send e-mails ([Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails)) and that the contact **E-mail** in **Site Configurations** is the address your team reads.

## Enable it

1. Go to **Admin Panel → Plugins** and find **ReportVideo**. If the row shows **Install tables**, click it first.
2. Turn on the switch.
3. Optional: click **Edit parameters** and set `emailLogo` to the full address (https://...) of an image to show at the top of report e-mails.

## How viewers report a video

1. The viewer must be signed in.
2. Under the video, the viewer clicks **Report** (flag icon) and confirms.
3. AVideo saves the report and sends an e-mail to the site contact address, with a copy to the person who reported.

Each user can report the same video only once ("You already reported this video"). The mobile apps can also send a reason and report users and comments.

## Review reports

1. Go to **Admin Panel → Plugins** and click **Reported videos** on the ReportVideo row.
2. The list shows the date, video, author, who reported it and the reason.
3. Open the video to review it. Use **Manage video** to unlist, deactivate or delete it, and **Manage user** to deactivate the author if needed.

## Block User

A signed-in viewer can click **Block User** under a video. For that viewer only:

- the videos of that channel are hidden;
- comments and replies written by the blocked user are hidden on video pages and in **My Comments → Posted** (website and mobile apps);
- the blocked user can no longer post new comments or replies on the viewer's own videos (they see "You cannot comment on this video"). Comments they already posted stay; the video owner can still moderate them in the comments manager.

Click **Unblock User** to undo it. Blocking does not notify anyone and does not affect other viewers. Administrators are never blocked from commenting.

## Problems

| Problem | What to do |
| --- | --- |
| No e-mail arrives | Test your e-mail settings, check the spam folder, and check the contact **E-mail** in **Site Configurations**. The report is still saved and appears under **Reported videos**. |
| The **Report** button does nothing | The viewer must be signed in. |
| "You already reported this video" | That user already sent a report for this video. |
