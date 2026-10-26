# VideoVoteSystem plugin

The VideoVoteSystem plugin runs video contests. You put the competing videos in a program (playlist), create a contest for it, and signed-in users vote for their favorite videos until the end date. Votes from a jury (judges) are counted separately from public votes.

This is a separately distributed commercial add-on. See the [AVideo plugin marketplace](https://streamphp.com/marketplace/) or contact AVideo for package availability. A catalog entry does not necessarily mean the package is available for purchase.

## Enable it

1. Go to **Admin Panel → Plugins** and find **VideoVoteSystem**. If the row shows **Install tables**, click it first.
2. Turn on the switch.

## Create a contest

1. Create a program with the contest videos. See [Programs, playlists and series](<Program-(Playlist)-to-series>).
2. Open the contest editor: click **Create a Contest** in the left menu, or **Edit** on the VideoVoteSystem row in **Admin Panel → Plugins**.

![Open VideoVoteSystem configuration](https://github.com/WWBN/AVideo/assets/18009293/c7a9e8c8-e126-4e31-b810-e888cd7f606e)

3. Fill in **Title**, **Description**, **Start Date** and **End Date**.
4. Set **Votes Limit**: how many votes each user can give in this contest. Choose a number (1 or more).
5. Set **Show Ranking** (**Yes** lets everyone see the results) and **Status** (**Active**).
6. Choose the **Playlist** and click **Save**.
7. AVideo creates a user group called **Judges for** *contest title*. Add the jury members to that group in **Admin Panel → Contents → Users**.

To let non-administrators create contests, give their user group the **Can Create Contests** permission in **Admin Panel → Contents → Users Groups** (this needs the [Permissions plugin](Permissions-Plugin)).

![User-group permission to create contests](https://github.com/WWBN/AVideo/assets/18009293/665aad59-a1d6-447f-9eeb-316c7f2820b3)

## Vote

1. Open the contest page: in the contest editor, click the contest title in the list. Share this page address with your audience.
2. During an active contest, between its start and end dates, signed-in users click **Vote** under a video. **Votes Remaining** shows how many votes they have left.
3. **Remove Vote** takes your own vote back before the contest ends. Each user can vote once per video and cannot exceed the contest-wide **Votes Limit**.
4. **Results** shows a chart with "Public" and "Judge" votes for each video.

![Contest voting and results](https://github.com/WWBN/AVideo/assets/18009293/cceb7223-39c6-496f-9f6d-6d25d19e1f3f)

**Results** is visible to administrators and to the contest creator, and to everyone when **Show Ranking** is **Yes**.

## Problems

| Problem | What to do |
| --- | --- |
| "You cannot vote: Contest is inactive" | Set the contest **Status** to **Active**. |
| "You cannot vote: Contest is expired" | The **End Date** has passed. |
| "You cannot vote: You reach the maximum of votes" | The user has used all votes allowed by **Votes Limit**. |
| The contest has not started | Wait until **Start Date**, or correct the dates in the editor. |
| Nobody can vote at all | Check that **Votes Limit** is a number (1 or more) and that voters are signed in. |
| A video is missing from the contest | Add it to the contest program and make sure it is visible to voters. |
| A judge's votes count as public votes | Add that user to the **Judges for** *contest title* group. |

## Compatibility and checks

The current review covers VideoVoteSystem **3.10** and the matching Streamer user-group save fix. Keep both updated: contest creation needs the saved ID of its jury group. Existing contest IDs and vote records are retained.

Local validation covered contest creation, a future start date, guest/ownership restrictions, playlist membership, vote limits, vote removal, empty results and desktop/mobile Chrome. Limits are checked inside a transaction to serialize concurrent submissions. Results identify videos by ID even when titles are equal.
