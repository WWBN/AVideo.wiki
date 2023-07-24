Plugins are powerful tools that extend the capabilities of AVideo. They're simple to install - you just need to upload the zip file of the plugin. Once installed, you can easily manage your plugins, including activation and deactivation, from the Plugin Manager in your AVideo interface.

You can explore and purchase a variety of commercial plugins directly from our marketplace at https://youphp.tube/marketplace/.

## How to Download the Plugin

Upon successful purchase, a download button will appear in the interface of the plugin itself. Click this button to download a zip file containing the encrypted plugin. Rest assured, even though the plugin is encrypted for security reasons and to protect intellectual property, it will work seamlessly with AVideo upon installation.

## How to Install the Plugin

There are two methods to install a plugin:

## Method 1: Using the Plugin Upload Button 

Before using this method, ensure that the unzip application is installed on your server. You can install it using the following command:

`sudo apt-get install unzip`

Next, ensure the plugin directory is writable before the upload. You can do this using the following command:

`chown www-data:www-data /var/www/html/AVideo/plugin/ && chmod 755 /var/www/html/AVideo/plugin/`

If you need further guidance, you can watch our tutorial video here: https://tutorials.avideo.com/video/110/donwloading-and-installing-a-plugin

## Method 2: Uploading the Unzipped Folder

Unzip the downloaded file and upload the resulting folder to the plugin directory on your AVideo server. Usually, this directory is `/var/www/html/AVideo/plugin/`.

Make sure the uploaded directory name matches the name of the file inside it. For instance, if you're uploading the 'Video Resolution Switcher' plugin, the directory structure should look like this:

    VideoResolutionSwitcher 
       |_ VideoResolutionSwitcher.php
       |_ Other files ...

## Addressing Permission Issues

If you're experiencing issues where nothing changes upon uploading a new plugin version, this might be due to a permission problem. In such cases, it's recommended to delete the plugin folder, then upload it again. For instance, to delete the folder, you can use the following command:

`rm -R /var/www/html/AVideo/plugin/Notifications/`

Then, you can use the AVideo interface to upload the plugin again.

Following these steps should allow you to smoothly download, install, and use your new AVideo plugins.