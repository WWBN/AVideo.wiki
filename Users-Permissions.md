When a new user is registered on your website, we can automatically give some permissions to them.

To control the permission, and if they will be automatically or not, basically, everything you need is on the Site **Configuration Menu** or in the **customizeUser plugin** or the **Users Menu**

### Configuration Menu

![image](https://user-images.githubusercontent.com/18009293/88409707-b5b71e00-cdab-11ea-8031-1feeca53db06.png)

### customizeUser plugin

![image](https://user-images.githubusercontent.com/18009293/88409809-d7180a00-cdab-11ea-8454-dc84548d4d8f.png)

The manual configuration you can do when you edit a user on the Users Menu

### Users Menu

![image](https://user-images.githubusercontent.com/18009293/88410253-8228c380-cdac-11ea-824b-057621834301.png)

## Upload rights

We always try to focus in 3 ways to give permissions. Automatically, Manually and from Payments.

If you use the payment method we can consider it automatic permission also, because the software will automatically enable and disable the permission.

### Automatically
You can allow for new users when they signup they will have rights to upload videos, for this check, the option **Authenticated users can upload videos** on the site **Configuration Menu**

### Manually

You can give upload permissions manually if you disable the option **Authenticated users can upload videos**
then, to control it, you will need to check or uncheck the **Can Upload Videos** option on the **Users Menu**

### Paid

You can request a paid subscription to allow users to upload, defined by the filesize.

For this use the DiskUploadQuota Plugin

## Live stream

### Automatically
You can allow for new users when they signup they will have rights to upload videos, for this check, the option **newUsersCanStream** on the **customizeUser plugin**

### Manually

You can give live stream permissions manually if you disable the option **newUsersCanStream** on the **customizeUser plugin**
then, to control it, you will need to check or uncheck the **Can Stream Videos** option on the **Users Menu**

![image](https://user-images.githubusercontent.com/18009293/88410636-067b4680-cdad-11ea-9798-3693ae7286f8.png)

## Comment

### Automatically

You can allow for new users when they signup to have rights to comment videos, for this check, the option **Authenticated users can comment videos** on the site **Configuration Menu**

### Manually

there is no way to manually give this permission. the comment permission is sitewide. but you still have configurations options on the security on the next topic.


## Security

### Email verification

For security reasons and to avoid trolls is a good idea to require the email verification before upload or comment. the email verification can be a prerequisite for multiple features rights. the main options we have for user permission configurations are:

1. onlyVerifiedEmailCanUpload
1. unverifiedEmailsCanNOTLogin
1. unverifiedEmailsCanNOTComment