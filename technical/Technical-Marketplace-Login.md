# Technical: Marketplace login and session isolation

This page describes the PHP Marketplace (streamphp.com/marketplace) in its separate repository,
not the independently configured AVideo LoginFacebook and LoginGoogle plugins.

## Provider configuration

The Marketplace configuration selects the Facebook, Google and optional GitHub
settings through `DeploymentProviderCredentials`. Store the values outside Git
and the web root: `/etc/codex-secrets/marketplace-providers.json` on Linux, or
`%PROGRAMDATA%/AVideo/marketplace-providers.json` on Windows. A deployment can set
`MARKETPLACE_PROVIDER_CREDENTIALS_FILE` to a protected alternative. Provision the
file before deploying this configuration; the application rejects missing or
malformed data. The JSON contains `schema_version: 1` and a `values` object whose
string keys match the getters in `marketplace/configuration.php`. Preserve the
separate production/local provider entries and allow the actual PHP service
identity to read the file (typically `root:www-data`, mode `0640` on Linux).

Moving a credential out of source does not revoke old copies: issuer rotation
and updates to every consumer remain separate steps. Keep secrets out of commits, reports, browser
screenshots and command-line arguments. Change the ID and its matching secret
together. Preserve independently configured environments and unrelated providers.

Each environment needs an exact registered callback, including the query string:

```text
https://your-domain/marketplace/objects/login.json.php?type=Facebook
https://your-domain/marketplace/objects/login.json.php?type=Google
https://your-domain/marketplace/objects/login.json.php?type=GitHub
```

Include an installation subdirectory and non-default port when used. OAuth starts
on the configured canonical origin because its state belongs to that origin's
PHP session. A Google redirect registration change can take time to propagate.

For Facebook, configure the Facebook Login use case with `email` and
`public_profile`, client and web OAuth enabled, HTTPS and strict redirect matching.
Set the website, app domains, privacy policy, data-deletion instructions, category
and an approved icon. Check the actual publishing requirements in Meta, including
the connected business's verification and data-handling questions. Development
mode tests by an app administrator do not prove that public users can sign in.

The Marketplace's vendored Facebook adapter uses Graph API v26.0, requests only
the profile fields needed for login, and adds `appsecret_proof` when requesting
the profile after the token exchange. Preserve those changes during library
updates. Production must run the same authentication fixes as the tested checkout.

For GitHub, use the YPT-ME organization-owned apps `AVideo Marketplace` for
production and `AVideo Marketplace (Local)` for development, with
`read:user user:email`. Register the exact callback for each environment,
including installation path and query string. Although multiple callbacks are
supported, the 2026-11-03 cancellation test used the first registered callback
instead of the requested local one; separate apps avoid crossing environments.
Disable Device Flow and wildcard matching; leave token expiration enabled.
Set production `login.GitHub.id/key` defaults before the existing local branch
and override them in the branch that sets vlu.me:444. The button appears only
when both values are present. An extra local URI remains registered in the
production app from the initial setup; development uses its dedicated app.

The vendored GitHub adapter always reads `/user/emails`, even when `/user`
contains a public address. It prefers primary verified then another verified
address; unavailable or unverified email never proves ownership. Its API headers
include `User-Agent: AVideo-Marketplace` and `Accept: application/vnd.github+json`.
These edits are marked `Marketplace patch:` and do not upgrade Hybridauth.

## Session bootstrap

`marketplace/objects/User.php` loads `MarketplaceSession.php` and configures the
session before the deployment configuration calls `session_start()`.

- Cookie name: `AVIDEO_MARKETPLACE_SESSION`.
- Path: the path of the canonical Marketplace URL, with a trailing slash.
- Domain: host-only, without a parent-domain attribute.
- `HttpOnly` enabled, `SameSite=Lax`, and `Secure` for canonical HTTPS URLs.
- Cookie-only session IDs and PHP strict session mode enabled.

For `/marketplace/`, the cookie path is `/marketplace/`. An installation at
`/subfolder/marketplace/` uses that complete path. CDN, account and wallet
pages inside the Marketplace share this session. Already active sessions are
left intact when another Marketplace component loads the class again.

Using the generic root-path `PHPSESSID` can collide with another application's
host-only or parent-domain cookie. The OAuth callback can save a logged-in session
while the landing request reads a different empty session. The symptom is a
successful provider login and account-resolution log followed by **Sign in** on
the landing page. The dedicated cookie removes that ambiguity without deleting
other applications' cookies or session files. Existing Marketplace sessions need
one new sign-in after this update.

## Persistent sign-in and global sign-out

The Marketplace release `2026.12.11.1` adds migration `2026121101` through
**Admin > System updates**. Deploy the matching code and apply the update before
expecting persistent sign-in or global sign-out to work. Ordinary sign-in remains
available without the tables. Preserve published migration checksums; schema
conflicts must be reconciled rather than silently registered as complete.

