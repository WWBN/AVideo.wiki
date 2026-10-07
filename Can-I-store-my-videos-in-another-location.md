# Moving the local videos directory to another disk

Yes, you can store your videos somewhere other than the `videos/` folder of your server. You have two choices:

| Choice | When to use it | Guide |
| --- | --- | --- |
| Move the `videos/` folder to a bigger disk on the same server | The server has (or can get) a second, larger disk | [Move and protect video files](Moving-videos-directory-and-securing-files-from-direct-access-to-the-video-source-file) |
| Send the video files to remote storage (CDN Storage, your own storage servers, S3, Backblaze B2 or FTP) | You do not want to manage disks, or the library keeps growing | [Storage options](Storage-Options) |

Moving the folder to another disk needs server access (SSH). The database is not moved, and the site address (`webSiteRootURL`) does not change.

Before either choice, make a backup ([How to make a backup](How-to-make-a-backup)) and test with a few unimportant videos first.

If you prefer not to manage storage yourself, [AVideo CDN Storage](CDN-Storage) is the managed option.
