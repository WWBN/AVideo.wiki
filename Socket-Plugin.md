# Socket plugin (real-time WebSocket service)

The Socket plugin provides real-time messages used by AVideo features. It requires a long-running PHP process plus a browser-accessible secure WebSocket (`wss://`) endpoint. Starting the process in an SSH window is useful for diagnosis, but production should use a service manager or the provided container setup.

Enable **YPTSocket** in **Admin → Plugins** and open its parameters to configure the public socket URL. The service, reverse-proxy, certificate, firewall, and monitoring steps require a server administrator.

## Before starting

- Use the PHP version required by the current AVideo release (currently PHP 8.1 or newer), including command-line PHP and required extensions.
- Configure a valid certificate for the public socket hostname.
- Choose a port; the plugin commonly defaults to `2053`.
- Allow the port through the firewall only if browsers connect to it directly. A reverse proxy can instead expose it on normal HTTPS.
- Confirm no other process uses the selected port.

Avoid obsolete PHP 7.4, Ubuntu 16/18, `rc.local`, root crontab and `nohup` recipes from older versions of this page.

### Firewall

The browser must reach the public Socket address. When it connects directly to port `2053`, allow that TCP port through both the hosting firewall and server firewall. When an HTTPS reverse proxy exposes the WebSocket on port `443`, the private Socket port normally does not need to be public.

Opening a port does not start the service. A firewall test succeeds only when a process is listening and every proxy/security layer permits the WebSocket upgrade.

### SSL certificate

An HTTPS AVideo page should use `wss://` for Socket. The certificate must be valid for the exact hostname entered in the browser-facing Socket URL. For example, a certificate for `video.example.com` does not validate `wss://localhost:2053` or another hostname.

The certificate/key files must be readable by the Socket service account but should not become public or world-readable. If a reverse proxy terminates TLS, keep the internal connection private and configure the proxy to forward WebSocket upgrade headers.

### PHP version and command-line extensions

The Socket server runs with command-line PHP, which can load a different `php.ini` and extensions from Apache/PHP-FPM.

| Check | Why it matters |
| --- | --- |
| `php -v` | Confirms the CLI version is supported by the current AVideo release |
| `php --ini` | Shows which CLI configuration files are loaded |
| Run as the service user | Proves that the same account can read plugin/config/certificate files |
| Plugin server test | Reveals missing PHP extensions and startup errors |

| Requirement | How to recognize a correct setup |
| --- | --- |
| PHP command line | `php -v` shows the supported PHP version and the command runs as the intended service user |
| Plugin files | `plugin/YPTSocket/server.php` and `test.php` exist in the installed AVideo path |
| Listening port | Only one intended process uses the configured port, commonly `2053` |
| Public DNS | The socket hostname resolves to the server or proxy that accepts browser connections |
| TLS certificate | The certificate is valid for that exact public hostname and includes its chain |
| Firewall/proxy | The selected path/port permits WebSocket upgrades, not only ordinary web pages |
| AVideo setting | The browser-facing URL uses `wss://` when the website uses HTTPS |

## Test the server and client with one paste

This diagnostic starts the Socket server for up to 20 seconds, runs the included test, shows the startup log, and then stops the temporary process. It does not replace a permanent service.

```bash
bash <<'AVIDEO_SOCKET_TEST'
set -u
LOG_FILE="$(mktemp)"
sudo -u www-data timeout 20s php /var/www/html/AVideo/plugin/YPTSocket/server.php >"$LOG_FILE" 2>&1 &
SERVER_PID=$!
sleep 3
sudo -u www-data php /var/www/html/AVideo/plugin/YPTSocket/test.php || true
wait "$SERVER_PID" || true
echo "--- Socket startup log ---"
cat "$LOG_FILE"
rm -f "$LOG_FILE"
AVIDEO_SOCKET_TEST
```

Replace `www-data` with the service account used by your installation and change the path if AVideo is installed elsewhere.

### What a successful test means

A successful connection message means the temporary Socket server accepted the included test client. It does not yet prove that a visitor's browser can reach the public `wss://` address through DNS, firewall, certificate, and proxy.

| Test behavior | Meaning |
| --- | --- |
| Server starts and the included test succeeds | PHP, plugin files, local port, and basic local connection work |
| Server starts but the included test fails | Compare the configured host/port/certificate with the test and read the startup log |
| Server immediately exits | The startup log normally identifies a PHP error, missing file/extension, permission problem, or occupied port |
| Local test works but browser fails | Concentrate on public DNS, TLS, firewall, reverse proxy, CDN, and the browser console |

## Run as a managed service

Use systemd, Docker Compose or your hosting platform's process supervisor. A systemd unit should define the non-root user, AVideo working directory, absolute PHP/script path, restart policy and dependency on network/mounts. Do not copy a unit blindly: PHP path, user, certificates and writable paths vary.

