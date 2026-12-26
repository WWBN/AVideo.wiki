# BlockonomicsYPT has been removed

AVideo no longer includes the Blockonomics checkout, payment callback or wallet button. Existing orders and wallet entries remain in the database.

Before updating an older site, stop accepting new Blockonomics orders. Reconcile pending invoices with the provider and check wallet credits while the old callback is still available. Remove the callback from your provider settings once the last order is settled.

For new Bitcoin payments, configure [BTCPayments](BTCPayments-Plugin) and enable its button in [YPTWallet](YPTWallet-Usage). Existing orders do not transfer automatically.
