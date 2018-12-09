This tutorial will describe how we set up the CDN (Cloudflare) to our videos.

Why use a CDN?

Why can't we use CDN to the full site?

Limitation: as long as we do not control the video access anymore the plugin securevideodirecotory will be useless. you will have a faster video site, but we will not be able to control access to it anymore.

Create a separate domain for your videos
For example for the demo site, I create a domain called videos.youphptube.com. Only to host videos

I also create an Apache virtual host with this configuration:

    <VirtualHost *:80>
        DocumentRoot "/var/www/YouPHPTube/videos"
        ServerName videos.youphptube.com
        ServerAdmin danielneto.com@gmail.com
        ErrorLog ${APACHE_LOG_DIR}/error.log
        CustomLog ${APACHE_LOG_DIR}/access.log combined
    </VirtualHost>

So the domain videos.youphptube.com will go directly to my YouPHPTube videos directory

Setup this domain on the CustomizeAdvanced->CDN domain.

Configure this domain on Cloudflare