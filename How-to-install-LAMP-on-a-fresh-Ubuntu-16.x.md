LAMP is short for **L**inux, **A**pache, **M**ySQL, **P**HP. This tutorial shows how you can install an Apache web server on an Ubuntu 16.x server with PHP 7 (mod_php) and MySQL / MariaDB support and how to setup an SSL certificate with Let's encrypt. A LAMP setup is a perfect basis for your YouPHPTube.

Just open a terminal and type the following line:

`sudo apt-get install apache2 mysql-server php7.0 libapache2-mod-php7.0 php7.0-mysql php7.0-curl php7.0-gd php7.0-intl php-pear php-imagick php7.0-mbstring php-gettext mysql-server mysql-client`

Or in aditional you can add a required FFMPEG app what is needed to run YouPHPTube

`sudo apt-get install apache2 mysql-server php7.0 libapache2-mod-php7.0 php7.0-mysql php7.0-curl php7.0-gd php7.0-intl php-pear php-imagick php7.0-mbstring php-gettext mysql-server mysql-client **ffmpeg**`