To create a new plugin called `SamplePlugin`, you need to ensure consistency in the naming of the directory, file, and class. Here's a clearer breakdown:

### Steps to Create a Plugin:

1. **Define Your Plugin Name**:
   - Choose a name for your plugin, for example, `SamplePlugin`.

2. **Create the Directory, File, and Class**:
   - **Directory Name**: The directory where your plugin resides must be named `SamplePlugin`.
   - **File Name**: The file inside this directory must be named `SamplePlugin.php`.
   - **Class Name**: Inside the `SamplePlugin.php` file, the class must be named `SamplePlugin`.

   **Important**: The directory name, file name, and class name must all be identical.

3. **Extend the `PluginAbstract` Class**:
   - Your plugin class should extend the `PluginAbstract` class. This will allow you to customize your plugin by overriding specific methods provided by `PluginAbstract`.

4. **Implement Required Methods**:
   - **getDescription() Method**: Describe what the plugin does. This will give users an idea of what to expect from your plugin.
   - **getName() Method**: Return the name of the plugin. This name must be the same as your class name, which in this example is `SamplePlugin`.
   - **getUUID() Method**: Return a unique identifier (UUID) for your plugin. Ensure this UUID is unique to avoid conflicts with other plugins.
   - **getEmptyDataObject() Method** (Optional): If your plugin needs to allow users to set parameters, define them here. The options you specify will appear in the plugin's parameters section.

### Example of a New Plugin:

````php
class SamplePlugin extends PluginAbstract {
    public function getDescription() {
        return "A new sample plugin";
    }

    public function getName() {
        return "SamplePlugin";
    }

    public function getUUID() {
        return "sample-plugin-44fb-aa33-51cba620d92e";
    }
    
    public function getEmptyDataObject() {
        $obj = new stdClass();
        $obj->aCheckbox = false; // Example parameter
        $obj->aTextFiels = 'The default value'; // Example parameter
        return $obj;
    }
}
````

```
/var/www/html/AVideo/plugin/
│
└───SamplePlugin/
    │   SamplePlugin.php
    │
    └───subdirectory (optional)
        │   file1.php
        │   file2.php
```

### Explanation:

- `/var/www/html/AVideo/plugin/` is the root directory where all your plugins are stored.
- `SamplePlugin/` is the directory specifically for your `SamplePlugin`.
- `SamplePlugin.php` is the PHP file that contains your `SamplePlugin` class.
- `subdirectory/` is optional and can be used to organize additional files or resources needed by your plugin (e.g., other PHP files, assets like images, or configuration files).

This structure ensures that everything related to the `SamplePlugin` is neatly contained within its own directory.



### Summary:

- If you name your plugin `SamplePlugin`:
  - The **directory** must be named `SamplePlugin`.
  - The **file** must be named `SamplePlugin.php`.
  - The **class** inside that file must be named `SamplePlugin`.

This consistency is essential for the plugin to work correctly.


Here’s a sample directory tree structure for a plugin named `SamplePlugin`: