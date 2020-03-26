## Phát triển 4.4.00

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

Sửa themes/ten-theme/modules/news/search.tpl

Tìm

```html
			<h3><a href="{LINK}" title="{TITLEROW}" {TARGET_BLANK}>{TITLEROW}</a></h3>
```

Thay thành

```html
			<h3><a href="{LINK}" title="{TITLE}" {TARGET_BLANK}>{TITLEROW}</a></h3>
```

### Module comment ###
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

### Ghi chú vào change log cho bản 4.4

- Module users: Fix block login, block user button

### Module page
Thêm cấu hình số ký tự tiêu đề, giới thiệu, hiển thị ảnh cho global.page.php

Việc sửa này không bắt buộc, nếu không sửa thì các cấu hình của block chỉ không hiển thị hình ảnh minh họa:

Cách sửa file: themes/my_theme/modules/page/block.about.tpl
Tìm đến đoạn:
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
+</h3>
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
```
DirRemove(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\samples", 1)
FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\CHANGES.md")
FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\skins\moono\readme.md")
FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\config.js")

$hSearch = FileFindFirstFile(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\codesnippet\lib\highlight\styles\*.css")
While 1
  $sFileName = FileFindNextFile($hSearch)
  ; If there is no more file matching the search.
  If @error Then ExitLoop
   if $sFileName<> "github.css" then
	 FileDelete ( @ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\codesnippet\lib\highlight\styles\"&$sFileName)
   EndIf
WEnd

FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\codesnippet\lib\highlight\styles\*.png")
FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\codesnippet\lib\highlight\styles\*.jpg")
FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\codesnippet\lib\highlight\*.md")
FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\codesnippet\lib\highlight\LICENSE")

$hSearch = FileFindFirstFile(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\specialchar\dialogs\lang\*.js")
While 1
  $sFileName = FileFindNextFile($hSearch)
  ; If there is no more file matching the search.
  If @error Then ExitLoop
   if $sFileName<> "vi.js" AND $sFileName<> "fr.js" AND $sFileName<> "en.js"  then
	 FileDelete ( @ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\specialchar\dialogs\lang\"&$sFileName)
   EndIf
WEnd

FileDelete(@ScriptDir&"\ckeditor_4.11.3_0b0b841353db\ckeditor\plugins\specialchar\dialogs\lang\*.txt")
``