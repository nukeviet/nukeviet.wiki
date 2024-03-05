## Phiên bản 4.4.08

### Thêm quản lý tiêu đề Permissions-Policy
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_pp', 'accelerometer=(self), autoplay=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), camera=(self), display-capture=(self), encrypted-media=(self), fullscreen=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), gamepad=(self), geolocation=(self), gyroscope=(self), hid=(self), identity-credentials-get=(self), idle-detection=(self), local-fonts=(self), magnetometer=(self), microphone=(self), midi=(self), otp-credentials=(self), payment=(self), picture-in-picture=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), publickey-credentials-get=(self), screen-wake-lock=(self), serial=(self), storage-access=(self), usb=(self), web-share=(self), window-management=(self), xr-spatial-tracking=(self)');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_pp_act', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_fp', 'accelerometer \'self\'; autoplay \'self\' https://youtube.com https://www.youtube.com; camera \'self\'; display-capture \'self\'; encrypted-media \'self\'; fullscreen \'self\' https://youtube.com https://www.youtube.com; gamepad \'self\'; geolocation \'self\'; gyroscope \'self\'; hid \'self\'; identity-credentials-get \'self\'; idle-detection \'self\'; local-fonts \'self\'; magnetometer \'self\'; microphone \'self\'; midi \'self\'; otp-credentials \'self\'; payment \'self\'; picture-in-picture \'self\' https://youtube.com https://www.youtube.com; publickey-credentials-get \'self\'; screen-wake-lock \'self\'; serial \'self\'; storage-access \'self\'; usb \'self\'; web-share \'self\'; window-management \'self\'; xr-spatial-tracking \'self\'');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_fp_act', '1');
```

### Thêm iframe live.com

Vào cấu hình CSP mục `frame-src` thêm  `*.live.com` vào; vào cấu hình => Thiết lập an ninh thêm vào  **Tên miền tin cậy** dòng view.officeapps.live.com    
Hoặc chạy tool sau nếu muốn xử lý hàng loạt.

```php
<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2021 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';

$domain = 'view.officeapps.live.com';
$sql = "SELECT config_value FROM " . NV_CONFIG_GLOBALTABLE . " WHERE module='global' AND lang='sys' AND config_name='domains_whitelist'";
$domains_whitelist = $db->query($sql)->fetchColumn();
$domains_whitelist = json_decode($domains_whitelist, true);
if (!is_array($domains_whitelist)) {
    $domains_whitelist = [];
}
if (!in_array($domain, $domains_whitelist)) {
    $domains_whitelist[] = $domain;
}
$domains_whitelist = json_encode($domains_whitelist);
$sql = "UPDATE " . NV_CONFIG_GLOBALTABLE . " SET config_value=" . $db->quote($domains_whitelist) . " WHERE module='global' AND lang='sys' AND config_name='domains_whitelist'";
$db->query($sql);

$sql = "SELECT config_value FROM " . NV_CONFIG_GLOBALTABLE . " WHERE module='site' AND lang='sys' AND config_name='nv_csp'";
$nv_csp = $db->query($sql)->fetchColumn();
if (!empty($nv_csp)) {
    $nv_csp = nv_unhtmlspecialchars($nv_csp);

    $matches = [];
    preg_match_all("/([a-zA-Z0-9\-]+)[\s]+([^\;]+)/i", $nv_csp, $matches);
    $directives = [];
    foreach ($matches[1] as $key => $name) {
        $directives[$name] = trim($matches[2][$key]);
    }

    $frame_src = empty($directives['frame-src']) ? "'self' *.google.com *.youtube.com *.facebook.com *.facebook.net *.twitter.com *.zalo.me" : $directives['frame-src'];
    if (strpos($frame_src, '*.live.com') === false) {
        $frame_src .= ' *.live.com';
    }
    $directives['frame-src'] = $frame_src;

    $nv_csp = '';
    foreach ($directives as $key => $directive) {
        $directive = trim(strip_tags($directive));
        if (!empty($directive)) {
            $directive = str_replace(["\r\n", "\r", "\n"], ' ', $directive);
            $nv_csp .= $key . ' ' . preg_replace('/[ ]+/', ' ', str_replace(["'", '"', '<', '>'], ['&#039;', '&quot;', '&lt;', '&gt;'], $directive)) . ';';
        }
    }

    $sql = "UPDATE " . NV_CONFIG_GLOBALTABLE . " SET config_value=" . $db->quote($nv_csp) . " WHERE module='site' AND lang='sys' AND config_name='nv_csp'";
    $db->query($sql);
}

