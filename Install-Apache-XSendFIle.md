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

# Test if it is installed correctly

## If you have the SecureVideosDirectory plugin

![chrome-capture](https://user-images.githubusercontent.com/18009293/151663867-34917f19-2b5b-4571-937e-12e03d8ab3d9.gif)

## If you do not have the SecureVideosDirectory plugin

Test this URL https://yourdomain.com/videos/test.mp4

If it is working you should see something like this https://demo.avideo.com/videos/test.mp4

![image](https://user-images.githubusercontent.com/18009293/151664214-4af4077d-fcfd-4e7b-84fb-0408b06a841a.png)

**A blank page means is not working**