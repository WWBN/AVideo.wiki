# User identification

The user identification is the name AVideo shows for a user on the site.

## What is it for?

Whenever a user posts something (a comment, a video, a chat message, ...), AVideo shows this name to refer to them. Other visitors can see it.

## What is the User Identification priority

AVideo uses the first of these that is not empty:

1. **Name**: the name field of the user's profile (not the login username)
2. **E-mail address**
3. **Username** (the one used to sign in)
4. **Channel name**
5. "Unknown User", if all of the above are empty

So a user who has not filled in a name is shown with their **e-mail address**.

Exception: the **@mention** list (when you type `@` in a comment or chat) never shows an e-mail address. It skips the e-mail, and also a username that is an e-mail address, and shows the channel name instead.

## Hide some of the User Identification options

To skip some of them, go to **Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters** and turn on:

- **Do NOT identify user by Name** (`doNotIdentifyByName`)
- **Do NOT identify user by Email** (`doNotIdentifyByEmail`)
- **Do NOT identify user by Username** (`doNotIdentifyByUserName`)

To avoid showing e-mail addresses publicly, turn on **Do NOT identify user by Email**. Users created by social login get the provider's e-mail address as username, so consider also **Do NOT identify user by Username**.
