> HTTP Live Streaming (also known as HLS) is an HTTP-based adaptive bitrate streaming communications protocol implemented by Apple Inc. as part of its QuickTime, Safari, OS X, and iOS software. Client implementations are also available in Microsoft Edge, Firefox and some versions of Google Chrome. Support is widespread in streaming media servers.

Got it from https://en.wikipedia.org/wiki/HTTP_Live_Streaming

* This plugin will unlock the HLS option on the encoder.
* The resolution switch plugin is useless, this format will automatically switch resolution based on your current connection/bandwidth.
* The files are encrypted
* This format is a lot harder to download (not impossible but a lot harder), so you will not be able to use the download button anymore.
* You will not be able to use this format with AWS_S3 plugin or BlackBlaze_B2 plugin or FTP_Storage, but the good news is, you can use the plugin [YPTStorage](https://github.com/YouPHPTube/YouPHPTube-Storage) or our [CDN Storage](https://github.com/WWBN/AVideo/wiki/CDN-Storage) so save your files and expand your drives

# Benefits

## Download Protection

It will protect your encryption key from being used by external downloaders. with this enable we expect to block any downloader tool to download your video.

Even your encoder will not be able to download your video to extract the Thumbnails. To fix it you MUST whitelist the encoder IP in the plugin's parameters. Check an issue sample here https://github.com/WWBN/AVideo/issues/3023

## Adaptive Bitrate

Your player will measure the internet speed available to each viewer of a given video, then, the video quality they are being served is adjusted dynamically. your video will dynamically provide you with the best possible video quality while minimizing buffering and lagging and the quality will scale up as long as your internet is fast enough to handle the load

With the automatic HLS encoding activated, we will automatically convert the video to the following resolutions.

* 2160p
* 1440p
* 1080p
* 720p
* 480p
* 360p
* 240p

But, to make sure we will not waste disk space and bandwidth we will examine the file source, before encoding, and we will not upconvert the video.

for example, if you upload a 720p video, we will only convert it into 720p, 480p, 360p, and 240p so it will guarantee the best experience for your users. even a slower connection will be able to play a 240p video and also we will not waste your resources.