After creating a unit, verify it with `systemctl status` and `journalctl`; make sure only one Socket process is listening. A service manager provides logs and controlled restarts and avoids duplicate processes after reboot.

### Create a systemd service with one paste

This example asks for the AVideo directory and service account, verifies the Socket server file and PHP path, creates a dedicated unit, and shows its status. Use it only on a systemd-based Linux server, not inside a container that already has its own supervisor.

```bash
bash <<'AVIDEO_SOCKET_SERVICE'
set -euo pipefail
read -r -p "AVideo directory [/var/www/html/AVideo]: " AVIDEO_DIR
AVIDEO_DIR="${AVIDEO_DIR:-/var/www/html/AVideo}"
read -r -p "Socket service account [www-data]: " SOCKET_USER
SOCKET_USER="${SOCKET_USER:-www-data}"
AVIDEO_DIR="$(readlink -f -- "$AVIDEO_DIR")"
SERVER_SCRIPT="$AVIDEO_DIR/plugin/YPTSocket/server.php"
PHP_BIN="$(command -v php)"
id "$SOCKET_USER" >/dev/null 2>&1 || { echo "Stop: user $SOCKET_USER does not exist." >&2; exit 1; }
test -f "$SERVER_SCRIPT" || { echo "Stop: $SERVER_SCRIPT does not exist." >&2; exit 1; }
test -x "$PHP_BIN" || { echo "Stop: command-line PHP was not found." >&2; exit 1; }
sudo tee /etc/systemd/system/avideo-socket.service >/dev/null <<UNIT
[Unit]
Description=AVideo real-time Socket server
After=network-online.target
Wants=network-online.target

[Service]
Type=simple
User=$SOCKET_USER
WorkingDirectory=$AVIDEO_DIR/plugin/YPTSocket
ExecStart=$PHP_BIN $SERVER_SCRIPT
Restart=on-failure
RestartSec=3

[Install]
WantedBy=multi-user.target
UNIT
sudo systemctl daemon-reload
sudo systemctl enable --now avideo-socket.service
sudo systemctl --no-pager --full status avideo-socket.service
AVIDEO_SOCKET_SERVICE
```

If it fails, use `sudo journalctl -u avideo-socket.service --since '10 minutes ago' --no-pager`. Do not create a second cron/`nohup` startup method while this service is enabled.

## Browser and TLS checks

An HTTPS page normally requires `wss://`, not insecure `ws://`. The certificate must match the hostname the browser uses; a certificate for `video.example.com` will correctly fail when tested as `wss://localhost`.

If a CDN/proxy is in front, confirm it supports WebSocket upgrade on the selected hostname/port and forwards `Upgrade`/`Connection` headers. Do not disable peer/name verification as a permanent workaround.

## Common problems

**Connection refused:** no process is listening, the wrong port is configured, or firewall/proxy blocks it.

**TLS handshake/name error:** use the public hostname covered by the certificate and provide a complete certificate chain.

**Works locally but not in browser:** check public DNS, port exposure, proxy WebSocket support and browser console/network errors.

**Address already in use:** identify the listening process before stopping anything. A duplicate Socket service may already be running.

**Stops after logout/reboot:** it was started interactively. Configure a service manager instead of `nohup` or `@reboot` cron.

**High concurrency:** measure file-descriptor, memory and network use and tune the operating system/service limits based on load tests; do not assume a fixed viewer threshold.

**Which address do I enter in AVideo?** Use the public hostname and port that viewers' browsers can reach. Do not enter `localhost` unless the browser itself runs on that same host, which is not the normal public-site setup.

**Can I use an ordinary HTTPS proxy?** Yes, when it supports WebSocket upgrade and forwards the required headers to the Socket service. The public URL can use normal HTTPS/WSS while the internal service uses a private port.

**Why do I see two Socket processes?** A manual test and a managed service may both be running, or two startup methods may be enabled. Identify their parent/service before stopping anything, then keep only the chosen service manager.

**Does the Socket plugin replace the Live server?** No. Socket carries real-time application messages. RTMP/WebRTC ingest and HLS/WebRTC video delivery are separate services.

When asking for help, include the configured public socket URL/port, service status, first startup error and browser WebSocket error. Remove cookies, session IDs and private keys.

## Related real-time plugins

| Plugin | Added value |
| --- | --- |
| [Chat2](Chat2-Plugin) | Adds real-time chat, polls, and audience interaction. |
| [Notifications](Notifications-Plugin) | Sends supported push, e-mail, and browser notices. |
| [YPTSocket](YPTSocket-Plugin) | Documents the WebSocket component used by this service. |
