# Build Your Own Frontend

[← Back to Design and Customization](Site-Design-and-Templates)

AVideo can provide the video platform, accounts, and content APIs while a separate frontend controls the viewer experience. This approach is useful when built-in layouts and CSS customization are not enough for the interface you want to create.

## Start with the React reference project

The [AVideo React Sample](https://github.com/WWBN/AVideo-React-Sample) is a working reference implementation for developers building a custom AVideo frontend. You can also [open the live demo](https://react.tutorials.avideo.com/) before cloning it.

It demonstrates:

- browsing, searching, filtering, and playing videos;
- an embedded AVideo player presented inside a custom overlay;
- sign-in and CAPTCHA-based account registration;
- likes, dislikes, favorites, comments, and watch progress;
- creating and playing playlists;
- responsive layouts, dark mode, loading states, and accessible controls.

The project currently uses React 19, Vite, and Tailwind CSS. Treat it as a reference to fork and adapt, not as a drop-in replacement for reviewing your own production requirements, authentication model, access rules, and branding.

## How it connects to AVideo

The sample calls the AVideo REST API for catalog and account features, then loads playback through AVideo's embeddable player. The most useful files to study are:

- [`src/config/api.jsx`](https://github.com/WWBN/AVideo-React-Sample/blob/main/src/config/api.jsx) for API requests;
- [`src/config/config.jsx`](https://github.com/WWBN/AVideo-React-Sample/blob/main/src/config/config.jsx) for the AVideo base URL;
- [`src/components/Video/VideoPlayer.jsx`](https://github.com/WWBN/AVideo-React-Sample/blob/main/src/components/Video/VideoPlayer.jsx) for player integration.

Before adapting it, read the [AVideo API guide](AVideo-Platform-API) and the [video embed URL guide](Video-Embed-URL-for-AVideo).

## Run the sample

You need a current Node.js/npm environment and an accessible AVideo installation with the **API** plugin enabled.

```bash
git clone https://github.com/WWBN/AVideo-React-Sample.git
cd AVideo-React-Sample
npm install
```

Create `.env` in the project root and point it to your AVideo installation:

```dotenv
VITE_BASE_URL=https://video.example.com/
```

Then start the development server:

```bash
npm run dev
```

The Vite development server proxies API requests to AVideo to avoid cross-origin restrictions during local development. A production deployment uses `VITE_BASE_URL` directly, so configure the frontend origin, HTTPS, and cross-origin access for your environment before deploying.

> Never put an AVideo API secret in `.env` variables exposed by Vite or in any other browser-delivered code. API secrets belong only in trusted server-side applications. Review how your application stores and sends user authentication data before using it in production.

## Alternative: create a plugin layout

If the frontend must remain inside AVideo, experienced PHP, HTML/CSS, and Bootstrap developers can create a plugin layout based on the **Gallery** plugin. This keeps the UI within the AVideo application instead of deploying a separate React application.

See [Homepage Layout Options](Homepage-Layout-Options) and [Custom CSS or JavaScript](Add-Custom-CSS-or-JavaScript) for less extensive changes.
