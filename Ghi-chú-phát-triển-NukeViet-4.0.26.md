# Cập nhật lại ID các ứng dụng hệ thống

```php
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 312 WHERE type = 'module' AND title = 'freecontent'");
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 307 WHERE type = 'theme' AND title = 'default')");
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 311 WHERE type = 'theme' AND title = 'mobile_default'");
```

# Cập nhật chức năng quản lý mở rộng của nhóm thành viên

## Bảng nhóm
```php
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " DROP publics");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD group_type tinyint(4) unsigned NOT NULL DEFAULT '0' COMMENT '0:Sys, 1:approval, 2:public' AFTER content");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD group_color varchar(10) NOT NULL AFTER group_type");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD group_avatar varchar(255) NOT NULL AFTER group_color");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD is_default tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER group_avatar");
```

> Chú ý: cần xử lý các nhóm hiện tại có id > 9 nếu publics = 1 thì group_type là 2 còn publics = 0 thì group_type = 0

## Bảng thành viên của nhóm
```php
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . "_users ADD is_leader tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER userid");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . "_users ADD approved tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER is_leader");
```

is_leader bằng 1 thì thành viên này là trưởng nhóm (người quản trị của nhóm)

Chạy lệnh cập nhật `approved=1` cho tất cả các row hiện tại.

## Bảng thành viên

```php
$db->query("ALTER TABLE " . NV_USERS_GLOBALTABLE . " ADD group_id smallint(5) unsigned NOT NULL DEFAULT '0' AFTER userid");
```

Trường group_id là ID nhóm mặc định của thành viên này

## Thư mục upload

```php
nv_mkdir(NV_UPLOADS_REAL_DIR . '/users', 'groups');
```