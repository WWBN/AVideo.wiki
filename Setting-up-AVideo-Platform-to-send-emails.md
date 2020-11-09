You have two options for this.

1. You can use an email server for sendmail function **as Postfix**, try [this tutorial](https://www.digitalocean.com/community/tutorials/how-to-install-and-configure-postfix-on-ubuntu-16-04)

2. or you can use an external SMTP **as Gmail** or something else. but do not worry, you will just use the Gmail SMTP, but the domain can be @yourdomain.com. so even if you are using Gmail your email will still look professional.

A little-known feature about Gmail and Google Apps email is Google's portable SMTP server. Instead of having to manage your own outgoing mail server, you can simply configure Google's SMTP server.

You can find this configuration on Menu -> Site Configurations -> Advanced Configurations 

### Gmail's Default SMTP Settings

- Gmail SMTP server address: smtp.gmail.com
- Gmail SMTP username: Your Gmail address (e.g. example@gmail.com)
- Gmail SMTP password: Your Gmail password
- Gmail SMTP port (TLS): 587
- Gmail SMTP TLS/SSL required: yes


# Allow less secure apps to access your Gmail account

To make Gmail allow you to use your account as an SMTP server, disable this security feature:

1. Sign in to Gmail
1. Click [here](https://myaccount.google.com/u/3/lesssecureapps) to access Less Secure App Access in My Account.
1. Next to “Allow less secure apps: OFF,” select the toggle switch to turn ON.

# Google with 2FA 

The **Allow less secure apps** setting is not available for accounts with 2-Step Verification enabled. Such accounts require an application-specific password for less secure apps access. 

Use this instead https://support.google.com/accounts/answer/185833

We also made a video tutorial to help you configure it: https://tutorials.avideo.com/video/82/setup-gmail-smtp-with-2fa

# Alternatives SMTP providers

Send emails when you don’t have your own mail server. Using an SMTP relay service is the simplest way to get started sending marketing and transactional emails. 

For example, you can use https://www.mailgun.com/. If you want to use this service follow [this tutorial](https://help.mailgun.com/hc/en-us/articles/203409084-How-Do-I-Create-Additional-SMTP-Credentials-) to get the SMTP credentials

Or if you prefer you can use https://www.mailjet.com/. to use it as your SMTP relay follow [this tutorial](https://www.mailjet.com/feature/smtp-relay/)

# Set up email forwarding

With this, you will be able to you use your domain to send emails, in this case, I recommend you to use [this free solution](https://forwardemail.net/en/faq?domain=mydomain.com#how-do-i-get-started-and-set-up-email-forwarding)

# How to Send Mail As using Gmail

If you already can forward your domain emails, now you can [set up Gmail]( https://forwardemail.net/en/faq?domain=mydomain.com#how-to-send-mail-as-using-gmail) to use your domain