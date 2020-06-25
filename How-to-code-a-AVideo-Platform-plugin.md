The best way is to copy a plugin to starts yours. You have many plugins you can use as a sample to start.

First Steps

1. **Define your plugin name**, and create the directory and File **(Directory name = File Name = Class name)**, note the Directory, file name and class name MUST be equal 
2. **Extends the PluginAbstract**, this class will give you directions of what methods you can replace to customize your plugin
3. **getDescription Method**, just describe what we should expect from your plugin
4. **getName Method** your plugin name ****(Must be the same as the class name)****
5. **getUUID Method** this is your plugin Unique ID, make sure it is unique
6. **getEmptyDataObject Method** This is optional, but very useful when you want to let the user set some parameters, the options on this method will appear in the plugin's parameters button

For example, want to create a new plugin called "SamplePlugin", we will create a directory and a file with the same name, and a new empty plugin may look like this 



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
                $obj->aCheckbox = false;
                $obj->aTextFiels = 'The default value';
                return $obj;
            }
        }


