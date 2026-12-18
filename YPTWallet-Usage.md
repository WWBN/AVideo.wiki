The YPTWallet plugin gives every user an account balance on your site. Users add money with a payment gateway, then spend it on paid features: [Subscription](Subscription-Plugin) plans, [PayPerView](PayPerView-Plugin) videos, [FansSubscriptions](FansSubscriptions-Plugin), [Gift](Gift-Plugin)s, AI services and donations. Creators can also receive money in their wallet (sales, donations, [rewards per view](MonetizeUsers-Plugin)) and ask you to withdraw it. YPTWallet is free.

The real money is paid into **your** payment account (PayPal, Stripe...). The wallet is the balance AVideo keeps for each user.

For a buyer walkthrough, see the [rental checkout](Video-Access-and-Payment-Guide#what-the-buyer-does) and [subscription checkout](Video-Access-and-Payment-Guide#what-a-non-member-sees), including real Stripe test confirmations. A gateway approval, wallet credit and content activation are separate stages. Use **Check payment status** when offered and inspect **History** before paying again; a credited balance alone is not a rental receipt.

## How the money moves

| Action | Wallet movement |
| --- | --- |
| A user adds funds with a gateway | The user's wallet goes up. The money arrives in your gateway account. |
| A user buys a Subscription plan | The price moves from the user's wallet to the site owner's wallet. |
| A user buys a PayPerView video | The price moves to the video owner's wallet; the plan's admin share then moves to the site owner. |
| A user donates from the wallet | The amount moves to the creator's wallet. |
| A creator withdraws | The amount moves to the site owner's wallet as a pending request. You pay the creator outside AVideo (or PayPal pays automatically). |

The "site owner" wallet is the user ID in `manualWithdrawFundsTransferToUserId` (default `1`, usually the first admin). Keep `manualAddFundsTransferFromUserId` set to the same user.

## Set up the wallet

1. Go to **Admin Panel → Plugins**, enable **YPTWallet** and click **Install tables**.
2. Go to **Admin Panel → Settings → Payments Settings** and set `currency` (for example `USD`), `currency_symbol` (for example `$`) and `decimalPrecision` (2 for most currencies).
3. Enable and configure at least one payment gateway plugin, then turn on its matching option in the YPTWallet parameters (**Admin Panel → Plugins → YPTWallet → Edit parameters**):

| Gateway plugin | YPTWallet option to turn on |
| --- | --- |
| [PayPalYPT](PayPalYPT-Plugin) | `enablePlugin_YPTWalletPayPal` |
| [StripeYPT](StripeYPT-Plugin) | `enablePlugin_YPTWalletStripe` |
| [AuthorizeNet](AuthorizeNet-Plugin) | `enablePlugin_YPTWalletAuthorizeNet` |
| [BTCPayments](BTCPayments-Plugin) | `enablePlugin_YPTWalletBTC` |
| [RazorPayYPT](RazorPayYPT-Plugin) | `enablePlugin_YPTWalletRazorPay` (check **Show Experimental Options**) |

4. On the YPTWallet row, click **Test Payments** to check the payment buttons.

Users open their wallet from the wallet button in the top menu (`showWalletOnTopMenu`) or from a tab in **My Account** (`showWalletOnProfile`). The menu has **Add Funds**, **Withdraw Funds**, **Transfer Funds**, **History** and **Configuration**. Admins also see **Manage Wallets** (see and edit any balance) and **Pending Requests**.

The **Wallet Exports** button on the YPTWallet row downloads transactions and balances as CSV or PDF.

### 💰 **Adding Funds**

**Automatic (gateway):** the user opens **Add Funds**, chooses an amount and pays with one of the enabled gateways. The balance is added when the gateway confirms the payment. The amounts offered come from `addFundsOptions` (default `[5,10,20,50]`).

**Manual (for example a bank transfer):** turn on `enableManualAddFundsPage` (advanced option). The user tells you how much they paid and adds **Information**. You receive an e-mail at `manualAddFundsNotifyEmail` and the request appears in **Pending Requests**. When you set it to success, the amount moves from the site owner's wallet to the user, so the site owner's wallet must have enough balance (set it in **Manage Wallets**).

Texts you can change: `wallet_button_title`, `add_funds_text`, `add_funds_success_success`, `add_funds_success_cancel`, `add_funds_success_fail`, `manualAddFundsMenuTitle`, `manualAddFundsPageButton`.

## Withdrawl funds

Users can ask to take money out of their wallet (for example creators who earned money on your site).

**Manual withdrawals** (`enableManualWithdrawFundsPage`, on by default):

1. The user opens **Withdraw Funds**, picks an amount (the list comes from `withdrawFundsOptions`) and writes in **Information** where to send the money. The page shows the **Fee** and the **Final** amount.
2. The full amount leaves the user's wallet right away and the request appears as pending in **Pending Requests**.
3. You pay the **Final** amount outside AVideo (bank, PayPal...), then mark the request as success.
4. If you cancel the request, the amount goes back to the user's wallet.

**Withdraw Funds Site Cut Percentage** (`withdrawFundsSiteCutPercentage`, default 10%) is the fee kept by the site on each withdrawal, for example to cover gateway fees.

If `CryptoWalletEnabled` is on, users can save a crypto wallet address (named by `CryptoWalletName`) in the wallet **Configuration**, and it is added to their requests.

**Automatic withdrawals with PayPal** (`enableAutoWithdrawFundsPagePaypal`, off by default):

- Your PayPal account must be approved for PayPal Payouts, and [PayPalYPT](PayPalYPT-Plugin) must be configured.
- Each user must enter a **PayPal payout email** in **My Account**.
- The money is sent immediately when the user asks, without your review.

Texts you can change: `withdraw_funds_text`, `withdraw_funds_success_success`, `withdraw_funds_success_fail`, `manualWithdrawFundsMenuTitle`, `manualWithdrawFundsPageButton`.

## Transfer funds

Users can send part of their balance to another user (**Transfer Funds**, by username or e-mail). Turn on `hideTransferFunds` to hide this option.

## Donation from wallet

Viewers can donate from their wallet to the creator of a video or live. This is set up in the [CustomizeUser plugin](CustomizeUser-Plugin) (**Admin Panel → Plugins → CustomizeUser → Edit parameters**):

| Option | What it does |
| --- | --- |
| `allowWalletDirectTransferDonation` | Shows a wallet button by the player and in the local Chat2 header (off by default) |
| `donationWalletButtonLabel` | Button text (default **Donate from your wallet**) |
| `UsersCanCustomizeWalletDirectTransferDonation` | Creators get a **Donations Options** tab in **My Account** to create their own buttons (value, label, thank-you message, flying icon) |
| `defaultDonationMessage` | Prefills the optional message. The viewer can change or clear it. |
| `disableCaptchaOnWalletDirectTransferDonation` | Removes the captcha from the donation form |

### Send a donation

1. Sign in and select **Donate from your wallet** by the player or the **heart** at the top of the chat. Check the channel name and your wallet balance. On your own channel, the form is a preview.
2. Pick a suggested amount or enter your own. Picking an amount only fills in the form. You can change or clear the message. **Your name, amount and message may be public in the chat and recording.**
3. Enter the verification code if requested. Check the total on **Confirm donation** and press it once. **Donation sent!** shows the amount and your updated balance.

If the connection drops before confirmation, check your wallet history before trying again. The full amount goes to the creator's wallet. The creator can [withdraw the funds](#withdrawl-funds).

### Set up your channel's thank-you

When customization is enabled, open **My Account → Donations Options**. Each suggested amount can have a label, a thank-you and a flying icon. Use `{user}` for the viewer's name and `{value}` for the formatted donation. For example, `Thank you, {user}, for supporting us with {value}!` The icon also works with the standard thank-you when the custom text is blank. Without custom amounts, the form suggests 2, 5, 10 and 25 in the site's wallet currency.

See [how a donation appears in the live chat and replay](Chat2-Plugin#donations-in-the-chat).

### 💲 **Virtual Currency**

You can show balances in a virtual currency (for example hearts) instead of money.

- `virtual_currency_enable`: turn it on (off by default).
- `virtual_currency` and `virtual_currency_symbol`: name and symbol (default `HEART` and `❤`).
- `virtual_currency_exchange_rate`: how many virtual units the user gets for 1 unit of real money added (default `2`).
- `virtual_currency_decimalPrecision`: decimals shown for the virtual currency.

### 🔧 **Additional Configuration Options**

| Option | What it does |
| --- | --- |
| `showWalletOnlyToAdmin` | **Show Wallet to Admin and selected user groups**: only admins and user groups with the permission **Can see wallet** ([Permissions plugin](Permissions-Plugin)) see the wallet |
| `showWalletOnProfile` | Shows the wallet as a tab in **My Account** |
| `showWalletOnTopMenu` | Shows the wallet button in the top menu |
| `hideConfiguration` | Hides the **Configuration** item of the wallet menu |
| `enableAutomaticAddFundsPage` | Shows **Add Funds** (gateway payments) |

### 🔔 **Important Note on Payment Gateway Fees**

When a user adds funds, the full amount is added to the wallet, but the gateway (PayPal, Stripe...) keeps a fee. For example, a user who adds $10 sees $10 in the wallet, while you receive $10 minus the gateway fee. Plan your prices, plan splits and the withdrawal site cut with this in mind.

## Common questions

| Problem | What to check |
| --- | --- |
| No payment button on **Add Funds** | Is the gateway plugin enabled and is its `enablePlugin_YPTWallet...` option on? |
| The user paid but the balance did not change | Check the gateway's webhook/IPN (see the gateway's page) and the AVideo log. |
| A manual add-funds approval fails | The site owner's wallet does not have enough balance. |
| A user cannot see the wallet | Check `showWalletOnlyToAdmin` and the **Can see wallet** permission. |
| **Add Funds** with PayPal shows an error 500 | Update AVideo (PayPalYPT is included in it) and click **Clear Cache Directory**. The real cause is in the server's PHP error log ([How to find errors](How-to-find-errors-on-AVideo-Platform)). |
| A subscription was paid from the wallet instead of the card | Expected. When the buyer already has enough balance, the plan page shows **Choose this plan** and takes the price from the wallet; no card is charged. When the period ends, the plan renews from the wallet if the balance is enough. Card/PayPal recurring buttons appear only when the balance is lower than the price. |
| The wallet shows the full amount, not the amount minus the gateway fee | Expected; see the note on gateway fees above. |
| Can I pay the AVideo CDN or AI services with my site's wallet? | No. Your site's wallet holds your users' balances. The CDN and AI services are paid from your own marketplace balance ([CDN credit](Add-Credits-for-CDN-Services), [AI plugin](AI-Plugin)). |
