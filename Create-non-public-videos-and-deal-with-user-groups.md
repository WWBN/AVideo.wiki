## Functionality

A video's privacy is determined by the user group(s) associated with it. If a video has no associated user group, it is considered public. However, if one or more groups are associated with it, only the users who are part of these group(s) will have access to view the video.

## Adding a Video to a User Group

To associate a video with a specific group of users, follow these steps:

1. Access the editing screen for the video.
2. Uncheck the "public" option in the editing window.
3. Select the group(s) of users you want to associate with the video from the list of available groups.

![chrome-capture (4)](https://user-images.githubusercontent.com/18009293/152189917-a3777222-26b0-4c94-a3f4-7e884cc90a13.gif)

## User Group Categories

One or more user groups can be specified for a particular category. When this is done, any video that is associated with this category will automatically be considered private. This means that only users who belong to the designated group(s) will have access to view the video.

![chrome-capture (2)](https://user-images.githubusercontent.com/18009293/152188704-7e8c847b-7558-4b3e-9951-f7499db942d5.gif)

## Adding a User to a User Group

To associate a user with a specific group, follow these steps:

1. Access the editing screen for the user.
2. Choose the group(s) you want to associate with the user.

![chrome-capture (3)](https://user-images.githubusercontent.com/18009293/152189302-37c7cb57-b165-41f6-b417-ead935eabb3d.gif)

## Automatic User Group Assignment

Automate the user group associated with the [Subscription Plugin](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin) or the [PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin). With Subscription, create plans for users to be dynamically added to groups for a specific time. For example, create a "Private" group and add videos that should be private. The plugin adds and removes users from groups automatically. Subscription involves recurrent payments, and users can renew their subscription when it expires.

PayPerView lets users purchase exclusive content for a set time at a defined price, with a one-time payment.

# Examples

## Example 1: Restrict Access to Premium Content

Suppose you have a video platform that offers both free and premium content. To restrict access to premium content only to paid subscribers, you can create a user group named "Premium Subscribers" and associate all paid subscribers with this group. Then, when you upload a premium video, you can associate it with the "Premium Subscribers" group, ensuring that only paid subscribers can access it.

## Example 2: Create Private Categories

If you want to create private categories for specific groups of users, you can create a user group for each category and associate the corresponding users with these groups. For example, suppose you have a category for internal company training videos. You can create a user group named "Internal Employees" and associate all internal employees with this group. Then, when you create the training videos, you can associate them with the "Internal Employees" group, ensuring that only internal employees can access them.

## Example 3: Allow External Access to Specific Videos

Suppose you have a video platform that is only accessible to internal employees, but you want to allow external access to specific videos for a limited time. You can create a user group named "External Access" and associate specific external users with this group. Then, when you upload the videos you want to share with external users, you can associate them with the "External Access" group, ensuring that only these specific external users can access them.

## Example 4: Enforcing Login for Video Viewing

To ensure that only registered and logged-in users can view videos, follow these steps:

1. **Create a User Group**: Establish a user group named "Registered Viewers" that all new videos will be associated with.

![chrome-capture-2024-3-13 (1)](https://github.com/WWBN/AVideo/assets/18009293/3b3f1d03-1df6-408e-8e76-54870c24bd2f)

2. **Automatic Video Assignment**: Implement the [PredefinedCategory Plugin](https://github.com/WWBN/AVideo/wiki/PredefinedCategory-Plugin) to automatically assign newly uploaded videos to the "Registered Viewers" group, making them accessible only to logged-in members of this group.

![chrome-capture-2024-3-13](https://github.com/WWBN/AVideo/assets/18009293/5950a587-ff91-4f4e-ace3-c32ab902ad6d)

3. **Default User Group for New Users**: Configure the CustomizeUser plugin to set "Registered Viewers" as the default user group for all new sign-ups. This ensures that only authenticated users can access the videos.

![image](https://github.com/WWBN/AVideo/assets/18009293/b8e08d6d-c296-492a-a4bd-f6299dbab9f9)

## Example 5: Multi-Level Access – Free, Registered, Subscribers, and Premium

This scenario describes a video platform with four levels of access and monetization:

- **Completely Free with Ads (No Login)**  
  Upload videos without associating them with any group and leave them as "public". Ads will be shown to all viewers.

- **Free with Ads (Login Required)**  
  Create a group named `Registered Viewers`. Mark these videos as private and associate them with this group. Use the CustomizeUser plugin to automatically add new users to this group.

- **Subscribers (No Ads)**  
  Create a `Subscribers` group. Use the [Subscription Plugin](https://github.com/WWBN/AVideo/wiki/Subscription-Plugin) to add users to this group upon payment. Users in this group can access public and registered videos without ads.

- **Premium (More Expensive Subscription)**  
  Create a `Premium` group. Create a separate subscription plan that adds users to this group. Associate premium videos only with this group.

- **Optional One-Time Access**  
  Use the [PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin) for users who prefer one-time payments instead of a subscription. Access will be granted temporarily based on payment.


