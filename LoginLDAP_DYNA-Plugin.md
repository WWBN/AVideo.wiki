# LoginLDAP_DYNA plugin

LoginLDAP_DYNA creates AVideo users and user groups from a CSV file exported from a directory. It does **not** add a sign-in button: users still sign in with [LoginLDAP](Configure-LDAP-Plugin). It is not included in AVideo and is not in the [AVideo plugin marketplace](https://streamphp.com/marketplace/) at the moment; this page is for sites that already have it.

It was built for one specific export format. Use it only if your file matches the format below.

## File format

Each line describes one user. AVideo reads only:

- the user name, written as `S=Z123456` (the letter **Z** followed by 6 digits). Lines without it are skipped;
- the user's groups, written as `CN=GroupName` (as many as needed on the same line).

## What one import does

**Back up the database before every import** ([How to make a backup](How-to-make-a-backup)). Each import:

1. removes **every** AVideo user from **every** user group;
2. if `inactivateAllUsers` is on, makes every user inactive except the administrator running the import;
3. for each line, creates or updates the user `Z123456`: name = user name, a new random password, e-mail marked as verified, account active, and upload permission set from `canUpload`;
4. puts the user in the groups from the line, creating groups that do not exist yet.

## Options

**Admin Panel → Plugins** → **LoginLDAP_DYNA** → **Edit parameters**:

| Option | Default | What it does |
| --- | --- | --- |
| `inactivateAllUsers` | off | Makes all users inactive before the import, so only users present in the file stay active |
| `canUpload` | off | Gives imported users permission to upload videos |
| `userGroups` | empty | One group name per line. If filled, only these groups are imported; other `CN=` names are ignored |

## Run an import

- **From the browser:** **Admin Panel → Plugins** → **LoginLDAP_DYNA** row → **Upload file** → choose the `.csv` file → **Upload**. The result of each line is shown below the form.
- **Advanced (server access needed)**, for large files: open a terminal on the server (SSH) and run (replace the file path):

  ```bash
  cd /var/www/html/AVideo/plugin/LoginLDAP_DYNA
  sudo -u www-data php process.php /path/to/users.csv
  ```

## Problems

| Problem | What to check |
| --- | --- |
| "Found 0/... lines in the CSV" | The lines do not contain `S=Z` followed by 6 digits. |
| Users lost groups that were added by hand | Expected: every import first removes all users from all groups. |
| Imported users cannot sign in | They have a random AVideo password. Turn on and configure [LoginLDAP](Configure-LDAP-Plugin). |
