# Technical payments and fulfillment

Audience: developers and advanced administrators. Baseline reviewed: 2026-10-29. This page describes implementation behavior, not provider-account or financial advice.

## Separate three outcomes

| Outcome | Evidence |
| --- | --- |
| Provider accepted/settled a payment | Verified provider transaction/invoice state |
| Wallet was credited | Committed local ledger/idempotency record |
| Requested access was fulfilled | Rental, subscription renewal or live-event entitlement |

A browser success message, approved agreement or funded wallet does not alone prove all three outcomes.

## Shared wallet processing

`YPTWallet::processPaymentOnce()` serializes provider payment claims using a database lock and transaction, then records processed identifiers. Provider retries, browser return and polling can converge on the same purchase; duplicate-delivery handling is essential.

`YPTWallet::runPaymentStep()` uses a savepoint inside the active payment transaction. A failed rental/renewal can be undone while legitimate wallet funding remains. A database error has different handling from an unsupported/unrelated event or a fulfillment result of false.

Read the [wallet reference](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-YPTWallet) and actual provider implementation before changing transaction nesting, retry responses or idempotency identifiers.

## Provider flows

| Integration | Current behavior to trace |
| --- | --- |
| [StripeYPT](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-StripeYPT) | Single-payment card confirmation happens in the browser; charge.succeeded delivery processes credit. Duplicate handling considers provider timestamps and local pending credit. Refund state is re-read. |
| [PayPalYPT](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-PayPalYPT) | Local checkout records are reconciled by return, webhook/IPN and polling. Provider state is re-read; agreement approval alone grants nothing. |
| [BTCPayments](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-BTCPayments) | Marketplace-mediated invoices, polling reconciliation and callback delivery. The marketplace bridge is a separate service/repository. |
| [AuthorizeNet](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-AuthorizeNet) | Pending-payment records, verified transaction processing, recurring plans and periodic reconciliation. |
| [RazorPayYPT](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-RazorPayYPT) | Provider verification and wallet/fulfillment processing through its specific webhook path. |

Provider credentials, webhook registration and sandbox/production selection belong to each site's/provider configuration. They are not interchangeable across installations. Do not create/delete webhooks as an incidental side effect of a purchase path unless that is the verified supported contract.

## Plans and entitlements

