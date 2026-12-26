# Private videos with user groups

Follow the [visual access guide](Video-Access-and-Payment-Guide#2-give-selected-groups-access-without-charging) for private free access, multiple allowed groups, paid membership and a saved-rule test.

## Functionality

User groups decide who can watch a video:

- A video with no video/category groups and no other payment, password or mandatory restriction can be public. Video Status still controls whether it appears in lists.
- Ordinary visibility groups match **at least one** of the selected groups. Payment plugins and free viewing with ads can also grant access; these selections are not an independent mandatory prerequisite. Administrators can always watch.
- Groups linked to the video's **category** count too (see below).

Create groups in **Users Groups** in the left menu (or **Admin Panel → Contents → Users Groups**) → **New User Groups**.

For a category that must always require a particular membership, even when PPV or free playback with ads is enabled, use [mandatory playback access rules](Playback-Access-Rules). Configure the category once; its videos and subcategories inherit the rule. Only an administrator can create an explicit exception.

## Adding a Video to a User Group

1. Edit the video (**My videos**, or **Admin Panel → Contents → Videos**).
2. Turn off **Public Media**.
3. Under **Groups that can see this video**, turn on the groups that may watch it.
4. Save.

![Video editor with Privacy active, payment/Public Media switches and the group section](images/access-guides/video-privacy-overview.png)

This detail animation previews **Academy Members OR Academy Partners**; it does not save. Select **Save** on your own video to apply the choice.

![Preview of selecting allowed video groups](images/access-guides/choose-viewer-groups.webp)

[MP4 with playback controls](images/access-guides/choose-viewer-groups.mp4) · [Still image](images/access-guides/selected-viewer-groups.png)

Users cannot change the groups of their own videos when the CustomizeUser option `userCanNotChangeUserGroup` is on.

## User Group Categories

You can link user groups to a category: every video in that category is then restricted to those groups.

1. Open **Categories** (left menu, or **Admin Panel → Contents → Categories**) and edit the category.
2. Open the tab **User Groups** ("All the videos on this category will be restricted to the user groups below") and turn on the groups. Uncheck all to make the category public again.
3. Save.

In the video form, these groups appear with the label **Category User Group**.

![Category Form, User Groups tab: Academy Members turned on for the category](images/access-guides/category-user-groups.webp)

The category option **Privacy: Private** is something else: it only stops other users from adding videos to the category. It does not make videos private.

## Adding a User to a User Group

1. Open **Users** (left menu, or **Admin Panel → Contents → Users**) and edit the user.
2. Under **User Groups**, turn on the groups.
3. Click **Save changes**.

![User Groups detail: permanent Academy Partners membership selected for the example user](images/access-guides/user-membership-groups.png)

Video visibility and user membership must match at least one group. Selecting Members and Partners means **either group**, not both. If someone qualifies through a payment plugin, ordinary groups may not be the final restriction; use [mandatory playback access rules](Playback-Access-Rules) when needed.

After a change, the user may need up to 10 minutes, or to sign out and in again, before access changes.

## Automatic User Group Assignment

- **New users:** CustomizeUser option `userDefaultUserGroup` puts every new account in a group. See [Making content available only for logged users](Making-Content-Available-Only-for-Logged-Users-in-AVideo).
- **New videos:** [PredefinedCategory](PredefinedCategory-Plugin#usergroup-predefinition) can link every new video to a group.
- **Paying users:** [Subscription](Subscription-Plugin) (recurring payments) and [PayPerView](PayPerView-Plugin) (one-time payment) are paid add-ons that give buyers access to the groups of their plan while the purchase is valid, and remove it when it ends.

To check why a user can or cannot watch a video, see [Video privacy: troubleshooting access](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup).

# Examples

## Example 1: Restrict Access to Premium Content

Create a group **Premium Subscribers** and a Subscription plan that supplies membership for the paid period. Link premium videos to this group and add a mandatory group rule if membership must always be required. Do not also assign permanent manual membership when paid access must expire. Manual groups are appropriate for access you intend to manage yourself, such as free partner training.

## Example 2: Create Private Categories

For internal training videos, create a group **Internal Employees**, add the employees to it, and link the **Training** category to the group (tab **User Groups** of the category). Every video in that category is then restricted to employees.

## Example 3: Allow External Access to Specific Videos

Create a group **External Access**, add the outside users to it, and link only the videos they may see to that group. To end their access, remove them from the group (or use a Subscription plan with an end date).

## Example 4: Enforcing Login for Video Viewing

To let only signed-in users watch new videos:

1. **Create a user group** named **Registered Viewers**.

   ![User Groups Form with the name Registered Viewers](images/access-guides/new-user-group.webp)

2. **Link new videos automatically** with the [PredefinedCategory](PredefinedCategory-Plugin#usergroup-predefinition) plugin, so every new video is linked to **Registered Viewers**: **Plugins** → **PredefinedCategory** → **Default Category**, column **Site Default User Group**. Changes are saved as soon as you tick a group.

   ![PredefinedCategory: Site Default User Group](images/access-guides/predefinedcategory-user-group.webp)

3. **Add new users automatically**: in CustomizeUser, set `userDefaultUserGroup` to **Registered Viewers**.

   ![CustomizeUser parameter userDefaultUserGroup (User default user group)](images/access-guides/user-default-user-group.webp)

For existing users and videos, see the bulk commands in [Making content available only for logged users](Making-Content-Available-Only-for-Logged-Users-in-AVideo).

## Example 5: Multi-Level Access – Free, Registered, Subscribers, and Premium

| Level | How |
| --- | --- |
| Free, no sign-in | Leave the video **Public Media**, with no group. |
| Free, sign-in required | Link the video to **Registered Viewers**; new users join it through `userDefaultUserGroup` (Example 4). |
| Subscribers | Create a **Subscribers** group and a [Subscription](Subscription-Plugin) plan that gives access to it. Link subscriber videos to it. |
| Premium | Create a **Premium** group and a separate, more expensive plan for it. Link premium videos only to it. |
| One-time purchase | Use [PayPerView](PayPerView-Plugin) for viewers who prefer to pay once. |

Whether ads are shown to each level depends on your ad and payment plugin settings; test each level with a normal account.
