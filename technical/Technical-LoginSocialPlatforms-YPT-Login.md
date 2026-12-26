# Technical LoginSocialPlatforms (YPT Login broker)

Updated on 2026-12-24 for Streamer plugin `LoginSocialPlatforms` version `1.4` and broker `YPT-ME/ypt-login` version `1.2.0` (private repository). Verify deployed versions and enabled providers independently.

`plugin/LoginSocialPlatforms/` lets a site offer social sign-in through the shared broker at `https://auth.ypt.me` instead of its own provider apps. The broker runs Hybridauth with one app per provider and keeps no user profiles: the identity exists only inside a single-use code valid for 60 seconds.

## Upgrading the plugin

Use `LoginSocialPlatforms` for the plugin class and folder. AVideo resolves existing installations and restored database records by UUID. Provider settings, account bindings, session data and configuration keys stay the same.

Before deploying the broker, ensure every site has `plugin/LoginSocialPlatforms/callback.php`. Refresh cached sign-in forms and use `plugin/LoginSocialPlatforms/start.php` for direct links and app reviews. Provider apps continue to return to the broker.

## Files

| File | Role |
| --- | --- |
| `LoginSocialPlatforms.php` | Defines the provider switches. `getLogin()` skips the include on mobile apps and when every switch is off. |
| `view/loginButtons.php`, `view/LoginSocialPlatforms.css`, `view/LoginSocialPlatforms.js` | The `authCard` uses wrapping flex rows. A single provider fills the width without a separate heading. Iframes open the `loginYPT` popup. |
| `start.php` | Creates state and nonce, redirects to the broker |
| `callback.php` | Return from the broker; verifies, links the account, logs in |
| `Objects/LoginSocialPlatformsProtocol.php` | Pending attempts, start URL, JWT verification, provider list and JWKS validation (no AVideo dependencies) |
| `Objects/LoginSocialPlatformsAccount.php` | Account selection and creation over `LoginAVideoUserStoreInterface` (no AVideo dependencies) |
| `Objects/LoginSocialPlatformsUserStore.php` | The store over `User` and `sqlDAL` |
| `Objects/LoginSocialPlatformsBroker.php` | Broker URL, `providers.json` and JWKS caches, code exchange |
| `brokerKeys.json` | Embedded copy of the broker's public JWKS, used when the broker is unreachable |

## Usage reports and retention

Install or update LoginSocialPlatforms to create `loginsocialplatforms_usage` using `install/install.sql` or `install/updateV1.3.sql`. If a restored database lacks this table, the enabled plugin attempts the idempotent install on the first usage event or administrator report. This does not recover deleted local statistics. The plugin manager opens `plugin/LoginSocialPlatforms/report.php`. The page and its `format=csv` export require an enabled plugin and a local administrator. Both accept `from`, `to` (inclusive UTC dates within 90 days) and `provider`. Scheduled daily plugin maintenance removes older rows. Ensure the daily job runs.

`Objects/LoginSocialPlatformsUsage.php` counts starts, cancellations, errors, new accounts, links and sign-ins. A sign-in requires a successful login with the resolved user ID. Additional verification may leave a callback incomplete. Counts exclude standalone plugins. The distinct count uses a site-specific HMAC derived from the site salt, site URL and local account ID. An unavailable private salt prevents distinct counting, and changing it during the period can count the same account twice.

On exchange the plugin requests `outcomes=1`. A compatible broker returns a single-use receipt good for 10 minutes. The callback can send a best-effort `POST /outcome` with the receipt, site URL, result and optional account HMAC. No raw local ID, email or name is sent in this report. Set `$global['loginAVideoReportOutcomes'] = false;` in `videos/configuration.php` to disable these confirmations while keeping local statistics. Old versions on either side still sign in.

Broker operators with verified addresses in `ADMIN_EMAILS` can use `/admin` and `/admin/usage.csv` with the same filters plus `site`. Results use the original exchange day. Local counts use the event day. The broker hashes the supplied pseudonym again with the site and clears hashes older than the 90-day window on exchange or report access. It retains aggregate counts. Earlier daily token totals have an unknown site and no confirmed results. Missing confirmations count as unreported. Distinct totals across providers are calculated per site and cannot identify the same person across sites.

