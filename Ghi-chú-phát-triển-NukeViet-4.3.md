# Ghi chú phát triển NukeViet 4.3.09

### Thay đổi múi giờ

```sql
UPDATE `nv4_config` SET `config_value`='Asia/Ho_Chi_Minh' WHERE `config_value`='Asia/Saigon' AND `lang`='sys' AND `module`='site' AND `config_name`='statistics_timezone';
```

### Xác thực bằng google, facebook khi login admin

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'admin_2step_opt', 'code');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'admin_2step_default', 'code');

ALTER TABLE `nv4_authors`
ADD pre_check_num varchar(40) NOT NULL DEFAULT '' AFTER susp_reason,
ADD pre_last_login int(11) unsigned NOT NULL DEFAULT '0' AFTER pre_check_num,
ADD pre_last_ip varchar(45) DEFAULT '' AFTER pre_last_login,
ADD pre_last_agent varchar(255) DEFAULT '' AFTER pre_last_ip;

ALTER TABLE `nv4_authors` CHANGE `admin_id` `admin_id` INT(11) UNSIGNED NOT NULL;

CREATE TABLE nv4_authors_oauth (
  id mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  admin_id int(11) unsigned NOT NULL COMMENT 'ID của quản trị',
  oauth_server varchar(50) NOT NULL COMMENT 'Eg: facebook, google...',
  oauth_uid varchar(50) NOT NULL COMMENT 'ID duy nhất ứng với server',
  oauth_email varchar(50) NOT NULL COMMENT 'Email',
  addtime int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY admin_id (admin_id, oauth_server, oauth_uid),
  KEY oauth_email (oauth_email)
) ENGINE=MyISAM COMMENT 'Bảng lưu xác thực 2 bước từ oauth của admin';
```

### Chức năng thông báo

```sql
ALTER TABLE `nv4_notification` CHANGE `send_to` `send_to` VARCHAR(250) NOT NULL DEFAULT '' COMMENT 'danh sách id người nhận, phân cách bởi dấu phảy';
ALTER TABLE `nv4_notification` ADD INDEX `send_to` (`send_to`);
ALTER TABLE `nv4_notification` ADD `admin_view_allowed` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Cấp quản trị được xem: 0,1,2' AFTER `id`, ADD INDEX `admin_view_allowed` (`admin_view_allowed`);
ALTER TABLE `nv4_notification` ADD `logic_mode` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '0: Cấp trên xem được cấp dưới, 1: chỉ cấp hoặc người được chỉ định' AFTER `admin_view_allowed`, ADD INDEX `logic_mode` (`logic_mode`);
UPDATE `nv4_notification` SET `send_to`='' WHERE `send_to`=0;
```

# Ghi chú phát triển NukeViet 4.3.08

### Chức năng cấu hình các giao diện người dùng ngoài site 

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'user_allowed_theme', '');
```

> Lưu ý: Nhiều ngôn ngữ

### Ghi lại thời điểm sửa thông tin tài khoản lần cuối

```sql
ALTER TABLE `nv4_users` ADD `last_update` INT(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Thời điểm cập nhật thông tin lần cuối' AFTER `last_openid`;
```

### Cập nhật phần quản lý metatags

