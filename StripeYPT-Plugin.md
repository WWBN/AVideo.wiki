# StripeYPT configuration

StripeYPT lets buyers pay by card through **your** Stripe account. It only collects the money; what they buy comes from other plugins:

| To sell | Also enable |
| --- | --- |
| Wallet credit (**Add Funds**) | [YPTWallet](YPTWallet-Usage) and its `enablePlugin_YPTWalletStripe` option |
| One video or a movie rental | [PayPerView](PayPerView-Plugin) |
| A live event | [PayPerView Live](PayPerView-Live-Plugin) |
| A recurring membership (premium account) | [Subscription](Subscription-Plugin) |

YPTWallet is needed in every case. To choose what to sell, see [Make money with AVideo](How-To-Make-Money-on-AVideo-Platform) and [Choose who can watch](Video-Access-and-Payment-Guide). Keep StripeYPT, YPTWallet and the selling plugins updated together: an approved card payment alone does not give access to a movie or live event.

**Stripe is not available in my country.** Use another gateway with YPTWallet: [PayPal](PayPalYPT-Plugin), [Authorize.Net](AuthorizeNet-Plugin), [Razorpay](RazorPayYPT-Plugin) or [Bitcoin](BTCPayments-Plugin), or accept bank transfers with the wallet's manual add-funds page (see [YPTWallet](YPTWallet-Usage)).

## Connect your Stripe account

