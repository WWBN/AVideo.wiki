# Create an AD

To create an ad on the AVideo Platform, there are a few options available, including using the editor or using a custom Javascript. Additionally, video owners can be given the ability to create their own ads.

## Using the Editor

One of the easiest ways to create an ad is to use the built-in editor on the AVideo Platform. The editor creates a carousel image display with static images. To access the editor, follow these steps:

1. Click on the Advertising Manager button at the top of the videos manager or on the Plugin button on the right side of the AD_Server plugin on the plugin manager.
1. In the plugin configuration screen, scroll down to the "Create an Ad" section.
1. Click on the "Edit" button.
1. Upload the images you want to use and customize the ad as needed.
1. Save your changes.

![chrome-capture-2022-10-21 (4)](https://user-images.githubusercontent.com/18009293/203066885-ff691a5b-910a-46f4-9a44-f964c7ad7d04.gif)

## Removing Default Ads

If you want to remove the default ads on your videos, simply delete the code in the textarea in the "Create an Ad" section.

![chrome-capture-2022-10-21 (2)](https://user-images.githubusercontent.com/18009293/203066329-5218a258-ef63-4792-bb18-3e3603e80568.gif)

## Javascript Ads

For more advanced users, it's possible to create and upload Javascript to create more complex ads. To use Javascript, follow these steps:

1. Click on the Advertising Manager button at the top of the videos manager or on the Plugin button on the right side of the AD_Server plugin on the plugin manager.
1. Copy and paste the Javascript into the textarea.
1. Save your changes.

# Video owner ADs

You can allow users to have Ads on their own content. If you allow them to change, every time someone plays something that belongs to that user, we will display his ads instead of global ads.

## What AD position they can use

You can select all the **AllowUserToModify options on each position you want to let users change

![chrome-capture-2022-10-21 (1)](https://user-images.githubusercontent.com/18009293/203064622-b182378f-1f6f-43cb-b2a2-f13a2d5729ab.gif)

## Give permission to have custom ads

Finally, to allow video owners to create their own ads, you need to give them permission to do so.

![chrome-capture-2022-10-21 (5)](https://user-images.githubusercontent.com/18009293/203068562-f270ce5d-1c27-4288-a164-908238c35d1e.gif)

## Common questions

**Why is Advertising Manager missing?** Confirm the related advertising plugin is enabled and the account has the creator-ad permission.

**Why is custom JavaScript not shown?** Check browser errors, content-security policy, HTTPS, ad blockers, and whether the code was saved in the correct ad/position.

**Should every creator receive custom-code permission?** No. Limit it to trusted accounts because injected code can affect visitors and the site.


