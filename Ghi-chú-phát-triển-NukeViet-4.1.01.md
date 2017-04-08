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
ALTER TABLE `nv4_banners_plans` CHANGE `description` `description` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL; 
ALTER TABLE `nv4_banners_plans` ADD `require_image` TINYINT NOT NULL DEFAULT '1' AFTER `act`;
```

### Lỗi không đủ ký tự cho trường PASS

```sql
ALTER TABLE  `nv4_banners_clients` CHANGE  `pass`  `pass` VARCHAR( 200 ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL ;
```

### Thêm trình soạn thảo HTML vào QC

```sql
ALTER TABLE `nv4_banners_rows` ADD `bannerhtml` MEDIUMTEXT NOT NULL AFTER `target`;
```

# Tích hợp reCAPTCHA

```php
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'recaptcha_sitekey', '')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'recaptcha_secretkey', '')";
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'recaptcha_type', 'image')";
```

Hướng dẫn thiết lập: http://wiki.nukeviet.vn/thi%E1%BA%BFt_l%E1%BA%ADp_an_ninh

Hướng dẫn lập trình: http://wiki.nukeviet.vn/programming4:thematic (sẽ cập nhật liên tục)

## Hướng dẫn sửa các module hiện tại

### Thêm tùy chọn xuất ra recaptcha:

Tại các chỗ xuất ra captcha trước đó thêm lệnh kiểm tra biến `$global_config['captcha_type']` nếu bằng 2 thì xuất thêm ra reCAPTCHA. Ví dụ

Trước khi có reCAPTCHA

```php
if ($global_config['gfx_chk'] > 0) {
    $xtpl->assign('GFX_NUM', NV_GFX_NUM);
    $xtpl->assign('CAPTCHA_REFRESH', $lang_global['captcharefresh']);
    $xtpl->assign('CAPTCHA_REFR_SRC', NV_BASE_SITEURL . NV_ASSETS_DIR . '/images/refresh.png');
    $xtpl->assign('N_CAPTCHA', $lang_global['securitycode']);
    $xtpl->assign('GFX_WIDTH', NV_GFX_WIDTH);
    $xtpl->assign('GFX_HEIGHT', NV_GFX_HEIGHT);
    $xtpl->parse('main.content.captcha');
}
```

Khi có reCAPTCHA

```php
if ($global_config['gfx_chk'] > 0) {
    if ($global_config['captcha_type'] == 2) {
        $xtpl->assign('RECAPTCHA_ELEMENT', 'recaptcha' . nv_genpass(8));
        $xtpl->assign('N_CAPTCHA', $lang_global['securitycode1']);
        $xtpl->parse('main.content.recaptcha');
    } else {
        $xtpl->assign('GFX_NUM', NV_GFX_NUM);
        $xtpl->assign('CAPTCHA_REFRESH', $lang_global['captcharefresh']);
        $xtpl->assign('CAPTCHA_REFR_SRC', NV_BASE_SITEURL . NV_ASSETS_DIR . '/images/refresh.png');
        $xtpl->assign('N_CAPTCHA', $lang_global['securitycode']);
        $xtpl->assign('GFX_WIDTH', NV_GFX_WIDTH);
        $xtpl->assign('GFX_HEIGHT', NV_GFX_HEIGHT);
        $xtpl->parse('main.content.captcha');
    }
}
```

Trong file TPL của module thêm reCAPTCHA

```html
<!-- BEGIN: recaptcha -->
<div class="form-group">
    <label class="col-sm-4 control-label">{N_CAPTCHA} <span class="txtrequired">(*)</span></label>
    <div class="col-sm-20">
        <div class="nv-recaptcha-default"><div id="{RECAPTCHA_ELEMENT}"></div></div>
        <script type="text/javascript">
        nv_recaptcha_elements.push({
            id: "{RECAPTCHA_ELEMENT}",
            btn: $('[type="submit"]', $('#{RECAPTCHA_ELEMENT}').parent().parent().parent().parent())
        })
        </script>
    </div>
</div>
<!-- END: recaptcha -->
```

Xem thêm về cách xuất captcha http://wiki.nukeviet.vn/programming4:thematic:captchathemedefault

### Get mã trả về

Đối với reCAPTCHA, mã trả về sẽ nằm ở khóa `g-recaptcha-response` do đó cần thay đổi ví dụ như sau

```php
if ($global_config['captcha_type'] == 2) {
    $fcode = $nv_Request->get_title('g-recaptcha-response', 'post', '');
} else {
    $fcode = $nv_Request->get_title('fcode', 'post', '');
}
```
 
## thêm trường hitstotal và hot_post vào cơ sở dữ liệu của module page
```
ALTER TABLE `nv4_vi_page`  ADD `hitstotal` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT '0'  AFTER `status`;
ALTER TABLE `nv4_vi_page`  ADD `hot_post` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0'  AFTER `hitstotal`;
```
(Cần lập trình cho tất cả các module ảo)

# Cho phép mỗi module ảo dùng 1 giao diện module riêng (Cùng theme)
Sửa CSDL
```
ALTER TABLE `nv4_vi_modules` ADD `module_theme` VARCHAR(50) NOT NULL DEFAULT '' AFTER `module_upload`;
UPDATE `nv4_vi_modules` SET `module_theme`=`module_file`
```
Tìm trong code của module
themes/' . $module_info['template'] . '/modules/' . $module_file

Thay thế bằng
themes/' . $module_info['template'] . '/modules/' . $module_info['module_theme']


Tìm trong code của module
themes/' . $module_info['template'] . '/images/' . $module_file

Thay thế bằng
themes/' . $module_info['template'] . '/images/' . $module_info['module_theme']

## Thêm cấu hình số điện thoại, googleMapsAPI
```
 +$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'site', 'site_phone', '')"; 

 +$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'site', 'googleMapsAPI', '')"; 