## Sign-in method in the profile menu

The broker callback and standalone OAuth login in `objects/login.json.php` pass the current provider to `User::setSignInMethod()`. `objects/SessionSignIn.php` maps known provider names to icons and masks confirmed email addresses before session storage. The indicator stores no provider token or full email address. The normal password path is identified inside `User::login()`, including when request initialization authenticates the user first.

The menu reads `$_SESSION['signInMethod']` only for the matching user. Sign-out clears the value, and a fresh login replaces it. Unknown methods, restored sessions without a recorded method and user impersonation show no indicator. The label has no role in authentication, authorization or account matching.

## Provider review on one site

Reviewers can open `https://auth.ypt.me/?review=tiktok` and choose **Sign in with TikTok** to start on the registered website. The destination comes from `PROVIDER_REVIEW_SITE`. Only providers in that site's review catalog get a review button.

For a provider awaiting approval, the broker operator can set `PROVIDER_REVIEW_SITE` to one HTTPS site root and prefix the provider's credentials with `REVIEW_`. Leave the corresponding public credentials unset. Open `plugin/LoginSocialPlatforms/start.php?provider=facebook&review=1` on that site. This link limits the destination site, not the visitor. Anyone who knows it can attempt login subject to the provider's own restrictions.

The plugin fetches `/review-providers.json?site=` using its configured site root without reading or writing the public cache. Local switches and standalone plugins still apply. The broker checks the site at start and uses the site saved in the session on callback. Review-only credentials stay off the public list and admin login.

To enable a provider for all eligible sites, move its credentials to the regular settings on the broker. To keep a link already sent to a reviewer working, retain `PROVIDER_REVIEW_SITE` and include the public provider ID in `PROVIDER_REVIEW_LINKS` (for example, `facebook`). The link uses the same credentials as the public button. Existing sites refresh the catalog automatically. The provider may still restrict access until it approves the app.

If the review catalog request returns no data, the plugin retries once. An unavailable catalog shows a temporary error. A valid empty list means review access is disabled. Code exchanges are never retried.

## Protocol

1. **Start** (`start.php?provider=&redirectUri=`). The provider must be in the current button list. `redirectUri` is kept only if `isSafeRedirectURL()`. `LoginAVideoProtocol::newPending()` stores `$_SESSION['loginAVideo']['pending'][<state>] = {nonce, time, provider, redirectUri}`. State and nonce are 32 bytes from `random_bytes()`, base64url. At most 5 attempts are kept, each valid for 10 minutes. The browser goes to `https://auth.ypt.me/start?provider=&site=<webSiteRootURL>&state=&nonce=`. The endpoint is limited by `enforceRateLimit('loginAVideo_start', 30, 300)`.
2. **Broker, before the provider.** It normalizes `site`: http/https only, host required, no user info, query or fragment, lowercase scheme and host, default port dropped, trailing slash. The return address is always `<site>plugin/LoginSocialPlatforms/callback.php` and is never read from the request. The broker checks the ban (below) and rate-limits per IP and per site. The provider callback is `https://auth.ypt.me/callback/<provider>`.
3. **Broker, after the provider.** It builds the claims, stores a single-use code (only its SHA-256) bound to site, state, nonce and claims for 60 s, and redirects with **GET** to `<site>plugin/LoginSocialPlatforms/callback.php?code=&state=`. GET because the AVideo session cookie is `SameSite=Lax` on HTTP and would not come with a cross-site POST. On a provider error or a refused site, it returns `?error=<access_denied|provider_error|site_disabled|broker_unavailable>&state=`.
4. **Callback.**
   - `takePending()` removes the state from the session, so it can be used only once and only within 10 minutes. A missing, unknown or reused state stops here.
   - The code is exchanged server to server: `POST https://auth.ypt.me/token` with `code` and `site`. It goes through `url_get_contents()` with `shouldVerifySSLCertificates(true)`, no redirects, at most 64 KB, and no session cookie.
   - The broker deletes the code on the first attempt. It returns the token only if `site` is the one the code was issued for and the site is still allowed.
