# Age verification

Age verification asks visitors to confirm their age before they watch adult content. You can ask on the whole site or only in some categories.

It is off by default.

## Turn it on

1. Open **Plugins**, find **CustomizeAdvanced** and click **Edit**.
2. In **Age verification**, choose:
   - **Only in the categories marked as age-restricted**: only videos of the categories you mark ask for the age.
   - **Whole site**: every page shows the age check until the visitor answers.
3. For the native age question, in **Age verification method**, choose how visitors answer:
   - **Date of birth**: the visitor picks day, month and year.
   - **Confirmation button (I am 18 or older)**: the visitor clicks **I am 18 or older - Enter** or **I am under 18 - Leave**.
   - **Sign in with a birth date in the profile**: the visitor must sign in. If the profile has no birth date, the visitor enters it once and it is saved to the profile.
4. Optional settings:
   - **Age verification minimum age**: 18 by default.
   - **Remember the age verification for (days)**: for native browser confirmations, 30 by default. **0** uses a browser-session cookie. Completed Didit approvals are saved permanently to the user account and do not expire after this number of days.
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
- After the visitor confirms, everything appears normally on that browser. With Didit, a completed approval is saved permanently to the user account and works on other browsers and devices without a periodic paid check.

Mobile and TV apps using the official API: the API leaves those videos out of its lists. An app can ask for them anyway with `ignoreAgeVerification=1`; then each video says whether the app must ask for the age before playing. Other app integrations and feeds can list restricted videos too; they must provide their own age check. App/API JSON responses keep the original image URLs.

In **Whole site** mode, every page shows the age check over the content. Lists are not hidden, and search engines can still read the pages.

