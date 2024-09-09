## Introduction

The AI Plugin is at the forefront of transforming video content management and optimization. Utilizing artificial intelligence, it offers services such as automatic transcription, AI-driven meta-information recommendations, translation, and now **AI Dubbing**, significantly improving the SEO, accessibility, and global reach of your video content.

## Key Features:

### Automatic Transcription:
This feature automatically extracts MP3 audio from your video, transcribing the spoken content. This transcription enhances accessibility and improves meta-information recommendations, increasing your video's visibility online.

### AI-Driven Recommendations:
Receive detailed and tailored suggestions for meta-information elements like titles, descriptions, keywords, and summaries. These recommendations, powered by AI, are designed to optimize your content for search engines effectively.

### Translation:
By translating your automatically generated transcriptions into any language, this feature allows your content to reach a global audience, breaking down language barriers and engaging viewers worldwide.

### AI Dubbing (New Feature):
With the **AI Dubbing** feature, you can automatically translate and dub your videos into different languages using artificial intelligence.

> **Important**: The **AI Dubbing feature** is only available for videos encoded in **HLS format** using **Encoder version 6.0** or later, and requires the **VideoHLS Plugin**. Be sure to update your encoder and enable the VideoHLS plugin to use this feature. For more details, refer to the [VideoHLS Plugin Wiki](https://github.com/WWBN/AVideo/wiki/VideoHLS-Plugin#ai-dubbing-integration).

#### Sample Videos with AI Dubbing

Here are some examples of how the AI Dubbing feature works:

- [Sample 1](https://tutorials.avideo.com/video/172/harris-trump-campaign-ahead-of-tuesday-s-abc-news-debate)
- [Sample 2](https://tutorials.avideo.com/video/171/harris-trump-campaign-ahead-of-tuesday-s-abc-news-debate)

### Video Shorts Suggestions:
Introducing the Shorts tab, a feature that suggests optimal cuts for creating video shorts. This tool is invaluable for highlighting engaging segments, ensuring your content captures attention on various platforms. Transcription is a prerequisite for suggesting cuts. Once generated, you can:
- Save the cut as a standalone video in your video library.
- Use the cut name as a bookmark for easy navigation, requiring the installation of the [Bookmark Plugin](https://github.com/WWBN/AVideo/wiki/Bookmark-Plugin).

## Benefits:

The AI Plugin offers numerous advantages, including:

- **Improved SEO**: Optimized meta-information leads to higher search rankings.
- **Increased Accessibility**: Transcriptions, translations, and dubbing make your videos more accessible to diverse audiences.
- **Efficiency**: Automatic processes save time and reduce the need for manual transcription, dubbing, and SEO efforts.
- **Market Expansion**: Translation and dubbing capabilities allow you to reach international audiences, broadening your market reach.

## Video Transcription, Dubbing & Subtitle Integration:

After uploading, the plugin extracts MP3 audio for transcription and saves it as subtitles in VTT format, featuring:
- **One-Time Transcription**: Each video is transcribed once for efficiency.
- **Quality-Dependent Accuracy**: High-quality audio results in more accurate transcriptions.
- **AI Dubbing**: Automatically translates and dubs your video into multiple languages (HLS format required, VideoHLS Plugin necessary).

Ensure the [SubtitleSwitcher Plugin](https://github.com/WWBN/AVideo/wiki/Video-Transcription-for-the-SubtitleSwitcher-Plugin) is installed for subtitle integration.

## Monetization and Pricing:

- **Cost of AI Requests**: Each AI request, including transcription, translation, and dubbing, incurs a cost, which can be determined by the site administrator. Users will be charged for these requests using the funds available in their site wallets.
- **Monetization Opportunity**: Site administrators can set higher prices for AI requests, thereby generating revenue from users who utilize these AI services.
- **Integration with Payment Gateways**: Site administrators can integrate with PayPal or Stripe to enable users to fund their wallets. These funds can then be used to pay for AI requests.
  - For wallet configuration, please visit [YPTWallet Usage](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage).
  - For PayPal configuration, refer to the [PayPalYPT Plugin](https://github.com/WWBN/AVideo/wiki/PayPalYPT-Plugin).
  - For Stripe configuration, consult the [StripeYPT Plugin](https://github.com/WWBN/AVideo/wiki/StripeYPT-Plugin).

To enable regular users to utilize the AI, you must grant permission within a user group:

1. Edit or create a user group and select the option "Can use AI Suggestions."
2. Once this option is enabled, all users within that user group will have access to the AI functionality.

![chrome-capture-2024-2-14 (1)](https://github.com/WWBN/AVideo/assets/18009293/1ed8b9b4-c531-486b-8b41-2f24cc93d9f9)

For more details about user groups, please refer to the [user groups documentation](https://github.com/WWBN/AVideo/wiki/Create-non-public-videos-and-deal-with-user-groups).

Additionally, you can utilize the PayPerView (PPV) Plugin ([documentation](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin)) or the Subscription Plugin ([documentation](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin)) to automatically assign users to a user group upon payment.

## How to Use:

### Setting Up:
1. Register for a marketplace account at [YouPHPTube Marketplace](https://youphp.tube/marketplace/).
2. Add funds to your wallet as detailed [here](https://github.com/WWBN/AVideo/wiki/Add-Credits-for-CDN-Services). CDN and AI credits are unified.
3. Obtain your Access Token from the marketplace's AI section (Image 3).
4. Input the Access Token into the AI plugin parameters (Image 4).

##### Image 3 
![image](https://github.com/WWBN/AVideo/assets/18009293/52af8647-05f6-4751-92a8-32770aac2c2c)

##### Image 4 
![image](https://github.com/WWBN/AVideo/assets/18009293/cd0e8f65-7f24-4802-8b73-0e9b82cbf6fc)

### Making AI Requests:
1. In the video manager, select the "AI-Powered" button for your video.
2. In the basic tab, generate recommendations for Titles, Descriptions, Meta Descriptions, Keywords, Summary, and Rating.
3. Use the Transcription tab to produce AI transcriptions. This is recommended before generating basic tab recommendations.
4. After transcription, generate translations or dubs in the Transcription tab by selecting a language and clicking on "Generate Translations" or "Generate Dubbing."

![chrome-capture-2024-2-11 (1)](https://github.com/WWBN/AVideo/assets/18009293/c28a499c-d789-4349-93c4-1089b2d0b558)

For detailed pricing, visit [AI Services Pricing](https://youphp.tube/marketplace/AI/privacyPolicy.php).

## Conclusion:

The AI Plugin is indispensable for enhancing the visibility, accessibility, and global reach of video content. Its automated features simplify video transcription, SEO optimization, translation, and now AI-powered dubbing, making it a valuable tool in today's digital content landscape.

> **Reminder**: The AI Dubbing feature is only available for videos encoded in **HLS format** using **Encoder version 6.0** or later, and requires the **VideoHLS Plugin**. For more details, refer to the [VideoHLS Plugin AI Dubbing Integration](https://github.com/WWBN/AVideo/wiki/VideoHLS-Plugin#ai-dubbing-integration).
