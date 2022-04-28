# Advertisements

## Image Ads

The default ads system is Google AdSense, but we also support different ads providers

By default add your ad code on the Sites configuration menu -> Script Code -> Google Ad Sense

The ads will appear on the top and on the right side of your videos list (Just Like YouTube)

## Video Ads

Some companies also provide VAST/VPAID ads system. which is what we use to display ads on our videos
with this, you can set up video ads to appear while your users are watching your content for this you will need [GoogleAds_IMA](https://github.com/WWBN/AVideo/wiki/Plugin:-GoogleAds_IMA---Videos-Ads-on-your-page).

In case you do not want to use a third-party company to provide you with video ads you can use your own videos as video ads, with [AD_Server Plugin](https://github.com/WWBN/AVideo/wiki/Ad-Server-Plugin)


## Video Overlay Ads

This is just like image ads but will appear over your video.
The user will have a close button to hide the box

### Required plugins
* [AD_Overlay ](https://github.com/WWBN/AVideo/wiki/AD_Overlay-Plugin) 

Learn more about advertisement [here](https://github.com/WWBN/AVideo/wiki/YouPHPTube-Advertising)

# Paid Content

You probably already know you can use AVideo Platform to delivery free content. but you also can use it to provide paid content.

For example, we have paid content on our Flix style site https://flix.avideo.com/

For now, we offer you 2 ways to delivery paid content to your users 

## 1 - Subscription

### Required plugins
* [Subscription](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin) 
* [YPTWallet](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage)

## 2 - PayPerView

### Required plugins
* [PayPerView](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin) 
* [YPTWallet](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage) 

# How your video publishers can make money

## Reward per view

Users that publish videos on your website can be rewarded based on the number of views.
We make our best to avoid fake views or views farms, check [here how the views count works](https://github.com/WWBN/AVideo/wiki/How-Video-Count-Works)


### Required plugins
* [MonetizeUsers](https://github.com/WWBN/Avideo/wiki/MonetizeUsers-Plugin) 
* [YPTWallet](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage) 


## Use the AD_Overlay plugin per user

Now you can select the option allowUserAds, with this each user will be able to add their own ad code.
Check the complete tutorial [here](https://github.com/WWBN/AVideo/wiki/AD_Overlay-Plugin)

## Donations

You can allow your users to share a donation link on their videos. to enable this feature go to the CustomizeUser plugin, edit the parameters and check the option **allowDonationLink**. All the users who have upload rights will be able to share their donation pages/links.

![image](https://user-images.githubusercontent.com/18009293/130230176-e0f4bb5c-1ad6-4c0f-8fa1-13aac4992f31.png)

Then inside each user profile, you will see a field called **Donation Link**, you can add a link to any donation gateway you have or create a hot site/page with information for donation. 

![image](https://user-images.githubusercontent.com/18009293/130230239-a7a5749e-ecd5-4ee4-8bf2-6383e70d2094.png)

> Look how Josh did with his donation page, he added this link to his donation button https://mytipjar.org/SeekingTheTruth

The user donation link will appear on their videos when someone is watching and also will appear on the Chat2 plugin when you are in his channel or video.

> Right now there is no way to get a cut from the donation. if you want to do something similar you may want to create a topMenu item with a site owner donation link, and manually manage it between publishers.