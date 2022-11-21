> Make sure you know all types ads possible on YouPHPTube, click [here](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-Advertising)

Get the plugin GoogleAds_IMA.
GoogleAds_IMA integrate our video player with the Google IMA SDK and compliant with VAST 3.0 and VPAID 2 JS.

So to get the ads working ...

1. Sign in to your AdSense account.
1. In the left navigation panel, click My ads.
1. Click Other products.
1. Click Apply for AdSense for Video, and follow the steps in the interactive guide.

After approval, Google will be issued a unique publisher ID that you can use to request live video ads. You'll then be ready to start earning revenue through your video content.

Make sure you use your unique publisher ID and remove all instances of the adtest=on parameter to ensure that everything operates properly

If you need more information, follow this tutorial: https://support.google.com/adsense/answer/1705823

# Can I use this plugin with other VAST companies?

Yes you can use any VAST company as your choice

[AD_Server](https://github.com/WWBN/AVideo/wiki/Ad-Server-Plugin) you will host and play your own ads, you will not be connected to a company.

To play videos from any Video AD company you will need this plugin, it works with any VAST company

Regarding companies, I found this list [this link](https://www.adglare.com/top-ad-server-list), maybe it helps

# Users can set their own video Ads VAST URL

If you enable this option on the plugin

![image](https://user-images.githubusercontent.com/18009293/203067918-a744ab65-62ee-4895-ab4c-ccccce090271.png)

Publishers will have a new tab on "My Account", on this new tab he will be able to add some custom VAST URLs

![image](https://user-images.githubusercontent.com/18009293/203068022-52bb43bb-a7f6-41a2-a6e6-c3bb97ac01a8.png)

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
* {device_id}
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

## Different ad Tags

You can have up to 10 different AD tags. this is useful when you want to use the VMAP script for different APPs.

![image](https://user-images.githubusercontent.com/18009293/88318787-a4a9d680-ccf1-11ea-9503-964cb9e99408.png)

you can request the VMAP from the different tags using the API

`https://www.mycompany.com/plugin/API/get.json.php?APIName=vmap&videos_id=1807&optionalAdTagUrl=3`

## PHP Code as a VMAP tag

This is to improve the macros above. with this, you can basically create any macro. 

Just imagine you are writing a PHP Code, and play with strings and variables, concatenate them and we will execute the code, always when we find the $ (dollar symbol) as the first character in your URL.

Below we will describe an example

### #1 The tag on the parameters

You can also use tags like this in the optionalAdTagUrl on the plugin parameters:

`$tag = 'https://adscompany.com/vast?bnid=com.mycompany&lmt='.$_GET['x'];`

> Note, this does not start with HTTP or https, it starts with the $ symbol.

So the script will use this as a PHP code, and with the tag above the **x** value will transform into **lmt** in the URL

![image](https://user-images.githubusercontent.com/18009293/88320073-73caa100-ccf3-11ea-9318-c41a00a96c46.png)

### #2 The API Call

Now you can use the API to request a specific AD, form optionalAdTagUrl 3, for example. so you will request like this:

`https://www.mycompany.com/plugin/API/get.json.php?APIName=vmap&videos_id=1807&optionalAdTagUrl=3&ifa=[something dynamically from the device]&x=1`

![image](https://user-images.githubusercontent.com/18009293/88320263-b5f3e280-ccf3-11ea-8ad7-e5fdf981a03b.png)

### #3 The VMAP

will return a VMAP with the following links as the VAST content

`https://adscompany.com/vast?&bnid=com.mycompany&lmt=1&ifa=[something dynamically from the device]`
