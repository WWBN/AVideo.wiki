# “Free video server in 10 minutes” — archived guide

> **Outdated page.** This page is kept only for reference and is not maintained. For a new installation, use [Install AVideo on Ubuntu 24.04 or 26.04](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

The original 2017 tutorial depended on an old cloud free-tier offer, an obsolete Ubuntu release and a retired AVideo installation guide. It no longer represents the cost, time or security work needed for a public video platform.

This historical image is preserved so readers can recognize the cloud virtual-machine step. The provider's current screen may look different.

![Historical cloud virtual-machine selection screen](images/aws-free-tier-historical.png)

![Original historical cloud setup image](http://streamphp.com/docs/HostOnAws/img/img3.PNG)

A production AVideo site normally has costs for compute, storage, outbound bandwidth, backups, domain name, e-mail and administration. Encoding and live audiences can exceed small free-tier limits quickly. Provider pricing and free-tier rules can also change.

For a current installation, start with:

- [Hardware and bandwidth requirements](AVideo-Platform-Hardware-Requirements)
- [Ubuntu 24.x installation](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform)
- [Docker Compose installation](Running-AVideo-with-Docker)
- [Quick start after installation](Quick-Start-Guide)

Do not expose a new server until HTTPS, backups, updates, firewall rules and strong unique credentials are configured.
