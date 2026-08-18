# VideoVoteSystem plugin

VideoVoteSystem creates contests around a playlist of videos. A contest has a voting period, vote limit, optional public ranking, and a separate judge user group.

## Create a contest in the UI

1. Create the playlist that will contain the contest videos.
2. Open **Admin → Plugins → VideoVoteSystem → Edit**.

![Open VideoVoteSystem configuration](https://github.com/WWBN/AVideo/assets/18009293/c7a9e8c8-e126-4e31-b810-e888cd7f606e)

3. Enter the title, description, start date, end date, and vote limit.
4. Select the existing playlist.
5. Choose whether rankings are shown and set the contest status.
6. Save. The plugin creates a **Judges for (contest title)** user group.
7. Add judge accounts to that group and test with separate judge and public accounts.

To let non-administrators create contests, edit the appropriate user group and enable **Can Create Contests**.

![User-group permission to create contests](https://github.com/WWBN/AVideo/assets/18009293/665aad59-a1d6-447f-9eeb-316c7f2820b3)

## Vote in the UI

1. Open the contest list and select the contest title.
2. Review a video and select **Vote**.
3. Select **Remove Vote** to withdraw it when the contest rules allow.
4. Open **Results** when rankings/results are available.

![Contest voting and results](https://github.com/WWBN/AVideo/assets/18009293/cceb7223-39c6-496f-9f6d-6d25d19e1f3f)

## Common questions

**Why can nobody vote?** Check contest status, start/end dates, vote limit, account eligibility, and video access.

**Why is a video missing?** Confirm it belongs to the selected playlist and is visible to the voter.

**Are judge votes separate?** Yes, accounts in the contest's generated judge group are treated separately by the contest workflow.

**Can I change the end date after voting begins?** Treat date/rule changes as an administrative policy decision and communicate them to participants; test the installed version before relying on a changed deadline.