echo "Thực hiện xong, đăng nhập quản trị vào dọn dẹp hệ thống để có hiệu lực";

```

**Sửa giao diện (tùy chọn, không bắt buộc)**

Mở themes/theme-cua-ban/css/style.css tìm

```css
.fix-box {
    position: inherit !important;
    margin-left: 0 !important;
}
```

Thêm xuống dưới:

```css

.nv-docviewer {
    margin-bottom: 8px;
}
```

## Phiên bản 4.4.07

### Thêm chức năng quản lý chia sẻ cookie

```php
$sql_create_table[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'cookie_share', '0')";
```

## Phiên bản 4.4.06

### 12/08/2022 thêm chức năng đọc báo cho module news.

Các câu lệnh SQL
```sql
ALTER TABLE `nv4_vi_news_detail` ADD voicedata text NULL DEFAULT NULL COMMENT 'Data giọng đọc json' AFTER `bodyhtml`;
CREATE TABLE nv4_vi_news_voices (
  id smallint(4) unsigned NOT NULL AUTO_INCREMENT,
  voice_key varchar(50) NOT NULL DEFAULT '' COMMENT 'Khóa dùng trong Api sau này',
  title varchar(250) NOT NULL DEFAULT '',
  description text NOT NULL,
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  weight smallint(4) unsigned NOT NULL DEFAULT '0',
  status tinyint(4) NOT NULL DEFAULT '1' COMMENT '0: Dừng, 1: Hoạt động',
  PRIMARY KEY (id),
  KEY weight (weight),
  KEY status (status),
  UNIQUE KEY title (title)
) ENGINE=MyISAM;
```

Hướng dẫn sửa giao diện [tại đây](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-giao-di%E1%BB%87n-t%C6%B0%C6%A1ng-th%C3%ADch-t%E1%BB%AB-NukeViet-4.4.05-l%C3%AAn-NukeViet-4.4.06#c%E1%BA%ADp-nh%E1%BA%ADt-giao-di%E1%BB%87n-module-news)

## Phiên bản 4.4.05

### 02/06/2022 sửa lại đường dẫn đến thư viện chart JS

Tìm trong code của bạn chỗ nào có Chart.bundle.min.js thì sửa thành chart.min.js

### 02/06/2022 mở rộng trường lưu kích thước file upload

```sql
ALTER TABLE `nv4_upload_file` CHANGE `filesize` `filesize` DOUBLE NOT NULL DEFAULT '0';
```

### 02/06/2022 mở rộng trường admins bảng module

```sql
ALTER TABLE `nv4_vi_modules` CHANGE `admins` `admins` VARCHAR(4000) NOT NULL DEFAULT '';
```

### [Thêm thiết lập an ninh: Lọc các mã HTML nguy hiểm - 29/05/2022](https://github.com/nukeviet/nukeviet/commit/e1505efe2784329a58ce80481ea20d7cc50e60c3)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'XSSsanitize', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'admin_XSSsanitize', '1');
```

### [Fix Lỗi không thể tạo tài khoản tường lửa - 15/12/2021](https://github.com/nukeviet/nukeviet/commit/d1737bce7010baf797903ae40b4ab406e0f1b9f4)
```sql
ALTER TABLE `nv4_authors_config`
	CHANGE COLUMN `mask` `mask` TINYINT(4) NOT NULL DEFAULT '0' AFTER `keyname`;
```

