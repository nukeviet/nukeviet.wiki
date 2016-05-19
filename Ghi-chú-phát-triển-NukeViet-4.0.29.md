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
    $html_links[] = array( 'rel' => 'StyleSheet', 'href' => NV_BASE_SITEURL . 'themes/default/css/font-awesome.min.css' );
```

Thay bằng
```php
    $html_links[] = array( 'rel' => 'StyleSheet', 'href' => NV_BASE_SITEURL . NV_ASSETS_DIR . '/css/font-awesome.min.css' );
```

Tìm kiếm đoạn sau nếu có
```php
	// Change theme types
        $mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : $module_info['mobile'];
        .....(khoảng 15 dòng)......
        $xtpl->parse('main.theme_type');
```

Nếu có thay bằng

```php
        // Change theme types
        if (sizeof($global_config['array_theme_type']) > 1) {
            $mobile_theme = empty($module_info['mobile']) ? $global_config['mobile_theme'] : (($module_info['mobile'] != ':pcmod' and $module_info['mobile'] != ':pcsite') ? $module_info['mobile'] : '');
            if (empty($mobile_theme) or empty($global_config['switch_mobi_des'])) {
                $array_theme_type = array_diff($global_config['array_theme_type'], array( 'm' ));
            } else {
                $array_theme_type = $global_config['array_theme_type'];
            }
            $icons = array('r' => 'random', 'd' => 'desktop', 'm' => 'mobile');
            $current_theme_type = (isset($global_config['current_theme_type']) and ! empty($global_config['current_theme_type']) and in_array($global_config['current_theme_type'], array_keys($icons))) ? $global_config['current_theme_type'] : 'd';
            foreach ($array_theme_type as $theme_type) {
                $xtpl->assign('STHEME_TYPE', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;nv' . NV_LANG_DATA . 'themever=' . $theme_type . '&amp;nv_redirect=' . nv_redirect_encrypt($client_info['selfurl']));
                $xtpl->assign('STHEME_TITLE', $lang_global['theme_type_' . $theme_type]);
                $xtpl->assign('STHEME_INFO', sprintf($lang_global['theme_type_chose'], $lang_global['theme_type_' . $theme_type]));
                $xtpl->assign('STHEME_ICON', $icons[$theme_type]);

                if ($theme_type == $current_theme_type) {
                    $xtpl->parse('main.theme_type.loop.current');
                } else {
                    $xtpl->parse('main.theme_type.loop.other');
                }

                $xtpl->parse('main.theme_type.loop');
            }
            $xtpl->parse('main.theme_type');
        }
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

Mở themes/ten-theme/modules/users/info.tpl nếu có 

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

Tìm

```html
<div id="edit_avatar" class="tab-pane fade {TAB_AVATAR_ACTIVE}">
```

Thêm lên trên

```html
<!-- BEGIN: tab_edit_avatar -->
```

Tìm

```html
<!-- BEGIN: tab_edit_username -->
```

Thêm lên trên

```html
<!-- END: tab_edit_avatar -->
```

Tìm 

```html
<div id="edit_password" class="tab-pane fade {TAB_PASSWORD_ACTIVE}">
```

Thêm lên trên

```html
<!-- BEGIN: tab_edit_password -->
```

Tìm

```html
<div id="edit_question" class="tab-pane fade {TAB_QUESTION_ACTIVE}">
```

Thêm lên trên

```html
<!-- END: tab_edit_password -->
<!-- BEGIN: tab_edit_question -->
```

Tìm

```html
<!-- BEGIN: tab_edit_openid -->
```

Thêm lên trên

```html
<!-- END: tab_edit_question -->
```

Tìm

```html
<div id="edit_safemode" class="tab-pane fade {TAB_SAFEMODE_ACTIVE}">
```

Thêm lên trên

```html
<!-- BEGIN: tab_edit_safemode -->
```

Tìm

```html
    </div>

    <ul class="nav navbar-nav">
```

Thêm lên trên

```html
        <!-- END: tab_edit_safemode -->
```

Nếu có file themes/ten-theme/modules/users/groups.tpl cần kiểm tra thay thế lại do có rất nhiều thay đổi

Nếu giao diện của bạn có file themes/ten-theme/modules/users/theme.php, mở

Tìm

```php
function user_register($gfx_chk, $checkss, $data_questions, $array_field_config, $custom_fields)
```

Sửa lại thành

```
function user_register($gfx_chk, $checkss, $data_questions, $array_field_config, $custom_fields, $group_id)
```

Tìm

```php
    $username_rule = empty($global_config['nv_unick_type']) ? sprintf($lang_global['username_rule_nolimit'], NV_UNICKMIN, NV_UNICKMAX) : sprintf($lang_global['username_rule_limit'], $lang_global['unick_type_' . $global_config['nv_unick_type']], NV_UNICKMIN, NV_UNICKMAX);
    $password_rule = empty($global_config['nv_upass_type']) ? sprintf($lang_global['password_rule_nolimit'], NV_UPASSMIN, NV_UPASSMAX) : sprintf($lang_global['password_rule_limit'], $lang_global['upass_type_' . $global_config['nv_upass_type']], NV_UPASSMIN, NV_UPASSMAX);
```

Thêm lên trên

```php
	if ($group_id != 0) {
		$xtpl->assign('USER_REGISTER', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=register/' . $group_id);
	}
	
```

Tìm

```php
    if ($global_config['allowuserreg'] == 2) {
        $xtpl->assign('LOSTACTIVELINK_SRC', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=lostactivelink');
        $xtpl->parse('main.lostactivelink');
    }
```

Thêm xuống dưới

```php
	
	if (defined('NV_IS_USER') and !defined('ACCESS_ADDUS')) {
	    $xtpl->parse('main.agreecheck');
	}
```

Tìm

```php
    $xtpl->assign('EDITINFO_FORM', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=editinfo');
```

Thay lại thành

```php
    if (defined('ACCESS_EDITUS')) {
    	$xtpl->assign('EDITINFO_FORM', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=editinfo/' . $data['group_id'] . '/' . $data['userid']);
    }
	else {
		$xtpl->assign('EDITINFO_FORM', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=editinfo');
	}
	
```

Tìm

```php
    if ($pass_empty) {
        $xtpl->assign('FORM_HIDDEN', ' hidden');
        $xtpl->parse('main.question_empty_pass');
        $xtpl->parse('main.safemode_empty_pass');
    } else {
        $xtpl->parse('main.is_old_pass');
    }
```

Thay lại thành

```php
	if ($pass_empty) {
        $xtpl->assign('FORM_HIDDEN', ' hidden');
    }
```

Tìm

```php
    if (in_array('email', $types)) {
        if ($pass_empty) {
            $xtpl->parse('main.tab_edit_email.email_empty_pass');
        }
```

Thêm lên trên

```php
	if (in_array('password', $types)) {
        if (! $pass_empty and ! defined('ACCESS_PASSUS')) {
           $xtpl->parse('main.tab_edit_password.is_old_pass');
        }
        $xtpl->parse('main.edit_password');
        $xtpl->parse('main.tab_edit_password');
    }
```

Tìm

```php
        $xtpl->parse('main.edit_others');
        $xtpl->parse('main.tab_edit_others');
    }
```

Thêm xuống dưới

```php

	if (in_array('avatar', $types)) {
		$xtpl->parse('main.edit_avatar');
        $xtpl->parse('main.tab_edit_avatar');
	}

	if (in_array('question', $types)) {
		if ($pass_empty) {
	        $xtpl->parse('main.question_empty_pass');
        }
		
		$xtpl->parse('main.edit_question');
        $xtpl->parse('main.tab_edit_question');
	}
	
	if (in_array('avatar', $types)) {
		$xtpl->parse('main.edit_avatar');
        $xtpl->parse('main.tab_edit_avatar');
	}
	
	if (in_array('safemode', $types)) {
		if ($pass_empty) {
			$xtpl->parse('main.safemode_empty_pass');
        }
		$xtpl->parse('main.edit_safemode');
        $xtpl->parse('main.tab_edit_safemode');
	}
```

