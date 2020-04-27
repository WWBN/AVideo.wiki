Make sure you install the Lib php-ldap `apt-get install php-ldap`

At a minimum, LDAP Plugin configuration you must have:

* Server Field: Your LDAP server URL.
* RDN Field: you must use the tag {$user}, it will be replaced by the user you will type on the login form.
an example of a valid RDN may be `uid={$user},ou=Users,dc=youphptube,dc=com,dc=br` or only the `{$user}` or `{$user}@example.com`

Also, you may want to disable the regular login form and sign up form, to do follow these steps:

1. Plugin Menu
1. CustomizeUser Plugin
1. Check disableNativeSignUp
1. Check disableNativeSignIn



## Configure LDAPS (secure) with port 636

The certificate for the LDAP target server has to be placed somewhere on the server, and /etc/ldap/ldap.conf has to be configured to use it. I didn’t need to change your code at all.
Use OpenSSL to connect to the server providing LDAPS and extract the certificate. You could also just log into the server itself and pull the cert that way. Here’s the script, replace “buls-ad01.barrette.wan” with the LDAPS server name:

`echo -n | openssl s_client -connect buls-ad01.barrette.wan:636 | sed -ne '/-BEGIN CERTIFICATE-/,/-END CERTIFICATE-/p' > ~/buls-ad01.barrette.wan.cer`

### Settings for the plugin:

![image](https://user-images.githubusercontent.com/18009293/80364078-a7fd0580-885b-11ea-9bbe-80598d242668.png)

### Ldap.conf (Add the last two lines):

![image](https://user-images.githubusercontent.com/18009293/80364115-b77c4e80-885b-11ea-8f31-e44714a756de.png)

Documentation is in the comments of this article: https://www.php.net/manual/en/function.ldap-start-tls.php

