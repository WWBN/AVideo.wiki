This tutorial will show you how to upload videos using FTP or SFTP (faster) to a directory on your server, then use the encoder to search for the upload files and send them all to the Encoder queue list.

## Access the server where you host the Encoder

In my case I prefer to use SFTP then FTP, the major difference between the two is the security associated with the file transfer (SFTP), also SFTP is faster then HTTP transfer

Upload your files to a directory that your PHP script can see, in my case I create a directory called /playList and copy all files there.

After copy all files you want

## Go to the encoder, 

select the **Bulk Encode** tab on the right side 

On the text field put the absolute path of the directory, in my case "/playList" then click in **List Files** button

A list of files will appear below, select the files you want to encode and click on **add on queue** button
