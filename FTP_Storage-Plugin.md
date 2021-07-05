A flexible way to store your files in a different server location, using FTP or SSL-FTP to transmit the files

This plugin is based on this project https://github.com/Nicolab/php-ftp-client

1. hostname: the hostname used to connect to your FTP server
1. username: the username used to connect to your FTP server
1. password: the password used to connect to your FTP server
1. port: the port used to connect to your FTP server
1. path: This is where the FTP script should save the files after login
1. SSL: check if your FTP requires SSL
1. passiveMode: check if your FTP requires the passive mode
1. endpoint: Your endpoint MUST be the FTP URL, the HTTP URL you use to access your files on the FTP server

### More about endpoint

For example, if you have an FTP server and a webserver hosted on the IP 192.168.0.2, and you upload your files to the path: ./myUploadedFiles/, your endpoint will be http://192.168.0.2/myUploadedFiles/

### Important

If your Streamer is hosted using SSL (HTTPS) your FTP endpoint MUST also use SSL