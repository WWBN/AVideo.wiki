This document explains **what notifications exist in AVideo**, **when they are triggered**, and **where to configure them in the admin panel**.

## Important

Emails will **not work until you configure email sending first**.

You must configure SMTP following this guide:

https://github.com/WWBN/AVideo/wiki/Setting-up-AVideo-Platform-to-send-emails

If this is not configured, **no emails will be sent**, even if notifications are enabled.

---

# Where to Configure

| Plugin | Location |
|------|------|
| Notifications | Admin Panel → Plugins → Notifications → Edit |
| CustomizeUser | Admin Panel → Plugins → CustomizeUser → Edit |
| UserNotifications | Admin Panel → Plugins → UserNotifications → Edit |

---

# Plugin: Notifications

Main plugin responsible for:

- sending **emails**
- showing **bell notifications**
- sending **push notifications (OneSignal)**

---

# General Settings

| Setting | Description |
|------|------|
| Email Enabled | Enables or disables email sending |
| Bell Notification Enabled | Enables in-site bell notifications |
| Email Logo | Logo shown in notification emails |
| Notify Verified Users Only | Send notifications only to users with verified emails |

---

# 1. New Video Published

Triggered when **a video is published**.

| Setting | Description |
|------|------|
| Notify Video Owner | Email sent to the channel owner |
| Notify Subscribers | Email sent to channel subscribers |
| Notify Tag Subscribers | Email sent to users subscribed to the video's tags |
| Notify Extra Email | Additional fixed email addresses |
| Subject | Email subject |
| Message Text | Email body |

Variables available:
