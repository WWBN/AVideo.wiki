Not being able to watch your videos online can be frustrating. There can be a number of simple as well as complex reasons for this issue, such as,

1. Browser issues
1. Poor Internet connection
1. Cached data in the system
1. Uploaded file missing or corrupted

On those type of errors, only the **Uploaded file missing or corrupted** is related to your AVideo platform. to try to resolve it follow this check list.

## Inspect the HTML code 

Open the page source code in the browser and look for the <video> <source> tag, then you may find something like this

                <video playsinline webkit-playsinline="webkit-playsinline" preload="auto"  poster="https://demo.avideo.com/videos/_YPTuniqid_5d3a5f9a3417a0.99305723.jpg?1588439591" controls class="embed-responsive-item video-js vjs-default-skin vjs-16-9 vjs-big-play-centered" id="mainVideo">
                        <source src="https://demo.avideo.com/videos/_YPTuniqid_5d3a5f9a3417a0.99305723_Low.mp4" type="video/mp4" label="Low" res="360">
                </video>

Where the `https://demo.avideo.com/videos/_YPTuniqid_5d3a5f9a3417a0.99305723_Low.mp4` is our video URL
try to open the video URL directly in the browser and check for errors.

## Verify if the file exists

List your files inside the videos directory and look for the _YPTuniqid_5d3a5f9a3417a0.99305723_Low.mp4 file. For example, you should use this code

`ls -lah /var/www/html/YouPHPTube/videos/_YPTuniqid_5d3a5f9a3417a0.99305723_Low.mp4`

check the filesize and permissions.

## Check errors on the Streamer and Encoder log files

Use this guide to help you find errors https://github.com/WWBN/AVideo/wiki/How-to-find-errors-on-AVideo-Platform

# Open an issue on GitHub

Open an issue and provide all the information and screenshots of the above tests.