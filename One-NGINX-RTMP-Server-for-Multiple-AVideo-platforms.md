# Use one NGINX-RTMP server for multiple AVideo sites

One NGINX-RTMP server can serve more than one AVideo site by assigning a separate RTMP application and HLS directory to each site. This is an advanced server change; a syntax error can interrupt every live stream on that server.

| Item | Must be shared or unique? | Example for the second site |
| --- | --- | --- |
| NGINX server | Shared | `live.example.com` |
| RTMP application | Unique | `live2` |
| HLS directory | Unique | `/HLS/live2` |
| AVideo callback destination | Unique | The second AVideo site's URL |
| Statistics endpoint | Usually shared | `/stat` |

Application names used by AVideo should begin with `live`, such as `live2` or `live_customer`, because the Live plugin derives the application name from the end of its RTMP Server URL.

## Before changing NGINX

1. Confirm that the first AVideo site already broadcasts and plays correctly.
2. Back up the working NGINX configuration.
3. Know how your NGINX is started. With [Set up your own live server](Set-up-my-own-Stream-Server) it is the `nginx-rtmp` service.
4. Plan a unique application name and HLS directory for every site.
5. Make the change during a maintenance window if the server is already in production.

For a new live server, first use [Set up my own stream server](Set-up-my-own-Stream-Server).

## 1. Add another NGINX-RTMP application

**Advanced (server access needed).** Back up and open the live server configuration:

```bash
sudo cp /usr/local/nginx/conf/nginx.conf /usr/local/nginx/conf/nginx.conf.bak
sudo nano /usr/local/nginx/conf/nginx.conf
```

Copy the complete, working `application live` block and give the copy a unique name such as `application live2`. Do not copy only its first line: publishing callbacks, HLS settings, recording, access rules, and other directives inside the block may all be required.

![NGINX applications example](https://user-images.githubusercontent.com/52116577/83975107-a878c980-a8fa-11ea-8649-b451039a2bb0.png)

In the copied block:

- Change the application name.
- Change `hls_path` to a unique directory, such as `/HLS/live2`.
- Point the four callbacks (`on_publish`, `on_publish_done`, `on_play`, `on_record_done`) to the second site. They must use `http://` without a redirect, and, because that site is not on this server, end with `?secret=YOUR_SECRET` (see [NGINX RTMP hooks](Nginx-RTMP-Hooks-and-HTTPS-Redirect-Issue)).
- Review `hls_base_url`, recording paths, and access rules if they are present.
- Create the new HLS directory with the same owner as the working one:

```bash
sudo mkdir -p /HLS/live2
sudo chown www-data:www-data /HLS/live2
```

You do not need a new `http` block: the existing `location /live` with `root /HLS;` also serves `/live2/...` from `/HLS/live2`.

Do not reuse one HLS directory for two applications. Files with the same stream name could overwrite or expose content from another site.

## 2. Validate and reload NGINX

```bash
sudo /usr/local/nginx/sbin/nginx -t && sudo systemctl reload nginx-rtmp
```

You must see `test is successful`. If the test fails, NGINX keeps running with the old configuration; fix the error or restore the backup. Do not use `sudo nginx -t` or `systemctl reload nginx`: those belong to the Ubuntu NGINX package, not the compiled live server.

## 3. Configure the second AVideo site in the UI

On the second site, open **Admin Panel → Plugins**, **Live** row, **Edit parameters**, tick **Show Advanced Options** and match the new NGINX application.

| Live parameter | Example | Purpose |
| --- | --- | --- |
| **RTMP Server URL** (`server`) | `rtmp://live.example.com/live2` | Publishing destination; the final path defines the application name |
| **Player URL** (`playerServer`) | `https://live.example.com:8443/live2` | HLS playback base; must use HTTPS when the AVideo site uses HTTPS |
| **Stats Page URL** (`stats`) | `https://live.example.com:8443/stat` | Lets AVideo read current live-server statistics |
| **HLS Path URL** (`hls_path`) | `/HLS/live2` | Lets AVideo clean the correct files when a live stream ends |
| **RTMP Callback Secret** (`callbackSecret`) | Same strong secret used in this application's callbacks | Required here: AVideo blocks callbacks from another server without it |
| **Control Server** (`controlServer`) | `http://live.example.com:8080/` | Needed for recording and the live control buttons; also allow this site's IP in `location /control` (see [Control](Live-Plugin#control)) |

![Live plugin application example](https://user-images.githubusercontent.com/52116577/83975165-060d1600-a8fb-11ea-9d01-d909253de6c9.png)

Save the parameters and reopen them to confirm the stored URLs.

## 4. Test one site at a time

1. Start a private test broadcast on the first site and confirm it still plays.
2. Stop it and confirm its HLS files are cleaned from the first directory only.
3. Repeat on the second site.
4. Open the NGINX statistics page and confirm that each stream appears under the expected application.
5. Test two simultaneous private streams only after each site works separately.

![Multiple applications in RTMP statistics](https://user-images.githubusercontent.com/52116577/83975330-00fc9680-a8fc-11ea-8257-6e533d234e31.png)

## Common questions

**Why does the second site publish into the first application?** Check the final path of **RTMP Server URL**. It must match the new application name and begin with `live`.

**Why does publishing work but playback fail?** Compare the NGINX `hls_path`, the Live plugin's Player URL, HTTPS certificate/port, and browser console errors.

**Why does AVideo show the stream as offline?** Verify the Stats Page URL, firewall, certificate, and callbacks for that site. Check the first relevant NGINX and AVideo log errors.

**Can every site use the same callback secret?** It is safer to use a different strong secret per site/application so one exposed value does not affect all sites.

**How many sites can one server support?** There is no safe fixed number. Capacity depends on measured bandwidth, concurrent streams/viewers, recording, transcoding, HLS settings, CPU, memory, and disk performance.
