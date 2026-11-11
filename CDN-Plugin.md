# AVideo CDN plugin

The CDN plugin delivers your site's files (images, scripts, videos and live streams) through the AVideo CDN, a network of servers around the world. Viewers download from a server close to them, and your own server sends much less traffic.

The plugin is free and included in AVideo. The CDN service itself is a paid service from StreamPHP that uses prepaid credit (see [Add credit for CDN services](Add-Credits-for-CDN-Services)).

A CDN does not store your videos and does not replace your server: AVideo, the database, the Encoder and the live server keep running as before. To also move the video files off your disk, see [CDN Storage](CDN-Storage).

![AVideo CDN account and service screen](https://user-images.githubusercontent.com/18009293/122074600-ba276380-cdcf-11eb-9669-9847b7923e17.png)

## Set it up

1. Your site must use a public domain name. The CDN does not work when the site address is a private IP (for example `192.168.x.x`).
2. Open **Plugins** (left menu), find **CDN** and enable it.
3. On the **CDN** row, click the **CDN** button. The AVideo CDN panel opens. Sign in or create your marketplace account.
4. Open **My Sites**, type your site address (for example `mysite.com`) and click **Connect site**. The panel checks your site, creates the CDN and sends the key and the CDN addresses to your site automatically. If a step fails, it shows which one and what to check.
5. Add credit ([Add credit for CDN services](Add-Credits-for-CDN-Services)).
6. Click **Clear Cache Directory** in the left menu.
7. Test a video page, an HLS video in every quality and a live stream if you use one. In the browser's developer tools (F12 → **Network**), images and video files should now come from the CDN address.

![Adding CDN credit](https://user-images.githubusercontent.com/18009293/126993466-7b1900cd-8c67-412c-9f2d-2c6b26c09767.gif)

## Settings

Open **Plugins** → **CDN** → **Edit parameters**. Most addresses are hidden until you tick **Show Advanced Options**; normally you do not need to change them.

| Setting | What it does |
| --- | --- |
| **Enable CDN** (`enable_cdn`) | Turns CDN delivery on or off. If you turn it off while using CDN Storage, the stored videos still play from the storage. |
| `key` (advanced) | Links this site to your CDN account. Keep it private. |
| `CDN` (advanced) | CDN address for your site's files and videos. |
| `CDN_S3`, `CDN_B2`, `CDN_FTP`, `CDN_YPTStorage` (advanced) | CDN addresses placed in front of [S3](Use-AWS-S3-on-AVideo-Platform), [B2](BackBlaze-B2-plugin), [FTP](FTP_Storage-Plugin) or [YPTStorage](YPTStorage-Plugin) storage. |
| `CDN_Live`, `CDN_LiveServers` (advanced) | CDN addresses for live streams. |
| `enable_storage` and `storage_...` | CDN Storage settings; see [CDN Storage](CDN-Storage). |

## CDN compared with CDN Storage

| | CDN | CDN Storage |
| --- | --- | --- |
| Faster delivery, less traffic on your server | Yes | Yes |
| Moves video files off your server's disk | No | Yes |
| Needs credit | Yes | Yes |

Prices can change; see the [current CDN price page](https://streamphp.com/marketplace/CDN/prices).

## Common problems

| Problem | What to check |
| --- | --- |
| Files still come from your server | Click **Clear Cache Directory**; make sure **Enable CDN** is checked; the site must not be on a private IP. Some requests (first views, private content) still reach your server. |
| Videos or images stop loading after enabling | Check the account balance and the CDN panel. Uncheck **Enable CDN** to go back to your server while you investigate. |
| **Connect site** says "Your site answered with a web page" | Update AVideo. Versions from late August to early November 2026 blocked the CDN panel's connection to the site. Also check that the CDN plugin is enabled and that no firewall challenge (for example Cloudflare) is in front of `/plugin/CDN/status.json.php`. |
| **Connect site** says "The CDN plugin is disabled on your site" | Enable the CDN plugin in **Plugins**, click **Clear Cache Directory** and try again. |

To stop using the CDN for a site, click **Remove** next to it in **My Sites**. The panel points your site back to your own server before it deletes the CDN.

Never share the key, storage passwords or the CDN panel in screenshots or public support tickets. Setup help is available through [professional support](mailto:developer@streamphp.com).
