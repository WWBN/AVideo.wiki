# Troubleshooting Playback Problems

If you encounter issues with video playback, you may see an error message such as `The media playback was aborted` or `The media could not be loaded`. 

## Possible Causes

Playback issues can be caused by several factors, including:
1. Browser-related problems
2. Poor Internet connection
3. Cached data on the system
4. Missing or corrupted uploaded files

# How to Resolve Playback Issues

The first step in resolving playback issues is to check the `src` attribute of your `<source>` tag to ensure that it displays the correct source code of your page where your video is located.

## Sample Code

````
   <div id="main-video" class="embed-responsive embed-responsive-16by9">
      <video  playsinline webkit-playsinline="webkit-playsinline" preload="auto" poster="..." class="embed-responsive-item video-js vjs-default-skin vjs-big-play-centered vjs-16-9" id="mainVideo">
         <source src="https://mydomain.com/videos/video_221105001605_v2e82/res720/index.m3u8?token=..." type="application/x-mpegURL" label="720p HD" res="720">
         <source src="https://mydomain.com/videos/video_221105001605_v2e82/res480/index.m3u8?token=..." type="application/x-mpegURL" label="480p" res="480">
         <source src="https://mydomain.com/videos/video_221105001605_v2e82/index.m3u8?token=..." type="application/x-mpegURL" label="AUTO" res="auto">
      </video>
   </div>
````

## Troubleshooting Videos Without Source Tag

If your video does not have a source tag, it means that the video file does not exist in your videos directory. Double-check your server drive to confirm. 

* If your video is an embed type, check with the place where you embed the video. Please note that we cannot guarantee your embedded video will work.
* If your video is not embedded, it is likely that the video was not copied/transferred correctly. Check the time between the encoder and when the encoder finished and tried to copy it to the streamer.

## Confirm Video Existence

* Check if the video is HTTP or HTTPS. If your site is HTTPS, the video must also be HTTPS, otherwise, the video will not work.
* If you did not use the encoder, it is possible that your video does not have a codec compatible with your browser. We highly recommend using the encoder. 
* Copy the URL of the video and paste it directly into your browser to detect more errors.
* Check the network tab of your [JS console](https://github.com/WWBN/AVideo/wiki/Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors).

## Check Errors on the Streamer and Encoder Log Files

To find errors related to streamer and encoder log files, use this guide: https://github.com/WWBN/AVideo/wiki/How-to-find-errors-on-AVideo-Platform

# How to Report the Issue

If the issue persists, open an issue on GitHub and provide all the relevant information and screenshots from the tests conducted above.
