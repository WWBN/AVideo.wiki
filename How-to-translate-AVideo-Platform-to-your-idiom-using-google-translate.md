# Translate AVideo into your language

AVideo's texts are stored in one file per language in the `locale` folder (for example `locale/pt_BR.php`). You can edit a translation on the built-in **Translate AVideo** page, and use any translation tool (such as Google Translate) to speed up the work.

An older [video tutorial](http://tutorials.avideo.com/video/how-to-translate-youphptube-to-another-language) shows the same process.

Visitors pick their language with the flag menu at the top of the site. The site's default language is set in **Admin Panel → Settings → Site Settings** → tab **Regular Configuration** → **Language**.

## Available languages

| Language | File |
| --- | --- |
| Arabic (Saudi Arabia) | `ar_SA.php` |
| Chinese | `zh.php` |
| Chinese (Traditional Han, Taiwan) | `zh_Hant_TW.php` |
| Czech | `cs.php` |
| Danish (Denmark) | `da_DK.php` |
| Dutch | `nl.php` |
| English (Australia) | `en_AU.php` |
| English (Canada) | `en_CA.php` |
| English (United States) | `en_US.php` |
| French | `fr.php` |
| German | `de.php` |
| Greek (Greece) | `el_GR.php` |
| Hebrew (Israel) | `he_IL.php` |
| Hindi (India) | `hi_IN.php` |
| Hungarian (Hungary) | `hu_HU.php` |
| Italian | `it.php` |
| Japanese (Japan) | `ja_JP.php` |
| Korean (South Korea) | `ko_KR.php` |
| Persian (Iran) | `fa_IR.php` |
| Polish | `pl.php` |
| Portuguese | `pt.php` |
| Portuguese (Brazil) | `pt_BR.php` |
| Russian | `ru.php` |
| Slovenian (Slovenia) | `sl_SI.php` |
| Spanish | `es.php` |
| Spanish (Chile) | `es_CL.php` |
| Swedish (Sweden) | `sv_SE.php` |
| Thai | `th.php` |
| Turkish | `tr.php` |

## Steps to Translate AVideo Platform

### 1. Back up the language file

**Advanced (server access needed).** Saving replaces the whole language file. Open a terminal on the server (SSH) and make a copy first. Replace `pt_BR` with your language code:

```bash
sudo cp /var/www/html/AVideo/locale/pt_BR.php ~/pt_BR.php.backup
```

### 2. Open the translation page

1. Sign in as an administrator.
2. Open `https://your-site.com/locale/` (replace `your-site.com` with your domain).
3. In the flag menu at the top right of the page, choose the language to edit. Its current translations should fill the middle column.

**Important:** if the middle column stays empty for a language that already has translations, do not click **Save File**: it would replace the existing file with only what you type. This can happen for language files with capital letters in the name (such as `pt_BR` or `zh_Hant_TW`). In that case, edit the file on the server or contribute through GitHub (see below).

The page has three columns:

- **Original words found**: every English text found in your AVideo installation, one per line.
- **Word Translations**: the translations, one per line, in the same order.
- **Translated Array**: the file content AVideo will save. It updates as you type.

### 3. Translate

Type the missing translations in **Word Translations**, on the same line as the original text.

To use a translation tool for many lines at once:

1. Click in **Original words found**, press **Ctrl+A** and **Ctrl+C**.

   ![Copy Original Text](http://streamphp.com/img/translation/translation1.png)

2. Paste into the translation tool and choose your language.

   ![Translate Text](http://streamphp.com/img/translation/translation2.png)

3. Copy the result and paste it into **Word Translations**.

   ![Copy Translated Text](http://streamphp.com/img/translation/translation3.png)

Check the result before saving:

- The number of lines must match the first column exactly. A missing or extra line shifts every translation after it.
- Keep codes such as `%s`, `%d` and `{currency}` unchanged.
- **Do not use double quotes (`"`) in a translation.** They break the language file and the site shows an error in that language. Use single quotes or typographic quotes instead.

### 4. Save

Click **Save File**. AVideo writes `locale/<language>.php`. Reload the site in that language to check it.

If the page says **You need to make your locale folder writable**, run this on the server (it lets the web server write the language files):

```bash
sudo chown -R www-data:www-data /var/www/html/AVideo/locale
```

### Creating New Language Files

The flag menu on the translation page lists only languages that already have a file. To add a new language, create its file first. The file name must be a language code AVideo knows (for example `fr_CA.php` for French (Canada)).

**Advanced (server access needed):**

```bash
sudo cp /var/www/html/AVideo/locale/en_US.php /var/www/html/AVideo/locale/fr_CA.php
sudo chown www-data:www-data /var/www/html/AVideo/locale/fr_CA.php
```

The new file starts as a copy of English. Reload the translation page, choose the new language, paste your translations into **Word Translations** and save.

### Adding Translations

Each language file is a list of lines like this one (from `de.php`):

```php
$t['%d Users linked'] = '%d verknüpfte Benutzer';
```

The left side is the original English text; the right side is the translation. A text with no translation is shown in English.

## Contributing to the AVideo Repository

An AVideo update may replace or conflict with a language file you changed on your server. To keep your work, send it to the project so it is included in future versions:

1. Fork [the AVideo repository](https://github.com/WWBN/AVideo) on GitHub.
2. Replace the file in the `locale` folder of your fork with your translated file.
3. Open a pull request describing the language you updated.

## Common problems

| Problem | What to do |
| --- | --- |
| The `/locale/` page says access denied | Sign in as an administrator. The page is not available when advanced configurations are disabled in the site's configuration file. |
| The site shows an error after saving | The file has a double quote or another broken line. Restore your backup copy, fix the translation and save again. |
| Some texts are still in English | They have no translation yet. Only texts that AVideo marks as translatable appear in the first column. After installing a new plugin, clear the cache (left menu → **Clear Cache Directory**) so its texts are listed. |
| My language is not in the flag menu | Create its file first (see **Creating New Language Files**). |
