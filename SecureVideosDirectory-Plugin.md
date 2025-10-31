This tutorial shows you how to enable Apache XSendFile to prevent your videos from being accessed by external or unauthorized users.
It will also help you set up the symbolic link to allow you to move your videos to another location

# Need help to configure it?

Get 1-hour support on our [Services Site](https://www.youphptube.com/services#service-prices), we will do it for you

# DIY

## What we use for that:
1. Ubuntu 22.04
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

# Restrict Embed Videos

We can limit access to our video with embed contents, 

No direct access is allowed but you can whitelist some server to use it in an Iframe or you can whitelist some headers so you can allow some apps to embed your videos.

* **embedWhiteList**: Add one domain per row. Supports wildcards for flexible matching:
  - `*.mysite.com` - Matches all subdomains (e.g., `sub.mysite.com`, `any.sub.mysite.com`)
  - `mysite*.com` - Matches prefix patterns (e.g., `mysite1.com`, `mysite-test.com`)
  - `*.mysite.*` - Matches any subdomain with any TLD (e.g., `sub.mysite.com`, `sub.mysite.net`)
  - `example.com` - Exact domain match only

* **userAgentWhitelist**: Add user agents using JSON array format: `["UserAgent1","UserAgent2"]`

* **HTTP_X_REQUESTED_WITHWhitelist**: Add REQUESTED_WITH headers (commonly sent from apps) using JSON array format with your app domain: `["com.myandroidapp","com.myappleapp"]`

### Example embedWhiteList configuration:
```
*.mycompany.com
partner1.com
partner*.net
*.trusted.*
```

If you are not sure what values to add on the fields above, you may find some clue in your log file

![image](https://user-images.githubusercontent.com/18009293/89545475-c74feb00-d7d9-11ea-8936-12c32412d87a.png)
