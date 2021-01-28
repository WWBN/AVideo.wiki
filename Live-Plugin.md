We call Live streaming when you send a video over the internet in real-time, without first being recorded and stored. 

Is very common to use Livestream videos for TV broadcasts, video game streams, social media videos, etc.

In this tutorial we will try to describe our Live Plugin.

## Requiriments

As a requirement for this plugin, you need first to configure the NGINX RTMP Server, [check this tutorial](https://github.com/WWBN/AVideo/wiki/Set-up-my-own-Stream-Server) if you do not have it yet. 

AVideo also supports other RTMP servers, but not integrated as the NGINX RTMP is. and to use third parties RTMP servers you need to use the LiveLinks plugin.

## How to publish

We have many ways to publish in our site, you can use your mobile or any Desktop RTMP publisher software. currently, you cannot publish using the webcam thru the website page.

More details how to publish, [check it here](https://github.com/WWBN/AVideo/wiki/How-to-make-a-live-stream)

## Saving the Livestream

You can also save the livestreams you make and at the end send it to your encoder and show it on your site.

More details how to save a livestream, [check it here](https://github.com/WWBN/AVideo/wiki/Record-Live-Stream)

## Parameters

* server = add here the URL for your NGINX Publisher
* playerServer = that is the URL your HTML5 Player will use to play your HLS Videos
* stats = We will use this URL to determine if your live is online or not
* disableDVR = Enable or disable the DVR Feature, you can control the DVR length in your nginx.conf on the parameter hls_playlist_length
* disableGifThumbs = This option will disable the Animated Gif render, it will save some hardware capacity from your encoder and may speedup your page
* useAadaptiveMode = This is really useful when you have a good CPU but you are having bandwidth limitations, [read this](https://github.com/WWBN/AVideo/wiki/Adaptive-Bitrates-on-Livestream) for more information
* protectLive = With this your encryption key will be protected, and only your site player will be able to play your videos, download tools will not be able to download your video. if you want to share your live externally you can use the embed and you will still be protected. but if you want to use the m3u8 file you must disable this
* experimentalWebcam = Deprecated, will be removed. not recommend to enable it.
* doNotShowLiveOnVideosList = We will not show the live thumbs on the main Gallery page
* doNotShowGoLiveButton = Hide the red top button
* doNotProcessNotifications = Not used yet
* useLiveServers = This will enable or disable the remote RTMP servers
* hls_path = Used only when we stop a Live, we use this path to delete the files;
* requestStatsTimout = if a remote server does not respond we stop waiting
* cacheStatsTimout = we will cache the result, this will save some resources
* requestStatsInterval = how many seconds until request the stats again

## Livestream Server Balance

Since Live plugin **version 4** you can distribute your live stream in multiple servers, so you can configure your RTMP server in another machine and configure it in the Live Servers menu.

![image](https://user-images.githubusercontent.com/18009293/86470657-3d13f300-bd12-11ea-9a86-92050a5d649b.png)

### How Many Livestream Can I Make?

* You can have unlimited and simultaneous live streams.
* You can have unlimited users connected to each live stream.

The only limitation is your hardware, but we can not tell you what hardware is needed to handle a specific amount of users. It depends on your **bandwidth** and **the quality of the video** you are transmitting.

But If you plan on using this site for a live broadcast with a large audience, I recommend that you have a **dedicated server**. Usually, VPSs suspend you because live streams drain a lot of cloud resources.

#### More Simultaneous Lives (Non Adaptive)

If you want more simultaneous live streams, you may use the NGINX configuration without the adaptive mode. that will saves you CPU (but will consume more bandwidth for each connected user). By default, we use NGINX to stream your live stream without resizing it, so if you broadcast in 1080p, your users will receive 1080p live, so the consumed bandwidth will depend on the source of the transmitted video.

#### More Simultaneous Connected Users (Adaptive Mode)

If you want more users connected at the same time, you may use the NGINX configuration with the adaptive mode (requires [this configuration](https://github.com/WWBN/AVideo/wiki/Adaptive-Bitrates-on-Livestream)). that will consume more of your CPU and disk IO. it will convert your live videos in up to 3 different resolutions (It increase the live latency). The player and will analyze your client connection quality and provide the best video quality as possible. So if your live get to too many users, it will automatically reduce the quality of the stream, but will still provide a fluid video. 

## Record a video on a remote server

### getRemoteFile [(getRecordedFile.php)](https://github.com/WWBN/AVideo/blob/master/plugin/Live/standAloneFiles/getRecordedFile.php)

On the Live Servers, menu make sure you use the correct path for the getRemoteFile 
This parameter will inform your plugin, in case the recorded file is not found locally, where should it look for it

### Nginx Only Installation

**Ubuntu 18**

`sudo apt-get update -y && sudo apt-get upgrade -y  && sudo apt-get install build-essential libssl-dev php-fpm php-cli libpcre3 libpcre3-dev python-certbot-nginx ffmpeg -y && sudo apt-get install --reinstall zlibc zlib1g zlib1g-dev && sudo mkdir ~/build && cd ~/build && sudo git clone https://github.com/arut/nginx-rtmp-module.git && sudo wget http://nginx.org/download/nginx-1.13.8.tar.gz && sudo tar xzf nginx-1.13.8.tar.gz && cd nginx-1.13.8 && sudo ./configure --with-http_ssl_module --with-http_stub_status_module --add-module=../nginx-rtmp-module && sudo make && sudo make install && cd /usr/local/nginx/html && sudo wget https://www.youphptube.com/docs/stat.xsl  --no-check-certificate && sudo mv /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.old && cd /usr/local/nginx/conf/ && sudo wget https://www.youphptube.com/docs/nginx.conf  --no-check-certificate && sudo mkdir /HLS && sudo mkdir /HLS/live && sudo mkdir /HLS/low  && sudo mkdir /var/www/tmp/ && chmod 777 /var/www/tmp && wget https://raw.githubusercontent.com/WWBN/AVideo/master/plugin/Live/standAloneFiles/getRecordedFile.php -O /usr/local/nginx/html/getRecordedFile.php `

Also add this in your nginx.conf


                    location ~ \.php$ {
                           include /etc/nginx/snippets/fastcgi-php.conf;
                           fastcgi_pass unix:/var/run/php/php7.2-fpm.sock;
                    }


Your file will be something like this 
     ....

                server {
                    listen 8080;
                    server_name localhost;
                    location /live {
                            add_header 'Cache-Control' 'no-cache';
                            add_header 'Access-Control-Allow-Origin' '*' always;
                            add_header 'Access-Control-Expose-Headers' 'Content-Length';

                            if ($request_method = 'OPTIONS') {
                                    add_header 'Access-Control-Allow-Origin' '*';
                                    add_header 'Access-Control-Max-Age' 1728000;
                                    add_header 'Content-Type' 'text/plain charset=UTF-8';
                                    add_header 'Content-Length' 0;
                                    return 204;
                            }
                            types {
                                    application/vnd.apple.mpegurl m3u8;
                            }
                            alias /HLS/live;
                    }
                    location /stat {
                            rtmp_stat all;
                            rtmp_stat_stylesheet stat.xsl;
                    }
                    location /stat.xsl {
                            root html;
                    }
                    location /control {
                            rtmp_control all;
                    }
                    #allows us to host some webpages which can show our videos: "http://my-ip/my-page.html"     
                    location / {
                            root   html;
                            index  index.html index.htm;
                    }   

                    location ~ \.php$ {
                           include /etc/nginx/snippets/fastcgi-php.conf;
                           fastcgi_pass unix:/var/run/php/php7.2-fpm.sock;
                    }

            }
     ....

# Restream

It is a service, that allows users to simultaneously stream video content to multiple platforms and social networks, including Facebook, YouTube, Twitch, Mixer, and LinkedIn.

All will happen in the [restreamer.json.php](https://github.com/WWBN/AVideo/blob/master/plugin/Live/restreamer.json.php) file. You can find this file inside your Live Plugin.

For security reasons, this file will need to check the provided token on your site. then it will proceed with the restream, but you still can use this restream file in separate Live servers as a standalone file.