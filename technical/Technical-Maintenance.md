# Technical maintenance and documentation updates

Audience: maintainers and advanced administrators. Baseline reviewed: 2026-10-30.

## Documentation ownership

The wiki repository is the documentation source used by the AI agent. Keep implementation references in its `technical/` directory and ordinary guides at their existing user-facing locations. Plugin/Encoder source remains independently versioned; documentation links and metadata must identify the actual source owner without moving the documentation out of this wiki.

The AVideo repository's `.github/copilot-instructions.md` is the canonical agent-policy entry point. Technical wiki pages document implementation knowledge; they do not replace repository instructions or authorize operational actions.

## Significant-change checkpoint

For changes affecting documented behavior, inspect and update the relevant basic and technical pages before considering the work complete. Typical triggers include setup/requirements, interface labels, configuration/defaults, dependencies, API/callback contracts, encoding, storage, payments, scheduled work, troubleshooting or compatibility.

Keep user guides focused on the actions and expected result a nontechnical user needs. Update detailed control flow, symbols and diagnostics here. Small internal changes that do not affect documented facts do not require unrelated wiki edits.

## Encoder database updates from the command line

The CLI explicitly loads `objects/Configuration.php` after `videos/configuration.php`: the normal bootstrap for a current installation does not load that class. Regression fixtures use the real `Configuration`/`ObjectYPT` classes and leave `Configuration` unloaded until the CLI loads it, so a missing dependency cannot be hidden by a test stub.

The independently versioned Encoder provides `install/updatedb.php` (`php install/updatedb.php --help`). Run it as the web server user with the PHP runtime/extensions configured for that Encoder. It resolves the installation relative to its own file, so the working directory does not matter. Back up the database before running it; `--dry-run` lists pending migrations without executing their SQL, but still loads the installation configuration and opens its normal connection.

The command reuses `getUpdatesFiles()`, `Configuration` and `addPrefixIntoQuery()` from the Encoder, applies `update/updateDb.v*.sql` in numeric version order, and reloads the recorded database version after each file. This also avoids replaying historical migration 5.2 after 5.1 has already recorded version 5.2. The existing SQL files and web updater are unchanged. Prefix handling additionally covers legacy `TRUNCATE` and the destination of the 3.9 configuration-table rename.

A per-installation temporary-file lock prevents overlapping CLI updates on the same host. It does not coordinate with the web updater or another host; do not run those concurrently. Success exits with status 0, including when no migrations are pending; failures exit with status 1. SQL errors stop the run before later statements/files execute. The only duplicate-column exception matches the web updater: error 1060 for the exact `retry_count` addition in migration 8.2, needed by early fresh installs recorded as 8.1. Other errors are logged and identify the failing file in the terminal.

Migration files use the web updater's statement convention: a terminating semicolon at the end of a line, with full-line SQL comments skipped. Unfinished statements and missing version advancement cause failure. MySQL DDL and historical operations are not rolled back as a group: inspect the error log and actual schema before retrying a partially applied migration. Old 2.0/2.1 migrations truncate queue/format tables as originally shipped; a dry run is a list, not a safety assessment. No schema version or installer seed is changed by adding this command.

Regression coverage: `php tests/encoder-updatedb-regression.php` in the Encoder repository. The standalone fixture tests run the CLI in a temporary installation, with the real update-discovery/prefix helpers and representative historical SQL files against a simulated connection. They cover ordering, reruns, prefixes, duplicate-column compatibility, failure propagation and bootstrap exits without touching the site's database.

## Regenerate source references

Requirements: Python standard library, Git and PHP 8.2+. From the wiki checkout, replace the example source path with the actual AVideo checkout:

```powershell
python technical/tools/build_reference.py --source-root D:/path/to/AVideo --review-date 2026-10-29
python technical/tools/build_reference.py --source-root D:/path/to/AVideo --review-date 2026-10-29 --check
python technical/tools/validate_reference.py --source-root D:/path/to/AVideo
```

The default review date is the initial source baseline. Set a new date only after reviewing the corresponding source and explanations; regeneration does not perform semantic review automatically.

