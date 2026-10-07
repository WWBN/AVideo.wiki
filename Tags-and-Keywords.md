# Tags and keywords

Search engines read hidden information ("meta tags") in the header of each page, such as a description and keywords. This page explains where to set them in AVideo, and how this differs from video tags.

## Site keywords

AVideo adds a `<meta name="keywords">` tag to every page. Its words come from the `keywords` option of the [CustomizeAdvanced plugin](CustomizeAdvanced-Plugin) (default: "AVideo, videos, live, movies").

1. Go to **Admin Panel → Plugins**, find **CustomizeAdvanced** and click **Edit parameters**.
2. Change `keywords` to words that describe your site, separated by commas.
3. Save.

## Page description

- On a video page, the description meta tag is made from the video's own description and category. Write good descriptions for your videos.
- On other pages, it uses the site description set with the [Customize plugin](Customize-Plugin) (paid add-on): **Customize Site** button on the plugin row, **Metadata** tab, **Description**. The same tab also has the **About** page text and the **Footer**.

## Video tags

Tags are keywords you attach to each video, shown on the video page, with a page per tag. They come from the free [VideoTags plugin](VideoTags-Plugin).

## Other meta tags

To add any other tag to the header of every page:

1. Open **Site Configurations** and the **Script Code** tab.
2. Paste the tags in **Head Code** and save.

More details: [Add a custom CSS or JavaScript](Site-Design-and-Templates#add-a-custom-css-or-javascript).

Example: name the author of the site.

```html
<meta name="author" content="Your Name">
```

Do not add another `keywords` tag here: AVideo already prints one, so use the CustomizeAdvanced option instead.
