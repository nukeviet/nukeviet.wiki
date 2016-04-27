# Ghi chú phát triển NukeViet 4.0.28

Xóa tất cả các file của giao diện ngoài site /themes/my_theme/system/dump.tpl (Trừ giao diện admin)

Cập nhật CSDL cho module news: Tính năng Add top and bottom block of Category
```php
// Duyệt tất cả các ngôn ngữ
$language_query = $db->query('SELECT lang FROM ' . $db_config['prefix'] . '_setup_language WHERE setup = 1');
while (list ($lang) = $language_query->fetch(3)) 
{
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'news'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) 
    {
        try 
        {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat ADD `ad_block_cat` varchar(250) NOT NULL default '' AFTER `featured`");
        } 
        catch (PDOException $e) 
        {
            //
        }
    }
}
```

## Cập nhật CSDL module Users
```sql
RENAME TABLE  nv4_groups TO  nv4_users_groups;
RENAME TABLE  nv4_groups_users TO  nv4_users_groups_users;
UPDATE nv4_setup_extensions SET is_virtual = '1' WHERE type = 'module' AND title = 'users';
```

## Thay đổi code do jquery.ui đã bố trí lại các file
Tìm kiếm các đoạn liên quan đến js/ui/jquery.ui. để thay thế lại đường dẫn:

Ví dụ
```html
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.core.css">
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.theme.css">
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.datepicker.css">
```
Thay bằng:
```html
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/jquery-ui/jquery-ui.min.js">
```


Tìm các đoạn:
```html
<script type="text/javascript"
src="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.core.min.js"></script>
<script type="text/javascript"
src="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.datepicker.min.js"></script>
```

Thay bằng
```html
<script type="text/javascript"
src="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/jquery-ui/jquery-ui.min.js"></script>
```
(Tương tự nếu code jquery-ui viết vào trong file php)

## Tải lại file đã loại khỏi hệ thống
Nếu module có sử dụng Class Diagnostic cần tải lại file tại https://github.com/nukeviet/plugin-sitediagnostic/tree/master/vendor/vinades/nukeviet/Client do class này đã bị loại khỏi bản mặc định