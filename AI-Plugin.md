# AI plugin

The AI plugin adds AI tools for your videos: transcription (subtitles), translation, titles/descriptions/keywords, AI images, suggested short clips, dubbing and a viewer [Video Chat](AI-Video-Chat). The plugin is free and included in AVideo, but the AI work is done by the StreamPHP AI service, which you pay with credits in your [Marketplace](https://streamphp.com/marketplace/) wallet.

## Feature requirements

| Feature (tab) | Requirement |
| --- | --- |
| **Transcription** | The [SubtitleSwitcher](SubtitleSwitcher-Plugin) plugin (paid add-on), a self-hosted video (not embedded), and an MP3 version of the video |
| Translation (inside the Transcription tab) | A completed transcription |
| **Basic** (titles, descriptions, meta description, keywords, summary, age rating) | Works from the current title and description; better with a transcription |
| **Image** (AI-generated image from the title and description) | — |
| **Shorts** (suggested clips) | A completed transcription. Saving a clip creates a new video in the background, so the [Scheduler](Scheduler-Plugin) cron job must run |
| Save a short suggestion as a bookmark | [Bookmark](Bookmark-Plugin) plugin |
| **Dubbing** | A video in HLS format and the [VideoHLS](VideoHLS-Plugin) plugin (paid add-on) |
| **Chat** ([Video Chat](AI-Video-Chat)) | Marketplace wallet credits; video without a password |

All features need a valid access token and enough credits in your Marketplace wallet.

## Setting up

1. Sign in to the [AVideo Marketplace](https://streamphp.com/marketplace/) and copy your AI **access token**. Add credits to your Marketplace wallet.
2. In AVideo, go to **Admin Panel → Plugins**, enable **AI**, click **Install tables** if shown, then **Edit parameters**.
3. Paste the token into `AccessToken` and **Save**.
4. Optional: set prices for your users (see [Monetization and pricing](#monetization-and-pricing)).
5. Leave **Auto Process All** (`autoProcessAll`) off until manual requests work. When on, every new video gets a transcription, then the Basic suggestions, then Shorts, automatically. This runs through the [Scheduler](Scheduler-Plugin) cron job and uses credits for every video.
6. Test with one short video (see below).

![Marketplace AI access token](https://github.com/WWBN/AVideo/assets/18009293/52af8647-05f6-4751-92a8-32770aac2c2c)

![AI plugin access-token parameter](https://github.com/WWBN/AVideo/assets/18009293/cd0e8f65-7f24-4802-8b73-0e9b82cbf6fc)

Administrators can always use the AI tools. To allow other users, edit their user group (**Admin Panel → Contents → Users Groups**) and enable the AI permission **Can use AI Suggestions**. Users can then use AI only on videos they can edit.

![User-group permission for AI suggestions](https://github.com/WWBN/AVideo/assets/18009293/1ed8b9b4-c531-486b-8b41-2f24cc93d9f9)

If a request answers "Invalid AccessToken", copy the token again from the Marketplace and save it in the plugin.

## Process a video in the UI

1. Open **My videos**.
2. Find the video and click **AI-Powered**. (If **Show only Video Chat** is on in the plugin, users see only the **Video chat** button.)
3. Create the transcription first, because other tools use it. Or click **Create all** to queue Transcription + Basic + Shorts; they run one after another through the [Scheduler](Scheduler-Plugin) cron job.
4. Review the generated text before you apply it to the video.
5. In the Transcription tab, use **Generate Translations** for other languages.
6. In the **Shorts** tab, review the suggested cuts before saving one.

![AI tools for a video](https://github.com/WWBN/AVideo/assets/18009293/c28a499c-d789-4349-93c4-1089b2d0b558)

## Automatic transcription

The **Transcription** tab turns the speech of a video into a subtitle file.

1. Enable the [SubtitleSwitcher](SubtitleSwitcher-Plugin) plugin. Without it the tab shows "SubtitleSwitcher is required for transcriptions".
2. In **My videos**, click **AI-Powered** on the video and open **Transcription**.
3. Choose the language, or leave **Automatic** to let the AI detect it.
4. Click **Generate Transcription** and wait. You get a message when it is done.
5. The subtitle (`.vtt` file) is added to the player through SubtitleSwitcher, and viewers can turn it on.
6. Optional: click **Generate Translations** to create subtitles in other languages.

Requirements: the video must be self-hosted (uploaded, not embedded) and have an MP3 version; AVideo tries to create the MP3 automatically. If the tab says the MP3 is missing or invalid, the video's audio could not be extracted.

To transcribe every new video automatically, turn on **Auto Process All** (see [Setting up](#setting-up)).

## Monetization and pricing

You can charge your users for each AI request. The money goes from the user's site wallet to the site owner.

1. Enable the [YPTWallet plugin](YPTWallet-Usage).
2. Open **Admin Panel → Plugins → AI → Edit parameters**.
3. Set a price for each service:

| Setting | Charged |
| --- | --- |
| **Price for Basic Service** | Per request (title, description, keywords...) |
| **Price for Transcription Service** | Per request |
| **Price for Translation Service** | Per request |
| **Price for Shorts Service** | Per request |
| **Price per second for Dubbing Service** | Per second of video |

- **0** means free for your users. AI images and the Video Chat are not charged to users.
- If a user does not have enough balance, the request is not made.
- If the YPTWallet plugin is disabled, users are not charged.
- Your own AI costs are paid separately, from your Marketplace wallet.

## Video Chat

Viewers can ask questions about a video and get answers from the AI. See [AI Video Chat](AI-Video-Chat).

## Common questions

**Why is the AI-Powered button missing?** The plugin is disabled, the user's group lacks **Can use AI Suggestions**, or **Show only Video Chat** is on.

**Why did a request fail?** Check the access token, your Marketplace credits, the user's wallet balance, the MP3/audio, and the requirement table above.

**Should generated text be published automatically?** Review it first. Transcriptions, translations, ratings, and metadata can contain mistakes.

**Where can I see current service terms and prices?** Use the [AI service page](https://streamphp.com/marketplace/AI/privacyPolicy.php), or the **Prices, Privacy Policy** tab in the AI window. Prices and service conditions can change.
