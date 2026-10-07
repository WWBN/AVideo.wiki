# Configure the LDAP plugin (LoginLDAP)

The **LoginLDAP** plugin adds a second sign-in form to the AVideo sign-in page. Users type their directory (LDAP or Active Directory) user name and password; AVideo checks them against your LDAP server. LoginLDAP is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## 1. Install PHP LDAP support (server access needed)

Open a terminal on the server (SSH) and run:

```bash
sudo apt install php-ldap
sudo systemctl restart apache2
```

Without it, the LDAP form shows "function ldap_connect is required".

## 2. Minimum settings

Go to **Admin Panel → Plugins**, turn on **LoginLDAP** and click **Edit parameters** (the same fields are also in **Admin Panel → Settings → Social Login Settings**, panel **LDAP**).

| Field | What to enter |
| --- | --- |
| `server` | Your LDAP server, for example `ldap.example.com`, or `ldaps://ldap.example.com` for an encrypted connection |
| `port` | `389` (default) for LDAP, usually `636` for LDAPS |
| **RDN** | How the user name becomes a login name. `{$user}` is replaced by what the user types. Examples: `uid={$user},ou=Users,dc=example,dc=com` (OpenLDAP) or `{$user}@example.com` (Active Directory) |

![LoginLDAP plugin settings](https://user-images.githubusercontent.com/18009293/80364078-a7fd0580-885b-11ea-9bbe-80598d242668.png)

## 3. Other settings

| Field | Default | What it does |
| --- | --- | --- |
| **Filter** | `(uid={$user})` | Used only when the direct login with the RDN fails. AVideo then searches the directory with this filter, below the part of the RDN after the first comma (for `uid={$user},ou=Users,dc=example,dc=com` that is `ou=Users,dc=example,dc=com`), and tries again with the entry it finds. The search is anonymous, so it works only if your directory allows anonymous searches. |
| `LDAP_OPT_PROTOCOL_VERSION` | `3` | LDAP protocol version. Keep `3`. |
| `defaultProfilePhoto` | AVideo user icon | Profile picture for new LDAP users |
| `savePassword` | off | If on, AVideo also stores the user's password, so the person can sign in to AVideo with it even when LDAP is down. If off, AVideo stores a random password. |
| `ifLdapLoginFailTryDatabase` | off | If LDAP rejects the login, try the normal AVideo account with the same user and password. Turn this on if local AVideo accounts (such as your administrator) must sign in through the LDAP form. |
| `disableNativeSignUp` | on | Meant to hide the **Sign up** button on the LDAP form |
| `disableRecoverDatabasePassword` | on | Meant to hide **I forgot my password** on the LDAP form |
| `hideLdapBottomInfo` | off | Meant to hide the small "LDAP" label on the form |
| **Auto add new users on UserGroup** | None | Adds every LDAP user to this user group when they sign in |

When a directory user signs in for the first time, AVideo creates an AVideo account with the same user name, marks it as verified and gives it the same rights as any new user (see [User permissions](Users-Permissions)).

## 4. Turn off the normal forms (optional)

To leave only the LDAP form, open **Admin Panel → Settings → Social Login Settings** (or **Admin Panel → Plugins** → **CustomizeUser** → **Edit parameters**) and turn on:

- `disableNativeSignUp`: removes the normal sign-up form;
- `disableNativeSignIn`: removes the normal sign-in form.

Before you turn on `disableNativeSignIn`, make sure an administrator can still sign in: either an LDAP account that you made administrator, or `ifLdapLoginFailTryDatabase` turned on so the local administrator can sign in through the LDAP form.

## LDAPS (encrypted LDAP), Advanced (server access needed)

For `ldaps://`, the AVideo server must trust the certificate of your LDAP server.

1. Get the certificate. The best file is the CA certificate that signed the LDAP server certificate: ask your directory administrator. If the server uses a self-signed certificate, you can download it (replace `ldap.example.com` with your LDAP server name):

   ```bash
   echo | openssl s_client -connect ldap.example.com:636 2>/dev/null | sed -ne '/-BEGIN CERTIFICATE-/,/-END CERTIFICATE-/p' > ldap-ca.crt
   ```

2. Add it to the server's trusted certificates:

   ```bash
   sudo cp ldap-ca.crt /usr/local/share/ca-certificates/ldap-ca.crt
   sudo update-ca-certificates
   ```

3. Open `/etc/ldap/ldap.conf` (`sudo nano /etc/ldap/ldap.conf`). If it has no `TLS_CACERT` line, add this one, then save:

   ```text
   TLS_CACERT /etc/ssl/certs/ca-certificates.crt
   ```

4. Restart Apache: `sudo systemctl restart apache2`.

Example of `/etc/ldap/ldap.conf`:

![ldap.conf example](https://user-images.githubusercontent.com/18009293/80364115-b77c4e80-885b-11ea-8f31-e44714a756de.png)

Do not use plain LDAP (port 389) across the internet: passwords travel unencrypted.

## Common problems

| Problem | What to check |
| --- | --- |
| "function ldap_connect is required" on the sign-in page | Install `php-ldap` (step 1) and restart Apache. |
| Nobody can sign in | `server`, `port` and **RDN**. Test from the AVideo server that the LDAP port is reachable. For LDAPS, check the certificate steps above. Error details are written to the AVideo log (lines starting with `auth: LDAP` or `authSearch:`). |
| One user cannot sign in | That user's entry must match the RDN, or be found by the **Filter** search. Check that the account is not locked or disabled in the directory. |
| "Your user or password is wrong!" for a local AVideo administrator | The LDAP form checks LDAP only. Turn on `ifLdapLoginFailTryDatabase`, or use the normal sign-in form. |
| Changing `disableNativeSignUp`, `disableRecoverDatabasePassword` or `hideLdapBottomInfo` has no visible effect | In current versions the LDAP form does not apply these three fields. To hide the sign-up button, use `disableNativeSignUp` in CustomizeUser (step 4). |
