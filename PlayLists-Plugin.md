# PlayLists plugin

The PlayLists plugin lets users group videos into playlists, called **Programs** by default. It also adds the **Watch Later** and **Favorite** lists, the **Add to** button on videos, series (a program shown as one item in your video list) and, with extra plugins, playing a program as a live stream.

The plugin is free and included with AVideo.

For step-by-step instructions (create a program, add videos, turn it into a series, play it live) see [Programs, playlists and series](<Program-(Playlist)-to-series>).

## Enable it

1. Go to **Admin Panel → Plugins**.
2. Find **PlayLists** and turn on its switch.

## What signed-in users get

- **Add to** button on every video they are allowed to watch: add the video to **Watch Later**, **Favorite** or one of their programs, or create a new program.
- **Watch Later** and **Favorite** in the left menu and in the profile menu.
- **Organize Program** in the left menu: the page where users create, edit, sort, clone and delete their programs.
- On each program: **Play All**, **Auto Sort**, embed codes, RSS/MRSS/Roku feed links, and the **Serie** button.

## Options

Open **Admin Panel → Plugins**, find **PlayLists** and click **Edit parameters**.

| Option | Default | What it does |
| --- | --- | --- |
| `name` | Program | The word used for playlists in menus and buttons. Keeping "Program" helps search indexing tools. |
| `usersCanOnlyCreatePlayListsFromTheirContent` | off | When on, users can add only their own videos to their programs |
| `showWatchLaterOnLeftMenu`, `showFavoriteOnLeftMenu` | on | Show **Watch Later** / **Favorite** in the left menu |
| `showWatchLaterOnProfileMenu`, `showFavoriteOnProfileMenu` | on | Show them in the profile menu |
| `showPlayLiveButton` | on | Shows the **Play Live** button on programs (needs the plugins listed below) |
| `showFeed` | on | Shows the RSS/MRSS/Roku feed buttons on programs |
| `showTVFeatures` | off | Adds the **EPG** (TV guide) item to the left menu and the "show on TV" switch on programs |

To let a user group manage the programs of all users, give it the **Can Manage All Playlists** permission in **Admin Panel → Contents → Users Groups** (this needs the [Permissions plugin](Permissions-Plugin)).

In **Organize Program**, regular users see their own programs, including **Favorite** and **Watch Later**. Administrators and users with **Can Manage All Playlists** can select another owner; searching and changing pages keep the selected owner.

## Add new videos automatically

In **My Account**, choose one of your programs in **Auto add new videos on PlayList**. The choice is saved when you change the selection. Choose **Do not add** to turn it off.

Automatic additions use the video's owner and only that owner's programs, including when an administrator or a background upload process creates the video. This ownership rule also applies to administrators and users with **Can Manage All Playlists**. If the chosen program is deleted or changes owner, new videos are no longer added to it; choose another program in **My Account**.

## Plugins that work with PlayLists

| Plugin | What it adds |
| --- | --- |
| [Rebroadcaster](Rebroadcaster-Plugin) (paid) | Plays a program as a live stream (**Play Live**) |
| [VideoPlaylistScheduler](VideoPlaylistScheduler-plugin) (paid) | A calendar to schedule programs to play live (**Schedule to play live**) |
| [CertifyComplete](CertifyComplete-Plugin) (paid) | Certificates for users who finish a program |
| [VideoVoteSystem](VideoVoteSystem-Plugin) (paid) | Voting contests between the videos of a program |

Adding a video to a program does not change who can watch it. Each video keeps its own privacy, user group and payment rules.

A scheduled, unpublished or draft video does not become available to viewers just because it is already in a playlist. Playlist pages (the list beside the video, the playlist player, the embedded playlist and the program selector) do not show its title, picture or details to viewers who cannot see it, and a playlist opened without a position starts on the first video they can see. Apps that use the playlist API may still list it, without anything to play. Owners and authorized staff still see it as before.
