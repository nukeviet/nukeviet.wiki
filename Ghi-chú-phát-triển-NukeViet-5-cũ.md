### 10/12/2022 Bổ sung trường ẩn/hiện email template

```sql
ALTER TABLE `nv5_emailtemplates_categories` ADD status tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '0 ẩn, 1 hiển thị' AFTER is_system, ADD INDEX status (status);
```

### 14/05/2022 hoaquynhtim99: Bổ sung hàm gọi lại onPicked và sự kiện nv.upload.picked trong trình quản lý file

Cú pháp:

```js
$("#upload_logo_select").nvBrowseFile({
    adminBaseUrl: '{$NV_BASE_ADMINURL}',
    path: '{$NV_UPLOADS_DIR}',
    currentpath: '{$NV_UPLOADS_DIR}',
    type: 'image',
    area: '#upload_logo',
    onPicked: function(event) {
        console.log(event);
    }
});
```

Và

```js
$('#upload_logo').on('nv.upload.picked', function(event) {
    console.log(event);
});
```

Trong đó event sử dụng:
- event.folder là thư mục chứa file đã chọn
- event.file là đường dẫn file đã chọn
- event.file_manager là oobject File Manager
- event.relatedTarget là $(inputname). Lưu ý inputname là selector của ô text trả về chứ không phải là nút ấn chọn ảnh

```sql
ALTER TABLE `nv5_emailtemplates` ADD `is_selftemplate` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '1 thì không dùng template của giao diện, 0 thì dùng' AFTER `is_disabled`;
```

### Bật tắt Log Remote API 

```sql
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'remote_api_log', '1');
```

## Hệ thống thông báo

```sql
ALTER TABLE `nv5_notification` ADD `is_new` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' COMMENT 'Mới gửi đến' AFTER `view`;
```

## Cấu hình giao diện cho từng tài khoản quản trị

```sql
ALTER TABLE `nv5_authors` ADD `config_theme` TEXT NOT NULL COMMENT 'Các thiết lập cho giao diện' AFTER `admin_theme`;
```

Cấu hình mặc định captcha cao 48px

## Kiểm tra langkey sau khi xóa giao diện admin_default cũ

```
adminlogininfo
```

## Thêm trường icon bảng nv5_authors_module, nv5_vi_modules

Thêm trường icon, có unique, chạy cập nhật các module có sẵn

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
  credential_secret varchar(250) NOT NULL DEFAULT '',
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
ALTER TABLE `nv4_plugin` CHANGE `plugin_area`...
```

## Module comment
Thêm tính năng ctrl + enter để phản hồi nội dung.

Thêm cấu hình cho tất cả các module có dùng chức năng comment 
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'allowautolink', '1');
```

Nếu giao diện có file themes/my_theme/js/comment.js
Kiểm tra ở cuối file này nếu chưa có đoạn sau thì cần thêm vào:
```js
    // ctrl + enter post comment    
    var data = $('#formcomment form').data();
    if (data.editor) {
        CKEDITOR.instances['commentcontent'].on('key', function(event) {
            if (event.data.keyCode === 1114125) {
                $('#buttoncontent').click();
            }
        });
    } else {
        $('#commentcontent').on("keydown", function(e) {
            if (e.ctrlKey && e.keyCode == 13) {
                $('#buttoncontent').click();
            }
        });

    }
```

