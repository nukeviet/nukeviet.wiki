# Cập nhật lại ID các ứng dụng hệ thống

```php
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 312 WHERE type = 'module' AND title = 'freecontent'");
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 307 WHERE type = 'theme' AND title = 'default'");
$db->query("UPDATE " . $db_config['prefix'] . "_setup_extensions SET id = 311 WHERE type = 'theme' AND title = 'mobile_default'");
```

# Cập nhật chức năng quản lý mở rộng của nhóm thành viên

## Bảng nhóm
```php
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " DROP publics");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD group_type tinyint(4) unsigned NOT NULL DEFAULT '0' COMMENT '0:Sys, 1:approval, 2:public' AFTER content");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD group_color varchar(10) NOT NULL AFTER group_type");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD group_avatar varchar(255) NOT NULL AFTER group_color");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . " ADD is_default tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER group_avatar");
```

> Chú ý: cần xử lý các nhóm hiện tại có id > 9 nếu publics = 1 thì group_type là 2 còn publics = 0 thì group_type = 0

## Bảng thành viên của nhóm
```php
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . "_users ADD is_leader tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER userid");
$db->query("ALTER TABLE " . NV_GROUPS_GLOBALTABLE . "_users ADD approved tinyint(1) unsigned NOT NULL DEFAULT '0' AFTER is_leader");
```

is_leader bằng 1 thì thành viên này là trưởng nhóm (người quản trị của nhóm)

Chạy lệnh cập nhật `approved=1` cho tất cả các row hiện tại.

## Bảng thành viên

```php
$db->query("ALTER TABLE " . NV_USERS_GLOBALTABLE . " ADD group_id smallint(5) unsigned NOT NULL DEFAULT '0' AFTER userid");
```

Trường group_id là ID nhóm mặc định của thành viên này

## Thư mục upload

```php
nv_mkdir(NV_UPLOADS_REAL_DIR . '/users', 'groups');
```

# Module contact: Sửa lỗi hiển thị thông tin người gửi
Mở **themes/ten-theme/modules/contact/sendcontact.tpl**

Tìm
```html
<ul>
<li>{LANG.fullname}: {FULLNAME}</li>
<li>{LANG.email}: {EMAIL}</li>
<!-- BEGIN: phone -->
<li>{LANG.phone}: {PHONE}</li>
<!-- END: phone -->
<li>IP: {IP}</li>
<!-- BEGIN: cat -->
<li>{LANG.cat}: {CAT}</li>
<!-- END: cat -->
<!-- BEGIN: part -->
<li>{LANG.part}: {PART}</li>
<!-- END: part -->
</ul>
```

Thay bằng
```html
<ul>
    <!-- BEGIN: cat -->
    <li>{LANG.cat}: {CAT}</li>
    <!-- END: cat -->
    <li>{LANG.part}: {PART}</li>
    <li>{LANG.fullname}: {FULLNAME}</li>
    <li>{LANG.email}: {EMAIL}</li>
    <!-- BEGIN: phone -->
    <li>{LANG.phone}: {PHONE}</li>
    <!-- END: phone -->
    <li>IP: {IP}</li>
</ul>
<a href="{URL_VIEW}" title="" target="_blank">{LANG.view_website}</a>
```

# Module contact: Thêm tùy chọn gửi bản sao vào mail người gửi
Mở **themes/ten-theme/modules/contact/form.tpl**

Tìm
```html
		<div class="form-group">
            <div>
    			<textarea cols="8" name="fcon" class="form-control required" maxlength="1000" placeholder="{LANG.content}" onkeypress="nv_validErrorHidden(this);" data-mess="{LANG.error_content}"></textarea>
            </div>
		</div>
```
Thêm xuống dưới
```html
        <div class="form-group">
            <label><input type="checkbox" name="sendcopy" value="1" checked="checked" /><span>{LANG.sendcopy}</span></label>
        </div>
```

Mở **themes/ten-theme/modules/contact/sendcontact.tpl**

Tìm
```
{CONTENT}<br /><br />
```
Thêm xuống dưới
```
<!-- BEGIN: sendinfo -->
```
Tìm
```
<!-- END: main -->
```
Thêm lên trên
```
<!-- END: sendinfo -->
```

Nếu tồn tại **themes/ten-theme/modules/contact/theme.php**
Thêm xuống cuối file
```
function contact_sendcontact($row_id, $fcat, $ftitle, $fname, $femail, $fphone, $fcon, $fpart, $sendinfo = true)
{
    global $global_config, $module_name, $module_file, $lang_global, $lang_module, $module_info, $array_department, $client_info;

    $xtpl = new XTemplate('sendcontact.tpl', NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file);
    $xtpl->assign('LANG', $lang_module);
    $xtpl->assign('SITE_NAME', $global_config['site_name']);
    $xtpl->assign('SITE_URL', $global_config['site_url']);
    $xtpl->assign('FULLNAME', $fname);
    $xtpl->assign('EMAIL', $femail);
	$xtpl->assign('PART', $array_department[$fpart]['full_name']);
    $xtpl->assign('IP', $client_info['ip']);
    $xtpl->assign('TITLE', $ftitle);
    $xtpl->assign('CONTENT', nv_htmlspecialchars($fcon));
    $xtpl->assign('URL_VIEW', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=view&amp;id=' . $row_id);

	if ($sendinfo) {
		if (!empty($fcat)) {
			$xtpl->assign('CAT', $fcat);
			$xtpl->parse('main.sendinfo.cat');
		}

		if (!empty($fphone)) {
			$xtpl->assign('PHONE', $fphone);
			$xtpl->parse('main.sendinfo.phone');
		}
		$xtpl->parse('main.sendinfo');
	}

    $xtpl->parse('main');
    return $xtpl->text('main');
}
```

# Cập nhật danh sách nhóm thành viên
Mở **theme/ten-theme/modules/users/info.tpl**

Tìm
```
{GROUP_LIST.title}
```
Thêm sau
```
<em class="show text-success">{GROUP_LIST.group_type}</em>
```
Tìm
```
<td class="text-uppercase text-center">{LANG.group_userr}</td>
```
Thêm dưới
```
<td class="text-uppercase"></td>
```
Tìm
```
<td class="text-right">{GROUP_LIST.numbers}</td>
```
Thêm dưới
```
<td class="text-center">{GROUP_LIST.status}</td>
```

Nếu tồn tại **theme/ten-theme/modules/users/theme.php**

Trong hàm **user_info**

Tìm
```
foreach ($groups as $group) {
```
Thêm dưới
```
$group['status'] = $lang_module['group_status_' . $group['status']];
$group['group_type'] = $lang_module['group_type_' . $group['group_type']];
```