# Wix plugin

The Wix plugin lets you sell AVideo pay-per-view (PPV) access in a **Wix store**. When a Wix order is paid, AVideo gives the buyer the matching PPV plan.

It is not included in AVideo and is not in the [AVideo plugin marketplace](https://streamphp.com/marketplace/) at the moment; this page is for sites that already have it.

# Requirements

- The [PayPerView plugin](PayPerView-Plugin), with PPV plans **based on user groups** (not per video).
- The [YPTWallet plugin](YPTWallet-Usage) enabled. Its currency must be the same as your Wix store currency.
- A Wix site with Wix Stores (or Wix eCommerce) where you sell the products.

What happens when an order is paid:

1. Wix calls `https://your-domain.com/plugin/Wix/webhook.php`.
2. AVideo finds the user with the buyer's e-mail. If there is none, it creates a user whose username is that e-mail.
3. The amount paid is added to the user's wallet and moved to the site owner, and the user gets the PPV plan for the plan's duration plus 24 hours.
4. Each order is processed only once. Products in another currency, or without a valid SKU, are skipped.

# Integration

1. In AVideo, go to **Admin Panel → Plugins**, enable **Wix** (click **Install tables** if shown), and click **PPV SKU**. You see one SKU code per active PPV plan that has a user group.
2. In Wix, open each product you sell and paste the SKU of the matching PPV plan into the product's **SKU** field.
3. Go to the [Wix developer site](https://dev.wix.com/dc3/my-apps/) and create a new app.
4. Add a **webhook** from the eCommerce category for the event **Order Payment Status Updated** (`wix.ecom.v1.order_payment_status_updated`). Do not add other events.
5. As **Callback URL**, enter `https://your-domain.com/plugin/Wix/webhook.php` (replace `your-domain.com` with your AVideo address; the exact URL is also shown in the plugin description). Save.
6. Copy the app's **public key** from the Webhooks screen. In AVideo, click **Edit parameters** on the Wix row and paste it into `webhookPublicKey`. Leave `webhookPublicKeyOrder` as it is; it is only used by the old Wix Stores "Order Paid" event, which no longer grants access. Save.
7. Install the app on your Wix site.
8. Buy a cheap test product and check that the buyer's AVideo account received the plan.

The **Edit** button on the Wix row shows the orders AVideo received.

## Common questions

**Why does a paid Wix order not grant access?** Check, in this order: the product SKU matches the **PPV SKU** page; the webhook event is **Order Payment Status Updated**; the public key is in `webhookPublicKey`; the store and YPTWallet use the same currency; the AVideo log has no `Wix::addPayloadIntoPlan` error.

**Can I use per-video PPV plans?** No. Only PPV plans linked to a user group get a SKU.

**The buyer already has an AVideo account with another e-mail.** AVideo matches by the e-mail used in the Wix order. Ask buyers to use the same e-mail in both places.
