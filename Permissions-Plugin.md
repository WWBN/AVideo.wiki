# Permissions plugin

Permissions grants selected administrative tasks through user groups without making every helper a full administrator. Users receive the combined permissions of all groups they belong to.

## Common permission types

| Permission | Allows |
| --- | --- |
| Comments Admin | Edit/delete comments on videos |
| Videos Admin | Manage videos owned by other users |
| Videos Moderator | Change supported video publication/status fields |
| Users Admin | Edit users and group membership without granting administrator status |
| User Groups Admin | Create/edit/delete user groups |
| Cache Manager | Clear supported site/page caches |
| Sitemap | Generate the sitemap |
| Log | Open the log viewer |

Other enabled plugins can add more permission choices.

## Assign permissions in the UI

Only an administrator should grant or remove them.

1. Create a user group for one job, such as **Video Moderators**.
2. From **Admin → Plugins**, use **User Groups Permissions** on a plugin that exposes permissions; or edit the group from **User Groups**.
3. Select only the permissions required for that role and save.
4. Add a test user to the group.
5. Sign in as that user and verify both allowed and forbidden actions.

![Assign plugin permissions to user groups](https://user-images.githubusercontent.com/18009293/97604887-c26f9180-19ec-11eb-97e3-d4c0c04da455.png)

![Permissions on the User Groups page](https://user-images.githubusercontent.com/18009293/97605015-e7fc9b00-19ec-11eb-8340-bd4a3caf0429.png)

## Common questions

**Why does a user have more access than expected?** Review every group assigned to the user; permissions are combined.

**Should I grant Videos Admin for ordinary moderation?** Prefer the narrower Videos Moderator permission when it covers the job.

**Why is a permission missing?** The plugin that defines it may be disabled or the current version may use another permission name.
