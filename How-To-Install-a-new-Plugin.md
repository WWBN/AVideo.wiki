You have two options

## Use the app plugin button 

To use this button, make sure you have the unzip app on your server

`sudo apt-get install unzip`

You will also need to make the plugin dir writable before upload

`chown www-data:www-data /var/www/html/YouPHPTube/plugin/ && chmod 755 /var/www/html/YouPHPTube/plugin/`


## Upload the unziped Folder

The Folder must be the same name as the file inside, for example, if you are uploading the _Video Resolution Switcher plugin_, you should have a directory name called

VideoResolutionSwitcher 
   |_ VideoResolutionSwitcher.php
   |_ Other files ...

