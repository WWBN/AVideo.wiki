### # Advertisements

#### Monetization with AI (For Site Owners)
You can monetize through AI requests using the [AI Plugin](https://github.com/WWBN/AVideo/wiki/AI-Plugin). Each AI request carries a cost, which provides a revenue stream for site admins. Users are charged through their site wallets, allowing admins to set higher prices and generate additional income from these AI services.

#### Image Ads (For Site Owners)
The default ad system uses Google AdSense, but other ad providers are supported. You can add your ad code in the Sites configuration menu under **Script Code -> Google Ad Sense**. Ads will appear on the top and right sides of the video list, similar to YouTube.

#### Video Ads (For Site Owners)
Video ads can be provided via VAST/VPAID ad systems like [GoogleAds_IMA](https://github.com/WWBN/AVideo/wiki/Plugin:-GoogleAds_IMA---Videos-Ads-on-your-page), or you can serve your own video ads using the [AD_Server Plugin](https://github.com/WWBN/AVideo/wiki/Ad-Server-Plugin).

#### Video Overlay Ads (For Site Owners)
These are image ads that appear over videos, with a close button for users to hide the ad. You can use the [AD_Overlay Plugin](https://github.com/WWBN/AVideo/wiki/AD_Overlay-Plugin).

Learn more about advertising [here](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-Advertising).

---

### # Paid Content

#### 1. Subscription (For Site Owners and Content Creators)
You can provide subscription-based access to content using the following plugins:
- [Subscription Plugin](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin)
- [YPTWallet Plugin](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage)

This setup allows users to pay a recurring fee for content access, benefiting both site owners and content creators.

#### 2. PayPerView (For Site Owners and Content Creators)
With the PayPerView model, users pay per content view. This is facilitated by:
- [PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin)
- [YPTWallet Plugin](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage)

This allows both site owners and content creators to earn from individual video purchases.

---

### # How Your Video Publishers Can Make Money (Content Creators)

Refer to [this documentation](https://github.com/WWBN/AVideo/wiki/Options-for-Paying-Content-Producers) to learn about monetization for content creators. Below are the available options:

#### Reward per View (For Content Creators)
Content creators can be rewarded based on the number of views. A system is in place to detect and avoid fake views. Check out the [view count process](https://github.com/WWBN/AVideo/wiki/How-Video-Count-Works).

Plugins required:
- [MonetizeUsers Plugin](https://github.com/WWBN/Avideo/wiki/MonetizeUsers-Plugin)
- [YPTWallet Plugin](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage)

#### Ad Overlay per User (For Content Creators)
Content creators can add their own ad codes using the [AD_Overlay Plugin](https://github.com/WWBN/AVideo/wiki/AD_Overlay-Plugin). This allows content creators to earn from ads they place over their videos.

---

### # Donations (Content Creators)

#### Direct Donation Links (For Content Creators)
Users can add donation links to their profiles by enabling the **allowDonationLink** option in the CustomizeUser plugin. This will allow content creators to share donation links on their video pages and channels. Example: [SeekingTheTruth donation link](https://mytipjar.org/SeekingTheTruth).

![Donation Link](https://user-images.githubusercontent.com/18009293/130230239-a7a5749e-ecd5-4ee4-8bf2-6383e70d2094.png)

Currently, the platform does not take a cut from donations, but site owners can add their own donation links if needed.

#### Wallet-Based Donations (For Site Owners and Content Creators)
A donation button can be added to all videos and live streams, allowing users to donate using their wallet balance. To enable this, check the `allowWalletDirectTransferDonation` option in the CustomizeUser plugin.

![Wallet Donation](https://user-images.githubusercontent.com/18009293/179529446-97f05cc4-4a9e-4bef-9c93-297ce09affaf.png)

---

### # Withdrawal Requests (For Site Owners)

#### Payment Gateway Fees
When users credit their wallets (e.g., via PayPal or Stripe), transaction fees apply. For instance, if a user credits $10, you may only receive $8 after fees. It’s important to adjust your withdrawal policies to account for these fees, including the site’s commission.

---

### # Monetization Overview

#### Content Creators:
- **Monetization Methods**: Pay-per-view, subscriptions, ad overlays, donations, and rewards per view.
- **Key Plugins**: PayPerView, Subscription, MonetizeUsers, AD_Overlay, YPTWallet.

#### Site Owners:
- **Monetization Methods**: AI monetization, video/image ads, video overlay ads, VAST/VPAID ads, wallet-based donations, and site commissions on transactions.
- **Key Plugins**: AI Plugin, AD_Overlay, GoogleAds_IMA, AD_Server, YPTWallet.

Both content creators and site owners can benefit from various revenue streams, but site owners control platform-wide monetization, while content creators focus on individual content.

| **Monetization Method**            | **For**             | **Description**                                                                                           | **Link to Topic**                                                                                       |
|------------------------------------|---------------------|-----------------------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------------|
| **AI Monetization**                | Site Owners         | Monetize through AI requests where users are charged via the site wallet, allowing overpricing for profit. | [Monetization with AI](#monetization-with-ai)                                                            |
| **Image Ads**                      | Site Owners         | Use Google AdSense or other providers to display image ads on the site.                                     | [Image Ads](#image-ads)                                                                                   |
| **Video Ads (VAST/VPAID)**         | Site Owners         | Display video ads using third-party ad systems like GoogleAds_IMA or your own video ads.                    | [Video Ads](#video-ads)                                                                                   |
| **Video Overlay Ads**              | Site Owners         | Ads displayed over videos with a close button for users to hide.                                            | [Video Overlay Ads](#video-overlay-ads)                                                                   |
| **Subscription Model**             | Content Creators & Site Owners | Charge users a recurring fee for accessing paid content.                                                   | [Subscription](#1---subscription)                                                                         |
| **PayPerView Model**               | Content Creators & Site Owners | Charge users for each piece of content they want to access.                                                | [PayPerView](#2---payperview)                                                                             |
| **Reward per View**                | Content Creators    | Reward content creators based on the number of views their videos receive.                                  | [Reward per view](#reward-per-view)                                                                       |
| **Ad Overlay per User**            | Content Creators    | Allow content creators to add their own ad codes for video overlays.                                        | [Ad Overlay per User](#use-the-ad_overlay-plugin-per-user)                                                |
| **Direct Donations**               | Content Creators    | Content creators can add a donation link to their videos and channels.                                      | [Direct Donation Links](#direct-donation-links-for-content-creators)                                      |
| **Wallet-Based Donations**         | Content Creators & Site Owners | Users can donate directly from their wallet balance during VOD or live streams.                            | [Wallet-Based Donations](#wallet-based-donations-for-site-owners-and-content-creators)                    |
| **Withdrawal Requests**            | Site Owners         | Site owners can set withdrawal policies and handle fees from payment gateways.                              | [Withdrawal Requests](#withdrawal-requests-for-site-owners)                                               |
