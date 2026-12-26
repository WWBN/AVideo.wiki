# SignUpAgreement plugin

SignUpAgreement adds up to four agreements (for example terms of use and privacy policy) to the sign-up form. Users must tick each visible agreement checkbox to create an account. Popup agreements appear separately. It is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Set it up

1. Go to **Admin Panel → Plugins** and turn on **SignUpAgreement**.
2. Click **Create Agreements** on the plugin row. Four boxes appear, **Agreement 1** to **Agreement 4**.
3. For each agreement you need:
   - **Label**: the checkbox text, for example "I accept the Terms of use". An empty label hides the checkbox.
   - **Text**: the full text. It is shown in a scrolling box above the checkbox. You can also leave it empty and put a link to your policy page in the label.
   - **Use as a Popup**: select this to show the message in a popup. Enter a message in **Text**. Leave this option off for a required checkbox.
4. Wait for the text editors to load, then click **Save** once for all agreements. Sign out and open the sign-up page to check it, on a computer and on a phone.

In **Edit parameters**, `termsOfUse` (default "Terms of use") is the title shown next to each scrolling text box.

## Good to know

- Agreements appear only on the normal sign-up form. Users who create their account through social login or LDAP never see them, and the form does not exist when CustomizeUser `disableNativeSignUp` is on.
- The plugin does not record which version of the text each user accepted. Keep dated copies of your texts.
- This plugin is not legal advice. Have your texts checked for the countries where you operate.

## Problems

| Problem | What to check |
| --- | --- |
| The checkbox does not appear | The agreement has a **Label**, **Use as a Popup** is unticked, the plugin is on, and you are looking at the sign-up page while signed out. |
| An agreement with **Use as a Popup** does not appear | Check that **Text** contains a message and open the sign-up page outside an iframe. |

Related: [CookieAlert](CookieAlert-Plugin) (cookie notice), [CustomizeUser](CustomizeUser-Plugin) (sign-up options).
