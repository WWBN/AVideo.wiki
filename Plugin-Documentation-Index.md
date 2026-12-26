# Plugin documentation index

Plugins add optional features to AVideo, such as subscriptions, pay-per-view, advertising, live streaming, mobile apps and remote storage. This page lists every plugin by the name shown in **Admin Panel → Plugins**, says whether it is free or paid, and links to its guide.

- **Free** plugins are included in AVideo.
- **Paid** plugins are add-ons available from the [AVideo plugin marketplace](https://streamphp.com/marketplace/). They are not on your site until you buy and install them.

| Your goal | Good place to start |
| --- | --- |
| Earn money from viewers | [Monetization guide](How-To-Make-Money-on-AVideo-Platform) |
| Sell memberships or single videos | [Subscription](Subscription-Plugin) and [Pay Per View](PayPerView-Plugin) |
| Show advertising | [Advertising overview](AVideo-Platform-Advertising) |
| Go live | [Live](Live-Plugin) |
| Deliver video faster | [CDN](CDN-Plugin) and [CDN Storage](CDN-Storage) |

Before installing or changing a plugin, read [Installing a plugin](How-To-Install-a-new-Plugin).

**Shortcut:** in **Admin Panel → Plugins**, the **Setup guide** button beside a plugin's name opens its guide. It is also in the **Edit parameters** window.

## Find a plugin by subject

- [Advertising and monetization](#advertising-and-monetization)
- [Payments, wallet and selling content](#payments-wallet-and-selling-content)
- [Video, player and content](#video-player-and-content)
- [Layout, pages and discovery](#layout-pages-and-discovery)
- [Live, meetings and real-time features](#live-meetings-and-real-time-features)
- [Storage, delivery, backup and performance](#storage-delivery-backup-and-performance)
- [Accounts, login, privacy and security](#accounts-login-privacy-and-security)
- [Notifications, integrations, mobile and developer features](#notifications-integrations-mobile-and-developer-features)
- [Deprecated plugins](#deprecated-plugins) and [plugins not sold in the marketplace](#plugins-not-sold-in-the-marketplace)

You can also press **Ctrl+F** (**Cmd+F** on a Mac) and type the plugin name.

## Plugin controls in Admin Panel → Plugins

| Control | What it does |
| --- | --- |
| Switch in the **Status** column | Green **On** = enabled; gray **Off** and a shaded row = disabled. A locked switch stays On |
| **Deprecated** filter and red-tinted rows | Identify plugins no longer recommended for new setups; they may still be enabled |
| **Categories** | Opens additional filters; all selected categories must match |
| **Plugin guide** / **Help** | Opens the installation guide / starts the screen tour |
| **Setup guide** | Opens the wiki page of that plugin. Plugins made for one customer do not have it. |
| **Install tables** | Creates the plugin's database tables. Shown when they are missing; click it before enabling. |
| **Edit parameters** | Opens the plugin options |
| Other buttons on the row (for example **Edit**, **Run now**) | Open that plugin's own pages |
| Red **Requires** line under the name | Another plugin must be enabled first. See [Plugins that need other plugins](How-To-Install-a-new-Plugin#plugins-that-need-other-plugins). |

## Advertising and monetization

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `AD_Overlay` | Free | Simple overlays on the player during playback, like YouTube annotations. Deprecated: use `ADs` or `GoogleAds_IMA` | [AD_Overlay](AD_Overlay-Plugin) |
| `AD_Server` | Free | Your own VAST video ad server | [AD_Server](AD_Server-Plugin) |
| `AD_Server_Location` | Free | Shows each AD_Server campaign only in chosen countries, regions or cities (needs AD_Server) | [AD_Server_Location](AD_Server_Location-Plugin) |
| `ADs` | Free | Banner ads on the site (AdSense or similar) | [ADs](ADs-plugin) |
| `AdBlockerDetector` | Free | Asks visitors to turn off their ad blocker | [AdBlockerDetector](AdBlockerDetector-Plugin) |
| `AdsForJesus` | Free | Free Christian video ads in your videos | [AdsForJesus](AdsForJesus-Plugin) |
| `GoogleAds_IMA` | Paid | Video ads from Google Ad Manager or any VAST ad server | [GoogleAds_IMA](GoogleAds_IMA---Videos-Ads-on-your-page) |
| `MonetizeUsers` | Free | Pays creators into their wallet for the views of their videos (needs YPTWallet) | [MonetizeUsers](MonetizeUsers-Plugin) |
| `PromoteVideos` | Paid | Creators pay to show a video or channel in a promoted row on the home page (needs YPTWallet) | [PromoteVideos](Promoted-Videos-And-Channels-Plugin) |

## Payments, wallet and selling content

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `YPTWallet` | Free | User wallet: add funds, pay, donate | [YPTWallet](YPTWallet-Usage) |
| `PayPalYPT` | Free | PayPal payments | [PayPalYPT](PayPalYPT-Plugin) |
| `StripeYPT` | Free | Stripe payments | [StripeYPT](StripeYPT-Plugin) |
| `AuthorizeNet` | Free | Authorize.Net payments | [AuthorizeNet](AuthorizeNet-Plugin) |
| `RazorPayYPT` | Free | Razorpay payments | [RazorPayYPT](RazorPayYPT-Plugin) |
| `BTCPayments` | Free | Bitcoin payments (needs YPTWallet). Marked as under development. | [BTCPayments](BTCPayments-Plugin) |
| `Subscription` | Paid | Subscription plans that give access to user groups for a period (needs YPTWallet) | [Subscription](Subscription-Plugin) |
| `PayPerView` | Paid | Sells access to single videos with pay-per-view plans (needs YPTWallet) | [PayPerView](PayPerView-Plugin) |
| `PayPerViewLive` | Paid | Pay-per-view for live streams (needs YPTWallet) | [PayPerViewLive](PayPerView-Live-Plugin) |
| `FansSubscriptions` | Paid | Fans subscribe to a creator to watch that creator's selected videos | [FansSubscriptions](FansSubscriptions-Plugin) |
| `Gift` | Paid | Buy a subscription or pay-per-view access as a gift (needs Subscription or PayPerView) | [Gift](Gift-Plugin) |
| `DiskUploadQuota` | Paid | Upload space limit per user; more space can be sold with Stripe | [DiskUploadQuota](DiskUploadQuota-plugin) |

## Video, player and content

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `PlayerSkins` | Free | Player skins and player settings | [Player and PlayerSkins](Player-and-PlayerSkins-Plugin) |
| `PlayLists` | Free | Playlists (programs), series, Watch Later and Favorite | [PlayLists](PlayLists-Plugin), [Programs and series](<Program-(Playlist)-to-series>) |
| `VideoPlaylistScheduler` | Paid | Calendar to play programs as scheduled live streams (needs Live, PlayLists, Rebroadcaster) | [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin) |
| `VideoHLS` | Paid | Encrypted multi-bitrate HLS video and download protection | [VideoHLS](VideoHLS-Plugin) |
| `VideoOffline` | Paid | Users save videos on their device to watch later | [VideoOffline](VideoOffline-Plugin) |
| `VideoResolutionSwitcher` | Paid | Resolution menu for MP4 and WEBM videos | [VideoResolutionSwitcher](VideoResolutionSwitcher-Plugin) |
| `SubtitleSwitcher` | Paid | Subtitles for videos, with automatic transcription | [SubtitleSwitcher](SubtitleSwitcher-Plugin), [automatic transcription](Video-Transcription-for-the-SubtitleSwitcher-Plugin) |
| `VideoThumbnails` | Paid | Preview pictures when hovering the progress bar | [VideoThumbnails](VideoThumbnails-Plugin) |
| `MP4ThumbsAndGif` | Paid | Poster image and animated GIF for directly uploaded MP4 files, made by the Encoder | [MP4ThumbsAndGif](MP4ThumbsAndGif-Plugin) |
| `VideoTags` | Free | Tags grouped by type, tag pages and tag subscriptions | [VideoTags](VideoTags-Plugin) |
| `Bookmark` | Free | Chapters on videos and audio | [Bookmark](Bookmark-Plugin) |
| `InteractiveVideo` | Paid | Questions shown during the video; answers can open other videos | [InteractiveVideo](InteractiveVideo-Plugin) |
| `VideoVoteSystem` | Paid | Video contests with public and jury votes | [VideoVoteSystem](VideoVoteSystem-Plugin) |
| `Shorts` | Free | Shorts row on the home page with a full-screen player | [Shorts](Shorts-Plugin) |
| `ImageGallery` | Free | Photo galleries (many images in one post) | [ImageGallery](ImageGallery-Plugin) |
| `Articles` | Free | Rich-text articles listed with your videos | [Articles](Articles-Plugin) |
| `VideoDocuments` | Paid | Downloadable files (PDF, slides...) attached to videos | [VideoDocuments](VideoDocuments-Plugin) |
| `CertifyComplete` | Paid | PDF certificates for students who finish a course (made for Brazil: CPF and Pix) | [CertifyComplete](CertifyComplete-Plugin) |
| `FloatVideo` | Free | Floating video player | [FloatVideo](FloatVideo-Plugin) |
| `Hotkeys` | Free | Keyboard shortcuts in the player | [Hotkeys](Hotkeys-Plugin) |
| `NextButton` | Free | Next button in the player control bar | [NextButton](NextButton-Plugin) |
| `SeekButton` | Free | Seek buttons in the player control bar | [SeekButton](SeekButton-Plugin) |
| `TheaterButton` | Free | Theater-mode button in the player control bar | [TheaterButton](TheaterButton-Plugin) |
| `VideoLandscapeFullscreen` | Free | Automatic fullscreen in landscape on mobile devices | [VideoLandscapeFullscreen](VideoLandscapeFullscreen-Plugin) |
| `VideoLogoOverlay` | Free | Your logo over the video | [VideoLogoOverlay](VideoLogoOverlay-Plugin) |
| `VR360` | Free | 360-degree (panoramic) video player | [VR360](VR360-Plugin) |

See also [Player utility plugins](Player-Utility-Plugins).

## Layout, pages and discovery

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `Gallery` | Free | Home page as a gallery of rows | [Gallery](Gallery-Plugin) |
| `YouPHPFlix2` | Free | Netflix-style home page | [YouPHPFlix2](YouPHPFlix2-Plugin), [full setup](Configure-a-Netflix-Clone-Page) |
| `FirstPageChannelList` | Free | Home page as a list of channels | [FirstPageChannelList](FirstPageChannelList-Plugin) |
| `Layout` | Free | Layout and theme fine-tuning | [Layout](Layout-Plugin) |
| `Customize` | Paid | About page, footer, site description, images and colors | [Customize](Customize-Plugin) |
| `CustomizeAdvanced` | Free | Many advanced site-wide options | [CustomizeAdvanced](Advanced-Customization-Plugin) |
| `TopMenu` | Free | Your own menus at the top of the site | [TopMenu](How-to-use-TopMenu-Plug-in) |
| `Livesearch` | Paid | Search suggestions while typing | [LiveSearch](LiveSearch-Plugin) |
| `PredefinedCategory` | Free | Default category and user groups for new videos | [PredefinedCategory](PredefinedCategory-Plugin) |
| `MessageOfTheDay` | Paid | Scheduled or daily messages to all or selected users | [MessageOfTheDay](MessageOfTheDay-Plugin) |
| `CookieAlert` | Free | Cookie notice (EU cookie law) | [CookieAlert](CookieAlert-Plugin) |
| `MaintenanceMode` | Free | Maintenance page for visitors | [MaintenanceMode](MaintenanceMode-Plugin) |

## Live, meetings and real-time features

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `Live` | Free | Live streaming (RTMP in, HLS out) | [Live](Live-Plugin) |
| `LiveLinks` | Free | Adds external live streams from any HLS link (needs Live) | [LiveLinks](LiveLinks-Plugin) |
| `LiveUsers` | Paid | Shows who is online and watching (needs Live) | [LiveUsers](LiveUsers-Plugin) |
| `Rebroadcaster` | Paid | Broadcasts recorded videos as a scheduled live stream | [Rebroadcaster](Rebroadcaster-Plugin) |
| `SendRecordedToEncoder` | Paid | Sends recorded live streams to the Encoder to become videos | [SendRecordedToEncoder](SendRecordedToEncoder-Plugin), [full setup](Record-Live-Stream) |
| `WebRTC` | Free | Go live from the browser camera with one click | [WebRTC](WebRTC-plugin) |
| `Meet` | Free | Video meetings and conferences | [Meet](Meet-Plugin) |
| `YPTSocket` | Free | Real-time connection (WebSocket) used by chat, notifications and live features | [YPTSocket](Socket-Plugin) |
| `Chat2` | Paid | Chat for lives, channels and videos | [Chat2](Chat2-Plugin) |
| `ZoomMeetingRecorder` | Paid | Imports Zoom cloud recordings as videos | [ZoomMeetingRecorder](ZoomMeetingRecorder-Plugin) |

## Storage, delivery, backup and performance

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `AWS_S3` | Paid | Stores videos on Amazon S3 | [AWS_S3](AWS_S3-Plugin), [full setup](Use-AWS-S3-on-AVideo-Platform), [Wasabi](How-do-I-use-the-AWS-S3-plugin-with-Wasabi) |
| `Blackblaze_B2` | Paid | Stores videos on Backblaze B2 | [Blackblaze_B2](BackBlaze-B2-plugin) |
| `FTP_Storage` | Paid | Stores videos on another server with FTP or FTPS | [FTP_Storage](FTP_Storage-Plugin) |
| `YPTStorage` | Paid | Stores videos on a remote AVideo Storage server | [YPTStorage](YPTStorage-Plugin) |
| `CDN` | Free (the CDN service is paid) | StreamPHP CDN delivery and CDN Storage | [CDN](CDN-Plugin), [CDN Storage](CDN-Storage) |
| `SecureVideosDirectory` | Paid | Blocks direct access to video files; dynamic watermark | [SecureVideosDirectory](SecureVideosDirectory-Plugin) |
| `Cache` | Free | Page cache to make the site faster | [Cache](Cache-Plugin) |
| `Backup` | Paid | Daily site backups | [Backup](Backup-Plugin) |
| `CloneSite` | Free | Copies (clones) a site to another server | [CloneSite](Clone-Site-Plugin) |

## Accounts, login, privacy and security

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `CustomizeUser` | Free | User account options: sign-up, profile, e-mail verification, verification marks, donations | [CustomizeUser](CustomizeUser-Plugin) |
| `Permissions` | Free | Gives user groups selected administrator powers | [Permissions](Permissions-Plugin) |
| `User_Controll` | Paid | Bans users and IP addresses (also stops their live) | [User_Controll](User_Controll-plugin) |
| `UserConnections` | Free | Friend requests and connections between users | [UserConnections](UserConnections-Plugin) |
| `LoginControl` | Free | Two-step login by e-mail and single-device login | [LoginControl](LoginControl-Plugin) |
| `UserOTPLogin` | Paid | Two-step login with authenticator app codes (TOTP) | [UserOTPLogin](UserOTPLogin-Plugin) |
| `LoginSocialPlatforms` | Free | Sign in with Google, Facebook, Apple, Microsoft and others through YPT Login; no developer accounts needed | [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) |
| `LoginApple` | Free | Sign in with Apple. Deprecated: use `LoginSocialPlatforms` | [LoginApple](LoginApple-Plugin) |
| `LoginFacebook` | Free | Sign in with Facebook. Deprecated: use `LoginSocialPlatforms` | [LoginFacebook](LoginFacebook-Plugin) |
| `LoginGoogle` | Free | Sign in with Google. Deprecated: use `LoginSocialPlatforms` | [LoginGoogle](LoginGoogle-Plugin) |
| `LoginLinkedin` | Free | Sign in with LinkedIn. Deprecated: use `LoginSocialPlatforms` | [LoginLinkedin](LoginLinkedin-Plugin) |
| `LoginTwitter` | Free | Sign in with Twitter (X). Deprecated: use `LoginSocialPlatforms` | [LoginTwitter](LoginTwitter-Plugin) |
| `LoginWordPress` | Free | Sign in with a WordPress account | [LoginWordPress](LoginWordPress-Plugin) |
| `LoginYahoo` | Free | Sign in with Yahoo. Deprecated: use `LoginSocialPlatforms` (it has no Yahoo) | [LoginYahoo](LoginYahoo-Plugin) |
| `LoginLDAP` | Paid | Sign in with LDAP / Active Directory | [LoginLDAP](Configure-LDAP-Plugin) |
| `SignUpAgreement` | Paid | Agreement on the sign-up form and pop-up agreements | [SignUpAgreement](SignUpAgreement-Plugin) |
| `Audit` | Free | Logs every insert, update and delete in the database | [Audit](Audit-Plugin) |
| `ReportVideo` | Free | **Report** button for videos and **Block User** button | [ReportVideo](ReportVideo-Plugin) |
| `User_Location` | Free | Detects the visitor's country from the IP address | [User_Location](User_location-Plugin) |
| `Video_Location_Block` | Paid | Chooses the countries where each video can be watched (needs User_Location) | [Video_Location_Block](Video_Location_Block-Plugin) |

See also [Social login plugins](Social-Login-Plugins).

## Notifications, integrations, mobile and developer features

| Plugin | Free or paid | What it does | Guide |
| --- | --- | --- | --- |
| `API` | Free | API for apps and other software | [API](API-Plugin) |
| `MobileManager` | Free | Settings for the AVideo mobile app (needs API) | [MobileManager](MobileManager-Plugin) |
| `MobileYPT` | Free | Support for the YPT Media mobile app (needs API) | [MobileYPT](MobileYPT-Plugin) |
| `Notifications` | Paid | E-mail, web push and app notifications for new videos, lives and comments | [Notifications](Notifications-Plugin) |
| `UserNotifications` | Free | Notifications in the bell icon of the top bar | [UserNotifications](UserNotifications-Plugin) |
| `DiscordNotify` | Free | New-video messages to a Discord webhook | [DiscordNotify](DiscordNotify-Plugin) |
| `SlackNotify` | Free | New-video messages to a Slack webhook | [SlackNotify](SlackNotify-Plugin) |
| `SlackBot` | Free | New-video messages to subscribed Slack users | [SlackBot](SlackBot-Plugin) |
| `AutoPostOnSocialMedia` | Free | Posts new content on social media automatically (currently Twitter only) | [AutoPostOnSocialMedia](AutoPostOnSocialMedia-Plugin) |
| `SocialMediaPublisher` | Free | Publishes your videos to your YouTube, Facebook, Instagram or LinkedIn account. Marked as under development. | [SocialMediaPublisher](SocialMediaPublisher-Plugin) |
| `YouTubeAPI` | Free | Shows YouTube search results on your home page (does not upload; see SocialMediaPublisher) | [YouTubeAPI](YouTubeAPI-Plugin) |
| `VimeoAPI` | Free | Uploads your videos to Vimeo | [VimeoAPI](VimeoAPI-Plugin) |
| `BulkEmbed` | Free | Searches YouTube and embeds many videos at once | [BulkEmbed](BulkEmbed-Plugin) |
| `BitLy` | Free | Short links with Bitly | [BitLy](BitLy-Plugin) |
| `PHPBB3` | Free | Automatic login into a phpBB forum | [PHPBB3](PHPBB3-Plugin) |
| `JustWatch` | Free | Feed of your content for JustWatch | [JustWatch](JustWatch-Plugin) |
| `WWBNIndex` | Free | Lists your site on SearchTube (beta) | [WWBNIndex](WWBNIndex-Plugin) |
| `AI` | Free (the AI service is paid) | AI suggestions for titles, descriptions and tags, and automatic transcription | [AI](AI-Plugin), [AI Video Chat](AI-Video-Chat) |
| `Scheduler` | Free | Runs background tasks; needs an every-minute cron job | [Scheduler](Scheduler-Plugin) |
| `VideosStatistics` | Free | Watch history pages and clean-up of viewing statistics | [VideosStatistics](VideosStatistics-Plugin) |

Feeds for TV apps and podcasts are not a plugin: see [Feeds (RSS, MRSS, Podcast, Roku, Vizio)](<Feeds-(RSS,-MRSS,-Podcast,-Roku,-Vizio)>) and [Roku JSON feed](Roku-JSON-Feed).

## Deprecated plugins

Use the **Deprecated** filter in the plugin manager to see the plugins still installed on your site. For new sites, use [LoginSocialPlatforms](LoginSocialPlatforms-Plugin) for supported social providers and [ADs](ADs-Plugin) for banners.

[BlockonomicsYPT](<BlockonomicsYPT-Plugin-(Deprecated)>) and its wallet button have been removed. Use [BTCPayments](BTCPayments-Plugin) for Bitcoin.

## Plugins not sold in the marketplace

These add-ons are not included in AVideo and are not in the [marketplace](https://streamphp.com/marketplace/) at the moment. Their guides are kept for sites that already have them.

| Plugin | What it does | Guide |
| --- | --- | --- |
| `LoginLDAP_DYNA` | Creates users and groups from a CSV file | [LoginLDAP_DYNA](LoginLDAP_DYNA-Plugin) |
| `Wix` | Receives Wix sales (webhook) to give pay-per-view access | [Wix](Wix-Plugin) |

Some plugin folders you may find on a server are private, customer-specific or for testing. They are not listed here.

## Common questions

### Do I need to enable every plugin?

No. Enable a plugin only when you need its feature. Read its guide first and test it before enabling the next one.

### Why is a plugin from this list missing on my site?

Paid plugins are not included in AVideo: buy and install them first. Also check that your AVideo is up to date.

### Why does an enabled plugin still not work?

Look under the plugin name in **Admin Panel → Plugins**. A red **Requires** line means another plugin must be enabled. The plugin may also need its tables (**Install tables**), its options, a cron job (for example the [Scheduler](Scheduler-Plugin)) or an external account. Then see [How to find errors](How-to-find-errors-on-AVideo-Platform).

### Can I disable a plugin safely?

Usually yes, and it is safer than resetting it. Before disabling a storage, login or payment plugin, check that no videos, accounts or payments depend on it, or they may stop working.
