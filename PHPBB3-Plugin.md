# PHPBB3 integration plugin

The PHPBB3 plugin adds a **Forum** button to your AVideo menus. It opens your [phpBB](https://www.phpbb.com/) forum inside AVideo and signs the user in to the forum with their AVideo account. The plugin is free and included in AVideo.

How it works:

- The forum opens in a full-screen window inside AVideo, with the user's AVideo login in the address.
- A small helper file on the forum checks that login with your AVideo site.
- If the user does not exist in the forum yet, a normal forum user (Registered users group) is created with the same username and e-mail. AVideo administrators do **not** become forum administrators.

## Before using it

- Back up the forum files and database, and test on a copy first. The helper changes two forum files.
- The forum server must be able to open your AVideo URL.
- Use HTTPS on both sites. The forum works best on the same domain (for example `forum.your-domain.com`), because browsers can block cookies of another site shown inside a page.
- Keep an independent forum administrator account, so you can still manage the forum if the integration stops working.

## Set up

1. In AVideo, go to **Admin Panel → Plugins**, enable **PHPBB3**, and click **Edit parameters**.
2. Set `phpBBURL` to the forum address, for example `https://forum.your-domain.com/`, and **Save**.
3. **Advanced (server access needed):** open a terminal on the forum server (SSH) and go to the phpBB folder (the one with `config.php`). The plugin description shows a one-line command; it is safer to do it in two steps. First download the helper (replace `your-domain.com` with your AVideo address):

   ```bash
   curl -fsSL https://your-domain.com/plugin/PHPBB3/avideoLogin.txt.php -o avideoLogin.php
   ```

   Open `avideoLogin.php` and check that it contains your AVideo address. Then run it once (PHP must be installed on the forum server), as the user that owns the forum files:

   ```bash
   php avideoLogin.php
   ```

   It edits the forum's `index.php` and `ucp.php` to load `avideoLogin.php`. The originals are saved as `index.original.php` and `ucp.original.php`. Messages such as `PHPBB No user passed` are normal here. If it says `Must be inside phpBB directory`, you are in the wrong folder.
4. Sign in to AVideo, click **Forum**, and check that you are signed in to the forum.

| Option | What it does |
| --- | --- |
| `phpBBURL` | Forum address. The button is hidden while it is empty. |
| `topMenuLabel`, `topMenuIcon` | Text and icon of the **Forum** button, used in both the top and the left menu. Clear `topMenuLabel` to hide the buttons. |
| `showOnlyForLoggedUsers` | Shows the button only to signed-in users (on by default). |

The options `topMenu`, `leftMenu`, `leftMenuLabel` and `leftMenuIcon` exist but are not used by the current code.

## Undo the forum changes

On the forum server, copy `index.original.php` back to `index.php` and `ucp.original.php` back to `ucp.php`, and delete `avideoLogin.php`. Then disable the plugin in AVideo.

## Common questions

**Does it merge existing accounts?** It matches by username only. If the forum already has a user with the same username, that forum account is used.

**Does an AVideo admin become a forum admin?** No. New forum users are created as normal registered users.

**The forum opens but I am not signed in.** Reload the forum once. Check that the forum server can reach your AVideo URL and that the forum is on the same domain.

## Related login plugins

| Plugin | Added value |
| --- | --- |
| [LoginControl](LoginControl-Plugin) | Adds extra sign-in controls. |
| [Social login collection](Social-Login-Plugins) | Compares Apple, Google, Facebook, LDAP, WordPress, and other login choices. |
| [LoginLDAP](LoginLDAP-Plugin) | Connects an organization to LDAP or Active Directory. |
