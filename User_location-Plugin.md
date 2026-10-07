# User_Location plugin

User_Location finds the visitor's country (and, for IPv4, region and city) from their IP address, using the IP2Location LITE database. It is free and included in AVideo. Other plugins use it, for example [Video Location Block](Video_Location_Block-Plugin) and [AD_Server_Location](AD_Server_Location-Plugin). It can also choose the site language automatically.

The plugin does nothing until its IP database is imported.

## Install the IP database, Advanced (server access needed)

1. Back up the database first: [How to make a backup](How-to-make-a-backup).
2. Find your database name. Open a terminal on the server (SSH) and run:

   ```bash
   grep mysqlDatabase /var/www/html/AVideo/videos/configuration.php
   ```

   The name is between the quotes.
3. Unzip and import the IPv4 database (replace `your_database_name`). The file is about 200 MB; the import can take several minutes:

   ```bash
   cd /var/www/html/AVideo/plugin/User_Location/install
   sudo unzip -o install.zip
   sudo mysql your_database_name < install.sql
   ```

   If `unzip` is missing, install it with `sudo apt install unzip`. If your MySQL `root` user has a password, use `mysql -u root -p your_database_name < install.sql` instead.
4. Optional, for visitors with IPv6 addresses (country only):

   ```bash
   sudo unzip -o ip2location_db1_ipv6.zip
   sudo mysql your_database_name < ip2location_db1_ipv6.sql
   ```

5. Go to **Admin Panel → Plugins** and turn on **User_Location**.
6. Test: click **TestIP** on the plugin row and enter a public IP address. The country should appear.

The import replaces only the IP2Location tables. You can repeat it after an AVideo update to get a newer copy of the database.

After unzipping, the **Install tables** button on the plugin row runs the same `install.sql`, but with a file this large it can stop before the end; the command line is more reliable.

## Language

**Edit parameters** on the plugin row:

| Option | Default | What it does |
| --- | --- | --- |
| `autoChangeLanguage` | on | Sets the site language automatically on the visitor's first page |
| `useLanguageFrom` | **Detect language from Browser** | Or **Detect language from IP** (from the visitor's country) |

Users can still change the language with the site's language selector.

## Problems

| Problem | What to check |
| --- | --- |
| **TestIP** says "You MUST install IP2Location tables" | Import the database (steps 3 and 5). |
| No country for your own visits | Private and local addresses (your home or office network, `127.0.0.1`) have no country. Test with a public IP. |
| The country is wrong | IP location is an estimate. VPNs, proxies and mobile networks often show another country. |
| No country for IPv6 visitors | Import the IPv6 file (step 4). |
| Behind a CDN, load balancer or proxy, every visitor gets the same country | AVideo sees the proxy's IP instead of the visitor's. The proxy must send the visitor IP in `X-Forwarded-For` or `X-Real-IP`, and AVideo only reads those headers from proxies listed in `videos/configuration.php`, for example `$global['trustedProxies'] = ['203.0.113.10'];` (exact IP addresses, no ranges). Back up the file before editing it. |

Knowing a visitor's IP and country can be personal data. Mention it in your privacy policy.
