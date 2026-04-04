# AVideo Platform Error Management

To effectively manage the AVideo Platform, it is essential to receive feedback about the server's performance and any errors that may be occurring.

AVideo Platform and Encoder store activity and error logs in `/your/path/to/AVideo/videos/avideo.log` and `/your/path/to/AVideo/Encoder/videos/avideo.log`, respectively.

To monitor AVideo Platform service responses and activities, use the following command:
```bash
tail -n 200 -f /var/www/html/AVideo/videos/avideo.log
```

In addition to the AVideo logs, it may also be necessary to check the logs of the operating system, such as Apache error, Apache log, mail log, etc.

## If the error is during the installation

Checking the Apache log can be an important step in troubleshooting installation issues with AVideo. It provides valuable information about errors and warnings that can help you diagnose and resolve the problem. By following these simple steps, you can quickly check the Apache log and get your AVideo installation back up and running in no time.

1. Log in to your server using SSH or a terminal window.
2. Navigate to the Apache logs directory. This directory may vary depending on your server setup, but it is usually located at `/var/log/apache2` or `/var/log/httpd`.
3. Look for the error log file. This is typically named `error.log` or `error_log`.
4. Open the error log file in a text editor or viewer. You may need root or administrator permissions to do so.
5. Look for any errors or warnings related to AVideo. These errors will usually include information about what went wrong and where the issue occurred.
6. Once you have identified the issue, you can take steps to resolve it.

---

## Video Resolution Considerations

