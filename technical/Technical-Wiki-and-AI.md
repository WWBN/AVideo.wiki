# Technical wiki organization and AI ingestion

Audience: maintainers of the documentation and AI knowledge base. Baseline reviewed: 2026-10-29.

## One documentation repository

Basic guides and technical knowledge both live in the AVideo wiki checkout. Local organization is:

```text
AVideo.wiki/
  Home.md
  User-manual.md
  Plugin-Documentation-Index.md
  technical/
    Technical-Documentation.md
    Technical-Architecture.md
    Technical-Plugin-Index.md
    plugins/
      Technical-Plugin-Live.md
      Technical-Plugin-VideoThumbnails.md
    reference/
      Technical-Reference-Objects-01.md
    tools/
      build_reference.py
      extract.php
      plugin-notes.json
    source-manifest.json
```

## GitHub Wiki navigation

GitHub Wiki uses page filenames/titles rather than the repository-style directory tree. Every technical page has a unique `Technical-` basename. Internal links point to canonical wiki page URLs without a filesystem subdirectory or `.md` extension. Repeated filenames such as several README.md files would be ambiguous and are avoided.

Use the [technical index](https://github.com/WWBN/AVideo/wiki/Technical-Documentation) for technical navigation and retain the existing user-facing sidebar groups. The general wiki page list can still contain technical pages; folders are organizational, not access restrictions or a mechanism for hiding pages.

Pages become public/live only after the relevant wiki changes are committed and pushed to its default branch, as described by [GitHub's wiki documentation](https://docs.github.com/en/communities/documenting-your-project-with-wikis/adding-or-editing-wiki-pages). GitHub's [wiki grouping discussion](https://github.com/orgs/community/discussions/23914) describes the navigation limitation. Public rendering of these newly created pages cannot be verified before publication.

## Existing AI loader

The reviewed AIAgent ingestion implementation supports `.md`, `.markdown` and `.pdf`. Its document discovery uses recursive glob patterns, so technical Markdown in subdirectories can be discovered when the wiki is the configured document tree. Loading this content does not require putting documents into the AVideo application repository.

The Markdown loader currently stores the file path/name and file type in document metadata. The technical folder and unique page names therefore help identify the source, but this does not automatically create a structured audience filter. Audience statements in the page text are explicit context. Any automatic metadata-based routing would require a separate agent change and evaluation.

Tools, JSON manifests and source code are maintenance artifacts rather than Markdown knowledge pages. Their presence does not mean the loader interprets them or follows their source links.

## Answering different audiences

For ordinary support, prefer interface steps and expected behavior from basic guides. Use technical references to explain dependencies, investigate failures and verify exact symbols/configuration. Preserve the distinction between source evidence, an inference and a real integration-test result.

Test representative questions after a separately authorized ingestion: ordinary setup, troubleshooting across components, plugin-version differences and questions whose answer is genuinely absent. Check retrieval and source attribution as well as the final wording.

Creating these wiki files does not run production ingestion, change its configuration or update a deployed index. Confirm the deployed checkout/mount, update strategy and ingestion result when that work is authorized.
