# BTCPayments plugin

BTCPayments lets a user add funds to their AVideo [wallet](YPTWallet-Usage) with Bitcoin. The plugin is free. Invoices are created and checked through the StreamPHP Bitcoin service (`streamphp.com/marketplace/BTC`), which needs a key for your site. The plugin is marked **under development** in the source, so test it before production use.

## Testnet compared with mainnet

| Mode | Uses real Bitcoin | Address setting | Use it for |
| --- | --- | --- | --- |
| Testnet | No | `siteWalletTest` | Testing the complete payment workflow |
| Mainnet | Yes | `siteWallet` | Real payments after testing |

Testnet coins have no monetary value. Mainnet transactions can have network and service fees and normally cannot be reversed.

## Configure it in the UI

1. Enable and configure [YPTWallet](YPTWallet-Usage). The **API** plugin must also be enabled.
2. Sign in as an administrator and go to **Admin Panel → Plugins**.
3. Enable **BTCPayments**, click **Install tables**, then **Edit parameters**.
4. Enter your own receiving addresses: `siteWallet` (mainnet) and `siteWalletTest` (testnet). The test address that comes with the plugin is only an example: replace it with one of yours.
5. Enter the `BTCMarketPlaceKey` issued for this site by the StreamPHP Bitcoin service.
6. Keep `useTestNet` on and click **Save changes**.
7. In the YPTWallet parameters, turn on `enablePlugin_YPTWalletBTC`.
8. On the BTCPayments row, use **Status** to check the connection to the service and **Edit** to review invoices and payments.
9. Complete a testnet payment before turning `useTestNet` off.

Never use a testnet address on mainnet or a mainnet address on testnet. Check a receiving address in your own Bitcoin wallet before accepting payments.

There is no webhook to set up in an outside dashboard. The service notifies your site at `https://your-site.com/plugin/BTCPayments/webhook.php`, so your site must be reachable from the internet.

## User payment flow

1. The user opens the wallet and selects **Add Funds**.
2. The user enters an amount and chooses Bitcoin.
3. The payment page displays a Bitcoin amount, address, and QR code.

![Choose Bitcoin when adding funds](https://github.com/user-attachments/assets/24df2966-2311-407a-b7e5-71fc68abb1a8)

![Bitcoin payment address and QR code](https://github.com/user-attachments/assets/66102248-34fc-4e0c-bbad-1d406ef0a9c8)

4. The user sends the exact amount using a wallet on the configured network.
5. When the service confirms the payment, AVideo credits the user's wallet.
6. The user can review the invoices in **My Account**, tab **BTC History**.

![Bitcoin invoice history](https://github.com/user-attachments/assets/3b321adb-108a-4f3c-b964-13a6e0208569)

## Common questions

**Why is the wallet not credited immediately?** The transaction may still be unconfirmed, may have used the wrong network or amount, or the notification to your site may have failed. Check the invoice with the **Edit** button.

**Does it support recurring Bitcoin charges?** No. It only adds funds to YPTWallet. Recurring access is handled by the plan, which is paid from the wallet balance.

**Are fees fixed?** No. Network and service fees can change. Check the amount shown before payment and the [current service terms](https://streamphp.com/marketplace/BTC/TermsOfService.php).

**What should be recorded for support?** Keep the invoice ID, transaction ID, network, time, amount, and sanitized logs. Never share wallet seed phrases or private keys.
