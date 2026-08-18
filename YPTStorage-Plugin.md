# YPTStorage plugin

YPTStorage connects AVideo to one or more self-managed [AVideo Storage](https://github.com/WWBN/AVideo-Storage) servers.

# Saving your encoded videos on the storage automatically

First, you need to install the plugin and click on the **Default Storages** button

![image](https://user-images.githubusercontent.com/18009293/99094498-a9e9a480-25b2-11eb-98af-4d200e22602e.png)

then you will see a page where you can choose the rules for your uploads

![image](https://user-images.githubusercontent.com/18009293/99094559-bcfc7480-25b2-11eb-96ae-49255bc2ebf4.png)

# Move All Videos to Storage

In this guide, we will explain how to use the `moveAllVideosToStorage.php` script. This script is instrumental in migrating all of your videos to the storage. It will conveniently skip any video already present in the storage.

**Location:** By default, you can find this script at `/var/www/html/AVideo/plugin/YPTStorage/tools/moveAllVideosToStorage.php`. However, this might vary based on your specific installation.

**Prerequisites:** This script requires the YPTStorage plugin version 4.6 or higher to function correctly.

## Using the `moveAllVideosToStorage.php` script

To execute this script, you will need to use the command line interface (CLI). Please follow these steps:

1. Open your terminal or command line interface.

2. Navigate to the directory where the script is located using the `cd` command. For example:

    ```
    cd /var/www/html/AVideo/plugin/YPTStorage/tools/
    ```

3. Once you are in the correct directory, you can run the script by entering the following command:

    ```
    php moveAllVideosToStorage.php
    ```

The script will then begin processing, moving all of your videos to the storage. As mentioned, if a video is already in storage, it will be skipped, preventing any duplication or redundancy.

Please note: This process might take some time depending on the number of videos and their sizes. Ensure that your system has sufficient resources to perform this operation smoothly.

## Common questions

**Why is a video marked remote but does not play?** Check storage-node status, URL/HTTPS, file presence, authentication, network access, and the browser's failed request.

**Can I remove the local copy immediately?** Keep a recovery copy until remote playback, seeking, privacy, deletion, and backup/restoration are verified.

**Is YPTStorage the same as CDN Storage?** No. YPTStorage uses storage servers your team operates; CDN Storage is the managed storage option integrated with the CDN plugin.
