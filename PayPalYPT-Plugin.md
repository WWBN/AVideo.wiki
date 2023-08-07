The PayPalYPT plugin allows you to process payments via PayPal on your AVideo platform. Here's a step-by-step guide to set it up.

**Prerequisites:** 
You must have a PayPal account. If you don't have one, create it on [PayPal's website](https://paypal.com/).

**Steps:**

1. **Retrieve your PayPal API keys:**
   - Sign into your [PayPal Developer Dashboard](https://developer.paypal.com/developer/applications).
   - Click on "Create App" located at the right side of the page.
   - Enter a name for your app and click "Create App".
   - Your PayPal API keys, which include the client ID and secret, can now be viewed and managed.

   ![Create PayPal App](https://user-images.githubusercontent.com/18009293/156456090-12b42707-1b8d-457c-859e-c64ec2bf8c37.gif)

2. **Save your PayPal API keys in AVideo:**
   - Access your AVideo platform and go to the PayPalYPT plugin settings.
   - Enter your PayPal client ID and secret into the corresponding fields.

   ![Add PayPal Keys](https://user-images.githubusercontent.com/18009293/156451511-4900297b-a3a2-4e7e-823d-6c77c258b6b8.png)

3. **Enable live payments:**
   - If you have retrieved live API keys (not test/sandbox ones), make sure to enable live payments.
   - Tick the `disableSandbox` option in the PayPalYPT plugin settings.

   ![Disable Sandbox](https://user-images.githubusercontent.com/18009293/156451688-17bb7b67-5f3a-43bb-91ce-e6cd95f60ec7.png)

4. **Enable PayPal on the YPTWallet plugin:**
   - Activate the PayPal payment option in the YPTWallet plugin parameters.

   ![Enable PayPal](https://user-images.githubusercontent.com/18009293/156451863-ae39a08a-cf84-41bc-bf03-32345c216e5b.png)

5. **Set up PayPal Payouts for automatic withdrawal:**
   - PayPal Payouts must be enabled for the live environment. This can be done on the [account status page](https://developer.paypal.com/developer/accountStatus).
   - After enabling, PayPal will ask you a few questions. Answer them and expect to provide a more comprehensive description of how you will utilize their services in their subsequent email. This process may take several days.

   ![Enable PayPal Payouts](https://user-images.githubusercontent.com/18009293/156457079-5df152b2-3fcb-4eb8-b0e6-032b1118204f.png)

6. **Finalize the settings:**
   - Ensure the relevant options are checked as shown in the images below.
   - Don't forget to save your settings after updating all the required fields.

   ![Final Settings 1](https://user-images.githubusercontent.com/18009293/156456507-5715d2b2-57e7-4071-9ba8-cf0f164307a5.png)
   ![Final Settings 2](https://user-images.githubusercontent.com/18009293/156456541-649244db-ccaa-43a9-891e-02d45461214c.png)

Once you've followed these steps, your PayPalYPT plugin should be set up successfully. Your AVideo platform is now capable of processing payments through PayPal and handling automatic withdrawals with PayPal Payouts.