The generator reads tracked Streamer/plugin/Encoder implementation files and local plugin extensions. PHP files are tokenized without including configuration, executing handlers or connecting to services. Function bodies are cached outside the wiki in the operating system's temporary directory, while published references contain declarations and hashes rather than those bodies. Protect the local cache according to the source's access rules.

Generated pages carry an identifying comment. `technical/tools/plugin-notes.json` contains reviewed purpose/behavior notes. Hand-written guides are separate and are not overwritten. `technical/source-manifest.json` records relative source hashes, component revisions and generated pages.

`--check` compares expected references with files on disk. It is not a PHP application test, link-availability test, security audit or end-to-end validation. Review the diff, updated symbols/settings, renamed/removed plugins and stale pages after regeneration. The generator intentionally does not delete old pages automatically.

## PHP opcode cache and long requests

Reviewed 2026-11-24: local, uncommitted changes to Streamer `objects/functions.php::clearCache()` on base `56c375685db72592f2d75f74f5f3ec6daa88b0bc`. A full clear checks cached scripts belonging to the current installation with `opcache_get_status(true)` and `opcache_invalidate($script, false)`, rather than requesting a pool-wide `opcache_reset()`. The per-file call bypasses `revalidate_freq`, retains unchanged bytecode when timestamp checking is enabled, and invalidates when timestamp checking is disabled (verified against PHP 8.2/8.3 source and native PHP 8.2.12). Home-page-only clears continue to affect data caches only. Other sites' scripts are excluded by the installation directory boundary. The former reset intentionally scheduled the global forced restart that interrupted long CDN/FTP completion requests.

