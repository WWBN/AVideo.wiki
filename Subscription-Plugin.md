# What is it

The Subscription plugin sells plans that put a user into one or more **user groups** for a period of time (for example 30 days). These memberships grant the corresponding video access. Sites can also offer PPV or viewing with ads; use [mandatory playback access rules](Playback-Access-Rules) when a category must require a particular group regardless of those other options. A viewer without that group sees the plans linked to it on an **Unlock this content** page.

Example: create a user group called "Premium", put your premium videos in that group, and create a plan "Premium monthly" linked to the group. When a user pays, they join "Premium" until the plan expires. You never add or remove users by hand.

When the period ends, the plan renews if the user's wallet has enough balance (recurring gateway payments add that balance automatically).

Subscription is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). If you are not sure how to install plugins, read [How to install a new plugin](How-To-Install-a-new-Plugin).

# How to configure it

1. Set up the [YPTWallet plugin](YPTWallet-Usage) and at least one payment gateway, with its webhook:
   - [PayPalYPT](PayPalYPT-Plugin), [StripeYPT](StripeYPT-Plugin), [AuthorizeNet](AuthorizeNet-Plugin) or [RazorPayYPT](RazorPayYPT-Plugin);
   - and turn on the matching `enablePlugin_YPTWallet...` option in YPTWallet (for example `enablePlugin_YPTWalletPayPal`).
2. Create your user groups in **Admin Panel → Contents → Users Groups**, and put the paid videos in those groups. See [Create non-public videos and deal with user groups](Create-non-public-videos-and-deal-with-user-groups).
3. Go to **Admin Panel → Plugins**, enable **Subscription** and click **Install tables**.
4. Install the Scheduler cron job (see [below](#how-to-add-a-crontab-on-ubuntu)). It renews the plans.
5. Create your plans (next section).

# Create your first plan.

Go to **Admin Panel → Monetize → Create Subscription Plans**, or click **Edit** on the Subscription row in **Admin Panel → Plugins**. There are two tabs: **Subscriptions** lists who subscribed, **Plans** is where you create plans.

Fill in:

- **Name** and **Description**
- **Plan Price**
- **How many trial days** (0 for no trial)
- **How many days** the plan lasts before it renews
- **Status**
- **Mark as Most Popular** (optional badge on the plans page)
- The **user groups** the subscriber will join

Save. The **Reports** button on the Subscription row shows your subscription numbers.

# Subscribing

Users reach the plans page (`/plugin/Subscription/showPlans.php`) in these ways:

1. A subscribe button in the top bar (`displayTopBarSubscribeButton`) and in the left menu (`displayLeftMenuSubscribeButton`). The button text is `textSubscribe`.
2. A user who opens a video they are not allowed to watch is sent to the plans page.

On the plans page the user chooses a plan and pays:

- With `recurrentPaymentsOnly` on (default), only recurring payment buttons are shown (for example **Subscribe With PayPal**). The gateway charges the user every period and AVideo renews the plan.
- With `recurrentPaymentsOnly` off, the user can also add funds once; the plan is then paid from the wallet balance.

The plan price goes from the user's wallet to the site owner's wallet (the user ID in the YPTWallet option `manualWithdrawFundsTransferToUserId`).

Other options: `expiresAtTheEndOfTheDay` (access lasts until the end of the last day, on by default), `allowFreePlayWithAds`, `thanksForSubscribe`, and `notifyUsersOnTrial` (e-mail sent when a trial starts).

# Screenshots with a single plan

![image](https://user-images.githubusercontent.com/18009293/88306971-c3a06c80-cce1-11ea-93a5-146f95f12efb.png)

![image](https://user-images.githubusercontent.com/18009293/88308941-0ebb7f00-cce4-11ea-8207-5a5af94aa492.png)

![image](https://user-images.githubusercontent.com/18009293/88309587-e8e2aa00-cce4-11ea-9d6e-095fbd14d5db.png)


# Screenshots with more than one plan


![image](https://user-images.githubusercontent.com/18009293/88545924-0750ea00-cff2-11ea-8923-19b0a11e32a1.png)


![image](https://user-images.githubusercontent.com/18009293/88546042-32d3d480-cff2-11ea-8dae-9d28136b0b1d.png)

# How to Add a Crontab on Ubuntu

**Advanced (server access needed).**

Plans are renewed by the [Scheduler plugin](Scheduler-Plugin), which must run every minute. Every minute it charges the wallet of each user whose plan just expired and extends the plan.

1. Make sure the **Scheduler** plugin is enabled in **Admin Panel → Plugins**.
2. Open a terminal on the server (SSH) and paste this command. It adds the Scheduler job to the crontab of the web server user (`www-data`) without touching your other cron jobs. If AVideo is not in `/var/www/html/AVideo`, replace that path with yours.

```bash
( sudo crontab -u www-data -l 2>/dev/null | grep -v 'plugin/Scheduler/run.php'; echo "* * * * * php /var/www/html/AVideo/plugin/Scheduler/run.php" ) | sudo crontab -u www-data -
```

3. Check it with:

```bash
sudo crontab -u www-data -l
```

You should see the line ending with `plugin/Scheduler/run.php`.

Older versions of this page asked you to add a separate line for `plugin/Subscription/crontab.php` with an authKey. That line is no longer needed when the Scheduler job is installed.

## Common questions

**Why did paid access not activate?** Check the gateway webhook (see the gateway's page), the user's wallet **History**, the subscription in the **Subscriptions** tab, and that the plan is linked to the video's user group.

**Why was the plan not renewed?** Check that the Scheduler cron job runs and that the user's wallet had enough balance when the plan expired.

**Why did expired access remain active?** With `expiresAtTheEndOfTheDay` on, access lasts until the end of the last day. Also check the server time zone.

**Can I change a plan used by existing subscribers?** Changing the price does not change payments the gateway already scheduled. Test on a new plan first.
