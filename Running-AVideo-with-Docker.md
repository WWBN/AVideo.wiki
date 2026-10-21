# Running AVideo with Docker Compose

The AVideo repository includes a Docker Compose setup that runs the main site, its own Encoder, a live server, two databases and a cache. Docker makes the installation repeatable, but you still need a domain, HTTPS, backups and updates, exactly like a normal server.

If you prefer a normal (non-Docker) server, see [Install AVideo on Ubuntu](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform).

## What the stack runs

| Service (`docker compose ps`) | What it does |
| --- | --- |
| `avideo` | The AVideo site (Apache + PHP). The Encoder is installed inside it, at `https://your-domain.com/Encoder/`. It also runs the scheduled tasks (cron) and the socket server. |
| `live` | NGINX with the RTMP module, for live streaming |
| `database` | MariaDB database of the site |
| `database_encoder` | MariaDB database of the Encoder |
| `memcached` | Stores PHP sessions |

phpMyAdmin is in a separate file, `docker-compose-phpmyadmin.yml`, and is **not** started by the commands below. Never expose it to the internet.

## Before you start

- A Linux server with Docker and the Docker Compose plugin (`docker compose version` must work).
- For a real HTTPS certificate: a domain whose DNS A record points to the server, and ports **80** and **443** open.
- Enough disk space for your videos.
- The AVideo files: `git clone https://github.com/WWBN/AVideo.git`, then `cd AVideo`. Run every command below from that folder.

## Step 1: Create and edit `.env`

```bash
cp -n env.example .env
nano .env
```

`cp -n` never overwrites an existing `.env`. Change at least these values:

| Variable | Default in `env.example` | What to set |
| --- | --- | --- |
| `SERVER_NAME` | `localhost` | Your domain, for example `video.example.com` (no `https://`, no `/`) |
| `CONTACT_EMAIL` | `your_email@example.com` | Your email |
| `SYSTEM_ADMIN_PASSWORD` | empty | A strong password for the `admin` user |
| `DB_MYSQL_PASSWORD` | `avideo` | A strong, unique database password |
| `WEBSITE_TITLE` | `Your Website Title` | Your site name |
| `MAIN_LANGUAGE` | `en` | The site language, for example `en_US` |
| `CPUS_LIMIT` / `MEMORY_LIMIT` | `4` / `16G` | Lower them if your server is smaller |

Set the database password **before the first start**. The databases are created with it on the first start only; changing it later in `.env` does not change the databases and breaks the connection.

Never publish `.env`: it contains your passwords.

Other variables (normally keep the defaults):

| Variable | Default | Meaning |
| --- | --- | --- |
| `HTTP_PORT` / `HTTPS_PORT` | `80` / `443` | Website ports |
| `SOCKET_PORT` | `2053` | Socket server port |
| `NGINX_RTMP_PORT` | `1935` | Where OBS and other broadcasters send live streams |
| `NGINX_HTTP_PORT` / `NGINX_HTTPS_PORT` | `8080` / `8443` | Live server web ports |
| `CREATE_TLS_CERTIFICATE` | `yes` | Create a certificate at start (see below) |
| `RUN_CERTBOT` | `auto` | `auto`: request a Let's Encrypt certificate when `SERVER_NAME` is a real domain. `no`: never. |
| `TLS_CERTIFICATE_FILE` / `TLS_CERTIFICATE_KEY` | `/etc/apache2/ssl/localhost.crt` / `/etc/apache2/ssl/localhost.key` | Where the self-signed certificate is created |
| `DB_MYSQL_HOST` / `DB_MYSQL_NAME` / `DB_MYSQL_USER` | `database` / `avideo` / `avideo` | Database connection inside Docker |
| `NETWORK_SUBNET` | `172.21.1.0/24` | Internal Docker network. Change it only if it conflicts with another network. |

The stack also publishes port `3000` (WebRTC). The databases and memcached are not published.

## Step 2: Start

```bash
docker compose up -d --build
docker compose ps
docker compose logs -f avideo
```

The first start takes a while: it builds the images, installs the site and the Encoder, and creates both databases. Press `Ctrl+C` to stop watching the logs; the stack keeps running.

Then open `https://your-domain.com/` and sign in as `admin`.

