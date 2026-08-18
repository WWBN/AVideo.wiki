# Live plugin

Before using the **Live Plugin**, get a single-quality test stream working and confirm that your server is configured correctly. Then add recording, adaptive quality, payment or restreaming one feature at a time.

---

## 1. NGINX RTMP Server Setup

The Live Plugin requires an **NGINX RTMP Server** for handling live streams. Follow the [stream-server tutorial](Set-up-my-own-Stream-Server) to set it up. While other RTMP servers are supported, **NGINX RTMP** offers the best integration. For third-party RTMP servers, use the **LiveLinks Plugin** for compatibility.

---

## 2. Live Streaming Features (Optional)

| Feature                              | Description                                                                                                                                       |
|-------------------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------|
| **💰 Pay-Per-View (PPV)**           | Charge users for accessing live streams, enabling monetization of live events. [Set up PPV](PayPerView-Live-Plugin). |
| **🔄 Restreaming**                  | Broadcast your stream simultaneously to other platforms like YouTube or Facebook. [Restream guide](Restream).       |
| **📼 Recording Live Streams**       | Save and store live broadcasts automatically for future viewing. [Learn more](Record-Live-Stream).                  |
| **⚙️ Adaptive Bitrates**            | Dynamically adjust stream quality based on the viewer's bandwidth for optimal viewing experience. [Setup guide](Adaptive-Bitrates-on-Livestream). |
| **🗓️ Livestream Playlists**         | Schedule video playlists to stream live, allowing for automated broadcasting. [Details](VideoPlaylistScheduler-plugin). |
| **♻️ Rebroadcast Videos**           | Rebroadcast stored videos as live content, creating the effect of a live event for pre-recorded material. [Rebroadcaster guide](Rebroadcaster-Plugin). |

---

## 3. Core Configuration Parameters

If NGINX RTMP is on the **same server** as AVideo, the default settings usually suffice. For custom setups or external servers, adjust these parameters:

- **🖥️ RTMP Server URL** (`server`): `rtmp://your-domain/live`
- **🌐 HTML5 Player URL** (`playerServer`): `https://your-domain:8443/live`
- **📊 Stats Page URL** (`stats`): `https://your-domain:8443/stat`
- **🔁 Restreamer URL** (`restreamerURL`): `your-domain/plugin/Live/standAloneFiles/restreamer.json.php`
- **🔧 Control URL** (`controlURL`): `your-domain/plugin/Live/standAloneFiles/control.json.php`
- **🛠️ Control Server** (`controlServer`): `http://localhost:8080/`
- **🌐 Use External Live Servers** (`useLiveServers`): `false`
- **📂 HLS Path** (`hls_path`): `/HLS/live`

---

## 4. Optional Configuration Parameters

- **⏪ Disable DVR** (`disableDVR`): `false`
- **🖼️ Disable GIF Thumbnails** (`disableGifThumbs`): `false`
- **📷 Disable Live Thumbnails** (`disableLiveThumbs`): `false`
- **📜 Hide Live Streams on Video List** (`doNotShowLiveOnVideosList`): `false`
- **🔒 Protect Live** (`protectLive`): `false`
- **🔢 Limit Live Streams Shown** (`limitLiveOnVideosList`): `12`

---

## 5. NGINX Configuration

These configurations are required for protecting your live streams and managing live stream controls. Ensure they are included in your `nginx.conf` file.

### 5.1 Protecting Your Live Stream

For supported protected HLS delivery, including **Live PPV**, use the **VideoHLS plugin**. It controls access to the HLS key for authorized requests, but it is not DRM and cannot prevent screen recording.

#### NGINX Configuration for HLS Key Protection

Ensure your NGINX installation includes the **http_auth_request_module**. Use this build command:

```bash
sudo ./auto/configure --with-http_ssl_module --with-http_stub_status_module --with-http_auth_request_module --add-module=../nginx-rtmp-module --with-cc-opt="-Wimplicit-fallthrough=0"
```

#### Setting Up Key Protection in `nginx.conf`

1. **RTMP Configuration** (Inside `rtmp` Block):

```nginx
rtmp {
    server {
        ...
        application live {
            ...
            # HLS encryption settings
            hls_keys on;
            hls_fragments_per_key 20;
        }
    }
}
```

