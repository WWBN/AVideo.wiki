# PGP two-factor login

With PGP 2FA, a user who saved a PGP public key must, after typing the password, decrypt a short message with the matching private key before using the site. It is part of the free [LoginControl](LoginControl-Plugin) plugin.

PGP uses two keys: a **public key**, which you give to the site, and a **private key** (protected by its own password), which only you keep. Without the private key you cannot pass the challenge.

## Turn it on (administrator)

Go to **Admin Panel → Plugins** → **LoginControl** → **Edit parameters**, check **Enable PGP 2FA** and save.

![Enable PGP 2FA in LoginControl](https://user-images.githubusercontent.com/18009293/113217718-b36b6480-9254-11eb-8fde-df9f5ccd49f5.png)

## Add your key (each user)

1. Create a PGP key pair with your own PGP software (for example GnuPG or Kleopatra). Keep the private key and its password safe.
2. Open **My Account** → tab **PGP 2FA**, paste your **public** key and click **Save PGP Key**.

![PGP 2FA tab in My Account](https://user-images.githubusercontent.com/18009293/113217862-ea417a80-9254-11eb-9a94-912347f7b74e.png)

From the next sign-in, the challenge is required.

The **Generate Keys/Tools** button (also **PGP Tools** on the LoginControl plugin row) opens AVideo's own tools: **Decrypt Message**, **Encrypt Message** and **Generate Keys**. These tools run on the site's server, so a private key and password typed there are sent to the server. The site itself recommends using your own PGP tools.

## Sign in with PGP 2FA

1. Sign in with your user name and password.
2. The page **Two-Factor Challenge** shows an encrypted message. Copy it and decrypt it with your private key.
3. Paste the decrypted code into **Two-Factor Response** and click **Check Code**.

The challenge is asked once per session.

![Decrypting the challenge](https://user-images.githubusercontent.com/18009293/113218142-6a67e000-9255-11eb-80d0-cb5c532dc2a5.gif)

## Lost private key

An administrator opens **Users** in the left menu and clicks **Remove PGP Key** on that user's row. The user can then sign in with the password only and save a new public key.

Unchecking **Enable PGP 2FA** turns the challenge off for all users.
