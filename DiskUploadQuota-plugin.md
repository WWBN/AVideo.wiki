# DiskUploadQuota plugin

DiskUploadQuota gives each user a storage limit (quota) for their videos, and lets you sell bigger limits as plans. DiskUploadQuota is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Before you start

- Enable the **YPTWallet** plugin: the plan page does not open without it ("wallet not enabled").
- Paid plans are charged with **Stripe** only. Free plans need no payment setup.
- Click **Install tables** on the **DiskUploadQuota** row in **Plugins** if the plugin asks for it.

## How the quota works

- A user's usage is the total size of all their videos, as recorded by AVideo.
- A user's limit is the sum of all their active plans.
- **Users without an active plan cannot upload** (administrators always can). Create a free plan so new users can start.
- When a user reaches 100% of the limit: if **ifExceedQuotaShowAds** is on (default), the user can still upload but ads are shown on their videos; if it is off, uploads are blocked. With **ifExceedQuotaDoNotPlayVideos** on, their videos stop playing for other viewers.
- In **My videos**, users see a usage bar ("... of ... used"), a **Buy Storage** button and **Upload Active** or **Upload Blocked**. Above 80% a **Buy More Storage** button also appears in the top menu.

![Storage-plan button](https://user-images.githubusercontent.com/18009293/143444407-7288c117-4546-4382-9d57-e39194903bbe.png)

## Create plans

On the **DiskUploadQuota** row in **Plugins**, click **Edit**, then open the **Quota Plans** tab:

| Field | What to enter |
| --- | --- |
| **Name**, **Description** | What the customer sees |
| **Plan Price** | `0` for a free plan, or the price of a paid plan |
| **How many days** | How long the plan lasts |
| **How many days free trial** | Free days before the first charge |
| **Quota Limit in megabytes** | The storage included (1024 MB = 1 GB) |
| **Status** | Whether the plan is available |

![Creating a storage plan](https://user-images.githubusercontent.com/18009293/143442750-5f76c7b6-5d85-4171-92a9-09070c180698.gif)

The **Users** tab of the same window lists users and their plans. Administrators can also open a user's quota with the **Disk Quota** button in **Users** (left menu).

Customers buy plans on the plan page (the **Buy Storage** button). Explain the storage amount, renewal, what happens over the limit, and cancellation on that page (setting **messageToAppearOnBuyPage**).

![Customized storage-plan purchase page](https://user-images.githubusercontent.com/18009293/143444514-43003b97-87f2-4bdf-b51b-5281a076fd1d.png)

## Stripe settings

In **Plugins** → **DiskUploadQuota** → **Edit parameters**, enter your **Stripe Publishable key**, **Stripe Restricted key** and **Stripe Signing Secret**. The defaults are test examples and must be replaced. Get the keys from the [Stripe API keys page](https://dashboard.stripe.com/apikeys).

The Stripe webhook (`https://your-domain.com/plugin/DiskUploadQuota/Subscription/Stripe/ipn.php`) is created automatically at the first purchase attempt. After that, open the [Stripe webhooks page](https://dashboard.stripe.com/account/webhooks), select that endpoint, reveal its signing secret (`whsec_...`) and save it in **Stripe Signing Secret**. Test with Stripe test keys and a cheap plan first.

## Other settings

| Setting | What it does |
| --- | --- |
| **ifExceedQuotaShowAds** | Over the limit: keep uploads allowed and show ads on the user's videos. Needs an ads plugin, such as [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) or [AD Server](AD_Server-Plugin). On by default. |
| **ifExceedQuotaDoNotPlayVideos** | Over the limit: the user's videos show **ifExceedQuotaNotificationText** instead of playing. |
| **buttonLabel**, **buttonTooltipIfExceed**, **buttonTooltipIfCloseToExceed** | Text of the top-menu button. |
| **messageToAppearOnBuyPage** | Your text on the plan page. |
| **deleteVideosWith0Bytes** | **Deletes** a video automatically when AVideo measures its files and finds 0 bytes (for example after a failed upload). Off by default. |
| **minimumViewsPerMonthForFreeUsers** | **Deletes videos.** If above `0`, once a day (needs the [Scheduler](Scheduler-Plugin) cron) AVideo deletes videos with fewer views per month than this number, from users who are over their limit. The **Del by Views** button runs it immediately. Default `0` (off). |

Back up before turning on either deleting option.

## Common problems

| Problem | What to check |
| --- | --- |
| A user cannot upload although the disk has space | The user has no active plan, or is over the limit with **ifExceedQuotaShowAds** off. |
| "wallet not enabled" on the plan page | Enable the **YPTWallet** plugin. |
| Payment works but the plan is not activated | **Stripe Signing Secret** is missing or wrong; check the webhook in Stripe. |
| More quota but the server disk is full | A plan only changes an allowance; it does not add disk space. See [Storage options](Storage-Options). |
