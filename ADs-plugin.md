# ADs plugin

The ADs plugin shows banner ads in fixed places (positions) on your site. Each position can show ad code from a network such as Google AdSense, or your own images with a link. The plugin is free.

For the other kinds of ads, see the [advertising overview](AVideo-Platform-Advertising).

## Positions

| Position | Image size used by the editor |
| --- | --- |
| `leaderBoardTop`, `leaderBoardTop2`, `leaderBoardMiddle`, `channelLeaderBoardTop` | 728 x 90 |
| `leaderBoardBigVideo`, `sideRectangle` | 300 x 250 |
| The same names ending in `Mobile` (for example `leaderBoardTopMobile`) | 300 x 250 |

Phones use the `...Mobile` positions. Computers use the others.

To see where each position appears on your site, go to **Admin Panel → Plugins**, find **ADs** and click **Show Ads Positions**. Your home page opens with each position marked (only you, as admin, see the marks).

Each position has these options in **Edit parameters**:

| Option | What it does |
| --- | --- |
| `<position>` (for example `leaderBoardTop`) | The ad code for this position |
| `<position>Width` / `<position>Height` | Size used to crop uploaded images |
| `<position>ShowOnVideoPlayerPage` | Uncheck to hide this position on video pages (advanced option) |
| `<position>AllowUserToModify` | Lets creators with permission put their own images here (advanced option) |
| `<position>Label` | Name shown in the editor and in **Show Ads Positions** (advanced option) |

Advanced options appear when you check **Show Advanced Options** in the parameters window.

Other options: `doNotShowAdsForPaidUsers` (on by default: users with an active subscription see no ads) and `bannerIntervalInSeconds` (default 5: time between images when a position has several).

# Create an AD

## Using the Editor

Use the editor to show your own images (for example a sponsor banner).

1. Go to **Admin Panel → Plugins**, find **ADs** and click **Edit**.
2. On the left, choose a position.
3. Upload an image. It is cropped to the position's size.
4. Click **Save Image**.
5. In the list below, type the **URL** the image should open and a **Title**. Drag the images to change their order.
6. Click **Save Order and Metadata**.

When a position has more than one image, they rotate as a slideshow.

![ADs editor](https://user-images.githubusercontent.com/18009293/203066885-ff691a5b-910a-46f4-9a44-f964c7ad7d04.gif)

## Javascript Ads

Use this for AdSense or any network that gives you ad code.

1. Go to **Admin Panel → Plugins**, find **ADs** and click **Edit parameters**.
2. Paste the code in the field with the position name, for example `leaderBoardTop`. Use the `...Mobile` field for phones.
3. Click **Save changes**.
4. Open your site in a private window to check. A new ad unit can take some time before the network starts showing ads.

Use either images or code for one position, not both.

## Removing Default Ads

To stop showing ads in a position, empty its code field in **Edit parameters** and delete its images in the editor.

![Empty the ad code](https://user-images.githubusercontent.com/18009293/203066329-5218a258-ef63-4792-bb18-3e3603e80568.gif)

# Video owner ADs

You can let creators show their own images instead of your ads. When a visitor watches a video (or opens a channel) of that creator, the creator's images are shown.

## What AD position they can use

In **Edit parameters**, check **Show Advanced Options** and turn on `<position>AllowUserToModify` only for the positions creators may change.

![AllowUserToModify options](https://user-images.githubusercontent.com/18009293/203064622-b182378f-1f6f-43cb-b2a2-f13a2d5729ab.gif)

## Give permission to have custom ads

1. Go to **Admin Panel → Contents → Users** and edit the creator.
2. Check **Can have custom ads** and save.

The creator now sees a **Custom ADs** button in the left menu. It opens the same editor, with only the allowed positions. A creator can only add, change or delete their own ads, never the site-wide ads or another creator's.

![Give a user permission for custom ads](https://user-images.githubusercontent.com/18009293/203068562-f270ce5d-1c27-4288-a164-908238c35d1e.gif)

## Common questions

| Problem | What to check |
| --- | --- |
| A position is empty | Is the ADs plugin enabled? Is there code or an image for that position (and for its `...Mobile` version on phones)? Is `<position>ShowOnVideoPlayerPage` off on a video page? Is the viewer logged in with an active subscription? |
| Ad code saved but nothing shows | Check for an ad blocker and errors in the browser console. Ask the ad network whether the ad unit is approved. |
| The creator does not see **Custom ADs** | Check **Can have custom ads** on that user and that at least one position has `AllowUserToModify` on. |
