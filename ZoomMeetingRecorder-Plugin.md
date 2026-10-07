# ZoomMeetingRecorder plugin

ZoomMeetingRecorder imports Zoom **cloud recordings** into AVideo automatically. When Zoom finishes processing a recording, it notifies your site (webhook); AVideo downloads each recording file and sends it to the Encoder like a normal upload.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Requirements

- A Zoom plan with **cloud recording** enabled for the users whose meetings you want to import (Zoom offers it from the Pro plan).
- A Zoom app with **Event Subscriptions** and the event **All Recordings have completed**.
- A working Encoder on your AVideo site.
- The `wget` command on the AVideo server (the plugin uses it to download the files).

## Configure

1. Open **Admin Panel → Plugins**, enable **ZoomMeetingRecorder**. Its description shows the steps and your endpoint address: `https://your-site.com/plugin/ZoomMeetingRecorder/save.php`.
2. In the [Zoom App Marketplace](https://marketplace.zoom.us/develop/create), create an app that can send webhooks.
3. Enable **Event Subscriptions** and use your endpoint address as the **Event notification endpoint URL**.
4. Add the event **All Recordings have completed**.
5. Copy the Zoom **Verification Token** into the plugin parameter `VerificationToken` (**Edit parameters** on the plugin row).

How the plugin checks requests: it accepts only requests whose `Authorization` header equals `VerificationToken`, and it only processes the `recording.completed` event. It does not answer Zoom's endpoint URL validation request, so if Zoom requires that validation for your app type, the endpoint cannot be validated with this plugin version.

## Who owns the imported videos

1. The AVideo user whose e-mail matches the Zoom host's e-mail.
2. If no e-mail matches: the user ID in the parameter `ownerUsersId` (default `0` = not set).
3. If neither applies: the first user found (usually the admin).

## What gets imported

Zoom must first finish processing the recording (you can follow it at https://zoom.us/recording). Then every file of the recording becomes a separate video, titled with the meeting topic and the recording start time. Zoom often provides both a video file (MP4) and an audio-only file (M4A), so one meeting can create two items.

## Common questions

**A recording was not imported.** Check that the meeting used cloud recording, that the event subscription is active, that `VerificationToken` matches, and look for `ZoomMeetingRecorder` in the AVideo log (`videos/avideo.log`).

**It was assigned to the wrong user.** Make the Zoom host's e-mail match the AVideo user's e-mail, or set `ownerUsersId`.

**Can old local Zoom recordings be imported?** No. Only cloud recordings sent by the webhook are imported; upload local files normally.