`MarketplaceRememberMe` uses the host-only, HttpOnly
`AVIDEO_MARKETPLACE_REMEMBER` cookie with the session cookie's path, Secure and
SameSite attributes. The token table stores a selector, a SHA-256 validator hash,
expiry and the original login marker (`login_at_ms`). Restoring a valid token
renews the token/cookie for 365 days without rotating its validator, allowing
parallel initial requests. Password changes at external providers do not revoke
Marketplace tokens automatically.

The global sign-out form requires POST and the session CSRF token. Token deletion
and the per-user revocation cutoff commit in one InnoDB transaction; either write
failing leaves the operation unsuccessful. Restores lock the token until renewal
commits and preserve its original authentication marker. This prevents both a
restore and delayed token issuance from bypassing a concurrent sign-out. Open
sessions, including sessions predating this feature, are rejected on their next
request when they precede the cutoff. Already-running requests are not cancelled.
Fresh explicit logins advance past the cutoff; repeated sign-outs also advance
it, including at millisecond boundaries.

Use an explicitly disposable database server with `UPGRADE_TEST_DB_ALLOW=isolated`
and `UPGRADE_TEST_DB_*` to run `php tests/test_marketplace_remember_db.php`,
`php tests/test_marketplace_upgrades.php` and
`python tests/test_marketplace_remember_http.py /path/to/php`. These use random
test schemas without marketplace configuration, payment providers or emails.
The HTTP fixture covers real cookie metadata, browser-session loss, opt-out,
single-device and global sign-out for root and subdirectory installations.
`php tests/test_marketplace_signout.php` separately checks the real sign-out
endpoint's CSRF and error responses with isolated dependencies.

## Registration and profile management

The Marketplace adds in-place registration (`?register=1`) and **My profile**
(`?account=1`) using its existing Bootstrap/jQuery interface. The POST-only
`objects/account.json.php` validates the session CSRF token and derives the
Marketplace account ID from the authenticated session. Profile updates allow
only first/last name, phone and an HTTP(S) website, using prepared statements.
They cannot change account identifiers, permissions, purchases or wallet owners.

`TutorialsAccountClient` calls AVideo with JSON POST over certificate-verified
HTTPS, a bounded timeout/response size, no redirects and no reused remote cookie
jar. Registration calls `signUp` with `emailVerified=0`; it never treats submitted
email as proof of account ownership. Verification targets only the ID returned
by successful registration. Store `tutorials.api_secret` in the existing private
provider JSON described above, separately for each deployment, never in Git or
the browser. This secret is used only in server-side Bearer headers.

Provision that field before enabling the native account forms. Its getter lives
in `TutorialsAccountClient`, so checking only provider names in the main
configuration misses it. Verify the private file as the real PHP service user,
preserving the deployment's other values, ownership and protected mode. Keep an
encrypted recovery copy. Tutorials' read-only `isAPISecretValid` operation can
validate the Bearer credential; a request to `send_verification_email` with
`users_id=0` must stop at "Users ID is required" without sending mail. A rendered
registration page alone proves neither credential readiness nor email delivery.

Native sign-in settings require deploying the new AVideo
`API::set_api_account_profile()` method. It requires POST, successful normal
login, explicitly verified current real credentials and a matching
`expected_users_id`. An API secret alone does not authorize an edit. It exposes
only the user's allowlisted profile, omitting session and streaming credentials.
The existing user mutation lock protects the save and credential recheck.
Changing email resets verification and invalidates old verification/reset links;
changing password also invalidates old recovery links. Failed verification mail
does not turn an already-saved change into an apparent failed save.

The Marketplace derives the Tutorials identity only from its own successful
Tutorials-login session binding, never from stored account identifiers, posted
IDs or email. OAuth login and persistent-session restoration clear that binding.
Their account modal retains Profile editing and omits the native security tab
and form, even when an OAuth login resolves to a legacy `AVideo_<id>` row. A
Profile-tab link opens native sign-in to establish the binding again; direct
security requests require it as well. Verified Tutorials sign-ins synchronize email only when it is
not owned by another local account, clearing the unverified flag without
overwriting unrelated settings. An unverified replacement email does not replace
the Marketplace's trusted address. Password changes attempt global Marketplace
revocation and clearly report partial success if revocation cannot complete.

Run the isolated Marketplace account, endpoint and HTTP transport tests listed
in its `docs/marketplace-login.md`, and the Streamer's
`tests/Security/ApiAccountProfileTest.php`. The disposable database test checks
prepared writes, Unicode, cross-account isolation, JSON and wallet preservation.
These tests do not send production verification mail or change real passwords.

## Account resolution

`UserObj::resolveExternalLogin()` first preserves an account's existing provider
identifier. Otherwise, only a provider-verified email may link to an existing
account. Unverified email matches are refused; new unverified accounts are flagged.
Do not rewrite existing identifiers, tutorials IDs or purchases to repair a
session problem, and do not merge legacy duplicate accounts as a login fix.

