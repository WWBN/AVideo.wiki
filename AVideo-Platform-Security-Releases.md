# AVideo security and incident response

This page is an operational checklist, not a complete security guarantee. Security depends on AVideo, its plugins, the operating system, web server, database, Encoder, live server, CDN and administrator practices.

## Minimum production checklist

- Keep AVideo, plugins, PHP, the operating system and other services on supported versions.
- Use HTTPS with a valid certificate and redirect public HTTP traffic appropriately.
- Use unique passwords and least-privilege accounts for administrators, databases, SMTP and integrations.
- Enable multi-factor authentication where available.
- Expose only required ports; never expose MySQL/MariaDB or Memcached to the public internet.
- Store secrets outside public pages and repositories. Protect `.env` and `videos/configuration.php`.
- Give the web server write access only where the application actually requires it. Never use `chmod 777` as a fix.
- Back up databases, media, configuration and custom code, and test restoration.
- Monitor failed logins, unexpected administrators, changed files, error logs, disk use and CPU use.
- Follow the release channel supplied with your AVideo download and review each release before updating.

See [Why use HTTPS](Why-use-HTTPS), [How to update](How-to-Update-your-AVideo-Platform) and [How to make a backup](How-to-make-a-backup).

## Security best practices explained

### 1. Keep every component updated

Updating only the AVideo folder is not enough. A production service also depends on plugins, PHP, Composer/vendor libraries, the database, Apache/Nginx, FFmpeg, the Encoder, the live server, Docker images when used, and the operating system.

| Component | Why an update matters | Safe habit |
| --- | --- | --- |
| AVideo and Encoder | Fixes application bugs and security weaknesses | Read release notes, back up, update both compatible components, run database updates, and test |
| Plugins/themes | A plugin can process logins, payments, uploads, or private data | Inventory versions/licenses and update only from the trusted source |
| PHP/web server/database | These services parse requests and store important data | Use supported packages and schedule maintenance instead of postponing indefinitely |
| FFmpeg/import tools | They process complex files received from users or providers | Keep supported versions and limit which accounts can submit work |
| Operating system/container images | Supplies libraries, certificates, and network services | Apply security updates and retire end-of-life images/releases |

Use [Update AVideo Safely](How-to-Update-your-AVideo-Platform). Normally, update both Git checkouts with `git pull`. If tracked local modifications block the update, back up first and use the documented reset procedure to discard them and restore the official remote files.

### 2. Use HTTPS everywhere users send secrets

HTTPS protects passwords, cookies, payment/session data, API calls, WebSocket connections, and media tokens while they travel between the user and server. A valid certificate must cover the exact public hostname and include a complete trust chain.

An HTTPS home page is not enough if an iframe, API, media playlist, WebSocket, or callback still uses HTTP. Browsers may block mixed content, and unencrypted internal/public routes can expose credentials. See [Redirect HTTP to HTTPS](Redirect-http-to-https) and [Why use HTTPS](Why-use-HTTPS).

### 3. Use strong accounts and least privilege

- Give each operator a separate account so actions can be attributed and access can be removed individually.
- Use a unique password that is not reused on e-mail, hosting, or another website.
- Enable OTP/WebAuthn or another supported second factor for administrators.
- Use [Permissions](Permissions-Plugin) when a staff member needs only moderation or another limited task.
- Keep one tested recovery method that does not depend on an outside social-login provider.
- Remove or disable accounts immediately when a staff relationship ends.

Never give full administrator access merely to let someone upload a video or approve one item.

### 4. Protect the database and secrets

The database normally needs a dedicated AVideo account with access only to the AVideo database. It should not use a public example password or global administrative privileges. MySQL/MariaDB should listen only on the private interface/network required by the application, not on the public internet.

Treat these as secrets:

| Secret | What exposure can allow |
| --- | --- |
| `videos/configuration.php` or `.env` | Database access, paths, service settings, and other private configuration |
| Administrator/session cookie | Acting as the signed-in administrator until the session is revoked/expires |
| API secret/token | Server-to-server API actions allowed by that credential |
| Stream key | Broadcasting into another user's channel/event |
| SMTP password | Sending mail as the configured account and possibly accessing more mail services |
| Storage/CDN credentials | Reading, changing, or deleting hosted media depending on the permission scope |
| Payment/webhook secret | Forging or intercepting payment-related callbacks depending on the integration |

