# Technical frontend and player integration

Audience: developers. Baseline reviewed: 2026-10-29.

## Page and asset composition

Core pages use shared PHP views and `Page` helpers. Plugins add assets/markup through render hooks or page-specific includes. Inspect the actual page's head/footer and Page extra scripts/styles before assuming an installed npm dependency is loaded globally.

`package.json` describes dependency ranges; the lockfile describes resolved install versions. A local node_modules tree can differ from both. The default legacy UI loads the bundled Bootstrap 3 path; Bootstrap 5 exists as an optional compatibility path. Match the actual page rather than mixing markup/attributes from both versions.

## Shared utilities

| Need | Existing integration to inspect |
| --- | --- |
| Async loading state | `modal.showPleaseWait()` / `modal.hidePleaseWait()` |
| Server-response feedback | `avideoResponse()` and `avideoToast*()` |
| Alerts/dialogs | `avideoAlert*()`, `avideoConfirm*()`, iframe/modal helpers |
| Additional page assets | The `Page` object's `setExtraScripts()` / `setExtraStyles()` |
| Image cropping | `getCroppie()` / `saveCroppieImage()` |
| Rich text | `getTinyMCE()` and display-side content handling |
| Guided workflows | `getTourHelpButton()` / `startTour()` |
| Date/calendar/chart widgets | Existing bundled library and nearest page implementation |

