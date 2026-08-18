# LiveSearch plugin

LiveSearch shows matching videos while a visitor types in the site search box. It uses its own search index so results can appear without loading a separate results page.

![Live search results while typing](https://github.com/WWBN/AVideo/assets/18009293/03e22536-9a85-4228-8661-306cc57438b9)

## Enable and configure it in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins**.
3. Find **Livesearch**, enable it, and open its parameters.
4. Save the desired options.
5. Use **Recreate Search Table** on the plugin row after first installation or when results are incomplete.
6. Open the public site and type part of a known video title in the search box.

| Setting | Effect |
| --- | --- |
| `ResultsShown` | Maximum number of suggestions displayed |
| `Description` | Includes the video description in searchable content/results |
| `BlockEnter` | Controls the normal Enter-key search behavior |
| `hidePrivateVideos` | Keeps private videos out of live suggestions |
| `clickResistantResult` | Changes how easily a result closes while being selected |

## Common questions

**Why is a new video missing?** Recreate the search table, then confirm that the video is active and visible to the test user.

**Does it replace the normal search page?** It adds suggestions while typing. The normal search page may still be used when the visitor submits a query.

**Can it reveal private videos?** Enable `hidePrivateVideos` and test while signed out. Normal video permissions must still be configured correctly.