2. **HTTP Configuration for Access Control** (Inside `http` Block):

```nginx
http {
    server {
        ...
        location /live {
            ...
            location ~ \.key$ {
                auth_request /auth_key_check;
                add_header 'Content-Type' 'application/octet-stream';
                add_header 'Cache-Control' 'no-cache';
                add_header 'Access-Control-Allow-Origin' '*' always;
                add_header 'Access-Control-Expose-Headers' 'Content-Length';
            }
        }

        location = /auth_key_check {
            internal;
            proxy_pass http://localhost/AVideo/plugin/Live/authorizeKeyAccess.php;
            proxy_pass_request_body off;
            proxy_set_header Content-Length "";
            proxy_set_header X-Original-URI $request_uri;
            proxy_set_header X-Forwarded-For $remote_addr;
            proxy_set_header User-Agent $http_user_agent;
        }
    }
}
```

- **`/live`**: Serves `.m3u8` and `.key` files, securing key files with authorization checks.
- **`/auth_key_check`**: Validates key file access to ensure only authenticated users retrieve keys.

For detailed instructions on setting up PPV and further protecting live streams, see the [PayPerView Live Plugin guide](PayPerView-Live-Plugin).

### 5.2 Control Module

The **Control Module** manages live stream controls such as starting and stopping recordings. This configuration is mandatory for proper management of live streams.

Ensure the following setup is included in your `nginx.conf`:

```nginx
http {
    server {
        location /control {
            allow 127.0.0.1;
            deny all;
            rtmp_control all;
        }
    }
}
```

For further configuration details, use the [stream-server setup guide](Set-up-my-own-Stream-Server) and the example included with your installed Live plugin version.

---

## 6. Usage

### Publishing a Live Stream
- Publish using mobile devices or RTMP software (e.g., OBS).
- Direct webcam publishing via the website interface is **not supported**. [More details](How-to-make-a-live-stream).

### Recording and Saving Streams
- Save live streams automatically for future viewing. [Learn more](Record-Live-Stream).

Here's the revised section for **Bandwidth Estimates** with a clear explanation:

---

### Bandwidth Estimates

This table helps you calculate how much bandwidth your server needs to handle a certain number of viewers at different video resolutions. It shows the amount of data (bandwidth) each viewer will use, helping you determine if your server can support your expected audience size.

Use the **actual encoded bitrate**, not the resolution label, for planning. A useful first estimate is:

```text
required outbound Mbps = viewers × delivered Mbps per viewer
```

For adaptive streaming, estimate the distribution of viewers among qualities or use the highest delivered bitrate for a conservative test. Do not plan to consume 100% of a network port: protocol overhead, traffic spikes, origin requests and other services need capacity too.

The table below is a simple planning estimate before protocol overhead and other server traffic:

| Video quality | Approximate bandwidth per viewer | Viewers on 100 Mbps | Viewers on 1 Gbps | With AVideo CDN |
| --- | ---: | ---: | ---: | --- |
| 1080p | 5 Mbps | About 20 | About 200 | Depends on the CDN plan and tested route |
| 720p | 2.5 Mbps | About 40 | About 400 | Depends on the CDN plan and tested route |
| 480p | 1 Mbps | About 100 | About 1,000 | Depends on the CDN plan and tested route |
| 360p | 0.5 Mbps | About 200 | About 2,000 | Depends on the CDN plan and tested route |
| 240p | 0.3 Mbps | About 330 | About 3,300 | Depends on the CDN plan and tested route |

Real connections need a safety margin, and encoding several qualities also increases CPU, disk, and network work. AVideo CDN can move repeated viewer traffic away from the origin. Run a realistic end-to-end load test before an important event.

## Common questions

**Why does OBS connect but no viewer video appears?** Check the live-server application/key, callback authorization, HLS segment creation, HTTPS playback URL, and browser network error.

**Why does one quality work and another fail?** Inspect the transcoder process and the missing quality's playlist/segments, CPU capacity, and source codec.

**How many viewers can one server support?** Measure bitrate × concurrent viewers against safe outbound bandwidth, then include transcoding and protocol overhead. Use a load test.
