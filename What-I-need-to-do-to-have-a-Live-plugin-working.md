

1. Get YouPHPTube version 4.1 or greater

For new installations
`git clone https://github.com/DanielnetoDotCom/YouPHPTube.git`
Tutorial video: https://tutorials.youphptube.com/video/how-to-install-youphptube-in-a-fresh-ubuntu-server

If you already have and need to update 
`git pull`
Tutorial Video: https://tutorials.youphptube.com/video/how-to-update-your-youphptube-version

2. Install Live Plugin and Live Chat plugin
Go to menu->plugins and turn on the switch for Live and Live Chat

3. Setup variables on Plugin manager
On the same screen as you turn on the switch click on the edit button of the Live Plugin. 
On the demo site we use this code:
`{"button_title":"LIVE","server":"rtmp://192.80.190.54/live","playerServer":"rtmp://192.80.190.54/live","stats":"http://192.80.190.54:81/stats"}`

4. Install Nginx and Nginx-RTMP, I have follow this tutorial: https://github.com/arut/nginx-rtmp-module/wiki/Getting-started-with-nginx-rtmp

5. Make the chat-server.php run
Open an terminal from your webserver and type this command:
`nohup php /[path-to-YouPHPTube]/plugin/LiveChat/chat-server.php`

6. enable nginx rtmp statistics https://helping-squad.com/nginx-rtmp-setup-rtmp-statistics/ 

TODO (Do not worry about this section now):

Make the json transform in a html form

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
