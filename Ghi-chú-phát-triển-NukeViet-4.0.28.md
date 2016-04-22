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