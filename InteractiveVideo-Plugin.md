# InteractiveVideo plugin

InteractiveVideo displays a question at a chosen point during video playback. Answers can be marked correct/incorrect and can optionally send the viewer to another video.

## Add a question in the UI

1. Open **Video Manager**.
2. Find a video you can edit and select **Add Question**.

![Add Question button](https://github.com/WWBN/AVideo/assets/18009293/59517d7e-580b-4666-abc7-5e17e75aae2a)

3. Create the question before creating its answers.
4. Set **Show in Seconds** to the playback time where it should appear.
5. Add the possible answers and mark the correct answer when applicable.
6. Optionally assign a **Video Destination** to an answer.
7. Save and test the complete video as a normal viewer.

| `Show in Seconds` | Result |
| ---: | --- |
| `0` | Shows at the beginning |
| Positive number | Shows at that playback time |
| `-1` | Shows at the end |

## Common questions

**Why is Add Question missing?** Confirm the plugin is enabled and the account can edit that video.

**What happens without a destination video?** The current video continues after the answer workflow.

**Does marking an answer correct create a course grade?** The plugin displays answer feedback. Verify separately whether the installed version/integrations persist the reporting required by your course.
