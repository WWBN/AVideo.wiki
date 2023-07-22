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

This is a useful update for your tutorial. Here is your text with the required addition:

# Modifying `configuration.php` When Moving AVideo Videos Directory

When moving the AVideo videos directory to another drive, you may need to modify the `configuration.php` file to ensure your site correctly references the video directory. 

Follow these steps to make the necessary modifications:

## Step 1: Locate `configuration.php`

Firstly, find the `configuration.php` file in your AVideo installation directory. It's typically located at `/var/www/html/AVideo/videos/configuration.php`.

## Step 2: Backup `configuration.php`

Before you make any changes, it's a good idea to back up the original `configuration.php` file. You can do this by copying the file to another location:

```bash
cp /var/www/html/AVideo/videos/configuration.php /path/to/backup/directory
```

Replace `/path/to/backup/directory` with your actual backup directory.

## Step 3: Edit `configuration.php`

Next, open the `configuration.php` file in a text editor. If you're working on a command line interface, you can use `nano`:

```bash
nano /var/www/html/AVideo/videos/configuration.php
```

## Step 4: Modify `webSiteRootURL` parameter

In the `configuration.php` file, locate the following code:

```php
if(!empty($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME']!=='localhost' && !filter_var($_SERVER['SERVER_NAME'], FILTER_VALIDATE_IP)) {
    // get the subdirectory, if exists
    $file = str_replace("\\", "/", __FILE__);
    $subDir = str_replace(array($_SERVER["DOCUMENT_ROOT"], 'videos/configuration.php'), array('',''), $file);
    $global['webSiteRootURL'] = "http".(!empty($_SERVER['HTTPS'])?"s":"")."://".$_SERVER['SERVER_NAME'].$subDir;
}else{
    $global['webSiteRootURL'] = 'https://mysite.com/';
}
```

Replace this code with a static definition for `webSiteRootURL`:

```php
$global['webSiteRootURL'] = 'https://mysite.com/';
```

Remember to replace `'https://mysite.com/'` with your actual site URL.

## Step 5: Save and Exit

Save the changes and exit the text editor. If you're using `nano`, you can do this by pressing `Ctrl + X`, then `Y` to confirm saving changes, and finally `Enter` to confirm the file name.

## Step 6: Test Your Site

After making these changes, test your AVideo site to ensure it works as expected and correctly references the videos directory.

By following these steps, you've modified the `configuration.php` file to ensure your AVideo site can reference a videos directory that has been moved to another drive.