Mandatory category/video prerequisites are a separate layer: [Playback access](https://github.com/WWBN/AVideo/wiki/Technical-Playback-Access). They run before PPV/ad-based grants, do not themselves grant an ad-free benefit, and are also checked before a normal video rental wallet debit. For already received provider funds, preserve the existing wallet transaction/savepoint reconciliation rather than retrying or charging again.

Subscription, FansSubscriptions, PayPerView, PayPerViewLive, Gift and DiskUploadQuota maintain distinct plan/entitlement workflows. Confirm the selected product, server-side amount, payer, recipient, validity window and completion state. A plan identifier is meaningful only in its owning plugin/version.

PayPerView whole-plan purchases store both `expiration` (a local datetime) and `php_expiration_time` (a Unix timestamp). `PayPerView::getGroupsFromUser()` and `getUsersFromGroup()` accept either unexpired representation for timezone compatibility. `Ppv_plans_has_users::setExpiration()` synchronizes the timestamp and records the current interpreting timezone whenever the date explicitly changes; a status-only save preserves the existing timezone and timestamp. The legacy `save()` fallback only initializes an empty timestamp and cannot correct a previously populated one. A shortened date with an old future timestamp therefore continues granting dynamic groups. Repair only verified affected purchases using their intended date/timezone, preserve payment history, and check access after the 30-second group cache and any existing 600-second video session cache. Do not bulk rewrite timestamps using a different timezone. The setter regression suite covers shortening, extension, new purchases, legacy rows, edits from another timezone, and status-only saves from another timezone.

Existing purchases can be repaired together with `php plugin/PayPerView/install/repairPlanExpirations.php` (preview only), then `php plugin/PayPerView/install/repairPlanExpirations.php --apply --backup=/private/path/purchases.before.json` under an authorized maintenance task. This is a CLI-only command, not an automatic web-request migration. `PpvPlanExpirationRepair` strictly parses each purchase's stored timezone and datetime; missing legacy timezone/timestamp values, invalid dates and dates outside the signed INT range are reported and left untouched. Apply requires InnoDB and an exclusive private backup outside the website root. It locks and rechecks every candidate, aborts on concurrent edits, backs up original rows before writing, changes only `php_expiration_time`, and verifies every other field is unchanged. Rerunning the preview should find no remaining repairable mismatches. This preserves valid other plans rather than disabling users or deleting purchase history. The unit suite tests preview, timezone handling, preservation, idempotency, concurrent changes, rollback and backup protection. The opt-in local MySQL test is `docker exec -e AVIDEO_PPV_EXPIRATION_REPAIR_TESTS=1 avideo-avideo-1 php /var/www/html/AVideo/plugin/PayPerView/tests/ppv-expiration-mysql.php`; it shadows the purchase table with connection-local temporary tables and never rewrites real purchases.

View counts can be financially relevant when MonetizeUsers is enabled. Inspect actual reward consumers before treating statistics mutations as cosmetic.

The MySQL expiration regression also calls the real `Ppv_plans_has_users::setExpiration()` and inherited persistence path, then re-reads the database with the read cache bypassed. It verifies shortening an existing date into the past, extending it into the future, changing the interpreting timezone, and inserting a new purchase. Each check compares the stored datetime, Unix timestamp and timezone. These are connection-local temporary purchase records, not customer account edits or a browser form test.

Plan history (`page/userInfoPlans.php`) and history totals (`page/userInfo.php`) now use `Ppv_plans_has_users::getExpirationTimestamp()`: a populated `php_expiration_time` is compared with Unix `time()`, and the remaining-time counter uses those same instants. The row shows its recorded timezone. Comparing `strtotime(expiration)` with `getDatabaseTime()` incorrectly marked a still-valid plan expired when PHP/browser and MySQL used different timezones. The helper preserves the previous database-wall-clock comparison for old rows and individual rentals without a timestamp; this display correction does not change playback authorization SQL or repair customer data. The local MySQL regression additionally includes the actual admin save endpoint and real history template for past/future edits in America/Fortaleza, America/Regina, UTC and Asia/Tokyo, using temporary purchases only. It does not drive Chrome or make a payment.

## Incident investigation

Correlate safe provider transaction/invoice identifiers with the local checkout, wallet log and fulfillment record. Distinguish an unpaid/confirming/expired purchase, a delivery retry, a completed credit and a failed fulfillment step. Inspect transaction rollback and HTTP/provider retry behavior before manually replaying events.

Use provider sandboxes or an explicitly authorized local testnet workflow for end-to-end checks. No real purchases, refunds, webhook deliveries or provider-account changes were performed to create this documentation.


## Separate Marketplace: Send Money receipt security (2026-11-09)

This applies to the PHP Marketplace (streamphp.com/marketplace) in its separate repository,
not AVideo's independently versioned StripeYPT plugin. Local changes must be
deployed before this behavior can be expected on a server.

`marketplace/CDN/StripeYPT/sendMoney.json.php` is POST-only and accepts the amount
only as plain USD with at most two decimals (USD 1 minimum unchanged). It records the
returned PaymentIntent's ID, integer cent amount, USD currency, customer and mode in
the originating PHP session and saves the session (`session_write_close()`) before
returning the client secret; without an active session it answers 503, so nobody is
charged in a browser that could not show the receipt. `SendMoneyReceipt.php` keeps
the newest 20 records with a 24-hour authorization TTL (PHP session garbage
collection may end them earlier). The browser return in
`CDN/Manager/sendMoneyReceipt.php` rejects malformed, missing, other-session and
expired IDs with 404 before contacting Stripe.

The receipt retrieves the intent with expanded `latest_charge` using the configured
server key and a pinned `Stripe-Version: 2022-11-15`. The bundled Stripe PHP SDK
7.77 sends no version, so without the pin the account default applies; stored
webhook events use the older `charges` list, and on such versions expanding
`latest_charge` fails, which would have rejected every legitimate receipt. It
requires succeeded status, the exact session-recorded amount fully received,
matching customer/currency/mode, a captured paid charge linked to that intent and
no refund (including partial) or dispute. It exposes only the printable
ID/amount/status. Provider failures and unconfirmed payments return 503 and never
render a successful receipt; the server log names only the exception class or the
failed checks. The page has private/no-store caching, no-referrer, noindex and a
restrictive CSP, and releases the session lock before the Stripe call.

The former URL `email`, `amount`, `status` and `cart` fields have no authority and
are ignored. The page no longer reads cart files, sends mail, creates transaction
lock files, credits a wallet or grants a plugin; it shows the manual
plugin-activation instructions that the removed customer email carried. Customers
no longer receive an email receipt from the Marketplace (Stripe's own receipt
emails depend on Dashboard settings). Billing keeps the cart link through the
existing "pending" admin email sent when the intent is created: the checkout posts
its cart reference, and the email lists the cart code, cart total, cart owner,
whether the total matches the charged cents and the signed-in account next to the
PaymentIntent ID. The signed webhook's "success" admin email has the same
PaymentIntent ID but no cart; match them by ID before enabling plugins. These
fields are informational. Do not use this receipt as automated order fulfillment
or infer that public intent creation now has rate limiting, CAPTCHA or a new
authentication requirement.

Deploy `sendMoneyReceipt.php`, `SendMoneyReceipt.php`, `sendMoney.json.php` and
the checkout page `sendMoney.php` together. Receipt links from before deployment
lack session authorization and are rejected. The isolated
`tests/test_send_money_receipt.php` exercises malicious inputs, session isolation,
amount/customer/mode mismatches, unpaid/refunded/disputed charges, API failure,
expiry/storage bounds, the real SDK request shape against a fake HTTP client,
amount validation, session persistence and both endpoints end to end with real
PHP file sessions and fake includes. No production payment, provider contact or
mail is needed for this test.

## Marketplace BTC verification failures

The separate Marketplace bridge rejects malformed/error invoice and payment-method responses before calculating a BTC balance. The verification endpoint returns HTTP 502 and `error: true`, allowing a later read; it does not confirm or replay a payment. `getInvoiceBalance()` returns false on verification failure, so payout callers cannot treat an error object as money. Valid response totals keep the numeric contract; non-BTC currency amounts are not added to BTC totals. Test using isolated API fixtures, never production payment replays.
