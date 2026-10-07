# Autoplay and Browser Policies

The browser, not AVideo, decides whether a video may start by itself. Most browsers block autoplay **with sound** until the visitor has interacted with the site (clicked or tapped). Some block autoplay completely. No video player can override this.

### Our Solution

When a page with a player opens and autoplay is on, AVideo first tries to play the video with sound. If the browser blocks that, AVideo tries again with the sound muted.

### Autoplay Behaviors

1. **The browser allows autoplay with sound**: the video starts with sound. This usually happens after the visitor has already clicked on your site, or allowed autoplay for it in the browser settings.
2. **The browser allows only muted autoplay**: the video starts muted. The visitor taps the volume button to hear it.
3. **The browser blocks autoplay**: the video waits until the visitor presses play.

### Important Note on Browser Control

You cannot force autoplay with sound. If you need sound from the start, the visitor has to press play.

### Browser-Specific Autoplay Policies

- **Chrome**: [Autoplay Policy Changes](https://developers.google.com/web/updates/2017/09/autoplay-policy-changes)
- **Safari**: [Safari Autoplay Settings](https://support.apple.com/guide/safari/ibrw29c6ecf8/mac)
- **Firefox**: [Block Autoplay](https://support.mozilla.org/en-US/kb/block-autoplay)

### Enable or Disable Autoplay by Default

1. Open the left menu → **Admin Panel → Settings → Site Settings** (or the left menu item **Site Configurations**).
2. On the **Regular Configuration** tab, in **Basic**, turn **Autoplay Video on Load Page** on or off.
3. Click **Save**.

![image](https://user-images.githubusercontent.com/18009293/94139269-bcabec80-fe3f-11ea-8bbb-e2ce9f31e593.png)

Other settings that change autoplay:

- **Always autoplay**: **Plugins** → **PlayerSkins** → **Edit parameters** → `forceAlwaysAutoplay`. Every video tries to start by itself and the viewer's autoplay switch is hidden.
- **Live streams** always try to start by themselves.
- **Embedded players**: add `autoplay=1&mute=1` to the embed address. See [Video Embed URL](Video-Embed-URL-for-AVideo).

### User Overrides for Autoplay

Viewers can turn autoplay on or off with the **Autoplay** switch in the player's control bar. Their choice is kept in their browser and replaces your default for them.

![image](https://user-images.githubusercontent.com/18009293/94139558-3643da80-fe40-11ea-93a3-7843dabdab73.png)

The switch is not shown on live streams, when `forceAlwaysAutoplay` is on, or when `showShareAutoplay` is off in **PlayerSkins**.

### Common problems

| Problem | What to do |
| --- | --- |
| Autoplay is on but the video does not start | The browser blocked it. Click once on the site and open another video: it usually starts then. |
| The video starts muted | The browser allows only muted autoplay. This is normal. |
| Autoplay works for me but not for a visitor | You may have turned the player's **Autoplay** switch on yourself, or your browser allows autoplay for your site. Test in a private window. |
