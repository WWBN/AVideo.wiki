# CDN for Videos Only — Legacy Method

This page previously described a 2020 workaround using a separate media domain and the `videosCDN` setting. It is retained as a concept for older installations, not as a current step-by-step configuration.

For a new setup, begin with [Storage Options](Storage-Options), [CDN Plugin](CDN-Plugin), and [CDN Storage](CDN-Storage).

| Your goal | Recommended product | Advantage |
| --- | --- | --- |
| Faster delivery to a large or distant audience | [CDN](CDN-Plugin) | Keeps heavy viewer traffic away from one origin server |
| Managed remote capacity for a growing library | [CDN Storage](CDN-Storage) | Avoids repeatedly buying and moving to larger local disks |
| Both storage and global delivery | [CDN Storage](CDN-Storage) with [CDN](CDN-Plugin) | The simplest integrated growth path |

## Questions to answer before enabling a CDN

1. Will browser uploads pass through the CDN/proxy, and what upload limits apply to your plan?
2. Does the CDN support byte-range requests, HLS playlists/segments, CORS, and the required cache behavior?
3. How will private, paid, password-protected, or signed media avoid being cached publicly?
4. How will cache be purged when media is replaced or deleted?
5. Who pays origin egress and CDN delivery costs?
6. Is the CDN a cache only, or is it also the only copy of the media?

Chunked uploads reduce per-request upload size but do not make every proxy/CDN configuration safe. Test a large upload, MP4 seeking, HLS playback, private content, deletion, and cache purge before sending production traffic through it.

## Why the older guide used a separate media domain

The website upload request and the viewer's media request are different:

| Request | Direction | Typical concern |
| --- | --- | --- |
| Upload | User → AVideo/Encoder | Large request limits, timeouts, authentication, temporary storage |
| Playback | AVideo/storage/CDN → viewer | Speed, range requests, HLS segments, cache, privacy tokens |

Older reverse-proxy/CDN plans could accept ordinary web pages but reject a large browser upload before it reached AVideo. The historical workaround created a media-only hostname such as `media.example.com`, enabled the third-party CDN there, and placed that URL in the legacy CustomizeAdvanced `videosCDN` setting. The main upload/site hostname remained outside that proxy path.

That design was for older versions and is not the recommended new AVideo CDN/CDN Storage setup. It also did not move the files to new storage by itself; it changed the public delivery hostname for supported static content.

## Historical upload-limit example

The 2020 page documented these then-current Cloudflare per-request limits:

| Historical plan | Historical value shown in the old guide |
| --- | ---: |
| Free | 100 MB |
| Pro | 100 MB |
| Business | 200 MB |
| Enterprise | 500 MB |

These are retained only to explain why the workaround existed. They are **not current pricing or plan guarantees**. Providers change limits, allow plan-specific adjustments, and may treat chunked uploads differently. Always check the current account dashboard/documentation for the proxy you actually use.

## What changed with chunked uploads

The original page noted that Streamer 8.6 and Encoder 3.1 introduced a workflow where video data could be transferred in smaller chunks. A large video was no longer necessarily one large HTTP request, reducing the chance that a per-request limit would reject it.

Chunking does not remove every limit. A proxy can still restrict:

- individual chunk size;
- total request/session duration;
- idle time between chunks;
- request body inspection;
- number/rate of requests;
- WebSocket or long-polling behavior;
- final transfer from Encoder to Streamer/storage.

## Recommended current choices

| Goal | Recommended path | Why it is easier |
| --- | --- | --- |
| Accelerate the complete supported AVideo delivery path | [AVideo CDN](CDN-Plugin) | Integrated edge-delivery configuration |
| Remove local-disk growth from the media library | [CDN Storage](CDN-Storage) | Managed remote storage plus CDN delivery |
| Keep a third-party web proxy | Test it first with the checklist below | You remain responsible for its upload, cache, privacy, and origin rules |

## Test before enabling a proxy/CDN for the whole site

1. Upload a file larger than the provider's smallest documented request threshold.
2. Confirm the upload reaches 100%, enters the Encoder, returns, and becomes playable.
3. Seek near the end of a large MP4 and confirm byte-range responses work.
4. Play every HLS quality and inspect playlist/segment requests.
5. Test a signed-out user, authorized user, unauthorized group member, password video, and paid video.
6. Replace/delete a disposable video and confirm stale cached objects are purged or expire correctly.
7. Test login, password recovery, administration, Socket/WebSocket, and Live/WebRTC features used by the site.
8. Confirm the origin is not accidentally public when it was meant to accept only CDN traffic.

## Common questions

**Does `videosCDN` upload my existing library to another company?** No. In the historical design it changed the delivery base URL; file synchronization/storage still had to exist separately.

**Does chunking mean every CDN is compatible?** No. It solves only part of the large-request problem.

**Can a public cache expose private videos?** Yes, if cache keys, cookies, authorization, query tokens, or response headers are configured incorrectly. Test access rules before production.

**Why use AVideo CDN instead?** It is the integrated product path, reduces origin traffic, and makes it easier to sell reliable global delivery without teaching customers to assemble unrelated proxy rules.
