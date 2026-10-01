# Plugin documentation index

Plugins add optional features such as subscriptions, pay-per-view, advertising, live events, mobile access, and remote storage. This page matches the technical name shown in **Plugin Manager** with its public guide.

| Your goal | Good place to start |
| --- | --- |
| Earn money from viewers | [Monetization guide](How-To-Make-Money-on-AVideo-Platform) |
| Reach more viewers reliably | [CDN](CDN-Plugin) and [CDN Storage](CDN-Storage) |
| Sell memberships or individual videos | [Subscription](Subscription-Plugin) and [Pay Per View](PayPerView-Plugin) |
| Show and manage advertising | [Advertising overview](AVideo-Platform-Advertising) |
| Add live and real-time features | [Live](Live-Plugin), [Meet](Meet-Plugin), and [Socket](Socket-Plugin) |

Before installing or changing a plugin, read [Installing a plugin](How-To-Install-a-new-Plugin). Enable only the features you need, configure one at a time, and test with a normal viewer account. Current licensed products are listed in the [Plugin Marketplace](https://www.streamphp.com/plugins/).

Some private, customer-specific, test, or licensed plugin directories intentionally have no public wiki page. Their documentation is supplied through the appropriate product or project channel and they are not listed here.

## Plugin controls in the UI

| UI control | What it normally does |
| --- | --- |
| **Enable/Activate** | Loads the plugin feature |
| **Edit parameters/gear** | Opens saved plugin settings |
| A named button such as **Edit**, **Plans**, or **Status** | Opens that plugin's working screen |
| Button in **Video Manager** | Applies the feature to one selected video |
| User-group permission | Allows selected non-administrators to use a feature |
| Viewer/player control | Appears only when content, permission, and plugin requirements are met |

Menu labels can vary by version and theme. If a guide says **Admin → Plugins**, start from the administrator area, find the plugin row, then use the action described in that guide.

## Common questions

### Do I need to enable every plugin?

No. Most installations need only a small selection. Enable a plugin when you need its feature, read its prerequisites first and test it before enabling another one.

### Why is a plugin listed but unavailable on my site?

The plugin may be sold or distributed separately, may require a license, may depend on another plugin, or may not be included in your installed AVideo version. Check the guide and the Plugin Manager before planning around it.

### Why does an enabled plugin still not work?

First look under the plugin name in the Plugins list. A red **Requires** line means another plugin must be enabled. See [Plugins that need other plugins](How-To-Install-a-new-Plugin#plugins-that-need-other-plugins).

An enabled plugin may still need credentials, permissions, database tables, a scheduled task, another plugin, or an external service. Recheck its settings and dependencies, then review [How to find errors](How-to-find-errors-on-AVideo-Platform). Do not reset it until you have recorded its settings and made a backup.

### Can I disable a plugin safely?

Usually, disabling is safer than resetting or removing it. First check whether users, payments, storage, login, live streaming, or scheduled work currently depend on it. Disabling a storage, login, or payment plugin without a migration plan can make content or accounts inaccessible.

## Advertising and monetization

| Plugin directory | Guide |
| --- | --- |
| `AD_Overlay` | [AD Overlay](AD_Overlay-Plugin) |
| `AD_Server` | [AD Server](AD_Server-Plugin) |
| `AD_Server_Location` | [Ad placement companion](AD_Server_Location-Plugin) |
| `AdBlockerDetector` | [Ad blocker detection](AdBlockerDetector-Plugin) |
| `ADs` | [Advertisements plugin](ADs-plugin) |
| `AdsForJesus` | [Free Christian video ads](AdsForJesus-Plugin) |
| `GoogleAds_IMA` | [Google Ads IMA](GoogleAds_IMA---Videos-Ads-on-your-page) |
| `AuthorizeNet` | [Authorize.Net](AuthorizeNet-Plugin) |
| `BTCPayments` | [Bitcoin payments](BTCPayments-Plugin) |
| `PayPalYPT` | [PayPal](PayPalYPT-Plugin) |
| `RazorPayYPT` | [Razorpay](RazorPayYPT-Plugin) |
| `StripeYPT` | [Stripe](StripeYPT-Plugin) |
| `PayPerView` | [Pay per view](PayPerView-Plugin) |
| `PayPerViewLive` | [Live pay per view](PayPerView-Live-Plugin) |
| `Subscription` | [Subscriptions](Subscription-Plugin) |
| `FansSubscriptions` | [Fan subscriptions](FansSubscriptions-Plugin) |
| `Gift` | [Gifts](Gift-Plugin) |
| `MonetizeUsers` | [Monetizing creators](MonetizeUsers-Plugin) |
| `PromoteVideos` | [Promoted videos/channels](PromoteVideos-Plugin) |
| `DiskUploadQuota` | [Upload quota](DiskUploadQuota-plugin) |
| `YPTWallet` | [Wallet](YPTWallet-Usage) |

## Video, player and presentation

| Plugin directory | Guide |
| --- | --- |
| `PlayerSkins` | [Player and skins](Player-and-PlayerSkins-Plugin) |
| `PlayLists` | [Playlists/programs/series](PlayLists-Plugin) |
| `VideoHLS` | [HLS video](VideoHLS-Plugin) |
| `VideoOffline` | [Offline video](VideoOffline-Plugin) |
| `VideoResolutionSwitcher` | [Resolution switcher](VideoResolutionSwitcher-Plugin) |
| `VideoPlaylistScheduler` | [Playlist scheduler](VideoPlaylistScheduler-plugin) |
| `VideoTags` | [Video tags](VideoTags-Plugin) |
| `VideoThumbnails` | [Video thumbnails](VideoThumbnails-Plugin) |
| `VideoVoteSystem` | [Voting](VideoVoteSystem-Plugin) |
| `SubtitleSwitcher` | [Subtitles/transcription](SubtitleSwitcher-Plugin) |
| `InteractiveVideo` | [Interactive video](InteractiveVideo-Plugin) |
| `Shorts` | [Shorts](Shorts-Plugin) |
| `ImageGallery` | [Image gallery](ImageGallery-Plugin) |
| `VideoDocuments` | [Documents attached to videos](VideoDocuments-Plugin) |
| `MP4ThumbsAndGif` | [Direct-upload thumbnails](MP4ThumbsAndGif-Plugin) |
| `FloatVideo`, `Hotkeys`, `NextButton`, `SeekButton`, `TheaterButton` | [Player utilities](Player-Utility-Plugins) |
| `VideoLandscapeFullscreen`, `VideoLogoOverlay`, `VideoHLSOverlay`, `VR360` | [Player utilities and overlays](Player-Utility-Plugins) |

## Layout, pages and discovery

| Plugin directory | Guide |
| --- | --- |
| `Gallery` | [Gallery](Gallery-Plugin) |
| `Layout` | [Layout](Layout-Plugin) |
| `Customize` | [Branding and custom CSS/JavaScript](Customize-Plugin) |
| `CustomizeAdvanced` | [Advanced site-wide options](CustomizeAdvanced-Plugin) |
| `FirstPageChannelList` | [Channel-list homepage](FirstPageChannelList-Plugin) |
| `YouPHPFlix2` | [Streaming-catalog layout](YouPHPFlix2-Plugin) |
| `TopMenu` | [Top menu](TopMenu-Plugin) |
| `Articles` | [Articles](Articles-Plugin) |
| `Bookmark` | [Bookmarks](Bookmark-Plugin) |
| `Livesearch` | [Live search](LiveSearch-Plugin) |
| `WWBNIndex` | [SearchTube/WWBN indexing](WWBNIndex-Plugin) |
| `JustWatch` | [JustWatch feed](JustWatch-Plugin) |
| `Roku` feed | [Roku JSON feed](Roku-JSON-Feed) |

## Live, meetings and real-time features

| Plugin directory | Guide |
| --- | --- |
| `Live` | [Live plugin](Live-Plugin) |
| `LiveLinks` | [External live links](LiveLinks-Plugin) |
| `LiveUsers` | [Live users](LiveUsers-Plugin) |
| `Rebroadcaster` | [Rebroadcaster](Rebroadcaster-Plugin) |
| `SendRecordedToEncoder` | [Record live to Encoder](SendRecordedToEncoder-Plugin) |
| `Meet` | [Meet/Jitsi](Meet-Plugin) |
| `WebRTC` | [WebRTC](WebRTC-plugin) |
| `YPTSocket` | [Real-time socket](YPTSocket-Plugin) |
| `Chat2` | [Chat](Chat2-Plugin) |
| `ZoomMeetingRecorder` | [Zoom cloud recording import](ZoomMeetingRecorder-Plugin) |

## Storage, delivery, backup and performance

| Plugin directory | Guide |
| --- | --- |
| `AWS_S3` | [AWS S3](AWS_S3-Plugin) |
| `Blackblaze_B2` | [Backblaze B2](Blackblaze_B2-Plugin) |
| `FTP_Storage` | [FTP storage](FTP_Storage-Plugin) |
| `CDN` | [CDN](CDN-Plugin) |
| `YPTStorage` | [AVideo storage](YPTStorage-Plugin) |
| `SecureVideosDirectory` | [Protected local media](SecureVideosDirectory-Plugin) |
| `Cache` | [Cache](Cache-Plugin) |
| `Backup` | [Backup plugin](Backup-Plugin) |
| `CloneSite` | [Clone site](Clone-Site-Plugin) |

## Accounts, login, privacy and security

| Plugin directory | Guide |
| --- | --- |
| `CustomizeUser` | [User customization](CustomizeUser-Plugin) |
| `Permissions` | [Permissions](Permissions-Plugin) |
| `User_Controll` | [User control](User_Controll-plugin) |
| `UserConnections` | [User connections](UserConnections-Plugin) |
| `UserOTPLogin` | [TOTP/OTP](UserOTPLogin-Plugin) |
| `WebAuthnLogin` | [Passkeys/WebAuthn](WebAuthnLogin-Plugin) |
| `LoginControl` | [Login controls](LoginControl-Plugin) |
| `LoginApple`, `LoginFacebook`, `LoginGoogle`, `LoginLinkedin` | [Social login](Social-Login-Plugins) |
| `LoginTwitter`, `LoginYahoo`, `LoginWordPress` | [Social/external login](Social-Login-Plugins) |
| `LoginLDAP`, `LoginLDAP_DYNA` | [LDAP/external login](Social-Login-Plugins) |
| `CookieAlert` | [Cookie/privacy notice](CookieAlert-Plugin) |
| `SignUpAgreement` | [Registration agreements](SignUpAgreement-Plugin) |
| `Audit` | [Audit log](Audit-Plugin) |
| `MaintenanceMode` | [Maintenance mode](MaintenanceMode-Plugin) |
| `ReportVideo` | [Report content](ReportVideo-Plugin) |
| `User_Location` | [User location](User_location-Plugin) |
| `Video_Location_Block` | [Geographic video restriction](Video_Location_Block-Plugin) |

## Notifications, integrations, mobile and developer features

| Plugin directory | Guide |
| --- | --- |
| `API` | [AVideo API](API-Plugin) |
| `MobileManager` | [Mobile/third-party integration](MobileManager-Plugin) |
| `MobileYPT` | [YPT mobile app](MobileYPT-Plugin) |
| `Notifications` | [Notifications](Notifications-Plugin) |
| `UserNotifications` | [User notifications](UserNotifications-Plugin) |
| `DiscordNotify`, `SlackNotify`, `SlackBot` | [Chat-service notifications](Notification-Integration-Plugins) |
| `AutoPostOnSocialMedia` | [Automatic social posts](AutoPostOnSocialMedia-Plugin) |
| `SocialMediaPublisher` | [Publisher — under development](SocialMediaPublisher-Plugin) |
| `YouTubeAPI` | [YouTube API](YouTubeAPI-Plugin) |
| `VimeoAPI` | [Vimeo API](VimeoAPI-Plugin) |
| `BitLy` | [Bitly](BitLy-Plugin) |
| `BulkEmbed` | [Bulk YouTube embeds](BulkEmbed-Plugin) |
| `PHPBB3` | [phpBB3 integration](PHPBB3-Plugin) |
| `Wix` | [Wix](Wix-Plugin) |
| `CertifyComplete` | [Completion certificates](CertifyComplete-Plugin) |
| `Scheduler` | [Scheduled jobs](Scheduler-Plugin) |
| `PredefinedCategory` | [Predefined categories](PredefinedCategory-Plugin) |
| `VideosStatistics` | [Video statistics](VideosStatistics-Plugin) |
| `AI` | [AI](AI-Plugin) and [AI Video Chat](AI-Video-Chat) |
| `MessageOfTheDay` | [Message of the day](MessageOfTheDay-Plugin) |

## Deprecated plugins

| Plugin directory | Status/guide |
| --- | --- |
| `BlockonomicsYPT` | Present but tagged deprecated: [migration notice](<BlockonomicsYPT-Plugin-(Deprecated)>) |

If a plugin is added, removed or renamed in the source tree, update this index and its guide in the same change. Do not leave a setup page pointing to code that no longer exists.
