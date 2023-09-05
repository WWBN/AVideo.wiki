# Password Recovery Process

Should you need to reset your password, AVideo can assist by sending you a dedicated reset link.

## Email Reset

To utilize the email reset option, ensure that you've configured an email server. Instructions for setting up an email server can be found here: [Setting up AVideo to send emails](https://github.com/DanielnetoDotCom/YouPHPTube/wiki/Setting-up-YouPHPTube-to-send-emails).

If you encounter issues receiving the reset link via email, there's an alternative method available, provided you have SSH access.

## SSH Password Reset

Follow the steps below to reset your password using SSH:

1. Navigate to the installation directory:
   ```
   cd /var/www/html/AVideo/install
   ```

2. Execute the recovery script:
   ```
   php recoverPassword.php
   ```

3. Input the username for which you want to reset the password, and you'll be prompted to enter the new password.

```bash
root@xyz:/var/www/html/AVideo/install# php recoverPassword.php 
Enter the username or press enter to skip:
admin
Enter a new password for the user admin or press enter to skip:
123
Confirm the new password for the user admin:
123
Also verify email for user admin (yes/no):
yes
Your new password was saved
```