# Make money with AVideo

AVideo gives a site owner several ways to earn revenue. You can combine recurring subscriptions, one-time sales, advertisements, donations, AI services, and creator rewards on the same platform.

Browse the [AVideo Marketplace](https://streamphp.com/marketplace/) for available monetization plugins and packages.

## Who receives the money?

AVideo can support both the platform owner and individual content creators, but the administrator decides which plugins, prices, commissions, and withdrawal rules are enabled.

| Income source | Site owner can earn | Creator can earn | Important setup |
| --- | --- | --- | --- |
| Site-wide advertisements | Yes | Only when a creator-sharing feature is configured | Ad provider/account, placements, consent, and content policy |
| Creator overlay advertisement | Commission or indirect platform value | Yes, when allowed/approved | [AD Overlay](AD_Overlay-Plugin) user-ad settings and review |
| Subscription | Yes | Depending on the configured plan/creator model | [Subscription](Subscription-Plugin), wallet/payment, groups, renewal rules |
| Pay-per-view | Yes | Depending on ownership/commission rules | [PayPerView](PayPerView-Plugin), wallet/payment, access duration, refunds |
| Reward per view | Controls budget/commission | Yes, for eligible views | [MonetizeUsers](MonetizeUsers-Plugin), valid-view rules, fraud review |
| Direct external donation link | Normally no automatic platform cut | Creator receives through the outside service | `allowDonationLink` and the creator's trusted donation URL |
| Wallet donation | Can control supported wallet rules | Creator receives supported wallet transfer | `allowWalletDirectTransferDonation`, wallet funds, withdrawal policy |
| AI request | Sets price and margin | Usually a platform service unless another sharing model is configured | [AI](AI-Plugin), provider cost, wallet charge, selling price |

Publish the rule in plain language. A creator should know what counts as revenue, the site's percentage, provider fees, minimum withdrawal, payment schedule, refund/chargeback handling, taxes, and reasons a transaction can be held.

## Choose a revenue model

| Revenue model | Who pays | Best for | Related plugins |
| --- | --- | --- | --- |
| Subscription | Members pay regularly | A library of premium videos or a members-only community | [Subscription](Subscription-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Pay per view | A viewer pays for one video or event | Courses, films, concerts, sports, and special live events | [PayPerView](PayPerView-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Video advertising | Advertisers pay for video impressions | A free, high-traffic catalog | [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) or [AD Server](AD_Server-Plugin) |
| Overlay advertising | Advertisers or creators place an image/code over a video | Sponsorships and creator-controlled advertising | [AD Overlay](AD_Overlay-Plugin) |
| AI services | Users pay for supported AI requests | Transcription, translation, dubbing, and other AI tools | [AI plugin](AI-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Reward creators by views | The platform shares revenue with publishers | Sites that want to attract and retain creators | [MonetizeUsers](MonetizeUsers-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Donations | Fans support a creator or the site | Community, ministry, education, and independent creators | [CustomizeUser](CustomizeUser-Plugin) + [YPTWallet](YPTWallet-Usage) |

## 1. Sell subscriptions

Use the [Subscription plugin](Subscription-Plugin) to sell recurring access. A plan can place paying users in a group that unlocks the correct videos. [YPTWallet](YPTWallet-Usage) manages the balance used by supported payment and monetization features.

Subscriptions are a strong choice when you publish new premium content regularly because they create predictable recurring revenue.

## 2. Sell individual videos and live events

Use [PayPerView](PayPerView-Plugin) for on-demand videos and [PayPerView Live](PayPerView-Live-Plugin) for live events. A viewer pays only for the content they want.

This model works well for a premium film, lesson, conference, concert, or sports broadcast. Combine it with the [Live plugin](Live-Plugin), [VideoHLS](VideoHLS-Plugin), and [AVideo CDN](CDN-Plugin) to create a smooth paid event for a larger audience.

## 3. Earn from advertisements

| Advertising product | What it gives you |
| --- | --- |
| [AD Server](AD_Server-Plugin) | Create and manage your own campaigns and placements. |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Use supported VAST/VMAP video advertising. |
| [AD Overlay](AD_Overlay-Plugin) | Place image or advertising code over the video. |
| [AD_Server_Location](AD_Server_Location-Plugin) | Choose where an AD Server campaign may appear. |
| [AdBlockerDetector](AdBlockerDetector-Plugin) | Ask viewers to allow advertising when a blocker is detected. |

See the [advertising overview](AVideo-Platform-Advertising) before choosing a format.

## 4. Sell AI services

The [AI plugin](AI-Plugin) can charge users through the site wallet for supported AI requests. The site owner chooses the selling price, so the price can include the service cost and a profit margin.

This turns useful tools—such as transcription, translation, dubbing, and metadata assistance—into another revenue stream.

## 5. Share revenue with creators

Use [MonetizeUsers](MonetizeUsers-Plugin) to reward eligible publishers according to supported view rules. Read [how video views are counted](How-Video-Count-Works), then publish clear rules for qualification, fraud review, minimum withdrawal, and platform commission.

Creators can also place their own overlay code when `allowUserAds` is enabled in [AD Overlay](AD_Overlay-Plugin). The optional administrator approval step helps the site owner review the code before it appears.

## 6. Accept donations

### Direct donation link

Enable `allowDonationLink` in [CustomizeUser](CustomizeUser-Plugin). A creator can then add an external donation link to the profile, video page, and channel.

![Donation link on an AVideo page](https://user-images.githubusercontent.com/18009293/130230239-a7a5749e-ecd5-4ee4-8bf2-6383e70d2094.png)

### Wallet donation

Enable `allowWalletDirectTransferDonation` in CustomizeUser to let viewers donate from their AVideo wallet during on-demand or live playback.

![Donation from the AVideo wallet](https://user-images.githubusercontent.com/18009293/179529446-97f05cc4-4a9e-4bef-9c93-297ce09affaf.png)

## A profitable starter combination

| Goal | Recommended combination |
| --- | --- |
| Members-only video library | Subscription + YPTWallet + VideoHLS + CDN Storage |
| Paid live event | Live + PayPerView Live + VideoHLS + AVideo CDN |
| Free site funded by ads | AD Server or GoogleAds IMA + AdBlockerDetector + AVideo CDN |
| Creator platform | MonetizeUsers + AD Overlay + donations + YPTWallet |

CDN Storage adds managed remote capacity, while the CDN can reduce distance and origin load for paying viewers.

## Plan fees and withdrawals

Payment providers normally deduct their own transaction fees. Set prices, creator shares, withdrawal minimums, refunds, taxes, and site commission so the business remains profitable after those costs. Test every payment flow with the provider's test mode before accepting real money.

### Simple profit example

| Customer adds | Example amount received after provider fees | Amount available before your other costs |
| ---: | ---: | ---: |
| US$10 | US$8 | US$8 |

The US$8 figure is only an easy example, not a promised payment-provider fee. Use the real amount deposited by your provider when setting creator shares, withdrawal minimums, and your platform commission.

For more detail, see [options for paying content producers](Options-for-Paying-Content-Producers).

## Common monetization questions

### Can I use more than one revenue model?

Yes. For example, a free catalog can show ads, members can pay a subscription to remove ads/unlock premium videos, and a special live event can still use pay-per-view. Test interactions so a paying customer is not charged twice or shown the wrong access message.

### Does enabling a payment plugin mean money is ready to accept?

No. You still need the provider account, test/live credentials, webhook/signature configuration, permitted currencies/countries, tax/refund policy, and a complete test purchase through access and receipt.

### Does AVideo decide my prices and commissions?

The administrator configures the supported values. Calculate provider fees, infrastructure/CDN/storage cost, taxes, creator share, refunds, and profit before publishing a plan.

### Can creators withdraw the same amount customers paid?

Usually not automatically. Provider fees, refunds, chargebacks, taxes, and platform commission can reduce the available balance. Publish how “gross,” “net,” and “available to withdraw” are calculated.

### How can CDN products help revenue?

[AVideo CDN](CDN-Plugin) can improve delivery beyond one origin server. [CDN Storage](CDN-Storage) adds managed capacity that can support storage-based service tiers.
