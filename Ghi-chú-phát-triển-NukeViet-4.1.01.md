> _Hiện tại có nhiều cập nhật về CSDL và giao diện chưa thấy ghi chú ở đây, khi viết tool cập nhật cần phải rà soát lại._

***

# Xóa các file thừa

```
assets/js/jquery/jquery.watermarker.js
assets/js/jquery/Jcrop.gif
assets/js/jquery/jquery.Jcrop.min.css
assets/js/jquery/jquery.Jcrop.min.js
themes/default/css/jquery.Jcrop.min.css
themes/mobile_default/css/jquery.Jcrop.min.css
```

# Tính năng Facebook Instant Articles

Thêm func:

```sql
INSERT INTO `nv4_vi_modfuncs` (`func_id`, `func_name`, `alias`, `func_custom_name`, `in_module`, `show_func`, `in_submenu`, `subweight`, `setting`) VALUES (NULL, 'instant-rss', 'instant-rss', 'Instant Articles RSS', 'news', '0', '0', '0', '');
```

Thêm cấu hình của module:

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_active', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_template', 'default');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_httpauth', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_username', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_password', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_livetime', '60');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_gettime', '120');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'instant_articles_auto', '1');
```

Sửa bảng rows và các bảng cat tương ứng

```sql
ALTER TABLE  `nv4_vi_news_rows` ADD  `instant_active` TINYINT( 1 ) NOT NULL DEFAULT  '0' AFTER  `click_rating` ,
ADD  `instant_template` VARCHAR( 100 ) NOT NULL DEFAULT  '' AFTER  `instant_active`, ADD  `instant_creatauto` TINYINT( 1 ) NOT NULL DEFAULT  '0' AFTER  `instant_template` ;
```

```sql
ALTER TABLE `nv4_vi_news_rows` ADD INDEX instant_active (instant_active);
ALTER TABLE `nv4_vi_news_rows` ADD INDEX edittime (edittime);
ALTER TABLE `nv4_vi_news_rows` ADD INDEX instant_creatauto (instant_creatauto);
```

> [Xem cấu hình và quy tắc viết bài hợp chuẩn tại đây](https://github.com/nukeviet/nukeviet/wiki/C%E1%BA%A5u-h%C3%ACnh-Facebook-Instant-Articles)

> Chuyển hàm `nv_set_authorization` từ admin_access vào functions.php cần cập nhật trên wiki

# Ghi nhật ký đăng nhập đăng xuất của thành viên

```php
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $module_data . "_config (config, content, edit_time) VALUES ('active_user_logs', '1', " . NV_CURRENTTIME . ")";
```

# Quảng cáo

### Cấu hình khối quảng cáo có yêu cầu sử dụng ảnh không.
```php
ALTER TABLE `nv4_banners_plans` ADD `require_image` TINYINT NOT NULL DEFAULT '1' AFTER `act`;
```

### Lỗi không đủ ký tự cho trường PASS

```sql
ALTER TABLE  `nv4_banners_clients` CHANGE  `pass`  `pass` VARCHAR( 200 ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL ;
```

# Tích hợp reCAPTCHA

```php
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'recaptcha_sitekey', '')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'recaptcha_secretkey', '')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'recaptcha_type', 'image')";
```

Hướng dẫn thiết lập: http://wiki.nukeviet.vn/thi%E1%BA%BFt_l%E1%BA%ADp_an_ninh

Hướng dẫn lập trình: http://wiki.nukeviet.vn/programming4:thematic (sẽ cập nhật liên tục)