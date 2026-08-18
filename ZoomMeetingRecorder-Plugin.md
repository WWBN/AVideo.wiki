# ZoomMeetingRecorder plugin

ZoomMeetingRecorder imports supported Zoom cloud recordings into AVideo.

All Zoom users with a Pro or a higher plan have access to it. An account owner or account admin can for all account members as well as for members that belong to a certain group. Users can also enable Cloud Recordings.

Only a host or a co-host of the meeting/webinar can start and complete a. A recording is considered to be completed after the meeting or webinar which was being recorded is ended by the host/co-host.

The Recording Completed event is triggered every time a recording of a meeting or webinar becomes available to view and/or download. To receive this notification, you must meet the prerequisites listed below.

## Prerequisites
1. Pro or higher plan.
1. Cloud recording must be enabled on the users’ accounts.
1. Event Subscriptions must be enabled for your  with the following configurations:
* * A valid Event notification endpoint URL.
* * "All Recordings have completed" subscription must be enabled under the Recording event.

## How to configure

<ol>
<li>To start head to the <a href='https://marketplace.zoom.us/develop/create'>marketplace</a> and create a Webhook Only APP.</li>
<li>Enable <b>Event Subscriptions</b></li>
<li><b>Event notification endpoint URL:</b> [use the link in your plugin]</li>
<li>In Event types select <b>All Recordings have completed</b></li>
<li>Copy the verification token in your plugin parameters</li>
</ol>

For more details about webhooks, follow [this tutorial](https://marketplace.zoom.us/docs/guides/getting-started/app-types/create-webhook-only-app)

## Video Owner

1. If you set up a user ID on the parameter ownerUsersId we will use this user as the video owner.
1. If you set the parameter to 0 (zero) and the Zoom hoster's email matches any AVideo user's e-mail we will use this user as the owner.
1. If It does not match with any of the options above we will get the first user we find (usually admin)

## Encoding process

We first need to wait for the Zoom Market place to process the meeting (we do not control it and you can check the progress here https://zoom.us/recording), once it is complete it will notify AVideo through the Event notification endpoint URL (Webhook) we set up on the plugin parameters. once we get the video we will send it to the encoder and convert and create the other resolutions we need to display it on the web.

## Common questions

**Why was a recording not imported?** Check Zoom cloud-recording completion, event subscription/webhook delivery, verification credentials, user mapping, Encoder connection, and logs.

**Why was it assigned to the wrong user?** Review the configured e-mail/name mapping and fallback user before enabling automatic imports.

**Can an old local Zoom recording be imported automatically?** This plugin listens for supported Zoom cloud-recording events; use a normal upload/import workflow for unrelated local files.
