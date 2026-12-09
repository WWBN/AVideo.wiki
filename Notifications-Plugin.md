# Notifications plugin

The Notifications plugin tells people about new content: by e-mail, in the site's notification bell, by browser/mobile push (OneSignal) and by a webhook to another system.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## What it sends

| Event | E-mail goes to | Also sends |
| --- | --- | --- |
| A new video is ready | The video owner, channel subscribers, tag subscribers (needs the [VideoTags](VideoTags-Plugin) plugin) and an extra address you choose | Bell notification, OneSignal push, webhook |
| New comment on a video | The video owner and an extra address | — |
| Reply to a comment | The video owner, the people who wrote the earlier comments in that thread, and an extra address | — |
| Someone starts a public live stream | Channel subscribers | Bell notification, OneSignal push |
| A new user signs up | The site contact e-mail (form data), and a welcome e-mail to the new user | — |

- A video is announced only once, when its upload or encoding finishes (or when it is set to **Active**).
- Subscribers who turned off notifications for a channel are skipped.
- Live-stream e-mails are sent at most once every 5 minutes per channel. A reconnection does not send them again.

## Requirements

- **E-mail:** your site must be able to send e-mail. Follow [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails) first.
- **Bell:** the [UserNotifications](UserNotifications-Plugin) plugin must be enabled.
- **Live:** the [Live plugin](Live-Plugin), and the option `notifySubscribersWhenSomeoneGoesLive` turned on (it is off by default).

## Set it up

1. Go to **Admin Panel → Plugins**.
2. Enable **Notifications** (and **UserNotifications** if you want the bell).
3. Click **Edit parameters** on the Notifications row.
4. Turn on the events you want (see the table below), then click **Save**.
5. Upload a short test video and check the inbox and the bell of a test user who subscribes to that channel.

| Option | What it does |
| --- | --- |
| `emailEnabled` | Sends e-mails at all (on by default). |
| `bellNotificationEnabled` | Adds bell notifications (on by default). |
| `emailLogo` | Image URL shown at the top of the e-mails. |
| `notifyVerifiedUsersOnly` | E-mails only subscribers with a verified e-mail address. |
| `notifyVideoUploadToVideoOwner`, `notifyVideoUploadToSubscribers`, `notifyVideoUploadToTagsSubscribers` | Who gets the new-video e-mail. |
| `notifyVideoUploadToEmail`, `notifyCommentsToEmail`, `notifyResponseToEmail` | One extra address that always gets that e-mail. |
| `notifyVideoUploadSubject`, `notifyVideoUploadText` (and the matching `notifyComments...` / `notifyResponse...` options) | Subject and text of the e-mail. |
| `notifyCommentsToVideoOwner`, `notifyResponseToVideoOwner`, `notifyResponseToCommenter` | Who gets comment and reply e-mails. |
| `notifyVideoUploadWebhook` | See [Webhooks](#webhooks). |
| `notifySubscribersWhenSomeoneGoesLive` + `...Subject` / `...Text` | Live-stream e-mail, bell and push. |
| `notifyNewUserSignUp`, `signUpRequestUploadRights`, `signUpRequestLivestreamRights` | If any of these is on, the sign-up form data is e-mailed to the site contact address (passwords are left out; extra sign-up fields appear with their names). |
| `signUpAutoResponseMessage` | Welcome e-mail to new users. Leave it empty to send none. |
| `oneSignal...` | See [OneSignal](#onesignal). |

Placeholders you can use in the texts:

- New video, comment and reply: `{user}`, `{videoName}`, `{videoLink}`
- Live stream and welcome e-mail: `{user}`, `{siteURL}`, `{siteTitle}` (the live subject supports `{user}`)

## Webhooks

A webhook lets another system (your own app, an automation service, a CRM...) know that a new video was published.

1. In **Edit parameters**, paste your receiving URL into `notifyVideoUploadWebhook`. Use `https://`.
2. Save, then publish a test video.

How AVideo calls it:

- Once per video, when the video is ready **and its status is Active**. Unlisted, private, inactive or broken videos are not sent. Live streams do not use the webhook.
- An HTTP **POST** with form fields: all fields of the video record (for example `id`, `title`, `description`, `users_id`, `status`, `duration`, `created`), plus `url` (watch page), `urlEmbed` (embed page) and `imagesJson` (JSON with the image URLs).
- Your endpoint must answer with HTTP **200** within about 10 seconds. There is no retry. Any other answer is written to the AVideo log as `Notification::webhook Error`.
- AVideo does not sign the request. If your receiver must check that the call really came from your site, add a long random token to the URL and check it there. The full URL appears in the AVideo log when a call fails.

## OneSignal

[OneSignal](https://onesignal.com/) sends push notifications to browsers and to the mobile app.

For a published mobile app, follow the narrated, step-by-step [mobile app push notifications guide](Mobile-App-Push-Notifications-Guide).

1. Your site must use **HTTPS** (browsers allow push only on HTTPS).
2. Create an app in OneSignal and set up **Web push** for your site address. AVideo already includes the OneSignal service worker file `OneSignalSDKWorker.js` in its main folder.
3. Copy the **App ID** and the **REST API key** from your OneSignal app settings.
4. In AVideo, open the Notifications **Edit parameters** and set:
   - `oneSignalEnabled` on;
   - `oneSignalAPPID` = your App ID;
   - `oneSignalRESTAPIKEY` = your REST API key;
   - `oneSignalOnNewVideo` and `oneSignalOnLiveStream` = which events send a push (both on by default; live push also needs `notifySubscribersWhenSomeoneGoesLive`).
5. Save. Open your site, and allow notifications when the browser asks.
6. On the Notifications row in **Admin Panel → Plugins**, click **Test Onesignal**. A test push is sent.

Good to know:

- A push goes to **everyone subscribed to your OneSignal app**, not only to the channel's subscribers.
- `oneSignalFIREBASE_SENDER_ID` and `oneSignalDebugMode` are passed to the mobile app.
- Keep the REST API key private.

## Problems

| Problem | What to check |
| --- | --- |
| No e-mails at all | Use **Test Email** in **Site Configurations** (see [e-mail setup](Setting-up-AVideo-Platform-to-send-emails)); `emailEnabled` is on. |
| One subscriber gets nothing | They turned off notifications for the channel, the e-mail is not verified while `notifyVerifiedUsersOnly` is on, or the message is in spam. |
| The bell shows nothing | **UserNotifications** is disabled or `bellNotificationEnabled` is off. Users never get a bell notice for their own actions. |
| No live-stream e-mail | `notifySubscribersWhenSomeoneGoesLive` is off, the live is not public, or another e-mail for that channel was sent less than 5 minutes ago. |
| The webhook is not called | The video is not **Active**, or it was already announced. Look for `Notification::webhook Error` in the AVideo log. |
| Unlisted videos send no e-mail | When a webhook URL is set, only Active videos are announced. |
| No push arrives | Not HTTPS, browser permission denied, wrong App ID / REST API key. Use **Test Onesignal**. |

Related guides: [E-mail and push notifications](Email-&-Push-Notification-Guide), [UserNotifications](UserNotifications-Plugin), [Discord and Slack](Notification-Integration-Plugins).
