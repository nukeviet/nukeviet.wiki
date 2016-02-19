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