With a native method, a visitor who enters an age below the minimum sees **This content is not available to you** and is not asked again until the browser is closed. With Didit, only a document that shows an age below the minimum refuses the account, for the configured duration (at least one day). An unreadable, expired or copied ID is not a refusal: the viewer can try again. See [When a check fails or is refused](#when-a-check-fails-or-is-refused).

Administrators and the owner of a video (for that video) do not see the age check. The owner exception also applies in **Whole site** mode. Users who can moderate videos always see every video in the video manager; the age check still appears when they open a restricted video.

With the native methods, signed-in users with a birth date in their profile are checked automatically against that date. If they are below the minimum age, they see the refusal message and cannot answer differently on the card. Didit uses its own document result instead.

Sign-in, sign-up, password recovery, help and about pages stay available in **Whole site** mode.

## For Kids mode

When **For Kids** is on, turning it off asks for the date of birth. People younger than 14 cannot turn it off. This does not depend on the age verification setting.

## Verify an ID with Didit

Didit is optional, available in **CustomizeAdvanced 1.2**. When **Use Didit age verification** is on, it replaces the native question. Visitors sign in or create an account, complete a document check on Didit, then return to AVideo. Their profile birth date and an old browser confirmation cannot replace the Didit check. Viewers never see the Didit name: the card says **Verify my age** and describes a secure ID check by a verification partner. Only the administrator setup names Didit.

![Signed-in viewer's Didit age check](images/age-verification/didit-viewer.webp)

This image shows an earlier card that still named Didit; the current card uses neutral wording.

### 1. Prepare your workflow in Didit

1. Open the [Didit Business Console](https://business.didit.me/). Select your organization and **Sandbox** application for testing.
2. Open **Identity verification > Workflows > New**. Choose **KYC** and **Start empty**, or edit a separate workflow dedicated to age verification.
3. Give it a recognizable name, such as **AVideo 18+ Document Age Check**. Leave **ID verification** enabled. For the lowest document-check price, turn off the other steps, including Liveness, Face match, AML screening and Device & IP analysis. Keep address validation and white label off too.
4. Open **ID verification > Age restrictions**, enable the restrictions and use **Global age settings** to set **Minimum age: 18**, or your higher site minimum, for every selected country. Leave the maximum unrestricted. Use **Decline** for a failed minimum-age rule wherever the console offers that choice.
5. In **Advanced**, keep **User data review** off, so visitors cannot change the extracted birth date and obtain approval. In **Returned data**, clear unnecessary fields and select **Date of birth**. The ID result's status and verification method must remain available. Do not enable optional lookup or wallet methods for this integration.
6. Click **Publish** (or **Save changes** for an existing workflow). Copy the workflow ID from **Integrate** or from the workflow page URL. The ID is the UUID, not the public verification link.

![Didit workflow with ID verification only and an 18-year minimum](images/age-verification/didit-workflow.webp)

The console showed **US$0.15 per document capture**, with an estimated **US$0.15 session total** for this single-step workflow, on December 16, 2026. Sandbox tests are free. Prices, repeated captures and discounts can change the final cost; check the [current Didit price list](https://didit.me/pricing/id-verification/) and the amount shown in your workflow. Selfie age estimation costs less, but does not provide the documentary evidence this integration requires.

### 2. Create the key and webhook

1. In Didit, open **Developers > API keys** and create a key for the same Sandbox application. Give it a recognizable name.
2. Choose custom permissions: **Sessions: Write** (includes creation, reading and deletion) and **Decisions: Read**. Add **Webhooks: Write** (includes Read) if you want AVideo to create/connect webhooks automatically. Media, workflow management, payments, users and authentication permissions are unnecessary. The key must be allowed to access this workflow and all of its session statuses, including declined sessions that need deletion.
3. Copy the key once and keep it private. Do not put it in a video description, screenshot, public code or browser JavaScript.

![Reviewing the restricted Sandbox key before generation](images/age-verification/didit-api-key-review.webp)

4. For automatic setup, save the matching credentials in AVideo, open **Connection and optional settings**, choose the environment in **Edit credentials for**, then click **Connect Sandbox webhook** or **Connect Live webhook**. The site stores the signing secret encrypted, keeps the active environment unchanged and preserves existing destinations. If the key lacks webhook permissions, use the manual steps below; the saved Sandbox key does not need to be replaced.
5. For manual setup, open **Developers > Webhooks > Add endpoint**. Use the exact URL displayed on AVideo's **Didit age verification** setup page. Select version **v3**, the matching environment and only **status.updated**.
6. Save the endpoint. Open **Signing secret > Reveal** and copy its secret into **Webhook signing secret** for the matching environment in AVideo's **Connection and optional settings**. This is different from your API key.
7. After saving AVideo's settings, use **Send test event** in Didit. Success is **Test event delivered** with **HTTP 200**. The test event does not verify any viewer.

![Didit confirms a successful signed webhook delivery](images/age-verification/didit-webhook.webp)

Your site must have a public HTTPS address reachable by Didit. A private localhost URL will not receive webhooks. Browser return and **I have finished — check my result** also retrieve the decision securely, so a missed webhook does not turn an incomplete check into an approval.

### 3. Connect AVideo

1. Install **CustomizeAdvanced 1.2**, or update an existing installation to **1.2** using the plugin updater. New installations create both the verification and administrator-history tables automatically; the updater adds them to existing installations. Enable CustomizeAdvanced.
2. Open **Plugins > CustomizeAdvanced > Didit age verification setup**. The **Connect your account** card starts with **API key**, **Enable Didit** and **Test mode (Sandbox)**. A side card explains permanent account approvals; it moves below the form on smaller screens. Detailed settings, account tools and help are collapsed.
3. Paste the **API key** and keep **Test mode (Sandbox)** on. The eye button shows or hides the actual saved key; newly typed keys can also be revealed before saving. Only a full administrator with editable plugin settings can reveal saved credentials. Do not share the revealed value or include it in screenshots.
4. For the first connection, open **Connection and optional settings** and enter the **Workflow ID**. This section opens automatically when the selected environment has no workflow. An existing workflow is preserved. Set **Where to ask** to **Whole site** or **Only in the categories marked as age-restricted**, and **Minimum age** to at least 18. Add the optional **Webhook signing secret** here when using webhooks; the exact receiver URL and connection button are shown below it. Without a webhook, the return page and manual result button still check the provider securely.
5. Turn on **Enable Didit**. A disabled age gate stays disabled until **Where to ask** is enabled. A completed approval is saved permanently to this user account: signing out, opening another browser or waiting does not require paying for another check. This also applies when the native remember-days setting is **0**. The Didit setup page does not ask for an approval duration. An underage result stays locked for this many days, at least one; an unreadable ID can be retried after one minute.
6. Click **Save settings**. Test with a regular account. Administrators and video owners retain the existing exemptions, so they are unsuitable for testing a restricted video they own.

![AVideo's Didit connection settings](images/age-verification/didit-settings.webp)

This image shows the earlier expanded setup, not the current compact layout. Connection details, account tools and help are now collapsed, and secret fields have an eye button. The **Remember the age verification for (days)** field is no longer shown on the Didit setup page; completed approvals stay on the account permanently. An administrator can still require a new check, and a changed verification policy requires a matching result.

### 4. Test before going live

In Sandbox, choose a test result and use the sample documents offered by Didit. **Never upload a real ID in Sandbox.** Test an approved adult, an underage decline, a review, an abandoned check, and a failed connection. Only a confirmed adult document result unlocks access; pending, review and errors stay locked. See [Didit's Sandbox guide](https://docs.didit.me/integration/sandbox-testing).

When returning from Didit, AVideo checks the result automatically once. If a final decision is not ready, use **I have finished — check my result** to retry. A successful check returns to the original page. During final cleanup the site may say it is finishing privacy checks; retry shortly. A verification in review needs a decision in Didit and acceptable document evidence; manual approval of an empty session is insufficient.

### When a check fails or is refused

Verification providers recommend telling apart a problem with the document from an age result, letting people retry the first, and offering a way to dispute the second. AVideo does this:

| Result | What the viewer sees | Next check |
| --- | --- | --- |
| **The ID could not be verified** (unreadable photo, expired document, copy or photo of a screen) | A tip to use the original, valid ID in good light, and how many checks are left today | After 1 minute |
| **The ID shows an age below the minimum** | **This content is not available to you**, when a new check is possible, and that they can contact the site administrator | After the refusal duration (the **Remember the age verification for (days)** value, at least 1 day) |
| **Abandoned or expired check** | The normal card | After 1 minute |

To limit paid sessions, each account can start at most **3 checks in 24 hours**. When the limit is reached, the card says how long to wait. An administrator's **Require a new Didit check** resets the limit and allows a check immediately.

During the hosted check, Didit itself also asks for another photo when one cannot be read, before any result is sent.

**Turning 18:** an underage result is not permanent. After the refusal duration ends, the viewer can check again; if the document now shows the minimum age, the account is approved permanently. AVideo does not store the birth date, so it never unlocks by itself on a birthday. If the document was read wrong, or the viewer cannot wait, an administrator can review the case and choose **Require a new Didit check** or **Approve manually**.

AVideo stores a minimal receipt linked to the account, including the outcome, minimum age, environment and check time. It does not save the birth date, name, document number, photos or the full Didit report. Before granting access after a final decision, it deletes that Didit session without retaining a face template. Configure appropriate automatic retention in Didit for sessions abandoned before a final result too. This dedicated workflow is unsuitable for KYC records you must retain.

### 5. Prepare Live for FlixHouse

You can prepare Live while vlu.me continues using Sandbox:

1. In Didit select the **Live** application. Create a separate published workflow with the same mandatory document/18+ policy. Create a named Live key with **Sessions Write**, **Decisions Read**, and optionally **Webhooks Write** for automatic setup.
2. In AVideo open **Connection and optional settings**, set **Edit credentials for** to **Live**, and fill its **API key** and **Workflow ID**. This selects the credentials being edited, without changing the active verification environment. Keep **Test mode (Sandbox)** on until production is ready. Hidden Sandbox fields remain saved too.
3. Set **Live webhook URL** to `https://flixhouse.com/plugin/CustomizeAdvanced/diditWebhook.php` and click **Save**. This is the webhook receiver, not the Didit verification link or browser-return URL.
4. Click **Connect Live webhook**. When preparing another site's URL from vlu.me, a newly created destination is **disabled**. Its signing secret is saved encrypted. This prepares the connection without sending events to a handler that has not yet been installed.
5. On FlixHouse, deploy the matching AVideo/CustomizeAdvanced version. Enter the original **Live API key**, **Live workflow ID** and **Live webhook signing secret** and use the same public webhook URL. Copy each secret from Didit or use the eye button on the source site to reveal it first. A masked field contains a value encrypted for that installation. Copying it directly or importing the plugin settings cannot transfer the secret. Keep revealed values out of screenshots and messages.
6. In Didit open **Developers > Webhooks**, select this exact Live destination and click **Enable** once the receiver is ready. Select **v3** and only **status.updated**. Use **Send test event** and verify **HTTP 200** on the FlixHouse destination.
7. After the deployment/privacy requirements below are resolved, turn **Test mode (Sandbox)** off on FlixHouse and save. This selects the saved Live credentials. Keep vlu.me in Sandbox for future free tests. On the generic CustomizeAdvanced form this switch is named **Use Sandbox for age checks**.

If a matching destination already exists, automatic setup preserves it. A disabled local destination, wrong version, wrong environment or missing status event needs review in Didit; the tool does not silently replace another destination or rotate its secret. A masked/omitted secret never overwrites a saved secret. Save settings again only after reloading a successful automatic setup.

![Automatic webhook setup and the separate Sandbox/Live URLs](images/age-verification/didit-webhook-setup.webp)

This capture shows the earlier expanded layout. The same receiver URLs and connection controls are now inside **Connection and optional settings**, for the environment chosen in **Edit credentials for**.

### Administrator: require a new check or set a manual result

Only a full administrator can use **Manage an account age check** on the Didit setup page. Regular users cannot use these controls, even by sending a direct request. The ordinary viewer controls only start/check their own Didit session.

1. Expand **Manage an account age check**. Search **Find an account** by name or username and select the matching account. Check the displayed username, ID, active environment and current status.
2. Choose **Require a new Didit check**, **Approve manually** or **Block manually**. Enter a short operational **Reason**, without document numbers or birth dates.
3. Click **Apply to this account**, review the account/action in the confirmation and click **Confirm**.

| Action | Result |
| --- | --- |
| **Require a new Didit check** | Revokes the saved approval or manual block for this policy. An unfinished provider session is cleared first. The viewer can immediately start a fresh Didit check. |
| **Approve manually** | An explicit administrator override allows this account without another Didit check. The receipt identifies it as an administrator decision, never as a Didit document approval. |
| **Block manually** | The account stays blocked. The viewer cannot remove this block by restarting the check, signing in again or waiting for the usual receipt expiry. An administrator must require a new check or approve manually. |

Manual approval/blocking lasts until another administrator changes it or the verification policy changes. It is scoped to the current workflow, key, environment, minimum age and remember settings. Recent changes show the administrator ID, action, reason and UTC time. Existing administrator and video-owner exemptions still apply, so use an ordinary viewer who does not own the video for testing. The age gate and Didit must be enabled for these controls to affect viewers.

**Manual approval is not documentary age evidence or a compliance certificate.** Use it only when your site's policy permits it. If an unfinished Didit session cannot be deleted, the action fails without granting access; correct the API/deletion permission and retry.

![Administrator account controls with recorded manual changes](images/age-verification/didit-admin-account.webp)

### US adult-content deployment

**This setup does not certify compliance throughout the United States.** Obtain a review of the complete service before launch, including verification strength, privacy notices, provider eligibility, the lawfulness of an account-linked receipt, retention and access to media files, APIs, embeds and apps.

In particular, Florida requires offering both an anonymous and a standard option and imposes specific requirements on the anonymous provider. A single Didit document workflow does not establish that those obligations are met. See [Florida 501.1737](https://www.leg.state.fl.us/Statutes/index.cfm?App_mode=Display_Statute&URL=0500-0599%2F0501%2FSections%2F0501.1737.html) and [501.1738](https://www.leg.state.fl.us/statutes/index.cfm?App_mode=Display_Statute&URL=0500-0599%2F0501%2FSections%2F0501.1738.html). [Texas 129B](https://statutes.capitol.texas.gov/GetStatute.aspx?Code=CP&Value=129B.003) and [Louisiana 9:2800.29](https://legis.la.gov/legis/LawPrint.aspx?d=1293341) also contain verification and privacy requirements.

The existing age gate covers website pages and presentation. It does not protect a copied static media URL or make independent apps enforce the account result. Complete delivery enforcement is a separate requirement for a nationwide adult service.

After those requirements are resolved, use the dedicated **Live** workflow, Live key and Live webhook secret together; then turn **Use Sandbox for age checks** off. Sandbox receipts do not carry over. Do not use Sandbox approvals to admit real visitors.

### Didit troubleshooting

- **The native question still appears:** check **Use Didit age verification**, the enabled CustomizeAdvanced plugin and the age-gate mode. Save and reload.
- **Age verification is not ready yet, or the log shows HTTP 401 after moving settings:** enter the original API key and webhook signing secret for each affected environment. Check that the workflow ID belongs to the same application, save and retry with a regular viewer account. Leave the production site in Live mode.
- **Access remains locked after approval:** check that mandatory ID verification returned an approved **document** result and the birth date, and that the API key can read decisions and delete sessions. A failed deletion deliberately leaves access locked.
- **Webhook test fails:** compare the exact URL and signing secret, ensure Didit mode is enabled, and check public HTTPS reachability. Never disable signature verification to fix delivery.
- **Automatic webhook setup says a destination needs review, is duplicated or settings changed:** open **Developers > Webhooks** in Didit. Remove the extra copy or fix the existing one (v3, only **status.updated**, the matching environment), or copy its signing secret into AVideo. Then click the button again.
- **A viewer's unfinished check disappeared from Didit:** access stays locked. The card shows how many seconds remain before a new check can start (about one minute); wait, then click **Verify my age** again.
- **You changed the workflow, key, environment or age policy:** the site requires a new verification; previous receipts are bound to their original configuration.

## Important

The date of birth and the confirmation button are self-declarations: the visitor can lie. Some countries, such as Brazil, require a real identity check for adult content. If your site must meet such a law, ask a lawyer and use a specialized age verification provider.

## Problems

- **The age check does not appear**: check that **CustomizeAdvanced** is enabled and that **Age verification** is not **Disabled**. Administrators never see it: test in a private window without signing in.
- **A marked category still appears to visitors**: this is expected. The category stays in menus and searches; opening it shows the age check. Its video thumbnails are blurred until the visitor is verified.
- **The setting is missing in Categories**: your database is not updated yet. Open **Update version** in the administrator menu and run the update to version 30.4.

Technical details: [Age verification (technical)](https://github.com/WWBN/AVideo/wiki/Technical-Age-Verification).
