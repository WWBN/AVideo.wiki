This tutorial will show you how to translate AVideo Platform to your idiom using google translate.

If you're tired of reading for today, we've done [this tutorial in video format](http://tutorials.avideo.com/video/how-to-translate-youphptube-to-another-language). In addition to the tutorial in the video is based on a newer version with some facilities. It is much easier, by the way.

But if you do not mind reading a little more go on reading this wiki :)

**First** you need to access the page [url to your AVideo Platform instance]/locale, you can use our demo page and access <http://demo.avideo.com/locale/>

Copy all lines of the first column `Crtl+C`

![](http://youphptube.com/img/translation/translation1.png)

Paste the content on google translate, in my case I will translate to spanish.

![](http://youphptube.com/img/translation/translation2.png)

Copy all translated lines back to the youPHPTube site

![](http://youphptube.com/img/translation/translation3.png)

All content will be automatic transformed in a PHP array, copy the translated array in a file with the translation name in locale name, in my case the file is named locale/es.php

You can do the same for as many languages you want