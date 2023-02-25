Open an SSH terminal to your server, once you're logged in to the server, type the following command to stop Nginx:

`sudo /usr/local/nginx/sbin/nginx -s stop`

This command sends a signal to the Nginx process to shut down gracefully.

To start Nginx again, enter the following command:

`sudo /usr/local/nginx/sbin/nginx`

This command starts the Nginx process.

That's it! You've successfully restarted Nginx using an SSH terminal.