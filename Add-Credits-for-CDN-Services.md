# Add credit to AVideo CDN services

AVideo CDN and CDN Storage use the balance shown in the Marketplace CDN dashboard. Add credit before enabling production traffic and assign a monitored billing e-mail address.

## Add credit in the UI

1. Open the [AVideo Marketplace](https://streamphp.com/marketplace/) and sign in to the account that owns the site.

![Sign in to the CDN account](images/cdn-credit-sign-in.gif)

![Original sign-in example](https://github.com/WWBN/AVideo/assets/18009293/eb0bdd2d-c53f-4bda-9d7e-7bb798062720)

2. Create an account if necessary. Use a password manager and verify the account e-mail.

![Create a CDN account](images/cdn-credit-create-account.gif)

![Original account-creation example](https://github.com/WWBN/AVideo/assets/18009293/fbdbb87d-837f-486b-a7df-f1e000dc704c)

3. Select **CDN** and confirm that the dashboard shows the intended site/account.

![Open the CDN dashboard](images/cdn-credit-dashboard.gif)

![Original CDN dashboard example](https://github.com/WWBN/AVideo/assets/18009293/b10219b1-aa36-4a27-92ba-964adc34653b)

4. Open **Billing**.

![Open CDN billing](images/cdn-credit-billing.gif)

![Original billing-tab example](https://github.com/WWBN/AVideo/assets/18009293/2a394032-7482-4114-b8a7-5b1315b92c3f)

5. Select **Recharge Account**, enter the amount and required billing information, review the displayed terms, and submit once.

![Recharge the CDN balance](images/cdn-credit-recharge.gif)

![Original recharge example](https://github.com/WWBN/AVideo/assets/18009293/7ccafcfe-37c7-4b7c-89d2-426bf21c7e54)

6. Confirm the new balance, receipt, transaction status, and notification e-mail before sending production traffic.

## Manual recharge compared with auto-recharge

| Option | Advantage | Risk to manage |
| --- | --- | --- |
| Manual recharge | Every payment is explicitly approved | Service can stop if warnings are missed |
| Auto-recharge | Reduces interruption caused by a low balance | Amount, card, limits, and billing e-mail must be monitored |

Controls and billing rules can change. Read the values and conditions displayed in your account and use the [current price page](https://streamphp.com/marketplace/CDN/prices) instead of relying on an old screenshot.

## Common questions

**Why did the balance not change?** Check the selected account, payment status, card authorization, and receipt. Do not submit the same charge repeatedly while the first is pending.

**Can CDN and storage use the same balance?** The dashboard shows which enabled services debit the account. Review traffic and storage separately when estimating usage.

**What happens when credit is exhausted?** Follow the warning and service-state information shown in the current dashboard/terms. Keep an origin-capacity or maintenance plan for billing failures.

**What may I send to support?** Send the Marketplace user ID, site domain, time, amount, and transaction reference. Never send a full card number, security code, password, or API key.

Related guides: [CDN plugin](CDN-Plugin), [CDN Storage](CDN-Storage), and [storage comparison](Storage-Options). Billing assistance is available through [professional support](mailto:developer@streamphp.com).
