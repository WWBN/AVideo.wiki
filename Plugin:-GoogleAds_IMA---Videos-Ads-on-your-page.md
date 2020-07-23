> Make sure you know all types ads possible on YouPHPTube, click [here](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-Advertising)

Get the plugin GoogleAds_IMA.
GoogleAds_IMA integrate our video player with the Google IMA SDK and compliant with VAST 3.0 and VPAID 2 JS.

So to get the ads working ...

1. Sign in to your AdSense account.
1. In the left navigation panel, click My ads.
1. Click Other products.
1. Click Apply for AdSense for Video, and follow the steps in the interactive guide.

After approval, Google will be issued with a unique publisher ID that you can use to request live video ads. You'll then be ready to start earning revenue through your video content.

Make sure you use your unique publisher ID and remove all instances of the adtest=on parameter to ensure that everything operates properly

If you need more information, follow this tutorial: https://support.google.com/adsense/answer/1705823


# Macros

We provide some macros so your script can dynamically replace the ADs provider VAST URL

### Macros the server will replace

* {ip}
* {ChannelName}
* {Category}
* {content_page_url}
* {cb}
* {video_duration}
* {width}
* {height}
* [VIDEO-TITLE-HERE]
* [ADS-TRACKING-ID]
* [DEVICE-USER-AGENT]
* [CONTENT-DISPLAY-WIDTH]
* [CONTENT-DISPLAY-HEIGHT]
* [LIMIT-TRACKING]
* {{ENCODED_URL}}
* {{CACHEBUSTER}}
* {{DURATION}}
* {{WIDTH}}
* {{HEIGHT}}


### List of variables we will get from the API device request

"ifa", "lat", "ifa_type","VWd", "VHt", "appid", "lmt"

