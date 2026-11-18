# Encoder error: “We could not find your streamer site”

The Encoder shows **We could not find your streamer site!** when it signs in to your AVideo site (the **Streamer**) and gets no valid answer. This happens on the Encoder's **Please sign in** form, also when you open the Encoder from AVideo with **Encode video and audio**.

To sign in, the Encoder calls `https://your-domain.com/login` from the **Encoder server**. So it does not matter that the site opens on your computer: the Encoder server itself must reach it.

## Other messages on the same form

| Message | Meaning |
| --- | --- |
| **We could not find your streamer site!** | The Encoder got no answer, or not a valid one, from the site. Follow the checks below. |
| **Your user or password is wrong!** | The site answered, but refused the user or password. |
| **Too many failed login attempts. Try again later.** | The site blocked sign-ins after many wrong passwords. Wait about 15 minutes. |
| **This streamer site is not allowed** | The site is not in the Encoder's allowed list. An Encoder administrator can add it in **Configurations → Allowed Streamers Sites**. |
| **Invalid streamer site URL** | The address is not a complete `http://` or `https://` address, or it is a local/private-network address and the Encoder's `videos/configuration.php` has `$global['allowPrivateNetworkURLs'] = false;`. |
| **Your site is banned** | The Encoder checks every site with the AVideo site directory (`search.avideo.com`) and the answer was "not verified". First update the Encoder (`git pull`, see [Update the Encoder](Private-Encoder#update-the-encoder)): older Encoders also refused sites the directory could not reach, such as sites on a private network. The Encoder remembers the answer for 1 hour. If it continues on an updated Encoder, open an issue on [AVideo-Encoder](https://github.com/WWBN/AVideo-Encoder/issues) with your site address and the Encoder log line `Verification Response`. |

## Check these items in order

### 1. Use the exact site address

In the **Streamer Site** field, use the exact address of your AVideo site, with the subfolder if there is one, and no redirect. For example:

```text
https://video.example.com/
https://example.com/AVideo/
```

Avoid an address that redirects from `http` to `https`, from `www` to no `www`, or to another subfolder. When you open the Encoder from AVideo, the address comes from your site's `videos/configuration.php` (`$global['webSiteRootURL']`); to change it, see [Change the URL of your installation](Change-the-URL-of-your-installation).

### 2. Test from the Encoder server

**Advanced (server access needed).** Open a terminal on the Encoder server (SSH; in Docker, inside the Encoder container) and paste, replacing the address with your site:

```bash
curl -s --max-time 20 "https://video.example.com/login"
```

| Result | What to do |
| --- | --- |
| `{"error":"User and Password can not be blank"}` (or the same text translated) | The Encoder server reaches your site. Check the user and password, then the logs (below). |
| `Could not resolve host` | The Encoder server cannot find the name. Fix DNS on the Encoder server. |
| `Connection timed out` or `Connection refused` | A firewall or routing problem between the two servers. If both are on the same server, the public address may not work from inside; add the domain to `/etc/hosts` pointing to `127.0.0.1`. |
| `SSL certificate problem` | Install a valid certificate on your site (see [Why use HTTPS](Why-use-HTTPS)). Do not turn certificate checks off. |
| An HTML page (maintenance page, "Just a moment...", `403`, `429`, `503`) | A firewall, CDN (such as Cloudflare), bot protection or maintenance mode is blocking the Encoder. Allow the Encoder server's IP address. |

`curl` must be run on the Encoder server; a test from your own computer proves nothing here.

### 3. Read the logs

Reproduce the error once, then look at the last lines of both logs:

```bash
sudo tail -n 100 /var/www/html/AVideo/Encoder/videos/avideo.log
sudo tail -n 100 /var/www/html/AVideo/videos/avideo.log
```

The first path is the Encoder log, the second the AVideo log. Change them if you installed in other folders. In the Encoder log, lines starting with `Login::run` and `login.json` show the address the Encoder tried and what failed; `Verification Response` shows the site directory's answer.

## Common questions

**Can I use `localhost`?** Only when `localhost` on the Encoder server really is your AVideo site. In Docker, each container has its own `localhost`.

**Should I turn off SSL checks?** No. Fix the certificate instead.

**Is a ping test enough?** No. Many servers block ping, and ping does not test HTTPS or the site's answer. Use the `curl` test above.

**What should I send when asking for help?** Both public addresses, whether they run on the same server, the result of the `curl` test, and the related log lines. Remove passwords, tokens and database details.

See also [Using your own Encoder](Private-Encoder) and [How to find errors](How-to-find-errors-on-AVideo-Platform).
