# Apple and Firebase keys for push notifications: visual guide

OneSignal needs two key files to deliver push notifications to your mobile app:

- an **Apple key** (a `.p8` file) for iPhones;
- a **Firebase key** (a `.json` file) for Android phones.

This guide shows how to create them, one screen at a time. Then you upload them to OneSignal in the [Mobile app push notifications guide](Mobile-App-Push-Notifications-Guide), steps 2 and 3.

> **Important: push notifications need the Notifications plugin, which is a paid plugin.** Buy it from the [AVideo plugin marketplace](https://streamphp.com/marketplace/) before you start. To check whether you already have it, open **Plugins** in your AVideo admin area and search for `Notifications`. Without it, your site cannot send any push, even with every key below in place.

You do not need to change or rebuild your app for any of this.

## Who should follow this guide

| Your situation | What to do |
| --- | --- |
| Your app is published under **your own** Apple Developer account | Do **Part A** yourself. |
| Your app is published under your **app developer's** Apple Developer account | Your developer does Part A. Invite them to your OneSignal organization so they can upload the key to your OneSignal app themselves. An Apple key works for **every** app in that account, so they should not send the file to you. |
| Android (any situation) | Do **Part B** with your own Google account, or ask your developer. |

## What you will have at the end

| Value | Used for | Example |
| --- | --- | --- |
| `.p8` key file | iPhone | `AuthKey_ABCDE12345.p8` |
| **Key ID** | iPhone | 10 letters and numbers |
| **Team ID** | iPhone | 10 letters and numbers, different from the Key ID |
| **Bundle ID** | iPhone | `com.example.yourapp` |
| Firebase `.json` key file | Android | `yourproject-firebase-adminsdk-xxxxx.json` |

> **Keep the files safe.** Treat both key files like passwords. Do not e-mail them to many people, post them in forums or show them in screenshots. Neither file can be downloaded a second time: keep a copy in a safe place, such as a password manager.

## Part A. Apple key (.p8) for iPhone

You need an Apple Developer account with the **Account Holder** or **Admin** role.

### A1. Find your Team ID

1. Sign in at [developer.apple.com/account](https://developer.apple.com/account).
2. If you belong to several teams, choose the team that published your app in the menu at the top right.
3. Scroll to **Membership details**. Write down the **Team ID**.

![Apple Developer account: Membership details with the Team ID](images/push-guide/apple-01-team-id.png)

### A2. Open Keys and add a key

1. Open [Certificates, Identifiers & Profiles → Keys](https://developer.apple.com/account/resources/authkeys/list).
2. Click the blue **+** next to **Keys**.

![Keys page: the + button and the Key ID column](images/push-guide/apple-02-keys-list.png)

> **Already have one?** If the list already has a key with **Sandbox & Production** in **APNS ENVIRONMENT** and you still have its `.p8` file, you can reuse it: one key works for all apps in the account. Its **Key ID** is in the first column. You only need a new key if nobody has the file anymore.

### A3. Name the key and turn on push

1. **Key Name:** type a name, for example `OneSignal Push`. Letters, numbers and spaces only.
2. Tick **Apple Push Notifications service (APNs)**.
3. Click **Configure** on the same row.

![Register a New Key: key name, APNs ticked and Configure](images/push-guide/apple-03-new-key.png)

### A4. Choose the environment

1. **Environment:** choose **Sandbox & Production**. OneSignal rejects a key that is only Sandbox or only Production.
2. **Key Restriction:** choose **Team Scoped (All Topics)**.
3. Click **Save**. These two choices cannot be changed later.

![Configure Key: Sandbox & Production and Team Scoped (All Topics), then Save](images/push-guide/apple-04-configure-key.png)

### A5. Register the key

Back on **Register a New Key**, click **Continue**, check the summary and click **Register**.

![Register a New Key summary with the Register button](images/push-guide/apple-05-register.png)

### A6. Download the key (only once)

The next page shows the **Key ID** and a **Download** button.

1. Write down the **Key ID**.
2. Click **Download**. You get a file named `AuthKey_<Key ID>.p8`.
3. Store it safely. **Apple lets you download it only once.** If you lose it, create a new key (A2 to A6).

### A7. Find the Bundle ID

The Bundle ID is the iPhone package name your app was published with, for example `com.example.yourapp`.

- In [App Store Connect](https://appstoreconnect.apple.com/), open **Apps → your app → App Information**: it is listed as **Bundle ID**.
- Or ask your app developer.

It must match exactly. A Bundle ID from another app means iPhones get no pushes.

## Part B. Firebase key (.json) for Android

Any Google account works. Firebase's free (**Spark**) plan is enough.

### B1. Create or open a Firebase project

1. Open the [Firebase console](https://console.firebase.google.com/).
2. Click **Create a new Firebase project**, type a name (for example your app's name) and follow the steps. You can turn off Google Analytics; push does not need it.
3. If you already have a project for this app, open it instead.

![Firebase console: Create a new Firebase project](images/push-guide/firebase-01-create-project.png)

You do **not** need to add an Android app to the project or change your mobile app. OneSignal only needs the key file from B5.

### B2. Open Project settings

In the left menu, click **Settings**, then **General**. The **Project settings** page opens.

![Firebase: Settings menu, then General](images/push-guide/firebase-02-project-settings.png)

### B3. Check Cloud Messaging

1. Click the **Cloud Messaging** tab.
2. **Firebase Cloud Messaging API (V1)** must say **Enabled**.

If it says **Disabled**: click the **⋮** menu on that row, choose **Manage API in Google Cloud Console**, click **Enable** and wait until it says the API is enabled. Then come back to this page.

![Cloud Messaging tab: Firebase Cloud Messaging API (V1) Enabled](images/push-guide/firebase-03-cloud-messaging.png)

### B4. Generate the key file

1. Click the **Service accounts** tab.
2. Keep **Firebase Admin SDK** selected and click **Generate new private key**.

![Service accounts tab: Generate new private key](images/push-guide/firebase-04-service-accounts.png)

### B5. Download the .json file

Click **Generate key**. Your browser downloads a `.json` file. Store it safely: Firebase cannot show it again, but you can always generate another one.

![Generate new private key dialog: Generate key](images/push-guide/firebase-05-generate-key.png)

## Next step

Open the [Mobile app push notifications guide](Mobile-App-Push-Notifications-Guide):

- **Step 2:** upload the `.p8` file and type the **Key ID**, **Team ID** and **Bundle ID**.
- **Step 3:** upload the Firebase `.json` file.

## Problems

| Problem | What to do |
| --- | --- |
| There is no **+** next to **Keys** | Your Apple account needs the **Account Holder** or **Admin** role on that team. Ask the Account Holder. |
| OneSignal does not accept the `.p8` file | The key must be **Sandbox & Production** (A4). Check that the **Key ID** and **Team ID** are not swapped, and that the key belongs to the team that published the app. |
| You lost the `.p8` file | Create a new key (A2 to A6) and upload it to OneSignal again. If the file may have leaked, open the old key in **Keys** and click **Revoke**. |
| OneSignal says **Invalid request** when you upload the `.json` file | In [Google Cloud IAM](https://console.cloud.google.com/iam-admin/iam), find the service account from the file (its e-mail ends in `gserviceaccount.com`) and give it the **Firebase Cloud Messaging API Admin** and **Firebase Viewer** roles. Also check B3. |
| iPhones get pushes, Android phones do not | The `.json` file is missing or wrong in OneSignal step 3, or B3 is **Disabled**. |
| Android phones get pushes, iPhones do not | Check the **Bundle ID** (A7) and the `.p8` settings (A4). |

## About the screenshots

Taken in Chrome on **December 9, 2026**, with the Apple Developer site and the Firebase console in English. Names, IDs, e-mail addresses and the account's other details are **blurred**. No real key was created: the Apple screens stop before **Register**, and the Firebase dialog was cancelled. Red boxes and numbers were added on the page.

Related guides: [Mobile app push notifications](Mobile-App-Push-Notifications-Guide), [Notifications plugin](Notifications-Plugin), [YPT Media mobile app](YPT-Media-Mobile-app).
