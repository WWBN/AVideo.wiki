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
