Sửa lại header khi báo lỗi.
Thay vì viết 
```php
   header('HTTP/1.1 304 Not Modified');
```
Cần sửa lại thành:
```php
   http_response_code(304);
```

Thêm tính năng sắp xếp bài viết của news, chạy đoạn code sau để nâng cấp CSDL
```php
// Duyệt tất cả các ngôn ngữ
$language_query = $db->query('SELECT lang FROM ' . $db_config['prefix'] . '_setup_language WHERE setup = 1');
while (list ($lang) = $language_query->fetch(3)) {
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'news'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {
        try {
        } catch (PDOException $e) {
            echo '<pre>';
            print_r($e);
            echo '</pre>';
            die($e->getMessage());
        }

        /* Thêm cấu hình sắp xếp:
         - order_articles = 0: Sắp xếp theo ngày
         - order_articles = 1: Sắp xếp theo số thứ tự
         */
        $db->query("INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $mod . "', 'order_articles', '0')");
        // Thêm trường weight
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_rows ADD `weight` INT NOT NULL DEFAULT '0' AFTER `status`");
        } catch (PDOException $e) {
            die($e->getMessage());
        }
        $cquery = $db->query("SELECT catid FROM " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat");
        while (list ($_catid) = $cquery->fetch(3)) {
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_" . $_catid . " ADD `weight` INT NOT NULL DEFAULT '0' AFTER `status`");
            } catch (PDOException $e) {
                die($e->getMessage());
            }
        }
        // Sắp xếp lại thứ tự các bài viết đã có
        $weight = 0;
        $cquery = $db->query("SELECT id, listcatid FROM " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_rows  ORDER BY `publtime` ASC");
        while (list ($_id, $_listcatid) = $cquery->fetch(3)) {
            $weight = $weight + 1;
            $db->query('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_' . $mod_data . '_rows SET weight=' . $weight . ' WHERE id=' . $_id);
            $_array_cat = explode(',', $_listcatid);
            foreach ($_array_cat as $_catid) {
                $db->query('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_' . $mod_data . '_' . $_catid . ' SET weight=' . $weight . ' WHERE id=' . $_id);
            }
        }

    }
}
```