# Setting up AVideo to send e-mails

AVideo sends password resets, verification messages and notifications. It does not receive mail. For most sites, authenticated SMTP from a domain mail provider or transactional-mail service is more reliable than running a mail server yourself.

## Choose the simplest sending option

| Option | Good choice when... | Main advantage | Main limitation |
| --- | --- | --- | --- |
| Domain or hosting SMTP | Your provider already gives you a mailbox and SMTP details | Familiar address such as `support@example.com` | Hosting plans may have low sending limits or poor delivery reputation |
| Gmail or Google Workspace SMTP | You send a small number of site messages and your account policy permits SMTP/app passwords | Easy to recognize and test | Personal accounts and Workspace policies have limits; it is not intended for large bulk campaigns |
| Transactional SMTP provider | Password resets and notifications are important or volume will grow | Better delivery reporting, bounce handling, and scalable sending | Separate account, DNS verification, and possible usage charges |
| Local Sendmail-compatible service | An experienced server administrator already manages mail delivery and DNS | No separate SMTP setting in AVideo | Hardest option to operate reliably; a new VPS is usually not ready to send trusted mail |

For a public or paid service, transactional SMTP is usually the easiest option to monitor as the audience grows.

## Information to get from your provider

Ask for these exact values:

- SMTP hostname;
- port;
- encryption (`tls` or `ssl`);
- whether authentication is required;
- username, often the full e-mail address;
- password, app password or SMTP-specific credential;
- permitted From address/domain and sending limits.

Do not guess the security mode from the port alone. Common combinations are TLS with port 587 and SSL with port 465, but the provider's documentation is authoritative.

| AVideo field | What to enter |
| --- | --- |
| SMTP Host | The provider's outgoing-mail hostname, not your website URL |
| SMTP Port | The port given by the provider, commonly `587` for TLS or `465` for SSL |
| SMTP Secure | The provider's exact encryption value, normally `tls` or `ssl` |
| SMTP Authentication | Enable it when the provider requires a username and password |
| SMTP Username | Often the complete e-mail address, but some services provide a special SMTP username |
| SMTP Password | The app password, SMTP key, or mail password supplied for this purpose |
| From/Contact address | An address or domain the provider has authorized |

Example values can look like `mail.example.com` for the host and `support@example.com` for the username/sender, but these are placeholders. Do not enter them literally; copy the real values from your e-mail provider.

## Configure AVideo

1. Sign in as an administrator.
2. Open **Site Configurations → Advanced Configurations** and find the e-mail/SMTP section.
3. Enable SMTP when using an SMTP provider.
4. Set **SMTP Authentication**, **SMTP Secure**, **SMTP Port**, **SMTP Host**, **SMTP Username** and **SMTP Password** exactly as supplied.
5. Set the site's contact/sender e-mail to an address the provider allows.
6. Save and send a test to an address on a different mail provider.
7. Check inbox, spam folder and AVideo's log.

If SMTP is disabled, the current AVideo code falls back to the server's local Sendmail-compatible service. That method works only when the host has correctly configured outbound mail and DNS; it is not automatically available on a new VPS or container.

## Gmail and Google Workspace

For authenticated Gmail SMTP, Google documents `smtp.gmail.com`, TLS/587 or SSL/465, the complete account address and an app password where supported. Ordinary account passwords and old “less secure app” instructions should not be used.

[Google's app-password documentation](https://support.google.com/accounts/answer/185833) explains that 2-Step Verification is required and that some managed or Advanced Protection accounts do not offer app passwords. Google Workspace administrators can instead evaluate the [Workspace SMTP relay](https://support.google.com/a/answer/176600), which has its own authorization and sending-limit configuration.

If the account cannot create an app password or the organization's policy requires OAuth, use a compatible SMTP relay/provider rather than weakening the Google account.

## Deliverability: messages sent but not received

A successful SMTP connection only means the provider accepted the message. To reduce spam/rejection:

- authorize the sender domain with SPF;
- enable DKIM signing at the mail provider;
- publish an appropriate DMARC policy after monitoring;
- use a From address permitted by the SMTP account;
- keep reverse DNS/hostname correct when operating your own server;
- process bounces and stay within rate/recipient limits;
- do not send bulk mail through a personal mailbox.

DNS records must come from your mail provider. Do not copy another domain's SPF or DKIM values.

## Common errors

| Symptom | Check first |
| --- | --- |
| Authentication failed | Full username, SMTP-specific/app password, provider policy. |
| Connection timed out/refused | Host/port, outbound firewall and hosting-provider SMTP restrictions. |
| TLS/certificate error | Correct hostname, encryption mode, server clock and certificate chain. |
| Sender rejected | From address/domain is not authorized by the provider. |
| Accepted but not delivered | Spam folder, SPF/DKIM/DMARC, bounce/provider logs and quotas. |
| Password reset arrives with wrong URL | `webSiteRootURL`, HTTPS and proxy configuration. |
| Some notifications work, others do not | Plugin/Scheduler configuration, recipient preference and application logs. |

Do not disable TLS certificate validation as a permanent fix. Correct the SMTP hostname or certificate chain.

## Safe troubleshooting

Reproduce with one test message and inspect the matching lines in `videos/avideo.log` and the provider's delivery log. Share only the error category/code when asking for help. Never publish the SMTP password, app password, full configuration file, recovery link or recipient list.

After changing an SMTP credential, update AVideo immediately and revoke the old credential at the provider.

## Common questions

### Does AVideo create an e-mail address for me?

No. AVideo sends through a mail service you already have. Create the mailbox or transactional-mail account first, then copy its SMTP values into AVideo.

### Can visitors reply to the messages?

Only when the From/Reply-To address is a real address your organization receives. AVideo itself does not provide an inbox. You can use forwarding at your domain provider to deliver replies to an existing inbox.

### Why should I test with another provider?

Sending from and to the same mail system can hide DNS, reputation, or routing problems. For example, send from your domain to an unrelated Gmail, Outlook, or other test inbox, then check spam and the provider's delivery log.

### Can I use my normal Google password?

Do not rely on an ordinary account password. Use an app password only when the account and administrator policy support it, or use Google Workspace SMTP relay/a transactional provider.

### Will SMTP also fix browser push notifications?

No. E-mail, browser push, mobile notifications, and in-site notices are separate channels. See [Notifications](Notifications-Plugin), [User Notifications](UserNotifications-Plugin), and the [Notification Integration Plugins](Notification-Integration-Plugins).
