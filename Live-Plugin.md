We call Live streaming when you send a video over the internet in real-time, without first being recorded and stored. 

Is very common to use Livestream videos for TV broadcasts, video game streams, social media videos, etc.

In this tutorial we will try to describe our Live Plugin.

## Requiriments

As a requirement for this plugin, you need first to configure the NGINX RTMP Server. 

AVideo also supports other RTMP servers, but not integrated as the NGINX RTMP is. and to use third parties RTMP servers you need to use the LiveLinks plugin.

## How to publish

We have many ways to publish in our site, you can use your mobile or any Desktop RTMP publisher software. currently, you cannot publish using the webcam thru the website page.

More details how to publish, [check it here](https://github.com/WWBN/AVideo/wiki/How-to-make-a-live-stream)

## Saving the Livestream

You can also save the livestreams you make and at the end send it to your encoder and show it on your site.

More details how to save a livestream, [check it here](https://github.com/WWBN/AVideo/wiki/Record-Live-Stream)

## Parameters

https://github.com/WWBN/AVideo/wiki/Adaptive-Bitrates-on-Livestream

## Livestream Server Balance

Since Live plugin version 4 you can distribute your live stream in multiple servers


## getRemoteFile (getRecordedFile.php)

This parameter will inform your plugin, in case the recorded file is not found locally, where should it look for it?
In case you need the Livestream and the streamer server in separate hardware, you will need to add a code to get the recorded file remotely. Add a file on your NGINX server and add the following content.

````
<?php

$record_path = "/var/www/tmp/"; //update this URL

if(empty($_REQUEST['file'])){
    die('file not found');
}
$file = preg_replace("/[^0-9a-z_:-]/i", "", $_REQUEST['file']);

$filename = $record_path.$file.".flv";

header('Content-Type: video/x-flv');
echo file_get_contents($filename);
````

