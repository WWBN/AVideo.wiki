# Create and Mount AWS S3 on your server 
Follow this tutorial http://www.whiteboardcoder.com/2017/12/how-to-mount-s3-bucket-as-hard-drive.html

**Details:**
* Only videos will be saved on S3, all images will be saved locally.
* Dummy video with 10 bytes will be locally saved, for system reference only.
* Works on a Local Ubuntu Installation
* Works on a Virtual Box Ubuntu
* **Does not work** on a OpenVZ VPS Ubuntu/Centos

## Configure S3
1. Log into your console and go to the amazon s3 tool and click create bucket.
1. Create a user with credentials who has permissions to read/write to this new bucket.
1. Record your Access Key ID and show your secret access key.
1. Make all Objects in AWS S3 bucket public by default, [follow this](https://stackoverflow.com/questions/19176926/how-to-make-all-objects-in-aws-s3-bucket-public-by-default)

## Install s3fs
### Ubuntu
`sudo apt-get install automake autotools-dev fuse g++ git libcurl4-gnutls-dev libfuse-dev libssl-dev libxml2-dev make pkg-config`

### Centos
`sudo yum install automake gcc-c++ git libcurl-devel libxml2-devel make openssl-devel`

### Download the s3fs tool from [github](https://github.com/s3fs-fuse/s3fs-fuse) and run the following to install it.

`git clone https://github.com/s3fs-fuse/s3fs-fuse.git && cd s3fs-fuse && ./autogen.sh && ./configure && make && sudo make install`

### Create the /etc/passwd-s3fs file

`sudo nano /etc/passwd-s3fs`

And place the ACCESS KEY ID : Secret Access KEY ID

### Save it now chmod it to 640

`sudo chmod 640 /etc/passwd-s3fs`

## Create a dir!

`sudo mkdir -p /s3/bucket-test`

## Let any user copy files

`sudo nano /etc/fuse.conf`

Uncomment out the `user_allow_other` line

### Mount the s3 drive

`sudo s3fs -o allow_other -o use_cache=/tmp a-test-bucket-124568d /s3/bucket-test`

## MOUNT USING /ETC/FSTAB

`sudo umount /s3/bucket-test`

Open and edit /etc/fstab

`sudo nano /etc/fstab`

And append the following line to the bottom of the file

`s3fs#a-test-bucket-124568d /s3/bucket-test fuse retries=5,use_cache=/tmp,allow_other,url=https://s3.amazonaws.com 0 0`

Now mount it

`sudo mount /s3/bucket-test`

# Configure apache [xsendfile](https://github.com/DanielnetoDotCom/YouPHPTube/wiki/Moving-videos-directory-and-securing-files-from-direct-access-to-the-video-source-file#install-apache-xsendfile)

## Install apache xsendfile

    sudo apt-get install libapache2-mod-xsendfile && sudo a2enmod xsendfile

## Configure your apache XSendFile

    sudo nano /etc/apache2/apache2.conf

    <Directory /var/www/YouPHPTube/>
        Options Indexes FollowSymLinks
        XSendFile on
        XSendFilePath /var/www/YouPHPTube/
        AllowOverride All
        Require all granted
        Order Allow,Deny
        Allow from All
    </Directory>

`sudo service apache2 reload`

## Uncomment your .htaccess file

    sudo nano /var/www/YouPHPTube/.htaccess

    <IfModule mod_xsendfile.c>
        RewriteRule    ^videos/([A-Za-z0-9-_.]+)$ view/xsendfile.php?file=$1    [NC,L]
    </IfModule>

# Enable your AWS_S3 plugin
## Edit the plugin parameters


