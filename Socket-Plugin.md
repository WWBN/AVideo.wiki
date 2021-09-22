WebSockets enable the server and client to send messages to each other at any time, after a connection is established, without an explicit request by one or the other. This is in contrast to HTTP, which is traditionally associated with the challenge-response principle — where to get data one has to explicitly request it. In more technical terms, WebSockets enable a full-duplex connection between the client and the server. WebSockets allow for a higher amount of efficiency compared to REST because they do not require the HTTP request/response overhead for each message sent and received.

From now on we will avoid Ajax requests and we will use more WebSockets, so some ajax features will be deprecated and we will only support  WebSockets, so is strongly recommend you start using it.

This plugin is based on Ratchet WebSockets for PHP
Ratchet is a loosely coupled PHP library that provides developers with tools to create bidirectional applications in real-time between clients and servers via WebSockets.

Something that I noticed, there are some strange behaviors if your PHP is older than PHP v7.2. Therefore, it is highly recommended that you use PHP 7.2 or later

You may want to use [this tutorial](https://www.liquidweb.com/kb/install-php-7-2-ubuntu-16-04/) to upgrade your PHP

For PHP7.2 make sure you install this 

`sudo apt-get install nano curl apache2 php7.2 libapache2-mod-php7.2 php7.2-mysql php7.2-curl php7.2-gd php7.2-intl  php7.2-xml -y `

Update also the PHP command line

````
sudo update-alternatives --set php /usr/bin/php7.2
sudo update-alternatives --set phar /usr/bin/phar7.2
sudo update-alternatives --set phar.phar /usr/bin/phar.phar7.2
````

## Run the WebSocket server

You can run the Socket server any time with the command, 

`php /var/www/html/AVideo/plugin/YPTSocket/server.php`

But if you close the terminal or interrupt the command your server will stop, so you can use the **nohup** command to avoid interrupt the server process 

Nohup is short for _No Hangups_. It's not a command that you run by itself. Nohup is a supplemental command that tells the Linux system not to stop another command once it has started. That means it'll keep running until it's done, even if the user that started it logs out.

Your command may look like this:

`nohup php /var/www/html/AVideo/plugin/YPTSocket/server.php &`


## Run the WebSocket server on reboot

### Ubuntu 16

Edit the `/etc/rc.local` file. The `/etc/rc.local` file on Ubuntu and Debian systems is used to execute commands at system startup. 

`sudo nano /etc/rc.local`

Add this line on the rc.local file

`nohup php /var/www/html/AVideo/plugin/YPTSocket/server.php &`

### Ubuntu 18 or greater

There is no `/etc/rc.local` file on Ubuntu 18 or greater, so you can use the crontab to start your server on reboot

Edit crontab as root:

`sudo crontab -eu root`

Add this line on crontab

`@reboot sleep 60;nohup php /var/www/html/AVideo/plugin/YPTSocket/server.php &`

_Sleep 60_ is required , you must include a sleep time on reboot to give time to the web server to load first , then launch the Socket script .

## Production server

If you will have over 1k users at the same time you may need to follow this http://socketo.me/docs/deploy#ulimit

Those are the commands that work for me

````
export PKG_CONFIG_PATH=/usr/lib/pkgconfig
sudo apt-get install libevent-dev php-pear php-dev make pkg-config
````

Edit php.ini `nano /etc/php/7.4/apache2/php.ini` and add `extension=event.so`