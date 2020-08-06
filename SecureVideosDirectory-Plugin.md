This tutorial shows you how to enable Apache XSendFile to prevent your videos from being accessed by external or unauthorized users.
It will also help you set up the symbolic link to allow you to move your videos to another location

# Need help to configure it?

Get 1-hour support on our [Services Site](https://www.youphptube.com/services#service-prices), we will do it for you

# DIY

## What we use for that:
1. Ubuntu 16
1. Apache XSendFile
1. SecureVideosDirectory Plugin

## What will you need
1. Root Access to the server
1. Admin user for YouPHPTube

## Enable SecureVideosDirectory 

This is necessary for secure files and configuration assistant

## Install apache xsendfile

    sudo apt-get install libapache2-mod-xsendfile && sudo a2enmod xsendfile

## Configure your apache XSendFile

    sudo nano /etc/apache2/apache2.conf

    <Directory /var/www/html/YouPHPTube/>
        Options Indexes FollowSymLinks
        XSendFile on
        XSendFilePath /var/www/html/YouPHPTube/
        AllowOverride All
        Require all granted
        Order Allow,Deny
        Allow from All
    </Directory>

## Uncomment your .htaccess file

    sudo nano /var/www/html/YouPHPTube/.htaccess

    <IfModule mod_xsendfile.c>
        RewriteRule    ^videos/([A-Za-z0-9-_.]+)$ view/xsendfile.php?file=$1    [NC,L]
    </IfModule>

# Restrict Embed Videos

We can limit access to our video with embed contents, 

No direct access is allowed but you can whitelist some server to use it in an Iframe or you can whitelist some headers so you can allow some apps to embed your videos.

* embedWhiteList: you can add one domain per row, so those sites will be able to access your embed content.
* userAgentWhitelist: you can add some user agents, for this you must use the JSON array format `["UserAgent1","UserAgent2"]`
* HTTP_X_REQUESTED_WITHWhitelist: you can add some REQUESTED_WITH headers, commonly sent from apps, for this you must use the JSON array format with you app domain `["com.myandroidapp","com.myappleapp"]`

If you are not sure what values to add on the fields above, you may find some clue in your log file

![image](https://user-images.githubusercontent.com/18009293/89545475-c74feb00-d7d9-11ea-8936-12c32412d87a.png)