Use the [source references](https://github.com/WWBN/AVideo/wiki/Technical-Reference-Index) for exact declarations and overloads. Not every similarly named utility is a stable public interface.

## Reusing management components

The standard page head loads `view/css/main.css` and `view/css/avideoDataTable.css`. Use these classes in the Streamer and plugin views. The video manager keeps its own filters and bulk actions in `content-manager.css`.

| Task | Shared pattern |
| --- | --- |
| Title and actions | Use `Page::getPanelHeader($title, $icon, $actionsHtml, $subheading)` for a translated plain-text title, an icon class and optional trusted button markup. Pass `true` for an h2. Separately distributed plugins supporting older core versions can use the same `panel-heading content-page-header`, `content-heading` and `content-toolbar` classes. Keep joined controls in Bootstrap button groups. |
| Long option lists | Group native radio buttons or checkboxes in a labelled fieldset. Use `content-choices` for the scrollable list. |
| Editing a list | Place the form and a div containing the table inside `content-editor`. They stack when the available width shrinks, including in the admin panel. |
| Tabs and buttons | Add `content-tabs` to Bootstrap 3 `nav nav-tabs`. Use one primary action, default secondary actions and translated labels for icon buttons. |
| Wide tables | Use `avideoDataTable()` with `avideoControls: true` for standard controls. The default layout scrolls only the table. For a native DataTables 1.x layout use `dom: window.avideoTableLayout`. Keep native scroll options or custom layouts when required. Wrap related row commands in `avideo-table-actions`. |

See the Categories view and the Bookmark editor for examples. Test switching between records, clearing after an edit and returning to a filtered tab. A form reset alone can retain hidden record IDs.

The My Comments page includes `view/videoComments.php` with `commentListsOnly` enabled to share rendering and interactions. Use the comment and video data attributes for cards that can appear on multiple tabs. Keep pagination and retry state local to each list.

### Customize colors and images

The Customize plugin and Streamer ship separately. The color editor posts changed fields to `page/colorsSave.json.php`. Reset uses the same writer with the bundled SCSS. The writer compiles with scssphp, stages the CSS returned by `getCss()` and replaces `videos/cache/custom.css` after a successful save. Startup rebuilds a missing or empty file. The shared header looks up Customize in the current scope, including inside `Page::getHead()`. Check for an enabled plugin, `showCustomCSS`, the classic Bootstrap layout, the Default light theme and a nonempty stylesheet.

For placeholders, the Images tab uses the shared responsive Croppie editor. Initialize each crop when its pane becomes visible. Save the selected type with its original pixel dimensions and refresh the preview when restoring a default. Test direct upload, library selection, save, reload and restore on an unused placeholder.

## Player behavior

The existing player is shared by video pages and enabled player plugins. Additional controls, advertisements, subtitles, quality selectors, previews, overlays and media-session behavior can interact. Find the hook or initialization stage that adds a feature before creating another player instance.

Check actual source URLs, MIME/content, playback state and dependent requests. A player error can originate in HLS delivery, authorization, an ad integration, unavailable subtitles or browser policy rather than the skin.

## Layout compatibility

Gallery, YouPHPFlix2, FirstPageChannelList and shared Layout wrappers can render common components differently. Changes to shared navigation/cards/player/modals need the relevant homepage modes, mobile breakpoints and light/dark themes checked.

### Gallery discovery

On the Gallery home page, only a saved `avideo.gallery.galleryRepeats` value of `0` hides repeats. A missing preference, blocked storage or `1` leaves the checkbox checked. Both the parser and `discovery.js` use that checkbox. Only visible cards above the current row contribute IDs, including the active featured video. A nonempty row with all IDs already visible keeps its heading and shows one translated `.galleryRepeatNotice` while expanded. Its button toggles that row without writing to storage. Folding, reopening and resizing reuse the button. The existing `galleryPosition` history entry restores the open sections when the viewer returns with Back. Changing the global checkbox clears local reveals. Run `node --test tests/gallery-filter-rows.test.cjs` to check both loading phases.

Gallery, the channel page and the channels directory use the same `createGallerySection()` renderer and `.galleryCards` styles. Only `.galleryDiscovery` has a toolbar and homepage controls. Player recommendations use the same thumbnail renderer and the common rules in `plugin/Gallery/style.css`. The web Gallery page loads `plugin/Gallery/view/discovery.js` and `discovery.css` through Page. The script enhances existing video cards, including cards appended later. Keep the original thumbnail and progress renderer, download permissions, plugin action hooks and fullscreen selectors. The date control reads the alternatives produced by `galleryDateLabel()`. The exact format comes from CustomizeAdvanced. Browser preferences use the `avideo.gallery.` local storage prefix.

`ContinueWatching` and `ForYou` participate in Gallery's section ordering. Only the signed-in web home page requests these rows. YouPHPFlix2 1.2 also calls `galleryPersonalRows()` for Continue watching and renders the results through its existing `row.php`. Call `galleryIsDiscoveryHome()` before `unsetCurrentPage()`, which writes page 1 into the request. Never include them in the shared API first-page cache. `discovery.php` takes the last 100 account statistics in descending ID order, keeps the latest position per video, and checks up to 24 recent IDs through the normal video listing. A position within five seconds of the end follows the PlayerSkins restart rule. Recommendations score up to 36 recent catalog entries by channel and category frequency, excluding recent history. No recommendation data is stored. The initial row size comes from each section's RowCount, capped at two on phones and four on tablets. View all expands the bounded selection.

First paint: `Layout::getTagsLinkCSS()` loads every stylesheet outside `Layout::$criticalCSS` asynchronously (`media="print"` swapped on load). `discovery.css` and `flickity.min.css` are in that list, because Flickity measures its cells when it starts: without its CSS the category strip cells were measured as full-width blocks and the strip stayed empty. Everything that changes geometry before the script runs is server-side or CSS: the card title is printed in `.galeryDetailsContent` by `galleryCardTitle()` when `$global['galleryDiscovery']` is set (`modeGallery.php`, `channel.php` and `channels.php`), the category strip styles use `body:has(.galleryDiscovery) > .HorizontalFlickity` and reserve its 58 px height, the combined highlights hide the featured carousel with `hidden` when `BigVideoLive.php` set `$global['galleryBigVideoLiveShown']`, and `displayOptions.php` applies the saved density and folded rows with an inline `doNotSepareteTag` script (removed by `discovery.js` once its classes hold them). discovery.js adds the **All** chip before Flickity starts and reselects the active cell after `ready.flickity`. The same inline script defines `window.galleryFilterRows()` (repeated videos and the extra cards of personal rows) and runs it from a `MutationObserver` while the rows are parsed: observer callbacks run before the next paint, so the rows never shrink in view, including a reload that restores a scroll position. `discovery.js` calls the same function after every change; keep the filter in that one place. While parsing, a showcase folded by a saved preference does not count its video (`savedFold()` maps `.gallery-featured-wrap` to the `highlights` key). On `slid.bs.carousel`, the newly active featured video replaces the previous one in the filter only after a slide the viewer chose (pointer or key on the showcase less than 1 s before `slide.bs.carousel`): the automatic cycle would move the row cards every few seconds. When the live ends (`hideBigVideo` → `slideUp`) and the featured videos take its place, the rows are filtered again. Home row titles reserve 72 px (`:has(.galleryToolbar[data-home="1"])`) for the 36 px fold and View all controls that `discovery.js` adds; otherwise every title grew when the script ran, moving a restored scroll position. `mainArea.php` decides whether to print the live player and featured videos with `getSearchVar()`, as the page title does, so a search for `0` hides them like any other search. Gallery renders relative dates from PHP so the default does not change the row width when JS applies preferences. Other late reflows that were removed: the Shorts carousel (`plugin/Shorts/row.php`, cells arrive by AJAX) keeps a placeholder of its cell height until the first answer (`shortsLoaded`); the download list that `enhanceCard()` moves into the card menu is hidden until then; the featured carousel stacks its slides in one grid cell so the rotation keeps the tallest slide's height (their images already load eagerly); the LiveUsers count, the featured details icons and the icons of the card description (details, channel and date lines) have fixed widths, because the spinner and Font Awesome arrive later; a stray `}` at the top level of a stylesheet makes the browser drop the next rule (it once removed `--gallery-line`/`--gallery-wash`), which `tests/gallery-layout.test.cjs` checks for the Gallery and catalog sheets; `plugin/PlayLists/style.css` (4 KB, the add-to-playlist button) is critical. The remaining navbar shift (about 0.002) comes from the asynchronous Font Awesome stylesheet, which is global.

Listing pages (`?showOnly=` rewritten from `/recently-added`, `/most-watched`, `/suggested`...) print `galleryListingNav()` from `BigVideo.php` (Go Back with the same home URL plus chips for listings active in Sort Sections) and the row title as the page `h1`. Category pages print `galleryCategoryHeader()` from `mainArea.php` (h1, video count, plain-text description, BreadcrumbList JSON-LD); it consumes `canPrintCategoryTitle()` so the category row skips its repeated title, and it is skipped when `Category.php` already printed its own heading (`CategoryDescription`). `getShowOnlyListing()` (objects/functions.php) maps each `showOnly` key to its path and default title; `getListingCanonicalURL()` gives listings `/<path>?page=N` (they have no `/page/N` route) and the home and categories `/page/N`. `getHTMLTitle()` and the meta description use those titles instead of the raw keys and drop repeated parts. A page with its own address that renders the generic site tags (`getOpenGraphSite()`) sets `$global['openGraphPageURL']` for its canonical, og:url and twitter:url: `view/channels.php` (keeps `user_groups_id`, and `page` only without a search) and `view/listCategories.php`. The public policy page sets its own address in `view/policies.php`. Without it the tags keep the site root, which the dynamic live link page relies on (`tests/Security/LiveLinkDynamicOgUrlTest.php`).

Layout's Animated background holds the layout origin at zero and animates the light height and CSS `translate` separately from the existing scale. Reduced motion stops the lights. Flix exposes an accessible catalog heading without adding a visible row above the hero.

The same critical list covers the authentication, age overlay, directory, channel, Flix, related videos and video details styles when a page includes them. Keep the shared button and card radii in `view/css/main.css` so the theme and component styles agree.

### Navbar and sidebar geometry

On channel pages up to 768 px wide, Chat2 opens over the content. Its `mobile.css` removes the desktop right margin from both the page and the navbar when `Chat2StaticRight` is active. This stylesheet ships with the separately versioned Chat2 plugin. Its `chatIframe.html` owns the desktop margin and cancels a pending collapse when the panel reopens. The shared Flix link handler also runs on channel pages and must leave that class to Chat2.

The core shell is rendered by `view/include/navbar.php`, `navbarMenuAndLogo.php` and `navbarSidebar.php`, with `view/css/navbar.css` and `view/js/navbarLogged.js`. The top-left `buttonMenu` remains the open/close control. The `.compressMenu` control lives in `.sidebarViewControls` at the bottom of the desktop sidebar; its existing `YPTSidebarCompressToggle()` entry point remains available.

`navbarLogged.js` measures the actual navbar height and observes changes with `ResizeObserver`. The root `--navbar-height` property positions the fixed sidebar and drawer backdrop and determines the content's top padding. Do not restore theme-specific 42/50/60 px sidebar margins: the themes have different borders, fonts and controls. Do not put a transform, filter or backdrop-filter on `#mainNavBar`; the sidebar, backdrop and action dropdowns have fixed positioning inside it.

At widths of 992 px and above, the sidebar is beside the page: its normal width and body margin are 256 px, or 72 px in compressed mode. Below 992 px it is a drawer with no body margin. The mobile search/action layout has its own 767 px breakpoint. On entering drawer mode the desktop preference is kept; on returning to desktop it is restored. Drawer open/close actions do not write `menuOpen` or `menuCompressed`. Closing the desktop sidebar clears the compressed preference so reopening shows labels.

Plugin entries must keep working as either `<li><div><a class="btn btn-*">` or `<li><a>`. Core selectors provide their row/icon alignment and use the theme's button colors for icon accents. Plugins should not need new markup to use the shared menu.

The notification count in `topMenuUserNotifications` stays in the normal flow beside the bell inside its action button. The horizontal action strip clips vertical overflow; an absolutely positioned badge extending below the button is cut off. Keep the zero-notification visibility rules intact when adjusting this layout.

The avatar menu is rendered by `navbarRightProfile.php`; preserve `rightProfileButton`, `rightProfileBtnGroup`, `toogleRightProfile()` and the `navBarProfileButtons()` hook. Its profile list scrolls within the viewport. The theme submenu stays in normal flow with `float: none` and its own bounded scroll area, rather than a panel extending outside the screen. Text, hover and focus colors use `--navbar-menu-text`, sampled from the theme's dropdown/button colors. The danger tint on Sign out keeps the label and icon legible. Theme links remain keyboard reachable; selection closes the profile menu even when the plugin stops event propagation. Closing resets the theme submenu/preview, rapid reopening cancels the old close timer, and reduced motion closes immediately and finishes the preview's jQuery fade. Below 992 px the profile's hover preview is hidden to keep the controls clear; theme selection remains available in the scrolling list.

When the Layout dark-mode switch is present, the core synchronizes its `darkThemeCSS` stylesheet through DOM link creation and refreshes the menu color variables on stylesheet load. This avoids depending on literal `<link>` markup inside inline scripts, which page rendering can extract. The switch remains keyboard accessible; reduced-motion preferences also cover the hamburger SVG and drawer transitions.

The sidebar and menu/logo PHP fragments are cached per logged-in session. Reauthenticate or renew that session cache when validating markup changes; a CSS refresh alone does not update cached PHP output. Wait for the stylesheet, layout observation and finite animations before measuring geometry in a browser test.

## Diagnosis

### Video manager stored values

In `view/managerVideos_body.php`, `saveVideo()` copies each `.externalOptions` input value using `externalOptionsObject[name] = $(this).val()` before JSON serialization (GHSA-m8f6-j929-7gm2). Stored values remain data, including quotes, backslashes and line breaks. The server continues merging existing and submitted option keys; plugin hooks and their independently stored options retain their existing contracts. The core inputs are `views_count`, `videoStartSeconds` and `videoSkipIntroSecond`.

The next-video label uses a DOM element's `title` and `textContent` properties before serializing its `outerHTML`. Video title sanitization preserves apostrophes, so concatenating a title into a quoted HTML attribute is unsafe even after `safeString()`. The label retains the complete tooltip and the existing 18-character truncation plus two dots for titles longer than 20 characters. Local regression coverage is in `ManagerVideosExternalOptionsEvalTest.php` and `ManagerVideosNextTitleEncodingTest.php` under `tests/Security/`; JavaScript runtime checks skip when Node is unavailable. These checks do not establish authenticated browser or playback integration behavior.

### Current-page URLs in templates

Local security review on 2026-11-23 (GHSA-qmxq-pxm6-q5w8): `objects/functions.php::getSelfURI()` retains `PHP_SELF`/PATH_INFO for legacy IIS routes through `/index.php/{path}`. It percent-encodes raw control characters, whitespace, quotes, angle brackets, backslashes and selected unsafe delimiters; existing percent escapes remain unchanged. A raw apostrophe or space therefore changes representation, while parsed query values and nested redirect URLs retain their meaning. Do not decode the result before embedding it in a template, and continue using escaping appropriate to the output context.

URL encoding alone does not protect a CSS comment: an asterisk followed by a slash is valid in a URL and terminates the comment. `plugin/MobileYPT/head.php` now keeps its Bootstrap override comment static rather than inserting the current URL. MobileYPT's Chat2 exclusion and color overrides retain their existing behavior. This change belongs to the Streamer checkout; MobileYPT reports plugin version `1.0` and schema version `2`, so those version labels alone do not establish whether the correction is installed.

Regression coverage: `tests/Security/SelfURIPathInfoXSSTest.php` exercises decoded PATH_INFO, ASCII delimiters, existing percent escapes, language/pagination query helpers, nested redirects, video identity, the mobile test-host rewrite and the rendered MobileYPT CSS. These local tests do not establish end-to-end compatibility with IIS, a native mobile app, a live socket server or authenticated payment/login flows. The Chrome browser host was unavailable during this review; browser application of injected/imported CSS was not exercised.

### Video Source tag encoding and caches

`objects/functionTags.php::getVideoTagsSource()` HTML-escapes the hostname from `videoDownloadedLink` with `ENT_QUOTES`, UTF-8 and `double_encode=false` (GHSA-2qq6-qfcq-jmr9). The videos manager inserts tag text as HTML; trusted icon tags keep their existing markup. Normal hostnames, previously encoded entities, the `Local File` label and empty links retain their behavior. JSON-body imports can populate the stored link after bootstrap request filtering, so the Source producer must escape the host independently of the import transport.

Both `Video::getTags()` and `getVideoTags()` use the `getTags_v2_<type>_<language>` cache suffix; keep the versions synchronized. `Video::getInfo()` uses `getVideoInfo_v2_<language>` because its cached rows also contain tags. The personal video-info cache, playlist list/item snapshots and API catalog cache keys also carry the new format version. These versions exclude entries containing pre-fix raw Source text without waiting for expiration or deleting other caches. The requested tag lifetime is 1–5 hours, but cache refresh limits and backend behavior can cause older entries to be read without an age limit. The PHPUnit regression test is `tests/Security/VideoTagsSourceXSSTest.php`.

Capture the failing request and console error, identify which file loaded the script, confirm actual library/runtime versions and trace the event to its server endpoint. Preserve input/output contracts and loading/error states. Browser console inspection should not expose credential-bearing request URLs in reports.

No browser UI, player/media or theme compatibility tests were run by generating the documentation.
