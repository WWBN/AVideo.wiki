# Why use HTTPS

Use HTTPS (a valid certificate) on every public AVideo site. Browsers mark plain `http://` sites as "Not secure", and several AVideo features do not work without HTTPS.

## Security

HTTPS encrypts everything between the viewer and your site: passwords, payment pages and private videos cannot be read or changed by someone on the same network (for example public Wi-Fi).

## Confidence

Visitors see a padlock instead of a "Not secure" warning, so they trust the site with their sign-in and payment details.

## The SEO / search value

Search engines prefer HTTPS pages.

## Camera & microphone require https

Browsers allow the camera and microphone only on HTTPS pages. Without HTTPS, going live from the browser (for example with the [WebRTC plugin](WebRTC-plugin)) and video calls do not work.

## Embed content

A site that uses HTTPS cannot show `http://` content inside it: the browser blocks it. If your site is `http://`, your videos cannot be embedded in other HTTPS sites, and an HTTPS site cannot load your HTTP videos or live streams.

## How to get HTTPS

- New server: the [Ubuntu install guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) and [Docker](Running-AVideo-with-Docker) create a free Let's Encrypt certificate automatically.
- Existing site: see [Redirect HTTP to HTTPS](Redirect-http-to-https). If the site address changes from `http://` to `https://`, also update it as described in [Change the URL of your installation](Change-the-URL-of-your-installation).
