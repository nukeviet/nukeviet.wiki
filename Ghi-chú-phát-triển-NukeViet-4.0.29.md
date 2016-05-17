### Cập nhật quyền xem danh sách tài khoản
Kiểm tra viết lại `$global_config['whoviewuser']`:
```
0 => 6
1 => 4
2 => 2 (string)
```

### Viết lại file config_global
Do có thay đổi cấu trúc dữ liệu, nhất thiết tool update cần phải chạy `nv_save_file_config_global()`

### Cập nhật giao diện
Mở themes/ten-theme/theme.php tìm

```php
// Change theme types
$mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : $module_info['mobile'];
```

Nếu có thay bằng

```php
// Change theme types
$mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : (($module_info['mobile'] != ':pcmod' and $module_info['mobile'] != ':pcsite') ? $module_info['mobile'] : '');
```

Đếm số lượt truy cập trình duyệt coccoc

```php
$db->query("INSERT INTO " . $db_config['prefix'] . "_counter VALUES ('browser', 'coccoc', 0, 0, 0)");
```

Đổi tên lại layout cho giao diện (body-> main). ví dụ left-body-right -> left-main-right
(Chỉ đổi tên lại cho giao diện mặc định, các giao diện khác không nhất thiết phải đổi lại)

## Cập nhật CSDL module tin tức:

1. Backup toàn bộ CSDL của module

1. Đổi tên bảng nv4_lang_moddata_bodyhtml_1 thành nv4_lang_moddata_detail

1. copy dữ liệu từ tất cả các bảng nv4_lang_moddata_bodyhtml_n vào bảng nv4_lang_moddata_detail sau đó xóa các bảng nv4_lang_moddata_bodyhtml_n

1. Xóa bảng nv4_lang_moddata_bodytext

Sửa file /themes/mobile_default/modules/news/detail.tpl
Tìm đến dòng
```html
{DETAIL.bodytext}
```
Thay bằng
```html
{DETAIL.bodyhtml}
```

### Cập nhật giao diện module users
Nếu giao diện của bạn có themes/ten-theme/modules/users/register_form.tpl mở register_form.tpl tìm

```html
        <div>
            <div>
                <div class="form-group text-center check-box required" data-mess="">
                    <input type="checkbox" name="agreecheck" value="1" class="fix-box" onclick="validErrorHidden(this,3);"/>{LANG.accept2} <a onclick="usageTermsShow('{LANG.usage_terms}');" href="javascript:void(0);"><span class="btn btn-default btn-xs">{LANG.usage_terms}</span></a>
                </div>
            </div>
        </div>
```

Thêm lên trên 

```html
    	<!-- BEGIN: agreecheck -->
```

Thêm xuống dưới

```html
        <!-- END: agreecheck -->
```

Mở themes/default/modules/users/info.tpl nếu có 

Tìm

```html
<li class="{AVATAR_ACTIVE}"><a data-toggle="tab" href="#edit_avatar" data-location="{EDITINFO_FORM}/avatar">{LANG.edit_avatar}</a></li>
```

Thêm ra trước

```html
<!-- BEGIN: edit_avatar -->
```

Thêm vào sau

```html
<!-- END: edit_avatar -->
```

Tìm 

```html
        <li class="{PASSWORD_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/password" href="#edit_password">{LANG.edit_password}</a></li>
        <li class="{QUESTION_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/question" href="#edit_question">{LANG.edit_question}</a></li>
```

Sửa thành

```html
        <!-- BEGIN: edit_password --><li class="{PASSWORD_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/password" href="#edit_password">{LANG.edit_password}</a></li><!-- END: edit_password -->
        <!-- BEGIN: edit_question --><li class="{QUESTION_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/question" href="#edit_question">{LANG.edit_question}</a></li><!-- END: edit_question -->
```

Tìm

```html
        <li class="{SAFEMODE_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/safemode" href="#edit_safemode">{LANG.safe_mode}</a></li>
```

Sửa thành

```html
        <!-- BEGIN: edit_safemode --><li class="{SAFEMODE_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/safemode" href="#edit_safemode">{LANG.safe_mode}</a></li><!-- END: edit_safemode -->
```

Nếu có file themes/default/modules/users/groups.tpl cần kiểm tra thay thế lại do có rất nhiều thay đổi

