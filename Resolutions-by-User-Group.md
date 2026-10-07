# Resolutions by User Group

This feature limits which resolutions (240p, 360p, 720p, ...) the Encoder creates for videos uploaded by the users of a group. For example, free users get only 240p and 360p, while paying users also get 720p and 1080p.

It is part of the free **CustomizeUser** plugin. It needs an up-to-date Encoder, and it only affects videos encoded after you set it; existing videos keep their resolutions.

## Summary

The resolutions that are encoded for a video are those that are:

1. allowed by the groups of the user who sends the video to the Encoder (normally the uploader), **and**
2. enabled in the Encoder, **and**
3. not larger than the original video (the Encoder never upscales).

## Where to enable and configure

1. Open **Admin Panel → Plugins**, find **CustomizeUser**, click **Edit parameters**, turn on **Enable Resolutions by User Group** and save.
2. Open **Admin Panel → Contents → Users Groups**, edit (or create) a group. In the **Allowed Resolutions** panel, tick the resolutions this group may have, and save. If none is ticked, the group has no limit.
3. The resolutions the Encoder can create are set in the Encoder: **Configurations** tab → **Resolutions**.

To check the result, open the Encoder while logged in as the user: the **Resolutions** area of the upload page shows the resolutions that will be encoded for that user.

## How it is applied (details)

1. **User without groups, or feature disabled:** no limit.
2. **User in several groups:** the user gets every resolution ticked in any of their groups. Groups with nothing ticked add nothing.
3. **Encoder:** only the resolutions that are both allowed for the user and enabled in the Encoder are used.
4. **No match:** if none of the allowed resolutions is enabled in the Encoder, the Encoder ignores the limit and uses all its enabled resolutions.
5. **Original size:** resolutions larger than the original video are skipped. If the original is smaller than every remaining resolution, the smallest one is used.

### Example

- Encoder enabled: 240, 360, 480, 720
- User's group ("Free"): 240, 360
- Original video height: 480

Encoded: 240p and 360p.

If the group allowed only 240p, only 240p would be encoded. If the group allowed only 1080p (not enabled in the Encoder), the Encoder would use 240, 360 and 480 (720 is larger than the original).

## Problems

| Problem | What to check |
| --- | --- |
| The **Allowed Resolutions** panel does not appear | **Enable Resolutions by User Group** is on, and you are logged in as an administrator. |
| A user still gets all resolutions | The user is in the restricted group, the group has resolutions ticked, at least one of them is enabled in the Encoder, and the Encoder is up to date. |
