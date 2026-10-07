# Legacy VirtualBox Image — Do Not Use for a New Installation

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

The previously published image was created in 2018 with Ubuntu 18, YouPHPTube/AVideo 5.8, simple default passwords, and an old server configuration. It is not a secure or supported starting point for an internet-facing site.

Do not expose that image to a network, reuse its credentials, or attempt to update it directly into a current production installation.

For a new server, use the [Ubuntu 24.x installation guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform). For local evaluation, use [Docker](Running-AVideo-with-Docker) or build a new isolated virtual machine from a supported operating-system image.

If you still possess data in the legacy VM, keep it offline and migrate content through a controlled export/backup process. Assume all documented default passwords are compromised.

## What the historical image contained

| Component | Historical version/purpose |
| --- | --- |
| Operating system | Ubuntu Server 18, from July 17, 2018 |
| AVideo name/version | YouPHPTube 5.8 |
| Streamer | The main website and video catalog |
| Encoder | Video-conversion service installed in the same VM |
| Live server | NGINX-based live-stream service installed in the same VM |

The old instructions asked VirtualBox to add the extracted machine, obtain a local IP address, run an IP/URL update script, and open the Streamer and Encoder from that address. Those steps are retained here as historical context only; current AVideo, PHP, database, HTTPS, and live requirements are different.

## Why the old download and passwords are not published here

The previous archive had predictable Ubuntu, AVideo administrator, and MySQL credentials. Anyone who has seen the old documentation can know them. Publishing an easy download plus those credentials encourages unsafe internet-facing installations.

Changing only the three passwords does not make the VM current. The operating system, application, PHP packages, database, web/live configuration, and dependencies are also old.

## If you need the old content

1. Keep the VM disconnected from the public internet.
2. Make a copy/snapshot before starting it.
3. Use an isolated host-only network when local access is required.
4. Inventory the database, `videos/configuration.php`, uploaded media, custom themes/plugins, Encoder profiles, and live configuration.
5. Create a database dump and file backup from the legacy system.
6. Build a fresh supported server with the [Ubuntu 24.04 guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) or [Docker](Running-AVideo-with-Docker).
7. Test restoration/migration in a non-public environment before changing production DNS.
8. Rotate all credentials that existed inside the old VM, even if it was believed to be private.

## Common questions

### Can I update the old VM directly to the newest AVideo?

Do not assume a direct jump across many years of operating-system, PHP, database, AVideo, Encoder, and plugin changes will work. A fresh server plus a staged, tested data migration is safer.

### Can I use it only on my computer for a demonstration?

Only in an isolated environment, understanding that the bundled software and credentials are obsolete. A fresh Docker/VM installation is a better demonstration because it resembles a supported deployment.

### Why not keep the old IP-update command?

It referenced retired YouPHPTube paths and HTTP-only local addresses. A current deployment should have an intentional public URL, HTTPS, and configuration matching its real proxy/domain design.
