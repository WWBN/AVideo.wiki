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

The HTTP lookup has a total budget of at most 20 seconds, a connection budget of
at most five seconds, and a 1 MiB response limit. The deployment's existing
redirect behavior, HTTP headers and TLS verification flags are retained; this change does not certify an installation's
TLS policy. Only HTTP(S) protocols are used for the status lookup and redirects.

The MySQL `GET_LOCK` now surrounds only the final site lookup and database
mutation, with a five-second acquisition limit. It is released in `finally`
before writing the response. A ban is checked before remote work and rechecked
under that short lock, including bans added while a lookup was running.
Inactive-site activation retains the successful status cache.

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
