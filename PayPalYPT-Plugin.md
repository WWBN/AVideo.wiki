# PayPalYPT plugin

PayPalYPT connects supported one-time and subscription payment workflows to a PayPal application. Start with PayPal sandbox credentials and test the complete return/callback flow before enabling live payments.

## Configure it in the UI

1. In the [PayPal Developer Dashboard](https://developer.paypal.com/dashboard/applications/), create an application for the correct sandbox account.

![Create a PayPal application](https://user-images.githubusercontent.com/18009293/156456090-12b42707-1b8d-457c-859e-c64ec2bf8c37.gif)

2. Copy its client ID and secret.
3. In AVideo, open **Admin → Plugins → PayPalYPT → parameters**.
4. Replace every example/default credential with your own sandbox client ID and secret.
5. Leave `disableSandbox` unchecked while testing.
6. Save and complete a sandbox purchase, cancellation, and failed-payment test.
7. When live credentials are ready, replace both values with the live pair and check `disableSandbox`.

![Switching from sandbox to live PayPal](https://user-images.githubusercontent.com/18009293/156451688-17bb7b67-5f3a-43bb-91ce-e6cd95f60ec7.png)

To let users add wallet funds through PayPal, enable the matching PayPal option in [YPTWallet](YPTWallet-Usage).

![Enable PayPal in YPTWallet](https://user-images.githubusercontent.com/18009293/156451863-ae39a08a-cf84-41bc-bf03-32345c216e5b.png)

## Payouts

Automatic creator withdrawals require PayPal Payouts approval for the live account. Approval and account requirements are controlled by PayPal and may change.

![PayPal Payouts account status](https://user-images.githubusercontent.com/18009293/156457079-5df152b2-3fcb-4eb8-b0e6-032b1118204f.png)

![PayPalYPT final-settings example 1](https://user-images.githubusercontent.com/18009293/156456507-5715d2b2-57e7-4071-9ba8-cf0f164307a5.png)

![PayPalYPT final-settings example 2](https://user-images.githubusercontent.com/18009293/156456541-649244db-ccaa-43a9-891e-02d45461214c.png)

Screenshots can become outdated; use the values and mode shown in the current dashboards.

## Common questions

**Why does checkout work but access/wallet credit is missing?** Check the PayPal transaction state, return/callback request, AVideo log, currency/amount, and the related wallet/plan configuration.

**Can sandbox and live credentials be mixed?** No. The client ID, secret, buyer account, transaction, and mode must belong to the same environment.

**Why is automatic withdrawal unavailable?** Confirm live PayPal Payouts approval, recipient eligibility, plugin configuration, and the withdrawal record.

**May I send the client secret in a support ticket?** No. Rotate any exposed secret and share only sanitized errors and transaction IDs.
