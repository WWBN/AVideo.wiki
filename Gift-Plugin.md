# Gift plugin

Gift lets a user buy a [Subscription](Subscription-Plugin) plan or a [PayPerView](PayPerView-Plugin) plan for another person. The recipient receives an e-mail with a gift link and redeems it on their own account.

This is a separately distributed commercial add-on. See the [AVideo plugin marketplace](https://streamphp.com/marketplace/) or contact AVideo for package availability. A catalog entry does not necessarily mean the package is available for purchase.

![Buy as a Gift button on the buy page](images/gift-guides/gift-buy-as-gift.webp)

## Requirements

| Requirement | Purpose |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | The buyer pays the gift from the wallet balance |
| PayPerView and/or Subscription | Supply the plans that can be given |
| [Scheduler](Scheduler-Plugin) with its cron job | Sends the gift e-mails (every minute) |
| [Working site e-mail](Setting-up-AVideo-Platform-to-send-emails) | Delivers the gift link |

## Set it up

1. Go to **Admin Panel → Plugins**, enable **Gift**. If no Gift tables are installed, use **Initialize Gift tables** on its row. Version 1.1 initializes without requiring tables from unused optional plan plugins. Existing installations receive a guarded update; existing gifts are preserved.
2. Click **Edit parameters** and review:

| Option | What it does |
| --- | --- |
| `gift_ppv` / `gift_subscription` | Allow gifts of PPV plans / Subscription plans (both on by default) |
| `displayTopBarBuyButton` | Shows a button in the top bar that opens the buy page (`/buy`) |
| `buyButtonText` | Text of that button (default **Buy Now**) |
| **Gift Message Subject** (`gift_message_subject`) | Subject of the gift e-mail |
| **Gift email message** (`gift_message`) | Body of the gift e-mail |
| **Gift redeem confirmation message** (`gift_redeem_confirmation_message`) | Message shown after a successful redemption |

3. Check that the Scheduler cron job runs (see the [Scheduler plugin](Scheduler-Plugin) page). Without it, no gift e-mail is sent.

Once initialized, **Edit** on the Gift row lists all gifts. Keep YPTWallet and the selected plan plugin enabled and up to date.

![Gift parameters](images/gift-guides/gift-parameters.webp)

## Buy a gift in the UI

1. Open the buy page (`https://your-site.com/buy`, or the top bar button). It lists the plans.
2. Next to **Buy**, click **Buy as a Gift** on the plan you want to give.
3. Fill in **How Many** (1 to 12 access periods), **Recipient's email** and an optional **Personalized gift message**.
4. Check the **Total** and click **Purchase**. The total is taken from your wallet. If the balance is too low, click **Add Funds** first.

The buyer address comes from the signed-in account. One purchase creates **one gift code**; **How Many** multiplies both price and access duration, rather than creating separate recipient codes. For example, 2 times a 30-day Subscription plan grants two renewal periods; 2 times a 24-hour PPV plan grants 48 hours.

The Scheduler attempts delivery on its next run. Delivery depends on the mail service and can take longer. Keep the code/link private: it can be claimed by the signed-in account that redeems it. The form currently offers no scheduled-delivery selector.

![Gift details and purchase](images/gift-guides/gift-form.webp)

The buyer sees their gifts and their status (**Active**, **Email Sent**, **Redeemed**, **Canceled**) in **My Account**, tab **My Gifts**.

![Gift history and status](images/gift-guides/gift-my-gifts.webp)

## Recipient workflow

1. Open the gift e-mail and click the link. It opens `https://your-site.com/plugin/Gift/View/redeem.php?code=...` on the site's own domain.
2. Sign in, or create an account.
3. With the code in the link, the page checks it and shows **Confirm Redemption** (otherwise enter the code and click **Verify Code**). Click **Redeem Now**.

   ![Confirm the redemption](images/gift-guides/gift-redeem.webp)

4. The plan is activated on the recipient's account. Check that the access works.

## Common questions

**Why did the recipient not receive the e-mail?** Check the Scheduler cron job, the site e-mail settings, the recipient address and the spam folder. Check the gift status in **My Gifts** before buying again.

**Can a gift code be used twice?** No. Purchase retries do not charge again for the same request, and redemption is serialized with cancellation. After redemption its status is **Redeemed**. Keep the link private until it is redeemed.

**Is a gift recurring?** No. A gift is a one-time purchase. It does not renew automatically for the buyer.

**Why did redemption fail?** The code was already redeemed or canceled, or the plan could not be activated. When activation fails, redemption is rolled back: the gift remains available and the recipient is not charged. A disabled, missing or more expensive plan cannot be redeemed until the administrator resolves it. Contact the site admin.

**Can I cancel an unused gift?** The buyer or an administrator can cancel an Active or Email Sent gift. Its full stored purchase value returns to the buyer's wallet. Redeemed and already canceled gifts cannot be refunded through this action.

## Compatibility and checks

The current review covers Gift **1.1**, Subscription **9.7** and PayPerView **11.14**, with a YPTWallet version providing atomic `processPaymentOnce()` transactions. Update these components together. With an older incompatible dependency, purchase/redemption fails instead of granting incomplete access.

Gift supports Subscription plans and PPV plans that grant access through user groups. Configure plan groups and protected content before offering it. FansSubscription gifts and individual video-specific rental selections are not implemented by this form. Changes to a plan after purchase may affect redemption; keep gift plans stable or refund the unused gift.

Local validation covered purchases with synthetic wallet balance, quantities, duplicate retries, both supported plan relationships, activation duration, cancellation/refund, and rollback on forced save/activation failures. Real SMTP delivery and external payment-provider funding require separate tests with the configured services.
