# Configure NGINX-RTMP to Stream Multiple AVideo Platforms 

_I'm suposing that you already have an AVideo Platform Running , also that you have installed and configured a working NGINX-RTMP server . If not , follow the guides bellow_ :

https://github.com/WWBN/AVideo/wiki/Set-up-my-own-Stream-Server

https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-18.x-for-AVideo-Platform-version-4.x-or-newer

### 1. Understanding the NGINX-RTMP applications : 

_Rtmp-nginx does server with application . In our preconfigured configuration we have already used application named_ `application live` _and_ `application adaptive` . _So what we need are to create new application that nginx can handle , but we need to name them differently from other applications ; Example_ : `application livedemo` _( pick what every name application you'd like )_

### 2. Configuring our NGINX CONFIG FILE

_What we need to do is make a copy of the default configuration that we had on `application live` , changing only name of the application :_

`sudo nano /usr/local/nginx/conf/nginx.conf`

_The livedemo it's a copy of the live application . Should look something like this :_

![image](https://user-images.githubusercontent.com/52116577/83975107-a878c980-a8fa-11ea-8649-b451039a2bb0.png)


**Notes:**

_You have to change the hls_path and indicate it on your configuration . Create a new directory for the new hls_path application . Example:_ `HLS/livedemo` ; `mkdir /HLS/livedemo`

_You need to change the root path of the rtmp if you're using_ `hls_base_url`

_On the second application I'm using subdomain demo2 as my second AVideo platform , so you need to indicate where the call is gonna be made ._

_You need to restart NGINX_ `/usr/local/nginx/sbin/nginx -s stop && /usr/local/nginx/sbin/nginx`

### 3. Configure the Plugin Live

_Now that we have configured the config file , we need to let the plugin know that the application name has changed ! To do that , we need to open our Live Plugin , and indicate the new application name ( only on the new site/sites ) . The default is live ._

_Make it look like this :_

![image](https://user-images.githubusercontent.com/52116577/83975165-060d1600-a8fb-11ea-9d01-d909253de6c9.png)

Now you should be ready to go ! 💯 


### 4. For demo purposes : 

_I've created 10 different application , by names_ `live`,`live1`,`live2`,`live3`, ... `live9` _and this is how they look like on the rtmp stats :_

![image](https://user-images.githubusercontent.com/52116577/83975330-00fc9680-a8fc-11ea-8257-6e533d234e31.png)

This is powerful tool . With 10 application less then 300MB of RAM . You will be limited only by the bandwidth .

One NGINX-RTMP Server for Multiple AVideo platforms .