### Phương thức xác thực API

```sql
ALTER TABLE `nv4_authors_api_credential` ADD `auth_method` ENUM('none','password_verify') NOT NULL DEFAULT 'password_verify' COMMENT 'Phương thức xác thực' AFTER `credential_ips`;
```

## Phiên bản 4.4.04

### Thay thư viện endroid/qrcode bằng tecnickcom/tc-lib-barcode
```sql
UPDATE `nv4_vi_blocks_groups` SET `config`='' WHERE `file_name`='global.QR_code.php';
```

* Xóa file themes/tên_theme/blocks/global.QR_code.ini
* Sửa file themes/tên_theme/blocks/global.QR_code.php:

Xóa 2 function: nv_block_qr_code_config và nv_block_qr_code_config_submit.

Tìm đến:
```php
$block_config['selfurl'] = NV_MAIN_DOMAIN . nv_url_rewrite($current_page_url, true);
```
Thay bằng:
```php
str_starts_with($current_page_url, NV_MY_DOMAIN) && $current_page_url = substr($current_page_url, strlen(NV_MY_DOMAIN));
$block_config['selfurl'] = NV_MY_DOMAIN . nv_url_rewrite($current_page_url, true);
```
* Sửa file themes/tên_theme/blocks/global.QR_code.tpl:

Tìm và xóa:
```html
 data-level="{QRCODE.level}" data-ppp="{QRCODE.pixel_per_point}" data-of="{QRCODE.outer_frame}"
```
* Sửa file themes/tên_theme/config.ini:

Tìm và xóa:
```
<config>a:3:{s:5:"level";s:1:"M";s:15:"pixel_per_point";i:4;s:11:"outer_frame";i:1;}</config>
```
* Sửa file themes/tên_theme/js/main.js
Tìm và xóa (trong function qrcodeLoad):
```js
 + "&l=" + $(a).data("level") + "&ppp=" + $(a).data("ppp") + "&of=" + $(a).data("of")
```

### Viết lại mã JS của module Statistics khi nâng cấp Chart.js lên v3.x

Sửa file themes/tên_theme/modules/statistics/main.tpl
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L17-L74) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L17-L70)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L91-L123) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L87-L108)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L140-L197) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L125-L178)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L214-L271) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L195-L247)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea8640578c281a3ac7fae4c997a0065de3098d7/themes/default/modules/statistics/main.tpl#L288-L345) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/a24b85fe7878015aa5bb61591e7bf818f543aa57/themes/default/modules/statistics/main.tpl#L264-L317)

### Chỉnh sửa giao diện news

https://github.com/nukeviet/nukeviet/pull/3027/files

### Thêm cấu hình login oauth

```sql
INSERT IGNORE INTO `nv4_users_config` (`config`, `content`, `edit_time`) VALUES ('auto_assign_oauthuser', '0', '0');
```

> Users có thể ảo hóa

## Phát triển 4.4.01

### Thêm một số cấu hình an ninh

```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'domains_restrict', '1');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'domains_whitelist', '["youtube.com","www.youtube.com","google.com","www.google.com","drive.google.com"]');

INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'crosssite_restrict', '1');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'crosssite_valid_domains', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'crosssite_valid_ips', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'crossadmin_restrict', '1');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'crossadmin_valid_domains', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'crossadmin_valid_ips', '');

UPDATE `nv4_config` SET config_value=(SELECT `config_value` FROM nv4_config WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'cors_restrict_domains') WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'crosssite_restrict';
UPDATE `nv4_config` SET config_value=(SELECT `config_value` FROM nv4_config WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'cors_restrict_domains') WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'crossadmin_restrict';

UPDATE `nv4_config` SET config_value=(SELECT `config_value` FROM nv4_config WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'cors_valid_domains') WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'crosssite_valid_domains';
UPDATE `nv4_config` SET config_value=(SELECT `config_value` FROM nv4_config WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'cors_valid_domains') WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'crossadmin_valid_domains';

DELETE FROM `nv4_config` WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'cors_restrict_domains';
DELETE FROM `nv4_config` WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'cors_valid_domains';
```

