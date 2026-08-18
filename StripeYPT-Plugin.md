# StripeYPT plugin

StripeYPT connects supported AVideo payment workflows to a Stripe account. Use separate Stripe test credentials until the complete purchase and webhook flow succeeds.

## Configure it in the UI

1. In the Stripe dashboard, create/retrieve the test-mode publishable and restricted keys required by the plugin.
2. In AVideo, open **Admin → Plugins → StripeYPT → parameters**.
3. Replace every example/default credential with your own test credentials.
4. Save and start a test purchase so the plugin can create or expose the webhook endpoint used by the installed version.
5. In Stripe, open the corresponding webhook and copy its `whsec_...` signing secret.
6. Save that value in `SigningSecret`.
7. Complete a test purchase and refund/cancellation scenario before using live keys.

| Setting | Purpose |
| --- | --- |
| `Publishablekey` | Client-side Stripe identifier (`pk_...`) |
| `Restrictedkey` | Server-side restricted credential (`rk_...`); keep private |
| `SigningSecret` | Verifies incoming Stripe webhook events (`whsec_...`) |
| `subscriptionButtonLabel` | Text shown for recurring-access checkout |
| `paymentButtonLabel` | Text shown for one-time checkout |

## Common questions

**Why does checkout open but access is not granted?** Check the Stripe payment state, webhook delivery, signing secret, AVideo log, amount/currency, and the related PPV/subscription plan.

**Can I mix test and live credentials?** No. Keys, webhook, events, and purchases must all belong to the same Stripe mode.

**May I post the restricted key in a ticket?** No. Rotate any exposed key immediately and share only sanitized errors/event IDs.
