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
