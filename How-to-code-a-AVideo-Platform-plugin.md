# Create an AVideo plugin (developer guide)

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
<?php
global $global;
require_once $global['systemRootPath'] . 'plugin/Plugin.abstract.php';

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
   - **getEmptyDataObject()** (optional): Defines any settings or options for your plugin. Administrators change them with **Edit parameters** on the plugin row in **Admin Panel → Plugins**. Read them in your code with `AVideoPlugin::getDataObject('SamplePlugin')`.
   - **getPluginVersion()** (optional): Returns your plugin's version (default `"1.0"`).

After the folder is in place (or uploaded as a ZIP, see [How to install a new plugin](How-To-Install-a-new-Plugin)), go to **Admin Panel → Plugins** and enable it.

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

To make things even easier, AVideo offers a tool to help you start your plugin. In **Admin Panel → Plugins**, click **Create a Plugin** at the top. Enter a **Plugin Name** and, optionally, a **CREATE TABLE SQL** statement for your plugin's database tables. The tool builds a ZIP file with the base code. This base isn’t a complete plugin but gives you a starting point.

![image](https://github.com/user-attachments/assets/3a21141b-e8f3-4cf0-bb9e-5a917e1f464b)

---

### 6. Events in Plugins

AVideo provides several event hooks that allow your plugin to execute custom actions when specific events occur. These events are triggered during various stages of platform operation.

#### How to Add Event Functions

To create event-based functionality, you need to add a function to your plugin class exactly as it is described in the [Plugin.abstract.php](https://github.com/WWBN/AVideo/blob/master/plugin/Plugin.abstract.php) file. The event function must match the method signature in the abstract class, or it will not work.

You can view all available events in the `Plugin.abstract.php` file here: [Plugin.abstract.php](https://github.com/WWBN/AVideo/blob/master/plugin/Plugin.abstract.php).

---

### List of Available Events and Examples

1. **afterNewVideo**
   - Triggered after any new video, audio, article, etc., is created.
   - Example:
     ```php
     public function afterNewVideo($videos_id) {
         error_log("A new video was created with ID: {$videos_id}");
     }
     ```
   - [See full example here](https://github.com/WWBN/AVideo/blob/4956c5f15b19617eafafaa02834d864300ae42de/plugin/AD_Server/AD_Server.php#L165-L170)

2. **onUploadIsDone**
   - Triggered when a direct upload (e.g., MP4 or MP3) finishes.
   - Example:
     ```php
     public function onUploadIsDone($videos_id) {
         error_log("Direct upload completed for video ID: {$videos_id}");
     }
     ```
   - [See full example here](https://github.com/WWBN/AVideo/blob/4956c5f15b19617eafafaa02834d864300ae42de/plugin/CDN/CDN.php#L255-L258)

3. **onEncoderNotifyIsDone**
   - Triggered when the encoder finishes its work.
   - Example:
     ```php
     public function onEncoderNotifyIsDone($videos_id) {
         error_log("Encoding process completed for video ID: {$videos_id}");
     }
     ```
   - [See full example here](https://github.com/WWBN/AVideo/blob/4956c5f15b19617eafafaa02834d864300ae42de/plugin/CDN/CDN.php#L250-L253)

---

### Additional Events

Here are other events available for use in your plugin:

- **onEncoderReceiveImage**
- **onReceiveFile**
- **onNewVideo**
- **onUpdateVideo**
- **onDeleteVideo**
- **onVideoLikeDislike**
- **onNewSubscription**
- **afterDonation**
- **afterNewComment**
- **afterNewResponse**

Each event can be used by defining a function in your plugin that matches the exact signature in the `Plugin.abstract.php`.

---

### Key Points to Remember

- **Plugin Must Be Enabled**: Event functions are only called when the plugin is enabled. If the plugin is disabled, the events will not trigger.
- **Function Signatures Must Match**: Ensure the function signature matches exactly as defined in `Plugin.abstract.php`.
- **Use Logs for Debugging**: Use `error_log` or similar methods to debug and verify that your event functions are working as expected.

## Common questions

- **Do I need to change AVideo core files?** No. Keep custom code inside the plugin folder so normal AVideo updates do not overwrite it.
- **Why does the plugin not appear in the manager?** Confirm that the folder, PHP filename and class name match exactly, then check the AVideo log for the first PHP error.
- **Can two plugins use the same UUID?** No. Give every plugin its own stable UUID.
- **Why is an event not called?** Enable the plugin and compare the method name and full signature with the current `Plugin.abstract.php` file.

---

