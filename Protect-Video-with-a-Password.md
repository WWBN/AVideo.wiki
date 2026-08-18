# Protect a Video with a Password

Password protection is provided through the **CustomizeUser** plugin.

## Enable the feature

1. Open **Admin → Plugins**.
2. Enable **CustomizeUser**.
3. Open its settings.
4. Enable `userCanProtectVideosWithPassword`.
5. Save the plugin settings.

## Add a password to a video

1. Open **My Videos** or the administrator video manager.
2. Edit the video.
3. Find the password-protection field.
4. Set a strong, unique password and save.
5. Test in a private browser window while signed out.

## Important limitations

- Send the password through a different channel from the video link when possible.
- Do not reuse an account, email, database, or stream-key password.
- Anyone who receives the password can share it.
- Password protection is different from unlisted status, user-group access, and paid access.
- If cached/CDN media URLs or direct-file access are part of your architecture, verify that the complete playback path still enforces the intended protection.

For membership access, use [User Groups](Create-non-public-videos-and-deal-with-user-groups). For general visibility, see [Video Privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup).
