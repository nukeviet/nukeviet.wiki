### Cập nhật giao diện
Mở themes/ten-theme/theme.php tìm

```php
// Change theme types
$mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : $module_info['mobile'];
```

Nếu có thay bằng

```php
// Change theme types
$mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : (($module_info['mobile'] != ':pcmod' and $module_info['mobile'] != ':pcsite') ? $module_info['mobile'] : '');
```

Đếm số lượt truy cập trình duyệt coccoc

```php
$db->query("INSERT INTO " . $db_config['prefix'] . "_counter VALUES ('browser', 'coccoc', 0, 0, 0)");
```

Đổi tên lại layout cho giao diện (body-> main). ví dụ left-body-right -> left-main-right
(Chỉ đổi tên lại cho giao diện mặc định, các giao diện khác không nhất thiết phải đổi lại)