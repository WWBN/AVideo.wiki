# VideoDocuments plugin

The VideoDocuments plugin attaches files to a video, such as a PDF handout, slides or a spreadsheet. The files are listed on the video page under a **Documents** title, and viewers download them with one click.

VideoDocuments is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Enable it

1. Go to **Admin Panel → Plugins** and find **VideoDocuments**. If the row shows **Install tables**, click it first.
2. Turn on the switch.
3. Optional: click **Edit parameters**.

| Option | Default | What it does |
| --- | --- | --- |
| `title` | Documents | Title shown above the file list on the video page |
| `allowedExtensions` | doc, docx, xls, xlsx, ppt, pptx, pdf, txt, mp4, webm | File types offered in the upload window |

Remove the file types your site does not need.

## Attach a file to a video

You can attach files to any video you are allowed to edit.

1. Open **My videos**.
2. On the video row, click **Upload a Document**.
3. Choose the file and click **Save changes**.
4. Open the video page and check that the file is listed.

To remove a file, open the same window and click the red trash button next to it.

## Good to know

- Files are stored inside the database, not in the `videos` folder. Large files make the database (and its backups) bigger. Prefer small files.
- Files are always downloaded, never opened inside your site.
- Treat attached files as public to anyone who can open the video page. Do not attach private or confidential files.

## Problems

| Problem | What to do |
| --- | --- |
| **Upload a Document** is missing | Check that the plugin is enabled and that your account can edit the video. |
| The file type cannot be selected | Add its extension to `allowedExtensions`. |
| Upload of a big file fails | The file is larger than your PHP upload limit (`upload_max_filesize`, `post_max_size`) or your database packet limit. Use a smaller file. |
