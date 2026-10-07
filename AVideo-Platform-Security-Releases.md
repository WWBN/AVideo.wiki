# Security updates and incident response

This page tells site owners how AVideo security fixes are published, how to report a vulnerability, how to keep a site safe, and what to do if you think your server was attacked.

## Security updates

- AVideo does not publish a separate list of security releases. Security fixes are included in the normal releases, published on GitHub (usually every week): [AVideo releases](https://github.com/WWBN/AVideo/releases). The Encoder has its own releases: [AVideo-Encoder releases](https://github.com/WWBN/AVideo-Encoder/releases).
- Fixes reach the `master` branch first, then the next release.
- **Your site is not updated automatically.** Update the Streamer (main site) and the Encoder yourself, and keep them both current: see [How to update your AVideo platform](How-to-Update-your-AVideo-Platform). Back up first: [How to make a backup](How-to-make-a-backup).
- Paid plugins are distributed separately. Update them from the place you got them.

## Reporting a vulnerability

Do not post an unfixed vulnerability, exploit, private log, password, token or customer data in a public issue. Report it privately:

- on GitHub: [github.com/WWBN/AVideo/security](https://github.com/WWBN/AVideo/security) → **Report a vulnerability**, or
- by e-mail to [developer@streamphp.com](mailto:developer@streamphp.com) (the address in the project's security policy).

Include the AVideo version, the steps to reproduce, what an attacker gains, and remove any secrets.

## Minimum production checklist

- Keep AVideo, the Encoder, plugins, PHP, the database, the web server and the operating system up to date.
- Use HTTPS with a valid certificate: [Why use HTTPS](Why-use-HTTPS), [Redirect HTTP to HTTPS](Redirect-http-to-https).
- Give each administrator their own account with a unique password, and turn on a second sign-in step ([UserOTPLogin](UserOTPLogin-Plugin) or [LoginControl](LoginControl-Plugin)).
- Give staff only the tools they need with the [Permissions](Permissions-Plugin) plugin instead of making them administrators.
- Never expose MySQL/MariaDB or Memcached to the internet. Open only the ports your site, live server and sockets need.
- Keep secrets private: `videos/configuration.php` (database password and site settings) and, for Docker installs, `.env`.
- Never use `chmod 777`. Give the web server write access only where AVideo needs it (for example the `videos` folder).
- Back up the database, the `videos` folder and your configuration, and test that you can restore them.
- Check regularly for unknown administrators, unexpected file changes, high CPU use and low disk space.

## Things AVideo already does

- **Failed sign-ins:** after 10 wrong passwords for one account from one IP address, or 100 from one IP address, within 15 minutes, AVideo refuses further attempts for a while ("Too many failed login attempts. Try again later."). See [Reset a password](Reset-a-Password).
- **Behind a proxy or CDN:** AVideo uses the visitor IP from `X-Forwarded-For` / `X-Real-IP` only for proxies listed in `$global['trustedProxies']` in `videos/configuration.php`. Without that, every visitor appears with the proxy's IP, which affects login limits, IP bans and country detection.

## Helpful security-related plugins

| Plugin | What it adds | Important limit |
| --- | --- | --- |
| [UserOTPLogin](UserOTPLogin-Plugin) | 6-digit codes from an authenticator app at sign-in | Each user can skip it; set it up on administrator accounts |
| [LoginControl](LoginControl-Plugin) | Login history, e-mail confirmation of new devices, PGP 2FA, single-device login | E-mail confirmation needs working e-mail |
| [User_Controll](User_Controll-plugin) | Ban users and IP addresses, upload limits | Banning a shared IP blocks everyone behind it |
| [Audit](Audit-Plugin) | Records every database change with user and IP | The records contain sensitive data and grow fast |
| [SecureVideosDirectory](SecureVideosDirectory-Plugin) | Blocks direct access to video files | It is not DRM |
| [MaintenanceMode](MaintenanceMode-Plugin) | Closes the site to visitors during maintenance | It does not isolate a compromised server |

[WebAuthnLogin](WebAuthnLogin-Plugin) is experimental and does not protect accounts yet.

## File ownership and permissions

There is no single ownership command that fits every installation. Before changing anything:

1. Find the user that runs PHP (on Ubuntu with Apache, `www-data`).
2. Compare with a file and folder that work in the same installation.
3. Give write access only to the folders that need it (such as `videos`).
4. Write down the old values so you can restore them.

Changing ownership of everything recursively can break updates or make an attack easier.

## If you suspect compromise

Do not just delete the first suspicious file and carry on.

1. Take the site offline (or block public traffic) while keeping your own access.
2. Make a copy of the server (snapshot) and note the time, running processes and changed files.
3. From a clean computer, change every password and key: hosting, SSH, database, AVideo administrators, SMTP, API keys, storage and payment accounts.
4. Compare your files with a clean copy of the **same** AVideo version, including plugins.
5. Read the web server, AVideo and system logs to find how the attacker got in.
6. If you cannot be sure the server is clean, rebuild it and restore only data you have checked.
7. Fix the weakness (usually: update) before going back online.
8. Inform affected users or authorities if the law of your country requires it.

### Read-only checks, Advanced (server access needed)

These commands only show information; they change nothing. Open a terminal on the server (SSH). Change `/var/www/html/AVideo` if AVideo is installed elsewhere.

```bash
cd /var/www/html/AVideo
# Files that differ from the official version (if git reports "dubious ownership",
# run it as the folder owner, for example: sudo -u www-data git status --short)
git status --short
# PHP files changed in the last 7 days
find . -type f -name '*.php' -mtime -7 -not -path './vendor/*' -not -path './node_modules/*'
# PHP files inside the videos folder
find videos -type f -name '*.php'
# Processes using the most CPU
ps aux --sort=-%cpu | head -20
# Network services listening on this server
sudo ss -lntup
```

How to read the results:

- `videos/configuration.php` is created by the installer and is expected. `videos/standalone.configuration.php` exists only on a server you set up as a standalone FFmpeg/live helper. Any other PHP file in `videos` should be investigated.
- Files you changed yourself also appear in `git status`. A changed file is not automatically malicious; compare it with the official version.

### What to check first

| Report | Check first |
| --- | --- |
| Unknown administrator | The users list, [Audit](Audit-Plugin) records, and who could create administrators |
| Server suddenly uses high CPU | The process name, path and owner, scheduled tasks (`crontab -l`), recently changed files |
| Unexpected redirect or advertisement | Custom CSS/JavaScript in the site settings, theme and plugin files, CDN rules |
| New PHP file in the `videos` folder | Keep a copy for analysis, do not run it, and find how it was uploaded |
| Many failed sign-ins | Source IPs, targeted accounts, and whether passwords were reused elsewhere |
| Files change again after you replace them | Scheduled tasks, startup services, stolen passwords, another compromised account |

## About historical incidents

On **October 26, 2017**, AVideo (then YouPHPTube) installations were attacked and a cryptocurrency miner (`xmrig`) and malicious PHP files were placed in the `videos` folder. The cleanup commands published then are not a reliable check today. Any very old installation still online should be treated as high risk, backed up for evidence and moved to a current version.

## Common questions

**Is every modified file malware?** No. Updates, your own changes and generated files also create differences. Find out who changed the file, when, and how it differs from the same official version.

**Is deleting a miner or a suspicious PHP file enough?** No. The attacker may have other ways back in and may still have passwords. Follow the steps in [If you suspect compromise](#if-you-suspect-compromise).

**Should I use `chmod 777` when uploads fail?** No. Find the web server user and give it write access only to the folder that needs it.

**Can a CDN or firewall make the server completely secure?** No. They reduce unwanted traffic, but updates, strong passwords, private secrets, monitoring and backups are still needed.

For paid help, contact [developer@streamphp.com](mailto:developer@streamphp.com). Remove passwords and private data from logs before sending them.
