### How to Create a New Plugin in AVideo: Step-by-Step Guide for Beginners

Follow these steps to create a simple plugin for AVideo.

---

### 1. Choose a Plugin Name
   - Decide on a name for your plugin, e.g., `SamplePlugin`.

---

### 2. Set Up the Directory, File, and Class
   - **Folder**: Create a folder named `SamplePlugin` in the `/plugin` directory on your AVideo site.
   - **File**: Inside this folder, create a file named `SamplePlugin.php`.
   - **Class**: In this file, create a class named `SamplePlugin`.

   **Important**: The folder, file, and class names must all match exactly for the plugin to work.

---

### 3. Start Your Plugin with Basic Code
   - In your `SamplePlugin.php` file, define a new class that extends the `PluginAbstract` class, like this:

```php
class SamplePlugin extends PluginAbstract {
    public function getDescription() {
        return "This is a sample plugin";
    }

    public function getName() {
        return "SamplePlugin";
    }

    public function getUUID() {
        return "sample-plugin-44fb-aa33-51cba620d92e";
    }
    
    public function getEmptyDataObject() {
        $obj = new stdClass();
        $obj->option = false;  // Add your own options here
        return $obj;
    }
}
```

   - **getDescription()**: Describes what your plugin does.
   - **getName()**: Returns the plugin name. This name should match your class name.
   - **getUUID()**: Returns a unique ID for your plugin.
   - **getEmptyDataObject()** (optional): Defines any settings or options for your plugin.

---

### 4. Plugin File Structure

Your plugin folder might look like this:

```
/plugin/
│
└───SamplePlugin/
    │   SamplePlugin.php
    │   (optional) any other files your plugin needs
```

- `/plugin/`: The main directory where all AVideo plugins are stored.
- `SamplePlugin/`: Folder where your plugin lives.
- `SamplePlugin.php`: Main file for your plugin code.

---

### 5. Use the Plugin Generator Tool

To make things even easier, AVideo offers a tool to help you start your plugin. This tool generates a base code structure for a new plugin based on the SQL you provide. This base isn’t a complete plugin but gives you a starting point. You can find it by going to your AVideo plugin manager and clicking **"Create a Plugin"** at the top.

![image](https://github.com/user-attachments/assets/3a21141b-e8f3-4cf0-bb9e-5a917e1f464b)

---

### 6. Events in Plugins

AVideo provides several event hooks that allow your plugin to execute custom actions when specific events occur. These events are triggered during various stages of platform operation.

#### How to Add Event Functions

To create event-based functionality, you need to add a function to your plugin class exactly as it is described in the `[Plugin.abstract.php](https://github.com/WWBN/AVideo/blob/master/plugin/Plugin.abstract.php)` file. The event function must match the method signature in the abstract class, or it will not work.

You can view all available events in the `Plugin.abstract.php` file here: [Plugin.abstract.php](https://github.com/WWBN/AVideo/blob/master/plugin/Plugin.abstract.php).

#### List of Available Events

1. **onEncoderNotifyIsDone**: Triggered when the encoder finishes its work.
   ```php
   public function onEncoderNotifyIsDone($videos_id) {
       return false;
   }
   ```

https://github.com/WWBN/AVideo/blob/4956c5f15b19617eafafaa02834d864300ae42de/plugin/CDN/CDN.php#L250-L253

2. **onEncoderReceiveImage**: Triggered when the encoder receives an image.
   ```php
   public function onEncoderReceiveImage($videos_id) {
       return false;
   }
   ```

3. **onUploadIsDone**: Triggered when a direct upload (e.g., MP4 or MP3) finishes.
   ```php
   public function onUploadIsDone($videos_id) {
       return false;
   }
   ```

https://github.com/WWBN/AVideo/blob/4956c5f15b19617eafafaa02834d864300ae42de/plugin/CDN/CDN.php#L255-L258

4. **onReceiveFile**: Triggered when a file is received by the platform.
   ```php
   public function onReceiveFile($videos_id) {
       return false;
   }
   ```

5. **afterNewVideo**: Triggered after any new video, audio, article, etc., is created.
   ```php
   public function afterNewVideo($videos_id) {
       return false;
   }
   ```

6. **onNewVideo**: Triggered when a new video is created.
   ```php
   public function onNewVideo($videos_id) {
       return false;
   }
   ```

7. **onUpdateVideo**: Triggered when a video is updated.
   ```php
   public function onUpdateVideo($videos_id) {
       return false;
   }
   ```

8. **onDeleteVideo**: Triggered when a video is deleted.
   ```php
   public function onDeleteVideo($videos_id) {
       return false;
   }
   ```

9. **onVideoLikeDislike**: Triggered when a user likes or dislikes a video.
   ```php
   public function onVideoLikeDislike($videos_id, $users_id, $isLike) {
       return false;
   }
   ```

10. **onNewSubscription**: Triggered when a new subscription is created.
   ```php
   public function onNewSubscription($users_id, $subscriber_users_id) {
       return false;
   }
   ```

11. **afterDonation**: Triggered after a donation is made.
   ```php
   public function afterDonation($from_users_id, $how_much, $videos_id, $users_id, $extraParameters) {
       return false;
   }
   ```

12. **afterNewComment**: Triggered after a new comment is added.
   ```php
   public function afterNewComment($comments_id) {
       return false;
   }
   ```

13. **afterNewResponse**: Triggered after a response to a comment is added.
   ```php
   public function afterNewResponse($comments_id) {
       return false;
   }
   ```

---

### Key Points to Remember

- **Plugin Must Be Enabled**: Event functions are only called when the plugin is enabled. If the plugin is disabled, the events will not trigger.
- **Function Signatures Must Match**: Ensure the function signature matches exactly as defined in `Plugin.abstract.php`.
- **Use Logs for Debugging**: You can use `error_log` or similar methods to debug and verify that your event functions are working as expected.

#### Example of Adding an Event Function

Here’s an example of how to implement the `afterNewVideo` event in your plugin:
```php
class SamplePlugin extends PluginAbstract {
    public function afterNewVideo($videos_id) {
        error_log("A new video was created with ID: {$videos_id}");
        // Add your custom logic here
    }
}
```

https://github.com/WWBN/AVideo/blob/4956c5f15b19617eafafaa02834d864300ae42de/plugin/AD_Server/AD_Server.php#L165-L170