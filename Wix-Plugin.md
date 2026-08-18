# Wix plugin

The Wix plugin connects eligible AVideo pay-per-view plans based on user groups with paid Wix Stores orders.

Wix Stores is Wix's own e-commerce platform. If you are building your site using Wix and have a Wix Business plan, then you can add the Wix Stores app to the Wix Editor to access many useful e-commerce features. Wix Stores enables you to: Sell merchandise, including digital products, subscriptions, and product bundles.

# Requirements

To integrate the Wix Stores with AVideo you will need to have the [PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin) and create plans based on user groups (NOT per videos)

# Integration
1. Then you need to go to the [Wix developer site](https://dev.wix.com/dc3/my-apps/) and create a new APP
1. At the top, click on the "Add Webhook" button and select, from the API Category dropdown, the Wix Stores option
1. Select only the envent Order paid **(Make sure you do not select any other option)**
1. For the Callback URL Add the URL informed in your plugins page `{$global['webSiteRootURL']}plugin/Wix/webhook.php`
1. Save it
1. Copy and paste the public key on the Webhooks screen into the Avideo->plugin->Wix parameters
1. Click on Test Your App on the Wix dev page then select Dashboard
1. Install the application on the intended Wix site.

## Common questions

**Why does a paid Wix order not grant access?** Check the Order Paid event, callback URL, public key, AVideo logs, user matching, and the user-group-based PPV plan.

**Can I use per-video PPV plans?** This integration requires plans based on user groups, as described above.
