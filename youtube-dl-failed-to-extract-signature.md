# URL import fails with a signature or extractor error

When you paste a link in the Encoder's **Import Video** tab, the Encoder first asks `yt-dlp` for the video title. If that fails, the Encoder shows the error from yt-dlp, or the message **"We could not get the title of your video (...) go to ... to fix it"** with a button to this page.

Most of the time the site changed and the installed yt-dlp is too old. It can also mean the video is private, blocked for the server, or from a site yt-dlp does not support. Only import media you are allowed to copy.

## Recommended desktop option: import with Local Encoder

For an individual video import, try [Local Encoder](https://github.com/YPT-ME/Local-Encoder) alongside your site's Web Encoder. It downloads through your own internet connection, converts the video on your computer and uploads it to AVideo. This can improve YouTube download reliability when the Web Encoder server's IP address is blocked, and encoding may be faster with supported hardware.

Use the latest ready-to-use package, which includes yt-dlp, FFmpeg and Deno. Follow the [Local Encoder guide](Local-Encoder), connect to your AVideo site and paste the individual video link. Update the program when a new release is offered. Source-site restrictions can still prevent a download; Local Encoder does not import whole playlists or channels.

**The Web Encoder remains required for AVideo's server-side media services.** Keep it configured in **Encoder URL**; Local Encoder does not replace its live previews, thumbnails, timeline previews, recording flows or other integrations. See [why the Web Encoder is still required](Local-Encoder#why-the-web-encoder-is-still-required). To repair imports on that server, continue below.

## Check in this order

**Advanced (server access needed).** Run these on the Encoder server.

1. Update yt-dlp:

   ```bash
   sudo /usr/local/bin/yt-dlp -U
   ```

   If it says `No such file or directory`, yt-dlp is not installed where the Encoder looks for it. Install it with [Install yt-dlp](Install-yt‐dlp).

2. Test the same link as the web server user. Replace `VIDEO_URL` with the link you tried to import:

   ```bash
   sudo -u www-data /usr/local/bin/yt-dlp --simulate --print title "VIDEO_URL"
   ```

   If it prints the title, try the import again. If not, read the error in the table below.

3. If it still fails only in the Encoder, open the Encoder log (`/var/www/html/AVideo/Encoder/videos/avideo.log`) and search for `getTitleFromLink`: the line shows the exact command the Encoder ran and its error.

| The error contains | Meaning and what to do |
| --- | --- |
| `Unable to extract`, `signature`, `nsig` | yt-dlp is out of date for that site. Update it (step 1). If the newest version still fails, wait for a fix from the yt-dlp project. |
| A message about a JavaScript runtime (YouTube) | Install Deno: see [Install yt-dlp](Install-yt‐dlp#youtube-install-deno). |
| `Sign in to confirm you're not a bot` | YouTube is blocking the server's IP address. Update yt-dlp and try later. |
| `Sign in to confirm your age`, `Private video`, `members-only` | The video needs a signed-in account. See the cookies note in [Install yt-dlp](Install-yt‐dlp#common-problems). |
| `curl_cffi`, `impersonate` | The site needs impersonation support. See [Install yt-dlp](Install-yt‐dlp#sites-that-need-impersonation-for-example-dailymotion). |
| `Video unavailable`, `This video has been removed`, `copyright` | The video cannot be imported. |
| `Unsupported URL` | yt-dlp does not support that site or link type. |
| `HTTP Error 403` or `HTTP Error 429` | The site is refusing or limiting the server. Try again later. |

**Import Video** does not import playlists: the Encoder removes the playlist part of the link, so at most the one video in the link is imported. To import a whole playlist, see [Import a YouTube playlist](Import-a-Full-playlist-from-Youtube).

## Common questions

**Why does the link work in my browser but not on the server?** Your browser may be signed in, in another country, or on an IP address the site trusts. The server has none of that.

**Will updating always fix it?** No. Updating fixes most "unable to extract" errors, but not private, removed or region-blocked videos.

**Can I send my cookies to support?** No. Cookies give access to your account. Keep them private.

**What should I send when asking for help?** The site name (not a private link), the output of `/usr/local/bin/yt-dlp --version`, and the error line. Remove cookies, tokens and passwords.

## Related import plugins and guides

| Page/plugin | Use it for |
| --- | --- |
| [Local Encoder](Local-Encoder) | Download and encode a single video on your computer, then upload it to AVideo |
| [Install yt-dlp](Install-yt‐dlp) | Install, test, and update yt-dlp |
| [Import a YouTube playlist](Import-a-Full-playlist-from-Youtube) | Import many videos from a playlist |
| [Bulk Embed](BulkEmbed-Plugin) | Add external videos as embeds, without copying or encoding them |
| [YouTube API](YouTubeAPI-Plugin) | YouTube features that use official API credentials |