Do not paste complete configuration files, cookies, tokens, or private URLs into public tickets.

### 5. Protect uploaded and generated files

User-controlled upload paths must not become a place where the web server executes arbitrary PHP/scripts. Keep application source separate from media where the deployment permits, block directory listing, and investigate unexpected executable files under upload/media storage.

[SecureVideosDirectory](SecureVideosDirectory-Plugin) helps authorize local media delivery. It does not turn HLS/MP4 into DRM and does not replace correct filesystem/web-server rules.

### 6. Harden the server and network

| Area | Beginner-friendly rule |
| --- | --- |
| Firewall | Allow only the ports that the real website, live, WebRTC, Socket, and administration design needs |
| SSH | Restrict who can connect, protect keys/accounts, and do not expose passwordless privileged access |
| Database/cache | Keep database and Memcached/Redis-style services private unless a documented protected network requires them |
| Services | Disable packages and daemons the server does not use |
| Logs | Keep enough history to investigate, but protect personal data and secrets contained in logs |
| Backups | Store a recoverable copy away from the live server and test restoration |
| Monitoring | Alert on downtime, low disk/inodes, high CPU, failed jobs, certificate expiry, and unusual administrator activity |

Changing a service to an unusual port is not a substitute for authentication, updates, and firewall restrictions.

### 7. Review security regularly

| Frequency | Simple review |
| --- | --- |
| Daily/automatic | Availability, certificate, free disk/inodes, failed encoding/live jobs, and backup result |
| Weekly | Unknown administrators, failed logins, unusual CPU/network use, recent file changes, and error logs |
| Before an update | Backup, current versions, local changes, plugin compatibility, and rollback plan |
| After staff/provider changes | Remove access and rotate credentials that person/provider could know |
| After a suspected incident | Preserve evidence, isolate, rotate from a clean device, rebuild when integrity is uncertain |

## Helpful security-related plugins

| Plugin | What it adds | Important limit |
| --- | --- | --- |
| [SecureVideosDirectory](SecureVideosDirectory-Plugin) | Helps prevent direct access to protected video files | It does not replace operating-system updates or correct file permissions |
| [Audit](Audit-Plugin) | Adds application activity/audit information useful for review | Logs must be protected, monitored, and retained appropriately |
| [WebAuthn Login](WebAuthnLogin-Plugin) | Adds modern security-key/passkey-style login support when configured | Keep a tested account-recovery process |
| [User OTP Login](UserOTPLogin-Plugin) | Adds a supported one-time-password second factor for eligible accounts | Protect recovery codes/secrets and test administrator recovery before enforcement |
| [Login Control](LoginControl-Plugin) | Adds control around login behavior | Review settings carefully to avoid locking out legitimate administrators |
| [Maintenance Mode](MaintenanceMode-Plugin) | Limits normal public use during incident work or risky maintenance | It does not isolate a compromised server from the network |

## File ownership and permissions

There is no safe ownership command that fits every installation. A package deployment, Git checkout, Docker bind mount and shared-hosting account can require different owners and groups. Before changing anything:

1. Identify the account running PHP/web requests.
2. Compare a working file and directory in the same installation.
3. Grant write access only to the data/cache/upload paths that require it.
4. Keep application source read-only to the web process when your deployment permits.
5. Record the previous values so they can be restored.

Recursive ownership changes can break Git updates, expose licensed files or make an intrusion easier.

## If you suspect compromise

Do not immediately delete the first suspicious file and declare the server clean.

1. Isolate the host from public traffic while preserving administrator access.
2. Take a snapshot or forensic copy and record the time, processes, connections and changed files.
3. Rotate credentials from a known-clean device: hosting, SSH, database, AVideo admins, SMTP, API keys and payment webhooks.
4. Compare the installation with a clean checkout of the **same version**, including plugins and dependencies.
5. Review web-server, authentication, AVideo, database and system logs to find the entry point and persistence.
6. Rebuild from a trusted base when integrity cannot be established; restore only inspected data.
7. Patch the original weakness before returning the service to production.
8. Notify affected users or authorities when applicable to your jurisdiction and data.

