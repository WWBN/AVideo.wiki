# Technical database and caching

Audience: developers and advanced administrators. Baseline reviewed: 2026-10-29.

## Persistence interfaces

The core database layer is `sqlDAL` in `objects/mysql_dal.php`. Its main read interface is `readSql($preparedStatement, $formats = '', $values = [], $refreshCache = false)`; writes use `writeSql()`. Format strings and bound values describe query parameters. Entity classes commonly extend `ObjectYPT` from `objects/Object.php`.

The initial schema lives in `install/database.sql`; core upgrades live in `updatedb/`. Plugin schema is defined by the relevant plugin's installer/migrations and can be independently versioned. The [source reference index](https://github.com/WWBN/AVideo/wiki/Technical-Reference-Index) lists DDL table references and links to the actual historical SQL.

## Encrypted (SSL/TLS) connection

`$global['mysqlSSL']` in `videos/configuration.php` (not set by default) makes the Streamer and the Encoder connect over SSL/TLS. Both build the connection with `_mysql_new_connection()` (Streamer `objects/functionsMySQL.php`; Encoder `objects/mysqlConnection.php`, loaded by `include_config.php` before `functions.php`). Without the setting it is the same `new mysqli(...)` as before. With it, `getMySQLSSLConnectionSettings()` reads `ca`, `capath`, `cert`, `key`, `cipher` and `verifyServerCert`, and the connection uses `mysqli_init()` + `ssl_set()` + `real_connect()` with `MYSQLI_CLIENT_SSL`. The server certificate (chain and host name) is checked when `ca`/`capath` is set, or when `verifyServerCert` is `true` (then against the system CAs); `true` alone, or `verifyServerCert => false`, encrypts without checking. PHP's mysqlnd never switches to TLS by itself, so before this setting a server with `require_secure_transport=ON` refused every AVideo connection (GitHub issue #10689).

Covered: the request connection (`_mysql_connect()`, persistent `p:` included), the offline-page check, `dumpMySQLDatabase()`/`restoreMySQLBackup()` connections, and the Encoder connection and reconnect (`Object.php`). Not covered: the command-line `mysqldump`/`mysql` run by backups and CloneSite (they do not read this setting; whether they use TLS depends on the defaults of the MySQL/MariaDB client installed on the server). The web installers (Streamer and Encoder `install/`) offer "Encrypted connection (SSL/TLS)": `databaseSSL` = `0` / `encrypt` / `verify` plus an optional `databaseSSLCA` path (must be a readable file, only with `verify`). `installerSSLConfig()` turns that into the `$global['mysqlSSL']` value written to `configuration.php` (`true`, `['verifyServerCert' => true]` or `['ca' => ...]`), and `installerConnect()` tests the connection with the same flags. The installers do not load the application files, so they repeat that small mapping instead of calling `getMySQLSSLConnectionSettings()`; a test compares both. Error codes seen: MySQL refuses a plain connection with 3159, MariaDB with 1045 "Access denied"; a failed TLS handshake (wrong CA, host name not in the certificate) is 2002 in both. Tests: `tests/Unit/MySQLSSLConnectionSettingsTest.php`, `tests/Unit/InstallerMySQLSSLTest.php`, Encoder `tests/encoder-mysql-ssl-settings-regression.php` and `tests/encoder-installer-mysql-ssl-regression.php`; a real SSL-only server is not part of the suite (verified manually with MySQL 8.4 `--require-secure-transport=ON` in Docker).

## Tables and installed state

Core domains include videos, users, categories, comments, plugin registry and site configuration. Exact columns must be verified in the actual schema/migrations and current object class. The existence of a class or an old CREATE TABLE statement does not prove the installation has completed its migrations.

Use read-only schema/count/record checks to establish a baseline. Preserve table prefixes and deployment-specific database names. A production database is not a clean installation fixture.

## Cache layers and stale reads

| Layer | Characteristic | Diagnostic consequence |
| --- | --- | --- |
| `sqlDAL::readSql()` request cache | Reuses the same SQL/values in a request | A later write does not automatically invalidate that earlier read result |
| `ObjectYPT` and cache handlers | Cache domain-object/list results | Follow the specific cache key and invalidation behavior |
| Cache plugin/persistent DB cache | Can queue invalidations | A write can succeed before visible invalidation is processed |
| Page cache | Can serve a rendered response | Correct database state does not alone prove the browser is receiving a fresh page |

