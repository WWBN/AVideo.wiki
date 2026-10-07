# AuthorizeNet payment plugin

The `AuthorizeNet` plugin lets users pay by credit card through an Authorize.Net merchant account: to add funds to their [wallet](YPTWallet-Usage) and to pay recurring [Subscription](Subscription-Plugin) plans. Card data is typed on Authorize.Net's hosted payment page, not on your site. The plugin is free and needs the YPTWallet plugin.

## Setup

1. Get an Authorize.Net merchant account. For testing, create a sandbox account on Authorize.Net's developer site.
2. In the Authorize.Net dashboard, get your **API Login ID**, **Transaction Key** and **Signature Key**.
3. In AVideo, go to **Admin Panel → Plugins**, enable **AuthorizeNet**, click **Install tables**, then **Edit parameters**.
4. Fill `apiLoginId`, `transactionKey` and `signatureKey`. Keep `sandbox` checked while you test with sandbox credentials. Click **Save changes**.
5. In the YPTWallet parameters, turn on `enablePlugin_YPTWalletAuthorizeNet`.
6. Register the webhook (see below).
7. Make a test payment on **Add Funds** and check that the wallet balance goes up. Also test a declined card and, if you sell subscriptions, a subscription.
8. To go live, replace the three keys with your production keys, uncheck `sandbox`, save, and register the webhook again.

| Option | What it does |
| --- | --- |
| `apiLoginId`, `transactionKey` | Your Authorize.Net API credentials |
| `signatureKey` | Checks that webhook calls really come from Authorize.Net. Required. |
| `sandbox` | On = sandbox (test) environment. Off = real payments. On by default. |
| `paymentButtonLabel` | Text of the one-time payment button (default **Pay With Credit Card**) |
| `subscriptionButtonLabel` | Text of the recurring payment button (default **Subscribe With Credit Card**) |

Your site must use **HTTPS** and be reachable from the internet, so Authorize.Net can call the webhook.

## Webhook

| Webhook URL | Event |
| --- | --- |
| `https://your-site.com/plugin/AuthorizeNet/webhook.php` | `net.authorize.payment.authcapture.created` |

Replace `your-site.com` with your site. AVideo registers this webhook in your Authorize.Net account by itself the first time a user opens the card payment form. To register it right away (and after every change of keys or of `sandbox`), log in as admin and open:

`https://your-site.com/plugin/AuthorizeNet/registerWebhook.json.php`

The answer shows the `webhookUrl`, its `webhookStatus` and its `eventTypes`. You can also check it in the Authorize.Net dashboard under **Webhooks**.

The wallet is credited after Authorize.Net confirms the transaction. The **Edit** button on the AuthorizeNet row shows the webhook log (every payment notification received).

Never put your keys in screenshots, public logs or support tickets. If a key was exposed, create a new one in Authorize.Net and update AVideo.

## Common questions

**A card was charged but the wallet did not change:** do not charge again. Open the webhook log (**Edit** button) and check whether the notification arrived. If not, open `registerWebhook.json.php` as shown above and check the webhook in the Authorize.Net dashboard.

**Sandbox works but production fails:** sandbox and production have different keys. Replace all three keys, uncheck `sandbox`, and register the webhook again.

**Webhook calls are rejected:** the `signatureKey` in AVideo must be the current Signature Key of the same account and environment.

## Related monetization plugins

| Plugin | Added value |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | Gives paid features and users a shared wallet balance. |
| [Subscription](Subscription-Plugin) | Sells recurring access to premium content. |
| [PayPerView](PayPerView-Plugin) | Sells one video or event at a time. |
