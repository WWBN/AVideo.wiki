# Technical documentation

This section is for developers, advanced administrators and the AVideo AI assistant. For ordinary setup and use, start with the [User Manual](https://github.com/WWBN/AVideo/wiki/User-manual), [Admin Manual](https://github.com/WWBN/AVideo/wiki/Admin-Manual) or [plugin setup guides](https://github.com/WWBN/AVideo/wiki/Plugin-Documentation-Index).

Both the basic guides and these technical references live in the **AVideo wiki repository**. The `technical/` directory separates their source files locally; unique `Technical-` page names and this index organize navigation on GitHub Wiki. The wiki's general page list can still display technical pages.

## Read by task

| Task | Reference |
| --- | --- |
| Understand components and request processing | [Architecture](https://github.com/WWBN/AVideo/wiki/Technical-Architecture) |
| Understand a plugin, its settings, dependencies and entry points | [All 132 plugins](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-Index) |
| Understand plugin loading, hooks and settings | [Plugin framework](https://github.com/WWBN/AVideo/wiki/Technical-Plugin-Framework) |
| Trace a configuration field | [Configuration](https://github.com/WWBN/AVideo/wiki/Technical-Configuration) |
| Investigate stale reads, tables or migrations | [Database and caching](https://github.com/WWBN/AVideo/wiki/Technical-Database) |
| Trace uploads, encoding, callbacks and preview images | [Encoding](https://github.com/WWBN/AVideo/wiki/Technical-Encoding) |
| Trace video-editor saves, thumbnails and stale fields | [Video editor](https://github.com/WWBN/AVideo/wiki/Technical-Video-Editor) |
| Investigate ingest, HLS, restream or recording | [Live streaming](https://github.com/WWBN/AVideo/wiki/Technical-Live-Streaming) |
| Investigate file locations, remote objects or playback | [Storage and delivery](https://github.com/WWBN/AVideo/wiki/Technical-Storage) |
| Build an integration or investigate an API request | [API contracts](https://github.com/WWBN/AVideo/wiki/Technical-API) |
| Configure Marketplace OAuth or diagnose a lost login session | [Marketplace login](https://github.com/WWBN/AVideo/wiki/Technical-Marketplace-Login) |
| Diagnose Search verification contention and cache behavior | [Site verification concurrency](https://github.com/WWBN/AVideo/wiki/Technical-Site-Verification) |
| Trace social sign-in and provider account bindings | [Social login](https://github.com/WWBN/AVideo/wiki/Technical-Social-Login) |
| Trace sign-in through the YPT Login broker (auth.ypt.me) | [LoginSocialPlatforms (YPT Login)](https://github.com/WWBN/AVideo/wiki/Technical-LoginSocialPlatforms-YPT-Login) |
| Investigate payment credit or purchased access | [Payments](https://github.com/WWBN/AVideo/wiki/Technical-Payments) |
| Configure mandatory playback groups and category inheritance | [Playback access](https://github.com/WWBN/AVideo/wiki/Technical-Playback-Access) |
| Trace the age gate, restricted categories and their cache keys | [Age verification](https://github.com/WWBN/AVideo/wiki/Technical-Age-Verification) |
| Investigate cron, queues and watchdogs | [Background jobs](https://github.com/WWBN/AVideo/wiki/Technical-Background-Jobs) |
| Work on the browser/player interface | [Frontend](https://github.com/WWBN/AVideo/wiki/Technical-Frontend) |
| Diagnose a failure across components | [Troubleshooting](https://github.com/WWBN/AVideo/wiki/Technical-Troubleshooting) |
| Maintain backups and documentation | [Maintenance](https://github.com/WWBN/AVideo/wiki/Technical-Maintenance) |
| Confirm a yptDocker restore and diagnose lock contention | [Docker restore verification](https://github.com/WWBN/AVideo/wiki/Technical-Docker-Restore-Verification) |
| Understand wiki organization and AI ingestion | [Wiki and AI ingestion](https://github.com/WWBN/AVideo/wiki/Technical-Wiki-and-AI) |
| Look up exact source symbols | [Source references](https://github.com/WWBN/AVideo/wiki/Technical-Reference-Index) |
| Check revisions, coverage and untested areas | [Coverage](https://github.com/WWBN/AVideo/wiki/Technical-Source-Coverage) |

## How to interpret the references

The baseline was reviewed on **2026-10-29**. Source-derived plugin pages identify the owning repository, source revision and locally modified source where applicable. Plugin versions are independent of Streamer and Encoder versions.

Behavioral guides explain traced workflows. Generated references inventory named functions, direct configuration assignments, dependency declarations, request-field references and SQL table declarations. An inventory is not a complete endpoint schema, an exhaustive functional/security audit, or proof that a provider integration works.

Use the installed version and actual deployment configuration when diagnosing a site. Private installation configuration, credentials and tokens are not part of this documentation.
