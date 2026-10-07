# AVideo Video Statuses

Every video has a status, stored as one letter. You see it as an icon in **My videos**, and you can filter the list by status with the **All Statuses** menu.

| Letter | Status | What it means |
| --- | --- | --- |
| **a** | Active | Published and visible to users. |
| **k** | Active and Encoding | Published, but still being processed/encoded (for example, more resolutions are still being created). |
| **i** | Inactive | Hidden and not available to users. |
| **h** | Scheduled Release Date | Will be published automatically at a future date/time. |
| **e** | Encoding | Being encoded; not available yet. |
| **x** | Encoding Error | The encoding failed; the video is not available. |
| **d** | Downloading | Being downloaded from an external source (for example, an import from a URL). |
| **t** | Transferring | Being transferred between servers or storage locations. |
| **u** | Unlisted | Not listed anywhere on the site, but anyone with the direct link can watch it. |
| **s** | Unlisted but Searchable | Not listed, but can be found with the site search. |
| **r** | Recording | A live stream is being recorded into this video (used by the [SendRecordedToEncoder plugin](SendRecordedToEncoder-Plugin)). |
| **f** | FansOnly | Only fans/subscribers can watch it (used by the [FansSubscriptions plugin](FansSubscriptions-Plugin)). |
| **b** | Broken Missing files | The site cannot find the video files. See [Broken/Missing Files status](Understanding-the-Broken-Missing-Files-Status). |
| **p** | Unpublished | Waiting for approval; not visible to users. |
| **c** | Draft | Not published yet. |

## Who can change a status

- The video owner can switch a video between **Draft**, **Active**, **Inactive**, **Unlisted** and **Unlisted but Searchable**. In **My videos**, click the status icon on the video row (each click moves to the next status), or tick several videos and use the **Status** button at the top of the list.
- Only administrators and users with the **Videos Moderator** or **Videos Admin** permission ([Permissions plugin](Permissions-Plugin)) can set **Unpublished** or publish an unpublished video.
- All other statuses (Encoding, Transferring, Broken Missing files, and so on) are set automatically by the system.

## Statuses set automatically

- **Status of new videos:** **Admin Panel → Plugins → CustomizeAdvanced → Edit parameters → Default video status**.
- **Video moderation:** if **Video moderation** (`enableVideoModeration`) is enabled in the same plugin, every new video becomes **Unpublished** until an administrator or moderator activates it.
- New embedded links, articles, PDF, ZIP and gallery items start as **Draft**, unless you choose another status when saving them.
- If a release date in the future is set, the video gets **Scheduled Release Date**.

See also: [Video privacy options](<Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup>).
