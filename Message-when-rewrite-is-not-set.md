# "Error. Oops you've encountered an error" (mod rewrite)

AVideo shows this page when Apache does not apply AVideo's `.htaccess` rules:

> **Error. Oops you've encountered an error**
> It appears that either something went wrong or the mod rewrite configration is not correct.

It means one of these:

- the Apache **rewrite** module is not enabled;
- Apache is not allowed to read `.htaccess` files in the AVideo folder (`AllowOverride None`);
- the `.htaccess` file in the AVideo folder is missing.

A server installed with the [Ubuntu guide](How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) already has all of this.

## Fix it

**Advanced (server access needed).**

1. Enable the rewrite module:

   ```bash
   sudo a2enmod rewrite
   ```

2. Allow `.htaccess` in the AVideo folder. Open the Apache site file of your AVideo site (on Ubuntu it is in `/etc/apache2/sites-available/`; if you do not have one, use `/etc/apache2/apache2.conf`):

   ```bash
   sudo nano /etc/apache2/apache2.conf
   ```

   Find the `<Directory /var/www/>` block (or the block for your AVideo folder) and change `AllowOverride None` to `AllowOverride All`:

   ```apache
   <Directory /var/www/>
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```

3. Check the configuration and restart Apache:

   ```bash
   sudo apache2ctl configtest && sudo systemctl restart apache2
   ```

   `configtest` must answer `Syntax OK`. If it shows an error, fix the line it mentions before restarting.

4. Check that the file `.htaccess` exists in the AVideo folder: `ls -la /var/www/html/AVideo/.htaccess`. If it is missing, restore it with `git pull` or from a fresh download.

Reload the site in your browser.

## Not using Apache?

The `.htaccess` rules work only on Apache. On other web servers (for example NGINX with PHP-FPM) you must translate AVideo's `.htaccess` rules to that server's configuration yourself. The Ubuntu guide and the Docker image use Apache.