1. In the correct Stripe account (sandbox or live), copy the publishable key and create a restricted server key with the [permissions below](#restricted-key-permissions). Do not post keys in issues or commit them.
2. In **Admin Panel → Plugins → StripeYPT → Edit parameters**, save `Publishablekey` and `Restrictedkey` (both blank by default). There is no sandbox switch: `pk_test_` with `rk_test_` (or `sk_test_`) uses test mode; live keys take real payments. Both keys must have the same prefix and belong to the same Stripe account.
3. On the StripeYPT row, open **Check configuration** and click **Run checks**. Review every failure and every item marked for further verification.
4. Click **Configure webhook automatically** if needed. With **Webhook Endpoints: Read + Write**, it creates your site's endpoint with the two required events and a pinned API version, then saves its signing secret encrypted on the server (it is never shown in the browser). If one exact matching endpoint already exists, it enables it and adds missing events, keeping other events and existing secrets. A correct endpoint is left unchanged.
5. If an endpoint already exists, Stripe cannot give its secret back to the tool: reveal it in Stripe and paste it into `SigningSecret`. Automatic setup never overwrites this field. Do the same if the endpoint was created but saving its secret failed.
6. Run the [sandbox checks](#sandbox-acceptance-checks). API checks do not replace a real signed webhook delivery and a checkout/playback test.
7. To go live, repeat the setup with the live account's keys and webhook secret. Keep test and live credentials separate.

The webhook button changes Stripe only when an administrator clicks it; payments never list or create webhook endpoints. Code details: [Technical StripeYPT](Technical-Plugin-StripeYPT).

| Setting | Purpose |
| --- | --- |
| `Publishablekey` | Browser key, `pk_test_…` or `pk_live_…` |
| `Restrictedkey` | Private server key, preferably `rk_test_…` or `rk_live_…`. Full `sk_` keys work but grant more access. |
| `SigningSecret` | Webhook secret you set manually, `whsec_…`. Separate several with commas while rotating secrets. |
| `automaticWebhookSecret` | Internal encrypted secret saved by automatic setup. It is valid only for the same server key and webhook URL; after changing either, run the checks again. Keep the installation's encryption configuration when restoring backups. |
| `paymentButtonLabel` | One-time payment button text (default **Pay With Credit Card**) |
| `subscriptionButtonLabel` | Recurring subscription button text (default **Subscribe With Credit Card**) |

## Required webhook

| Property | Required value |
| --- | --- |
| URL | Your site's public HTTPS address + `plugin/StripeYPT/ipn.php` (including any subfolder) |
| Account | Your own account, in the same sandbox/live mode as the API keys |
| Payload | **Snapshot**, not thin events |
| API version | **2022-11-15**, matching StripeYPT's API requests |
| Events | `charge.succeeded`, `invoice.payment_succeeded` |
| Status | Enabled |

The tool matches the exact URL. It does not choose between duplicate endpoints, change an endpoint's API version, delete other endpoints, rotate secrets or change key permissions: fix those in Stripe. An endpoint with `api_version=null` follows the account default and is not pinned.

**Stripe's servers** must be able to POST to this URL: check your domain, certificate, proxy and forwarded ports. A request that works from your own server does not prove that. Stripe CLI forwarding uses a different signing secret from a Dashboard endpoint; use the secret of the delivery you are testing.

## Restricted key permissions

Write permission includes read access. Stripe Dashboard labels can vary; look for the resource of each API below.

| Feature | Stripe resource | Required access | Reason |
| --- | --- | --- | --- |
| Wallet, PPV and PPV Live card checkout | PaymentIntents | Write | Create/read card payment intents |
| All payment flows | Charges | Read | Read actual charge timing, refunded amount and invoice reference; verify safe fulfillment |
| Configuration checker | Webhook Endpoints | Read | Inspect endpoint URL, mode, status, events and API version |
| Automatic webhook setup | Webhook Endpoints | Write | Create or enable/update the site's endpoint; unnecessary at payment runtime if configured manually |
| Recurring subscriptions / saved cards | Customers | Write | Create/retrieve customers and update their payment method |
| Recurring subscriptions / saved cards | PaymentMethods | Write | Retrieve saved payment methods and related card operations |
| Recurring subscriptions | Plans / Prices | Write | Create the recurring plan through the Plans API |
| Recurring subscriptions | Products | Write | Plan creation includes creation of its product |
| Recurring subscriptions | Subscriptions | Write | Create, retrieve, update and cancel recurring subscriptions |
| Recurring subscriptions | Invoices | Read | Recover subscription metadata from a charge's invoice when needed |

**Run checks** tests **read** access for the resources your enabled features need, without showing customer or payment records. It cannot list a restricted key's permissions, and a successful read does not prove Write access: check Write permissions in Stripe and test a sandbox checkout. Webhook Write is proved only when a requested setup change succeeds.

It also reports the account ID and `charges_enabled`. A false value blocks going live; a sandbox success does not prove the live account is activated. If the key cannot read the account, the report asks you to check it in the Dashboard and continues. The tool never changes the account.

Keys can also be limited by IP, expiry or Stripe policy, so a denied request can come from those settings too. Plugins with their own Stripe settings (for example DiskUploadQuota) need to be checked separately.

## Payment and access flow

The browser confirms the card, including bank authentication when requested. The server fulfills only after a signed Stripe webhook is processed and the local transaction commits. Card approval, wallet credit and content access are separate observations.

- **Wallet:** `charge.succeeded` credits the wallet once.
- **PPV:** with compatible PayPerView checkout, verified card credit and the selected movie rental are completed together. A failed rental can leave the credit available in the wallet for completing the rental. Check the exact video ID/title and access expiration.
- **PPV Live:** check the exact event schedule. A future event has a purchase confirmation and start time; playback is available when the broadcast starts.
- **Subscription:** `invoice.payment_succeeded` fulfills the recurring payment and renews access once. A related charge event must not renew it again. A first invoice of zero (such as a trial) can still be relevant.

If a customer was charged but sees no rental/subscription, inspect Stripe deliveries and AVideo logs before retrying. Do not charge the customer again while an earlier paid payment is waiting for fulfillment. Repair/retry the existing delivery and confirm the exact purchase and wallet state.

## Sandbox acceptance checks

Use [Stripe's current test cards](https://docs.stripe.com/testing), never real cards in sandbox.

1. Approve a payment with `4242 4242 4242 4242`, a future expiry, any valid CVC and postal code. Confirm the amount, currency and movie/event or plan description in Stripe and the receipt.
2. Confirm a signed delivery to the exact endpoint returned **HTTP 200**. Confirm the matching wallet credit and rental or subscription, then open and play the selected video. For future live events, verify the scheduled confirmation and test playback during a broadcast.
3. Redeliver the same event: it must not credit, rent or renew twice.
4. Test a declined card (`4000 0000 0000 0002`): show an actionable error, with no wallet credit or access.
5. Test 3D Secure with a current Stripe authentication test card (for example `4000 0025 0000 3155`). Complete and cancel authentication. A blank bank frame or an intent still in `requires_action` is **not** a passing result, even if another card works.
6. Check refresh/double-click/pending-webhook behavior, partial wallet balance, an already-owned purchase and the correct post-payment confirmation/redirect. Keep one charge and one entitlement per purchase.

## Troubleshooting

**Card charged, access missing:** check the correct account/mode, exact content metadata, signed delivery and AVideo processing logs. HTTP 200 means the handler acknowledged an event; confirm the resulting purchase too.

**Five-minute duplicate guard:** the guard can intentionally delay a different new one-time payment after a recent successful payment. **Charges: Read** gives the actual Stripe charge timing and refund state; granting it does not remove the guard. A paid but uncredited intent can block a new charge for Stripe's retry window (up to three days). Finish or investigate that payment instead of creating another charge.

**Signing secret check says review needed:** the presence and format of a secret do not prove it belongs to the endpoint. After a real signed payment event is processed, the report shows it as evidence for up to seven days (for the current key, URL and secrets); after a settings change or cache cleanup it needs a new delivery. This does not prove current reachability or content access: confirm the delivery and the purchase in Stripe and AVideo.

**No webhook inspection permission:** configure it manually in Stripe using the table above. The checkout does not require webhook-management access. Add Read only if you want the tool to inspect it, and Write only if you want automatic configuration.

References: [restricted API keys](https://docs.stripe.com/keys/restricted-api-keys), [create webhook endpoint](https://docs.stripe.com/api/webhook_endpoints/create), [update webhook endpoint](https://docs.stripe.com/api/webhook_endpoints/update), [receiving webhooks](https://docs.stripe.com/webhooks).
