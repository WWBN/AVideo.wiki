# PromoteVideos plugin (promoted videos and channels)

The PromoteVideos plugin lets creators pay, from their wallet balance, to show a video or their channel in a **Promoted Videos** or **Promoted Channels** row near the top of the home page for a chosen period. The money goes to the site's main wallet account.

PromoteVideos is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Before you start

- Enable the [YPTWallet plugin](YPTWallet-Usage). Creators pay with their wallet balance, so they must add funds first.
- The promoted rows appear on the home page of the [Gallery](Gallery-Plugin) layout.

## Enable it

1. Go to **Admin Panel → Plugins** and find **PromoteVideos**. If the row shows **Install tables**, click it first.
2. Turn on the switch.
3. Click **Edit parameters**.

| Option | Default | What it does |
| --- | --- | --- |
| `promoteVideos` | on | Shows the **Promote Video** button in **My videos** |
| `pricesOptions` | `[5,10,20,50]` | The amounts a creator can choose to pay |
| `defaultTimeInHours` | 24 | Suggested promotion length, in hours |
| `minimumValuePerHour` | 0.1 | Lowest price per hour allowed |
| `videosLimit` | 12 | Maximum promoted videos shown in the row |
| `promoteChannelsLimit` | 6 | Maximum promoted channels shown |
| `mainWallet_user_id` | 1 | User ID whose wallet receives the payments (user 1 is usually the first administrator) |
| `showPromotedLabel` | on | Shows a **Promoted** label on the rows |

## How a creator promotes content

- **A video**: open **My videos** and click **Promote Video** on the video row.
- **The channel**: open your own channel page and click **Promote My Channel**.

In the window, choose the **Start date**, the **End Date** and **how much to invest**, then confirm. The amount is taken from the creator's wallet immediately. The price per hour (amount ÷ hours) must be at least `minimumValuePerHour`, and the start must be in the future.

The promoted video or channel appears in the row during the chosen hours.

## Problems

| Problem | What to do |
| --- | --- |
| "User has not balance" | The creator must add funds to their wallet first. |
| "The minumum price per hour is: ..." | Choose a higher amount or a shorter period. |
| "Start date and time can not be shorter than now" | Choose a start time in the future. |
| The promoted row does not appear | Check that the home page uses the Gallery layout and that the promotion period has started. |

Promotion only changes where content is shown. It does not change who can watch a video, and it does not guarantee views. For video ads, see [Advertising](AVideo-Platform-Advertising).
