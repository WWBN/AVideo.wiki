### Common NGINX RTMP Live Server Installation Error and How to Resolve It

#### Overview
There is a common error that occurs during the installation of the NGINX live server, particularly involving SSL and the `on_publish` parameter. This guide will help you identify and resolve these issues to ensure your live streaming server functions correctly.

#### Symptoms
- Your NGINX live server redirects all traffic from HTTP to HTTPS.
- Live streaming functions are not working correctly.
- The stats image displays incorrectly, indicating a misconfiguration.

**Incorrect Stats Image:**
![Incorrect Stats Image](https://github.com/WWBN/AVideo/assets/18009293/08d0a35d-f0b4-4940-82a4-ae63e88b2063)

**Correct Stats Image:**
![Correct Stats Image](https://github.com/WWBN/AVideo/assets/18009293/d68d32ac-dc44-4387-a3ef-37f45ed443e5)

#### Common Issues and Resolutions

1. **HTTP to HTTPS Redirection**

    - **Issue:** The NGINX server is configured to redirect all HTTP traffic to HTTPS. This is a common misconfiguration.
    - **Resolution:** The NGINX RTMP server must be configured to work with both HTTP and HTTPS. Ensure that your NGINX configuration allows for both protocols without forced redirection.

2. **`on_publish` Parameter Misconfiguration**

    - **Issue:** The `on_publish` parameter and other `on_*` parameters in the `nginx.conf` file are set to use HTTPS.
    - **Resolution:** All `on_*` parameters in the `nginx.conf` must use HTTP, not HTTPS. They must not redirect to HTTPS. 

#### Steps to Correct Configuration

1. **Edit NGINX Configuration:**

    - Open your `nginx.conf` file in a text editor.
    - Locate the sections where `on_publish` and other `on_*` parameters are defined.

    ```nginx
    application live {
        live on;
        on_publish http://localhost/AVideo/plugin/Live/on_publish.php;
        # Other on_* parameters
    }
    ```

2. **Ensure HTTP Usage:**

    - Make sure all `on_*` parameters use HTTP.

    ```nginx
    on_publish http://localhost/AVideo/plugin/Live/on_publish.php;
    ```

3. **Prevent HTTP to HTTPS Redirection:**

    - Ensure your server blocks for RTMP and HTTP do not force redirect HTTP traffic to HTTPS.

    ```nginx
    server {
        listen 80;
        server_name your-server.com;

        location / {
            # No redirection to HTTPS here
        }
    }
    ```

4. **Restart NGINX:**

    - After making these changes, restart the NGINX server to apply the new configuration.

    ```bash
    sudo /usr/local/nginx/sbin/nginx -s stop && sudo /usr/local/nginx/sbin/nginx
    ```

#### Additional Information

If you access the URL `http://localhost/AVideo/plugin/Live/on_publish.php` (which could also be your IP address or domain name, depending on your `on_publish` parameter) directly in your browser, an HTTP error code 401 is expected. This means you did not send the correct credentials. Your RTMP publisher, like OBS, will send the correct credentials to NGINX, which will then forward them to the `on_publish` script.

- If the credentials are correct, it will return HTTP code 200, allowing the connection.
- If your `on_publish` is correctly configured, when you use the RTMP publisher, you will see some lines in your AVideo logs with the string:

```
AVideoLog::DEBUG: NGINX ON Publish
```

To view these logs, follow these steps:

1. **Access AVideo Logs:**
    - Navigate to the logs directory of your AVideo installation. The log file is typically located at `/var/www/html/AVideo/videos/avideo.log`.

2. **Filter Logs for `NGINX ON Publish`:**
    - Use the following command to filter the relevant log entries in real-time:

    ```bash
    tail -f /var/www/html/AVideo/videos/avideo.log | grep -i "NGINX ON Publish"
    ```

These log entries will provide more information about what is happening during the `on_publish` process and help you troubleshoot any issues.