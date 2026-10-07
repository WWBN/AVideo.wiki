# RazorPayYPT payment plugin

RazorPayYPT lets users pay with Razorpay: to add funds to their [wallet](YPTWallet-Usage) and to pay recurring [Subscription](Subscription-Plugin) plans. The plugin is free and needs the YPTWallet plugin. Its wallet option is marked experimental in AVideo, so test it well before using it with real money.

## Setup

1. Create or log in to your Razorpay account. In the Razorpay Dashboard, open **API Keys** and generate a key (start in test mode).
2. In AVideo, go to **Admin Panel → Plugins**, enable **RazorPayYPT** and click **Edit parameters**.
3. Replace `api_key` and `api_secret` with your own key ID and secret (the values that come with the plugin are only examples). Click **Save changes**.
4. In the YPTWallet parameters, check **Show Experimental Options** and turn on `enablePlugin_YPTWalletRazorPay`.
5. If you sell subscriptions, register the webhook (see below).
6. Test a payment on **Add Funds** and, if used, a subscription. Then switch to your live key and secret.

| Option | What it does |
| --- | --- |
| `api_key`, `api_secret` | Your Razorpay key ID and secret |
| `webhookSecret` | Secret that Razorpay uses to sign webhook calls. AVideo creates a unique value for your site; copy it to Razorpay. |

## Webhook (needed for subscriptions)

One-time payments (add funds) are credited when the buyer returns to your site after paying; they do not need a webhook. Subscription renewals need it.

1. In the Razorpay Dashboard, open **Webhooks** and add a webhook.
2. **Webhook URL**: `https://your-site.com/plugin/RazorPayYPT/ipn.php` (replace `your-site.com` with your site).
3. **Secret**: the value of `webhookSecret` from the plugin parameters. The plugin description in **Admin Panel → Plugins** also shows both the URL and the secret of your site.
4. **Events**: select at least `subscription.charged`. It is the only event AVideo uses: it adds the payment to the user's wallet and renews the plan.

Your site must use **HTTPS** and be reachable from the internet.

Never put your secret in screenshots, logs or support tickets. If it was exposed, generate a new one and update AVideo.

## Common questions

**A one-time payment succeeded but the wallet did not change:** the buyer must come back to your site after paying. Do not charge again; check the payment in the Razorpay Dashboard and the AVideo log.

**A subscription renewal was not credited:** check that the webhook exists with the event `subscription.charged`, that its secret is the same as `webhookSecret`, and the delivery log of the webhook in Razorpay.

**The Razorpay button does not appear:** check that `enablePlugin_YPTWalletRazorPay` is on (it is an experimental option).

## Related monetization plugins

| Plugin | Added value |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | Gives paid features and users a shared wallet balance. |
| [Subscription](Subscription-Plugin) | Sells recurring access to premium content. |
| [PayPerView](PayPerView-Plugin) | Sells one video or event at a time. |
