There is a video to help you to configure it: https://tutorials.youphptube.com/video/10-min-youphptube-stream-server-installation
This video does not include HLS support what is included in this tutorial

# Installation Support:

If for any reason you need help to set up the AVideo APP or the server, feel free to hire us for help, Check some options of support here https://youphp.tube/services

For direct support (email or zoom meeting with a screen share) you can hire me per hour. Just email me at developer@youphptube.com and we can schedule a time.

We also offer free support on GitHub, you just need to open an issue on GitHub and post any bug or usage question there. We will be happy to help you there and share this knowledge with others https://github.com/WWBN/AVideo/issues

If you are not sure how to open an issue check this tutorial https://help.github.com/en/github/managing-your-work-on-github/creating-an-issue

## 1. Make sure you have Avideo version 4.1 or greater installed

For new installations

`git clone https://github.com/WWBN/AVideo.git`

Check this https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-18.x-for-AVideo-Platform-version-4.x-or-newer

Tutorial video: https://tutorials.avideo.com/video/how-to-install-youphptube-in-a-fresh-ubuntu-server

Or if you already have AVideo installed, you just need to update: 

`git pull`

Tutorial Video: https://tutorials.avideo.com/video/how-to-update-your-youphptube-version

If you still not sure how to update check this https://github.com/WWBN/AVideo/wiki/How-to-Update-your-AVideo-Platform

## 2. Install Nginx and Nginx-RTMP

I have followed this tutorial: https://github.com/arut/nginx-rtmp-module/wiki/Getting-started-with-nginx-rtmp and this one https://www.vultr.com/docs/setup-nginx-on-ubuntu-to-stream-live-hls-video
But if you do not want to read all of it, here is an Nginx RTMP tutorial command compilation also I have added the needed PHP extension _php7.0-xml_:

### Ubuntu 16

`sudo apt-get install build-essential libpcre3 libpcre3-dev libssl-dev php7.0-xml && sudo mkdir ~/build && cd ~/build && sudo git clone git://github.com/arut/nginx-rtmp-module.git && sudo wget http://nginx.org/download/nginx-1.12.0.tar.gz && sudo tar xzf nginx-1.12.0.tar.gz && cd nginx-1.12.0 && sudo ./configure --with-http_ssl_module  --with-http_stub_status_module --add-module=../nginx-rtmp-module && sudo make && sudo make install && sudo mkdir /usr/local/nginx/ssl/ && sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /usr/local/nginx/ssl/nginx.key -out /usr/local/nginx/ssl/nginx.crt && sudo /etc/init.d/apache2 restart && sudo mkdir /HLS && sudo mkdir /HLS/live && cd /usr/local/nginx/html && sudo wget https://www.youphptube.com/docs/stat.xsl`

### Ubuntu 18

`sudo apt-get install build-essential libssl-dev && sudo apt-get install libpcre3 libpcre3-dev && sudo apt-get install --reinstall zlibc zlib1g zlib1g-dev && sudo mkdir ~/build && cd ~/build && sudo git clone https://github.com/arut/nginx-rtmp-module.git && sudo wget http://nginx.org/download/nginx-1.13.8.tar.gz && sudo tar xzf nginx-1.13.8.tar.gz && cd nginx-1.13.8 && sudo ./configure --with-http_ssl_module --with-http_stub_status_module --add-module=../nginx-rtmp-module && sudo make && sudo make install && cd /usr/local/nginx/html && sudo wget https://www.youphptube.com/docs/stat.xsl`

## 3. Enable Nginx RTMP statistics and set up RTMP support

**Just use the command below and go to step 4**

`sudo cp ~/build/nginx-rtmp-module/stat.xsl /usr/local/nginx/html && sudo mv /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.old && cd /usr/local/nginx/conf/ && sudo wget https://raw.githubusercontent.com/DanielnetoDotCom/YouPHPTube/master/plugin/Live/install/nginx.conf`

Open the config file 

`sudo nano /usr/local/nginx/conf/nginx.conf`

and edit the lines:

`on_publish http://[YouPHPTubeURL]/plugin/Live/on_publish.php;`

`on_play http://[YouPHPTubeURL]/plugin/Live/on_play.php;`

`on_record_done http://[YouPHPTubeURL]/plugin/Live/on_record_done.php;`    

replacing the [YouPHPTubeURL] with your YouPHPTube address

**If you finish the above commands just go to step 4 now**. Or, if you not, just follow this tutorial: https://helping-squad.com/nginx-rtmp-setup-rtmp-statistics/.

Do not use the stat.xsl file that comes with the nginx-rtmp-module sources, to nginx\html.
this has some security issues described here

use [this one](https://youphptube.com/docs/stat.xsl), that has that issue fixed 

`cd /usr/local/nginx/html && sudo wget https://youphptube.com/docs/stat.xsl`

Then edit again the config file: `sudo nano /usr/local/nginx/conf/nginx.conf` add te sections **rtmp stat** and **rtmp control** on your file, after this your server section should looks like [this](https://github.com/DanielnetoDotCom/YouPHPTube/blob/master/plugin/Live/install/nginx.conf).

To set up RTMP support you need to add `rtmp{}` section to `nginx.conf` (can be found in PREFIX/conf/nginx.conf). Stock `nginx.conf` contains only `http{}` section. 

`sudo nano /usr/local/nginx/conf/nginx.conf`

append the following code at the end of the file

    rtmp {
        server {
             listen 1935;
             chunk_size 4096;

             application live {
                     live on;
                     record off;                    
                     on_publish http://[Your.YouPHPTube.url]/plugin/Live/on_publish.php;
             }
        }
     }

> I also change the default listen HTTP port, 80 to 8080 because, in my case, Nginx is on the same server as Apache. 

## 4. The LiveChat plugin is deprecated 

This plugin will be removed soon, use the [Chat2 plugin](https://github.com/WWBN/AVideo/wiki/Chat2-Plugin) now.

## 5. Enable the Live Plugin

Go to menu->plugins and turn on the switch for **Live**, make sure you also install the tables.

## 6. Setup variables on the Plugin manager

On the same screen as you turn on the switch click on the edit button of the Live Plugin. 
On the demo site we use this code:

`{"button_title":"LIVE","server":"rtmp://[nigix-server]/live","playerServer":"https://[nigix-server]:444/live","stats":"http://[nigix-server]:8080/stats"}`

Click on the install database button

What those variables mean:

**server** = Where your stream will be submitted, usually it is used in the publisher software

**playerServer** = can be different or the same as **server** variable. It is in case you need to encode the incoming stream and send a different stream to the players

**stats** = it is the stats of Nginx-RTMP, this tutorial helps: https://helping-squad.com/nginx-rtmp-setup-rtmp-statistics/

## 7. Start Nginx

`sudo /usr/local/nginx/sbin/nginx`

## 8. Test RTMP module on http://[your address]:[8080]/stats
> port is optional, in my case Nginx is on the same server as apache.

