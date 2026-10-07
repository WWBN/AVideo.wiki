# Setting up AVideo to send e-mails

AVideo sends password resets, e-mail verification messages, notifications and the contact form. It does not receive mail. For most sites, an SMTP account from your domain/mail provider or from a transactional e-mail service is the easiest and most reliable option.

## Choose the simplest sending option

| Option | Good choice when... | Main limitation |
| --- | --- | --- |
| Domain or hosting SMTP | Your provider already gives you a mailbox such as `support@your-domain.com` | Hosting plans may have low sending limits |
| Gmail or Google Workspace SMTP | You send a small number of messages | Daily sending limits; not for large mailings |
| Transactional SMTP service | Password resets and notifications are important, or volume will grow | Separate account, DNS setup, possible costs |
| Server mail program (no SMTP) | A server administrator already runs a working mail server (for example Postfix) | Hardest to make reliable; a new server is usually not ready to send trusted mail |

## Information to get from your provider

- SMTP host name (for example `smtp.your-provider.com`, not your website address);
- port, usually `587` (with TLS) or `465` (with SSL);
- security type: TLS or SSL;
- user name, often the full e-mail address;
- password, app password or SMTP key;
- which **From** addresses you may send from.

## Configure AVideo

1. Sign in as an administrator and open **Site Configurations** (left menu), or **Admin Panel → Settings → Site Settings**.
2. In the **Regular Configuration** tab, set **E-mail** to the address your SMTP account is allowed to send from. AVideo uses it as the **From** address of every e-mail, and admin messages and the test e-mail are sent to it.
3. Open the **Advanced Configuration** tab and find the **Email Configuration** panel.
4. Fill in the fields:

| Field | What to enter |
| --- | --- |
| **Enable SMTP** | On. (Off = use the server's own mail program, see below.) |
| **Enable SMTP Auth** | On when your provider requires a user name and password (almost always). |
| **SMTP Secure** | **TLS** for port 587 (the option says "Use this for Gmail"), **SSL** for port 465, **None** only if your provider says so. |
| **SMTP Port** | `587` or `465`, as given by your provider. |
| **SMTP Host** | Your provider's SMTP server, for example `smtp.gmail.com`. |
| **SMTP Username** | Usually the full e-mail address. |
| **SMTP Password** | The password, app password or SMTP key. |

5. Click **Save** at the bottom of the page.
6. Click **Test Email** (in the same panel). The test message is sent to the **E-mail** address from step 2. Save first; the test uses the saved settings.
7. Check the inbox and the spam folder.

If the **Advanced Configuration** tab says "Advanced configurations are disabled", the server administrator has set `$global['disableAdvancedConfigurations']` in `videos/configuration.php`.

If **Enable SMTP** is off, AVideo uses PHP's sendmail. That works only if the server has a correctly configured mail program and DNS. A new VPS or container usually does not.

## Gmail and Google Workspace

| Field | Value |
| --- | --- |
| **SMTP Host** | `smtp.gmail.com` |
| **SMTP Secure** / **SMTP Port** | **TLS** / `587` (or **SSL** / `465`) |
| **Enable SMTP Auth** | On |
| **SMTP Username** | Your full Gmail or Workspace address |
| **SMTP Password** | A 16-character **app password**, not your normal password |
| **E-mail** (Regular Configuration) | The same Gmail address |

To create an app password, the Google account needs 2-Step Verification turned on. See [Google's app-password help](https://support.google.com/accounts/answer/185833). Some work, school or Advanced Protection accounts cannot create app passwords; Google Workspace administrators can use the [Workspace SMTP relay](https://support.google.com/a/answer/176600) instead.

Gmail has daily sending limits. For many users or large mailings, use a transactional e-mail service.

## Deliverability: messages sent but not received

A successful send only means the provider accepted the message. To keep messages out of spam:

- send from an address on your own domain that your provider allows;
- add the SPF and DKIM records your mail provider gives you to your domain's DNS, then a DMARC record;
- do not send bulk mail through a personal mailbox;
- stay within your provider's limits. AVideo sends notification e-mails in groups of hidden recipients (BCC), 50 per message by default (CustomizeAdvanced option `splitBulkEmailSend`), and **Email All Users** sends groups of 100.

DNS records must come from your mail provider. Do not copy another domain's SPF or DKIM values.

## Common errors

| Symptom | Check first |
| --- | --- |
| "Your message could not be sent!" after **Test Email** | Read the AVideo log (see below). |
| Authentication failed | Full user name, app password/SMTP key, **Enable SMTP Auth** on. |
| Connection timed out or refused | Host and port. Many cloud servers block outgoing ports 25/465/587 until you ask the provider to open them. |
| TLS/SSL error | Wrong **SMTP Secure** for the port: TLS goes with 587, SSL with 465. |
| Sender rejected | The **E-mail** address in Regular Configuration is not allowed by your SMTP account. |
| Accepted but not delivered | Spam folder, SPF/DKIM/DMARC, provider logs and quotas. |
| Password reset link has the wrong address | The site URL in `videos/configuration.php` (`$global['webSiteRootURL']`), HTTPS and proxy settings. |
| Some notifications work, others do not | Plugin settings (see [Email & Push Notification Guide](Email-&-Push-Notification-Guide)) and the log. |

## Safe troubleshooting

When an administrator clicks **Test Email**, AVideo writes the full SMTP conversation to its log, with lines starting `SMTP ERROR`. Admins can open the log from the left menu (**Admin Menu → Log file**); on the server it is `videos/avideo.log` (on Docker, the container output).

Share only the error text when asking for help. Never publish the SMTP password, app password, full configuration file, a recovery link or a recipient list.

After changing an SMTP password, update AVideo right away and revoke the old one at the provider.

## Common questions

### Does AVideo create an e-mail address for me?

No. AVideo sends through a mail service you already have. Create the mailbox or e-mail service account first, then copy its SMTP values into AVideo.

### Can visitors reply to the messages?

Replies go to the **E-mail** address in Regular Configuration, so use a mailbox you read (or forward it to one).

### Why should I test with another provider?

Sending from and to the same mail system can hide DNS or reputation problems. Also send a test from your site's contact form or a password reset to an unrelated Gmail or Outlook address, then check spam.

### Can I use my normal Google password?

No. Use an app password, the Workspace SMTP relay, or another provider.

### Will SMTP also fix browser push notifications?

No. E-mail, browser push, mobile notifications, and in-site notices are separate channels. See [Notifications](Notifications-Plugin), [User Notifications](UserNotifications-Plugin), and the [Notification Integration Plugins](Notification-Integration-Plugins).