5. **Token verification** (`LoginAVideoProtocol::verifyToken()`), in this order:
   - RS256 signature with the key named by the header `kid`: the embedded keys plus the broker JWKS, cached for 1 h and fetched again, at most every 5 minutes, when the kid is unknown;
   - `iss` equals the broker URL;
   - `aud` must exactly match either the configured `webSiteRootURL` or the broker's spelling of that root. `LoginAVideoProtocol::brokerSiteForm()` trims surrounding whitespace, lowercases the scheme and host, removes the default port and adds a missing trailing slash. It preserves the path's case and any non-default port. For example, `https://Example.com:443/AVideo` normalizes to `https://example.com/AVideo/`. An invalid root supplies no alternate value. The received `aud` is never normalized.
   - `exp`, `iat` and `nbf` with at most 60 s leeway, and a lifetime of at most 300 s;
   - `nonce` equals the session nonce (`hash_equals`).
   - Before account resolution, the verified provider must match the pending attempt and still be allowed by the site's current plugin settings.

   Every failure logs `AVideoLog::$SECURITY` with a reason, never the token, and shows a generic message on `user?error=`.
6. **Login.**
   - `LoginAVideoAccount::resolve()` (below) selects the account.
   - A different account already signed in is logged off first.
   - For a new session, `User::login(true)` reloads the selected ID, requires `status = 'a'`, applies `unverifiedEmailsCanNOTLogin` and runs `AVideoPlugin::onUserSignIn()`.
   - If LoginControl requires email confirmation on this device, it signs the user out and redirects the broker callback to the site's sign-in page with instructions or a delivery error. The address stays out of the URL. AJAX sign-ins keep their JSON response. After confirming the device, sign in again.
   - After successful sign-in, the page goes to the stored `redirectUri` only if it is on the same site, or closes itself when `window.name == 'loginYPT'`, like `objects/login.json.php`.

The callback name does not end in `.json.php` on purpose. `autoCSRFGuard()` refuses cross-site arrivals on those files, and this page is protected by the state, the nonce and the single-use code.

The mobile app flow (`plugin/MobileManager/oauth2.php`) is not changed and `getLogin()` returns nothing in the app. A future mobile return can be added as a second fixed callback path that the broker derives from the site, keeping the rule that the return address is never taken from the request.

### Token claims

`iss`, `aud`, `iat`, `nbf`, `exp`, `jti`, `nonce`, `provider`, `provider_user_id`, `sub` (`<provider>|<id>`), `email`, `email_verified`, `name`, `given_name`, `family_name`, `picture` (https only), `locale`. The plugin trusts `email_verified` only when it is the JSON boolean `true`, and requires `sub` to match the provider and ID.

The broker sets `email_verified` per provider:
- Google, LinkedIn (OpenID) and Twitch: their `email_verified` claim.
- Apple: the `email_verified` claim of the signed id_token, after checking its issuer and audience.
- Facebook: confirmed whenever an email is returned. Accounts created with a phone number have no email.
- Discord: the `verified` field.
- GitHub: a verified entry of `/user/emails`.
- Microsoft, X (Twitter), TikTok and Steam always return `email_verified=false` from the broker. Account matching uses the provider ID only.

## Ban check (broker)

1. A host on the broker's blocklist (`.env` or the admin panel) is refused for every URL on that host.
2. A development allowlist of exact site URLs skips the lookup.
3. Otherwise the broker calls `GET https://search.ypt.me/verify.php?url=<site>`. It allows the site only when `verified === true`, `status !== 'ban'` and `isPrivate === false`. `verify.php` also adds an unknown site to the directory.

Positive decisions and bans are cached for 10 minutes. When search does not answer, the last positive decision is used for up to 24 h, and a site never allowed before is refused. The check runs at start, before issuing the code and again before issuing the token.

## Account selection (`LoginAVideoAccount`)

Bindings are `users.externalOptions["loginAVideo<Provider>"] = provider_user_id` (for example `loginAVideoGoogle`). This prefix is distinct from `socialLogin<Provider>` because Facebook, Apple and Microsoft IDs are per app. Lookups use the serialized-pair `LOCATE()` candidate query of `User::getSocialLoginUserId()` and trust only the decoded option.