### Query sửa lỗi khi cập nhật lên 4.4.00

```sql
UPDATE nv4_config SET config_value='mail' WHERE config_name='mailer_mode' AND lang='sys' AND module='site' AND config_value='';
```

### Cập nhật users

```sql
ALTER TABLE `nv4_users_reg` ADD `idsite` mediumint(8) unsigned NOT NULL DEFAULT '0' AFTER `openid_info`, ADD INDEX (`idsite`);
```

### Chức năng cấu hình quyền xem danh sách tài khoản trong quản trị

- Cần viết tool cập nhật lại `access_admin` trong bảng `nv4_users_config` để thêm cái `access_viewlist` bằng 1 nếu không thì không xem được danh sách thành viên

```php
foreach ($array_sitelang as $lang) {
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file='users'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) {
        $sql = "SELECT content FROM " . $db_config['prefix'] . "_" . $mod_data . "_config WHERE config='access_admin'";
        $access_admin = $db->query($sql)->fetchColumn();
        if (!empty($access_admin)) {
            $access_admin = (array) unserialize($access_admin);
            if (!isset($access_admin['access_viewlist'])) {
                $access_admin['access_viewlist'] = [
                    1 => 1,
                    2 => 1,
                    3 => 1
                ];
                $access_admin = serialize($access_admin);

                $sql = "UPDATE " . $db_config['prefix'] . "_" . $mod_data . "_config SET content=" . $db->quote($access_admin) . " WHERE config='access_admin'";
                $db->query($sql);
            }
        }
    }
}
```

Lưu ý module users có thể ảo hóa

## Phát triển 4.4.00

### Thêm cấu hình tài khoản

```php
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'site', 'max_user_admin', 0)";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'site', 'max_user_number', 0)";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'users_special', '0')";
```

### Thay đổi khác:

- Viết tool cập nhật xóa các file config_ini.xxx trong thư mục data/config để hệ thống ghi lại lúc cần thiết

### Gỡ bỏ hỗ trợ quảng cáo Flash trong banner

- Viết tool cập nhật hết các khối quảng cáo trong bảng `nv4_banners_plans` trường `uploadtype`, bỏ đi giá trị `flash`

### Cấu hình gửi mail

```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'sender_name', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'sender_email', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'reply_name', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'reply_email', '');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'force_sender', '0');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'force_reply', '0');
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'notify_email_error', '0');
```

### Upload file vượt quá cấu hình của PHP

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'nv_overflow_size', '0');
```

### Mở giới hạn trường dữ liệu cho IPv6

```sql
ALTER TABLE `nv4_vi_comment` CHANGE `post_ip` `post_ip` VARCHAR(39) NOT NULL DEFAULT '';
ALTER TABLE `nv4_vi_contact_send` CHANGE `sender_ip` `sender_ip` VARCHAR(39) NOT NULL DEFAULT '';

ALTER TABLE `nv4_ips` CHANGE `ip` `ip` VARCHAR(39) NOT NULL DEFAULT '';
ALTER TABLE `nv4_ips` CHANGE `mask` `mask` TINYINT(4) UNSIGNED NOT NULL DEFAULT '0';

ALTER TABLE `nv4_authors_config` CHANGE `keyname` `keyname` VARCHAR(39) NOT NULL DEFAULT '';
ALTER TABLE `nv4_authors_config` CHANGE `mask` `mask` TINYINT(4) UNSIGNED NOT NULL DEFAULT '0';
```

### Module news ###

Mở themes/ten-theme/modules/news/search.tpl nếu có, tìm

```html
			<h3><a href="{LINK}" title="{TITLEROW}" {TARGET_BLANK}>{TITLEROW}</a></h3>
```

Thay thành

```html
			<h3><a href="{LINK}" title="{TITLE}" {TARGET_BLANK}>{TITLEROW}</a></h3>
