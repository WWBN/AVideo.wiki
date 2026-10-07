# Video transcription and subtitles

You can create subtitles automatically from what is spoken in a video. The subtitles are shown in the player by the [SubtitleSwitcher plugin](SubtitleSwitcher-Plugin). For uploading or typing subtitles by hand, and for the plugin options, see [SubtitleSwitcher](SubtitleSwitcher-Plugin).

> ⚠️ **Note:** The old Vosk transcription described below is **deprecated**.
> ✅ Use the **AI plugin** instead: [AI Plugin – Automatic Transcription](AI-Plugin#automatic-transcription)

## Recommended: the AI plugin

The [AI plugin](AI-Plugin#automatic-transcription) sends the video's audio to the StreamPHP AI service and saves the transcription as a subtitle track on your site. It can also translate the subtitles into other languages. The service uses paid credit; see the AI plugin page for setup and prices.

1. Enable **SubtitleSwitcher** and the **AI** plugin in **Admin Panel → Plugins**.
2. Request a transcription for the video as described on the [AI plugin page](AI-Plugin#automatic-transcription).
3. Open the video, turn the subtitles on in the player, and review them.

Always review automatic subtitles before relying on them: check names, punctuation, timing and sensitive words.

## The Transcriber (Vosk, deprecated)

**Vosk** is an offline speech-recognition tool that runs on your own server. When the `vosk-transcriber` command is installed on the site server, SubtitleSwitcher uses it to create a subtitle for each video that has none, in the background, when the video is added or opened. It:

- uses the server's CPU and skips a run while the CPU is above 50%;
- transcribes one video at a time;
- makes an MP3 of the video first if there is none;
- is less accurate than the AI plugin.

It is controlled by the deprecated options `automaticTranscript` (on by default) and `automaticTranscriptModelPath` in **SubtitleSwitcher → Edit parameters**. Tick **Show Deprecated Options** to see them. To stop it, turn off `automaticTranscript`.

### Install the transcriber

**Advanced (server access needed).** Open a terminal on the server (SSH) and run:

```bash
sudo apt update
sudo apt install python3-pip
sudo pip3 install --break-system-packages vosk
which vosk-transcriber
```

The last command should print `/usr/local/bin/vosk-transcriber`. Ubuntu 24.04 and 26.04 refuse a plain `pip3 install` ("externally-managed-environment"); `--break-system-packages` installs Vosk for the whole system, outside Ubuntu's package manager.

More information: https://alphacephei.com/vosk/install

### Download a Vosk language model

Without a model path, Vosk downloads a small English model the first time it runs (the server needs internet access). For another language, download a model and point the plugin to it.

Models are listed on:

- [Vosk Models Page](https://alphacephei.com/vosk/models)
- [GitHub Models List](https://github.com/alphacep/vosk-api/blob/master/doc/models.md)

Example (English; replace the file name with the model you choose):

```bash
cd /var/www
sudo wget https://alphacephei.com/vosk/models/vosk-model-small-en-us-0.15.zip
sudo unzip vosk-model-small-en-us-0.15.zip
```

Then set `automaticTranscriptModelPath` to the extracted folder, for example `/var/www/vosk-model-small-en-us-0.15`, and save.

To remove Vosk later: `sudo pip3 uninstall --break-system-packages vosk`.

## Common questions

**Why is the transcription empty or inaccurate?** The video has little or unclear speech, the model language does not match the video, or the server was too busy. With Vosk, check that `which vosk-transcriber` prints a path and look at the logs ([How to find errors](How-to-find-errors-on-AVideo-Platform)). For better results, use the AI plugin.

**Should generated captions be published without review?** No. Review timing, names, punctuation and sensitive terms.

**Why does the player not list the subtitle?** See the problems table on the [SubtitleSwitcher page](SubtitleSwitcher-Plugin).
