# URL import fails with a signature or extractor error

Messages such as “signature extraction failed” or “unable to extract video data” usually mean the external provider changed its site and the installed extractor no longer understands it. They can also mean the URL requires authorization, is unavailable in the server's region, or is not supported.

| Symptom | Most useful first check |
| --- | --- |
| Signature/extractor error | Installed yt-dlp version and current official yt-dlp issues |
| URL unsupported | Whether yt-dlp supports that provider/content type |
| Login, age, or private-content error | Whether an authorized supported integration is available; never share personal cookies |
| Works in SSH but not in AVideo | Exact executable path and service account shown in the Encoder log |
| Works on your computer but not the server | Provider region/IP rules, DNS, firewall, and whether the browser depended on a signed-in session |
| Started failing without an AVideo update | The external provider may have changed its page/API |

## Check in this order

1. Confirm the URL works and that you are authorized to copy its content.
2. If the official release binary is installed at `/usr/local/bin/yt-dlp`, check and update it with one paste:

   ```bash
   /usr/local/bin/yt-dlp --version && sudo /usr/local/bin/yt-dlp -U && /usr/local/bin/yt-dlp --version
   ```

   If it came from `apt`, `pipx`, a container, or another package manager, update it with that same method instead. Do not overwrite a managed package with a different installer.

3. Test the exact executable as the account used by AVideo/Encoder (commonly `www-data`).
4. Reproduce once and inspect the Encoder log for the real command/path and first error.

See [Installing yt-dlp](Install-yt‐dlp) and the [official yt-dlp issue tracker](https://github.com/yt-dlp/yt-dlp/issues).

Do not install legacy `youtube-dl` over the current executable, use `sudo pip` against system Python, or paste personal cookies into a public ticket. If the latest official yt-dlp release still fails, check its current issues and wait for a supported fix rather than trying to bypass the provider's access controls.

When requesting help, include the provider (not a private URL), yt-dlp version, installation method and sanitized error. Remove cookies, tokens, usernames and private media details.

## Common questions

**Why does the URL work in my browser but fail on the server?** Your browser may have a signed-in session, cookies, a different region/IP, or JavaScript behavior that the server does not have.

**Will updating always fix a signature error?** No. An update often helps after a provider change, but the content may require authorization, block the server's region/IP, forbid extraction, or not be supported yet.

**Can I send my cookies to support?** No. Cookies can grant access to your account. Keep them private, revoke exposed sessions, and do not use them to bypass provider controls.

**Why does AVideo still use an old version after I updated?** The web/Encoder service may call a different executable. Read the Encoder log for the exact path and test that path as the same service account.

## Related import plugins and guides

| Page/plugin | Use it for |
| --- | --- |
| [Install yt-dlp](Install-yt‐dlp) | Install, test, and update the extractor safely |
| [Import a YouTube playlist](Import-a-Full-playlist-from-Youtube) | Queue multiple authorized items from a playlist |
| [Bulk Embed](BulkEmbed-Plugin) | Add supported external embeds without copying/encoding each source file |
| [YouTube API](YouTubeAPI-Plugin) | Configure YouTube API features that require official credentials |