```
Sau đó cần vào cấu hình site để thiết lập mã googleMapsAPI,
Sửa lại block themes/my_theme/blocks/global.company_info.php  theo theme mặc định

## Mở thiết lập google+ đối với điều hành chung

```sql
UPDATE `nv4_authors_module` SET `act_2` = '1' WHERE `module` = 'seotools';
```

## Thay đổi luật rewrite

```php
$sql_create_table[] = "INSERT INTO " . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('sys', 'global', 'rewrite_enable', '1')";
```

### Tối ưu rewrite cho các module:

Chức năng rewrite các module từ trước giờ có thể không cần sửa gì vẫn hoạt động tốt, tuy nhiên để tối ưu nhất các nhà phát triển module cần chú ý tại các form có menthod = GET cần chú ý thay đổi giá trị action.

Ví dụ luật rewrite cũ ta dùng form với cấu trúc như sau:

```html
<form action="{DATA.action}" name="form_search" method="get" id="form_search" role="form">
    <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}"/>
    <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}"/>
</form>
```

Khi đó khi submit form thì URL có dạng

```
index.php?language=vi&nv=seek&q=.....
```

Trong file xử lý ta thường dùng hàm `nv_url_rewrite` để rewrite URL trên lại sau đó kiểm tra với giá trị `$_SERVER['REQUEST_URI']` nếu sai khác sẽ tiến hành redirect về giá trị đã rewrite. Để tối ưu hơn ta cần thay đổi lại form tìm kiếm như sau:

```html
<form action="{DATA.action}" name="form_search" method="get" id="form_search" role="form">
    <!-- BEGIN: no_rewrite -->
	<input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}"/>
	<input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}"/>
    <!-- END: no_rewrite -->
</form>
```

Theo đó giá trị `{DATA.action}` không phải là `{NV_BASE_SITEURL}index.php` mà cần thay đổi lại theo

```php
if (!$global_config['rewrite_enable']) {
    $data['action'] = NV_BASE_SITEURL . 'index.php';
} else {
    $data['action'] = nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=seek', true);
}
```

Và đoạn 

```html
    <!-- BEGIN: no_rewrite -->
	<input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}"/>
	<input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}"/>
    <!-- END: no_rewrite -->
```

Chỉ xuất ra nếu tắt rewrite

```php
if (!$global_config['rewrite_enable']) {
    $xtpl->parse('main.no_rewrite');
}
```

## Thêm trường cho bảng module và các function của module:

```sql
ALTER TABLE `nv4_vi_modules` CHANGE `admin_title` `admin_title` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '';
ALTER TABLE `nv4_vi_modules` ADD `site_title` VARCHAR(255) NOT NULL DEFAULT '' AFTER `custom_title`;

ALTER TABLE `nv4_vi_modfuncs` ADD `func_site_title` VARCHAR(255) NOT NULL DEFAULT '' AFTER `func_custom_name`;
```

> Chú ý cập nhật cho tất cả các ngôn ngữ

### Cập nhật các module

> Các module có thể không cần cập nhật, tuy nhiên nếu muốn tùy biến hãy lưu ý:

Thay giá trị

```php
$page_title = $module_info['custom_title'];
```

Thành

```php
$page_title = $module_info['site_title'];
```

Và 

```php
$page_title = $module_info['funcs'][$op]['func_custom_title'];
```

Thành

```php
$page_title = $module_info['funcs'][$op]['func_site_title'];
```

Tại những vị trí thích hợp.

## Thay đổi cấu hình cho module users
```
 UPDATE `nv4_config` SET  `module`='site' WHERE lang = 'sys' AND `module`='global' AND `config_name` IN ('nv_upass_type', 'nv_unick_type', 'allowmailchange', 'allowuserpublic', 'allowquestion', 'allowloginchange', 'allowuserlogin', 'allowuserloginmulti', 'allowuserreg', 'is_user_forum', 'openid_servers', 'openid_processing', 'user_check_pass_time', 'auto_login_after_reg', 'whoviewuser')
 UPDATE `nv4_config` SET  `module`='site' WHERE lang = 'sys' AND `module`='define' AND `config_name` IN ('dir_forum','nv_unickmin','nv_unickmax','nv_upassmin','nv_upassmax')
```

### Cập nhật cho các module:

Cần kiểm tra thay thế

```php
DIR_FORUM => $global_config['dir_forum']
NV_UNICKMAX => $global_config['nv_unickmax']
NV_UNICKMIN => $global_config['nv_unickmin']
NV_UPASSMAX => $global_config['nv_upassmax']
NV_UPASSMIN => $global_config['nv_upassmin']
```

 ```
## Thay đổi Mã hóa
Do thư viện mcrypt đã được đề nghị không sử dụng trên PHP 7.1 Nên các hàm mã hóa trên NukeViet 4.1 sẽ phải viết lại. Thay vì lúc trước viết 
$crypt->aes_encrypt, bản mới cần viết thành $crypt->encrypt

$crypt->aes_decrypt, bản mới cần viết thành $crypt->decrypt

và các mật khẩu này phải set lại hoặc viết tool chuyển đổi