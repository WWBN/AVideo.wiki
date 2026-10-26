# VideoDocuments plugin

The VideoDocuments plugin attaches files to a video, such as a PDF handout, slides or a spreadsheet. The files are listed on the video page under a **Documents** title, and viewers download them with one click.

This is a separately distributed commercial add-on. See the [AVideo plugin marketplace](https://streamphp.com/marketplace/) or contact AVideo for package availability. A catalog entry does not necessarily mean the package is available for purchase.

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
3. Click **Browse**, choose the file, check its name in the preview and click **Save changes**. Use **Remove** to clear a selection before uploading.
4. Open the video page and check that the file is listed.

To remove a file, open the same window and click the red trash button next to it.

## Good to know

- Files are stored inside the database, not in the `videos` folder. Large files make the database (and its backups) bigger. Prefer small files.
- Files are always downloaded, never opened inside your site.
- Downloads require an active attachment and permission to watch its video, including any video password. File names and attachment metadata can appear with public video metadata. Verify access using a viewer account before attaching restricted material.

## Problems

| Problem | What to do |
| --- | --- |
| **Upload a Document** is missing | Check that the plugin is enabled and that your account can edit the video. |
| The file type cannot be selected | Choose a supported type listed above and allow its extension in `allowedExtensions`. Extension and detected content type must agree; renaming a file is insufficient. |
| Upload of a big file fails | The file is larger than your PHP upload limit (`upload_max_filesize`, `post_max_size`) or your database packet limit. Use a smaller file. |

## Compatibility and checks

The current review covers VideoDocuments **1.1**. Supported defaults are Word, Excel, PowerPoint, PDF, plain text, MP4 and WebM; extension and detected MIME type are validated. A custom extension alone does not add a content validator. No wallet plugin is required for ordinary attachments, and this interface does not sell individual documents.

Local validation covered real multipart uploads, byte-for-byte downloads, deletion, rejected mismatched file types and ownership restrictions. The complete file-picker, upload, download and deletion flow was also checked in Chrome on desktop and at a 390 × 844 mobile viewport. The upload window and its Browse button were checked at widths of 320, 390, 768, 1024 and 1920 pixels. Successful uploads show confirmation and refresh the attachment list. Rejected files show the server's validation message and release the loading indicator.
