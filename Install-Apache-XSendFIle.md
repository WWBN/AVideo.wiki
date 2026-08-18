# Installing Apache XSendFile for protected local media

Apache XSendFile lets PHP authorize a request and then ask Apache to send the file efficiently. It is useful with **SecureVideosDirectory** and local files; it is not mandatory for every AVideo deployment and does not configure Nginx, CDN or object storage.

## Before changing Apache

- Back up the active virtual-host configuration.
- Identify the real AVideo and media paths, including the target of any symbolic link.
- Confirm the site actually runs on Apache.
- Keep an SSH session open and know how to restore the previous configuration.

## Configure the trusted media path

In the applicable HTTPS virtual host, enable XSendFile and allow only the real directory containing media. The block you will add looks like this, with your real path in both places:

```apache
<Directory /var/www/html/AVideo/videos>
    Options -Indexes
    AllowOverride All
    Require all granted
    XSendFile on
    XSendFilePath /var/www/html/AVideo/videos
</Directory>
```

If `videos/` is a link to `/mnt/avideo-data/videos`, authorize the real target path. Do not set `XSendFilePath` to the whole application or filesystem, and do not enable directory listing.

## Install and apply with one copy-and-paste block

The following block asks for the active Apache site file and media path, installs the module, makes a dated backup, opens the site file in an editor, checks your configuration, and reloads Apache only when the check succeeds.

```bash
set -e

read -r -p "Active Apache HTTPS site file (example: /etc/apache2/sites-available/video.example.com.conf): " APACHE_SITE_FILE
read -r -p "Full AVideo media path (example: /var/www/html/AVideo/videos): " AVIDEO_MEDIA_INPUT

APACHE_SITE_FILE="$(readlink -f -- "$APACHE_SITE_FILE")"
AVIDEO_MEDIA_PATH="$(readlink -f -- "$AVIDEO_MEDIA_INPUT")"

case "$APACHE_SITE_FILE" in
  /etc/apache2/sites-available/*.conf) ;;
  *) echo "Stop: choose an existing .conf file inside /etc/apache2/sites-available." >&2; exit 1 ;;
esac

if [ ! -f "$APACHE_SITE_FILE" ] || [ ! -d "$AVIDEO_MEDIA_PATH" ]; then
  echo "Stop: the site file or media directory does not exist." >&2
  exit 1
fi

case "$AVIDEO_MEDIA_PATH" in
  /|/var|/var/www|/var/www/html) echo "Stop: the media path is too broad." >&2; exit 1 ;;
esac

sudo apt update
sudo apt install -y libapache2-mod-xsendfile nano
sudo a2enmod xsendfile
sudo cp -a -- "$APACHE_SITE_FILE" "${APACHE_SITE_FILE}.before-xsendfile-$(date +%Y%m%d-%H%M%S)"

printf '\nAdd the <Directory> block shown above, using this real path in both places:\n  %s\n\n' "$AVIDEO_MEDIA_PATH"
read -r -p "Press Enter to open the Apache site file. Save and close it when finished."
sudo nano "$APACHE_SITE_FILE"

sudo apachectl configtest
sudo systemctl reload apache2
sudo apachectl -M | grep -i xsendfile
```

If validation fails, Apache is not reloaded. Correct the file and line reported by `apachectl`, or restore the dated backup created beside the site file.

## Enable and test protection

Configure [SecureVideosDirectory](SecureVideosDirectory-Plugin), then test:

1. a public video through the normal AVideo player;
2. a protected video as an authorized user;
3. the same video while signed out;
4. seeking/range requests and downloads according to your policy;
5. a file on the moved disk, if applicable.

A direct test URL returning a blank page is not a reliable module test. Use browser Network details and Apache/AVideo logs to check status, headers and authorization behavior.

![Successful XSendFile video response](https://user-images.githubusercontent.com/18009293/151664214-4af4077d-fcfd-4e7b-84fb-0408b06a841a.png)

If you use SecureVideosDirectory, test protected playback from the plugin controls as well.

![Testing XSendFile with SecureVideosDirectory](https://user-images.githubusercontent.com/18009293/151663867-34917f19-2b5b-4571-937e-12e03d8ab3d9.gif)

## Common problems

**403:** check the real path, Apache directory access, service-account read permission and plugin authorization.

**Header is ignored:** confirm the module is loaded with `apachectl -M | grep xsendfile` and that the directive is in the active virtual host.

**Works until the disk moves:** update the trusted real path and verify the disk mounts before Apache starts.

**Using Nginx:** these directives do nothing; configure the supported internal-redirect method for that server instead.
