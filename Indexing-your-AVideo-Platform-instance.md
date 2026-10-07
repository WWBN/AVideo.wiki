# Help Search Engines Index an AVideo Site

Indexing means a search engine can discover and consider public pages. It does not guarantee ranking or immediate appearance in results.

AVideo creates two files for search engines automatically:

| File | Address | What it contains |
| --- | --- | --- |
| Sitemap | `https://your-domain.com/sitemap.xml` | Your home page, categories, channels and public videos (with video details). A category-only sitemap is at `https://your-domain.com/cat/CATEGORY_NAME/sitemap.xml`. |
| robots.txt | `https://your-domain.com/robots.txt` | The address of your sitemap, plus the rules you set in the CustomizeAdvanced option **robots.txt file content** (`robotsTXT`). |

Replace `your-domain.com` with your site address.

The sitemap is kept for 12 hours. To rebuild it now, click **Generate Sitemap** in the left menu (**Admin Menu** section), or in **Site Configurations → Advanced Configuration**. Large sites can take a few minutes.

## Checklist

1. Use a public HTTPS domain with a valid certificate.
2. Confirm public video pages work while signed out.
3. Give videos unique titles, useful descriptions, thumbnails, categories, and language information.
4. Do not expect inactive, login-only, paid, password-protected, or user-group content to be indexed as public content.
5. Open `https://your-domain.com/robots.txt` and check that your rules do not block the crawler you want. Also check firewall, bot blocking, and CDN rules.
6. Open `https://your-domain.com/sitemap.xml` and check that it lists your videos.
7. Register the domain with the search engine's webmaster/search-console service (for example Google Search Console or Bing Webmaster Tools), submit the sitemap address, and monitor crawl errors.

To also list your site on the SearchTube video search engine, see the [WWBNIndex plugin](WWBNIndex-Plugin).

## Common questions

### Why is a new video not in search results yet?

Discovery and indexing can take time, and the sitemap is refreshed every 12 hours. Confirm the URL is public and included in navigation or the sitemap. Repeatedly changing the URL usually makes diagnosis harder.

### Should private videos appear in a sitemap?

No. A sitemap is a discovery aid, not an access-control mechanism. Sensitive content must be protected by AVideo permissions even if its URL becomes known.

### The sitemap is empty or contains only a "please wait" comment.

It is being generated. Wait a few minutes and reload.

See [Tags and Keywords](Tags-and-Keywords), [Site Verification](Site-verification), and [Bot Blocking](Blocking-Bots-on-Your-AVideo-Platform).
