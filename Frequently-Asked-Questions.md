# Frequently Asked Questions (FAQ)

Quick answers to the most common AVideo questions. Click the links for detailed documentation.

---

## Table of Contents

- [Installation](#installation)
- [Videos](#videos)
- [Live Streaming](#live-streaming)
- [Users & Permissions](#users--permissions)
- [Troubleshooting](#troubleshooting)

---

## Installation

### What are the minimum requirements?

AVideo requires a Linux server with at least 4GB RAM, 2 CPU cores, and 50GB storage for a small deployment. For production sites with encoding, 8GB+ RAM is recommended.  
→ See: [AVideo Platform Hardware Requirements](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-Hardware-Requirements)

---

### Can I install on Windows?

AVideo is designed for Linux servers (Ubuntu recommended). For Windows development/testing, you can use Docker or VirtualBox with a pre-configured image.  
→ See: [Running AVideo with Docker](https://github.com/WWBN/AVideo/wiki/Running-AVideo-with-Docker) | [VirtualBox AVideo Platform Ready](https://github.com/WWBN/AVideo/wiki/VirtualBox-AVideo-Platform-Ready)

---

### Do I need a dedicated server?

For production use with video encoding, yes—a dedicated server or VPS with sufficient CPU is recommended. Shared hosting typically lacks the resources needed for encoding.  
→ See: [AVideo Platform Hardware Requirements](https://github.com/WWBN/AVideo/wiki/AVideo-Platform-Hardware-Requirements) | [Create a Web Server for Free](https://github.com/WWBN/AVideo/wiki/Create-a-Web-Server-Video-Sharing-for-Free-in-10-minutes)

---

### How do I install AVideo?

Choose the installation guide for your Ubuntu version. Ubuntu 22.x or 24.x is recommended for new installations.  
→ See: [Ubuntu 24.x Installation](https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-24.x-for-AVideo-Platform) | [Ubuntu 22.x Installation](https://github.com/WWBN/AVideo/wiki/How-to-install-LAMP,-FFMPEG-and-Git-on-a-fresh-Ubuntu-22.x-for-AVideo-Platform-version-11.x-or-newer)

---

## Videos

### Why won't my video play?

The most common causes are incorrect video codec, missing HTTPS, or browser compatibility issues. Check if the video was encoded properly or try re-uploading using the encoder.  
→ See: [What to Do if Your Video Does Not Play](https://github.com/WWBN/AVideo/wiki/What-to-do-if-your-video-does-not-play) | [The Media Could Not Be Loaded](https://github.com/WWBN/AVideo/wiki/The-media-playback-was-aborted-or-The-media-could-not-be-loaded)

---

### How long does encoding take?

Encoding time depends on your server's CPU power and the video length/resolution. A 10-minute 1080p video typically takes 5-15 minutes on a standard server.  
→ See: [About Video Upload](https://github.com/WWBN/AVideo/wiki/About-Video-Upload)

---

### What video formats are supported?

AVideo supports most common formats including MP4, MKV, AVI, MOV, WebM, and more. The encoder will convert them to web-compatible formats automatically.  
→ See: [About Video Upload](https://github.com/WWBN/AVideo/wiki/About-Video-Upload) | [Automatically Convert Videos to MP4 and MP3](https://github.com/WWBN/AVideo/wiki/Automatically-Convert-Videos-to-MP4-and-MP3)

---

### Why is my video showing as "broken"?

A "broken" status usually means the video file is missing, corrupted, or the encoding failed. Check if the source file exists and try re-encoding the video.  
→ See: [Understanding the Broken Missing Files Status](https://github.com/WWBN/AVideo/wiki/Understanding-the-Broken-Missing-Files-Status) | [Video Statuses](https://github.com/WWBN/AVideo/wiki/Video-Statuses)

---

### Can I import videos from YouTube?

Yes! You can import individual videos or entire playlists from YouTube using yt-dlp integration.  
→ See: [Import a Full Playlist from YouTube](https://github.com/WWBN/AVideo/wiki/Import-a-Full-playlist-from-Youtube) | [Install yt-dlp](https://github.com/WWBN/AVideo/wiki/Install-yt‐dlp)

---

## Live Streaming

### How do I start a live stream?

Enable the Live plugin, configure your NGINX RTMP server, then use streaming software (OBS, etc.) to broadcast to your server's RTMP URL.  
→ See: [How to Make a Live Stream](https://github.com/WWBN/AVideo/wiki/How-to-make-a-live-stream) | [Live Plugin](https://github.com/WWBN/AVideo/wiki/Live-Plugin)

---

### Why isn't my live stream working?

Check your RTMP server configuration, firewall settings (port 1935), and stream key. Also verify your streaming software settings match your server's RTMP URL.  
→ See: [What to Do if Your Live Does Not Play](https://github.com/WWBN/AVideo/wiki/What-to-do-if-your-live-does-not-play) | [Common NGINX RTMP Installation Errors](https://github.com/WWBN/AVideo/wiki/Common-NGINX-RTMP-Live-Server-Installation-Error-and-How-to-Resolve-It)

---

### Can I stream to multiple platforms?

Yes! Use the Restream or Rebroadcaster plugin to simultaneously broadcast your live stream to YouTube, Facebook, Twitch, and other platforms.  
→ See: [Restream](https://github.com/WWBN/AVideo/wiki/Restream) | [Rebroadcaster Plugin](https://github.com/WWBN/AVideo/wiki/Rebroadcaster-Plugin)

---

### Can I record my live streams?

Yes, AVideo can automatically record live streams for later viewing as video-on-demand content.  
→ See: [Record Live Stream](https://github.com/WWBN/AVideo/wiki/Record-Live-Stream)

---

## Users & Permissions

### How do I make videos private?

AVideo offers multiple privacy levels: Public, Unlisted, Private, and User Group restricted. Set privacy when uploading or edit existing videos in "My Videos."  
→ See: [Videos Privacy Options](https://github.com/WWBN/AVideo/wiki/Videos-Privacy-Options-Active,-Inactive-,-Unlisted-&-UserGroup) | [Create Non-Public Videos and Deal with User Groups](https://github.com/WWBN/AVideo/wiki/Create-non-public-videos-and-deal-with-user-groups)

---

### How do I create user groups?

Go to Admin Panel → User Groups to create groups. You can then assign users to groups and restrict video access by group.  
→ See: [Create Non-Public Videos and Deal with User Groups](https://github.com/WWBN/AVideo/wiki/Create-non-public-videos-and-deal-with-user-groups) | [Users Permissions](https://github.com/WWBN/AVideo/wiki/Users-Permissions)

---

### How do I monetize my content?

AVideo supports multiple monetization options: ads, pay-per-view, subscriptions, and wallet systems. Enable the appropriate plugins based on your business model.  
→ See: [How To Make Money on AVideo Platform](https://github.com/WWBN/AVideo/wiki/How-To-Make-Money-on-AVideo-Platform) | [PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin) | [Subscription Plugin](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin)

---

### How do I control who can upload videos?

By default, only admins can upload. You can enable uploads for all authenticated users in Site Settings, or grant permission to specific users individually.  
→ See: [About Video Upload](https://github.com/WWBN/AVideo/wiki/About-Video-Upload) | [Users Permissions](https://github.com/WWBN/AVideo/wiki/Users-Permissions)

---

### How do I make content available only for logged-in users?

Enable the "Login to Watch" option in your site settings or use the User Groups feature to restrict access to authenticated users.  
→ See: [Making Content Available Only for Logged Users](https://github.com/WWBN/AVideo/wiki/Making-Content-Available-Only-for-Logged-Users-in-AVideo)

---

## Troubleshooting

### Where are the log files?

AVideo logs are typically in `/var/log/apache2/` for Apache errors. You can also check the browser console for JavaScript errors and the AVideo debug panel.  
→ See: [How to Find Errors on AVideo Platform](https://github.com/WWBN/AVideo/wiki/How-to-find-errors-on-AVideo-Platform) | [Using Your Browser Console to Diagnose JavaScript Errors](https://github.com/WWBN/AVideo/wiki/Using-Your-Browser-Console-to-Diagnose-JavaScript-Errors)

---

### How do I clear the cache?

Go to Admin Panel → Plugins → Cache Plugin and click "Clear Cache." You can also delete the cache directory manually or use command line tools.  
→ See: [Cache Plugin](https://github.com/WWBN/AVideo/wiki/Cache-Plugin) | [Speed Up Your Page](https://github.com/WWBN/AVideo/wiki/Speed-up-your-page)

---

### How do I update AVideo?

Go to Admin Panel → Check for Updates, or run `git pull` in your AVideo directory. Always backup your database and files before updating.  
→ See: [How to Update Your AVideo Platform](https://github.com/WWBN/AVideo/wiki/How-to-Update-your-AVideo-Platform) | [How to Make a Backup](https://github.com/WWBN/AVideo/wiki/How-to-make-a-backup)

---

### How do I reset a plugin that's not working?

Go to Admin Panel → Plugins, find the problematic plugin, and use the reset option. This restores default settings without losing your data.  
→ See: [How to Reset an AVideo Plugin](https://github.com/WWBN/AVideo/wiki/How-to-Reset-an-AVideo-Plugin)

---

### Why am I getting database errors?

Database errors are often caused by connection limits, corrupted tables, or insufficient memory. Check your MySQL configuration and server resources.  
→ See: [MySQL Troubleshooting](https://github.com/WWBN/AVideo/wiki/Mysql-Troubleshooting) | [Error While Sending QUERY Packet](https://github.com/WWBN/AVideo/wiki/Error-while-sending-QUERY-packet-cpanel)

---

### My encoder can't connect to the streamer site

This usually happens due to incorrect URLs, PHP configuration issues, or firewall blocking. Verify both sites can communicate and check your encoder settings.  
→ See: [Encoder Error - We Could Not Find Your Streamer Site](https://github.com/WWBN/AVideo/wiki/Encoder-Error-We-could-not-found-your-streamer-site!)

---

## Still Need Help?

- 📖 Browse the [full wiki documentation](https://github.com/WWBN/AVideo/wiki)
- 🐛 Report issues on [GitHub Issues](https://github.com/WWBN/AVideo/issues)
- 💬 Join the community on [Discord](https://discord.gg/avideo)
- 🛠️ Get professional support at [StreamPHP Services](https://www.streamphp.com/services)
