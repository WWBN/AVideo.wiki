# Using your own AVideo Encoder

A private Encoder converts uploaded files for your AVideo site (the **Streamer**). The Encoder and Streamer are separate applications even when they run on the same host or domain. An **Encoder Network** is another component and is not required for one private Encoder.

| Business benefit | What it gives you |
| --- | --- |
| Private processing | Your upload jobs use the Encoder capacity you control |
| Predictable growth | Add CPU, GPU, or more Encoders as demand increases |
| Format control | Offer the resolutions and formats selected for your service |
| Product combination | Pair it with [VideoHLS](VideoHLS-Plugin) for adaptive video and compare storage options separately |

## Before connecting them

- Install the current AVideo Encoder from the [official download page](https://streamphp.com/) and follow the instructions included with that release, not the retired Ubuntu 16/18 guides.
- Use HTTPS with a valid certificate for public connections.
- Confirm the Encoder can resolve and reach the Streamer's exact public base URL.
- Confirm the Streamer can reach the Encoder URL.
- Allow enough CPU/GPU, temporary disk and final storage for concurrent jobs.
- Protect both administrator accounts and database credentials.

The Encoder may be at a subfolder such as `https://video.example.com/Encoder/` or on another host. Use the actual installed URL, including the final slash and subfolder.

## Configure AVideo

1. Sign in to the Streamer as administrator.
2. Open **Site Configurations → Advanced Configurations**.
3. Set **Encoder URL** to the private Encoder's complete URL and save.

   ![Set the private Encoder URL](https://user-images.githubusercontent.com/18009293/90954875-dfb53c00-e44e-11ea-85af-1d34136f42b5.png)

4. Open **CustomizeAdvanced** and review `useEncoderNetworkRecomendation`. Disable it when you want uploads to use only the configured private Encoder rather than recommendations from an Encoder Network.

   ![Disable the Encoder Network recommendation for one private Encoder](https://user-images.githubusercontent.com/18009293/90954907-302c9980-e44f-11ea-874b-f1a6f3bbdb5c.png)

5. Clear relevant cache/reload, then upload a very small test video.

Setting an Encoder URL does not install the Encoder or make its database/media directories shared automatically.

## Verify both directions

During the test, confirm:

- the file reaches the Encoder;
- a job appears and FFmpeg starts;
- the completed files transfer back to the Streamer/storage;
- AVideo changes the video from encoding to its final status;
- thumbnail, audio, playback and available qualities work.

Inspect both `videos/avideo.log` files at the same timestamp. See [Encoder cannot find the Streamer](Encoder-Error-We-could-not-found-your-streamer-site!) for connection failures.

## Related products

| Product or plugin | Added value |
| --- | --- |
| [VideoHLS](VideoHLS-Plugin) | Creates adaptive qualities for changing viewer connections |
| [CDN](CDN-Plugin) | Delivers completed video faster to viewers in many locations |
| [CDN Storage](CDN-Storage) | Adds managed remote capacity for the finished video library |
| [Disk Upload Quota](DiskUploadQuota-plugin) | Turns creator storage allowances into free or paid plans |

## Common questions

**Can both applications share one server?** Yes for smaller workloads, but encoding can consume CPU, memory and disk I/O needed by viewers. Apply resource limits and monitor it.

**Can I use `localhost`?** Only if it resolves to the other application from the same operating environment. In Docker, each container has its own `localhost`.

**Why is the public Encoder used instead?** Recheck the saved Encoder URL and `useEncoderNetworkRecomendation`, then start a new upload; an existing queued job keeps its original destination.

**Why does encoding finish but the video never appears?** The return transfer or notification failed. Check free space, Streamer URL/authentication, HTTPS, file permissions and both logs.
