# Install Nginx and Nginx-RTMP. Understanding the limitations and possible options

Source Information : 
* https://github.com/arut/nginx-rtmp-module/wiki/Getting-started-with-nginx-rtmp
* https://github.com/arut/nginx-rtmp-module/wiki/Directives

**Additional Information:** _I'll be installing it on Ubuntu 18.04_

### 1. You need to have AVideo installed : 
For new installations : 

Ubuntu 16.04: https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-16.x-For-AVideo-Platform-version-4.x-or-newer

Ubuntu 18.04: https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-18.x-for-AVideo-Platform-version-4.x-or-newer

Ubuntu 20.04: https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-20.x-for-AVideo-Platform-version-11.x-or-newer

#### Making it clear

* Install the Apache webserver for the streamer and encoder
* Install Nginx webserver/live server
* Both web servers Apache/Nginx can coexist on the same server (Virtual or dedicated) just make sure they have different ports, we recommend you to follow the [default ports](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-Hardware-Requirements#what-ports-do-i-need-to-open).


### 2. Install Nginx and Nginx-RTMP

`sudo apt-get install -y build-essential libpcre3 libpcre3-dev zlib1g zlib1g-dev libssl-dev php7.2-xml`

`sudo mkdir ~/build && cd ~/build && sudo git clone git://github.com/arut/nginx-rtmp-module.git`

`sudo wget http://nginx.org/download/nginx-1.16.1.tar.gz && sudo tar xzf nginx-1.16.1.tar.gz`

`cd nginx-1.16.1 && sudo ./configure --with-http_ssl_module --with-http_stub_status_module --with-http_auth_request_module --add-module=../nginx-rtmp-module `

`sudo make && sudo make install`

`sudo mkdir /usr/local/nginx/ssl/ && sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /usr/local/nginx/ssl/nginx.key -out /usr/local/nginx/ssl/nginx.crt`

`sudo /etc/init.d/apache2 restart && sudo mkdir /HLS && sudo mkdir /HLS/live`


**Additional Notes:** 

_For Ubuntu 18.04 you need the php7.2-xml , Ubuntu 16.04 php7.0-xml_

_For Ubuntu 18.04 I recommend using version 1.16.1 at the least. Older versions may result in errors during the installation_

_The packages_ `zlib1g zlib1g-dev` _are installed to avoid error_ `the HTTP gzip module requires the zlib library.`

### 3. Enable Nginx RTMP statistics and set up RTMP support

`cd /usr/local/nginx/html && sudo wget https://raw.githubusercontent.com/WWBN/AVideo/master/plugin/Live/install/stat.xsl`

`sudo mv /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.old`

`cd /usr/local/nginx/conf/ && sudo wget https://raw.githubusercontent.com/WWBN/AVideo/master/plugin/Live/install/nginx.conf`

_Open the config file, and replace_ `[AVideoURL]` _with your domain name or IP_

`sudo nano /usr/local/nginx/conf/nginx.conf`

_**The result should look something like this:**_ 

![image](https://user-images.githubusercontent.com/52116577/83956025-0dccac00-a862-11ea-8119-d93e8f8b9819.png)

**IMPORTANT NOTE:** _NGINX does not recognize HTTPS URLs, even if your site does support SSL, you will have to use the HTTP URL. On point 10 of this guide, you will find how to configure the SLL_.

### 4. Install Live Plugin and Live Chat plugin

_Access to your AVideo website, log in with your admin account. Browse to Plugins, and install the tables for the plugins_ **Live (Live)** _and_ **LiveChat (LiveChat)**, _then enable them_.

![image](https://user-images.githubusercontent.com/52116577/83956196-0a3a2480-a864-11ea-92f8-b4db1cad0d25.png)

**Note:** 
_The Live Chat plugin is deprecated and will be removed next version. In case you're reading this in the future, this feature could be missing. We strongly recommend upgrading to_  **Chat2 (Chat2)**. _You can find it here_: https://youphp.tube/plugins/

### 5. Setup variables on Plugin manager. Understanding the listed option : 

![image](https://user-images.githubusercontent.com/52116577/83956255-9ba99680-a864-11ea-9e38-9a0ec004c22b.png)

**button_title:** _The text that gonna be displayed on the live's button ._

**server:** _The RTMP root url_

**playerServer:** _Where is the server gonna be listening_

**stats:** _Url where to check/monitor/display the streams stats_

**Enable/Disable RVD:** _Feature to playback streams_. _This feature requires_ `hls_playlist_length` . _More information at the Extra Settings ( NGINX.CONF ) section ( at the bottom )_

**disableGifThumbs** _If enabled the AVideo script will automatically generate GifThumbs from streams_.

**useAadaptiveMode** _To use this feature you will need the HLS plugin_ https://youphp.tube/marketplace/, _and configure live transcoding; We have a guide here_ : https://github.com/WWBN/AVideo/wiki/Adaptive-Bitrates-on-Livestream

**experimentalWebcam** _Experimental feature for webcam_

**doNotShowLiveOnVideosList** _If enabled, live streams will not be displayed on the welcome page ._

**doNotProcessNotifications** _In case you have the Notification plugin but you don't wanna send a notification, you may want to select this option. Default disabled ._

**hls_path:** _The path we have set earlier on the_ `nginx.conf` _for the hls fragments. Default_ `/HLS/live`



### 6. Make the chat-server.php run

_Execute the command line ( on the server's terminal ) that you have on your plugin section. This will initialize the connection of your chat plugin ._

![image](https://user-images.githubusercontent.com/52116577/83956635-e200f480-a868-11ea-8d8b-307c501741b5.png)

`nohup php /var/www/YouPHPTube/plugin/LiveChat/chat-server.php &`

_Then press_ Ctrl+C 

### 7. Start Nginx

`sudo /usr/local/nginx/sbin/nginx`

**Note:** _If you're getting this type of ''errors'' when you start Nginx, that means your Nginx is already running. Is not an error or issue._

![image](https://user-images.githubusercontent.com/52116577/83956730-c77b4b00-a869-11ea-9388-a8ec1d3bb297.png)

_To stop nginx_ : `sudo /usr/local/nginx/sbin/nginx -s stop`

_To restart nginx_ : `sudo /usr/local/nginx/sbin/nginx -s stop && sudo /usr/local/nginx/sbin/nginx`

### 8. Test RTMP module on http://[your address]:[8080]/stats

_Check if the server is running. We can check that by accessing the stat page we indicated on our plugin. Default:_ `http://YourIP:8080/stat`

### 9. in case you use an HTTPS connection you may need to Enable secure WebSocket

`sudo nano /etc/apache2/mods-available/proxy.conf`

_Add_ : `ProxyPass /wss/ ws://127.0.0.1:8888/`

_Make the file looks like this_ :

![image](https://user-images.githubusercontent.com/52116577/83956841-bf6fdb00-a86a-11ea-81ac-66ec4142f8c5.png)

_Enable the module and restart apache_

`sudo a2enmod proxy_wstunnel`

`/etc/init.d/apache2 restart`

### 10. Configure SSL certificate for the Nginx config

_I'm assuming that you already have a signed certificate. Now you need to include it on the_ `nginx.conf`

`sudo nano /usr/local/nginx/conf/nginx.conf`

_Find the HTTP section. You will need to indicate the SSL port that you wanna use. Avoid using 443, since it's already used by Apache. In this case, we will use port 444 ._

_Lines to be added_ : 

`listen 444 SSL;`

`ssl_certificate /etc/letsencrypt/live/demo.avideo.com/fullchain.pem;`

`ssl_certificate_key /etc/letsencrypt/live/demo.avideo.com/privkey.pem;`

`server_name demo.avideo.com;`

_Replace demo.avideo.com with your path to the certificate or your domain name. The result should look like this_ : 

![image](https://user-images.githubusercontent.com/52116577/83957049-d0215080-a86c-11ea-9ceb-e8f64bb1c01d.png)

### 11. Extra Settings ( NGINX.CONF )

_these settings are not required, but I'll share them with you and explain some of the features ._

![image](https://user-images.githubusercontent.com/52116577/83957160-4d999080-a86e-11ea-8f6b-7c42a0e5b535.png)

_I'll not explain everything. If you need to understand some parameters, remove them or change them take a look at the source information_ : https://github.com/arut/nginx-rtmp-module/wiki/Directives

_Important things that you may wanna consider are the latency ( stream delay ). You may wanna consider adding:_

`hls_fragment 2s;` _( make sure your keyframe is double the video's framerate video )_

`max_streams 32;` _The maximum streams you wanna allow_ 

`hls_nested on;` _This is important if you wanna enable DVR. Will create a sub-directory for each streamer_.

`hls_playlist_length 120m;` _This feature is for DVR . How many minutes do you want NGINX to save for playback. All the fragments will be saved under the ID streamer_.

`hls_cleanup on;` Clear the HLS fragment at the restart of the Nginx server. NGINX will handle it.

_Those are the most important feature to consider. After changing the config , don't forget to restart nginx_ . `sudo /usr/local/nginx/sbin/nginx -s stop && sudo /usr/local/nginx/sbin/nginx`
