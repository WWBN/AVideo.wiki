In order to effectively manage AVideo Platform, it is necessary to get feedback about the activity and performance of the server as well as any problems that may be occurring.

AVideo Platform stores error and activities logs in `/your/path/to/YouPHPTube/video/avideo.log`

AVideo Encoder stores error and activities logs in `/your/path/to/YouPHPTube/Encoder/video/avideo.log`

To monitor the responses and activities of the AVideo Platform service I use the following command:
`tail -n 200 -f /var/www/YouPHPTube/videos/youphptube.log`

Sometimes it is also necessary to check the logs of your operating system, such as Apache error, Apache log, mail log, etc.


Also you can try to find errors on JavaScript or Ajax Request https://github.com/WWBN/AVideo/wiki/Check-Ajax-answer