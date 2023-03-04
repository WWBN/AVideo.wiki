## How it works

What defines whether a video is public or not is the group of users associated with it.

If a video has no associated user group, it means that this video is public.

If you have one or more associated groups the video will cease to be public and only the users who are also part of this group will be able to view the videos.

## Add a video to a User Group

![chrome-capture (4)](https://user-images.githubusercontent.com/18009293/152189917-a3777222-26b0-4c94-a3f4-7e884cc90a13.gif)

To associate a video with a group of users, you must go on the editing screen of this video and in the editing window uncheck the public option, below this option will be listed the groups of users available.

## Category User Group

![chrome-capture (2)](https://user-images.githubusercontent.com/18009293/152188704-7e8c847b-7558-4b3e-9951-f7499db942d5.gif)

You can specify 1 or more user groups to a category.

If you select one or more user groups, the video you associate with this category will be automatically private and only users from those user groups will be able to play the video.

## Add a user to a User Group

![chrome-capture (3)](https://user-images.githubusercontent.com/18009293/152189302-37c7cb57-b165-41f6-b417-ead935eabb3d.gif)

To associate a user with a group, the process is similar to videos, when editing the user you can choose the groups to associate with it.

## Automatic add users to a User Group

This process of group association with users can also be automatic, with the use of [Subscription Plugin](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin) or the [PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin)

## Protect the video files

If you want to protect and deny access to the video file, even if the user has the direct URL to the MP4 file look for the SecureVideosDirectory plugin, the details [here](https://github.com/DanielnetoDotCom/YouPHPTube/wiki/Moving-videos-directory-and-securing-files-from-direct-access-to-the-video-source-file)


# Examples

## Example 1: Restrict access to premium content
Suppose you have a video platform that offers free and premium content. To restrict access to premium content only to paid subscribers, you can create a user group named "Premium Subscribers" and associate all paid subscribers with this group. Then, when you upload a premium video, you can associate it with the "Premium Subscribers" group, ensuring that only paid subscribers can access it.

## Example 2: Create private categories
If you want to create private categories for specific groups of users, you can create a user group for each category and associate the corresponding users with these groups. For example, suppose you have a category for internal company training videos. You can create a user group named "Internal Employees" and associate all internal employees with this group. Then, when you create the training videos, you can associate them with the "Internal Employees" group, ensuring that only internal employees can access them.

## Example 3: Allow external access to specific videos
Suppose you have a video platform that is only accessible to internal employees, but you want to allow external access to specific videos for a limited time. You can create a user group named "External Access" and associate the specific external users with this group. Then, when you upload the videos you want to share with external users, you can associate them with the "External Access" group, ensuring that only these specific external users can access them.

These are just a few examples of how user groups can be used to control video access and ensure privacy. The possibilities are endless, and it all depends on your specific use case and requirements.