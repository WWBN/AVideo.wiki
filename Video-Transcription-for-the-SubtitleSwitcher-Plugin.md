# Video transcription and subtitles

You can create subtitles automatically from what is spoken in a video. The subtitles are shown in the player by the [SubtitleSwitcher plugin](SubtitleSwitcher-Plugin). For uploading or typing subtitles by hand, and for the plugin options, see [SubtitleSwitcher](SubtitleSwitcher-Plugin).

## Recommended: the AI plugin

The [AI plugin](AI-Plugin#automatic-transcription) sends the video's audio to the StreamPHP AI service and saves the transcription as a subtitle track on your site. It can also translate the subtitles into other languages. The service uses paid credit; see the AI plugin page for setup and prices.

1. Enable **SubtitleSwitcher** and the **AI** plugin in **Admin Panel → Plugins**.
2. Request a transcription for the video as described on the [AI plugin page](AI-Plugin#automatic-transcription).
3. Open the video, turn the subtitles on in the player, and review them.

Always review automatic subtitles before relying on them: check names, punctuation, timing and sensitive words.

## Sites that used Vosk

Adding or opening a video no longer starts a local Vosk transcription. The old automatic switch and model path have been removed. Existing subtitle tracks remain available, and there is no automatic switch to a paid service.

Some AI workflows can still request a local transcription when Vosk is installed. These requests use the transcriber's default model.

## Common questions

**Why is the transcription empty or inaccurate?** The video has little or unclear speech, the model language does not match the video, or the server was too busy. With Vosk, check that `which vosk-transcriber` prints a path and look at the logs ([How to find errors](How-to-find-errors-on-AVideo-Platform)). For better results, use the AI plugin.

**Should generated captions be published without review?** No. Review timing, names, punctuation and sensitive terms.

**Why does the player not list the subtitle?** See the problems table on the [SubtitleSwitcher page](SubtitleSwitcher-Plugin).
