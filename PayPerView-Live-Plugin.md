# PayPerView Live plugin

PayPerView Live sells tickets for live events. During a scheduled event, only viewers who bought the ticket can watch the broadcaster's live; everyone else is sent to a page where they can buy it.

It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). It requires the [Live plugin](Live-Plugin) and the [YPTWallet plugin](YPTWallet-Usage): viewers pay with their wallet balance, which they top up with the payment methods you enabled in the wallet.

## Install and configure

1. Open **Admin Panel → Plugins**, enable **YPTWallet**, **Live** and **PayPerViewLive**. If the PayPerViewLive row shows **Install tables**, click it.
2. Click **Edit parameters** on the PayPerViewLive row to change the texts (`payPerViewLabel`, `payPerViewBuyLabel`, `thanksForPurchase`) and the reminder e-mail (`reminderText`).
3. Click **Edit** on the same row to manage plans, events and purchases. It has three tabs: **Plans**, **Live Schedule** and **Purchases**.

![Plugin configuration](https://user-images.githubusercontent.com/18009293/99105721-c8a36780-25c1-11eb-949f-ef6087122e4f.png)

## 1. Create plans (admin)

A plan is a ticket type: a price and how long access lasts.

![Plans tab](https://github.com/user-attachments/assets/f4c7f58d-23d7-4ce9-9edb-14f509a9c1e2)

1. Open the **Plans** tab and click **New**.
2. Fill in:
   - **Name** and **Description**.
   - **Value**: the price, in your wallet currency.
   - **Hours Valid**: how long the event lasts from its start time, when the event has no end time. Make it cover the whole event.
   - **Status**: **Active** or **Inactive**.
   - **Percentage Site Owner** and **Percentage User**: how the payment is split between the site and the broadcaster.
3. Click **Save**. Existing plans are listed on the right with edit and delete buttons.

Example: **Value** `10`, **Hours Valid** `3`, **Percentage Site Owner** `30`, **Percentage User** `70`: a 3-hour ticket for 10; the site keeps 30% and the broadcaster gets 70%.

## 2. Schedule a paid event

### As an admin, for any broadcaster

![Live Schedule tab](https://github.com/user-attachments/assets/0af968f6-e678-4200-bea1-d30d20475d65)

1. Open the **Live Schedule** tab and click **New**.
2. Choose the **Plans**, the **Users** (the broadcaster), **Live Starts**, **Live Ends**, **Status** and **Start Sell In** (when tickets go on sale; it cannot be later than the start).
3. Click **Save**.

### As a broadcaster, on the live page

![Choose a PPV Plan panel](https://github.com/user-attachments/assets/791d4fe6-5985-4535-bfa8-fd355c027e13)

1. Click the **LIVE** button to open your live page and find the **Choose a PPV Plan** panel.
2. In the **New PPV** tab, choose one of the plans created by the admin, add a **Description**, and under **Start Selling** choose **Start Now** or **Schedule** (then set **Live Starts** and **Start Sell In**).
3. Click **Save Plan**. Your events are listed in the **Saved PPV** tab, where you can edit or delete them.

![Start selling now or later](https://user-images.githubusercontent.com/18009293/99106265-bd9d0700-25c2-11eb-88dd-b884453a8adb.png)

## What viewers see

While a paid event is running, a viewer without a ticket who opens the broadcaster's live is sent to the purchase page, which shows the price and the event times. After paying with the wallet, the viewer can watch. The broadcaster and admins can always watch.

![Purchase page](https://user-images.githubusercontent.com/18009293/99106367-e58c6a80-25c2-11eb-8752-4666b086a0e6.png)

The **Purchases** tab lists who bought each event.

To also protect the video files of the live from being copied, see [Live plugin: Protect your live stream](Live-Plugin#protect-your-live-stream).

## Common questions

**A viewer paid but cannot watch.** Check in **Purchases** that the purchase is linked to the right event, that the viewer is signed in with the same account, and that the event time window (**Live Starts**/**Live Ends**) covers the current time.

**Can tickets be sold before the event?** Yes: set **Start Sell In** earlier than **Live Starts**.

**The event time changed.** Edit the event in **Live Schedule** (or **Saved PPV**) and tell the buyers.