1. **Existing binding** → that account.
2. **`email_verified === true`.** Candidates are accounts whose `user` or `email` equals the address, case-insensitive.
   - One candidate: it is used.
   - Several: the username match wins, then the only one with `emailVerified = 1`. Otherwise the login is refused (`ambiguous_email`) and the user is asked to sign in with a password.
   - The chosen account gets the new binding.
   - No candidate: a new account is created with username = email and `emailVerified = 1`, through `createUserIfNotExists(..., onlyCreate = true)`.
3. **The chosen account has `emailVerified = 0`.** Before login, its other `loginAVideo*` and `socialLogin*` bindings are removed, the email is marked verified, the password is replaced with a random one and `setRecoverPass(true)` replaces any pending recovery link. The password change revokes remember-me cookies and app tokens, because `User::getUserHash()` embeds the password hash. PHP sessions that are already open are **not** ended: AVideo has no helper for that, and the maintainer accepted the limitation on 2026-12-22 (comment in `LoginAVideoUserStore::secureUnverifiedAccount()`).
4. **No verified email.** The email is never used to select an account, and it is not stored.
   - The account is found or created only through the binding, with username `ypt_<provider>_<id>` (hashed to 45 characters when needed).
   - An existing unbound account with that username is refused.
5. **Admin accounts** are refused unless `$global['loginAVideoAllowAdmins'] = true` is set in `videos/configuration.php`. This is not a plugin parameter, so a broker problem cannot become admin access on every site. Inactive accounts are refused too. Both checks run before any change.

Profile: name, first and last name, email (only a verified one, only when the account has none) and photo are filled only when empty. Provider photo URLs expire, so the image is downloaded with `url_get_contents()` (SSRF-safe, TLS verified, at most 5 MB), checked with `getimagesizefromstring()` (JPEG, PNG, GIF or WebP) and saved as `videos/userPhoto/photo<id>.png`, the path `User::updateUserImages()` uses.

## Buttons

**Edit parameters** stores eleven booleans in the existing plugin data object. The fields are `enableGoogle`, `enableFacebook`, `enableApple`, `enableLinkedIn`, `enableMicrosoft`, `enableTwitch`, `enableDiscord`, `enableGitHub`, `enableTwitter`, `enableTikTok` and `enableSteam`. New installations default to true. Missing switches for X (added in 1.2), TikTok and Steam (added in 1.4) follow automatic discovery only if all previous providers were enabled. A custom selection, including an empty selection, keeps newly added providers off until explicitly enabled. No schema change is required.

The X (Twitter) provider uses ID `twitter`, callback `/callback/twitter` and OAuth 2.0 with PKCE. The broker calls `GET /2/users/me` for the profile. Check API billing before setting `X_CLIENT_ID` and `X_CLIENT_SECRET` on the broker. Leave them unset to keep the provider out of the public catalog. The standalone `LoginTwitter` plugin takes precedence when enabled.

