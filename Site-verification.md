# Why we verify your site.

Unfortunately, this software has been used for pornography and bullying, such as harassment and stalking.

This kind of use is expressly prohibited: the LICENSE says "The Software shall be used for Good, not Evil", and the README forbids sexually explicit and adult content.

We are very happy to let you use AVideo for free, as long as it's for good.

Because of the lack of respect and insistence of some users, a verification feature was added to the code. It checks whether a site has been banned for breaking these rules.

By default all sites are welcome, active and verified. A site is banned only if we detect that the rules are not respected.

I know some users do not agree with this restriction, but I would rather discontinue the platform than contribute to evil.

I'm sure everyone understands. This was a difficult decision, but it's a principle I will not give up.

## What the verification does

- **Encoder:** when a site connects to an Encoder, the Encoder asks the verification service (`search.avideo.com`) about that site. A banned site cannot log in to the Encoder and gets the message **Your site is banned**.
- **Your site:** **Admin Panel → Health Check** asks the verification service (`search.ypt.me`) to open your site from the internet. It shows **Server Checked from outside** when it works, or **We could not verify your server from outside** when your site cannot be reached.
- Results are cached (1 hour on the Encoder, 24 hours on your site).

A temporary verification-service error does not prove that your site is banned.
The service shares simultaneous checks of the same site and briefly caches a
failed remote lookup so repeated requests do not pile up. If the error continues,
include the time and the `Verification Response` log line when reporting it.
Administrators can read [Site verification concurrency](Technical-Site-Verification).
