# Push notifications for your mobile app (OneSignal): visual guide

Your AVideo mobile app is already published in the App Store and Google Play. This guide turns on **push notifications**: the alerts that appear on your viewers' phones when you publish a new video or start a live stream.

You do not need to change or rebuild the app. You set up a free **OneSignal** account, paste two values into your AVideo site and you are done.

> **Important: you need the Notifications plugin, which is a paid plugin.** Buy it from the [AVideo plugin marketplace](https://streamphp.com/marketplace/) before you start. Without it, your site cannot send any push. Each step has a short narrated video (MP4, with captions) and an animation you can watch right on this page.

> **About the screens.** The examples use a demonstration site (`vlu.me`) and a demonstration OneSignal app called **vlu.me Push Demo**. E-mail addresses, other apps, the App ID and the API key are **blurred on purpose**. On your screen you will see your own values.

## Before you start

| You need | Where it comes from |
| --- | --- |
| An administrator account on your AVideo site | Your site |
| The **Notifications** plugin | A paid add-on from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). Check **Plugins** in your admin area: if it is listed, you already have it. |
| A free **OneSignal** account | Sign up at [onesignal.com](https://onesignal.com/) |
| For iPhone: a **.p8 key file**, its **Key ID** (10 characters), your Apple **Team ID** and the app's **iOS Bundle ID** | The Apple Developer account that published the app: [create them](Mobile-App-Push-Credentials-Guide#part-a-apple-key-p8-for-iphone), or ask your **app developer** |
| For Android: a **Firebase Service Account JSON** file | Any Google account: [create it](Mobile-App-Push-Credentials-Guide#part-b-firebase-key-json-for-android), or ask your **app developer** |

Treat the key files and the API key like passwords: do not post them in public places, support forums or screenshots.

**How it works:** when you publish a video, your AVideo site asks OneSignal to send a message. OneSignal delivers it through Apple (iPhone) and Google (Android) to every phone where the app is installed and notifications are allowed.

## Step 1. Create your app in OneSignal

1. Sign in at [dashboard.onesignal.com](https://dashboard.onesignal.com/). On the **Apps** page, click **New App/Website**.
2. **OneSignal App Name:** type your app's name, so you can find it later.
3. **What organization should it belong to?** If this is your first app, keep **+ Create New Organization** and type your **Organization Name** and **Organization's Website**.
4. Under **Which channels will this app use?**, select **Push**.
5. Click **Create App**. OneSignal opens your new app.

![Creating an app in OneSignal: New App/Website, app name, organization, Push channel and Create App](images/push-guide/push-01-create-onesignal-app.webp)

https://github.com/user-attachments/assets/e155f604-7873-4ad0-878b-671350f8f7a9

## Step 2. Connect your iPhone app (Apple iOS)

1. Click the **gear icon** at the bottom left to open **Settings**, then click **Push & In-App**.
2. Select **Apple iOS (APNs)** and click **Continue**.
3. Keep **APNs Authentication Type** as **.p8 Auth Key (Recommended)**.
4. **Key (.p8 file):** click **Select file** and choose the `.p8` file from your app developer.
5. **Key ID:** type the 10-character code that came with the key file.
6. **Team ID:** type your Apple Team ID.
7. **App Bundle ID:** type your app's iOS package name, for example `com.example.yourapp`. It must be exactly the one your app was published with.
8. Click **Save & Continue**.

OneSignal then shows steps to install its software kit (SDK). **Your app already includes it**, so you do not need to do those steps.

![Apple iOS (APNs) configuration: .p8 key, Key ID, Team ID and App Bundle ID](images/push-guide/push-02-connect-ios.webp)

https://github.com/user-attachments/assets/915e1bbe-ba30-4ef5-a22e-fd1ad7cac323

<details>
<summary>Screenshots of the platform list and the Apple iOS form</summary>

![Push Settings with the list of platforms: Web, Google Android (FCM), Apple iOS (APNs) and others](images/push-guide/onesignal-push-platforms.png)

![The Apple iOS (APNs) form filled in with example values](images/push-guide/onesignal-apple-ios-form.png)

</details>

## Step 3. Connect your Android app (Google Android)

1. In **Settings → Push & In-App**, select **Google Android (FCM)** and click **Continue**.
2. **Service Account JSON:** click **Select file** and choose the Firebase `.json` file from your app developer.
3. Click **Save & Continue**. Again, you can skip the SDK installation steps.

![Google Android (FCM) configuration: upload the Service Account JSON file](images/push-guide/push-03-connect-android.webp)

https://github.com/user-attachments/assets/3fc67c9a-2e38-45cf-b5e3-af7bf08e1cde

## Step 4. Copy the App ID and create an API key

Your AVideo site needs two values from OneSignal.

1. In **Settings**, click **API keys and IDs**.
2. **OneSignal App ID:** click the copy icon next to it. Paste it somewhere temporary, such as a note.
3. Under **API Keys**, click **Add key**.
4. **Name:** type something you will recognize, for example `AVideo`. Leave **IP allowlist** unchecked.
5. Click **Create**.
6. **The key is shown only once.** Click **Copy to clipboard** and keep it somewhere safe. Then click **Continue**.

![API keys and IDs: copy the App ID, Add key, name it AVideo, Create, Copy to clipboard](images/push-guide/push-04-get-app-id-and-api-key.webp)

https://github.com/user-attachments/assets/63fb13a8-0c54-48ab-bbdc-a72361ef2968

If you lose the key, you do not need to start over: on the key's row, open the **⋮** menu, choose **Rotate** and copy the new key. Then paste it again in step 5. The old key stops working.

## Step 5. Paste the values into your AVideo site

1. Sign in to your AVideo site as an administrator and open the administration page (`https://your-site/admin/`).
2. In the menu, click **Miscellaneous**, then **Plugins**.
3. In the search box, type `Notifications`.
4. Turn on the **Notifications** plugin.
5. Click **Edit parameters**.
6. In the search box at the top of the window, type `onesignal`. Only the OneSignal options are shown.
7. Turn on **oneSignalEnabled**.
8. **oneSignalAPPID:** paste the App ID.
9. **oneSignalRESTAPIKEY:** paste the API key.
10. Keep **oneSignalOnNewVideo** and **oneSignalOnLiveStream** on. They send a push for every new video and every live stream.
11. Click **Save changes**. A green **Saved** message appears.

Leave **oneSignalFIREBASE_SENDER_ID** empty and **oneSignalDebugMode** off.

![AVideo: Miscellaneous, Plugins, turn on Notifications, Edit parameters, fill in the OneSignal options and Save changes](images/push-guide/push-05-configure-avideo.webp)

https://github.com/user-attachments/assets/0bb78abf-6291-4c05-a938-d354a7815de5

<details>
<summary>Screenshots of the plugin and its OneSignal options</summary>

![The Notifications plugin in the plugin list](images/push-guide/avideo-notifications-plugin.png)

![The OneSignal options of the Notifications plugin, with the App ID and API key blurred](images/push-guide/avideo-onesignal-parameters.png)

</details>

## Step 6. Try it on a phone

Use a real phone with your app installed from the store.

1. **Close the app completely and open it again.** The app reads the new settings when it opens.
2. When the app asks to send you notifications, tap **Allow**.
   - If you tapped "Don't Allow" before: on iPhone, open **Settings → Notifications → your app** and turn on **Allow Notifications**. On Android, open **Settings → Apps → your app → Notifications**.
   - In the app's own **Settings** you will also find **Push Notifications**. If it says **Reopen the app to enable**, close the app and open it again.
3. In OneSignal, open your app and click **Users & subscriptions** in the left menu. Your phone should be listed as subscribed after a minute or so.
4. On your AVideo site, publish a video (or start a public live stream). The push arrives on the phone shortly after the video finishes processing.

You can also send a test right away. In **Plugins**, on the **Notifications** row, click **Test Onesignal**. A page opens with OneSignal's answer:

| The test page says | What it means |
| --- | --- |
| An `id` with a long code | The test message was sent to all subscribed phones. |
| `All included players are not subscribed` | Your App ID and API key are correct, but no phone has subscribed yet. Do points 1 and 2 above, then test again. |
| `Access denied` or `403` | The API key is wrong or was rotated. Create or rotate a key (step 4) and paste it again. |
| `no PSR-17 factories have been provided` | Your AVideo server is missing a software component needed to send pushes. Ask the person who maintains your server to update AVideo to the latest version; the OneSignal settings themselves are fine. |

**Good to know**

- A push goes to **everyone** who allowed notifications in your app, not only to the subscribers of one channel. **Test Onesignal** sends a real message to all of them, so use it before you announce the app.
- Each video is announced **once**, when its upload or processing finishes (or when you set it to **Active**).
- A live stream push also needs `notifySubscribersWhenSomeoneGoesLive` on in the same plugin. See the [Notifications plugin](Notifications-Plugin#onesignal).

## Problems

| Problem | Check |
| --- | --- |
| The app never asks to allow notifications | The Notifications plugin is on, **oneSignalEnabled** is on and **oneSignalAPPID** is filled in. Close and reopen the app. |
| Android phones get pushes, iPhones do not | Step 2: the `.p8` file, Key ID, Team ID and **App Bundle ID** must belong to your app and your Apple account. Ask your app developer to confirm them. |
| iPhones get pushes, Android phones do not | Step 3: the Firebase JSON file must come from the Firebase project of your app. |
| No phone appears in **Users & subscriptions** | The phone must allow notifications for your app (step 6, point 2). Pushes do not work in iPhone simulators. |
| Pushes arrived before and suddenly stopped | Someone rotated or deleted the API key in OneSignal, or changed the plugin settings. Repeat steps 4 and 5. |

## About the recordings

Recorded in Chrome on **December 9, 2026**, with the current OneSignal dashboard and the Notifications plugin **9.2** on the local **vlu.me** test site. The OneSignal app **vlu.me Push Demo** and its API key were really created, and the values were really saved in the plugin. The Apple iOS and Google Android forms show **example values** and were **not saved**; no key file was uploaded. Sending a push to a phone is not shown.

The pointer, red highlight boxes and blurring were added in the page during the recording. Narration is synthetic English speech with burned-in captions. The animations are optimized WebP files; the MP4 files have sound and pause/seek controls. See [the asset list](images/push-guide/manifest.json).

Related guides: [Apple and Firebase push keys](Mobile-App-Push-Credentials-Guide), [Notifications plugin](Notifications-Plugin), [E-mail and push notifications](Email-&-Push-Notification-Guide), [YPT Media mobile app](YPT-Media-Mobile-app), [MobileYPT plugin](MobileYPT-Plugin).
