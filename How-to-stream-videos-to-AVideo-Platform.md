# How to stream to AVideo with OBS

The full guide, including webcam and phone broadcasting, is [How to start a live stream](How-to-make-a-live-stream). This page shows only the OBS steps with screenshots.

1. Sign in to your AVideo site and click the **LIVE** button in the top menu.

   ![Live button](https://www.streamphp.com/docs/wiki/howStream/liveButton.png)

2. In **RTMP Settings**, copy the **Server URL** and the **Stream name/key**. Always copy both: they belong together, and both change when you click **Reset Key**. Treat them like a password.

   ![Server URL and key](https://www.streamphp.com/docs/wiki/howStream/serverKey.png)

3. In OBS Studio open **Settings → Stream**.

   ![OBS settings button](https://www.streamphp.com/docs/wiki/howStream/obsConfigButton.png)

4. Choose **Service: Custom**, paste the Server URL into **Server** and the Stream name/key into **Stream Key**.

   ![OBS stream settings](https://www.streamphp.com/docs/wiki/howStream/obsStream.png)

5. Click **Start Streaming**.

   ![OBS start streaming](https://www.streamphp.com/docs/wiki/howStream/obsStartStream.png)

6. Optional: on the live page, turn on **Make Stream Publicly Listed** and click **Save Stream Settings** so the live appears in the site lists.

   ![Publicly listed option](https://www.streamphp.com/docs/wiki/howStream/listTransmition.png)

If the live does not appear, see [A live stream does not play](What-to-do-if-your-live-does-not-play). For help setting up your server, see the [AVideo marketplace](https://streamphp.com/marketplace/).