Vào phần Công cụ SEO => Quản lý Meta-Tags (/admin/index.php?language=vi&nv=seotools&op=metatags) xóa các meta robots, googlebot, msnbot

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'private_site', '0');
```

# Ghi chú phát triển NukeViet 4.3.07

## Sửa lỗi module users trên MySQL 8

```sql
ALTER TABLE `nv4_users_field` CHANGE `system` `is_system` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0';
```

## Ghi nhận thời gian tham gia nhóm thành viên

```sql
ALTER TABLE `nv4_users_groups_users` ADD `time_requested` INT(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Thời gian yêu cầu tham gia' AFTER `data`, ADD `time_approved` INT(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Thời gian duyệt yêu cầu tham gia' AFTER `time_requested`;
```

## Sửa banners

```sql
ALTER TABLE nv4_banners_click CHANGE click_ip click_ip VARCHAR(46) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL;
ALTER TABLE nv4_banners_click ADD id INT(11) unsigned NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (id);
```

## Bật tắt tiện ích kiểm tra, thống kê đường dẫn đến site

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'referer_blocker', '1');
```

# Ghi chú phát triển NukeViet 4.3.06

## CORS Settings

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'cors_restrict_domains', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'cors_valid_domains', '');
```

## Chuyển timestamp sang UNIX timestamp

```php
$db->query("UPDATE " . NV_CONFIG_GLOBALTABLE . " SET config_value = '" . NV_CURRENTTIME . "' WHERE lang = 'sys' AND module = 'global' AND config_name = 'timestamp'");
```

## Hỗ trợ chuyển hướng bài viết khi đổi chuyên mục module news

```sql 
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'identify_cat_change', '0');
```

> Chú ý ảo hóa và đa ngôn ngữ

## Gỡ bỏ Google MAP API

Nếu ứng dụng (giao diện, module, block...) của bạn có dùng `$global_config['googleMapsAPI']` bạn cần thay lại thành API Key cố định của bạn. Biến này đã bị loại khỏi NukeViet 4.3.06.

```sql
DELETE FROM `nv4_config` WHERE lang='sys' AND module='site' AND config_name='googleMapsAPI';
```

## Lưu lại đối tượng kích hoạt tài khoản

```sql
ALTER TABLE `nv4_users` ADD active_obj varchar(50) NOT NULL DEFAULT 'SYSTEM' COMMENT 'SYSTEM, EMAIL, OAUTH:xxxx, quản trị kích hoạt thì lưu userid' AFTER `email_verification_time`;
```

> Lưu ý: Module users có thể ảo hóa.

# Ghi chú phát triển NukeViet 4.3.05

## Tùy chỉnh kiểu lặp lại của cronjobs

```sql
ALTER TABLE `nv4_cronjobs` ADD `inter_val_type` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '0: Lặp lại sau thời điểm bắt đầu thực tế, 1:lặp lại sau thời điểm bắt đầu trong CSDL' AFTER `inter_val`;
```

## Xỏa bỏ tích hợp web Google+
Tìm trong giao diện các file sau:
1. themes/my_theme/modules/news/detail.tpl
2. themes/my_theme/modules/page/main.tpl
3. themes/mobile_my_theme/modules/news/detail.tpl
để xóa bỏ đoạn: 
```
<div class="g-plusone" data-size="medium"></div>
```

Tìm trong giao diện các file sau:
1. /themes/my_theme/js/main.js
2. /themes/mobile_my_theme/js/main.js
để xóa bỏ đoạn: 
```
0 < $(".g-plusone").length && (window.___gcfg = {
        lang: nv_lang_data
    }, function() {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.async = !0;
        a.src = "//apis.google.com/js/plusone.js";
        var b = document.getElementsByTagName("script")[0];
        b.parentNode.insertBefore(a, b);
    }());
