# AI plugin

The AI plugin can request titles, descriptions, keywords, summaries, transcription, translation, dubbing, and suggested short clips for a video. Requests use the configured Marketplace AI service and may consume credit.

## Feature requirements

| Feature | Requirement |
| --- | --- |
| Metadata suggestions | Valid access token and sufficient service credit |
| Transcription | Usable video audio |
| Translation | A completed transcription |
| Dubbing | HLS video, VideoHLS plugin, and Encoder 6.0 or later |
| Short suggestions | A completed transcription |
| Save a suggestion as a bookmark | Bookmark plugin |
| [Video Chat](AI-Video-Chat) for viewers | Marketplace wallet credits; video without a password |

## Configure it in the UI

1. Sign in to the [AVideo Marketplace](https://streamphp.com/marketplace/) and obtain the AI access token.
2. In AVideo, open **Admin → Plugins → AI → parameters**.
3. Paste the token into `AccessToken`.
4. Review the prices shown to users for each AI operation. A value entered here is charged through the site wallet.
5. Leave `autoProcessAll` disabled until manual requests work reliably; enabling it processes supported tasks for every new video.
6. Save and test with one short, non-sensitive video.

![Marketplace AI access token](https://github.com/WWBN/AVideo/assets/18009293/52af8647-05f6-4751-92a8-32770aac2c2c)

![AI plugin access-token parameter](https://github.com/WWBN/AVideo/assets/18009293/cd0e8f65-7f24-4802-8b73-0e9b82cbf6fc)

To allow non-administrators to use it, edit the appropriate user group and enable **Can use AI Suggestions**.

![User-group permission for AI suggestions](https://github.com/WWBN/AVideo/assets/18009293/1ed8b9b4-c531-486b-8b41-2f24cc93d9f9)

## Process a video in the UI

1. Open **Video Manager**.
2. Find the video and select **AI-Powered**.
3. Create the transcription first when later operations depend on it.
4. Review generated text before applying it to the video.
5. Use the transcription area to request a translation or dub.
6. Use the Shorts area to review suggested cuts before saving one.

![AI tools for a video](https://github.com/WWBN/AVideo/assets/18009293/c28a499c-d789-4349-93c4-1089b2d0b558)

## Monetization and pricing

You can charge your users for each AI request. The money goes from the user's site wallet to the site owner.

1. Enable the [YPTWallet plugin](YPTWallet-Usage).
2. Open **Admin → Plugins → AI → parameters**.
3. Set a price for each service:

| Setting | Charged |
| --- | --- |
| **Price for Basic Service** | Per request (title, description, keywords...) |
| **Price for Transcription Service** | Per request |
| **Price for Translation Service** | Per request |
| **Price for Shorts Service** | Per request |
| **Price per second for Dubbing Service** | Per second of video |

- **0** means free for your users.
- If a user does not have enough balance, the request is not made.
- Your own AI costs are paid separately, from your Marketplace wallet.

## Video Chat

Viewers can ask questions about a video and get answers from the AI. See [AI Video Chat](AI-Video-Chat).

## Common questions

**Why is the AI-Powered button missing?** The plugin, token, permission, or user wallet requirement is not ready for that account.

**Why did a request fail?** Check service credit, the user's wallet balance, token validity, audio availability, and the requirement table above.

**Should generated text be published automatically?** Review it first. Transcriptions, translations, ratings, and metadata can contain mistakes.

**Where can I see current service terms and prices?** Use the [AI service page](https://streamphp.com/marketplace/AI/privacyPolicy.php). Prices and service conditions can change.
