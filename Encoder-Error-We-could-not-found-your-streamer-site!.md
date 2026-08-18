# Encoder error: “We could not find your streamer site”

This message means the Encoder could not complete its request to the main AVideo site, called the **Streamer**. It does not necessarily mean that the Streamer is offline.

| Common cause | What it usually looks like |
| --- | --- |
| Wrong Streamer URL | Redirect loop, wrong domain/subfolder, or a request reaching another site |
| DNS or firewall | Name-resolution error, timeout, or connection refused from the Encoder server |
| HTTPS certificate | Certificate name, expiry, issuer, or chain error |
| Proxy/CDN/security rule | `403`, `429`, `502`, or `503` even though the public page opens in a browser |
| PHP URL access | The application log explicitly says URL wrappers or `allow_url_fopen` are disabled |
| Credentials/application response | The connection succeeds, but AVideo rejects or cannot understand the Encoder request |

## Check these items in order

### 1. Confirm the Streamer address

Open the Streamer address configured in the Encoder and check that it is the exact public base URL of AVideo, including the subfolder when one is used. For example:

```text
https://video.example.com/
https://example.com/AVideo/
```

Avoid redirects between HTTP and HTTPS or between different domain names. The Encoder server must be able to resolve and reach this address; success from your own computer is not enough.

### 2. Run one diagnostic block from the Encoder server

Paste this on the server or container that hosts the Encoder. It asks for the Streamer URL, checks the connection and PHP setting, then shows recent Streamer and Encoder log lines when those files exist.

```bash
bash <<'AVIDEO_ENCODER_CHECK'
read -r -p "Streamer base URL (example: https://video.example.com/): " STREAMER_URL
echo "--- HTTPS and redirects ---"
curl -IL --max-time 20 "$STREAMER_URL" || true
echo "--- PHP URL access ---"
php -i | grep -i '^allow_url_fopen' || true
echo "--- Streamer log ---"
tail -n 120 /var/www/html/AVideo/videos/avideo.log 2>/dev/null || echo "Streamer log not found at the usual path."
echo "--- Encoder log ---"
tail -n 120 /var/www/html/AVideo-Encoder/videos/avideo.log 2>/dev/null || echo "Encoder log not found at the usual path."
AVIDEO_ENCODER_CHECK
```

A response proves that DNS and the basic HTTPS connection work. A timeout suggests routing or firewall trouble; a name-resolution error points to DNS; a certificate error points to HTTPS configuration. A `403` or `503` may come from a firewall, proxy, maintenance mode or security service.

| Diagnostic result | Next action |
| --- | --- |
| `200`, `301`, or `302` and the final URL is correct | Basic web access works; inspect the first Streamer/Encoder application error and credentials |
| Too many redirects or final URL is different | Save the final public base URL in the Encoder and correct conflicting redirects |
| Could not resolve host | Correct DNS as seen by the Encoder server/container |
| Connection timed out | Check route, outbound firewall, destination firewall, and proxy availability |
| Connection refused | Confirm the destination port and that the web server is listening |
| Certificate verify failed | Install a valid certificate and complete chain for the configured hostname |
| `403` or `429` | Check WAF, rate limit, IP allowlist, bot protection, and access rules |
| `502` or `503` | Check the proxy/CDN origin and maintenance/service status |

### 3. Check HTTPS

Use a valid certificate whose domain matches the configured URL and whose certificate chain is complete. Do not disable certificate verification as a permanent fix. If the Streamer is behind a proxy or CDN, confirm that it accepts requests from the Encoder server.

### 4. Check firewalls and DNS

The Encoder normally needs outbound access to the Streamer on port 443 for HTTPS, or port 80 for HTTP. If both applications are on the same server, public DNS may still point through a router or proxy that cannot send the request back correctly. In that case, correct the server's DNS/host routing rather than exposing unnecessary ports.

Do not add broad firewall rules until the failed destination and port are known.

### 5. Check PHP URL access only if the log points to it

The diagnostic block shows the command-line value of `allow_url_fopen`. The web-server PHP can use a different configuration. If the application log specifically reports that URL wrappers are disabled, set `allow_url_fopen = On` in the applicable PHP configuration and restart the web service.

To find the command-line PHP configuration, run `php --ini`. For web PHP, use the PHP information shown by the server control panel or a temporary protected `phpinfo()` page, then remove that page immediately. On common Ubuntu installations, Apache PHP and PHP-FPM have different `php.ini` files and different services. Restart only the service that actually handles the Encoder site.

**Do not enable `allow_url_include`.** AVideo does not need remote PHP files to be included, and enabling it unnecessarily increases security risk.

## Check the logs

Reproduce the error once, then run the diagnostic block. Your Encoder directory may instead be named `Encoder`; if so, change that one path in the block. Also inspect the web-server and proxy logs when the request never reaches AVideo. The first connection, HTTP, certificate or authentication error is generally more useful than later messages.

## Common questions

**Does the final slash matter?** Use the complete base URL shown by the installation. More important is avoiding an address that redirects to a different protocol, domain or subfolder.

**Can I use `localhost`?** Only when `localhost` inside the Encoder's environment really points to the Streamer. In Docker, each container has its own `localhost`.

**Should I turn off SSL checks?** No. Fix the certificate, domain or trust chain. Disabling verification hides the problem and makes the connection vulnerable.

**What should I send when asking for help?** Include the two public URLs, whether the services share a server/container, the result of `curl -IL`, and relevant log lines. Remove passwords, tokens, cookies and database details.

**Why does the Streamer open on my laptop but fail from the Encoder?** Your laptop and server can use different DNS, firewalls, proxies, IPv4/IPv6 routes, or private networks. The connection must succeed from the Encoder's own server or container.

**Is a ping test enough?** No. Many servers block ping, and ping does not test HTTPS, the certificate, redirects, or the application response. Use the HTTPS check in the diagnostic block.

**Should I open inbound ports on the Encoder?** Not for this error unless another documented feature needs them. This test is normally an outbound HTTPS request from the Encoder to the Streamer.

See also [How to find errors](How-to-find-errors-on-AVideo-Platform) and [External FFmpeg server setup](External-FFMPEG-Server-Setup).
