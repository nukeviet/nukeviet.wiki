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

# Module page: Thêm phương án hiển thị ảnh minh họa
## Thay đổi giao diện
Mở **themes/ten-theme/modules/page/main.tpl**

Tìm
```
        <!-- BEGIN: description -->
        <div class="hometext margin-bottom-lg">{CONTENT.description}</div>
        <!-- END: description -->
    	<!-- BEGIN: image -->
        <figure class="article center pointer" onclick="modalShowByObj(this);">
    			<p class="text-center"><img alt="{CONTENT.title}" src="{CONTENT.image}" width="{CONTENT.imageWidth}" class="img-thumbnail" /></p>
    			<!-- BEGIN: alt --><figcaption>{CONTENT.imagealt}</figcaption><!-- END: alt -->
   		</figure>
    	<!-- END: image -->
```
Thay bằng
```
        <!-- BEGIN: imageleft -->
        <figure class="article left noncaption pointer" style="width:100px" onclick="modalShow('', '<img src={CONTENT.image} />');">
                <img alt="{CONTENT.title}" src="{CONTENT.image}" width="{CONTENT.imageWidth}" class="img-thumbnail" />
                <!-- BEGIN: alt --><figcaption>{CONTENT.imagealt}</figcaption><!-- END: alt -->
        </figure>
        <!-- END: imageleft -->

        <!-- BEGIN: description -->
        <div class="hometext margin-bottom-lg">{CONTENT.description}</div>
        <!-- END: description -->

    	<!-- BEGIN: imagecenter -->
        <figure class="article center pointer" onclick="modalShowByObj(this);">
    			<p class="text-center"><img alt="{CONTENT.title}" src="{CONTENT.image}" width="{CONTENT.imageWidth}" class="img-thumbnail" /></p>
    			<!-- BEGIN: alt --><figcaption>{CONTENT.imagealt}</figcaption><!-- END: alt -->
   		</figure>
    	<!-- END: imagecenter -->

    	<div class="clear"></div>
```

Nếu tồn tại **themes/ten-theme/modules/page/theme.php**

Tìm
```
    if (! empty($row['image'])) {
        if (! empty($row['imagealt'])) {
            $xtpl->parse('main.image.alt');
        }
        $xtpl->parse('main.image');
    }
```
Thay bằng
```
    if (! empty($row['image'])) {
    	if ($row['imageposition'] > 0) {
    		if ($row['imageposition'] == 1) {
		        if (! empty($row['imagealt'])) {
		            $xtpl->parse('main.imageleft.alt');
		        }
    			$xtpl->parse('main.imageleft');
    		} else {
		        if (! empty($row['imagealt'])) {
		            $xtpl->parse('main.imagecenter.alt');
		        }
    			$xtpl->parse('main.imagecenter');
    		}
    	}
    }
```

## Thay đổi CSDL
```
ALTER TABLE `nv4_vi_page` ADD `imageposition` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER `imagealt`;
```

# Module users: Thêm trang quản lý nhóm cho trưởng nhóm ngoài site
## Thay đổi giao diện
Mở **themes/ten-theme/modules/users/info.tpl**
Tìm
```
{GROUP_LIST.checked}
```
Thêm vào sau
```
<!-- BEGIN: is_disable_checkbox -->disabled="disabled"<!-- END: is_disable_checkbox -->
```
Tìm
```
<em class="show text-success">{GROUP_LIST.group_type}</em>
```
Thêm dưới
```
                                    <!-- BEGIN: is_leader -->
                                    <span class="text-danger"><em class="fa fa-users">&nbsp;</em><a href="{URL_IS_LEADER}" title="">{LANG.group_manage}</a></span>
                                    <!-- END: is_leader -->
```
Mở **themes/ten-theme/modules/users/userinfo.tpl**
Tìm
```
            <tr>
                <td>{LANG.regdate}</td>
                <td>{USER.regdate}</td>
            </tr>
```
Thêm dưới
```
            <!-- BEGIN: group_manage -->
            <tr>
                <td>{LANG.group_manage_count}</td>
                <td>{USER.group_manage} <a href="{URL_GROUPS}" title="{LANG.group_manage_list}">({LANG.group_manage_list})</a></td>
            </tr>
            <!-- END: group_manage -->
```

Copy tập tin **themes/default/modules/users/groups.tpl** sang **themes/ten-theme/modules/users/groups.tpl**

Nếu tồn tại **themes/ten-theme/modules/users/theme.php** thì mở
Tìm
```
if ($_li['func_name'] == $op or $_li['func_name'] == 'avatar') {
```
Thay bằng
```
if ($_li['func_name'] == $op or $_li['func_name'] == 'avatar' or $_li['func_name'] == 'groups') {
```
Tìm
```
$xtpl->assign('GROUP_LIST', $group);
```
Thêm dưới
```
            if ($group['is_leader']) {
            	$xtpl->assign('URL_IS_LEADER', nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=groups/' . $group['group_id'], true));
                $xtpl->parse('main.tab_edit_group.group_list.is_leader');
				$xtpl->parse('main.tab_edit_group.group_list.is_disable_checkbox');
            }
```
Tìm
```
     $xtpl->assign('URL_AVATAR', nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=avatar/upd', true));
```
Thay bằng
```
$xtpl->assign('URL_GROUPS', nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=groups', true));
```
Tìm
```
    if (empty($user_info['valid_question'])) {
        $xtpl->parse('main.question_empty_note');
    }
```
Thêm dưới
```
    if ($user_info['group_manage'] > 0) {
        $xtpl->parse('main.group_manage');
    }
```

