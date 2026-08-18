# SubtitleSwitcher Plugin for AVideo

**SubtitleSwitcher** lets users upload or manually create `.srt` and `.vtt` subtitle tracks. It can also use the offline **Vosk** speech-recognition service for automatic transcription.

> ⚠️ **Note:** The Vosk transcription functionality is **deprecated**.
> ✅ For improved transcription quality, it is recommended to use the **AI Plugin**:
> [AI Plugin – Automatic Transcription](https://github.com/WWBN/AVideo/wiki/AI-Plugin#automatic-transcription)

This tutorial will guide you through the installation and configuration of the SubtitleSwitcher plugin and the Vosk transcriber.

---

## SubtitleSwitcher Plugin Options

Upon installation of the SubtitleSwitcher plugin, several options are available for customization:

- **subtitleDivStyle**: Defines the appearance of the subtitle section.
- **disableSubtitleSettings**: If enabled, the user won't be able to modify subtitle settings.
- **disableUTF8Encode**: Turns off UTF8 encoding for subtitles.
- **addClosedCaptionIcons**: Adds icons to the closed captions.
- **defaultSubtitleIsOff**: Defines if subtitles are turned off by default.
- **defaultSubtitleLanguage**: Sets the default subtitle language.
- **defaultSubtitleLanguageUseUserLocation**: If enabled, the default subtitle language is based on the user's location.
- **automaticTranscript**: If enabled, use Vosk transcriber for automatic transcriptions. (Deprecated)
- **automaticTranscriptModelPath**: Sets the file path for the Vosk language model.

Once the plugin is enabled, two new options will appear in the video manager:

- **Create Subtitle**: Opens an editor to manually create subtitles by setting the start/end times and the subtitle text.
- **Upload Subtitle**: Allows for uploading `.srt` or `.vtt` files.

![chrome-capture-2023-7-1](https://github.com/WWBN/AVideo/assets/18009293/06286294-df1f-437e-9249-efd4ed4d1eaa)

---

## The Transcriber

**Vosk** is an offline speech recognition toolkit that supports multiple languages. The **Vosk-transcriber** is a Python package that utilizes the Vosk library to transcribe audio files. By installing Vosk-transcriber in Ubuntu, you can enable the SubtitleSwitcher plugin to automatically transcribe videos and audio.

> ⚠️ **Important**: The Vosk integration is deprecated.
> For a modern and more accurate alternative, please refer to the [AI Plugin – Automatic Transcription](https://github.com/WWBN/AVideo/wiki/AI-Plugin#automatic-transcription)

### Update your system

Before installing new packages, it's a good practice to update your system. Open a terminal and run:

```
sudo apt update && sudo apt upgrade
```

### Python installation from PyPi

The easiest way to install the Vosk API is with pip. You do not have to compile anything.

#### Requirements:
- Python version: 3.5–3.9
- pip version: 20.3 or newer

#### Install Vosk:
```
pip3 install vosk
```

More information: https://alphacephei.com/vosk/install

### Download a Vosk language model

Download a pre-built model from:

- [Vosk Models Page](https://alphacephei.com/vosk/models)
- [GitHub Models List](https://github.com/alphacep/vosk-api/blob/master/doc/models.md)

Example:
```
wget https://alphacephei.com/vosk/models/vosk-model-small-en-us-0.15.zip
```

### Extract the model:

```
unzip vosk-model-small-en-us-0.15.zip
```

## Common questions

**Why is transcription empty or inaccurate?** Check audio presence/quality, language/model match, Vosk service status, permissions, and logs.

**Should generated captions be published without review?** No. Review timing, names, punctuation, and sensitive terms.

**Why does the player not list the subtitle?** Check file format/encoding, language label, video assignment, SubtitleSwitcher status, and file access.
