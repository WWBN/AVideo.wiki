# WebAuthnLogin plugin

WebAuthnLogin is meant to let users sign in with a passkey (fingerprint, face or device PIN) instead of a password. It is not included in AVideo and is not in the [AVideo plugin marketplace](https://streamphp.com/marketplace/) at the moment; this page is for sites that already have it.

## Current status: experimental

In the current version the plugin is not finished:

- it has no settings;
- its **Login with Passkey** button tries to register a new passkey instead of signing in, and the registration is not saved, so a passkey cannot be used to sign in later. On Linux servers the button may not appear at all.

Do not rely on it to protect accounts. For a second sign-in step that works today, use:

| Plugin | What it adds |
| --- | --- |
| [UserOTPLogin](UserOTPLogin-Plugin) | 6-digit codes from an authenticator app |
| [LoginControl](LoginControl-Plugin) | E-mail confirmation of new devices, or [PGP two-factor login](PGP-2FA-Login) |
