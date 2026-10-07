# Articles plugin

The Articles plugin lets users publish text articles (rich text with images and links) on your site. Articles are listed together with your videos, but they have no video to encode or play.

The plugin is free and included with AVideo.

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **Articles** and turn on its switch.

## Write an article

Only users who can upload videos can write articles.

1. Open the upload menu at the top of the site (tooltip **Submit your videos**) and click **Add Article**.
   You can also open **My videos** and click the **Add Article** button.
2. Type the title and the text, and choose a category.
3. Save.
4. In **My videos**, check that the article status is **Active**, then open it while signed out to confirm that visitors can see it.

On a channel page, articles appear in their own **Articles** tab. You can hide this tab with the `showArticlesTab` option of the [CustomizeUser plugin](CustomizeUser-Plugin).

## Options

Open **Admin Panel → Plugins**, find **Articles** and click **Edit parameters**. All options are off by default. They also apply to the description of every video, because video descriptions use the same text editor.

| Option | What it allows |
| --- | --- |
| `allowAttributes` | Keeps extra HTML attributes in the text |
| `allowCSS` | Keeps style (CSS) settings in the text |
| `allowAllTags` | Keeps any HTML without cleaning it |

Leave `allowAllTags` off unless every author is fully trusted: with it on, an author can add scripts to your pages.

The plugin row also has two buttons for administrators:

- **Update Old Descriptions** converts plain-text video descriptions to HTML (line breaks and clickable links).
- **Revert Descriptions to NON-HTML** removes the HTML from video descriptions.

Both buttons change many videos at once. [Make a backup](How-to-make-a-backup) first.

## Problems

| Problem | What to do |
| --- | --- |
| **Add Article** is missing | Check that the plugin is enabled and that your account can upload videos. |
| Visitors cannot see the article | Check that its status is **Active** and that it is not restricted to a user group. |
| Formatting or embedded code disappears after saving | The text is cleaned for safety. See the options above. |
| The plugin row shows a red "Your directory must be writable" message | The web server cannot write to the folder shown in the message. See below. |

### Advanced (server access needed): "Your directory must be writable"

Open a terminal on the server (SSH) and paste the command below. Replace `/var/www/html/AVideo` if your site is installed in another folder.

```bash
sudo chown -R www-data:www-data /var/www/html/AVideo/vendor/ezyang/htmlpurifier/library/HTMLPurifier/DefinitionCache/Serializer
```

It makes the web server user (`www-data`) the owner of that folder. Reload the plugin list: the red message should be gone.

## Related pages

- [Uploading videos and other content](About-Video-Upload)
- [ImageGallery plugin](ImageGallery-Plugin)
- [VideoDocuments plugin](VideoDocuments-Plugin)
