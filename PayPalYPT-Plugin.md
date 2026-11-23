# PayPalYPT plugin

PayPalYPT lets buyers pay with PayPal: to add funds to their [wallet](YPTWallet-Usage), to rent a pay-per-view video, to buy a pay-per-view live event, and to pay recurring [Subscription](Subscription-Plugin) plans. It can also pay creators' withdrawals automatically (PayPal Payouts). The plugin is free and needs the YPTWallet plugin.

Start with PayPal **Sandbox** (test money) and test every flow before you accept real money.

## Configure it

1. In the [PayPal Developer Dashboard](https://developer.paypal.com/dashboard/applications/sandbox), create **your own** app under **Sandbox**.

![Create a PayPal application](https://user-images.githubusercontent.com/18009293/156456090-12b42707-1b8d-457c-859e-c64ec2bf8c37.gif)

2. Copy its **Client ID** and **Secret**.
3. In AVideo, go to **Admin Panel → Plugins**, enable **PayPalYPT** and click **Edit parameters**. If the plugin asks for an update, run it.
4. Replace `ClientID` and `ClientSecret` with your app's values. The values that come with the plugin belong to a **shared public test app** used by many sites: do not use them.
5. Leave `disableSandbox` (Live payments) unchecked for a Sandbox app, and save.
6. In the YPTWallet parameters, turn on `enablePlugin_YPTWalletPayPal` so the PayPal button appears.

![Enable PayPal in YPTWallet](https://user-images.githubusercontent.com/18009293/156451863-ae39a08a-cf84-41bc-bf03-32345c216e5b.png)

7. On the PayPalYPT row, click **Check configuration**, then **Run checks**. Fix everything under **Action required**.
8. Click **Configure webhook automatically**. AVideo creates or completes the webhook for your site only, and saves its ID. It never deletes webhooks.
9. Make test purchases with a Sandbox **Personal** buyer account (see below).
10. To go live, create a **Live** app, save its Client ID and Secret, check `disableSandbox`, then run **Check configuration** and **Configure webhook automatically** again.

![Switching from sandbox to live PayPal](https://user-images.githubusercontent.com/18009293/156451688-17bb7b67-5f3a-43bb-91ce-e6cd95f60ec7.png)

| Option | What it does |
| --- | --- |
| `ClientID` / `ClientSecret` | Your PayPal app credentials |
| `disableSandbox` | Off = Sandbox (test money). On = Live payments |
| `webhookId` | Your webhook's ID. **Configure webhook automatically** fills it. If you create the webhook yourself in PayPal, paste its ID here. |
| `paymentButtonLabel` | Text of the one-time payment button |
| `subscriptionButtonLabel` | Text of the recurring payment button |

Your site must use **HTTPS** and be reachable from the internet, so PayPal can send its notifications.

On the public Demo maintenance branch, notifications for the shared Sandbox example app are rejected with HTTP 400 when that site has no webhook. They are not accepted or credited. This avoids treating an intentionally unconfigured demonstration as a temporary server failure; a payment integration still needs your own app and a configured webhook.

## What Check configuration shows

The check only reads from PayPal. It never charges anyone, and it never deletes or changes anything in PayPal.

- **Action required**: something that will stop payments, and how to fix it.
- **Not proven / review**: things the tool cannot prove, for example that PayPal can reach your site, or that a real purchase works.
- **Verified**: what was confirmed, such as your credentials, the environment and the webhook.

A green item never means "everything works". Only a test purchase proves that.

## Webhook

| Address | Events |
| --- | --- |
| `https://your-site.com/plugin/PayPalYPT/webhook.php` | `PAYMENT.SALE.COMPLETED`, `PAYMENT.SALE.DENIED`, `PAYMENT.SALE.REFUNDED`, `PAYMENT.SALE.REVERSED` |

Use your site's exact address, including a subfolder if AVideo is installed in one. A PayPal app can have at most 10 webhooks. If yours is full, remove an unused one yourself in the PayPal dashboard.

PayPal also sends **IPN** messages to `https://your-site.com/plugin/PayPalYPT/ipn.php`. For recurring payments, also set this address as the **Instant Payment Notification** address in your PayPal account settings.

## How a purchase works

- The buyer clicks **Pay With PayPal**, approves on PayPal and comes back to a page that shows the payment status.
- The price is calculated by your site. If the buyer already has money in the wallet, PayPal charges only the rest.
- After PayPal confirms the payment, AVideo adds it to the wallet. In the same step it rents the selected video, buys the selected event or renews the subscription. The page then shows **Watch Now** (or the event details) and when access ends.
- If the buyer closes the tab after approving, AVideo still completes the purchase. Opening the status page or receiving PayPal's notification is enough. The buyer must not pay again.
- If PayPal reports the payment as **pending**, nothing is added until PayPal completes it.
- If the rental cannot be completed (for example, the price changed), the money stays in the buyer's wallet. The buyer can finish the purchase with it, without paying again.
- Refunds and reversals made in PayPal never add money or access. Review the buyer's wallet yourself after a refund.

## Test with Sandbox

In the PayPal dashboard, open **Sandbox → Accounts**. Use the **Business** account as the seller (it owns your app) and a **Personal** account as the buyer. Never use a real PayPal account or card in Sandbox.

1. Add funds: the wallet goes up once. Cancel on PayPal: nothing is charged.
2. Rent a video: check the title on the status page, then play it. Rent a second video and check that it shows the second title.
3. With some money already in the wallet, PayPal charges only the rest.
4. Buy a live event: a future event shows when it starts.
5. Subscribe to a plan, then check that access starts and the next renewal works.
6. In the PayPal dashboard, open **Webhooks events**: the delivery to your site must show **200**. Resending it must not add money twice.

## Payouts

Automatic withdrawals send creators' money with PayPal Payouts:

1. Your live PayPal account must be approved for PayPal Payouts. PayPal decides who is approved.
2. Turn on `enableAutoWithdrawFundsPagePaypal` in the YPTWallet parameters (advanced option).
3. Each creator enters a **PayPal payout email** in **My Account**.
4. When the creator asks for a withdrawal, PayPal sends the money immediately, without your review. See [Withdrawl funds](YPTWallet-Usage#withdrawl-funds).

Test Payouts only with Sandbox accounts.

![PayPal Payouts account status](https://user-images.githubusercontent.com/18009293/156457079-5df152b2-3fcb-4eb8-b0e6-032b1118204f.png)

The **Edit** button on the PayPalYPT row shows the **PayPalYPT Log** of processed recurring payments.

Screenshots can become outdated; use the values and mode shown in the current PayPal dashboard.

## Common questions

**FansSubscriptions uses a separate PayPal return.** Keep the buyer signed in to AVideo while approving the creator's plan. The legacy `ipnV2.php` return credits a new token once and renews only for the signed-in buyer; it never credits IPN notifications. A return after the AVideo session expires can fund the wallet without activating the fan subscription. Check the wallet and subscription before trying again; do not pay twice. The modern checkout's automatic recovery through notifications does not apply to this legacy flow.

**The buyer paid, but has no access yet.** Open **Check configuration** and look at the webhook. In the PayPal dashboard, check that the webhook delivery shows **200**. Do not ask the buyer to pay again: the purchase completes when PayPal confirms it.

**Can Sandbox and Live be mixed?** No. The Client ID, Secret, buyer account, webhook and `disableSandbox` must all be from the same mode.

**Payments in another currency are not credited.** The PayPal currency must be the wallet `currency`.

**Why is automatic withdrawal not working?** Check the PayPal Payouts approval, that the creator saved a **PayPal payout email**, and the error shown to the creator.

**May I send the client secret in a support ticket?** No. If a secret was exposed, create a new one in PayPal and update AVideo.