```

Chạy các câu lệnh SQL sau:
```
DROP TABLE nv4_googleplus;
ALTER TABLE `nv4_vi_modules` DROP `gid`;
ALTER TABLE `nv4_vi_news_detail` DROP `gid`;
ALTER TABLE `nv4_vi_page` DROP `gid`;
```
> Chú ý: news, page có thể ảo hóa

## Sửa lỗi tùy biến dữ liệu đối với trường dữ liệu trình soạn thảo

> Lưu ý: Cần sửa vào giao diện, nếu bạn có tùy biến dữ liệu trình soạn thảo mới cần làm, nếu không có thể bỏ qua để việc update được đơn giản.

Nếu giao diện của bạn tồn tại file themes/ten_theme/js/users.js mở lên tìm

```js
function reg_validForm(a) {
```

Thêm xuống dưới

```js
    // Xử lý các trình soạn thảo
    if (typeof CKEDITOR != "undefined") {
        for (var instanceName in CKEDITOR.instances) {
            $('#' + instanceName).val(CKEDITOR.instances[instanceName].getData());
        }
    }
```

## Chức năng kiểm duyệt chỉnh sửa thông tin thành viên

```php
$sql_create_module[] = "INSERT IGNORE INTO " . $db_config['prefix'] . "_" . $module_data . "_config (config, content, edit_time) VALUES ('active_editinfo_censor', '0', " . NV_CURRENTTIME . ")";
```

```sql
CREATE TABLE IF NOT EXISTS nv4_users_edit (
    userid mediumint(8) unsigned NOT NULL,
    lastedit int(11) unsigned NOT NULL DEFAULT '0',
    info_basic text NOT NULL,
    info_custom text NOT NULL,
    PRIMARY KEY (userid)
) ENGINE=MyISAM;
```

> Chú ý: Users có thể ảo hóa

# Ghi chú phát triển NukeViet 4.3.04

Đối với các module có tùy chỉnh Ckeditor phần upload cần chú ý response text phải là json https://ckeditor.com/docs/ckeditor4/latest/guide/dev_file_upload.html#response-file-uploaded-successfully

Viết tool cập nhật site cần chạy nv_rewrite_change để build lại .htaccess do thay đổi site map

# Ghi chú phát triển NukeViet 4.3.02

### Sửa lỗi lỗi url khi hết thời gian đăng nhập load không đúng.
Tìm trong file: themes/my_theme/js/main.js
Tìm: 
```js
window.location.href = location.reload()
```
Thay bằng: 
```js
location.reload();
```

### Cấu hình giao diện cho từng quản trị
```sql
ALTER TABLE `nv4_authors` ADD `admin_theme` VARCHAR(100) NOT NULL DEFAULT '' AFTER `main_module`; 
```

### Cấu hình đối tượng được gửi bản sao email liên hệ

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'contact', 'sendcopymode', '0');
```

Bổ sung luôn cấu hình nội dung thông báo vào CSDL (chạy try catch và không quan tâm tới kết quả)

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'contact', 'bodytext', '');
```

Các giao diện nếu có tùy biến module contact cần sửa như sau: Mở form.tpl tìm

```html
        <div class="form-group">
            <label><input type="checkbox" name="sendcopy" value="1" checked="checked" /><span>{LANG.sendcopy}</span></label>
        </div>
```

Thêm lên trên:

```html
        <!-- BEGIN: sendcopy -->
```

Thêm xuống dưới:

```html
        <!-- END: sendcopy -->
```

Nếu không thêm thì vẫn hoạt động bình thường, chỉ có điều tắt và bật phần gửi bản sao trong quản trị ngoài site vẫn hiển thị

### Lưu lại thời gian xác nhận email của thành viên

```sql
ALTER TABLE `nv4_users` ADD `email_verification_time` INT(11) NOT NULL DEFAULT '-1' COMMENT '-3: Tài khoản sys, -2: Admin kích hoạt, -1 không cần kích hoạt, 0: Chưa xác minh, > 0 thời gian xác minh' AFTER `safekey`;
```

> Chú ý module users có thể ảo hóa

### Chức năng bật debug lỗi

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'define', 'nv_debug', '0');
```

### Chức năng cấu hình IP ngoại trừ kiểm tra Flood

```sql
RENAME TABLE `nv4_banip` TO `nv4_ips`;
ALTER TABLE `nv4_ips` ADD `type` tinyint(4) UNSIGNED NOT NULL DEFAULT '0' AFTER `id`;
ALTER TABLE `nv4_ips` DROP INDEX `ip`, ADD UNIQUE `ip` (`ip`, `type`) USING BTREE;
```

