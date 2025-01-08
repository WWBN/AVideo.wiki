1. **_Active_ Videos**  
   Active videos are accessible to anyone.  

2. **_Inactive_ Videos**  
   Inactive videos completely disable the video page. These videos are not visible to users and cannot be accessed.  

3. **_Unlisted_ Videos**  
   Unlisted videos function similarly to the unlisted option on YouTube. Anyone with the link can watch the video.  
   **3.1 How to Protect Unlisted Videos?**  
   Set a password to protect the video.  

   ![Unlisted Password](https://user-images.githubusercontent.com/18009293/99549342-4daec800-2998-11eb-8023-0e95f2e33262.png)  

4. **Hiding Videos from Front Pages**  
   To hide videos from the front pages and all pages, configure the **Gallery Plugin**. This action hides videos marked as _UserGroup_, _Private_, or _Unlisted_ and excludes them from the sitemap.  

   - **Gallery Plugin Configuration:**  
     ![Gallery Plugin](https://user-images.githubusercontent.com/52116577/102792046-964f0c00-43b0-11eb-8511-ff902d32314c.png)  

   - **CustomizeAdvanced Plugin Configuration:**  
     ![CustomizeAdvanced Plugin](https://user-images.githubusercontent.com/52116577/102792247-eb8b1d80-43b0-11eb-865c-8c3435773316.png)  

5. **_UserGroup_ Restriction**  
   Videos restricted to specific UserGroups require the user to be logged in and belong to the appropriate UserGroup. If a user does not belong to the required group, they cannot watch the video, even if they have the link.  

   For more information on creating non-public videos and using UserGroups, refer to:  
   [[Create Non-Public Videos and Deal with User Groups](https://github.com/WWBN/AVideo/wiki/Create-non-public-videos-and-deal-with-user-groups)](https://github.com/WWBN/AVideo/wiki/Create-non-public-videos-and-deal-with-user-groups)  

6. **Pay-Per-View Options**  
   - **PayPerView for Live Streams:**  
     [[PayPerView Live Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Live-Plugin)](https://github.com/WWBN/AVideo/wiki/PayPerView-Live-Plugin)  
   - **PayPerView for Videos:**  
     [[PayPerView Plugin](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin)](https://github.com/WWBN/AVideo/wiki/PayPerView-Plugin)  

---

### Using the Command-Line Tool to Check Video Access

You can use the command-line tool to check if a specific user can watch a particular video.  

**Steps to Run the Script:**
1. Navigate to the installation directory:
   ```bash
   cd /var/www/html/AVideo/install
   ```
2. Run the `canWatchVideo.php` script:
   ```bash
   php canWatchVideo.php
   ```

**Example Output:**
```bash
root@a613eba988a8:/var/www/html/AVideo/install# php canWatchVideo.php
Enter the User ID: 2
Enter the Video ID: 920

Can User ID 2 watch Video ID 920?
Yes
Reason: User is allowed by plugin to watch the video: No plugins approved or disapprove access for user 2 to video 920
```

This script evaluates if a user can watch a video and provides a detailed reason for approval or denial. Use it to troubleshoot and validate video access restrictions effectively.