Locale generation already invalidates its own PHP file (`LocaleTranslator::writeFileAtomically()`). The [PHP invalidation API](https://www.php.net/manual/en/function.opcache-invalidate.php) also addresses the corresponding disk-cache entry, but the script inventory covers shared memory only: file-cache-only or API-restricted configurations need their own deployment validation. Preloaded code requires a separately authorized PHP restart ([PHP preloading manual](https://www.php.net/manual/en/opcache.preloading.php)); neither a data-cache clear nor individual invalidation replaces that. OPcache exhaustion can still trigger its own restart; this change does not disable PHP's automatic memory management or promise uninterrupted requests under every condition.

`tests/cache-clear-opcache-regression.php` isolates filesystem effects and checks full/home-page clearing, per-file refresh, absent/disabled APIs and neighboring-site isolation. Native PHP 8.2.12 probes reloaded a changed cached script with timestamps both enabled and disabled and `revalidate_freq=3600`, without a pending restart. A real long-running storage request and production OPcache SAPIs remain manual checks. No restart, PHP configuration change or production operation is authorized by this documentation.

## Backup implementation

The core entry point is `install/mysqlDump.php`. In the reviewed source it is CLI-only, creates a private output path with `createPrivateMySQLDumpPath()` and calls `dumpMySQLDatabase()`. Its output location is reported on successful completion. Inspect the current entry point and helper before execution; do not invent command-line flags or assume a fixed dump filename.

For authorized backups, use that installation tool with its intended exclusions, preserve the AVideo videos directory and deployment configuration, and account for other sites/services as applicable. Verify the dump/archive and off-host recovery copy. A same-server copy alone does not provide independent recovery protection.

This documentation task did not run the backup tool, modify production data, execute retention jobs or test a database restore.

## Changing the site address

`install/updateStreamerURL.php` (CLI, run as root; helpers in `install/updateStreamerURL-functions.php`, covered by `tests/Unit/UpdateStreamerURLTest.php`) prints a plan, asks for `yes` (`--dry-run`, `--yes`) and keeps copies in `~/avideo-url-change-backups/<date>/` (`files/`, `streamer-database.json`, `encoder-database.json`, mode 0700/0600). Only the host, scheme and port may change; a different path is refused.

- **Replacement rule**: the old host changes only as a site address: after `//` (plain, `\/`, `\\/` (older Live parameters are escaped twice) or `%2F%2F`, optional `user:pass@`), as a whole value or a quoted JSON value, and in `/etc/letsencrypt/live/<host>[-NNNN]/` only when the new certificate exists. E-mails, folders (`/var/www/<host>/`), subdomains and longer domains are kept. In web server files the `ServerName`/`ServerAlias`/`server_name`/`RewriteCond` lines also change; URLs keep their scheme (nginx-rtmp `on_publish` needs `http://`).
- **configuration.php**: read with the tokenizer, never executed. Every plain-text setting with the site address changes by the same rule (paths never match it; `$mysql*` are kept, `mysqlHost` on the old domain is reported); runtime expressions (the old installer's `if (false && !empty($_SERVER['SERVER_NAME']))` block) and arrays are kept and their lines reported. The new file is written next to the original with the same mode/owner, checked with `php -l`, and renamed only after the database commit.
- **Database**: every text column of every base table (`information_schema`), skipping caches, logs, statistics, sessions, `ip2location*`, payment records (invoice/payment/checkout/wallet/transaction) and, when the Encoder shares the database, the Encoder tables. `live_restreams_logs` is not skipped: `Live_restreams_logs::getURL()` reuses its `restreamer` URL to check and stop running restreams. Serialized PHP and values that would stop being valid JSON are not changed (some old `plugins.object_data`, such as Live, are already invalid JSON and still load). Updates run in one transaction, keyed by primary key plus the old value compared as `utf8mb4_bin` (a byte comparison fails on `latin1` columns with accents); the tables are then scanned again and anything left is reported.
- **Encoder** (`<root>/Encoder/videos/configuration.php`): credentials and `tablesPrefix` read with the tokenizer; separate mysqli connection. Only rows of this site change (`streamers.siteURL` compared without the scheme, the old line of `allowedStreamersURL`, that site's `encoder_queue` URLs); other Streamers of the same Encoder are untouched. Skipped when the Streamer change failed.
- **Web servers / HTTPS**: Apache files in `sites-available`/`sites-enabled`/`/etc/httpd`, NGINX files under `/usr/local/nginx/conf` (`--apache-dir`/`--nginx-dir`); each group is checked (`apache2ctl configtest`, `nginx -t`), restored when the check fails, then reloaded. Then `certbot --apache --redirect --cert-name <new host> --keep-until-expiring` (or `certonly --webroot` without Apache), and a second pass changes the certificate paths. Inside Docker (`/.dockerenv`) web servers and certbot are skipped: the entrypoint builds them from `SERVER_NAME`.
- **Afterwards**: `ObjectYPT::deleteALLCache()`, then the generated files it does not remove: `videos/permanentCache/getVideosPaths_*.tmp` (`Video::getVideosPaths()` answers from them, with the old video source URLs, while the cache is empty) and `videos/EPGCache/*.cache` (24 h). Apache graceful and `php*-fpm` reload (OPcache/APCu of the web processes), `plugin/YPTSocket/serverRestart.php force`, and the WebRTC2RTMP server is stopped (the Scheduler cron starts it, or `tools/start.php` when `autoStartServerIfIsInactive` is off) unless it forwards a live: it reads the domain only at start, and `restartIfCertificateIsOutdated()` checks the domain it already uses. The old certificate is not deleted (`certbot delete --cert-name <old host>` is suggested).
- **Only reported**: lines with the old domain in `/etc/hosts` (servers often map their own domain to 127.0.0.1), crontabs, `/etc/systemd/system/*.service` and `/etc/nginx`; the unused Encoder watermark cache `Encoder/videos/watermarked/<old host>/`. Outside this server: a remote live server (`$streamerURL` in its `plugin/Live/standAloneFiles/*.php`), a remote Encoder, YPTStorage servers, the CDN origin, OAuth/webhook registrations. HLS keys need nothing: playlists use relative `../enc_*.key` URIs.

## Deployment verification

### Slow Apache requests and malformed pagination

Check the Apache scoreboard and HTTPS listen queue alongside CPU, memory and database activity. A prefork pool full of `R` workers, long connection ages and blank requests can exhaust the pool before PHP runs, even when CPU and MySQL are quiet. Correlate connections and logs before attributing intent or banning clients. Apache's `RequestReadTimeout` TLS handshake stage is disabled by default; a separately authorized, tested handshake timeout can bound this wait without changing application upload limits. Size workers from measured process memory and database capacity. Check live/encoding work before any separately authorized reload or restart.

The root `.htaccess` rejects malformed `isInfiniteScroll` query fields with HTTP 403 before PHP. Decimal pagination, including percent-encoded parameter names and decimal digits, remains accepted. Empty/nondecimal values and PHP array forms are rejected; a similarly named field or an encoded pagination string inside an unrelated query value is left alone. The rejection sets `AVIDEO_MALFORMED_SCROLL=1`, so an administrator can configure a dedicated Apache `CustomLog ... combined env=AVIDEO_MALFORMED_SCROLL` and acquire that log separately in CrowdSec. Use a scenario restricted to this acquisition label and HTTP 403; ordinary forbidden responses and legitimate HLS/media traffic must not trigger this pagination rule. Prefer temporary bans after repeated failures, and verify parsing, decisions and actual bouncer/firewall enforcement. `tests/Security/InfiniteScrollQueryGuardTest.php` covers the query matrix; a real Apache check must also verify rejection logging. These protections do not establish that every malformed URL is malicious or that a request-level guard can prevent pre-request connection exhaustion.

Discover actual vhosts, paths, PHP versions/SAPIs/extensions, databases, custom binaries, cron/timers, certificates, Docker projects, volumes and restart mechanisms. Deployment samples do not prove a running host matches them.

Operational work remains subject to the user's authorization and applicable production-service confirmation requirements. Documentation changes do not authorize restarts, reboots, upgrades, cleanup, database changes, publication or AI reindexing.

### Encoder recovery after a connectivity failure

The Encoder must reach the job's own Streamer over HTTPS before conversion or recovery can continue. Test the actual Encoder request and destination endpoint; a plain curl User-Agent may receive the site's intentional bot response even with HTTP 200. Distinguish a TLS timeout, an HTTP rejection and a valid JSON authorization response. Check firewall decisions, enforcement rules and any Apache request limits separately. A trusted Encoder IP may need a persistent CrowdSec allowlist, a firewall exception and `DOSWhitelist` for mod_evasive. Validate Apache configuration before the separately authorized reload; keep other client protections active.

In the Encoder's `objects/Encoder.php`, `recoverJobAutomatically()` checks the recorded `downloadedFileName`, an available local bulk-import `fileURI`, a remote HTTP(S) source, and the job's canonical retained input under `videos/<queue-id>_tmpFile[.<format-input-extension>]`. `getInputFilePath()` builds that canonical name for both recovery and `downloadFile()`. A preflight failure can occur before `downloadedFileName` is recorded, so an empty field does not prove that the original file is missing. A canonical file must exceed 20 bytes, matching the existing download reuse check; this is an availability check, not full media validation. Destination authorization, non-transient conversion failures and the retry limit still apply. Regression coverage: `tests/encoder-auto-recovery-regression.php` in the independently versioned Encoder repository.

After correcting connectivity or upgrading a previously terminal `output_missing` job, recheck that specific job's destination and retained file before resetting its recovery state. Keep the source and output files. Confirm that FFmpeg makes progress and that the Streamer accepts the final transfer; a queued state or an HTTP 200 alone does not demonstrate successful publication.

The queue and status endpoints pass the current job status to `getRecoveryMessage()`: recovery warnings are shown only for jobs still in error. Retained diagnostics must not replace the current encoding, packing or transfer stage after a manual or automatic retry.

### Dismissal of Encoder delivery notices

The Encoder's `view/monitorDismiss.json.php` accepts an Encoder-admin POST with the existing per-session `csrfToken`, a positive `streamers_id` and the displayed occurrence version. It acknowledges only that occurrence; stale versions return HTTP 409. This does not reset delivery cooldowns, change job alerts or prove SMTP health. `EncoderMonitor::dismissStreamerIssue()` stores a separate `streamer_issue_dismissed_<id>` marker in the existing monitor state table and preserves the failure diagnostic. The version is bound to the account and the serialized failure, and newly recorded failures have a fresh event ID, including same-code failures in the same second. A failure arriving during acknowledgement stays visible because its version differs.

`getStatusReport()` returns active `streamerIssues` and separate `dismissedStreamerIssues`, both within the existing relevance and 24-hour rules. The warning and Monitor tab show **Dismiss notice** for active occurrences, and the tab retains dismissed ones under **Dismissed notices**. No schema migration is required. Standalone regressions: `tests/encoder-monitor-dismiss-regression.php` and `tests/encoder-monitor-dismiss-endpoint-regression.php` in the independent Encoder repository.

## Clone SQL dump retention

`install/cleanup_clone_dumps.sh` is a standalone Linux/Bash maintenance script for `/var/www/html/AVideo/videos/clones`. Copy it to the server before use. It keeps 30 days (30 × 24 hours, rather than a calendar month), measured by modification time. Only regular files named `Clone_mysqlDump_<hexadecimal-id>.sql` directly in that directory are eligible. Recent dumps, symlinks, nested files, unrelated SQL backups and media are preserved. The target must resolve to the exact configured path; the script enters it physically and operates relative to that directory.

Preview first with `bash cleanup_clone_dumps.sh --dry-run`, then run `bash cleanup_clone_dumps.sh` as a user allowed to delete those dumps. The second command permanently removes eligible files. The script loads no AVideo configuration and does not connect to the database. Running it once does not install a recurring schedule; arrange any authorized scheduled invocation separately from the cloning job. The hardcoded target must be reviewed before copying this tool to another deployment.

Regression coverage is `tests/clone-dump-cleanup-regression.sh`, run in an explicitly disposable Linux container with an empty tmpfs at `/var/www/html/AVideo/videos`. It refuses an existing `clones` directory. Cases cover dry-run preservation, invalid arguments, expired versus recent dumps, unrelated backups/media, nested paths and symlinks.

## Login returns 502 behind a reverse proxy

Compare the same credential POST to `objects/login.json.php` through the public proxy and directly to the Apache origin, preserving the hostname, HTTPS certificate validation, Origin and Referer. Keep passwords, session cookies and the login response's authentication token out of logs and command-line arguments. A proxy 502 paired with an Apache access-log 200 can mean the proxy could not accept the origin response; it does not establish that Apache or the separate RTMP Nginx is down.

In a deployment based on Streamer revision `59d3103733` (2026-10-30), a successful login accumulated approximately 11 KB of response headers through repeated session-cookie resets. Direct Apache authentication succeeded while the APISIX path returned 502. The correction at the beginning of `objects/login.json.php` registers a response-header callback, retaining the last `Set-Cookie` for each cookie name/domain/path/partitioning scope in its final emission order. Different scopes, cookie-name case, deletions, final security attributes and unrelated headers are preserved. This reduced the response headers to approximately 2.3 KB; forced connections through the APISIX address then returned 200 with successful login, subsequent authenticated requests and remember-me recovery. The proxy's own error logs and exact buffer limit were not available.

The initial deployment patch was subsequently incorporated into the canonical local AVideo checkout in commit `2725e132662f0df418bc08b5037511630b0cf279` and deployed with `git pull --ff-only`, with regression coverage in `tests/Unit/LoginCookieHeadersTest.php`. Local and deployed HEAD and the changed files' Git blob hashes were verified identical. It does not change the common session helpers. Verify the installed revision rather than assuming every installation contains it. The original endpoint and an isolated PHP cookie-header regression fixture were retained outside the web root for recovery. No production service restart was required. Browser social-login, Mobile App and Encoder end-to-end flows were not exercised.

History separates the latent code behavior from the incident trigger: commit `62175c7c44` (2026-04-13) added cookie target/deletion helpers, and `d46f8121d7` (2026-09-03) changed the reset flow to use browser-session cookies. The latter did not originate cookie deletion/re-emission; that behavior already existed. These historical changes explain the repeated headers but do not prove when or why a particular proxy began returning 502. Establish the deployment, proxy/DNS and package timeline separately; without proxy logs or an earlier comparable successful trace, do not claim a specific recent upgrade caused the incident.

Check `/etc/hosts` as well as DNS during diagnosis. A server-side hosts entry changes requests originating on that server; it does not change DNS resolution on viewers' computers. Force each intended destination separately when comparing proxy versus origin, since a hosts change during testing can make an apparently public-domain test bypass the proxy.
