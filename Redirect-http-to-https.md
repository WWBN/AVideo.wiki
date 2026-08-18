# Redirecting public HTTP traffic to HTTPS

A production AVideo site should use HTTPS with a valid certificate. Configure the redirect at the public web server or reverse proxy that receives the request. Before redirecting, make sure the HTTPS site works and `webSiteRootURL` in `videos/configuration.php` starts with the exact public `https://` URL.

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

Keep the actual AVideo configuration in the separate `*:443` virtual host. The one-block test below validates and reloads it.

On shared hosting, use the provider's “Force HTTPS” control when available. An `.htaccess` redirect is a fallback and must account for a trusted reverse proxy; otherwise it can loop.

## Nginx public web server

```nginx
server {
    listen 80;
    server_name video.example.com;
    return 301 https://video.example.com$request_uri;
}
```

The one-block test below validates Nginx before reloading.

## Reverse proxy or CDN

Terminate HTTPS and redirect at the outermost public proxy when possible. Configure it to send the original protocol/host information to AVideo, and configure AVideo/web server to trust those headers only from the known proxy. A redirect loop usually means the origin believes a proxied HTTPS request is HTTP.

Internal NGINX RTMP hooks may require an unredirected local HTTP endpoint even when all **public viewer traffic** is HTTPS. See [NGINX RTMP hooks and HTTPS redirects](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue) instead of disabling public HTTPS.

## Validate, reload, and test with one block

After saving the Apache or Nginx configuration, copy this block once. Choose the server you use and enter the real public domain without `http://` or `https://`.

```bash
set -e

read -r -p "Public video domain (example: video.example.com): " VIDEO_DOMAIN
read -r -p "Web server [apache/nginx]: " WEB_SERVER

if ! printf '%s' "$VIDEO_DOMAIN" | grep -Eq '^[A-Za-z0-9.-]+$'; then
  echo "Stop: enter only a valid domain name." >&2
  exit 1
fi

case "$WEB_SERVER" in
  apache)
    sudo apachectl configtest
    sudo systemctl reload apache2
    ;;
  nginx)
    sudo nginx -t
    sudo systemctl reload nginx
    ;;
  *)
    echo "Stop: enter apache or nginx." >&2
    exit 1
    ;;
esac

curl -I "http://${VIDEO_DOMAIN}/some/path?test=1"
curl -I "https://${VIDEO_DOMAIN}/"
```

Confirm the first response redirects once to the same path on the canonical HTTPS host and the second does not loop. Then test sign-in, media, Encoder callbacks, embeds and live playback.

Add HSTS only after every required subdomain and service works on HTTPS. A long HSTS policy can make a mistaken configuration difficult to recover from.