[TikTok Login Kit for Web](https://developers.tiktok.com/docs/en/login-kit-web) uses ID `tiktok`, redirect URI `https://auth.ypt.me/callback/tiktok` and scope `user.info.basic`. The broker uses the app-specific `open_id`, display name and avatar. Keep sandbox credentials separate from the approved production app. Changing app IDs can change account bindings. Use `REVIEW_TIKTOK_CLIENT_KEY` and `REVIEW_TIKTOK_CLIENT_SECRET` with `PROVIDER_REVIEW_SITE` for a restricted test site. The TikTok sandbox also requires an authorized test account. Only set `TIKTOK_CLIENT_KEY` and `TIKTOK_CLIENT_SECRET` for public sign-in after approval.

[Steam OpenID](https://partner.steamgames.com/doc/features/auth) uses ID `steam` and a GET callback at `/callback/steam`. The broker verifies the assertion with Steam and uses the 64-bit SteamID as a string. It generates a display label from the last six digits. No profile API, Web API key or email is involved. Set `REVIEW_STEAM_ENABLED=1` for the configured review site or `STEAM_ENABLED=1` for public sign-in. Both default to off.

`LoginAVideoBroker::selectedProviders()` returns `null` when all switches are on, preserving automatic discovery. Once any switch is off, only explicitly supported, selected providers are eligible. An empty selection suppresses the form. The view and `start.php` share the same filter. `getStartProviders()` returns `null` when discovery fails so the visitor sees a temporary service error. A valid list without the requested provider shows “This login is disabled”. `getButtons()` and `getProviders()` still return an empty array on discovery failure.

The list comes from `https://auth.ypt.me/providers.json`: `id`, `label`, `icon`, `color` and `avideo_plugin`. The plugin validates each field and caches nonempty lists for one hour. An explicit empty array hides all broker buttons. The plugin retries after one minute and keeps the empty result for up to one hour if the refresh fails. Without a valid cache, an unavailable or malformed response hides the broker buttons for that request. The next request retries immediately. A provider is hidden when its own AVideo login plugin is enabled (the `avideo_plugin` from the broker or the plugin's own map). The brand color goes into a validated `--loginavideo-color` custom property. Apple, Microsoft, X, TikTok and Steam use the text color so they stay visible on dark themes. The `prefers-reduced-motion` rules of `auth.css` apply.

`AVideoPlugin::getLogin()` returns strings for form plugins. The provider loops in `objects/login.json.php` and `plugin/MobileManager/oauth2.php` now skip non-array entries; before, a string entry caused a PHP 8 `TypeError`, which also affected LoginLDAP and LoginWordPress.

## Adding a provider

Add an entry in the broker's `config/providers.php` (adapter, scopes, icon, color, `email_verified` rule, matching AVideo plugin and the `.env` key names). Add a stable entry to `LoginAVideoBroker::PROVIDER_LABELS` for a dedicated switch, and test existing custom selections before releasing it.

1. Check the app's audience and each permission in the provider console. A published app can still have permissions limited to testers. Keep credentials for pending apps commented out in the protected `.env`. The broker infers availability from its configuration and cannot check external approval.
2. Once access is approved, enable the keys and recreate the broker container to load the environment. Compare the home page, `/health` and `/providers.json`. Sites using automatic discovery can display the new provider after the catalog refresh. The site cache key is `LoginAVideoProviders_` followed by `md5(LoginAVideoBroker::brokerURL())`.
3. Test with a regular account outside the app team when possible. Confirm the return to AVideo, the broker events `callback.ok` and `token.issued`, and the AVideo `signed in with` log entry for the same provider. The identity provider's consent screen alone only verifies the start of the flow. Keep codes, tokens and personal details out of reports.

## Development

`$global['loginAVideoBrokerURL'] = 'http://...'` in `videos/configuration.php` points a site to another broker, which is then also the expected issuer. Only this override may use a private network address. The production broker lists `https://vlu.me/` in its development allowlist.

## Tests

| Test | Covers |
| --- | --- |
| `tests/Security/LoginSocialPlatformsProvidersTest.php` | Restored plugin rows resolved by UUID, automatic discovery, switches, empty catalog caching, unavailable or malformed catalogs, review links and standalone plugins. The `LoginSocialPlatformsResponse.php` fixture also checks the LoginControl callback redirect and AJAX JSON for both email delivery outcomes. |
| `tests/Security/LoginSocialPlatformsTokenTest.php` | Signature, key, issuer, exact and normalized audiences, IPv6, subfolders, ports, invalid roots, rejection of different sites and paths, expiry, leeway, lifetime, nonce, subject, verified email, HTTPS pictures, pending state, provider list and JWKS validation |
| `tests/Security/LoginSocialPlatformsAccountBindingTest.php` | Existing binding, the same verified email through two providers, unverified email never merging or being stored, accounts with `emailVerified = 0` secured, several accounts with the same email, admin with and without the flag, inactive accounts, profile filling only empty fields, the creation race |
| `tests/Security/LoginProviderListFormEntryTest.php` | Both provider loops with string entries |
| `tests/Security/SocialLoginAccountBindingTest.php` | The profile-menu sign-in label: only for the session's own user, password only after a checked password, verified email and known provider for social labels, nothing for restored or external credentials |

The broker has its own PHPUnit suite: site normalization, ban decisions, single-use codes, claims per provider, JWT `kid` and signature, and the full start/callback/token flow with a fake provider.

`LoginAVideoUserStore` (the SQL and `User` adapter), real provider logins, the LoginControl 2FA and browser popups need end-to-end testing.
