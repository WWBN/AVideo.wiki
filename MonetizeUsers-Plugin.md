# MonetizeUsers plugin

MonetizeUsers transfers a configured reward from the site owner's AVideo wallet to a video owner when an eligible view is processed. It uses AVideo statistics and records rewarded events to avoid paying the same event again.

## Requirements

| Component | Purpose |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | Holds/transfers the site and creator balances |
| [VideosStatistics](VideosStatistics-Plugin) | Supplies eligible playback records |
| [Scheduler](Scheduler-Plugin) | Processes supported pending reward work |
| Site-owner wallet balance | Funds creator rewards |

## Configure it in the UI

1. Configure and test YPTWallet, VideosStatistics, and Scheduler first.
2. Open **Admin → Plugins → MonetizeUsers → parameters**.
3. Set `rewardPerView` in the site's wallet currency.
4. Set the minimum watched percentage required for a reward.
5. Keep rewards limited to logged-in viewers when anonymous traffic should not qualify.
6. Save and test with three accounts: site owner, video owner, and viewer.

| Setting | Effect |
| --- | --- |
| `rewardPerView` | Amount transferred for one eligible event |
| `rewardMinimumViewPercentage` | Minimum portion watched before eligibility |
| `rewardOnlyLoggedUsersView` | Excludes anonymous viewers when enabled |
| `revenueCalculatorFooterText` | Adds explanatory text to the creator-facing calculator/report |

The view must not belong to the video's owner and must satisfy the configured rules. Reward records are stored separately from the raw video statistics.

## Common questions

**Why was a creator not rewarded?** Check site wallet balance, viewer login, owner/viewer identity, watched percentage, Scheduler, statistics, and prior reward log.

**Why is the displayed view count different from rewarded views?** A public view count and a monetization-eligible statistics event use different rules.

**Can I delete old statistics?** Define retention only after confirming rewarded events are preserved in the reward log and reports/backups meet your accounting needs.

**Should this be the only payout record?** No. Reconcile AVideo wallet history with actual withdrawal/payment records and the site's published creator terms.
