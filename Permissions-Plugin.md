# Permissions plugin

The Permissions plugin lets you give a user group some administrator tasks (for example, moderating comments) without making its members full administrators. It is free, included in AVideo and on by default. A user gets every permission of every group they belong to.

## Permissions it adds

| Permission | What members can do |
| --- | --- |
| **Videos Admin** | Edit and delete videos of any user, including the administrator's videos |
| **Videos Moderator** | Change the status of any video (Active, Inactive, Unlisted, ...), and publish videos waiting for moderation |
| **Upload Videos** | Upload videos |
| **Comments Admin** | Edit and delete comments on any video |
| **Users Admin** | Edit users and add or remove them from user groups, but not make them administrators |
| **Users Groups Admin** | Edit and delete user groups |
| **Live Stream** | Make live streams |
| **Cache Manager** | Clear the site and first-page cache |
| **Sitemap** | Generate the sitemap |
| **Log** | See the log file menu |

Other plugins add their own permissions when they are on, for example Live, Meet, Chat2, PlayLists, AI, YPTWallet and CustomizeUser (**Can use Donation Link**).

## Give a permission to a group

1. Create a user group for the job, for example **Video Moderators**: left menu **Users Groups** (or **Admin Panel → Contents → Users Groups**) → **New User Groups**.
2. Edit the group. In the panel **Group Permissions**, tick only the permissions the job needs and click **Save changes**.
   You can also do it per plugin: **Admin Panel → Plugins** → button **User Groups Permissions** on the plugin row.
3. Add a user to the group: **Users** → edit the user → **User Groups**.
4. Sign in as that user in another browser and check what they can and cannot do.

![Assign plugin permissions to user groups](https://user-images.githubusercontent.com/18009293/97604887-c26f9180-19ec-11eb-97e3-d4c0c04da455.png)

![Permissions on the User Groups page](https://user-images.githubusercontent.com/18009293/97605015-e7fc9b00-19ec-11eb-8340-bd4a3caf0429.png)

## Problems

| Problem | What to do |
| --- | --- |
| "The Permissions Plugin is not installed. Please install it if you want to customize the permissions." | **Admin Panel → Plugins** → **Permissions** row → click **Install tables**. |
| A user can do more than expected | Check every group the user belongs to; permissions add up. Prefer **Videos Moderator** over **Videos Admin** when moderation is enough. |
| A permission is missing from the list | The plugin that defines it is turned off. |

Related: [User permissions on upload, live and comments](Users-Permissions), [user groups and private videos](Create-non-public-videos-and-deal-with-user-groups).
