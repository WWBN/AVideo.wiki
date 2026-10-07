The **Video Ad Events Report** shows what happened with the video ads on your site: how many ads started, were watched to the end, skipped or clicked, per video, per user and per event type. It covers ads from the [AD_Server](AD_Server-Plugin) and [GoogleAds_IMA](GoogleAds_IMA---Videos-Ads-on-your-page) plugins.

## Accessing the Report

1. Log in as an admin (only admins can open it).
2. Go to **Admin Panel → Plugins**.
3. On the **AD_Server** or **GoogleAds_IMA** row, click **Advertising Reports**.

The report belongs to the AD_Server plugin. It needs **AD_Server** enabled and its tables installed (**Install tables** button), even if you only use GoogleAds_IMA.

Click the **?** button for a guided tour of the page.

## Filter Options

### Date Range

Choose **This Week**, **This Month**, **Last Month**, **Last 2 Months** or **This Year**, or type your own **Start Date** and **End Date**.

### Campaign Type

The **Campaign Source** list:

- **All Campaigns**: every recorded ad event.
- **Own Videos (AD_Server)**: events linked to a video of an AD_Server campaign.
- **Third Party Ads (GoogleAds_IMA)**: events not linked to an AD_Server campaign, for example ads from your GoogleAds_IMA tags or any other VAST ad server.

### Event Type

**Select Event Type** lists only the event types already recorded on your site. Choose one, or **All Event Types**. The most common:

| Event | Meaning |
| --- | --- |
| `AdStarted` | The ad started playing |
| `AdFirstQuartile` / `AdMidpoint` / `AdThirdQuartile` | 25% / 50% / 75% of the ad was played |
| `AdCompleted` | The ad played to the end |
| `AdSkipped` | The viewer skipped the ad |
| `AdClicked` | The viewer clicked the ad |
| `AdPaused` / `AdResumed` | The viewer paused / resumed the ad |
| `AdError` | The ad could not play |
| `AdMuted` / `AdUnmuted`, `AdFullscreen` / `AdExitFullscreen`, `AdRewind` | The viewer used these player controls during the ad |

You may also see `Impression` and `Error`, sent by the tracking links inside AD_Server campaigns.

### Referrer

**Referrer** filters by the outside website the viewer came from (for example a site that embeds your videos). Choose **All Referrers** to include everything.

### Report Type

| Report | What it shows |
| --- | --- |
| **Ads Per Video** | Number of ad events for each video |
| **Ad Types Overview** | Number of events of each type |
| **Ads for a Single Video** | Events for one video (choose it in **Video**) |
| **Ads by User** | Events on the videos of one user (choose it in **User**) |
| **List Videos and Total Ads by User** | Each video of one user with its total |

## Generating the Report

Click **Generate Report**. The selected filters and the total appear on the right.

## Interpreting the Results

### Chart

A bar chart shows the totals for each video or event type.

### Data Table

Below the chart, a table lists each **Label** (video or event type), its **Total** and the **User** (video owner). Click a video or a user to open a report about it.

Ad events are not the same as video views or unique viewers: one viewer can create many events.

## Downloading the Report as CSV

After generating the report, click **Download CSV** below the table. Open the file in Excel, LibreOffice or Google Sheets.

## Common questions

| Problem | What to check |
| --- | --- |
| The **Advertising Reports** page shows an error or is empty | Enable AD_Server and click **Install tables**. Check the date range. |
| No events from GoogleAds_IMA | Ads must really play: check the [GoogleAds_IMA troubleshooting](GoogleAds_IMA---Videos-Ads-on-your-page#troubleshooting). Viewers with ad blockers send no events. |
| An event type is missing from the list | The list shows only types already recorded on your site. |