The current repository legitimately contains both `videos/configuration.php` and `videos/standalone.configuration.php`. File names alone do not prove compromise. Conversely, malware may use an innocent-looking name. Compare hashes/content and investigate how a change occurred.

Useful read-only checks include:

```bash
bash <<'AVIDEO_SECURITY_REVIEW'
set -u
cd /var/www/html/AVideo || exit 1
echo "--- Git changes ---"
git status --short
git diff --stat
echo "--- PHP files changed in the last 7 days ---"
find . -type f -name '*.php' -mtime -7 -print
echo "--- PHP files inside videos ---"
find videos -type f -name '*.php' -print 2>/dev/null || true
echo "--- Highest CPU processes ---"
ps aux --sort=-%cpu | head -20
echo "--- Listening network services ---"
ss -lntup 2>/dev/null || netstat -lntup 2>/dev/null || true
AVIDEO_SECURITY_REVIEW
```

Change the first path when AVideo is installed elsewhere. This block only collects information; it does not remove anything. Local/custom files will appear in comparisons and are not automatically malicious. The configuration files expected by your exact installation must be compared with a known-good copy. Avoid running cleanup commands copied from an old incident report against a current server.

### What to review when users report suspicious behavior

| Report | Check first |
| --- | --- |
| Unknown administrator | User list, audit/login history, database records, and who had permission to create admins |
| Server suddenly uses high CPU | Process command/path/owner, network connections, scheduled tasks, and recently changed files |
| Unexpected redirect or advertisement | Custom JavaScript, theme/plugin files, browser extensions, proxy/CDN rules, and modified PHP files |
| New PHP file under media/upload storage | Preserve it for analysis, compare with a clean release, and investigate the upload path; do not execute it |
| Repeated failed logins | Source patterns, affected accounts, exposed endpoints, password reuse, and rate-limit/login controls |
| Files change again after replacement | Scheduled tasks, startup services, stolen credentials, writable source directories, and another compromised account/host |

## Reporting a vulnerability

Do not post an unpatched vulnerability, exploit, private log, access token or customer data in a public issue. Use the repository's current private security-reporting channel when available, or contact the project maintainers privately. Include the affected version, prerequisites, reproducible steps and impact, with secrets removed.

For ordinary configuration help, use [professional support](mailto:developer@streamphp.com), but sanitize logs first.

## About historical incidents

Very old AVideo/YouPHPTube installations were targeted by uploaded cryptocurrency miners and malicious PHP files. The former security page recorded a critical miner-injection incident dated **October 26, 2017**. That date is retained as historical context, not as a complete release/security timeline.

Exact filenames and cleanup commands from those incidents are not a reliable modern detection method. Any internet-facing legacy installation should be treated as high risk, isolated, backed up for evidence and migrated to a supported release.

## Common questions

### Is every modified file malware?

No. Updates, custom work, generated files, permissions, and local configuration can create legitimate differences. Determine who changed the file, when, how it differs from the same trusted version, and whether the web server should be able to write there.

### Is deleting a miner or suspicious PHP file enough?

No. The attacker may have other persistence and may still hold credentials. Preserve evidence, find the entry point, rotate credentials from a clean device, patch the weakness, and rebuild from trusted sources when integrity is uncertain.

### Which PHP files are allowed in the videos directory?

Do not decide from a filename list copied from another release. This repository can legitimately include configuration PHP files. Compare your installation with a clean checkout of the same version and investigate every unexpected difference.

### Should I use `chmod 777` when uploads fail?

No. It grants more write access than necessary and can turn another weakness into a server compromise. Identify the web-service user and grant only the specific data path and access required.

### Can a CDN or firewall plugin make the server completely secure?

No single layer can do that. A CDN/WAF can reduce unwanted traffic, while AVideo and server updates, least privilege, protected secrets, monitoring, and recoverable backups remain necessary.
