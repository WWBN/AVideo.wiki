_As the project grows , new variables are written but with the time are forgotten ( hidden )_

_On this page , we will update and save this all known variable that any user could add to his configuration.php on_ `/videos` _in case does not have them._

**NOTE :**

0 = Disable , False

1= Enable , True

`$global['configurationVersion'] = {version};` _// Installation version_

`$global['disableAdvancedConfigurations'] = {0,1};` _// Enable , disable ; Default_ `0`

`$global['videoStorageLimitMinutes'] = {0,100000};` _// 0 = no limit ; Default_ `0`

`$global['disableTimeFix'] = {0,1};` _// Enable , disable_ _; Default_ `0`

`$global['rowCount'] = {1-100000};` _//_ https://github.com/WWBN/AVideo/issues/3462 _;_ _Default_ `10000`

`$global['limitForUnlimitedVideos'] = {1-100000};` _//_ https://github.com/WWBN/AVideo/issues/3462 _;_ _Default_ `10000`

`$global['mysqli_charset'] = 'Collation type';` _I'm not gonna type down all the collation types _;_ example_ `'utf8'`

`$global['systemRootPath'] = '/path/to/root/folder/';`  _// This is the default directory . Change it if needed. Must be a directory that Apache can serve publicly, with the right permissions. ; Default_ `/var/www/html/AVideo/`

`$global['salt'] = '65465465456';`  // _Here goes the salt ( auto-generated during the installation )_

`$global['enableDDOSprotection'] = {0,1};` _// Enable , disable ; Default_ `1`

`$global['ddosMaxConnections'] = 1-100;` _Max connection before timeout ; Default_ `40`

`$global['ddosSecondTimeout'] = 1-3600;` _Number of second timeout duration ; Default_ `5`

`$global['strictDDOSprotection'] = 0;` _// Enable , disable ; Default_ `0`

`$global['noDebug'] = 0;` _// Enable , disable ; Default_ `0`

`$global['webSiteRootPath'] = '';` _Leave it as it is if you have not changed the root path ._

`$global['logfile'] = '/path/to/log/location/';` _If you wanna change the log location . Default_ `/var/www/html/AVideo/videos/avideo.log`

`$global['disableVideoTags'] = 1;` _Pulls the videos maximum resolution to display on the home page, disabling it may speed up your site if you are using a remote storage_

`$global['getUsageFromFilename'] = 1;` _With this it will not process the video Usage_

`$global['stopBotsList'] = array('bot','spider','rouwler','Nuclei','MegaIndex','NetSystemsResearch','CensysInspect');` _Allows to block bots based on "keywords". Careful with this function, for example `bot` array will block all bots/spider whom USER AGENT contain the word "bot". To avoid blocking legitimate bots with the word "bot", make sure to whitelist the their name with $global['stopBotsWhiteList']_ // https://github.com/WWBN/AVideo/pull/4860

`$global['stopBotsWhiteList'] = array('google','bing','yahoo','yandex');` _Whitelist legitimate bots_ // https://github.com/WWBN/AVideo/pull/4860

`$global['ignoreCDN'] = {0-1};` _This option disables or enables CND_

`$global['tmpDir'] = /path/to/location;` https://github.com/WWBN/AVideo/issues/5162

`$global['ignoreAllCache'] = {0-1};` _it will ignore all cache_

`$global['ob_start_callback'] = {false or a String}` _An optional callback function for ob_start, set it = false will disable the default ob_gzhandler callback; https://www.php.net/manual/en/function.ob-start.php_