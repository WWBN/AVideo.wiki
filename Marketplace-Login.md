# Sign in to the AVideo Marketplace

Open [AVideo Marketplace](https://streamphp.com/marketplace/) and select **Sign in**.
Choose **Facebook**, **Google**, or your AVideo account from tutorials.avideo.com.
Installations with GitHub configured also offer **Continue with GitHub**.
Approve the provider's normal sign-in request. A completed login returns to the
Marketplace and shows **Sign out** and **Account #...** in the navigation.

Provider approval alone does not mean that the Marketplace session was saved.
If the page still shows **Sign in** after returning, report the provider, the time,
and the error shown. Do not send passwords, access tokens, or app secrets.

Sign-ins with the same provider-verified email can open the same Marketplace
account. Existing provider identifiers keep their existing account. Old duplicate
accounts are not merged automatically.

The Marketplace session is separate from other websites and AVideo installations
on the same domain. After the session isolation update, sign in again once.
Other websites' sessions do not need to be cleared.

For administrators: [Marketplace login configuration and diagnosis](Technical-Marketplace-Login).


## Marketplace payment receipts

For the Marketplace's **Send Money** card checkout, open the receipt in the same
browser used to start the payment. The updated receipt checks the payment with
Stripe and shows only the confirmed amount and transaction. An old link, another
browser or an expired session can no longer open it. Contact billing with the real
transaction reference if you need help; do not pay again just to obtain a receipt.

Opening or refreshing this page no longer sends receipt emails. A receipt confirms
the payment only: plugin activation is handled separately. Values or an approved
status written into a URL or an older email are not proof of payment.
