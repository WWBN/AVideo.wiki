# Make money with AVideo

AVideo has several ways to earn money: subscriptions, pay-per-view, ads, AI services, donations, and rewards for creators. You can use several of them on the same site.

Most of them use the [wallet](YPTWallet-Usage): users add money with a payment gateway ([PayPal](PayPalYPT-Plugin), [Stripe](StripeYPT-Plugin), [Authorize.Net](AuthorizeNet-Plugin), [Razorpay](RazorPayYPT-Plugin), [Bitcoin](BTCPayments-Plugin)), then spend their balance on your site. Set up the wallet and one gateway first.

Paid add-ons mentioned here are available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

The **Monetize** section of the Admin Panel gives quick access to three of them: **Site Advertisement with VAST Video ads** (AD_Server), **Pay User per Video View** (MonetizeUsers and wallet) and **Create Subscription Plans** (Subscription).

## Who receives the money?

The real money always arrives in **your** gateway account. Inside AVideo, balances move between wallets. Creators get their share by asking for a [withdrawal](YPTWallet-Usage#withdrawl-funds).

| Income source | Site owner | Creator | Plugin |
| --- | --- | --- | --- |
| Subscription | Receives the plan price | No | [Subscription](Subscription-Plugin) (paid) |
| Pay-per-view | Receives the admin split of each sale | Receives the rest (on their videos) | [PayPerView](PayPerView-Plugin) (paid) |
| Fan subscription | Receives the admin cut | Receives the rest | [FansSubscriptions](FansSubscriptions-Plugin) (paid) |
| Ads | Paid by your ad network | Only with their own approved ad code | [Advertising overview](AVideo-Platform-Advertising) |
| Reward per view | Pays the rewards from the site owner's wallet | Receives a fixed amount per qualifying view | [MonetizeUsers](MonetizeUsers-Plugin) (free) |
| Wallet donation | Nothing | Receives the whole donation | [CustomizeUser](CustomizeUser-Plugin) + [YPTWallet](YPTWallet-Usage) |
| External donation link | Nothing | Receives it outside AVideo | [CustomizeUser](CustomizeUser-Plugin) |
| AI request | Sets the price paid by the user | No | [AI](AI-Plugin) |

Write down your rules in plain words for your creators: the site's percentage, minimum withdrawal, how and when you pay, and refunds.

## Choose a revenue model

| Revenue model | Who pays | Good for | Plugins |
| --- | --- | --- | --- |
| Subscription | Members pay every period | A library of premium videos | [Subscription](Subscription-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Pay per view | A viewer pays for one video or live | Films, courses, events | [PayPerView](PayPerView-Plugin), [PayPerView Live](PayPerView-Live-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Video ads | Advertisers, through your ad network | A free catalog with many visitors | [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) or [AD Server](AD_Server-Plugin) |
| Banner and overlay ads | Advertisers, through your ad network or sponsors | Any free site | [ADs](ADs-plugin), [AD Overlay](AD_Overlay-Plugin) (deprecated) |
| AI services | Users pay per AI request | Transcription, translation and other AI tools | [AI plugin](AI-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Reward creators by views | You pay creators | Attracting creators | [MonetizeUsers](MonetizeUsers-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Donations | Fans support a creator | Communities, independent creators | [CustomizeUser](CustomizeUser-Plugin) + [YPTWallet](YPTWallet-Usage) |
| Gifts | A user pays a plan for someone else | Sites with Subscription or PPV | [Gift](Gift-Plugin) (paid) |

## 1. Sell subscriptions

The [Subscription plugin](Subscription-Plugin) sells plans that put paying users in user groups for a period. Videos in those groups can be watched only by members. Plans renew automatically from the user's wallet.

## 2. Sell individual videos and live events

Use [PayPerView](PayPerView-Plugin) for videos and [PayPerView Live](PayPerView-Live-Plugin) for lives. The viewer pays once for a limited access time.

## 3. Earn from advertisements

| Advertising plugin | What it gives you |
| --- | --- |
| [ADs](ADs-plugin) | Banners (AdSense code or your images) in fixed places on your pages |
| [AD Overlay](AD_Overlay-Plugin) | Ad code over the video (deprecated) |
| [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) | Video ads from any VAST/VMAP ad network |
| [AD Server](AD_Server-Plugin) | Your own videos as video ads, with campaigns |
| [AD_Server_Location](AD_Server_Location-Plugin) | Shows an AD Server campaign only in chosen countries |
| [AdBlockerDetector](AdBlockerDetector-Plugin) | Blocks the site for visitors with an ad blocker |

See the [advertising overview](AVideo-Platform-Advertising) before choosing.

## 4. Sell AI services

The [AI plugin](AI-Plugin) charges users from their wallet for AI requests. You choose the price, so it can include the service cost and your margin.

## 5. Share revenue with creators

- [MonetizeUsers](MonetizeUsers-Plugin) pays creators a fixed amount per qualifying view. Read [how video views are counted](How-Video-Count-Works).
- [PayPerView](PayPerView-Plugin) and [FansSubscriptions](FansSubscriptions-Plugin) let creators sell their own content, with a share for the site.
- [ADs](ADs-plugin) and [AD Overlay](AD_Overlay-Plugin) (deprecated) can let creators show their own ads on their videos.

See also [options for paying content producers](Options-for-Paying-Content-Producers).

## 6. Accept donations

### Direct donation link

Turn on `allowDonationLink` in [CustomizeUser](CustomizeUser-Plugin). Each creator can then enter a **Donation Link** (for example a PayPal.me page) in **My Account**. A donation button (`donationButtonLabel`, default **Donation**) appears next to their videos. The money goes directly to the creator, outside AVideo.

To allow only some creators, set **Who can use the Donation Link** to **Selected user groups** and give the permission **Can use Donation Link** to their user groups (see [Permissions plugin](Permissions-Plugin)). Admins can always use it.

![Donation link on an AVideo page](https://user-images.githubusercontent.com/18009293/130230239-a7a5749e-ecd5-4ee4-8bf2-6383e70d2094.png)

### Wallet donation

Turn on `allowWalletDirectTransferDonation` in CustomizeUser so logged-in viewers can donate from their wallet to the creator of a video or live. See [Donation from wallet](YPTWallet-Usage#donation-from-wallet).

![Donation from the AVideo wallet](https://user-images.githubusercontent.com/18009293/179529446-97f05cc4-4a9e-4bef-9c93-297ce09affaf.png)

## Plan fees and withdrawals

Payment gateways keep a fee on each payment, but the user's wallet receives the full amount. Set your prices, splits and the withdrawal site cut (`withdrawFundsSiteCutPercentage` in YPTWallet, default 10%) so you still earn after those fees. Test every payment flow in the gateway's test mode before accepting real money.

## Common monetization questions

### I added Stripe (or PayPal). How do I start selling?

The gateway only collects the money. To sell something:

1. Enable [YPTWallet](YPTWallet-Usage) and turn on the gateway's option in it (for Stripe, `enablePlugin_YPTWalletStripe`).
2. Enable the plugin that sells: [Subscription](Subscription-Plugin) for memberships, [PayPerView](PayPerView-Plugin) for single videos, [PayPerView Live](PayPerView-Live-Plugin) for live events.
3. Create a plan and link it to the videos or to a user group.
4. Buy it with a normal test account before telling your users.

[Choose who can watch](Video-Access-and-Payment-Guide) shows each setup step by step.

### How do I make premium accounts that can upload or go live?

Sell a [Subscription](Subscription-Plugin) plan that adds buyers to a user group, and give that group the **Upload Videos** and **Live Stream** permissions ([Permissions plugin](Permissions-Plugin)). Set **Authenticated users can upload videos** to **No** so other users cannot upload. See [User permissions](Users-Permissions).

### Stripe is not available in my country. What can I use?

[PayPal](PayPalYPT-Plugin), [Authorize.Net](AuthorizeNet-Plugin), [Razorpay](RazorPayYPT-Plugin), [Bitcoin](BTCPayments-Plugin), or manual add-funds requests (for example bank transfers) in [YPTWallet](YPTWallet-Usage). All of them fill the same wallet.

### Can I use more than one revenue model?

Yes. For example, free videos can show ads, members can pay a subscription (subscribers see no ads on their plan's videos), and a special live can use pay-per-view. Test with normal user accounts so a customer is not charged twice or shown the wrong message.

### Does enabling a payment plugin mean money is ready to accept?

No. You also need your gateway account and keys, the gateway's webhook (see each gateway's page), the matching option in YPTWallet, and a complete test payment.

### Can creators withdraw the same amount customers paid?

Not always. The site's share (plan split, admin cut) and the withdrawal site cut are deducted. Explain to creators how their balance is calculated.
