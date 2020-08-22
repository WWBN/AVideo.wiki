# Install your private Encode

First, make sure you have the encoder installed

[Ubuntu 16](https://github.com/WWBN/AVideo-Encoder/wiki/How-to-install-LAMP,--FFMPEG-and-Git-on-a-fresh-Ubuntu-16.x---For-AVideo-Encoder)

[Ubuntu 18](https://github.com/WWBN/AVideo-Encoder/wiki/How-to-install-LAMP,--FFMPEG-and-Git-on-a-fresh-Ubuntu-18.x---For-AVideo-Encoder)

Usually, it is installed on https://yoursite.com/Encoder

# Configure it in your Streamer

Go to the `Site Configurations on the left menu -> Advanced Configurations Tab -> Encoder URL`
Make sure you add your private encoder URL here (even if you are using the [Encoder Network](https://github.com/WWBN/AVideo-Encoder-Network))

![image](https://user-images.githubusercontent.com/18009293/90954875-dfb53c00-e44e-11ea-85af-1d34136f42b5.png)

Go to the `plugins -> CustomizeAdvanced` and make sure you uncheck the **useEncoderNetworkRecomendation **(if you do not have a private [Encoder Network](https://github.com/WWBN/AVideo-Encoder-Network))

![image](https://user-images.githubusercontent.com/18009293/90954907-302c9980-e44f-11ea-874b-f1a6f3bbdb5c.png)

### Common Mistake

FYI, [Encoder](https://github.com/WWBN/AVideo-Encoder) and [Encoder Network](https://github.com/WWBN/AVideo-Encoder-Network) are two different things and is a very common error check the **useEncoderNetworkRecomendation **and start to use the public encoder while you have your own private encoder