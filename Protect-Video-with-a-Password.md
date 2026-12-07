# Protect a video with a password

You can give a video a password. Viewers must type it before the video plays, on the video page and in embedded players. The feature is part of the CustomizeUser plugin, which is always on.

Other places that can start the video follow the same rule. Autoplay from the previous video opens the video page, which asks for the password. The Live plugin's "latest or live" embed (`plugin/Live/latestOrLive.php`) skips the video and shows the newest one the viewer can play.

## Check that the feature is on

**Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters**: `userCanProtectVideosWithPassword` must be on (it is on by default).

Keep it on while any video has a password: if you turn it off, the video page stops asking for the password.

## Add a password to a video

1. Open **My videos** (or **Admin Panel → Contents → Videos**) and edit the video.
2. Type the password in **Password Protected**.
3. Save.
4. Test in a private browser window while signed out. The page shows "*title* is Private" and "This Video Requires a Password"; after the right password and **Confirm**, the video plays. The password is remembered until the browser session ends.

![Video editor with Privacy active, Password Protected and Video Status visible](images/access-guides/video-privacy-overview.png)

This screenshot locates the field; no demonstration password was saved. For choosing between passwords, account groups and payments, use the [visual access guide](Video-Access-and-Payment-Guide).

## Change the password

When you edit a video that has a password, the **Password Protected** field looks empty (the password is stored scrambled and cannot be shown). Leave it empty to keep the current password, or type a new one to replace it. In current versions this form cannot remove a password completely.

## Good to know

- Anyone who has the password can share it. Send it separately from the link.
- A password is different from **Unlisted**, user groups and paid access; you can combine them. See [Video privacy](Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup).
- For members-only access, use [user groups](Create-non-public-videos-and-deal-with-user-groups) instead.
- The password protects the video page. To also stop people from opening the media files directly, see [SecureVideosDirectory](SecureVideosDirectory-Plugin).
