# BlockonomicsYPT Plugin — Deprecated

This payment plugin is marked **deprecated** in the current AVideo code. Do not choose it for a new payment setup.

If an existing site still depends on it:

1. Do not disable or replace it during an active payment without a migration plan.
2. Record the plugin, YPTWallet, currency, callback, and order settings.
3. Confirm pending payments and refunds before migration.
4. Choose a currently supported payment plugin and test it in the provider's sandbox/test mode.
5. Remove old API keys and callback URLs from the provider after migration is complete.

For an existing site, the HTTP callback URL to keep in the Blockonomics store settings is shown in the plugin description in **Admin Panel → Plugins**. It looks like `https://your-site.com/plugin/BlockonomicsYPT/callback.php?secret=...`, where the secret is the plugin option `Secret`. The plugin options are `APIKey`, `Secret` and `ExpireInSeconds` (default 600), and the wallet option is `enablePlugin_YPTWalletBlockonomics` (experimental).

API keys and callback secrets are credentials. Never publish the callback URL, because it contains the secret.

For new Bitcoin payments, use [BTCPayments](BTCPayments-Plugin) instead.

## Historical configuration screenshots

These images are kept for administrators who must identify an older installation during migration. The provider screen may look different today.

![Historical Blockonomics store and API-key screen](https://user-images.githubusercontent.com/18009293/126653463-5eee76b5-290a-4bfa-a0c1-463ff77355d0.png)

![Historical Blockonomics callback configuration](https://user-images.githubusercontent.com/18009293/126653584-64a3d295-9ca3-471a-960c-83271466dc37.png)

## Related payment plugins

| Plugin | When to consider it |
| --- | --- |
| [AuthorizeNet](AuthorizeNet-Plugin) | Connect an Authorize.Net merchant account. |
| [RazorPayYPT](RazorPayYPT-Plugin) | Connect Razorpay payments. |
| [BTCPayments](BTCPayments-Plugin) | Accept supported Bitcoin payments. |
| [YPTWallet](YPTWallet-Usage) | Give the site one wallet for paid features and user balances. |

See [payment options for content producers](Options-for-Paying-Content-Producers) and the [AVideo Marketplace](https://streamphp.com/marketplace/) for currently available payment products.

## Common questions

**Should I configure this on a new site?** No. It is retained for existing installations while they migrate.

**Can I disable it immediately?** First identify pending payments, callbacks, wallet records, and content access that depend on it; back up and test the replacement.
