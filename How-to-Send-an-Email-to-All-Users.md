This guide explains how an admin can send an e-mail message to all active users of the AVideo site, or to one user group.

<img src="https://github.com/user-attachments/assets/fe385f71-3412-4098-adfc-de29d625185e" />


## Before You Start

- You must be signed in as an administrator.
- The site must be able to send e-mail. See [Setting up AVideo to send e-mails](Setting-up-AVideo-Platform-to-send-emails) and use **Test Email** there first.
- Check your e-mail provider's sending limits. A large user list can exceed a personal mailbox's daily limit (for example Gmail's).
- Always send a test to yourself first.

---

## Quick Steps

1. Go to **Admin Panel**.
2. In the left menu, open **Miscellaneous** and click **Email All Users**.
3. Write your message.
4. Click **Send Email**.

---

## Step-by-Step Instructions

## 1. Open the Admin Panel

Sign in as an administrator and open **Admin Panel**.

---

## 2. Open the Email Tool

In the Admin Panel left menu, open **Miscellaneous** and click **Email All Users**.

---

## 3. Send a Test Email First

1. In **Sent only to this email**, enter your own address.
2. Write a short test message.
3. Click **Send Email**.
4. Check your inbox and spam folder.

While this field has an address, the message goes **only** to that address. To send to all users, the field must be empty.

---

## 4. Choose Who Will Receive the Email

In **Filter users**, choose:

- **All**: every active user.
- A user group: only active users in that group.

Inactive (disabled) users never receive the message.

---

## 5. Write the Message

Use the text editor to write the message: titles, bold text, links and paragraphs. Check the links and spelling before sending.

The subject is set automatically: **Message From Site** followed by your site title. It cannot be changed on this page.

---

## 6. Send the Email

1. Make sure **Sent only to this email** is empty.
2. Make sure the right option is selected in **Filter users**.
3. Click **Send Email** and keep the page open until it finishes.

When it finishes, you see "You have sent N emails". N is the number of addresses the message was given to, not a delivery confirmation.

How it is sent: the site's **E-mail** address (**Site Configurations → Regular Configuration**) is the sender, and recipients are added as hidden copies (BCC), 100 per message. Recipients do not see each other's addresses.

---

## Field Explanation

| Field | What It Means |
|---|---|
| **Sent only to this email** | Sends the message only to this address. Use it for testing. Leave it empty to send to all users or to the selected group. |
| **Filter users** | **All** or one user group. |
| **Message editor** | The message content. |
| **Send Email** | Starts sending. |

---

## Best Practices

- Always send a test to yourself first.
- Keep the message short and clear.
- Do not send passwords or private information by e-mail.
- The message has no unsubscribe link. Tell users how to stop receiving messages if your local law requires it.
- Avoid sending many mass messages one after another; providers may block your account.

---

## Common Problems

## I Cannot See “Email All Users”

Only administrators can open this page. Look in **Admin Panel → Miscellaneous**.

---

## My Test Email Did Not Arrive

Check your spam folder. Then use **Test Email** in **Site Configurations → Advanced Configuration** and read [the e-mail setup guide](Setting-up-AVideo-Platform-to-send-emails).

---

## I See "Sorry!" With "Message could not be sent"

The SMTP server refused the message. Common causes: wrong SMTP settings, or the provider's sending limit was reached. Part of the users may already have received it. Check the AVideo log before sending again.

---

## I Sent a Test Email and Now I Want to Send to Everyone

1. Remove your address from **Sent only to this email**.
2. Select **All** in **Filter users**.
3. Click **Send Email** again.

---

## I Want to Send Only to One Group

1. Leave **Sent only to this email** empty.
2. Select the group in **Filter users**.
3. Click **Send Email**.
