# Cập nhật lại ID các ứng dụng hệ thống

```php
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 312 WHERE type = 'module' AND title = 'freecontent'");
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 307 WHERE type = 'theme' AND title = 'default')");
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 311 WHERE type = 'theme' AND title = 'mobile_default'");
```