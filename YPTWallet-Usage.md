## YPTWallet Plugin Guide

The YPTWallet Plugin acts as a virtual wallet where users can store credits to use on the AVideo platform. These credits can be spent using additional plugins, providing a useful solution to circumvent third-party fees. The YPTWallet plugin integrates seamlessly with PayPal and Stripe. 

You can refer to the PayPalYPT plugin setup [here](https://github.com/WWBN/AVideo/wiki/PayPalYPT-Plugin) and StripeYPT plugin setup [here](https://github.com/WWBN/AVideo/wiki/StripeYPT-Plugin).

### Manual Requests

Upon each manual request, the administrator's specified email will receive a notification. 

#### Adding Funds

Users can top up their wallets if the site administrator accepts payment through various means. After making the payment, users need to notify the administrator, who can then approve or cancel the request. Once the payment is approved, the credits are automatically added to the user's wallet.

#### Withdrawing Funds

Users can request to withdraw funds from their wallets. Upon request, the requested amount will be deducted from the user's wallet and set as 'pending' in their transaction history. If the admin cancels the request, the deducted amount will be refunded to the user. If approved, the credits will be transferred to the admin's wallet.

### Configuration Options

You can customize the YPTWallet plugin with the following options:

- **decimalPrecision**: The decimal precision of the currency used on your site.
- **wallet_button_title**: The label for the top button.
- **add_funds_text**: The text that appears on the automatic add page (for PayPal).
- **add_funds_success_success**: Text shown upon successful addition of funds.
- **add_funds_success_cancel**: Text shown if adding funds is canceled.
- **add_funds_success_fail**: Text shown if adding funds fails.
- **transfer_funds_text**: Text displayed on the fund transfer page.
- **transfer_funds_success_success**: Text shown upon successful fund transfer.
- **transfer_funds_success_fail**: Text shown if fund transfer fails.
- **withdraw_funds_text**: Text displayed on the withdrawal page.
- **withdraw_funds_success_success**: Text shown upon successful withdrawal of funds.
- **withdraw_funds_success_fail**: Text shown if withdrawal of funds fails.
- **currency**: The abbreviation of your currency (e.g., USD).
- **currency_symbol**: The symbol of your currency (e.g., "$").
- **addFundsOptions**: A JSON array with value options for adding funds.
- **showWalletOnlyToAdmin**: Check this if only the admin should see the wallet at the top.
- **CryptoWalletName**: The label for each user's Cryptocurrency wallet address.
- **enableAutomaticAddFundsPage**: Check this to enable the use of PayPal.
- **enableManualAddFundsPage**: Check this to allow manual addition of funds (useful for using your own currency).
- **manualAddFundsMenuTitle**: The menu label.
- **manualAddFundsPageButton**: The label for the confirmation button.
- **manualAddFundsNotifyEmail**: The email address where add funds requests will be notified.
- **manualAddFundsTransferFromUserId**: The user ID to transfer funds from when an add funds request is approved.
- **enableManualWithdrawFundsPage**: Check this to allow manual withdrawals (useful for using your own currency).
- **withdrawFundsOptions**: A JSON array with value options for withdrawing funds.
- **manualWithdrawFundsMenuTitle**: The menu label.
- **manualWithdrawFundsPageButton**: The label for the confirmation button.
- **manualWithdrawFundsNotifyEmail**: The email address where withdrawal requests will be notified.
- **manualWithdrawFundsTransferToUserId**: The user ID to transfer funds to when a withdrawal request is approved.
