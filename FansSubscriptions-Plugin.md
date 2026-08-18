# FansSubscriptions plugin

FansSubscriptions lets a creator place selected videos behind a creator-specific fan subscription.

## Actors

this plugin involves 3 actors

The site administrator (admin)
The Content Producer (Creator)
The customer who will pay to watch the content (user)

## Rules

1. Only the (admin) can create plans and define their values, as well as the percentages (admin/creator)
1. The amounts paid by the (user) will go to the account (payment gateway) of the (admin), that is, the admin will receive the actual payment, and the commission referring to the content producer will go to the website's wallet, that is, only in a way virtual, so that in the future it can request its withdrawal.
1. Wallet withdrawal will follow the normal rules defined [here](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage#withdrawl-funds)

## Plugin configuration

![chrome-capture-2022-6-18](https://user-images.githubusercontent.com/18009293/179523840-f467a9db-f741-4a32-af72-8232384e3aff.gif)


## Creator view to enable fans only

![chrome-capture-2022-6-18 (1)](https://user-images.githubusercontent.com/18009293/179524213-707e0d56-60fd-4cf5-a4bf-74d95cb63a88.gif)

## Common questions

**Why is a Fans-only video still unavailable after payment?** Check plan status, creator association, payment, wallet/user-group record, expiration, and video privacy.

**Who receives the actual gateway payment?** The configured administrator gateway receives it; creator earnings are represented in the AVideo wallet until withdrawal.

**Can every creator make plans?** Plan creation and creator eligibility depend on administrator configuration and permissions.