### Chức năng xem trước giao diện

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'preview_theme', '');
```
**Sửa giao diện để xem được số lượt share facebook:**

Sửa file: /themes/my_theme/modules/news/detail.tpl Tìm đến dòng
```html
<div class="fb-like" data-href="{SELFURL}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true">&nbsp;</div>
```

Sửa thành
```html
<div class="fb-like" data-href="{SELFURL}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="false">&nbsp;</div>
<div class="fb-share-button"  data-href="{SELFURL}" data-layout="button_count" data-size="small"></div>					
```

**Sửa menu bootstrap **
file themes/my_theme/modules/menu/global.bootstrap.tpl Tìm đến đoạn
```html
<li {TOP_MENU.current} rol="presentation">
```

Sửa thành
```html
<li {TOP_MENU.current} role="presentation">
```

# Ghi chú phát triển NukeViet 4.3.01

## Phần quản lý ngôn ngữ giao diện

```sql
ALTER TABLE `nv4_language_file` CHANGE `langtype` `langtype` VARCHAR(50) NOT NULL DEFAULT 'lang_module';
ALTER TABLE `nv4_language` ADD `langtype` VARCHAR(50) NOT NULL DEFAULT 'lang_module' AFTER `idfile`;
ALTER TABLE `nv4_language` DROP INDEX `filelang`, ADD UNIQUE `filelang` (`idfile`, `lang_key`, `langtype`) USING BTREE;
```

Chạy cập nhật các trường langtype bảng nv4_language_file sang cho bảng nv4_language

## Cập nhật keywords cho module news và các module ảo của nó.
```mysql
ALTER TABLE `nv4_vi_news_detail` ADD `keywords` VARCHAR(255) NOT NULL DEFAULT '' AFTER `bodyhtml`; 
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'keywords_tag', '1');
```
Nếu site nào quá nhiều bài viết thì cần chạy câu lệnh này trước khi tiến hành nâng cấp.(Trong quá trình nâng cấp sẽ không đăng được bài mới)

**Sửa file**: themes\my_theme\modules\news\detail.tpl

Tìm kiếm {LANG.keywords} thay bằng: {LANG.tags}

## Internet censorship in China
Hiện tại trong nhân của hệ thống tích hợp một số tiện ích của Google, Facebook. Trong khi đó Trung Quốc áp dụng chính sách "Cấm cửa" trên môi trường mạng internet. Tất cả các tiện ích online của Google và một số mạng xã hội khác đều bị chặn, Vì vậy những site sử dụng NukeViet đều bị "đơ" khi xem từ IP của TQ.
Để sử dụng cần kích hoạt plugin china_censorship.php

# Ghi chú phát triển NukeViet 4.3.00

## Cập nhật các block có cấu hình riêng

Lúc trước khi xuất ra HTML, phần cấu hình block thường viết dạng

```html
<tr>
    <td>Phần tiêu đề</td>
    <td>Phần input</td>
</tr>
...
```

Cần sửa lại thành:

```html
<div class="form-group">
    <label class="control-label col-sm-6">Phần tiêu đề:</label>
    <div class="col-sm-18">Phần input</div>
</div>
...
```

## Sửa CSDL cầu hình
```sql
UPDATE `nv4_config` SET `module` = 'site' WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'google_client_id'; 
UPDATE `nv4_config` SET `module` = 'site' WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'google_client_secret';

UPDATE `nv4_config` SET `module` = 'site' WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'facebook_client_id';
UPDATE `nv4_config` SET `module` = 'site' WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'facebook_client_secret';

UPDATE `nv4_config` SET `module` = 'site' WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'config_sso';
    
```

### Hỗ trợ upload file kích thước lớn đến rất lớn

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'upload_chunk_size', '0');
```
### Thêm trường file đính kèm cho news

```sql
ALTER TABLE `nv4_vi_news_detail` ADD `files` TEXT NULL AFTER `sourcetext`;
```

Chạy `nv_save_file_config_global();` để ghi lại file config_global.php

### Cấu hình module trang chủ khi admin đăng nhập
```php
$db->query("ALTER TABLE `nv4_authors` ADD `main_module` VARCHAR(50) NOT NULL DEFAULT 'siteinfo' AFTER `position`")
```

### Chức năng đình chỉ hoạt động chuyên mục module news

Code chạy cập nhật

```php
// Duyệt các ngôn ngữ
foreach ($global_config['allow_sitelangs'] as $lang) {
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'news'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat ADD status smallint(4) NOT NULL DEFAULT '1' AFTER groups_view, ADD INDEX status (status)");
        } catch (PDOException $e) {
            trigger_error($e->getMessage());
        }
        try {
            $db->query("UPDATE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat SET status=1 WHERE inhome=1");
        } catch (PDOException $e) {
            trigger_error($e->getMessage());
        }
        try {
            $db->query("UPDATE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat SET status=2 WHERE inhome=0");
        } catch (PDOException $e) {
            trigger_error($e->getMessage());
        }
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat DROP inhome");
        } catch (PDOException $e) {
            trigger_error($e->getMessage());
        }
    }
}
```

Cập nhật cho các block giao diện: Các block của giao diện nếu lấy dữ liệu từ module news cần tìm các câu lệnh truy vấn vào chuyên mục ví dụ:

