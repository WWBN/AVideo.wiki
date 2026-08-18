# Help Search Engines Index an AVideo Site

Indexing means a search engine can discover and consider public pages. It does not guarantee ranking or immediate appearance in results.

## Checklist

1. Use a public HTTPS domain with a valid certificate.
2. Confirm public video pages work while signed out.
3. Give videos unique titles, useful descriptions, thumbnails, categories, and language information.
4. Do not expect inactive, login-only, paid, password-protected, or user-group content to be indexed as public content.
5. Check that `robots.txt`, page `robots` metadata, firewall, bot blocking, and CDN rules do not block the crawler you want.
6. Generate/submit the site's sitemap using the available AVideo configuration or plugin.
7. Register the domain with the search engine's webmaster/search-console service and monitor crawl errors.

## Common questions

### Why is a new video not in search results yet?

Discovery and indexing can take time. Confirm the URL is public and included in navigation or a sitemap. Repeatedly changing the URL usually makes diagnosis harder.

### Should private videos appear in a sitemap?

No. A sitemap is a discovery aid, not an access-control mechanism. Sensitive content must be protected by AVideo permissions even if its URL becomes known.

See [Tags and Keywords](Tags-and-Keywords), [Site Verification](Site-verification), and [Bot Blocking](Blocking-Bots-on-Your-AVideo-Platform).
