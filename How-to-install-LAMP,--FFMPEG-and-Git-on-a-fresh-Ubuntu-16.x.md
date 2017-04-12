**LAMP** is short for **L**inux, **A**pache, **M**ySQL, **P**HP. This tutorial shows how you can install an Apache web server on an Ubuntu 16.x server with PHP 7 (mod_php) and MySQL / MariaDB support and how to setup an SSL certificate with Let's encrypt. A LAMP setup is a perfect basis for your YouPHPTube.

**FFmpeg** is a free software project that produces libraries and programs for handling multimedia data. FFmpeg includes libavcodec, an audio/video codec library used by several other projects, libavformat (Lavf), an audio/video container mux and demux library, and the ffmpeg command line program for transcoding multimedia files.

Also we will install Git to make easier for you get this repository.

To install LAMP and FFMPEG just open a terminal and type the following line:

`sudo apt-get install apache2 mysql-server php7.0 libapache2-mod-php7.0 php7.0-mysql php7.0-curl php7.0-gd php7.0-intl mysql-server mysql-client ffmpeg git`

after all installations are complete

`cd /var/www/html && git clone https://github.com/DanielnetoDotCom/YouPHPTube.git`