**HTTPS:** at start, the `avideo` service creates a self-signed certificate. When `SERVER_NAME` is a real domain (not `localhost` and not an IP address), it then requests a free Let's Encrypt certificate and redirects `http://` to `https://`. This works only if the domain points to the server and ports 80 and 443 are open. With `SERVER_NAME=localhost` the browser shows a certificate warning; that is fine only for local tests.

**Admin password:** if `SYSTEM_ADMIN_PASSWORD` was empty (or the word `password`), a random password was created. Show it with:

```bash
docker compose exec avideo cat /var/www/html/AVideo/videos/.initial_admin_password.php
```

The password is the text between the quotes. The Encoder administrator uses the same password. After you sign in and change it, delete the file:

```bash
docker compose exec avideo rm /var/www/html/AVideo/videos/.initial_admin_password.php
```

## Where the data is

Everything you must keep is in the `.compose` folder inside the repository:

| Folder | Contents |
| --- | --- |
| `.compose/db` | Site database files |
| `.compose/db_encoder` | Encoder database files |
| `.compose/videos` | Videos, images and `configuration.php` |
| `.compose/encoder` | The Encoder application and its files |
| `.compose/HLS` | Live stream segments |
| `.compose/letsencrypt` | HTTPS certificates |

Stopping or recreating the containers does not delete these folders. Deleting `.compose` deletes your site.

## Backups

Make database dumps; copying `.compose/db` while the database runs is not a reliable backup:

```bash
docker compose exec -T database sh -c 'mariadb-dump --single-transaction --no-tablespaces -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > avideo-db.sql
docker compose exec -T database_encoder sh -c 'mariadb-dump --single-transaction --no-tablespaces -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > avideo-encoder-db.sql
```

Then copy the two `.sql` files, the folders `.compose/videos`, `.compose/encoder` and `.compose/letsencrypt`, and your `.env` to another computer or storage. Keep them private. See [Back up and restore AVideo](How-to-make-a-backup).

## Everyday commands

| Task | Command |
| --- | --- |
| See which services are running | `docker compose ps` |
| See recent logs | `docker compose logs --tail=200` |
| Restart the site | `docker compose restart avideo` |
| Stop everything (keeps the data) | `docker compose down` |
| Start again | `docker compose up -d` |

## Updating

1. Make a backup (see above).
2. Update the files: `git pull`. If it fails, see the problems below and [Update AVideo](How-to-Update-your-AVideo-Platform).
3. Rebuild and restart: `docker compose build --pull --no-cache avideo live`, then `docker compose up -d`. The `--no-cache` part installs the latest security updates for PHP and the system; with only `--build`, Docker reuses the packages it downloaded the first time.

At every start, the `avideo` service applies pending AVideo database updates automatically. Then open **Plugins**, click any **Update** or **Install tables** button that appears, and test sign-in, playback, an upload and a live test.

The Encoder in `.compose/encoder` is a separate Git checkout: `git pull` in the main folder does not update it. Update it from that folder the same way (see [Update AVideo](How-to-Update-your-AVideo-Platform)).

## Problems

| Problem | What to do |
| --- | --- |
| A port is already in use | Another program uses port 80, 443, 1935, 2053, 3000, 8080 or 8443. Stop that program or change the port in `.env`. |
| A service is "unhealthy" or keeps restarting | Run `docker compose logs --tail=200 avideo` (or the name of that service). Wrong `.env` values and too little memory are common causes. |
| The browser shows a certificate warning | `SERVER_NAME` is `localhost` or an IP address, or Let's Encrypt failed. Check DNS and ports 80/443, run `docker compose restart avideo` and read its logs. |
| The `live` image fails to build with "Unable to locate package libpcre3-dev" | Its base image is now Ubuntu 26.04, which no longer has that package. Run `git pull` to get the latest files and try again; if it still fails, report it on [GitHub issues](https://github.com/WWBN/AVideo/issues). |
| `git pull` says "detected dubious ownership" or "Permission denied" | At the first start the container gives the files to the web server user. Run git as the owner of the folder: `sudo -u "$(stat -c %U .)" git pull` |
| The site cannot connect to the database after editing `.env` | You changed `DB_MYSQL_PASSWORD` after the first start. Put the old value back. |
| The Encoder cannot reach the site | Inside a container, `localhost` is the container itself. Use your public domain. See [Encoder cannot find the Streamer](Encoder-Error-We-could-not-found-your-streamer-site!). |

When asking for help, include `docker compose ps` and the relevant log lines. Remove passwords first and never post `.env`.
