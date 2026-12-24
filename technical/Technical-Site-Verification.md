# Technical: Site verification concurrency

The separate Search service implements `verify.php`, used by AVideo and the
Encoder. Keep an explicit database `ban` authoritative: a cached status or a
successful remote lookup must never override it. The private-IP exception is
unchanged. See [Site verification](https://github.com/WWBN/AVideo/wiki/Site-verification) for the user-facing policy.

`Objects/VerificationCache.php` shares one remote `/status` lookup per URL with
an OS file lock. Positive `.status` entries remain compatible with the existing
24-hour cache. Failed, empty or oversized lookups are shared for 60 seconds so
waiting requests do not repeat the same slow failure serially. Writes use an
atomic replacement. Lock files remain in place to avoid locking different
inodes for the same URL.

The HTTP lookup accepts successful HTTP(S) responses with a nonempty body.
It allows up to 20 seconds overall, five seconds to connect and 1 MiB after
decompression. The default redirect limit is five. The verification client
retains the configured TLS settings. Pass the site root URL, including any
installation subdirectory, without credentials, a query or a fragment.

Search checks the ban before remote work and reads the site again afterward.
An active site or failed lookup needs no MySQL advisory lock. Registration
and reactivation take a per-URL `GET_LOCK` with a five-second acquisition
limit and recheck the site under the lock. Reactivation only updates a row
that is still inactive. A ban added during the lookup takes precedence.

A normal remote failure still returns an unverified result, rather than treating
the site as verified. Do not resolve contention by changing a failed result to
success or ignoring a ban. Genuine cache/database lock or I/O failures can still
produce a temporary error; the change prevents a long HTTP lookup from occupying
the database mutation lock.

In the Search checkout, run `php tests/verification_cache.php`,
`php tests/pagination.php`, and `python tests/verification_concurrency.py`.
The concurrency suite creates its own disposable MySQL container and loopback
HTTP fixture, uses no production configuration, and removes only its own labeled
container. `--before-ref <full-commit>` also reproduces the old lock failure in
that same isolated fixture. It covers slow concurrent success, a single remote
fetch, negative cache and timeout sharing, response size, duplicate registration,
inactive activation, and bans before/during an HTTP lookup.

## Search directory and scheduled imports

The directory sends a no-index header, publishes a disallow-all crawl policy
and filters crawler and non-browser requests in Apache. The Encoder and Health
Check use service endpoints directly. Keep these endpoints available to
legitimate clients without requiring browser navigation headers.

The [Sites directory](https://search.avideo.com/sites) defaults to **Largest
first** by indexed item count. [Newest first](https://search.avideo.com/sites?date=1)
orders active sites by registration (`sites.created DESC, sites.id DESC`).
**Site added** shows when the site joined Search. Importing a video leaves
the site's position in this order unchanged.

After signing in as a Search administrator, look below the site address for
the AVideo version in either sort order. Search displays the value reported
by the site's `/info` feed on the last successful import. It can be out of
date when updates are delayed. **AVideo version unknown** means the feed
provided no version. Only administrators see this badge and the **Site
version** column in the plugin installation list.

Both views show up to six recently indexed videos per site. Only **Largest
first** shows video dates, which refer to the first import into Search and
can differ from the publisher's upload date. The directory fetches IDs with
a lateral join and loads thumbnail images lazily from the publishers.

Run `php autobot.php` once per minute from cron. It excludes overlapping
writers and processes eligible active sites at most once per run. A single
site can be refreshed with `php bot.php https://example.org/` if it is
already registered and active. These jobs and `checkAllAgain.php` are CLI
only. The indexer expects PHP 8.2+ with mysqli, mbstring and cURL, MySQL 8.4
and the unique video index on `(video_id, sites_id)`. It checks the site
again inside a transaction before storing the batch. It compares each batch
with the stored records and skips unchanged videos and plugins.

The indexer and directory review identify themselves as `AVideo Search`
and request JSON from the published `/info` feed. Current feeds include
the platform version, site URL, video count, plugins and video list. Only
legacy feeds with incomplete platform metadata need the README signature.
A TLS, DNS, HTTP or feed error leaves the current listing and its videos
in place. The Sites page marks it **Updates delayed**. The next scheduled
attempt waits at least 5 minutes, then 15 minutes, 1 hour, 6 hours and
finally 24 hours between retries. A successful import clears the delay.
Cron logs the site ID and failure category to syslog. Manual refreshes
with `bot.php` can run before the scheduled retry.

The [totals above the search box](https://search.ypt.me/#totals) and the footer
share one active site count per page. Sites uses the number of directory
entries shown. Other pages count active sites directly in the database.
Sites also sums the video counts of the displayed entries. The active video
count elsewhere and the registered totals use the atomic `total.json`
snapshot and can lag until the next refresh.
Registered counts include all records. Active counts include sites listed
as active and their indexed media, including sites pending a retry. They
are not a real-time availability check.

### Moderating Search registrations

Open [Admin](https://search.ypt.me/admin) and sign in with a Tutorials
administrator account. Search by domain or title, or open **Newest sites**
to review uploads. Click **Ban site**, check the full registration URL,
enter the reason and confirm. Search hides the listing and its media
without deleting records. The decision applies to that registration.

Use **Blocked sites** → **Unban** to reverse a decision. Previously active
listings return to the directory. Inactive listings remain inactive, and
older bans without a recorded prior status become inactive pending review.
**Recent decisions** shows the ten latest changes, reasons, UTC timestamps
and Tutorials administrator IDs. Use **Sign out** when finished.

The Search server sends credentials only by HTTPS POST to the fixed
Tutorials `/api/signIn` endpoint. Access requires a positive ID, successful
login and the administrator flag. Search retains no password or Tutorials
token. The local session expires after 15 minutes. Role changes take effect
at the next login. Changes require the session's CSRF token and are saved
with the audit record in a single transaction after checking the target URL
and previous status under a row lock. Existing Search databases need
`DER/moderation.sql` once before deployment. Fresh installs include the table.

### Banning a URL fragment

In [URL bans](https://search.ypt.me/admin?rules=1), enter a URL fragment
and choose **Preview**. From a site card, choose **Ban site** and then
**Ban by URL fragment** to start with the hostname. Edit the fragment
before confirming. For example, `video.example` and `*video.example*`
match the same URLs. Matching ignores case and covers the entire URL,
including paths and longer hostnames. Dots, percent signs and underscores
are literal. An empty or wildcard-only rule is rejected.

Review the matched registrations and their proposed statuses. Provide
a reason and click **Confirm URL ban** to block all matches, including
future attempts to register matching URLs. The preview alone changes
nothing. If the matches change before confirmation, preview again.

Choose **Review & remove** to preview removal and enter a reason.
Removing the last matching rule restores each affected registration's
prior status. Individual bans remain in effect. The previous states for
rule-only bans live in `url_ban_sites`. The `url_bans` table records rule
creation and removal. Install `DER/url_bans.sql` on existing Search
databases before deploying the updated verification and moderation code.

### Reviewing historical records

Run `php checkAllAgain.php` with PHP 8.5 and cURL to review the directory
and restore confirmed failed registrations by default. Existing commands
with `--apply` still work. For a read-only review, use
`php checkAllAgain.php --dry-run`, including in automated jobs.
In a terminal, the panel refreshes about
every two seconds. It shows the elapsed time, estimated time remaining,
progress, current active sites from the database and the number restored
in this run. A simulation shows eligible records instead. The estimate uses
up to 60 seconds of recent throughput and excludes the initial skipped
records. It may change as the remaining hosts respond.

Redirecting output defaults to JSON lines. Use `--json` to force this format
or `--progress` to request readable updates in a non-interactive session.
Save logs outside the document root. Each JSON result identifies the database
ID, previous status and outcome. Summaries are written about every 15 seconds
and at completion. The job holds a dedicated MySQL lock and uses
up to 24 concurrent feed requests, one at a time per publisher host.
The newest available registration goes first, with higher IDs breaking
ties in creation time. Concurrent requests can finish in a different order.

Only existing registrations are considered. Bans, aliases of banned hosts,
invalid roots and non-public addresses are excluded. A same-host HTTP to
HTTPS upgrade may be followed once. The feed must declare a matching
site root and provide consistent AVideo catalog fields. An HTML page,
a README or a generic JSON object cannot qualify. Empty publishers may
qualify through the platform metadata and counts. Results needing review
stay unchanged. Recheck the ID, URL, failure count, modification date,
current status, bans and active aliases before restoring a site. No feed
failure during this review hides an active listing.

Run `python tests/catalog.py` in the Search checkout with local images
`mysql:8.4` and `avideo-avideo:latest` to exercise a fresh database,
batch imports, active-site filtering, pagination and Apache rules.
