# ADs: add banner ads to your site

Use **ADs** to place a sponsor image or an ad provider's code around your videos. An **ad position** is a space on a page, such as the banner above the player. You choose what goes into each space. The ADs plugin is free.

This guide starts with an image and a website link. You do not need to write code or change server files. You need an installed AVideo site and an **administrator account**. A creator who has been given permission should start with [Custom ads for creators](#custom-ads-for-creators).

| I want to… | Start here |
| --- | --- |
| Add a sponsor's clickable image | [Your first image banner](#1-add-your-first-image-banner) |
| Show two sponsors beside each other | [Split a desktop banner](#2-show-two-banners-side-by-side) |
| Paste code supplied by an ad network | [Use ad code](#3-use-ad-code-instead-of-an-image) |
| Check the exact place on a real page | [Preview and visitor checks](#preview-and-visitor-checks) |
| Let a creator manage their own images | [Custom ads for creators](#custom-ads-for-creators) |
| Put an advertisement before a video starts | [Video advertising options](AVideo-Platform-Advertising) |

## Open the banner editor

1. Sign in as an administrator. Open **☰** at the top left of your site.
2. Scroll to **Admin Menu** and choose **Plugins**.
3. Find **ADs** under **Installed Plugins**. Enable its switch if necessary; green means enabled.
4. On the ADs row, choose **Edit** to open the banner editor.

**Edit** opens the banner editor. **Edit parameters** opens the plugin's overall settings. These are different buttons. If the editor says the plugin is disabled, return to Plugins and enable ADs first.

The editor starts with **1 Position → 2 Image → 3 Link**. Choose a space in the **Position** list; the heading below confirms its name, device and crop size. The usual starting position is the desktop **Top banner** above the player. If it is already split, the editor starts with its visible **Left half**.

Start with this short walkthrough of the simplified editor:

<video controls preload="metadata" width="960" src="images/ads-split/editor-quick-start.mp4">
  <track kind="captions" srclang="en" label="English" src="images/ads-split/editor-quick-start.en.vtt">
  <a href="images/ads-split/editor-quick-start.mp4">Watch: A simpler first banner</a>
</video>

[Open the MP4](images/ads-split/editor-quick-start.mp4) · [English captions](images/ads-split/editor-quick-start.en.vtt) · [Transcript](images/ads-split/editor-quick-start-transcript.txt)

**Advanced** is closed until you need HTML/JavaScript or technical details. **Desktop layout** opens the one-banner/two-banner choice. Below the editor, **Where the ads appear** opens the optional map, **Real page preview** checks a real page, and **Ad positions** opens the detailed list. A chevron marks sections you can expand with a click or keyboard.

To use the optional map, open **Where the ads appear**, then choose **Video page**, **Home page** or **Channel page** and a space in the desktop/mobile diagram. The map, Position list and detailed list select the same editor; you do not need to use all three.

The map is a guide to possible spaces. Your home page layout, a category page or the absence of a featured video can change which spaces actually appear. Each position's **Where it appears** section describes the relevant pages.

## 1. Add your first image banner

Watch the full current workflow: open Plugins, enable ADs, choose **Edit**, select **Position**, crop an image, save its link and check the result on a video page.

<video controls preload="metadata" width="960" src="images/ads-split/first-image-banner.mp4">
  <track kind="captions" srclang="en" label="English" src="images/ads-split/first-image-banner.en.vtt">
  <a href="images/ads-split/first-image-banner.mp4">Watch or download: Your first image banner</a>
</video>

[Open the MP4](images/ads-split/first-image-banner.mp4) · [English captions](images/ads-split/first-image-banner.en.vtt) · [Transcript](images/ads-split/first-image-banner-transcript.txt)

Before starting, prepare an image with a clear message and the website address it should open. For a desktop **Top banner**, the editor uses **728 × 90 pixels**. Keep important text away from the edges so it survives cropping.

1. In **Position**, choose the desktop **Top banner (728 × 90)**.
2. Under **Image**, choose **Upload Image** and select your file.
3. Drag the image inside the crop frame and use the zoom slider to keep the important text visible. Choose **Save Image**.
4. In the image list below, enter the destination **URL**, including `https://`, and a short **Title**.
5. Choose **Save Order and Metadata**.
6. Open a video page as a signed-out visitor and check the banner and its link.

**Save Image** saves the picture. **Save Order and Metadata** saves the link, title and rotation order. Complete both steps to make a useful clickable ad. A saved image appears in the list; the position's image badge and thumbnail update too.

To change an existing picture, use its **Edit image** button, adjust the crop and choose **Save Image**. To remove it, use **Delete image**. If a position has several images, drag them into the order you want and choose **Save Order and Metadata**; they rotate as a slideshow.

**Already using ad code in this position?** Saving or deleting a site image clears that position's code. Keep a copy of the code before switching to images.

## 2. Show two banners side by side

Use a split banner to give two sponsors independent images and links in the same desktop space.

<video controls preload="metadata" width="960" src="images/ads-split/split-banner.mp4">
  <track kind="captions" srclang="en" label="English" src="images/ads-split/split-banner.en.vtt">
  <a href="images/ads-split/split-banner.mp4">Watch or download: Show two banners side by side</a>
</video>

[Open the MP4](images/ads-split/split-banner.mp4) · [English captions](images/ads-split/split-banner.en.vtt) · [Transcript](images/ads-split/split-banner-transcript.txt)

1. Select the desktop **Top banner**, **Second banner**, **Channel top banner** or **Between video sections**.
2. Open **Desktop layout**, then choose **Two banners side by side**. This saves immediately.
3. Under **Choose what to edit**, select **Left half**. Upload its image, choose **Save Image**, enter its URL/title and choose **Save Order and Metadata**.
4. Select **Right half** in the same diagram and repeat for the other sponsor.
5. Check the result as a visitor. At full desktop width, each half is **half as wide as the banner and just as tall** (a 728 × 90 banner gives two 364 × 90 halves), with a **16-pixel space** between the ads.

The same diagram appears on the original banner and on both halves, so you can move between them without losing your place. Its thumbnails and badges help you see which part has images or code.

![Opening Desktop layout and switching to two side-by-side banners in the current editor](images/ads-split/editor-split.webp)

To return to the original banner, select **Whole banner** and choose **One banner**. Your original images and code are preserved. The two halves are preserved too, ready to use again when you switch back. Each of the four desktop banners has its own layout choice, initially **One banner**.

Banners are centered within their page area and have a small **Advertisement** caption. A banner is never wider than its configured size, so a 728 × 90 image stays at its native width on a large screen rather than stretching across the page. The two-half area is the banner width plus its 16-pixel gap. Both kinds shrink to fit smaller spaces.

If only one half has an ad, it stays on its own side. If both halves are empty, nothing is shown. On narrow desktop windows, halves shrink while keeping their shape; content taller than that shape is clipped within its half.

**Phones and tablets keep using their mobile positions.** Splitting a desktop banner does not create or replace a mobile ad.

## 3. Use ad code instead of an image

Use this option when a provider gives you HTML or JavaScript. Only site administrators can edit code in the site ads editor.

<video controls preload="metadata" width="960" src="images/ads-split/code-and-preview.mp4">
  <track kind="captions" srclang="en" label="English" src="images/ads-split/code-and-preview.en.vtt">
  <a href="images/ads-split/code-and-preview.mp4">Watch or download: Ad code, previews and mobile positions</a>
</video>

[Open the MP4](images/ads-split/code-and-preview.mp4) · [English captions](images/ads-split/code-and-preview.en.vtt) · [Transcript](images/ads-split/code-and-preview-transcript.txt)

1. Select the position you want, including a left or right half if you use a split layout.
2. Open **Advanced → Ad code / Details** and paste the provider's code into **Ad code**.
3. Choose **Save ad code**. It saves only the selected position.
4. Check the site as a visitor. For network ads, approval and ad availability are controlled by the provider.

Choose either site images or site code for each position to avoid surprises. **Saving or deleting a site image clears that position's code**, including when deleting the last image. Clearing the code can reveal an image that was already saved.

On a creator's video/channel, a permitted custom image from that creator takes priority. When the creator has no image, site code comes before fallback site images. On pages without a creator, site images come before site code. See the [technical ADs reference](Technical-Plugin-ADs) for implementation details and examples that also work in dynamically loaded page sections.

## Preview and visitor checks

- Below the image editor, **Show preview** loads a real page and outlines the selected position. Selecting a different position updates it.
- **Reload** refreshes the preview. **Open in a new tab** opens the same page separately. **Close preview** hides and stops it.
- **View on site**, beside a position heading, opens a sample page with the position highlighted. Open **Where the ads appear** to find **Show Ads Positions**, which marks positions on the home page. Only administrators see these debugging marks.
- A preview can legitimately have no ad: the current layout may omit that space, or your own subscription may remove ads. **Use a private window, signed out, to check what visitors see.**

A mobile preview selects the mobile ads even when you are using a desktop browser. The rest of the page still follows your browser, so also check on a real phone or with your browser's mobile-device emulation.

### Choose the matching mobile position

In **Mobile (phones and tablets)**, choose the matching **Top banner**, **Second banner** or other position and add its image/code separately. The mobile **Second banner** is supported. The **Sidebar rectangle** uses the same 300 × 250 image/code on desktop and mobile; it needs no duplicate mobile setup.

| Editor position | Typical place | Image crop size |
| --- | --- | --- |
| Desktop Top banner | Above the video player; home page placement depends on the layout | 728 × 90 |
| Desktop Second banner | Below the player; home page position depends on the layout | 728 × 90 |
| Desktop Channel top banner | Above the channel cover | 728 × 90 |
| Desktop Between video sections | Between rows/sections on home and channel pages | 728 × 90 |
| A left or right half | One side of its split desktop banner | Half the banner width × the banner height (364 × 90 by default) |
| Featured video banner / Sidebar rectangle | Beside featured content or in the video sidebar | 300 × 250 |
| Mobile positions | The matching spaces on phones/tablets | 300 × 250 |

Gallery category pages intentionally omit the top banner. A position beside a featured video needs that featured area to be present. The map and **Where it appears** help you select an appropriate page to check.

## Custom ads for creators

An administrator can let a creator manage their own images on their videos/channel.

1. In **Edit parameters** for ADs, check **Show Advanced Options**. Enable the relevant position's `AllowUserToModify` option.
2. In the user administration area, edit the creator, enable **Can have custom ads**, and save.
3. The creator opens **☰ → Custom ADs** and adds images, links and titles using the same image workflow above.

Creators only edit their own images; they do not get site-wide code editing or layout controls. While a desktop banner is split, allowed creators can edit its halves. When it is set to one banner, those half tabs are not offered. The site administrator controls the desktop layout and the allowed positions.

## Administrator settings

Use **Edit parameters** on the ADs plugin row for settings that apply beyond the current image. Names containing a position apply only to that position; half positions follow their original banner's video-page and creator permissions.

| Setting | What it changes |
| --- | --- |
| `doNotShowAdsForPaidUsers` | On by default. Hides banners, including site-image fallback, for viewers whose plans remove site-wide ads. |
| `bannerIntervalInSeconds` | Seconds between images when a position has several; default 5. |
| `<position>ShowOnVideoPlayerPage` | Whether the position is shown on video pages; an advanced option. |
| `<position>AllowUserToModify` | Whether permitted creators can use their own images there; an advanced option. |
| `<position>Width` / `<position>Height` | The size used to crop images and the largest width the ad takes on the page. Change the banner size here; the halves of a split banner follow it automatically. |
| `<position>Label` | Label used by the position/debug tools; an advanced option. |

The normal editor supplies the layout choices and code fields; you can also manage those values in **Edit parameters**. For exact parameter names, the unchanged API catalog and developer behavior, use the [technical reference](Technical-Plugin-ADs).

## Remove an ad

Select the position, empty **Ad code** and choose **Save ad code** if it contains code. Delete its images as well. For a split banner, check each half. Switching to **One banner** only hides the halves; it does not delete them.

## Common questions

| What happened? | What to check |
| --- | --- |
| I cannot see **Plugins** or **Edit** | Sign in with an administrator account. A creator with permission uses **Custom ADs** instead. |
| I saved the image, but its link does not work | Enter a full `https://` address in the image list, then choose **Save Order and Metadata**. |
| The original banner disappeared | **Two banners side by side** displays the halves instead. Add ads to them or choose **One banner**. |
| The desktop ad does not appear on a phone | Configure the matching position in the **Mobile** list. Desktop halves are separate. |
| Preview shows outlines but no ads | Your account may have an ad-free plan. Check in a private window, signed out. Also check whether the layout displays that position. |
| I saved code and still see an image | Review the image/code precedence above. Keep only the method you want in that position. |
| A network ad remains empty | Check your ad blocker and the provider's approval/fill status. For technical diagnosis, see [browser console help](Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors). |
| The creator cannot find **Custom ADs** | Check **Can have custom ads** on the user and `AllowUserToModify` for at least one position. |

## About these videos

Recorded in the real local AVideo interface in Chrome on **November 24, 2026**, against the reviewed **ADs 1.2** implementation. They show actual menu navigation, file-input selection, cropping, saves, layout changes and visitor results. The Academy/Community banners are original demonstration material. Example links use `example.com`; the code example is illustrative HTML/JavaScript, not an activated ad-network account.

The English narrator is the **synthetic OpenAI Cedar voice**, generated through the OpenAI API with a natural software-demo delivery. English captions and transcripts accompany every video. Sign-in, passwords and tokens are excluded; the wallet amount is blurred. Chapter cuts shorten idle navigation, loading and save waits, while the AVideo interface stays on screen throughout. Mobile footage uses an actual mobile user agent and 390-pixel viewport.

All four videos show the **current simplified editor**. The three full walkthroughs were re-recorded after the screen was reorganized: they use **Position**, open **Desktop layout** for split banners and **Advanced** for code, and use the optional preview below the image editor. The visitor views show the current **Advertisement** caption, bounded banner width and spacing between the two halves. The layout animation above was replaced with a recording of these same controls.

These are completed local demonstrations. The test site's original plugin settings, creator options and ADs files/directories are restored afterwards. The recordings do not demonstrate a live ad-network impression, earnings, payment or a real broadcast. Your site's theme, layout, subscription rules and permissions may change what appears.
