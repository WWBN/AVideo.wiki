# Technical guide to retiring BlockonomicsYPT

The current Streamer no longer ships the plugin or the YPTWallet adapter. There is no invoice, status or callback handler for this provider. The old plugin row and the historical `blockonomics_order` table are retained. No automatic credit, refund or migration runs.

Follow the [upgrade checklist](<BlockonomicsYPT-Plugin-(Deprecated)>) before switching an active installation. Configure [BTCPayments](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-BTCPayments) separately.