```

### Ghi chú vào change log cho bản 4.4

- Module users: Fix block login, block user button

### Module page
Thêm cấu hình số ký tự tiêu đề, giới thiệu, hiển thị ảnh cho global.page.php

Việc sửa này không bắt buộc, nếu không sửa thì các cấu hình của block chỉ không hiển thị hình ảnh minh họa:

Mở file themes/ten-theme/modules/page/block.about.tpl (nếu có) tìm đến đoạn:

```html
<h3 class="margin-bottom"><a title="{TITLE}" href="{LINK}">{TITLE}</a></h3>
```

Sửa lại thành:
```html
<!-- BEGIN: image -->
<div class="image pull-left">
    <a href="{LINK}" title="{TITLE}"> <img src="{IMAGE}" alt="{TITLE}" class="img-responsive" /></a>
</div>
<!-- END: image -->
<h3 class="margin-bottom">
    <a title="{TITLE}" href="{LINK}">{TITLE}</a>
</h3>
```

## Module users:

### Sửa lỗi giao diện block global.login.php và global.user_button.php

Mở themes/ten-theme/modules/users/block.login.tpl và themes/ten-theme/modules/users/block.user_button.tpl tìm những đoạn

```html
{NV_BASE_SITEURL}themes/{BLOCK_THEME}/js/users.js
```

Hoặc:

```html
{NV_BASE_SITEURL}themes/default/js/users.js
```

Thay lại thành

```html
{NV_BASE_SITEURL}themes/{BLOCK_JS}/js/users.js
```

## Giao diện chính

### Xóa google fonts khi thay đổi thiết lập giao diện

Mở themes/ten-themes/config.php tìm

```php
    $nv_Cache->delMod('settings');
```

Thêm xuống dưới

```php
    $gfonts = new NukeViet\Client\Gfonts();
    $gfonts->destroyAll();
```

### Cập nhật Ckeditor ###
- Truy cập https://ckeditor.com/cke4/builder
- Chọn nút Upload build-config.js từ file /assets/editors/ckeditor/build-config.js
- Kéo xuống cuối chọn nút Download CKEditor 4.x.y (Dùng tùy chọn Optimized để file có dung lượng ít nhất)
- Xóa vợi các file không cần thiết trước khi copy đè vào thư mục /assets/editors, sử dụng https://www.autoitscript.com/site/autoit/downloads/

```au3
DirRemove(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\samples", 1)
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\CHANGES.md")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\SECURITY.md")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\skins\moono\readme.md")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\config.js")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\bender-runner.config.json")

$hSearch = FileFindFirstFile(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\codesnippet\lib\highlight\styles\*.css")
While 1
  $sFileName = FileFindNextFile($hSearch)
  ; If there is no more file matching the search.
  If @error Then ExitLoop
   if $sFileName<> "github.css" then
	 FileDelete ( @ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\codesnippet\lib\highlight\styles\"&$sFileName)
   EndIf
WEnd

FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\codesnippet\lib\highlight\styles\*.png")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\codesnippet\lib\highlight\styles\*.jpg")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\codesnippet\lib\highlight\*.md")
FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\codesnippet\lib\highlight\LICENSE")

$hSearch = FileFindFirstFile(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\specialchar\dialogs\lang\*.js")
While 1
  $sFileName = FileFindNextFile($hSearch)
  ; If there is no more file matching the search.
  If @error Then ExitLoop
   if $sFileName<> "vi.js" AND $sFileName<> "fr.js" AND $sFileName<> "en.js"  then
	 FileDelete ( @ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\specialchar\dialogs\lang\"&$sFileName)
   EndIf
WEnd

FileDelete(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\specialchar\dialogs\lang\*.txt")

DirRemove(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\eqneditor\_notes", 1)
DirRemove(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\eqneditor\dialogs\_notes", 1)
DirRemove(@ScriptDir&"\ckeditor_4.20.1_e4b1b4e83faa\ckeditor\plugins\eqneditor\dialogs\lang\_notes", 1)
```