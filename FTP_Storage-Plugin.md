# FTP Storage plugin

FTP Storage transfers supported video files to a separate FTP/FTPS server. Viewers play the files through a public HTTPS endpoint served by that remote server.

FTP credentials and the playback endpoint solve different tasks: FTP writes the files; HTTP/HTTPS delivers them to viewers.

## Configure it in the UI

1. Create a restricted FTP account and a destination directory outside executable web paths.
2. Confirm the same files can be served from an HTTPS URL.
3. In AVideo, open **Admin → Plugins → FTP_Storage → parameters**.
4. Replace every example/default hostname, user, password, port, path, and endpoint.
5. Select SSL and passive mode according to the FTP server.
6. Save and use the plugin's connection/test action.
7. Upload one short test video and verify playback, seeking, privacy, and deletion while signed out.

| Parameter | Purpose |
| --- | --- |
| `hostname`, `port` | FTP/FTPS connection address |
| `username`, `password` | Restricted transfer credential; keep private |
| `path` | Remote directory where files are written after login |
| `SSL` | Uses the server's supported encrypted FTP mode |
| `passiveMode` | Selects passive FTP networking |
| `endpoint` | Public HTTPS base URL used for viewer playback |

If AVideo uses HTTPS, the endpoint must also use a certificate trusted by browsers. Do not use a private IP such as `192.168.x.x` as a public viewer endpoint.

## Common questions

**Why does the connection test fail?** Check DNS, port/firewall, FTP mode, credentials, path permissions, and passive-port configuration.

**Why did upload work but playback fail?** Check the HTTPS endpoint, URL-to-path mapping, certificate, MIME/range support, and public file permissions.

**Does this automatically provide a CDN or backup?** No. Plan delivery capacity and backups separately.
