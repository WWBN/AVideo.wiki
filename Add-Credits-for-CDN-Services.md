# Add credit to AVideo CDN services

The AVideo [CDN](CDN-Plugin) and [CDN Storage](CDN-Storage) are prepaid services: they use the credit (balance) of your account in the AVideo marketplace. Add credit before you send real traffic through them.

## Add credit

1. Open the [AVideo marketplace](https://streamphp.com/marketplace/) and sign in with the account that owns the site's CDN. (You can also open the CDN panel from AVideo: **Plugins** → **CDN** row → **CDN** button.)

![Sign in to the CDN account](images/cdn-credit-sign-in.gif)

2. If you do not have an account yet, create one and confirm your e-mail address.

![Create a CDN account](images/cdn-credit-create-account.gif)

3. Click **CDN** in the top menu and check that the panel shows the right site.

![Open the CDN dashboard](images/cdn-credit-dashboard.gif)

4. Open the **Billing** tab. It shows your current balance.

![Open CDN billing](images/cdn-credit-billing.gif)

5. In **Recharge Account**, choose the amount, enter your card, accept the terms and click **Recharge Account** once.

![Recharge the CDN balance](images/cdn-credit-recharge.gif)

6. Check that the new balance appears in the **Billing** tab.

## Auto-recharge

In the same screen, **Auto-Recharge** adds credit automatically when the balance gets low. Choose the amount and click **Save Auto-recharge**. This avoids an interruption when you miss a low-balance warning; keep the card valid and watch your billing e-mails.

## Common questions

**The balance did not change.** Check that you are signed in to the right account and that the payment was approved. Do not submit the same payment again while the first one is pending.

**I paid, but CDN or Storage is still suspended.** The credited balance must be greater than zero to reactivate the service. A payment that leaves the balance at zero or below does not restore access. If the **Billing** tab shows a positive balance but access is still suspended, contact support with your site address and payment reference. Reactivation can fail even after a payment is credited; do not pay again just to retry it.

**Do CDN and CDN Storage use the same balance?** Yes, both use the account credit. Storage, replication and viewer traffic are billed separately; see the [current CDN price page](https://streamphp.com/marketplace/CDN/prices).

**What happens when the credit runs out?** The CDN is suspended and sends visitors back to your own server, so your site stays online but your server carries all the traffic. Videos in CDN Storage stop playing, and the terms allow deleting them 24 hours after the balance turns negative. Details: [CDN questions](CDN-Plugin#what-happens-when-my-cdn-credit-runs-out) and [Storage suspended](CDN-Storage#what-does-storage-suspended-mean).

**Does unused credit expire?** Yes. The CDN terms say unused balance expires after one year, and the CDN content is then deleted.

**Can I pay the CDN with my site's wallet balance?** No. Your site's [wallet](YPTWallet-Usage) belongs to your site and your users; the CDN credit is a separate balance in the marketplace, paid in the **Billing** tab.

**What can I send to support?** Your marketplace user number, site address, date, amount and payment reference. Never send a card number, security code, password or CDN key. Billing help: [professional support](mailto:developer@streamphp.com).
