# “Error While Sending QUERY Packet” on cPanel

This message is a database connection error, not enough information by itself to justify disabling a cPanel control.

## What to collect

1. The complete error and timestamp
2. The AVideo action that triggered it
3. PHP error log and MySQL/MariaDB log at that time
4. Whether it happens only with large uploads, reports, or long-running tasks
5. Database server connection and packet/timeout limits provided by the host

## What to do

- Ask the cPanel/hosting administrator to check database restarts, connection limits, packet size, timeouts, disk space, and resource limits.
- Do not turn off an unidentified security or resource control globally.
- Do not increase every MySQL limit without identifying which limit was reached.
- If the site is on shared hosting, the provider may need to make the change.

![Example of the cPanel query-packet error](https://user-images.githubusercontent.com/18009293/38157648-3fa3cf70-345f-11e8-9961-b7671119f6d5.png)

See [MySQL Troubleshooting](Mysql-Troubleshooting) and [How to Find Errors](How-to-find-errors-on-AVideo-Platform).
