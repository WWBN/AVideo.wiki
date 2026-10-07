# Redirecting public HTTP traffic to HTTPS

A production AVideo site should use HTTPS with a valid certificate. Configure the redirect at the public web server or reverse proxy that receives the request. Before redirecting, make sure the HTTPS site works and `webSiteRootURL` in `videos/configuration.php` starts with the exact public `https://` URL.

If you installed AVideo with the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) or with [Docker](Running-AVideo-with-Docker) and the Let's Encrypt certificate was created, the redirect is already in place: Certbot added it. You do not need this page. On a server installed with the Ubuntu guide, if the site still opens with `http://`, run `sudo certbot --apache --redirect -d your-domain.com` (replace `your-domain.com` with your domain).

| Public entry point | Where to configure the redirect |
| --- | --- |
| Apache receives visitors directly | Apache port 80 virtual host |
| Nginx receives visitors directly | Nginx port 80 server block |
| A CDN or reverse proxy receives visitors first | The public CDN/proxy, with trusted protocol headers sent to AVideo |

## Apache virtual host

The cleanest setup is a port 80 virtual host that only redirects to the canonical HTTPS host:

```apache
<VirtualHost *:80>
    ServerName video.example.com
    Redirect permanent / https://video.example.com/
</VirtualHost>
```

Keep the actual AVideo configuration in the separate `*:443` virtual host. Use the validation commands below before reloading it.

On shared hosting, use the provider's “Force HTTPS” control when available. An `.htaccess` redirect is a fallback and must account for a trusted reverse proxy; otherwise it can loop.

## Nginx public web server

```nginx
server {
    listen 80;
    server_name video.example.com;
    return 301 https://video.example.com$request_uri;
}
```

Use the validation commands below before reloading Nginx.

## Reverse proxy or CDN

Terminate HTTPS and redirect at the outermost public proxy when possible. Configure it to send the original protocol/host information to AVideo, and configure AVideo/web server to trust those headers only from the known proxy. A redirect loop usually means the origin believes a proxied HTTPS request is HTTP.

Internal NGINX RTMP hooks may require an unredirected local HTTP endpoint even when all **public viewer traffic** is HTTPS. See [NGINX RTMP hooks and HTTPS redirects](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue) instead of disabling public HTTPS.

## Validate, reload, and test

For Apache:

```bash
sudo apachectl configtest && sudo systemctl reload apache2
```

For Nginx:

```bash
sudo nginx -t && sudo systemctl reload nginx
```

Then test the real public domain:

```bash
curl -I "http://video.example.com/some/path?test=1"
curl -I "https://video.example.com/"
```

Confirm the first response redirects once to the same path on the canonical HTTPS host and the second does not loop. Then test sign-in, media, Encoder callbacks, embeds and live playback.

Add HSTS only after every required subdomain and service works on HTTPS. A long HSTS policy can make a mistaken configuration difficult to recover from.
