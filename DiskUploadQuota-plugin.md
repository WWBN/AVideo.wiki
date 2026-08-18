# DiskUploadQuota plugin

DiskUploadQuota limits how much local upload storage a user may consume. It can also connect quota levels to paid plans when the required payment integration is configured.

## Quota behavior

| Option | What it means for the site owner |
| --- | --- |
| Free starter plans | Let new creators try uploading before they buy |
| Paid storage levels | Charge more when a creator needs a larger library |
| Automatic limits | Protect local disk space from one account using everything |
| Stripe payments | Sell plans through a familiar online checkout |
| Remote-storage option | Compare quotas with [CDN Storage](CDN-Storage) when local disk is the limit |

When the plugin is enabled, users with upload permission can see their storage-plan button.

![Storage-plan button](https://user-images.githubusercontent.com/18009293/143444407-7288c117-4546-4382-9d57-e39194903bbe.png)

## Choose your storage model

| Model | Best for |
| --- | --- |
| Local disk plus quotas | A smaller site that wants strict limits on one server |
| CDN Storage plus quotas | A site that wants sellable plans and managed remote storage |
| CDN plus CDN Storage | Faster delivery to distant viewers and room for a large library |

## Payment settings

Paid subscriptions currently use Stripe. In the plugin settings, enter the Stripe **Publishable key**, **Restricted key**, and **Signing secret**. Obtain them from the [Stripe API keys](https://dashboard.stripe.com/apikeys) and [webhook settings](https://dashboard.stripe.com/account/webhooks) pages.

The earlier plugin workflow created the webhook after the first purchase attempt, so the Signing Secret became available afterward. Confirm this behavior in your installed version: make one Stripe **test-mode** purchase, open the resulting endpoint in Stripe, reveal its signing secret, save it in the plugin, and test the signed event again. A checkout page working does not prove the webhook is verified.

Never place a secret key in a screenshot, public document, or support message. Make one test purchase with a low-price test plan before selling plans to customers.

## Useful plugin settings

| Setting | Plain-language result |
| --- | --- |
| `deleteVideosWith0Bytes` | Removes empty video records caused by a failed upload or Encoder job |
| `ifExceedQuotaShowAds` | Can use advertising after a user reaches the allowance; pair it with [GoogleAds IMA](GoogleAds_IMA---Videos-Ads-on-your-page) or [AD Server](AD_Server-Plugin) |
| `ifExceedQuotaDoNotPlayVideos` | Pauses that user's videos until the storage issue is resolved |
| `messageToAppearOnBuyPage` | Adds your own sales message to the plan-purchase page |

![Customized storage-plan purchase page](https://user-images.githubusercontent.com/18009293/143444514-43003b97-87f2-4bdf-b51b-5281a076fd1d.png)

## Create a plan

Open the plugin's plan manager and enter:

| Field | What to enter |
| --- | --- |
| Name and description | A simple customer-facing name and the value included |
| Price | Enter `0` for a free plan, or your selling price for a paid plan |
| Number of days | How long access lasts |
| Free-trial days | The trial period before charging |
| Quota limit | The included storage amount in megabytes |
| Status | Whether customers can currently choose the plan |

![Creating a storage plan](https://user-images.githubusercontent.com/18009293/143442750-5f76c7b6-5d85-4171-92a9-09070c180698.gif)

Explain the storage amount, renewal period, over-limit behavior, taxes, and cancellation terms on the purchase page. Test the free plan, paid checkout, renewal, failed payment, and over-limit behavior with a normal user account.

## Related products

| Product | Added value |
| --- | --- |
| [CDN Storage](CDN-Storage) | Managed remote storage without continually replacing local disks |
| [CDN](CDN-Plugin) | Faster and more reliable delivery to viewers in many locations |
| [Subscription](Subscription-Plugin) | Sell recurring access to content or user groups |
| [Pay Per View](PayPerView-Plugin) | Sell access to an individual video or event |

## Common questions

**Why can a user not upload despite free server space?** The account's quota/plan or upload permission may be exhausted even when the disk has room.

**What counts toward quota?** Verify whether the installed version counts originals, converted qualities, images, and remote/local files before publishing plan limits.

**Does increasing quota add physical storage?** No. It changes an allowance; the server/storage service must still have capacity.
