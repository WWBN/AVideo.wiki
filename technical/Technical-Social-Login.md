# Technical social login account binding

Reviewed on 2026-11-12 against the local Streamer changes for GHSA-9rvm-cfc4-q9g9 and GHSA-286v-rxqx-v42r. The latter changes are uncommitted; verify deployed source independently. LoginTwitter and LoginFacebook report plugin version `1.0`; the binding implementation belongs to Streamer core. Provider configuration plugins and MobileManager must be inspected independently of a deployed core version.

## Entry points and identity

`objects/login.json.php` and `plugin/MobileManager/oauth2.php` obtain a Hybridauth profile and call `User::getSocialLoginUserId()`. The web call passes `emailVerified = true`; the mobile call retains the helper's default `false`. The web flag also updates existing no-email accounts, including accounts first created through mobile and reattached legacy accounts, preserving the pre-binding behavior under `unverifiedEmailsCanNOTLogin`. Failure to persist that update refuses selection. Profiles with an email retain the existing `createUserIfNotExists(email, ...)` mapping: the account whose username is that email. The `emailVerified` argument is only the flag written to the account, not the provider's verification.

The provider's own verification is Hybridauth's `$userProfile->emailVerified`. Since GHSA-286v-rxqx-v42r, when it is set and differs from the email (Google and Yahoo leave it empty for `email_verified = false`), the email is ignored and the profile follows the no-email binding below: the email itself no longer authorizes account selection. Existing bindings and the legacy photo-based reattachment rules still apply. Adapters that leave it `null` (Apple, and Facebook's OIDC profile path) keep the email mapping. Facebook's access-token path, Twitter and LinkedIn copy the email into it, because those APIs return only a confirmed email (X documents `null` for an unverified one); that email keeps selecting the email-named account. This is accepted (GHSA-53pv-pc3f-6hqr, 2026-11-13): a confirmed email proves control of the mailbox, which password recovery already trusts, and moving these providers to ID binding would give every existing email-named Facebook/X/LinkedIn user a new empty account. AVideo ships no GitHub login plugin. A user whose earlier login used an unverified Google email normally gets a new `Google_<sub>` account instead of the email-named one.

Without an email, a provider identifier is required. Display names do not authorize selection of an arbitrary local account. A binding is the `socialLogin<Provider>` key in `users.externalOptions`, whose value is the complete identifier as a string. Normal usernames are `<Provider>_<identifier>`. Names exceeding the `users.user` column's 45-character limit use up to 12 provider characters, an underscore and 32 hexadecimal SHA-256 characters derived from the provider and full identifier. The full stored binding is still checked; a username alone does not establish ownership.

The bundled Hybridauth adapters populate identifiers from Twitter `id_str`, Facebook/LinkedIn `id` and Yahoo/Google/Apple `sub`. These are source mappings, not verification of a provider's current live API behavior.

The plugin's optional WordPress.com OAuth button uses the shared web/mobile endpoints: its adapter maps `ID` to the identifier and reports the exact email when verified, or an empty `emailVerified` otherwise. Unverified WordPress.com profiles therefore use the same provider-ID fallback. Custom WordPress sites use the separate binding flow below.

## Custom WordPress sites (GHSA-9wm7-g9h5-92xq)

Reviewed on 2026-11-17 against uncommitted local Streamer changes; LoginWordPress still reports version `1.0`. Verify deployed code independently. The plugin is deprecated and scheduled for removal; this is not a WordPress.com OAuth change.

`LoginWordPress::login()` authenticates through the configured site's `wp-json/wp/v2/users/me` endpoint. The `loginWordPressUser` external option binds an AVideo account to the returned positive numeric WordPress ID and the configured site's normalized scheme, lowercase host, nondefault port and installation path. A trailing slash or explicit default port does not change identity. Empty or invalid site addresses cannot supply a binding. Changing to another installation does not authorize reuse of an earlier installation's accounts, even on the same host. The earlier uncommitted host-only binding format is deliberately not accepted as an alias.

A serialized key/value lookup only supplies candidates: the decoded top-level option must match exactly. The selected account is then logged in by its numeric AVideo ID. An account already bound to another WordPress ID is refused. An unbound username can be attached only after `getVerifiedCredentialsUserId(false, true)` checks its local password with the existing failed-login penalty and returns that exact account ID; username/email alias resolution cannot select a different account. A current session must belong to the selected account and does not replace the local password check for a new binding.

Legacy binding holds the existing account-mutation lock, preserves other options, and must save successfully before login cookies, last-login writes or sign-in hooks run. New-account creation passes `onlyCreate = true` to `createUserIfNotExists()`, preventing its existing-account branch from saving or marking a competing account's email verified. The binding is in the INSERT; the database's unique username index also rejects a competing INSERT. The new optional arguments default to the existing behavior for other callers.

The password-saving option only chooses the initial local password; later WordPress password changes do not replace it. Database fallback remains a normal password login when WordPress authentication fails. Configured group assignment remains after account selection. The final login retains `ignoreEmailVerification = true` for this custom-site flow; it does not mark an existing account's email verified. LoginControl hooks run only in the final login, after binding persistence, and still enforce their configured challenges.

`tests/Security/LoginWordPressAccountBindingTest.php` exercises extracted production methods with the same in-memory infrastructure as the social-login tests. It covers identity collisions, current sessions, failed persistence, a simulated registration race, site changes, fallback, random initial passwords and group assignment. Real WordPress authentication, SQL collation/cache/concurrency, browser cookies and LoginControl challenges still require integration testing; these tests do not prove those end-to-end flows.

## Persistence and legacy accounts

New accounts receive their binding in the same INSERT as the account. `createUserIfNotExists()` accepts optional initial external options, applied only to new accounts; existing options are never replaced by that argument. Default group assignment and existing account creation rules remain in this helper.

The canonical username provides the fast lookup. For legacy or renamed accounts, a prepared `LOCATE(?, FROM_BASE64(externalOptions))` query locates serialized key/value candidates. Every candidate's decoded top-level option is checked before use, so nested or unrelated values do not authenticate an account. This fallback scans stored options; it is not indexed and needs performance evaluation for very large user tables.

An unbound legacy display-name account can be reattached only if its email is empty, it is not an administrator, and its stored photo URL exactly matches the nonempty provider photo URL, with no `default` substring. An already bound account requires the same identifier. A failed legacy binding save refuses authentication and permits a later retry. Shared/custom photo URLs without that substring have not been validated across all providers; this remains a limit of the legacy migration heuristic.

## Passwordless login and callers

For an object loaded with a user ID, `User::login(true)` now reloads that exact ID and requires active status instead of resolving its username through `find()` and its optional email alias. This prevents a validated social binding from logging into another account whose email matches the selected account's username. Objects constructed without an ID retain the existing username lookup. Password-based login is unchanged.

Email verification restrictions, session setup, remember-me credentials, last-login writes, `AVideoPlugin::onUserSignIn()` and session regeneration remain after account selection. LoginControl's 2FA/device behavior still runs through the existing hook; it is not bypassed by the binding helper.

Other trusted ID callers include Encoder callback authentication and recording workers. The change introduces no global Encoder/Streamer binding and changes no provider callback addresses, web popup handling or mobile success/error routes.

## Validation limits

`tests/Security/SocialLoginAccountBindingTest.php` uses token-extracted production construction, load/save, external option, account creation, selection and login methods with in-memory SQL and framework infrastructure. The fixture loads no installation configuration and writes no repository files; tests restore their globals. Endpoint assertions inspect source rather than execute OAuth.

Real provider consent/callback flows, browser cookie delivery, LoginControl challenges and native mobile handoffs still require integration testing with configured provider applications. Automated tests do not establish those flows work end to end.
