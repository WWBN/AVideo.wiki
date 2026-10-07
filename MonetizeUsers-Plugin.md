# MonetizeUsers plugin

MonetizeUsers pays your creators for the views of their videos. For each qualifying view, a fixed amount moves from the site owner's wallet to the wallet of the video owner. Creators can then [withdraw](YPTWallet-Usage#withdrawl-funds) it. The plugin is free.

You can also open these settings in **Admin Panel → Monetize → Pay User per Video View**.

## Requirements

| Needed | Why |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | Holds the site owner's money and the creators' earnings |
| [VideosStatistics](VideosStatistics-Plugin) | Records how long each viewer watched |
| [Scheduler](Scheduler-Plugin) with its cron job | Pays the rewards every minute |
| Balance in the site owner's wallet | Rewards are paid from it |

The Scheduler cron job must run every minute. To check or install it, see the [Scheduler plugin](Scheduler-Plugin) page.

The "site owner" is the user ID set in the YPTWallet option `manualWithdrawFundsTransferToUserId` (default `1`). Add balance to that user in the wallet menu, **Manage Wallets**.

## Configure it

1. Enable **YPTWallet**, **VideosStatistics** and **Scheduler**, and check that the Scheduler cron job runs.
2. Go to **Admin Panel → Plugins**, enable **MonetizeUsers**, click **Install tables**, then **Edit parameters**.
3. Set **Reward Value** (`rewardPerView`): the amount paid per view, in the wallet currency (default `0.1`).
4. Set **Minimum watch video percentage** (`rewardMinimumViewPercentage`) to more than 0%, for example 30%. **With 0% (the default), no reward is ever paid.**
5. Keep **Reward only logged users** (`rewardOnlyLoggedUsersView`) on to count only logged-in viewers. This avoids paying for bots.
6. Click **Save changes**.
7. Test with three accounts: the site owner (with balance), a creator and a viewer. Watch a creator's video with the viewer account past the minimum percentage, wait two minutes, then check the creator's wallet **History**.

| Option | What it does |
| --- | --- |
| `rewardPerView` | Amount paid for each qualifying view |
| `rewardMinimumViewPercentage` | Part of the video the viewer must watch (0% = rewards are off) |
| `rewardOnlyLoggedUsersView` | Count only views from logged-in users |
| `revenueCalculatorFooterText` | Extra text shown at the bottom of the Revenue Calculator |

A view qualifies when the viewer watched at least the minimum percentage and is not the video owner. Each view is paid only once.

## Where to see the rewards

- Each creator sees the rewards in their wallet **History** page, with a report by date.
- The **Revenue Calculator** link in the plugin description shows estimated earnings for a number of daily views.

## Common questions

| Problem | What to check |
| --- | --- |
| Nobody is rewarded | Is **Minimum watch video percentage** above 0%? Is VideosStatistics enabled? Is the Scheduler cron job running? |
| Some views are not rewarded | The viewer was not logged in, watched less than the minimum, or is the video owner. |
| Rewards stopped | The site owner's wallet has no balance left. Views processed while the balance was empty are not paid later. |
| The public view count is higher than the rewarded views | The view counter and the rewards use different rules. See [how video views are counted](How-Video-Count-Works). |
