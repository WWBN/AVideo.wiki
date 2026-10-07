# PayPalYPT plugin

PayPalYPT lets users pay with PayPal: to add funds to their [wallet](YPTWallet-Usage) and to pay recurring [Subscription](Subscription-Plugin) plans. It can also pay creators' withdrawals automatically (PayPal Payouts). The plugin is free and needs the YPTWallet plugin.

Start with PayPal **sandbox** (test) credentials and test the whole flow before you accept real money.

## Configure it in the UI

1. In the [PayPal Developer Dashboard](https://developer.paypal.com/dashboard/applications/), create an app (first in **Sandbox** mode).

![Create a PayPal application](https://user-images.githubusercontent.com/18009293/156456090-12b42707-1b8d-457c-859e-c64ec2bf8c37.gif)

2. Copy its **Client ID** and **Secret**.
3. In AVideo, go to **Admin Panel → Plugins**, enable **PayPalYPT**, click **Install tables**, then **Edit parameters**. (The same options are also in **Admin Panel → Settings → Payments Settings**.)
4. Replace `ClientID` and `ClientSecret` with your own values. The values that come with the plugin are only examples.
5. Leave `disableSandbox` unchecked while testing, and click **Save changes**.
6. In the YPTWallet parameters, turn on `enablePlugin_YPTWalletPayPal` so the PayPal button appears on **Add Funds**.

![Enable PayPal in YPTWallet](https://user-images.githubusercontent.com/18009293/156451863-ae39a08a-cf84-41bc-bf03-32345c216e5b.png)

7. Make a test payment with a sandbox buyer account and check that the wallet balance goes up.
8. When everything works, create a **Live** app in PayPal, replace both values with the live Client ID and Secret, and check `disableSandbox`.

![Switching from sandbox to live PayPal](https://user-images.githubusercontent.com/18009293/156451688-17bb7b67-5f3a-43bb-91ce-e6cd95f60ec7.png)

| Option | What it does |
| --- | --- |
| `ClientID` / `ClientSecret` | Your PayPal app credentials |
| `disableSandbox` | Off = sandbox (test) mode. On = live payments |
| `paymentButtonLabel` | Text of the one-time payment button (default **Pay With PayPal**) |
| `subscriptionButtonLabel` | Text of the recurring payment button (default **Subscribe With PayPal**) |

Your site must use **HTTPS** and be reachable from the internet, so PayPal can send its notifications.

## Notification URLs (webhook and IPN)

PayPal must tell AVideo about recurring payments (subscription renewals). AVideo uses these addresses (replace `your-site.com` with your site):

| Address | Used for |
| --- | --- |
| `https://your-site.com/plugin/PayPalYPT/webhook.php` | PayPal webhook for recurring payments. AVideo registers it in your PayPal app automatically (with the events `PAYMENT.SALE.COMPLETED`, `PAYMENT.CAPTURE.COMPLETED`, `CHECKOUT.ORDER.COMPLETED` and `CUSTOMER.PAYOUT.COMPLETED`) the first time a subscription is approved. |
| `https://your-site.com/plugin/PayPalYPT/ipnV2.php` and `https://your-site.com/plugin/PayPalYPT/ipn.php` | Notification addresses AVideo sends to PayPal with each plan and payment. |

If renewals are not credited, open your app in the PayPal Developer Dashboard and check that the webhook above exists. You can also enter `https://your-site.com/plugin/PayPalYPT/ipn.php` as the **Instant Payment Notification (IPN)** address in your PayPal account settings.

One-time payments (add funds) do not need a webhook: the wallet is credited when the buyer returns to your site from PayPal.

The **Edit** button on the PayPalYPT row shows the **PayPalYPT Log** of processed recurring payments.

## Payouts

Automatic withdrawals send creators' money with PayPal Payouts:

1. Your live PayPal account must be approved for PayPal Payouts. PayPal decides who is approved.
2. Turn on `enableAutoWithdrawFundsPagePaypal` in the YPTWallet parameters (advanced option).
3. Each creator enters a **PayPal payout email** in **My Account**.
4. When the creator asks for a withdrawal, PayPal sends the money immediately, without your review. See [Withdrawl funds](YPTWallet-Usage#withdrawl-funds).

![PayPal Payouts account status](https://user-images.githubusercontent.com/18009293/156457079-5df152b2-3fcb-4eb8-b0e6-032b1118204f.png)

![PayPalYPT final-settings example 1](https://user-images.githubusercontent.com/18009293/156456507-5715d2b2-57e7-4071-9ba8-cf0f164307a5.png)

![PayPalYPT final-settings example 2](https://user-images.githubusercontent.com/18009293/156456541-649244db-ccaa-43a9-891e-02d45461214c.png)

Screenshots can become outdated; use the values and mode shown in the current PayPal dashboard.

## Common questions

**Why does checkout work but the wallet is not credited?** The buyer must come back to your site after paying. For subscriptions, check the webhook and the **PayPalYPT Log**. Also check that the PayPal currency is the same as the wallet `currency`; payments in another currency are not credited.

**Can sandbox and live credentials be mixed?** No. The Client ID, Secret, buyer account and `disableSandbox` must all belong to the same mode.

**Why is automatic withdrawal not working?** Check the PayPal Payouts approval, that the creator saved a **PayPal payout email**, and the error shown to the creator.

**May I send the client secret in a support ticket?** No. If a secret was exposed, create a new one in PayPal and update AVideo.
