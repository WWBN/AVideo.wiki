# Age verification

Age verification asks visitors to confirm their age before they watch adult content. You can ask on the whole site or only in some categories.

It is off by default.

## Turn it on

1. Open **Plugins**, find **CustomizeAdvanced** and click **Edit**.
2. In **Age verification**, choose:
   - **Only in the categories marked as age-restricted**: only videos of the categories you mark ask for the age.
   - **Whole site**: every page shows the age check until the visitor answers.
3. In **Age verification method**, choose how visitors answer:
   - **Date of birth**: the visitor picks day, month and year.
   - **Confirmation button (I am 18 or older)**: the visitor clicks **I am 18 or older - Enter** or **I am under 18 - Leave**.
   - **Sign in with a birth date in the profile**: the visitor must sign in. If the profile has no birth date, the visitor enters it once and it is saved to the profile.
4. Optional settings:
   - **Age verification minimum age**: 18 by default.
   - **Remember the age verification for (days)**: 30 by default. **0** asks again each time the browser is opened.
   - **Age verification message**: your own text. Leave it empty to use the default text.
   - **Age verification exit URL**: where **Leave** goes. Empty means your home page, or google.com when the whole site is age-restricted.
5. Click **Save**.

## Mark a category

1. Open the **Categories** menu.
2. Click the edit button of the category, open the **Meta Data** tab and set **Age-restricted content** to **Yes**.
3. Click **Save**. The category shows an **18+** label in the list.

Subcategories of a marked category are restricted too.

## What visitors see

In **Only in the categories marked as age-restricted** mode:

- Marked categories still appear in the menu, in searches and on the home page.
- Until a visitor confirms the age, the pictures of their videos are blurred and do not play a preview when the mouse is over them. This includes the Shorts row on the website.
- Each blurred picture shows a **18+ Confirm age** button. It opens the age check over the page; **Cancel** (or the Esc key) closes it, and after confirming the page reloads with the normal pictures.
- Opening one of those videos or the category shows the age check.
- After the visitor confirms, everything appears normally on that browser.

Mobile and TV apps using the official API: the API leaves those videos out of its lists. An app can ask for them anyway with `ignoreAgeVerification=1`; then each video says whether the app must ask for the age before playing. Other app integrations and feeds can list restricted videos too; they must provide their own age check. App/API JSON responses keep the original image URLs.

In **Whole site** mode, every page shows the age check over the content. Lists are not hidden, and search engines can still read the pages.

A visitor who enters an age below the minimum sees **This content is not available to you** and is not asked again until the browser is closed.

Administrators and the owner of a video (for that video) do not see the age check. The owner exception also applies in **Whole site** mode. Users who can moderate videos always see every video in the video manager; the age check still appears when they open a restricted video.

Signed-in users with a birth date in their profile are checked automatically against that date. If they are below the minimum age, they see the refusal message and cannot answer differently on the card.

Sign-in, sign-up, password recovery, help and about pages stay available in **Whole site** mode.

## For Kids mode

When **For Kids** is on, turning it off asks for the date of birth. People younger than 14 cannot turn it off. This does not depend on the age verification setting.

## Important

The date of birth and the confirmation button are self-declarations: the visitor can lie. Some countries, such as Brazil, require a real identity check for adult content. If your site must meet such a law, ask a lawyer and use a specialized age verification provider.

## Problems

- **The age check does not appear**: check that **CustomizeAdvanced** is enabled and that **Age verification** is not **Disabled**. Administrators never see it: test in a private window without signing in.
- **A marked category still appears to visitors**: this is expected. The category stays in menus and searches; opening it shows the age check. Its video thumbnails are blurred until the visitor is verified.
- **The setting is missing in Categories**: your database is not updated yet. Open **Update version** in the administrator menu and run the update to version 30.4.

Technical details: [Age verification (technical)](https://github.com/WWBN/AVideo/wiki/Technical-Age-Verification).
