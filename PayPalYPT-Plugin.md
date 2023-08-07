The PayPalYPT plugin enables you to accept payments via PayPal on your AVideo platform. This guide will walk you through the process of setting it up.

**Prerequisites:** 
You need to have a PayPal account. If you do not have one, you can create it on [PayPal's website](https://paypal.com/).

**Steps:**

1. **Retrieving your PayPal API keys:**
   - Log into your [PayPal Developer Dashboard](https://developer.paypal.com/developer/applications).
   - Click on "Create App" on the right side of the page.
   - Enter a name for your app and click "Create App".
   - Now you can view and manage your client ID and secret. These are your PayPal API keys.

   ![Create PayPal App](https://user-images.githubusercontent.com/18009293/156456090-12b42707-1b8d-457c-859e-c64ec2bf8c37.gif)

2. **Saving your PayPal API keys in AVideo:**
   - Go to your AVideo platform and navigate to the PayPalYPT plugin settings.
   - Enter your PayPal client ID and secret in the respective fields.

   ![Add PayPal Keys](https://user-images.githubusercontent.com/18009293/156451511-4900297b-a3a2-4e7e-823d-6c77c258b6b8.png)

3. **Enabling live payments:**
   - If you have retrieved live API keys (not test/sandbox ones), make sure to enable live payments.
   - Check the `disableSandbox` option in the PayPalYPT plugin settings.

   ![Disable Sandbox](https://user-images.githubusercontent.com/18009293/156451688-17bb7b67-5f3a-43bb-91ce-e6cd95f60ec7.png)

4. **Enabling PayPal on the YPTWallet plugin:**
   - Enable PayPal payment in the YPTWallet plugin parameters.

   ![Enable PayPal](https://user-images.githubusercontent.com/18009293/156451863-ae39a08a-cf84-41bc-bf03-32345c216e5b.png)

5. **Setting up PayPal Payouts for automatic withdrawal:**
   - PayPal Payouts need to be enabled for the live environment. You can do so in the [account status page](https://developer.paypal.com/developer/accountStatus).
   - After enabling, PayPal will ask you some questions. Answer them, and be prepared to provide a more complete description of how you will use their services in their follow-up email. This process may take a few days.

   ![Enable PayPal Payouts](https://user-images.githubusercontent.com/18009293/156457079-5df152b2-3fcb-4eb8-b0e6-032b1118204f.png)

6. **Finalizing the settings:**
   - Make sure the relevant options are checked as shown in the screenshots below.
   - After updating all the required fields, remember to save your settings.

   ![Final Settings 1](https://user-images.githubusercontent.com/18009293/156456507-5715d2b2-57e7-4071-9ba8-cf0f164307a5.png)
   ![Final Settings 2](https://user-images.githubusercontent.com/18009293/156456541-649244db-ccaa-43a9-891e-02d45461214c.png)

After following these steps, you've successfully set up the PayPalYPT plugin. Your AVideo platform can now process payments via PayPal and handle automatic withdrawals using PayPal Payouts.