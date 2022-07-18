In recent years, web browsers have set stricter policies regarding automatic video playback. In the past, autoplay was allowed in Desktop browsers but not allowed in mobile browsers (mainly to prevent unwanted data consumption over a mobile network connection), but the rules have changed and things are not that simple anymore.

Unfortunately, none of the HTML5 players in the market don't have full control on autoplay; The browser decides whether the video should play automatically or not. Note that in most environments, after a video is played, the next video can start automatically without the need for additional user interaction.

Our solution at the moment is as follows: When loading the page with a player, we will try to play the video. If this is not possible due to browser prevention, we will try to play the video again, but with the sound set to mute.

However, you can change the behavior of the player. but it needs to be done in each of the browsers (client). The options are as follows:

## Autoplay behaviors

1. When the browser **does not allow autoplay** with sound: The volume is forced to mute and the video plays without sound.
2. When the browser **allows autoplay**: Video plays automatically with sound.
3. When the browser **prohibits autoplay**: The browser prevents the video from playing, the video will not play until user interaction.

## How to change the autoplay behavior

* Chrome: https://developers.google.com/web/updates/2017/09/autoplay-policy-changes
* Safari: https://support.apple.com/guide/safari/ibrw29c6ecf8/mac
* Firefox: https://support.mozilla.org/en-US/kb/block-autoplay

## Enable or disable the autoplay by default

In the site configurations menu, you can set up the default behavior if you want your videos to autoplay or not.

![image](https://user-images.githubusercontent.com/18009293/94139269-bcabec80-fe3f-11ea-8bbb-e2ce9f31e593.png)

## User overwrites the default autoplay

By default the browser will load the value chosen by the administrator in the site settings, however, all site users can choose whether they want the videos to play automatically or not. to do this just change the auto-play button available in all videos. the chosen value will be memorized in the browser and used as default from now on

![image](https://user-images.githubusercontent.com/18009293/94139558-3643da80-fe40-11ea-93a3-7843dabdab73.png)