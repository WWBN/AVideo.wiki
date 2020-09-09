Restream is the capability to allow you and your users to simultaneously stream their video content to multiple platforms and social networks, including Facebook, YouTube, Twitch, Mixer, LinkedIn, and also another AVideo platform.

Basically what you need is:

1. The [Live Plugin](https://github.com/WWBN/AVideo/wiki/Live-Plugin) properly working
2. To copy/edit/configure the [restreamer.json.php](https://github.com/WWBN/AVideo/blob/master/plugin/Live/standAloneFiles/restreamer.json.php) file
3. Configure your plugin parameters or [Live Server](https://github.com/WWBN/AVideo/wiki/Live-Plugin#livestream-server-balance) Parameters

If the user has permission to Stream content he will be able to see this page, where he can input the restream information provided from the social media sites

![image](https://user-images.githubusercontent.com/18009293/92393101-b60a3f00-f0f5-11ea-85c0-0df0aee3e725.png)


## Restream to rtmps

Some times you may find a restream credential with rtmps protocol, like [Facebook](https://developers.facebook.com/blog/post/2019/04/16/live-video-uploads-rtmps/) for example.

Unfortunately by default FFMPEG does not install the openssl module, so the restream will fail unless you recompile it.


### Compile FFMPEG with OpenSSL support

#### Install all the dependencies:

`apt-get -y install build-essential autoconf automake cmake libtool git checkinstall nasm yasm libass-dev libfreetype6-dev libsdl2-dev libtool libva-dev libvdpau-dev libvorbis-dev libxcb1-dev libxcb-shm0-dev libxcb-xfixes0-dev pkg-config texinfo wget zlib1g-dev libchromaprint-dev frei0r-plugins-dev ladspa-sdk libcaca-dev libcdio-paranoia-dev libcodec2-dev libfontconfig1-dev libfreetype6-dev libfribidi-dev libgme-dev libgsm1-dev libjack-dev libmodplug-dev libmp3lame-dev libopencore-amrnb-dev libopencore-amrwb-dev libopenjp2-7-dev libopenmpt-dev libopus-dev libpulse-dev librsvg2-dev librubberband-dev librtmp-dev libshine-dev libsmbclient-dev libsnappy-dev libsoxr-dev libspeex-dev libssh-dev libtesseract-dev libtheora-dev libtwolame-dev libv4l-dev libvo-amrwbenc-dev libvpx-dev libwavpack-dev libwebp-dev libx264-dev libx265-dev libxvidcore-dev libxml2-dev libzmq3-dev libzvbi-dev liblilv-dev libmysofa-dev libopenal-dev opencl-dev gnutls-dev libfdk-aac-dev libwebp-dev`

#### Clone FFMPEG:

`git clone https://git.ffmpeg.org/ffmpeg.git ffmpeg && cd ffmpeg`

#### Compile it:

````
./configure  --enable-libwebp  --disable-shared --enable-static --enable-pthreads --enable-gpl --enable-nonfree --enable-libass --enable-libfdk-aac --enable-libfreetype --enable-libmp3lame --enable-libopus --enable-libvorbis --enable-libvpx --enable-libx264 --enable-filters --enable-openssl --enable-runtime-cpudetect --extra-version=patrickz
make
make install
````

## Setup the restreamer.json.php

You can copy this file in any server with FFMPEG, preferable if you copy in on the same server that you are running the live stream and you have compiled FFMPEG on it

1. Make sure the server you used to host the restreamer.json.php can handle PHP files
2. Add the correct path on the restreamerURL parameter
3. Edit the variables in the restreamer.json.php

#### $streamerURL

Add here your streamer site URL, we will use this URL to check the provided token and make sure the request is legit.

#### $logFileLocation

We will generate some logs, in case something happen we still can take a look what is going on, optional you can change the log file location here

/**
 * $separateRestreams if it is set to true the script will use one FFMPEG command/process for each restream, otherwise will use only one for all streams
 * all in one FFMPEG command will save you CPU and other resources, but will make harder to find issues
 */
#### $separateRestreams

If it is set to true the script will use one FFMPEG command/process for each restream, otherwise will use only one for all streams. All in one FFMPEG command will save you CPU and other resources but will make it harder to find issues


#### $ffmpegBinary

By default Ubuntu has the FFMPEG binary here `/usr/bin/ffmpeg`. But you may want to compile a new version and do not overwrite the default one, the compiled FFMPEG is usually stored on `/usr/local/bin/ffmpeg`, then you can choose what FFMPEG the restreamer will use