When uploading a video, it is essential to ensure that the resolution adheres to standard configurations. For example, if you upload a non-standard resolution, such as **478p**, it will not be considered a valid **480p** resolution. If you did not select lower resolutions such as **240p** or **360p**, your video will not be detected and may be flagged as broken or missing files. For more details, refer to: [Understanding the Broken Missing Files Status](https://github.com/WWBN/AVideo/wiki/Understanding-the-Broken-Missing-Files-Status).

### Why Does This Happen?

This issue occurs because the platform does not upscale videos. If you select **480p** or higher resolutions, ensure your video meets the minimum resolution requirements:
- **480p** requires the video to be at least **480 pixels** in height. A video with **479 pixels** will not work.
- For resolutions above **480p**, ensure your video meets the minimum height for the selected resolution.

By adhering to these guidelines, you can avoid errors related to video resolution and ensure your videos are processed correctly.

---

## Encoding Video Errors

If you're encountering problems during the video encoding process, it is imperative to inspect both the encoder and streamer logs, as these logs provide critical information about the operations taking place behind the scenes.

The video encoding process comprises two primary steps:

1. **File Submission**: This step involves the initial communication between the streamer and encoder when you submit a file for encoding.
2. **File Transfer**: After encoding, the file gets transferred from the encoder to the desired destination.

To diagnose issues arising during these steps, follow these guidelines:

### 1. Check Logs during File Submission

By inspecting the logs during file submission, you can identify any communication problems between the streamer and encoder.

- **Streamer Log and Encoder Log**:
  ```bash
  tail -n 200 -f /your/path/to/AVideo/videos/avideo.log /your/path/to/AVideo/Encoder/videos/avideo.log
  ```
  Keep these logs open and active. Now, try submitting a file for encoding. Monitor both logs for any error messages or anomalies that pop up during the file submission process.

### 2. Preventing File Loss during Transfer Errors

To better manage transfer errors, disable the encoder auto-remove file option. By keeping this option unchecked, the encoded file will not be removed after encoding. This allows you to attempt to send the file to the streamer multiple times without re-encoding it.

#### Steps:

##### 1. Go to your encoder settings and uncheck the **Auto Remove File** option.
![image](https://github.com/user-attachments/assets/3068a619-b967-495c-9176-978227c4cbbd)

##### 2. Try encoding a new video.
##### 3. If the transfer fails, reattempt to send the file without re-encoding.
![image](https://github.com/user-attachments/assets/be2182fa-bef7-4228-b910-9762ccf7eed1)


##### 4. Monitor the encoder and streamer logs for any errors during the file transfer process.
   ```bash
   tail -n 200 -f /your/path/to/AVideo/videos/avideo.log /your/path/to/AVideo/Encoder/videos/avideo.log
   ```
   
5. Check logs at the time of reattempted transfers to identify any issues.

### 3. Check Logs after Encoding is Complete

Once the encoding is finished, the encoded video file gets transferred to its intended location. To ensure that this step is completed without issues:

- **Streamer Log and Encoder Log**:
  ```bash
  tail -n 200 -f /your/path/to/AVideo/videos/avideo.log /your/path/to/AVideo/Encoder/videos/avideo.log
  ```

Again, monitor both logs for any error messages or issues that might appear during the file transfer process after encoding.

## If your video does not play

If you're having issues playing a video, refer to the following guide:
https://github.com/WWBN/AVideo/wiki/What-to-do-if-your-video-does-not-play

## Live stream errors

For live streams, refer to the following guide:
https://github.com/WWBN/AVideo/wiki/What-to-do-if-your-live-does-not-play

## Nginx RTMP Hooks and HTTPS Redirect Issue

If your live stream is not working correctly even when Nginx is running, you may be facing a very common issue related to RTMP hooks.

**Read full details here:**
[https://github.com/WWBN/AVideo/wiki/Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue](https://github.com/WWBN/AVideo/wiki/Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue)

### Summary

* The `on_publish`, `on_play`, `on_done` and similar hooks:

  * **ONLY work with HTTP**
  * **DO NOT support HTTPS**
* If your server redirects HTTP → HTTPS:

  * Hooks will **fail**
  * AVideo will not receive stream events
  * Live streaming will not behave correctly

### Important

* The hook URLs:

  * **Must be HTTP**
  * **Must NOT redirect**

### Recommended setup

* If Nginx RTMP and AVideo are on the same server:

  * Use:

    ```
    http://127.0.0.1
    ```
* This avoids:

  * redirects
  * SSL issues
  * DNS problems

### How to identify the issue

* Access your stats page (`/stats`)
* If the stream appears but behaves incorrectly:

  * Most likely the hooks are failing due to redirect

You must ensure that the RTMP hooks are accessible via **plain HTTP with no redirection**, otherwise the live streaming integration will not work.


### Check if Nginx is Running

To check if your Nginx RTMP server is running, you can follow these steps:

1. Access the Nginx URL and port in your web browser. For example: `https://mysite.com:8443`.
2. If you see the Nginx page, it means your server is running.
3. To check your stats page, access the following URL: `https://mysite.com:8443/stats`.
4. If the stats page opens successfully, it confirms that your Nginx RTMP server is running correctly.

If any of these pages do not open, you can try the following troubleshooting steps:

1. Restart your Nginx server. You can refer to the following guide for instructions on how to restart Nginx: [[How to Restart Nginx](https://github.com/WWBN/AVideo/wiki/How-to-Restart-Nginx)](https://github.com/WWBN/AVideo/wiki/How-to-Restart-Nginx).
2. Review your Nginx installation to ensure that it is properly configured. You can refer to the following guide for guidance on setting up your own stream server using Nginx: [[Set up my own Stream Server](https://github.com/WWBN/AVideo/wiki/Set-up-my-own-Stream-Server)](https://github.com/WWBN/AVideo/wiki/Set-up-my-own-Stream-Server).

## JavaScript Errors

If you're experiencing issues with your interactive functionality, this may be due to JavaScript errors or conflicts. Refer to the following guides for diagnosing and resolving JavaScript issues:

- To diagnose JavaScript issues in different browsers:
https://github.com/WWBN/AVideo/wiki/Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors

- To find errors on JavaScript or Ajax requests:
https://github.com/WWBN/AVideo/wiki/Check-Ajax-answer