New GitHub identifiers and usernames are prefixed with `GitHub_` to avoid
colliding with Facebook's numeric ids. Google and Facebook keep their existing
identifiers. GitHub's full name is split into first word and remaining surname,
falling back to its login if the name is empty.

## Verification

Run PHP syntax checks and `python tests/test_marketplace_sessions.py /path/to/php`.
The isolated test starts a loopback PHP fixture server with a temporary session
store, sends conflicting legacy cookies, checks fixation rejection, carries OAuth
state through session regeneration and verifies the logged-in landing request.
It covers both deployment paths without a database or real credentials.

Run `php tests/test_marketplace_github.php` for isolated verified-email selection,
public/unverified addresses, email endpoint failures, request headers, login-name
fallback and provider visibility/order. In Chrome, compare Google and GitHub
account numbers for the same verified email, test cancellation and inspect the
modal at desktop and 390px widths. Existing legacy duplicate rows can retain
different numbers; report that condition without merging accounts.

Then test Facebook in Chrome, verify **Sign out / Account #...**, reload, sign out,
and repeat with Google. Check cookie metadata without printing cookie values.
Correlate the test times with `Marketplace Facebook login`,
`Marketplace Google login` and `Marketplace login` log entries. A linked-account
log or an HTTP 200 alone is insufficient evidence of a persistent browser login.

Validation on 2026-11-03: the isolated regression passed locally and on the
Marketplace server. Facebook and Google sign-ins were exercised in Chrome on
the local installation and streamphp.com, including reload and sign-out between
providers. Existing account identifiers were preserved. Authentication fixes
were deployed in commit `337baf6`; the approved app icon was added in `cacf54b`.

GitHub was subsequently validated in the local checkout on the same date:
desktop and 390px modal layouts passed, the Local app returned a persistent
account #1 session, and cancelling reopened the friendly error modal. Google
returned account #2. A read-only comparison confirmed both old rows already had
the same email, which GitHub marks primary and verified; the existing identifier
and oldest-verified-email rules were preserved. No runtime PHP diagnostics were
found in the changed login files. These changes were subsequently committed in
`ab706b4` and deployed to production on 2026-11-03. Production Google, GitHub and
Facebook sign-ins returned persistent accounts #2, #1 and #1, respectively;
legacy duplicate account resolution was preserved. No new runtime PHP errors
or OAuth failures were found after recovering the permissions incident below.

The shared `url_get_contents()` diagnostic no longer logs the requested URL or
an exception message that may repeat it: tutorials sign-in URLs can contain
credentials. This change does not remove old log entries. When extracting logs,
select only the required login events and redact credentials before displaying.

## Updating a deployment with a tracked configuration

This repository still tracks `marketplace/configuration.php`; adding that path
to `.gitignore` does not protect it from a pull. Compare the live file, its HEAD
base and the incoming version privately, and preserve deployment-specific values.
Keep configuration backups outside the document root in a root-only directory;
never display a configuration diff containing credentials.

For the 2026-11-03 update to `ab706b4`, the server-only Facebook settings already
matched the incoming version. The reviewed configuration added GitHub defaults
and its local override and preserved every other byte. It exactly matched the
incoming Git blob. It was installed with an atomic rename preserving ownership
and permissions, staged as that reviewed blob, then pulled with fast-forward
only. A second ordinary pull returned `Already up to date`; tracked files were
clean. This staging procedure depends on the reviewed file matching the incoming
blob and must not discard different production settings.

Keep the restrictive backup umask separate from Git checkout operations. During
this deployment, a backup umask of `077` was mistakenly inherited by Git. New
files became `0600`/`0700`, causing HTTP 500 responses because Apache could not
read them. Previous file modes were restored (new ordinary files use `0644`),
and HTTP 200 recovered at approximately 14:07:48 America/Sao_Paulo, after the
first observed 500 at 14:06:32. Apache was not restarted. Git operations now run
with umask `022`; validate web-server readability as well as PHP syntax before
considering a deployment healthy.

The server currently runs PHP 8.5. Its unchanged legacy Hybridauth adapter has
implicit-nullable parameter deprecations. The GitHub fixture's strict handler
turns class-loading deprecations into exceptions. Preloading the adapter before
installing that handler allowed the seven runtime fixtures to pass without
changing the library:

```sh
php -r 'error_reporting(E_ALL & ~E_DEPRECATED); require "marketplace/hybridauth/autoload.php"; class_exists("Hybridauth\\Provider\\GitHub"); require "tests/test_marketplace_github.php";'
```

The isolated session regression also passed on the server. These fixtures do
not exercise payments or replace browser sign-in and session-persistence tests.

## Invalid bridge input

The AVideo login bridge returns HTTP 400 for array/object or oversized user/password inputs before contacting AVideo. String credentials and the verified-email identity rules above remain unchanged; no credential values are logged.
