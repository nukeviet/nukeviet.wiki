# Ghi chú phát triển NukeViet 4.0.30

## Chức năng comment của hệ thống

Mỗi module cần thêm hai cấu hình `perpagecomm` và `timeoutcomm`

```php
$sql_create_module[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'perpagecomm', '5')";
$sql_create_module[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'timeoutcomm', '360')";
```

> Chú ý:
> - Cập nhật lại các module sẵn có (Tool nâng cấp)
> - Bổ sung bài giới thiệu trên wiki

## Module news
### Thêm các trường phục vụ SEO

```sql
ALTER TABLE `nv4_vi_news_detail` 
    ADD  `titlesite` VARCHAR( 255 ) NOT NULL DEFAULT  '' AFTER  `id` ,
    ADD  `description` TEXT NOT NULL AFTER  `titlesite` ;
```

### Thêm cấu hình sử dụng HTML ở giới thiệu ngắn gọn

```php
$sql_create_module[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'htmlhometext', '0')";
```

## Module voting
## Thêm cấu hình bật/tắt mã xác nhận đối với từng chủ đề
**Cập nhật CSDL:**

```sql
ALTER TABLE  `nv4_vi_voting` ADD  `active_captcha` TINYINT( 1 ) UNSIGNED NOT NULL DEFAULT  '0' AFTER  `acceptcm` ;
```
**Chỉnh sửa giao diện:**


## Module users

### Sửa CSDL phục vụ xác thực hai bước.

```php
$sql_create_module[] = "CREATE TABLE IF NOT EXISTS " . $db_config['prefix'] . "_" . $module_data . "_backupcodes (
    userid mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
    code varchar(20) NOT NULL,
    is_used tinyint(1) unsigned NOT NULL DEFAULT '0',
    time_used int(11) unsigned NOT NULL DEFAULT '0',
    time_creat int(11) unsigned NOT NULL DEFAULT '0',
    UNIQUE KEY userid (userid, code)
) ENGINE=MyISAM";
```

```sql
ALTER TABLE nv4_users 
    ADD active2step tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER active, 
    ADD secretkey varchar(20) DEFAULT '' AFTER active2step;
```

## Cập nhật cache

Mở `config.php` ra thêm sau dòng `$global_config['cached'] = 'files';`:

```php
$global_config['session_handler'] = 'files';
```

**Sửa tối ưu cache của các module**:

Tìm trong code module (đặc biệt ở các file `modules/ten-module/funcs/sitemap.php) các phần kiểm tra thời gian cache giống

```php
filemtime(NV_ROOTDIR . '/' . NV_CACHEDIR . '/' . $module_name . '/' . $cacheFile) >= $pa
```

Nếu có xóa các phần đó, kiểm tra lại biến `$pa` theo kiểu `$pa = NV_CURRENTTIME - 7200;`, đưa giá trị `7200` thành time-to-live (tham số thứ tư) trong lệnh `$nv_Cache->getItem` và `$nv_Cache->setItem`.

Ví dụ cụ thể đối với module news:

Mở `modules/news/funcs/sitemap.php` tìm

```php
$pa = NV_CURRENTTIME - 7200;
```

Thay lại thành

```php
$cacheTTL = 7200;
```

Tìm

```php
if (($cache = $nv_Cache->getItem($module_name, $cacheFile)) != false and filemtime(NV_ROOTDIR . '/' . NV_CACHEDIR . '/' . $module_name . '/' . $cacheFile) >= $pa) {
```

Thay lại thành

```php
if (($cache = $nv_Cache->getItem($module_name, $cacheFile, $cacheTTL)) != false) {
```

Tìm

```php
$nv_Cache->setItem($module_name, $cacheFile, $cache);
```

Thay lại thành

```php
$nv_Cache->setItem($module_name, $cacheFile, $cache, $cacheTTL);
```

> Chú ý: Việc chỉnh sửa này nhằm mục đích tối ưu module, có thể bỏ qua việc này module vẫn hoạt động bình thường.

Hệ thống cache đã hỗ trợ thêm thời gian live của cache, có thể thay đổi như sau:

```
$nv_Cache->getItem($module_name, $filename) => $nv_Cache->getItem($module_name, $filename, $ttl)
$nv_Cache->setItem($module_name, $filename, $content) => $nv_Cache->setItem($module_name, $filename, $content)
$nv_Cache->db($sql, $key, $modname, $lang) => $nv_Cache->db($sql, $key, $modname, $lang, $ttl)
```

> Chú ý: 

> - `$ttl` là số **giây** cache sẽ hết hạn, nếu không truyền vào hoặc bằng 0 cache sẽ tồn tại vĩnh viễn.
> - Đối với Memcached và Redis không cần quan tâm đến $ttl trong `getItem`.
> - Đối với Files cache không cần quan tâm đến $ttl trong `setItem` và `db`.

## Lưu ý đổi với việc chèn quảng cáo.

Các mã quảng cáo chứa javascript nếu chèn bình thường vào site bị lỗi cần thêm thuộc tính ```data-show="inline"``` vào thẻ ```<script>``` ví dụ

```html
<table style="width:336px;margin:0 auto">
<tr><td>
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- PC-300x600 -->
<ins class="adsbygoogle"
     style="display:inline-block;width:300px;height:600px"
     data-ad-client="ca-pub-5724789878583551"
     data-ad-slot="8068010225"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
</td></tr>
</table>
```

Thay lại thành

```html
<table style="width:336px;margin:0 auto">
<tr><td>
<script data-show="inline" async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- PC-300x600 -->
<ins class="adsbygoogle"
     style="display:inline-block;width:300px;height:600px"
     data-ad-client="ca-pub-5724789878583551"
     data-ad-slot="8068010225"></ins>
<script data-show="inline">
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
</td></tr>
</table>
```

## Các chức năng hệ thống

### Chặn đăng nhập nhiều lần

```php
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'is_login_blocker', '1')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'login_number_tracking', '5')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'login_time_tracking', '5')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'login_time_ban', '1440')";
```

### Kích hoạt xác thực hai bước

```php
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'two_step_verification', '0')";
```

### Sắp xếp ngôn ngữ data

```sql
ALTER TABLE  `nv4_setup_language` ADD  `weight` SMALLINT( 4 ) UNSIGNED NOT NULL DEFAULT  '0' AFTER  `setup` ;
```

Cập nhật lại weight các ngôn ngữ hiện có

### Cập nhật javascript tương thích với Jquery 3

Tại các đoạn có dạng

```js
$(window).load(function () {
```

Thay lại thành

```js
$(window).on('load', function() {
```