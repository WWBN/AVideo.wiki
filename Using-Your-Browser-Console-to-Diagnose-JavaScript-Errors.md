# Using Your Browser Console to Diagnose JavaScript Errors

When a button, menu, or player on your AVideo site does nothing, the browser usually records the reason in its **Console**. This page shows how to open it and what to copy when asking for help.

## Open the console

The quickest way in most browsers on Windows and Linux is to press `F12` (or `Ctrl+Shift+J` in Chrome and Edge, `Ctrl+Shift+K` in Firefox), then select the **Console** tab.

### Google Chrome
1. Click the **three dots** menu in the top-right corner.
2. Go to **More tools** > **Developer tools**.
3. Click the **Console** tab.

### Mozilla Firefox
1. Click the **three horizontal lines** menu in the top-right corner.
2. Go to **More tools** > **Web Developer Tools**.
3. Click the **Console** tab.

### Microsoft Edge
1. Click the **three dots** in the top-right corner.
2. Go to **More tools** > **Developer tools**.
3. Click the **Console** tab.

### Opera
1. Open the Opera menu.
2. Go to **Developer** > **Developer tools**.
3. Click the **Console** tab.

### Safari (Mac)
1. Go to **Safari** > **Settings** (called **Preferences** in older versions) > **Advanced**.
2. Turn on the option to show the **Develop** menu (or features for web developers).
3. Click **Develop** > **Show JavaScript Console** (`Cmd+Option+C`).

## Find the error

1. With the console open, reload the page.
2. Repeat the action that fails (for example, click the button).
3. Look for lines in **red**. The first red line after your action is usually the real cause; later errors are often a consequence of it.
4. Copy that line (right-click > copy, or select the text) and note the page address and the time.

If the console shows no error, the problem may be a request that the server answered with an error. See [Check the AJAX Response](Check-Ajax-answer).

## Before sharing

Console lines can contain your site address, user name, or tokens. Remove passwords, keys, and personal data before posting them. For server-side errors, see [How to Find Errors](How-to-find-errors-on-AVideo-Platform).
