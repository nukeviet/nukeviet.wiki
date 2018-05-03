## Cập nhật plugin

```sql
ALTER TABLE `nv4_plugin` CHANGE `plugin_area` `plugin_area` VARCHAR(50) NOT NULL DEFAULT '';
ALTER TABLE `nv4_plugin` 
    ADD `plugin_module_name` VARCHAR(50) NOT NULL DEFAULT '' AFTER `plugin_area`, 
    ADD `plugin_module_all` TINYINT(1) NOT NULL DEFAULT '0' AFTER `plugin_module_name`;
ALTER TABLE nv4_plugin DROP INDEX plugin_file;
ALTER TABLE nv4_plugin ADD UNIQUE plugin (plugin_file, plugin_module_name);
```