For multiple reasons, you may want/need to change your AVideo installation to somewhere else.

Basically what you need is to change the 

## 1. Make sure you change the variable webSiteRootURL in the `[AVideo Directory]/videos/configuration.php` file

here is a sample of the configuration.php file

![image](https://user-images.githubusercontent.com/18009293/94989297-f8cf0380-0549-11eb-86e4-053e1331001f.png)

## 2. Change the encoder URL in your streamer configuration

![image](https://user-images.githubusercontent.com/18009293/94989365-a80bda80-054a-11eb-918a-858b9fa1ee63.png)

## 3. Change the customizeAdvanced

![image](https://user-images.githubusercontent.com/18009293/94989406-f7520b00-054a-11eb-9ff4-bc00fb4eadd8.png)

## 4. Change the encoder configuration.php file

![image](https://user-images.githubusercontent.com/18009293/94989341-64b16c00-054a-11eb-99a7-f75b4d45c59d.png)

## 5. Change your Apache configuration

You probably used a virtual host to recognize your domain, you will need to change that too. if you not sure how to do it, please google for that.