Reads that must observe their own writes can require the explicit refresh argument. In `CacheHandler::deleteCache()`, scheduled invalidation is the default. `Cache::executeEveryMinute()` processes queued prefixes and expiration. Without working scheduled execution, stale data can survive longer than a developer expects.

Source examples such as category-list cache versioning demonstrate why a fresh fingerprint can be necessary when deletion is asynchronous. Do not repeatedly clear unrelated cache layers without identifying which one produced the result.

## Transactions and payments

Ordinary transaction helpers live in `objects/functionsMySQL.php`. Payment processing additionally uses a dedicated wallet transaction/lock path and savepoints. A database write, wallet credit and access-plan fulfillment have different commit semantics; see [payments](https://github.com/WWBN/AVideo/wiki/Technical-Payments).

## Migration diagnostics

Compare the current schema version, required migration, SQL error log and actual table/column definition. Keep a distinction between a skipped migration, an error during execution, a mismatched plugin package and a stale application read. Do not edit a released migration or delete a production table as routine recovery.

### MySQL and MariaDB migration compatibility

The Streamer web updater (`view/update.php`) and CLI updater (`install/updatedb.php`) share `executeAVideoDatabaseUpdate()` in `objects/functionsUpdate.php`. A single `ALTER TABLE ... ADD COLUMN IF NOT EXISTS ...` is checked against `information_schema.COLUMNS` on the current database, with fresh prepared metadata reads. An existing column is preserved; an absent column is added with portable `ADD COLUMN`. This allows the unchanged 30.4 migration to run on MySQL, which rejects MariaDB's conditional ADD syntax. A concurrent duplicate-column error is accepted only for that guarded addition after confirming the column exists. Unguarded duplicates and unrelated errors still fail.

Only a single column action is adapted; quoted defaults and commas inside types such as `DECIMAL` and `ENUM` are recognized. Multiple ALTER actions and other SQL are passed through unchanged. For other conditional DDL, use portable metadata checks with session `PREPARE`/`EXECUTE`, as in migration 30.2. Raw imports and independently deployed plugin/Encoder runners do not automatically use this helper.

Both Streamer entry points stop on a failed statement, before later statements such as the version update. The CLI returns a nonzero exit status and the web page reports failure instead of completion. DDL can commit independently, so inspect the actual schema before retrying a partially applied migration. The runner correction does not introduce a new schema version: clean installations and upgraded installations still agree on 30.4 and the nullable `categories.age_restricted` column with default 0.

Regression coverage: `tests/Unit/DatabaseUpdateStatementTest.php` and opt-in `tests/Integration/DatabaseUpdateMySQLIntegrationTest.php`, using the installer test database environment variables. The integration test executes the real DAL and historical migrations, checks repeated updates and data preservation, compares the column with `install/database.sql`, and checks SQL failures with mysqli exception reporting both enabled and disabled.

### Update page submissions and version cache

The web updater validates the submitted migration before creating its `Page` or clearing assets. Pending migrations may execute. An exact existing core migration filename whose version is already installed redirects with HTTP 303 to the status page, without SQL execution, asset removal or log deletion. Unknown filenames, paths, arrays and unlisted future migrations remain refused, and the administrator check still precedes this handling. Successful updates also redirect to a GET, so refreshing the result does not repeat a migration. Failed SQL renders the normal styled page with an error and the pending update form. This avoids mixing a partially rendered dashboard with the generic forbidden page before `Page::print()` can emit its stylesheet.

GitHub metadata remains cached for one hour, including unsuccessful checks, but the default version overview also includes the installed Git SHA in the cache key. A code deployment therefore triggers a fresh check instead of comparing its new commit with a remote snapshot cached before deployment. Coverage: `tests/Integration/UpdatePageHttpTest.php` (real HTTP responses, view, `Page` and template in a disposable stub installation) and `tests/Unit/UpdateVersionInfoTest.php` (cached GitHub responses and local Git metadata). The HTTP fixture does not replace real MySQL migration tests or a full browser/production bootstrap check.
