# StripeYPT plugin

StripeYPT lets users pay by credit card through Stripe: to add funds to their [wallet](YPTWallet-Usage) and to pay recurring [Subscription](Subscription-Plugin) plans. The plugin is free and needs the YPTWallet plugin.

There is no "sandbox" switch: Stripe test keys (`pk_test_...`, `rk_test_...`) give test payments, live keys give real payments. Test everything with test keys first.

## Configure it in the UI

1. In the Stripe Dashboard (test mode), open the API keys page. Copy the **Publishable key** (`pk_test_...`) and create a **restricted key** (`rk_test_...`) with the permissions in the table below.
2. In AVideo, go to **Admin Panel → Plugins**, enable **StripeYPT** and click **Edit parameters**.
3. Replace `Publishablekey` and `Restrictedkey` with your keys (the values that come with the plugin are only examples) and click **Save changes**.
4. On the StripeYPT row, click **Check Webhook**. AVideo creates (or finds) the webhook `https://your-site.com/plugin/StripeYPT/ipn.php` in your Stripe account, listening to all events.
5. In the Stripe Dashboard, open **Webhooks**, open that endpoint and reveal its **Signing secret** (`whsec_...`).
6. Paste it in `SigningSecret` and save.
7. In the YPTWallet parameters, turn on `enablePlugin_YPTWalletStripe`.
8. Make a test card payment on **Add Funds**. The wallet is credited a few seconds later, when Stripe calls the webhook.
9. To go live, switch the Stripe Dashboard to live mode and repeat steps 1 to 6 with the live keys. Live mode has its own webhook and its own signing secret.

Your site must use **HTTPS** and be reachable from the internet, so Stripe can call the webhook.

| Setting | Purpose |
| --- | --- |
| `Publishablekey` | Public key used in the browser (`pk_...`) |
| `Restrictedkey` | Private key used by your server (`rk_...`). Keep it secret. |
| `SigningSecret` | Checks that webhook calls really come from Stripe (`whsec_...`). You can paste several, separated by commas. |
| `paymentButtonLabel` | Text of the one-time payment button (default **Pay With Credit Card**) |
| `subscriptionButtonLabel` | Text of the recurring payment button (default **Subscribe With Credit Card**) |

## Webhook

| Webhook URL to have in Stripe | Events AVideo uses |
| --- | --- |
| `https://your-site.com/plugin/StripeYPT/ipn.php` | `charge.succeeded`, `invoice.payment_succeeded` |

Replace `your-site.com` with your site. **Check Webhook** creates it for you. If your key is not allowed to create webhooks, add it by hand in the Stripe Dashboard with at least those two events, then copy its signing secret into `SigningSecret`.

The wallet is credited **only** by the webhook (`charge.succeeded` for one-time payments, `invoice.payment_succeeded` for subscriptions). If the webhook is missing or the signing secret is wrong, the card is charged but the wallet does not change.

## Restricted key permissions

| Stripe resource | Access | Why |
| --- | --- | --- |
| PaymentIntents | Write | Card payments |
| Charges | Read | Lets a customer pay again right after a payment. Without it, the customer may have to wait 5 minutes between two payments. |
| Webhook Endpoints | Write | AVideo checks its webhook on every Stripe request and creates it if missing (Read is enough if the webhook already exists) |
| Customers | Write | Subscriptions and saved cards |
| PaymentMethods | Write | Saved cards |
| Plans (Prices) | Write | Subscription plans |
| Subscriptions | Write | Recurring payments |

If you only sell one-time payments (add funds), the first three are enough. Resource names in the Stripe Dashboard may look slightly different.

The **List Subscriptions** button on the StripeYPT row lists the Stripe subscriptions.

## Common questions

**The card was charged but the wallet did not change.** Check in the Stripe Dashboard that the webhook exists for the right mode (test or live) and that its deliveries succeed, and that `SigningSecret` is the secret of that webhook. Do not charge the customer again.

**The customer sees "Please wait five minutes before making another payment".** A payment was completed a moment ago. No new charge was made. Wait 5 minutes, or give the key the **Charges: Read** permission.

**Can I mix test and live credentials?** No. Keys, webhook, signing secret and payments must all be in the same Stripe mode.

**May I post the restricted key in a ticket?** No. If a key was exposed, delete it in Stripe, create a new one and update AVideo.
