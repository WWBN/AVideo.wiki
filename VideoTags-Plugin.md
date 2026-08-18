# VideoTags plugin

VideoTags adds reusable tag types and values to videos. Tags can organize content, filter tag pages, support subscriptions, and optionally appear on embedded video.

## Configure tags in the UI

1. Sign in as an administrator.
2. Open **Admin → Plugins → VideoTags**.
3. Use the plugin's tag-management button to create tag types such as **Genre**, **Topic**, or **Author**.
4. Open **Video Manager** and edit a video.
5. Type a value in the appropriate tag field and press **Enter**.
6. Save and open the public tag page to confirm the video appears.

![Creating and assigning video tags](https://user-images.githubusercontent.com/18009293/172649073-40c4ad5b-a60d-49c3-8b74-159bc718229f.gif)

## What tags do

| Use | Result |
| --- | --- |
| Organization | Groups videos by a shared value |
| Tag page | Lists videos assigned to that tag |
| Tag subscription | Lets supported users follow new content with that tag |
| `showTagsOnEmbed` | Shows the configured tag overlay on embedded playback |

![Tag subscription/discovery example](https://user-images.githubusercontent.com/18009293/220410657-5e2ed78d-e8c7-4209-9ce0-939b2094408d.png)

![Tags shown on an embedded video](https://github.com/WWBN/AVideo/assets/18009293/79b6e444-c7b1-47be-a5c7-5b61e14185d3)

## Common questions

**Why is a tag field missing in Video Manager?** Create/enable its tag type first and confirm the plugin is enabled.

**Does a tag change video access?** No. Privacy, user groups, and payment rules remain separate.

**Should every keyword become a tag?** No. Use a controlled set of meaningful values; duplicate spelling and capitalization make filtering harder.

**Why are tags missing from an iframe?** Enable `showTagsOnEmbed`, clear cache, and confirm the video actually has tags assigned.
