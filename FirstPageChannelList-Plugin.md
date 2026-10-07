# FirstPageChannelList plugin

FirstPageChannelList is a free plugin that makes your home page a list of channels. Each channel is shown with its videos, 10 channels per page, with a **Search Channels** box at the top. It has no options.

It only changes the home page. It does not change who can see which videos.

## Turn it on

1. Open the left menu → **Admin Panel → Design → First Page Style**.
2. Turn on **Channel**.
   This turns on FirstPageChannelList and turns off the other home page layouts.
3. Clear the cache (left menu → **Clear Cache Directory**) and open your home page in a private window.

If you turn the plugin on by hand in **Plugins**, note that it does nothing while YouPHPFlix2 (Netflix layout) is on.

## Common problems

| Problem | What to do |
| --- | --- |
| The old home page is still shown | Make sure **Channel** is on in **First Page Style** (or that YouPHPFlix2 is off), then clear the cache and reload with **Ctrl+F5**. |
| A channel is missing | Only active users with at least one video are listed. Check the user's status in **Admin Panel → Contents → Users** and that the channel has videos. |

See also: [Homepage Layout Options](Homepage-Layout-Options) · [Gallery Plugin](Gallery-Plugin) · [Configure a Netflix-style home page](Configure-a-Netflix-Clone-Page)
