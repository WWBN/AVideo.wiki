This is mandatory when you want to control access to your video files

## Install apache xsendfile

    sudo apt-get install libapache2-mod-xsendfile && sudo a2enmod xsendfile

## Configure your apache XSendFile

    sudo nano /etc/apache2/apache2.conf

or in your virtual hosts

    sudo nano /etc/apache2/sites-available/youphptube.conf
    sudo nano /etc/apache2/sites-available/youphptube-le-ssl.conf

Edit the file and add this

    <Directory /var/www/html/YouPHPTube/>
        Options Indexes FollowSymLinks
        XSendFile on
        XSendFilePath /var/www/html/YouPHPTube/
        AllowOverride All
        Require all granted
        Order Allow,Deny
        Allow from All
    </Directory>

Reload apache and you are done

    systemctl reload apache2