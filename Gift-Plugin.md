# Gift plugin

Gift lets a user buy eligible subscription or pay-per-view access for another person. The recipient receives a one-time redemption link by e-mail.

![Gift purchase option](https://github.com/WWBN/AVideo/assets/18009293/1c2aaf58-c852-4edb-8987-c5f059ff2261)

## Requirements

| Requirement | Purpose |
| --- | --- |
| [YPTWallet](YPTWallet-Usage) | Pays for the gift |
| PayPerView or Subscription | Supplies eligible access plans |
| Working site e-mail | Delivers the redemption link |
| Correct public HTTPS URL | Lets the recipient open the link safely |

![Gift choices](https://github.com/WWBN/AVideo/assets/18009293/2d94f0a3-75a5-4db7-a594-ffa43135f8de)

## Buy a gift in the UI

1. Fund the buyer's AVideo wallet.
2. Open the buy page provided by the wallet/monetization workflow.
3. Choose the eligible PPV or subscription item and select **Buy as a Gift**.
4. Enter the recipient's e-mail, gift duration, and optional message.
5. Review the price and confirm once.

![Gift details and purchase](https://github.com/WWBN/AVideo/assets/18009293/3124eee3-1b2a-4193-97db-b2bafd07ea41)

The buyer can review gift history and redemption status.

![Gift history and status](https://github.com/WWBN/AVideo/assets/18009293/c7e276ff-0583-4f75-8030-a265754c02a9)

## Recipient workflow

1. Open the gift e-mail.
2. Confirm that the link uses the expected AVideo domain and HTTPS.
3. Sign in or create the intended recipient account.
4. Redeem the code once.
5. Confirm that the access and expiration match the gift.

## Common questions

**Why did the recipient not receive the e-mail?** Check the address, spam folder, SMTP delivery log, and the gift history before buying again.

**Can a gift code be used twice?** It is intended for one redemption. Treat the link as private until redeemed.

**Is a gift recurring?** A gift is a one-time purchase for the selected access period. It does not automatically renew for the buyer.

**Why did redemption fail?** Check whether the code was already used, expired, belongs to another site, or requires a different signed-in account.
