This plugin is based on the [Jitsi platform] (https://jitsi.org/)

# Create a Meet

When you enable this plugin you will have a meet button on the top menu. when you click on this button you will be redirected to the Meet page

In the Meet page, you will find the options to create a new meet (instantly) or schedule one

While you are in a meet and if you are the meet owner and you have the right to live stream you will see the "Start Livestream Button". if you click on it, you will go live with your Live configurations ([Premium Servers Only](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#premium-servers)).

![image](https://user-images.githubusercontent.com/18009293/92325091-3eb5ac00-f01e-11ea-9048-b1606076bbcc.png)

Also if you have the [SendRecordedToEncoder](https://github.com/WWBN/AVideo/wiki/Record-Live-Stream) plugin, your meet will be auto-recorded and saved in your videos library.

## The Meet page

### 1. The meet button

When you click there you will go to this Meet page

### 2. The server you are connected

You can check if your server is ready for the meet or not, also switch servers on this button

### 3. The meetings you created or you can attend today

The meets are available to start or join, you can also create new meets on the **Schedule** tab or instant start a new meet on the **New Meet** tab

![image](https://user-images.githubusercontent.com/18009293/92325048-d49d0700-f01d-11ea-8a4d-6b3ae04beac5.png)

# Types of servers

| Features | [Custom Jitsi](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#custom-jitsi) | [Premium Server](https://github.com/WWBN/AVideo/wiki/Meet-Plugin#premium-servers) | |
| -------------: |:-------------:|:-----:|:-----|
| Control User Access | x |x| Requires [JWT configuration](https://github.com/jitsi/lib-jitsi-meet/blob/master/doc/tokens.md#installing-token-plugin) (Already Included on Premium Servers) |
| Schedule Meet | x |x||
| Protect Meet with Password | x |x||
| Live Stream |  |x| Requires the [Live Plugin](https://github.com/WWBN/AVideo/wiki/Live-Plugin) |
| Record |  |x| Requires the [SendRecordedToEncoder Plugin](https://github.com/WWBN/AVideo/wiki/Record-Live-Stream) |
| Use the Meet Webcam to Live |  |x| Requires the [Live Plugin](https://github.com/WWBN/AVideo/wiki/Live-Plugin) |
| Restream Meet |  |x| Requires the [Live Plugin](https://github.com/WWBN/AVideo/wiki/Live-Plugin) and Restream configuration |
| Custom Logo |  |x|  |

## Premium Servers

If you use our Premium servers, you don't need to install Jitsi. You can switch servers here anytime you decide and see which server is best suited for your connection location. We currently have servers in North America and Europe and we are sure to grow soon

![image](https://user-images.githubusercontent.com/18009293/92111613-f189ce00-edc2-11ea-9fe8-0fa807c15198.png)

### Benefits of premium servers

You will have all the benefits of your "own Jitsi installation", and you will also be able to broadcast live directly to your AVideo platform.

Make sure to check the Meet limits here

![Image](https://user-images.githubusercontent.com/18009293/92112959-f51e5480-edc4-11ea-97b5-7c962b575a7f.png)

### Limits

#### Maximum of participants on a meet (Default 30)

You can make unlimited meetings, but the maximum of participants on a meet can change depends on your plan

#### Quantity of streamer services (Default 1)

Streamer services are required to let you Livestream/Record your meet.
That defines how many meetings you can live stream at the same time

#### Stream Services time limit  (Default 30 minutes)

This defines how long your Live stream meet can be. after that time, the Livestream service will be interrupted.

> In the future, we will release paid plans to allow you to upgrade/increase the limits 

### Live directly thru the Webcam

In addition, you can use your webcam to broadcast live and then decide whether to share the Livelink link or the Meet link with others.

This requires the Livestream Service to allow you to go live.

![image](https://user-images.githubusercontent.com/18009293/92117809-0cad0b80-edcc-11ea-9fc5-b3d83c94e254.png)

## Custom Jitsi

To use your own Jitsi, you must edit your plugin parameters and, in the **server**, select the **Custom Jitsi** Option

![image](https://user-images.githubusercontent.com/18009293/92111760-26962080-edc3-11ea-8eb0-6ffdbd75095f.png)

You will also need the following parameters:

* CUSTOM_JITSI_DOMAIN: the domain name of the Jitsi installation
* JWT_APP_ID and JWT_APP_SECRET: [JWT configuration is required] (https://github.com/jitsi/lib-jitsi-meet/blob/master/doc/tokens.md#installing-token-plugin) to allow us to control your know access. Without it, AVideo cannot control who can connect and who cannot.

For example, we have an example of Jitsi here https://jitsi.eu1.ypt.me/, so our **CUSTOM_JITSI_DOMAIN** is **jitsi.eu1.ypt.me**.

**Remember, in order to use the camera, your domain MUST BE in https.**

![image](https://user-images.githubusercontent.com/18009293/92111973-7aa10500-edc3-11ea-9048-0b4d36eb2db6.png)

Our installation was done using [Jitsi Docker] (https://github.com/jitsi/docker-jitsi-meet), what I can say was a very easy installation.
