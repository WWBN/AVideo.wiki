# Gift plugin

Gift lets a user buy a [Subscription](Subscription-Plugin) plan or a [PayPerView](PayPerView-Plugin) plan for another person. The recipient receives an e-mail with a gift link and redeems it on their own account.

Gift is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

![Gift purchase option](https://github.com/WWBN/AVideo/assets/18009293/1c2aaf58-c852-4edb-8987-c5f059ff2261)

## Requirements

| Requirement | Purpose |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | The buyer pays the gift from the wallet balance |
| PayPerView and/or Subscription | Supply the plans that can be given |
| [Scheduler](Scheduler-Plugin) with its cron job | Sends the gift e-mails (every minute) |
| [Working site e-mail](Setting-up-AVideo-Platform-to-send-emails) | Delivers the gift link |

## Set it up

1. Go to **Admin Panel → Plugins**, enable **Gift** and click **Install tables**.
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

The **Edit** button on the Gift row lists all gifts.

![Gift choices](https://github.com/WWBN/AVideo/assets/18009293/2d94f0a3-75a5-4db7-a594-ffa43135f8de)

## Buy a gift in the UI

1. Open the buy page (`https://your-site.com/buy`, or the top bar button). It lists the plans.
2. Next to **Buy**, click **Buy as a Gift** on the plan you want to give.
3. Fill in **How Many** (1 to 12; the price is multiplied), **Your email**, **Recipient's email** and an optional **Personalized gift message**.
4. Check the **Total** and click **Purchase**. The total is taken from your wallet. If the balance is too low, click **Add Funds** first.

The gift e-mail is sent by the Scheduler within about a minute. The **Preferred delivery date** field is currently not used.

![Gift details and purchase](https://github.com/WWBN/AVideo/assets/18009293/3124eee3-1b2a-4193-97db-b2bafd07ea41)

The buyer sees their gifts and their status (**Active**, **Email Sent**, **Redeemed**, **Canceled**) in **My Account**, tab **My Gifts**.

![Gift history and status](https://github.com/WWBN/AVideo/assets/18009293/c7e276ff-0583-4f75-8030-a265754c02a9)

## Recipient workflow

1. Open the gift e-mail and click the link. It opens `https://your-site.com/plugin/Gift/View/redeem.php?code=...` on the site's own domain.
2. Sign in, or create an account.
3. Click **Verify Code**, then confirm the redemption.
4. The plan is activated on the recipient's account. Check that the access works.

## Common questions

**Why did the recipient not receive the e-mail?** Check the Scheduler cron job, the site e-mail settings, the recipient address and the spam folder. Check the gift status in **My Gifts** before buying again.

**Can a gift code be used twice?** No. After redemption its status is **Redeemed**. Keep the link private until it is redeemed.

**Is a gift recurring?** No. A gift is a one-time purchase. It does not renew automatically for the buyer.

**Why did redemption fail?** The code was already redeemed or canceled, or the plan could not be activated. When the plan cannot be activated, the gift value is not lost: it goes back to the site owner's wallet. Contact the site admin.
