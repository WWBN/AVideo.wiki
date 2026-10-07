# Check the AJAX Response

Many AVideo buttons (save, upload, delete, enable a plugin) send a request to the server in the background (AJAX) and wait for an answer. If a button seems to do nothing, or shows a generic error, the server's answer usually explains why. This page shows how to read it.

## Chrome and Edge

1. Press `F12` (or open the menu: **More tools** > **Developer tools**).
2. Click the **Network** tab.
3. Click the **Fetch/XHR** filter so only background requests are listed.
4. Repeat the action that fails (for example, click the button).
5. Click the new request in the list (red ones failed).
6. Open the **Response** (or **Preview**) tab to read the server's answer. The **Headers** tab shows the address and the status code.

More help: [Chrome DevTools network reference](https://developers.google.com/web/tools/chrome-devtools/network-performance/resource-loading)

## Firefox

1. Press `Ctrl+Shift+E` (`Cmd+Option+E` on a Mac), or open the menu: **More tools** > **Web Developer Tools**, then the **Network** tab.
2. Click the **XHR** filter.
3. Repeat the action that fails.
4. Click the new request and open the **Response** tab.

More help: [Firefox Network Monitor](https://developer.mozilla.org/en-US/docs/Tools/Network_Monitor)

## Reading the answer

- Most AVideo answers are JSON such as `{"error": true, "msg": "..."}`. When `error` is `true`, the `msg` text is the reason.
- A status code of **403** usually means you are not signed in, your session expired, or your account lacks permission. Sign in again and retry.
- A status code of **500**, or an answer that is HTML instead of JSON, means a server error. Note the time and read the AVideo log (Main Menu > **Admin Menu** > **Log file**). See [How to Find Errors](How-to-find-errors-on-AVideo-Platform).
- Remove passwords, keys, and personal data before sharing a response.