# Module news: Thêm cấu hình giới hạn ký tự tiêu đề của tin khác cho block_newscenter
## Cập nhật cấu hình block
Nếu đang kích hoạt block_newscenter, tiến hành xóa block và thêm lại, thiết lập cấu hình mới. (thêm trường length_othertitle vào cấu hình)
## Thay đổi giao diện
Mở **theme/ten-theme/modules/news/block_newscenter.tpl**

Tìm
```
<a href="{main.link}" title="{main.title}">{main.title}</a>
```
Thay bằng
```
<a href="{main.link}" title="{main.title}">{main.titleclean60}</a>
```
Tìm
```
{othernews.title}</a>
```
Thay bằng
```
{othernews.titleclean60}</a>
```

# Cập nhật chức năng thành viên mới đăng ký 

```php
$db->query("INSERT INTO " . NV_GROUPS_GLOBALTABLE . " (group_id, title, description, content, group_type, group_color, group_avatar, is_default, add_time, exp_time, weight, act, idsite, numbers, siteus) VALUES (7, 'New Users', 'New Users', '', 0, '', '', 0, " . NV_CURRENTTIME . ", 0, 5, 1, 0, 0, 0)");
```

Cập nhật weight bảng NV_GROUPS_GLOBALTABLE

## Cập nhật bảng 

```php
$db->query("INSERT INTO " . NV_USERS_GLOBALTABLE . "_config (config, content, edit_time) VALUES ('active_group_newusers', '0', " . NV_CURRENTTIME . ")");
```

# Thêm nhóm thành viên cho giao diện mobile
## Thay đổi giao diện
**Nếu giao diện mobile đang dùng không phải là mobile_default, tiến hành các bước bên dưới:**

Copy **themes/default/modules/users/groups.tpl** sang **themes/mobile_***/modules/users/groups.tpl**

Mở **themes/mobile_default/modules/users/info.tpl**

Tìm
```
<!-- BEGIN: edit_openid --><li class="{OPENID_ACTIVE}"><a data-toggle="tab" href="#edit_openid">{LANG.openid_administrator}</a></li><!-- END: edit_openid -->
```
Thêm dưới
```
<!-- BEGIN: edit_others --><li class="{OTHERS_ACTIVE}"><a data-toggle="tab" href="#edit_others">{LANG.edit_others}</a></li><!-- END: edit_others -->
```
Tìm
```
<!-- END: tab_edit_openid -->
```
Thêm dưới
```
        <!-- BEGIN: tab_edit_group -->
        <div id="edit_group" class="tab-pane fade {TAB_GROUP_ACTIVE}">
            <form action="{EDITINFO_FORM}/group" method="post" role="form" class="form-horizontal" onsubmit="return reg_validForm(this);" autocomplete="off" novalidate>
                <div class="nv-info margin-bottom" data-default="" style="display:none"></div>

                <div class="form-detail">
                    <table class="table table-bordered table-striped table-hover">
                        <colgroup>
                            <col width="20"/>
                            <col width="240" />
                            <col />
                            <col width="100"/>
                            <col width="120"/>
                        </colgroup>
                        <thead>
                            <tr class="bg-lavender">
                                <td>
                                    <!-- BEGIN: checkAll -->
                                    <input type="checkbox" class="checkAll" onclick="checkAll(this.form);"{CHECK_ALL_CHECKED} />
                                    <!-- END: checkAll -->
                                </td>
                                <td class="text-uppercase">{LANG.group_name}</td>
                                <td class="text-uppercase">{LANG.group_description}</td>
                                <td class="text-uppercase text-center">{LANG.group_userr}</td>
                                <td class="text-uppercase"></td>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td colspan="5">
                                    <input type="hidden" name="checkss" value="{DATA.checkss}" />
                                    <input id="submit" type="submit" class="btn btn-primary" value="{LANG.group_reg}" />
                                </td>
                            </tr>
                        </tfoot>
                        <tbody>
                            <!-- BEGIN: group_list -->
                            <tr>
                                <th class="text-center">
                                    <input name="in_groups[]" type="checkbox" value="{GROUP_LIST.group_id}" class="checkSingle" onclick="checkSingle(this.form);"{GROUP_LIST.checked} <!-- BEGIN: is_disable_checkbox -->disabled="disabled"<!-- END: is_disable_checkbox --> />
                                </th>
                                <td>
                                    <strong>{GROUP_LIST.title}</strong>
                                    <em class="show text-success">{GROUP_LIST.group_type}</em>
                                    <!-- BEGIN: is_leader -->
                                    <span class="text-danger"><em class="fa fa-users">&nbsp;</em><a href="{URL_IS_LEADER}" title="">{LANG.group_manage}</a></span>
                                    <!-- END: is_leader -->
                                </td>
                                <td>{GROUP_LIST.description}</td>
                                <td class="text-center">{GROUP_LIST.numbers}</td>
                                <td class="text-center">{GROUP_LIST.status}</td>
                            </tr>
                            <!-- END: group_list -->
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
        <!-- END: tab_edit_group -->
```
Mở **themes/mobile_***/modules/users/userinfo.tpl**
Tìm
```
            <tr>
                <td>{LANG.regdate}</td>
                <td>{USER.regdate}</td>
            </tr>
```
Thêm dưới
```
            <!-- BEGIN: group_manage -->
            <tr>
                <td>{LANG.group_manage_count}</td>
                <td>{USER.group_manage} <a href="{URL_GROUPS}" title="{LANG.group_manage_list}">({LANG.group_manage_list})</a></td>
            </tr>
            <!-- END: group_manage -->
```