```php
            $sql = 'SELECT catid, parentid, title, alias, viewcat, subcatid, numlinks, description, inhome, keywords, groups_view FROM ' . NV_PREFIXLANG . '_' . $mod_data . '_cat ORDER BY sort ASC';
```
Sửa thành

```php
            $sql = 'SELECT catid, parentid, title, alias, viewcat, subcatid, numlinks, description, keywords, groups_view, status FROM ' . NV_PREFIXLANG . '_' . $mod_data . '_cat ORDER BY sort ASC';
```

Nếu sử dụng trường inhome ở bảng cat cần chú ý đổi thành status với inhome=1 => status=1; inhome=0 => status=2

**Nếu giao diện có file /themes/egov/modules/news/theme.php**

Tìm đến dòng:
```php
if ($global_array_cat[$catid_i]['inhome'] == 1)
```
Sửa thành:
```php
if ($global_array_cat[$catid_i]['status'] == 1)
```

### Đơn giản hóa cấu hình SSL cho site
```php
$db->query("DELETE FROM " . $db_config['prefix'] . "_config WHERE `module` = 'global' AND  `config_name` = 'ssl_https_modules'");

$db->query("UPDATE `nv4_config` SET lang = 'sys', `module` = 'site' WHERE `module` = 'global' AND `config_name` = 'ssl_https'"); 

$db->query("INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'verify_peer_ssl', '1')");
$db->query("INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'verify_peer_name_ssl', '1')"); 
```
### Module page: config alias auto lower string
```php
$language_query = $db->query('SELECT lang FROM ' . $db_config['prefix'] . '_setup_language WHERE setup = 1');
while (list ($lang) = $language_query->fetch(3)) {
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'page'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {
            try {
                $db->query("INSERT INTO " . $db_config['prefix'] . "_" . $lang. "_" . $mod_data . "_config VALUES 
('alias_lower', '0')");
            } catch (PDOException $e) {
                trigger_error($e->getMessage());
            }
    }
}
```
### Cho phép đính kèm, trình soạn thảo ở bình luận

Code cập nhật:

```php
if (!is_dir(NV_UPLOADS_REAL_DIR . '/comment')) {
    $mk = nv_mkdir(NV_UPLOADS_REAL_DIR, 'comment');
    if ($mk[0] > 0) {
        try {
            $db->query("INSERT INTO " . NV_UPLOAD_GLOBALTABLE . "_dir (dirname, time) VALUES ('" . NV_UPLOADS_DIR . "/comment', 0)");
        } catch (PDOException $e) {
            trigger_error($e->getMessage());
        }
    }
}

// Duyệt các ngôn ngữ
foreach ($global_config['allow_sitelangs'] as $lang) {
    // Lấy các module có bình luận
    $sql = "SELECT * FROM " . NV_CONFIG_GLOBALTABLE . " WHERE lang='" . $lang . "' AND config_name IN('activecomm', 'emailcomm', 'adminscomm')";
    $result = $db->query($sql);
    $all = $result->fetchAll();
    $array_modules = array();
    foreach ($all as $row) {
        if (!isset($array_modules[$row['module']])) {
            $array_modules[$row['module']] = 1;
        } else {
            $array_modules[$row['module']]++;
        }
    }

    foreach ($array_modules as $module_name => $countConfig) {
        if ($countConfig == 3) {
            // Thêm cấu hình
            try {
                $db->query("INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'allowattachcomm', '0')");
            } catch (PDOException $e) {
                trigger_error($e->getMessage());
            }
            try {
                $db->query("INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'alloweditorcomm', '0')");
            } catch (PDOException $e) {
                trigger_error($e->getMessage());
            }
        }
    }
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'comment'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {
        $subweight = $db->query("SELECT COUNT(*) FROM " . $db_config['prefix'] . "_" . $lang . "_modfuncs WHERE in_module='" . $mod . "'")->fetchColumn();
        $subweight++;
        try {
            $db->query("INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_modfuncs (
                func_name, alias, func_custom_name, func_site_title, in_module, show_func, in_submenu, subweight, setting
            ) VALUES (
                'down', 'down', 'Down', '', '" . $mod . "', 0, 0, " . $subweight . ", ''
            )");
        } catch (PDOException $e) {
            trigger_error($e->getMessage());
        }
    }
}
```

