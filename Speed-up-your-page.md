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

These examples are for the usual AVideo setup, where **one server runs Apache/PHP, MySQL and FFmpeg**. They split the memory like this:

- about 1/3 for MySQL
- about 1/3 for Apache and PHP
- the rest for FFmpeg (video encoding), the live server and the system. Memory that looks free is not wasted: Linux uses it to keep video files in memory, so they are sent faster.

| Server RAM | `innodb_buffer_pool_size` | `innodb_redo_log_capacity` | `max_connections` | `thread_cache_size` | Apache `MaxRequestWorkers` (about) |
| --- | --- | --- | --- | --- | --- |
| 8 GB | `2G` | `512M` | `100` | `16` | 40 |
| 16 GB | `4G` | `1G` | `150` | `32` | 90 |
| 32 GB | `8G` | `2G` | `250` | `48` | 175 |
| 64 GB | `16G` | `4G` | `400` | `64` | 350 |
| 128 GB | `32G` | `4G` | `750` | `100` | 700 |

How the values were chosen, so you can adapt them:

- `innodb_buffer_pool_size` is the memory where MySQL keeps data and indexes. It is the most important setting. A value larger than your database does not help (see [Check the size of your database](#check-the-size-of-your-database)).
- Each Apache process that runs PHP opens one database connection, so `max_connections` must be higher than Apache `MaxRequestWorkers`: about 50 more, for cron jobs, the socket server and command-line scripts. The Apache column assumes about 60 MB per Apache process; Apache2Buddy shows the real number on your server. If you use a different `MaxRequestWorkers`, change `max_connections` too.
- `innodb_redo_log_capacity` uses disk, not memory. A bigger value helps when there are many writes (for example, video statistics).

`innodb_redo_log_capacity` needs MySQL 8.0.30 or newer (check with `mysql --version`). On MariaDB or an older MySQL, write `innodb_log_file_size` with the same value instead: they do not know `innodb_redo_log_capacity` and do not start with it. On MariaDB, also remove the `skip-log-bin` line: MariaDB does not write binary logs unless you enable them.

Add the lines to the `[mysqld]` section of the file above. If a setting is already in the file, change it there instead of adding it a second time.

### 8 GB RAM

```ini
[mysqld]
# About 3 GB for MySQL; the rest for Apache/PHP, FFmpeg and the system
innodb_buffer_pool_size = 2G
innodb_redo_log_capacity = 512M
max_connections = 100
thread_cache_size = 16
# Turn off binary logs. Remove this line if you use replication (see below)
skip-log-bin
```

### 16 GB RAM

```ini
[mysqld]
# About 5 GB for MySQL; the rest for Apache/PHP, FFmpeg and the system
innodb_buffer_pool_size = 4G
innodb_redo_log_capacity = 1G
max_connections = 150
thread_cache_size = 32
# Turn off binary logs. Remove this line if you use replication (see below)
skip-log-bin
```

### 32 GB RAM

```ini
[mysqld]
# About 10 GB for MySQL; the rest for Apache/PHP, FFmpeg and the system
innodb_buffer_pool_size = 8G
innodb_redo_log_capacity = 2G
max_connections = 250
thread_cache_size = 48
# Turn off binary logs. Remove this line if you use replication (see below)
skip-log-bin
```

### 64 GB RAM

```ini
[mysqld]
# About 20 GB for MySQL; the rest for Apache/PHP, FFmpeg and the system
innodb_buffer_pool_size = 16G
innodb_redo_log_capacity = 4G
max_connections = 400
thread_cache_size = 64
# Turn off binary logs. Remove this line if you use replication (see below)
skip-log-bin
```

### 128 GB RAM

```ini
[mysqld]
# About 40 GB for MySQL; the rest for Apache/PHP, FFmpeg and the system
innodb_buffer_pool_size = 32G
innodb_redo_log_capacity = 4G
max_connections = 750
thread_cache_size = 100
# Turn off binary logs. Remove this line if you use replication (see below)
skip-log-bin
```

Optional: `skip-name-resolve` makes each new connection a little faster, because MySQL stops looking up host names. Use it only if your database users are `'user'@'localhost'` or `'user'@'<IP address>'`, not `'user'@'<host name>'`; otherwise those users cannot log in.

### Database on its own server

If MySQL runs alone on a server (Apache and PHP are on other servers), it can use about 70% of the RAM:

| Server RAM | `innodb_buffer_pool_size` |
| --- | --- |
| 8 GB | `5G` |
| 16 GB | `11G` |
| 32 GB | `24G` |
| 64 GB | `48G` |
| 128 GB | `96G` |

Set `max_connections` to the total `MaxRequestWorkers` of all web servers that use this database, plus 50. Use the other values from the table above.

### Check the size of your database

```bash
sudo mysql -e "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024 / 1024, 1) AS size_gb FROM information_schema.tables WHERE engine = 'InnoDB';"
```

If the result is 1.5 (GB), a `2G` buffer pool already holds all of it. A bigger value only takes memory that Apache and FFmpeg could use. Leave some room for the database to grow, and check again from time to time.

### Old settings to avoid

Do not copy old settings from other guides (or older versions of this page) without checking them:

- `expire_logs_days` no longer exists in MySQL 8.4 (Ubuntu 26.04): with it, MySQL does not start. Use `binlog_expire_logs_seconds` (see below).
- `innodb_log_file_size` and `innodb_log_files_in_group` are replaced by `innodb_redo_log_capacity` in MySQL 8.0.30 and newer.
- `innodb_buffer_pool_instances`: the maximum is 64, and MySQL chooses a good value by itself. Leave it out.
- `join_buffer_size`, `sort_buffer_size` and `binlog_cache_size` are used **per connection**. Large values, multiplied by `max_connections`, can use all the memory. Keep the defaults unless MySQLTuner tells you to change them.

# MySQL Binary Log Configuration (When Not Using Replication)

MySQL 8 keeps binary logs by default; they are only needed for replication and point-in-time recovery. If you use neither, you can turn them off to save disk space and some work. The [samples above](#mysql-configuration-samples) already include this line; if you did not use them, add it to the `[mysqld]` section of `/etc/mysql/mysql.conf.d/mysqld.cnf` and restart MySQL:

```ini
skip-log-bin
```

If you keep binary logs, remove `skip-log-bin` and limit how long they are kept instead (2 days in this example):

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
