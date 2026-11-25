# Custom Jitsi

The [Meet plugin](Meet-Plugin) can use your own Jitsi Meet server instead of the shared public one. Use this for private meetings and for full control over capacity and recording.

## 1. Install Jitsi with JWT authentication

The easiest way is the Jitsi Docker version: follow the [Jitsi Docker guide](https://jitsi.github.io/handbook/docs/devops-guide/devops-guide-docker) and its section [Authentication using JWT tokens](https://jitsi.github.io/handbook/docs/devops-guide/devops-guide-docker#authentication-using-jwt-tokens).

In the Jitsi `.env` file, set:

```
ENABLE_AUTH=1
AUTH_TYPE=jwt
JWT_APP_ID=your_app_id
JWT_APP_SECRET=your_long_random_secret
JWT_ACCEPTED_ISSUERS=*,avideo
JWT_ACCEPTED_AUDIENCES=*
```

Replace `your_app_id` and `your_long_random_secret` with your own values. AVideo signs its tokens with that app ID as issuer and audience, and with `sub` = `meet.jitsi` (the internal domain used by Jitsi Docker by default), so keep that default.

Your Jitsi server needs HTTPS: browsers only open the camera and microphone on secure pages.

## 2. Connect AVideo

Open **Admin Panel → Plugins**, **Meet** row, **Edit parameters**:

![Server option](https://user-images.githubusercontent.com/18009293/92111760-26962080-edc3-11ea-8eb0-6ffdbd75095f.png)

| Parameter | Value |
| --- | --- |
| `server` | **Custom Jitsi** |
| `CUSTOM_JITSI_DOMAIN` | Your Jitsi domain only, without `https://`, for example `meet.your-domain.com` |
| `JWT_APP_ID` | The same value as `JWT_APP_ID` in the Jitsi `.env` |
| `JWT_APP_SECRET` | The same value as `JWT_APP_SECRET` in the Jitsi `.env` |
| `invitation` | Text of the invitation users copy (placeholders `{UserName}`, `{topic}`, `{meetLink}`, `{password}`) |
| `secret` | Keep it private. The recording uploader uses it as its Bearer token. It is also the JWT secret if `JWT_APP_SECRET` keeps its default value `my_jitsi_app_secret`. |

Save, then click **Check Servers** on the Meet row and start a test meeting.

## Problems

| Problem | What to check |
| --- | --- |
| The meeting shows an authentication error or asks for a login | `JWT_APP_ID` and `JWT_APP_SECRET` are different in AVideo and Jitsi, or Jitsi is not set to `AUTH_TYPE=jwt`. Restart Jitsi after changing `.env`. |
| The meeting page does not load | `CUSTOM_JITSI_DOMAIN` is wrong, has `https://` in it, or the Jitsi certificate is invalid. |
| Camera or microphone do not open | Both AVideo and Jitsi must use HTTPS. |

![Camera needs HTTPS](https://user-images.githubusercontent.com/18009293/92111973-7aa10500-edc3-11ea-9048-0b4d36eb2db6.png)