Chạy câu lệnh CSDL:

```sql
ALTER TABLE `nv4_vi_comment` ADD `attach` VARCHAR(255) NOT NULL DEFAULT '' AFTER `content`;
```

Các module khi phát triển nếu dùng chức năng bình luận cần chú ý thêm vào action hai giá trị:

```php
$sql_create_module[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'allowattachcomm', '0')";
$sql_create_module[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $module_name . "', 'alloweditorcomm', '0')";
```

> Giao diện có nhiều thay đổi nên cần đối chiếu với giao diện mặc định để chỉnh sửa

### Sửa giao diện module users

themes\default\modules\users\login_form.tpl

Sửa

```html
<a href="#" onclick="modalShowByObj('#guestReg_{BLOCKID}')">{GLANG.register}</a>
```

Thành

```html
<a href="#" onclick="modalShowByObj('#guestReg_{BLOCKID}', 'recaptchareset')">{GLANG.register}</a>
```

themes\default\js\users.js

Sửa 

```html
$(a).css("z-index", "1000").datepicker('show');
```

Thành

```html
$(a).css("z-index", "9998").datepicker('show');
```

### Sửa lại header khi báo lỗi.
Thay vì viết 
```php
   header('HTTP/1.1 304 Not Modified');
```
Cần sửa lại thành:
```php
   http_response_code(304);
```

### Sửa lỗi Breadcrumbs trên PHP 7
Tìm kiếm đoạn: 
```php
sort($array_mod_title, SORT_NUMERIC);
```
Thay bằng:
```php
krsort($array_mod_title, SORT_NUMERIC);
```

### Thêm tính năng sắp xếp bài viết của news, chạy đoạn code sau để nâng cấp CSDL
```php
// Duyệt tất cả các ngôn ngữ
$language_query = $db->query('SELECT lang FROM ' . $db_config['prefix'] . '_setup_language WHERE setup = 1');
while (list ($lang) = $language_query->fetch(3)) {
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'news'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {

        /* Thêm cấu hình sắp xếp:
         - order_articles = 0: Sắp xếp theo ngày
         - order_articles = 1: Sắp xếp theo số thứ tự
         */
        try {
            $db->query("INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $mod . "', 'order_articles', '1')");
        } catch (PDOException $e) {}

        try {
            $db->query("INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $mod . "', 'frontend_edit_alias', '0')");
        } catch (PDOException $e) {}

        try {
            $db->query("INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', '" . $mod . "', 'frontend_edit_layout', '1')");
        } catch (PDOException $e) {}

        // Thêm trường weight
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_rows ADD `weight` INT NOT NULL DEFAULT '0' AFTER `status`");
        } catch (PDOException $e) {}

        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_detail ADD `layout_func` varchar(100) DEFAULT '' AFTER `imgposition`");
        } catch (PDOException $e) {}

        $cquery = $db->query("SELECT catid FROM " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat");
        while (list ($_catid) = $cquery->fetch(3)) {
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_" . $_catid . " ADD `weight` INT NOT NULL DEFAULT '0' AFTER `status`");
            } catch (PDOException $e) {}
        }

        // Sắp xếp lại thứ tự các bài viết đã có
        $weight = 0;
        $cquery = $db->query("SELECT id, listcatid FROM " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_rows  ORDER BY `publtime` ASC");
        while (list ($_id, $_listcatid) = $cquery->fetch(3)) {
            $weight = $weight + 1;
            $db->query('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_' . $mod_data . '_rows SET weight=' . $weight . ' WHERE id=' . $_id);
            $_array_cat = explode(',', $_listcatid);
            foreach ($_array_cat as $_catid) {
                if ($_catid > 0) {
                    $db->query('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_' . $mod_data . '_' . $_catid . ' SET weight=' . $weight . ' WHERE id=' . $_id);
                }
            }
        }

    }
}
```


## Sửa code trong các module dùng class Encryption
Với phiên bản NukeViet 4.3 sắp tới sẽ bỏ hai phương thức của class nukeviet\Encryption:
aes_encrypt, aes_decrypt Nên nếu bạn còn dùng hãy chuyển nó sang encrypt, decrypt
    