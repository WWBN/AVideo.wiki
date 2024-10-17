To ensure the safety and security of your AVideo platform, it is crucial to perform regular backups of your database and videos directory. Below is a detailed guide on how to effectively back up your platform:

## File and Folder Locations

1. **Videos Directory**: Typically located at `/var/www/html/AVideo/videos`.
2. **Database Details**: Found in the `configuration.php` file, which is located at `/var/www/html/AVideo/`.

## Backup Instructions

1. **What to Backup**:
   - Make sure to back up both the **videos directory** and the **database**. You can always re-download the platform software from GitHub, and any paid plugins from the [marketplace site](https://youphp.tube/marketplace/).
   
2. **External Backup Recommendations**:
   - Once the backup is complete, it is recommended to copy the files to a separate, secure location such as a local computer, an external hard drive, or cloud storage.
   - If you are using external storage like **S3**, **B2**, **FTP**, or **AVideo-Storage**, ensure that those files are also backed up.
   - If you use **YPTStorage**, make sure to back up its specific videos directory. For more details, refer to the [storage options documentation](https://github.com/WWBN/AVideo/wiki/Storage-Options).

3. **Restoring Your Platform**:
   - To restore your AVideo platform, simply overwrite the videos directory with your backup files (you may need to adjust the `configuration.php` file) and restore your MySQL database.

   > **Note**: The `videos/cache` directory does not need to be included in your backup. It can be safely deleted before the backup process to save space and reduce backup time.

## Backup Tools

We offer several tools to assist with backing up your AVideo platform:

### 1. Backup Plugin
The **Backup Plugin** automates the backup process by zipping the videos directory and extracting your database, saving everything in a subdirectory within your plugin. You can then sync this subdirectory to another server, ensuring that your data remains recoverable in case of an incident. For more details, see the [Backup Plugin documentation](https://github.com/WWBN/AVideo/wiki/Backup-Plugin).

### 2. Clone Site Plugin
If you are not using **VideoHLS**, you can utilize the **Clone Site Plugin** to create a complete backup of your AVideo platform.

Following these steps and tools will help keep your AVideo platform secure and ensure a quick recovery if needed.