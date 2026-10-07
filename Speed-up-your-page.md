# Speed up your AVideo site

Ways to make pages load faster and handle more visitors. The first ones are done in the browser; the server tuning at the end needs server access.

Caching makes pages faster, but visitors may see changes a little later. For example, a video you just uploaded appears at once in **My videos**, but can take a moment to appear on the home page.

# Enable Cache Plugin

Normally the server builds every page from scratch for each visit. The **Cache** plugin saves built pages for a while and serves the saved copy, which is much faster. Enable it in **Plugins** (it is free and included in AVideo).

# Disable the Audit Plugin

The **Audit** plugin records changes made on the site (who changed what). It adds work to every change. If you do not need that record, disable it in **Plugins**.

# Enable a CDN

A CDN keeps copies of your videos and images in many places around the world, so viewers download them from a nearby server and your server does less work. See [CDN Plugin](CDN-Plugin).

# Optimize First Page Video Display

Fewer videos on the home page means a faster home page.

## 1. **Reduce Video Count:**

Instead of showing 12 videos in each section (categories, trending, latest added...), show 6. Change it in the parameters of your home page plugin (**Gallery** or **YouPHPFlix2**): **Plugins**, button **Edit parameters** on that plugin.

![image](https://github.com/WWBN/AVideo/assets/18009293/4bcc0a00-2fdf-4153-859c-b38833ac6eb0)
![image](https://github.com/WWBN/AVideo/assets/18009293/1026ba2f-f42b-4c8b-9b8e-04761e00da1c)

### Total Columns in Gallery

In the Gallery plugin you can change the number of video columns. Choose a number that divides 12 (1, 2, 3, 4, 6 or 12): the page layout is based on a 12-column grid.

![image](https://github.com/WWBN/AVideo/assets/18009293/2100eee0-a3f9-4265-a096-19f98c70ad72)

## 2. **Limit Sections Displayed:**

Show only the sections you really need (for example "Trending", "Most Watched", "Latest Added") and turn off the others in the same plugin parameters.

![image](https://github.com/WWBN/AVideo/assets/18009293/0f30656e-8b15-4420-9a0a-d147c2acea82)

![image](https://github.com/WWBN/AVideo/assets/18009293/792dd5bd-44ba-4baf-90a5-f7b8039f519f)

# Tuning Your Apache Server

**Advanced (server access needed).** Make a backup of any configuration file before you change it.

## Apache2Buddy

Apache2Buddy is a third-party script that looks at your Apache memory use and RAM and suggests a safe `MaxRequestWorkers` value. Download it, then run it:

```bash
curl -sL https://raw.githubusercontent.com/richardforth/apache2buddy/master/apache2buddy.pl -o ~/apache2buddy.pl
sudo perl ~/apache2buddy.pl
```

AVideo on Ubuntu uses Apache with mod_php, which uses the "prefork" settings in `/etc/apache2/mods-available/mpm_prefork.conf`. Apply the values Apache2Buddy recommends for **your** server. Too high a value can make the server run out of memory. This is only an example for a large server:

```apache
<IfModule mpm_prefork_module>
    ServerLimit             1500
    StartServers            5
    MinSpareServers         5
    MaxSpareServers         10
    MaxRequestWorkers       1500
    MaxConnectionsPerChild  0
</IfModule>
```

Then check and apply:

```bash
sudo apache2ctl configtest && sudo systemctl restart apache2
```

[More details](https://www.linode.com/docs/web-servers/apache-tips-and-tricks/tuning-your-apache-server/)

## MySQLTuner script.

MySQLTuner is a third-party script that checks your MySQL or MariaDB settings and suggests changes. Download it, then run it:

```bash
curl -sL https://raw.githubusercontent.com/major/MySQLTuner-perl/master/mysqltuner.pl -o ~/mysqltuner.pl
sudo perl ~/mysqltuner.pl
```

Run it after the site has been working for at least a day, so it has real numbers.

Database settings go in the `[mysqld]` section of:

- MySQL on Ubuntu: `/etc/mysql/mysql.conf.d/mysqld.cnf` (restart with `sudo systemctl restart mysql`)
- MariaDB on Ubuntu: `/etc/mysql/mariadb.conf.d/50-server.cnf` (restart with `sudo systemctl restart mariadb`)

If the database does not start after a change, remove the line you added and restart it again. Check the error with `sudo journalctl -u mysql -n 50` (or `-u mariadb`).

## MySQL Configuration Samples

Starting points for a server where the database has most of the memory. If Apache, PHP and FFmpeg run on the same server (the usual small setup), use about half of the `innodb_buffer_pool_size` shown.

| Server RAM | `innodb_buffer_pool_size` | `max_connections` | `thread_cache_size` | `join_buffer_size` |
| --- | --- | --- | --- | --- |
| 8 GB | `5G` | `100` | `10` | `256K` |
| 16 GB | `10G` | `150` | `20` | `512K` |
| 32 GB | `24G` | `250` | `30` | `768K` |
| 64 GB | `48G` | `350` | `40` | `1M` |
| 128 GB | `96G` | `500` | `60` | `2M` |

Example for 8 GB:

```ini
[mysqld]
innodb_buffer_pool_size = 5G
max_connections = 100
thread_cache_size = 10
join_buffer_size = 256K
```

Do not copy old settings from other guides without checking them. For example, `expire_logs_days` no longer exists in MySQL 8.4 (Ubuntu 26.04): with it, MySQL does not start.

# MySQL Binary Log Configuration (When Not Using Replication)

MySQL 8 keeps binary logs by default; they are only needed for replication and point-in-time recovery. If you use neither, you can turn them off to save disk space and some work. Add this line to the `[mysqld]` section of `/etc/mysql/mysql.conf.d/mysqld.cnf` and restart MySQL:

```ini
skip-log-bin
```

If you keep binary logs, limit how long they are kept (2 days in this example):

```ini
binlog_expire_logs_seconds = 172800
```

MariaDB on Ubuntu does not write binary logs unless you enable them, so nothing is needed there.

# YPTSocket

If more than about 1,000 users are connected to the socket server at the same time, install the PHP `event` extension. Without it, the socket server's event loop cannot handle more than about 1,024 open connections. The socket server runs with the command-line PHP, so the extension goes in the CLI configuration:

```bash
sudo apt-get install -y php-dev php-pear libevent-dev libssl-dev pkg-config make
printf '\n\n\n\n\n\n\n\n\n' | sudo pecl install event
PHP_VERSION="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
echo "extension=event.so" | sudo tee "/etc/php/${PHP_VERSION}/cli/conf.d/30-event.ini"
php -m | grep -x event
```

The `printf` line accepts the default answers of the installer. The last command must print `event`. Then restart the socket server (see [YPTSocket plugin](YPTSocket-Plugin)).
