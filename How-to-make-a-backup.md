Basically, you need to back up your database and the videos directory.

## File and folder locations

1. Usually the videos directory is the `/var/www/html/AVideo/videos`
1. You can find your database details inside your `/var/www/html/AVideo/videos/configuration.php` file

## Backup Details

1. You Must Backup the **videos directory** and the **database**, the software you can get it again from GitHub and the paid plugins you can download again from the [marketplace site](https://youphp.tube/marketplace/)
1. It is a good idea after the backup is complete to copy the files somewhere outside your server. you can do it on your local computer or another hard drive or another server.
1. In case you use some external storage like S3 or B2 or FTP or the [AVideo-Storage](https://github.com/WWBN/AVideo/wiki/Storage-Options#3-avideo-storage) you also need to back up its files. in case you use the YPTStorage just backup its videos directory. See about [storage options here](https://github.com/WWBN/AVideo/wiki/Storage-Options)
1. To restore, just overwrite the videos directory (maybe you need to change the configuration.php file) and restore your MySQL database.

> Note, the videos/cache directory does not need to be backed up, you can secure delete it before backing it up.

# Tools to backup

We offer a couple of tools to help you with that.

## Backup Plugin

The Backup plugin will zip the videos directory file, so it will back up all the video types, and also extract your database, and will save in a subdirectory in your plugin.
you can use this subdirectory to be synced to another server, to make sure in case of an incident you will be able to recover your data.

## Clone Site Plugin

If you are not using the VideoHLS you can use the (Clone Site Plugin)[https://github.com/WWBN/AVideo/wiki/Clone-Site-Plugin]
