## Kiểm tra các Branch (phần nào đã kiểm tra thì xóa đi)

- https://github.com/hoaquynhtim99/nukeviet/tree/fix-ini
- https://github.com/hoaquynhtim99/nukeviet/tree/fix-user-safemode
- https://github.com/hoaquynhtim99/nukeviet/tree/fix-quote-comment
- https://github.com/hoaquynhtim99/nukeviet/tree/fix-search-sys-logs
- https://github.com/hoaquynhtim99/nukeviet/tree/fix-news-attach-file

## Cập nhật phần siteinfo.php, notification.php

Xóa bỏ các phần 

```php
$lang_siteinfo = nv_get_lang_module($mod);
```

Thay cách gọi lang $lang_siteinfo bằng lang mới

## Đổi tên các module phục vụ autoload 

Đổi 

```php
require_once NV_ROOTDIR . '/modules/comment/comment.php';
```

Thành

```php
require_once NV_ROOTDIR . '/modules/Comment/comment.php';
```

Tìm với từ khóa `/modulefile` để đặt lại tên.

## API

```sql
CREATE TABLE nv4_authors_api_credential (
  admin_id int(11) unsigned NOT NULL,
  credential_title varchar(255) NOT NULL DEFAULT '',
  credential_ident varchar(50) NOT NULL DEFAULT '',
  credential_secret varchar(50) NOT NULL DEFAULT '',
  api_roles varchar(255) NOT NULL DEFAULT '',
  addtime int(11) NOT NULL DEFAULT '0',
  edittime int(11) NOT NULL DEFAULT '0',
  last_access int(11) NOT NULL DEFAULT '0',
  UNIQUE KEY credential_ident (credential_ident),
  UNIQUE KEY credential_secret (credential_secret),
  KEY admin_id (admin_id)
) ENGINE=MyISAM;

ALTER TABLE `nv4_authors` CHANGE `admin_id` `admin_id` INT(11) UNSIGNED NOT NULL;

CREATE TABLE nv4_authors_api_role (
  role_id smallint(4) NOT NULL AUTO_INCREMENT,
  role_title varchar(250) NOT NULL DEFAULT '',
  role_description text NOT NULL,
  role_data text NOT NULL,
  addtime int(11) NOT NULL DEFAULT '0',
  edittime int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (role_id)
) ENGINE=MyISAM;

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'remote_api_access', '0');
```

## Cập nhật plugin

```sql
ALTER TABLE `nv4_plugin` CHANGE `plugin_area` `plugin_area` VARCHAR(50) NOT NULL DEFAULT '';
ALTER TABLE `nv4_plugin` 
    ADD `plugin_module_name` VARCHAR(50) NOT NULL DEFAULT '' AFTER `plugin_area`, 
    ADD `plugin_module_file` VARCHAR(50) NOT NULL DEFAULT '' AFTER `plugin_module_name`;
ALTER TABLE nv4_plugin DROP INDEX plugin_file;
ALTER TABLE nv4_plugin ADD UNIQUE plugin (plugin_file, plugin_module_name);

ALTER TABLE `nv4_plugin` ADD `hook_module` VARCHAR(50) NOT NULL DEFAULT '' AFTER `plugin_module_file`;

UPDATE nv4_plugin SET plugin_area='get_qr_code' WHERE plugin_file='qrcode.php';
UPDATE nv4_plugin SET plugin_area='change_site_buffer' WHERE plugin_file='cdn_js_css_image.php';
```

- Đối với các plugin viết ngoài hệ thống cần tra danh sách hook index để cập nhật lại `plugin_area` phù hợp
- Scan thư mục includes/plugin xóa hết các file `.ini`