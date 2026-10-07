# InteractiveVideo plugin

The InteractiveVideo plugin shows a question over the video at a chosen moment. The video pauses until the viewer picks an answer. You can mark the correct answer, and an answer can send the viewer to another video.

InteractiveVideo is a paid add-on, available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Enable it

1. Go to **Admin Panel → Plugins** and find **InteractiveVideo**. If the row shows **Install tables**, click it first.
2. Turn on the switch.

## Add a question to a video

You can add questions to any video you are allowed to manage.

1. Open **My videos**.
2. On the video row, click **Add Questions**.

![Add Question button](https://github.com/WWBN/AVideo/assets/18009293/59517d7e-580b-4666-abc7-5e17e75aae2a)

3. In the question form, fill in **Question**, **Description** and **Show In Seconds**, set **Status** to **Active**, and click **Save**.
4. Select the question, then add its answers in the answer form: **Answer**, **Description**, and optionally **Is Correct** and **Video Destination**. Click **Save** for each answer.
5. Play the video as a normal viewer to test it.

| **Show In Seconds** | When the question appears |
| ---: | --- |
| `0` | At the start of the video |
| A positive number | At that second of the video |
| `-1` | When the video ends |

A question is shown only after it has at least one answer. Each question is also marked on the player progress bar.

## What happens when the viewer answers

- If at least one answer is marked **Is Correct**, the buttons turn green (correct) or red (wrong), and the viewer sees a success or error message before continuing.
- If the chosen answer has a **Video Destination**, the viewer is sent to that video. When it ends, the viewer returns to the first video at the same point.
- Otherwise the question closes and the video continues.

The answers given by viewers are not saved as grades or scores.

Administrators can see all questions and answers of the site with the **Edit** button on the InteractiveVideo row in **Admin Panel → Plugins**.

## Problems

| Problem | What to do |
| --- | --- |
| **Add Questions** is missing | Check that the plugin is enabled and that your account can manage that video. |
| The question never appears | Check that the question is **Active**, has at least one answer, and that **Show In Seconds** is not longer than the video. |
