That is a plugin to replace the regular LiveChat

The main purpose of the Chat2 plugin is to connect Channel owners and subscribers, but also we allow users to chat with each other.

This plugin allows you to display chats windows on Channels, LiveStreams, Main Video Player page, and Embed Videos. You can enable and disable any of these options to display the chat.

We also display these Chats on the mobile APP (TODO)

## Wallet Donation Buttons on Chat

To be able to use the wallet donation on the chat first enable it on the [CustomizeUser Plugin](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage#donation-from-wallet)


## Stand Alone Chat Server (Deprecated)

### We recommend you to run the Chat2 + [Sockets](https://github.com/WWBN/AVideo/wiki/Socket-Plugin) for a better performance

Due to the high demand for hardware caused by chat, when it starts to be very consumed by users, we decided to allow this to be separated from the main server, we will call this Chat Stand Alone (CSA).

CSA will always authenticate on the streamer, that is, only active users on the Streamer will be able to log in. However the rest of the processes will take place on the Chat server, thus leaving the platform-independent of your main video server, so your streamer will not be affected, even if the chat reaches peak usage. So each channel can have a separate chat server.

Despite being tested only on Ubuntu, we believe that Chat can work on any operating system with PHP + MySQL

Check this video how you can install: https://tutorials.avideo.com/video/81/chat-external-server-installation

Below are the instructions needed to make your chat work on other servers.

1. Chat2 must be enabled 
1. [API](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-API) must be enabled
1. Copy all files from the Chat2 plugin to a new server. Feel free to use any transfer tool, for example, you can use [Filezilla](https://wiki.filezilla-project.org/Using) or [Winscp](https://winscp.net/eng/docs/guides)
1. Create a database for the Chat2. `sudo mysql -u username -p -e "CREATE DATABASE database_name;"`
1. Run the install.sql file on this database
1. Edit the file **/path/to/Chat2/standAlone/config.php** with the following code

```
<?php 
$mysqlHost = '[localhost]';
$mysqlUser = '[username]';
$mysqlPass = '[password]';
$mysqlDatabase = '[database_name]';
$global['systemRootPath'] = '[Edit with your server path, I.E. /var/www/html/Chat2/]';
$global['serverName'] = '[Edit with your server name, can be any string]';
$global['webSiteRootURLStandAlone'] = '[Edit with your chat server URL, I.E. https://chat.mysite.com/]';
$global['webSiteRootURL'] = '[streamerSiteURL]';
$APISecret="[get it in your API Plugin]";
```

### Install mod_headers

Make sure you install the header module on apache to avoid CORS errors

```
a2enmod headers
apache2 -k graceful
```
### Install.sql File

The install SQL file is located inside the Chat2 plugin folder, in the install folder

![image](https://user-images.githubusercontent.com/18009293/89679759-1ecc8480-d8c8-11ea-804b-bbcd03997519.png)
