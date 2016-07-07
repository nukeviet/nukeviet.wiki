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

## Module voting
## Thêm cấu hình bật/tắt mã xác nhận đối với từng chủ đề
**Cập nhật CSDL:**

```sql
ALTER TABLE  `nv4_vi_voting` ADD  `active_captcha` TINYINT( 1 ) UNSIGNED NOT NULL DEFAULT  '0' AFTER  `acceptcm` ;
```
**Chỉnh sửa giao diện:**


## Module users

