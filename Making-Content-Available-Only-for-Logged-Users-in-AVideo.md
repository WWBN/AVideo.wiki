# Making content available only for signed-in users

There are two ways. Use the second one when the videos must really be protected.

| Way | Result |
| --- | --- |
| **A. Hide the site from visitors** (`userMustBeLoggedIn`) | Visitors who are not signed in see a sign-in form instead of the home page, channel, trending and video pages. Quick, but not real protection (see below). |
| **B. User groups** (steps 1–4) | Require signed-in membership; add a mandatory playback rule when payment/ads alternatives must not bypass it. |

Summary of way B:

1. [Create a user group](#step-1-understanding-user-groups) and [link videos and live streams to it](#creating-and-adding-content-to-user-groups).
2. [Link new videos automatically](#step-2-automating-video-association-with-user-groups) with the PredefinedCategory plugin.
3. [Add new users automatically](#step-3-adding-users-to-user-groups) with the CustomizeUser plugin.
4. [Update existing users and videos](#step-4-bulk-operations-for-existing-content-and-users) with two server commands.

## Quick option: hide the site from visitors

Turn on `userMustBeLoggedIn` in **Admin Panel → Settings → Social Login Settings** (or **Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters**). The optional `userMustBeLoggedInCloseButtonURL` adds a button on the sign-in form that leads to the address you choose.

Limits of this option:

- Embedded players on other sites still play.
- Search engine crawlers can still see the pages, so the site can still appear in search results.
- Video titles and thumbnails can still appear in feeds, the sitemap and apps.

To protect the videos themselves, use user groups.

## Step 1: Understanding User Groups

User groups decide who can watch videos and live streams. Ordinary groups match at least one video/category group, while plugins can also grant access. To always require registered membership, use a [mandatory playback rule](Playback-Access-Rules) for **Registered Viewers**. Administrators keep their existing access. See the [visual group walkthrough](Video-Access-and-Payment-Guide#2-give-selected-groups-access-without-charging).

### Creating and Adding Content to User Groups

1. **Create a group**, for example **Registered Viewers**: **Users Groups** in the left menu → **New User Groups**. Details: [Private videos with user groups](Create-non-public-videos-and-deal-with-user-groups).
2. **Link videos**: edit the video, turn off **Public Media** and turn on the group under **Groups that can see this video**. To enforce this prerequisite even with payment/ads alternatives, also configure **Playback access rules → Require membership in selected user groups → Registered Viewers → Save** on the video or category.
3. **Link live streams**: on the live stream settings, use **Groups That Can See This Stream** ("Uncheck all to make it public").

![Linking content to a user group](https://github.com/WWBN/AVideo/assets/18009293/67e24ad0-b913-4b5c-8c30-854bce571967)

## Step 2: Automating Video Association with User Groups

The [PredefinedCategory](PredefinedCategory-Plugin#usergroup-predefinition) plugin can link every new video to a user group automatically.

## Step 3: Adding Users to User Groups

- **By hand:** **Users** → edit the user → **User Groups**.
- **Automatically for new users:** **Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters** → set `userDefaultUserGroup` to the group. This also applies to users created by social login. After setting it, create a test account and check that it got the group.

![Default user group in CustomizeUser](https://github.com/WWBN/AVideo/assets/18009293/94c17b65-70fd-4075-9a39-c3e922f64df0)

## Step 4: Bulk Operations for Existing Content and Users

Steps 2 and 3 only affect **new** videos and users. For the ones you already have, use these command-line tools once.

**Advanced (server access needed).** Back up the database first ([How to make a backup](How-to-make-a-backup)). Open a terminal on the server (SSH). The scripts must be started from the `install` folder.

### Bulk Updating Existing Users and Videos

#### For Existing Users

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php addAllUsersIntoUserGroup.php
```

The script lists your groups as `[number] name`. Type the number of the group and press Enter. Every user is added to that group; their other groups are kept.

#### For Existing Videos

```bash
cd /var/www/html/AVideo/install
sudo -u www-data php addAllVideosIntoUserGroup.php
```

1. The script first asks "Do you want to remove instead of add the video into the usergroup? (yes/no)". Type `no` to add.
2. It lists your groups as `[number] name`. Type the number of the group and press Enter.

Every video is linked to that group. Running it again with `yes` removes that group from every video.

### Managing New Users and Videos

After the bulk update, keep `userDefaultUserGroup` (step 3) and PredefinedCategory (step 2) set, so new users and videos join the group automatically.

## Problems

| Problem | What to check |
| --- | --- |
| A user who should have access cannot watch | The user is in the group, and has signed out and in again (access can take up to 10 minutes to change). See the diagnostic command in [Video privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup). |
| Visitors can still watch | The video is still **Public Media** or not linked to the group, or you are testing as an administrator. |
| "This user group does not exists" from the script | You typed a number that is not in the list. |
