# SubtitleSwitcher plugin documentation

SubtitleSwitcher shows subtitles (closed captions) in the player and lets you add them to your videos: upload a `.srt` or `.vtt` file, or type the subtitles in an editor.

In the player, a video with one subtitle gets an on/off button (labeled **Closed Caption** by default, with **−** and **+** to change the text size). A video with several subtitles uses the player's normal **CC** menu, where viewers pick the language.

SubtitleSwitcher is a paid add-on available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/).

## Add subtitles to a video

1. Open **Admin Panel → Plugins**, find **SubtitleSwitcher** and enable it.
2. Open **My videos**. Each video row now has two buttons (for anyone who can edit the video):
   - **Upload Subtitle**: type the **Language**, choose a `.srt` or `.vtt` file and click **Save changes**. SRT files are converted to VTT automatically.
   - **Create Subtitle**: opens an editor. Play the video, set **Start** and **End**, type the **Text**, click **Add**, and save when you finish.
3. Open the video and turn the subtitles on in the player.

![chrome-capture-2023-7-1](https://github.com/WWBN/AVideo/assets/18009293/06286294-df1f-437e-9249-efd4ed4d1eaa)

For **Language**, use a short language code such as `en`, `es` or `pt-BR`. The plugin uses this code to choose which subtitle shows by default.

To create subtitles automatically, use the [AI plugin](AI-Plugin#automatic-transcription): its transcriptions and translations are saved as subtitle tracks that SubtitleSwitcher shows. See [Video transcription and subtitles](Video-Transcription-for-the-SubtitleSwitcher-Plugin).

## Options

**Admin Panel → Plugins → SubtitleSwitcher → Edit parameters**:

| Parameter | What it does | Default |
| --- | --- | --- |
| `defaultSubtitleIsOff` | Subtitles start turned off; viewers turn them on in the player. | Off |
| `defaultSubtitleLanguage` | Language code of the subtitle shown by default. | `en` |
| `defaultSubtitleLanguageUseUserLocation` | Uses the viewer's country code as the default language instead (detected by the User_Location plugin). | On |
| `useBigButtonForCC` | Where the on/off subtitle button sits in the control bar: **Default** (where the normal CC button is) or **Center**. | Default |
| `bigButtonForCCCstomLabel` | Text of the on/off subtitle button. | `Closed Caption` |
| `bigButtonForCCCstomBg`, `bigButtonForCCCstomBgActive` | Background colors of the button in the **Center** position (off / on). | Empty |
| `subtitleDivStyle` | Extra CSS for the subtitle text. In the current version it is not applied on normal video pages. | Empty |
| `disableSubtitleSettings` | Hides the player's caption settings (font, color, size). In the current version it is not applied on normal video pages. | Off |
| `disableUTF8Encode` | Stops the automatic conversion of subtitle text to UTF-8. Turn it on only if accents look wrong. | Off |
| `disableHTMLTrackTags` | Does not add the subtitle tracks to the page HTML. | Off |
| `disableOnAPI` | Does not send subtitles in API responses (mobile apps). | Off |

`automaticTranscript` and `automaticTranscriptModelPath` are deprecated (old Vosk transcription). They appear only when you tick **Show Deprecated Options**.

## Problems

| Problem | What to check |
| --- | --- |
| The subtitle does not appear in the player | The file is `.srt` or `.vtt`, the **Language** field was filled, and the upload showed a success message. |
| Accents or symbols look wrong | Save the subtitle file as UTF-8 before uploading. |
| Subtitles do not turn on by themselves | `defaultSubtitleIsOff` is off, and the subtitle language code matches `defaultSubtitleLanguage` (or the viewer's country when `defaultSubtitleLanguageUseUserLocation` is on). |

| Related plugin | Added value |
| --- | --- |
| [AI](AI-Plugin) | Creates a transcription or translation automatically |
| [VideoHLS](VideoHLS-Plugin) | Adds extra audio tracks (languages) to HLS videos |
| [Video Documents](VideoDocuments-Plugin) | Attaches useful files to a video page |
