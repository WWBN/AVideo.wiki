

1. Get YouPHPTube version 4.1 or greater
1. Install Live Plugin and Live Chat plugin
1. Install Nginx and Nginx-RTMP, check this out: https://www.vultr.com/docs/setup-nginx-rtmp-on-ubuntu-14-04
1. Make the chat-server.php run
 `php /var/www/YouPHPTube/plugin/LiveChat/chat-server.php`
1. Setup variables on Plugin manager
1. enable nginx rtmp statistics https://helping-squad.com/nginx-rtmp-setup-rtmp-statistics/ 

Modifications on Nginx configuration

    rtmp {
       server {
            listen 1935;
            chunk_size 4096;

            application live {
                    live on;
                    record off;
                    exec ffmpeg -i rtmp://localhost/live/$name -threads 1 -c:v libx264 -profile:v baseline -b:v 350K -s 640x360 -f flv -c:a aac -ac 1 -strict -2 -b:a 56k rtmp://localhost/live360p/$name;

                    on_publish http://demo.youphptube.com/plugin/Live/on_publish.php;
            }
            application live360p {
                    live on;
                    record off;
            }
       }
    }


After so many hour I did with this tutorial...
https://github.com/arut/nginx-rtmp-module/wiki/Getting-started-with-nginx-rtmp