Monetizing Your Video Site: Two Options for Paying Content Producers

If creators publish on your site, there are two ways to get money to them.

## Option 1: Direct Monetization

Viewers pay the creator directly, into the creator's own payment account. In AVideo this exists only for [PayPerView](PayPerView-Plugin) with Stripe:

1. In the PayPerView parameters, turn on `usersCanCreatePPVPlans` and `allowStripe`.
2. Each creator opens **Edit PayPerView** (left menu), tab **Payment Configurations**, and enters their own Stripe keys.
3. Viewers who buy that creator's PPV videos pay into the creator's Stripe account.

Pros:

- The creator receives the money directly.
- You do not handle the creator's money, fees or withdrawals.

Cons:

- Each creator needs a Stripe account and must create and paste API keys, which needs some technical knowledge.
- You do not receive a share of these sales. You could charge creators in another way (for example a subscription).

## Option 2: Internal Wallet System

Viewers pay **you** (into your PayPal, Stripe or other gateway account) to add funds to their [wallet](YPTWallet-Usage). When they buy content, the money moves between wallets inside AVideo, and creators later ask you to withdraw their balance.

Pros:

- Creators do not need any payment account or API key.
- You can keep a share: the admin split of [PayPerView](PayPerView-Plugin) plans, the admin cut of [FansSubscriptions](FansSubscriptions-Plugin), and the site cut on each withdrawal.
- Creators request withdrawals from their wallet (see [Withdrawl funds](YPTWallet-Usage#withdrawl-funds)).

Cons:

- You receive the money, so you deal with gateway fees, refunds and taxes.
- You must pay creators yourself. Only PayPal can pay them automatically (PayPal Payouts). With any other method, you send the money outside AVideo and then mark the request as paid in **Pending Requests**.

# Summary

Direct monetization is simpler for you but needs Stripe and technical skills from every creator, and you earn nothing from it. The internal wallet works with every gateway and lets you keep a share, but you handle the money and the payouts.

## Pros of Direct Monetization and Internal Wallet System

|                                       | Direct Monetization | Internal Wallet System |
|---------------------------------------|---------------------|------------------------|
| Creator receives the payment directly  | :white_check_mark:   |                        |
| You do not handle creators' money      | :white_check_mark:   |                        |
| Creators need no API keys              |                     | :white_check_mark:      |
| Site owner can keep a percentage       |                     | :white_check_mark:      |
| Creators can request a withdrawal      |                     | :white_check_mark:      |
| Works with every gateway               |                     | :white_check_mark:      |

## Cons of Direct Monetization and Internal Wallet System

|                                       | Direct Monetization | Internal Wallet System |
|---------------------------------------|---------------------|------------------------|
| Technical knowledge required from creators | :heavy_check_mark: |                        |
| Only for PayPerView with Stripe        | :heavy_check_mark:   |                        |
| No share for the site owner            | :heavy_check_mark:   |                        |
| You deal with taxes and gateway fees   |                     | :heavy_check_mark:      |
| Manual payouts (except PayPal Payouts) |                     | :heavy_check_mark:      |
