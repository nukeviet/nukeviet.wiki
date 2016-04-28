# Ghi chú phát triển NukeViet 4.0.28

Cập nhật CSDL cho module news: Tính năng Add top and bottom block of Category
```php
// Duyệt tất cả các ngôn ngữ
$language_query = $db->query('SELECT lang FROM ' . $db_config['prefix'] . '_setup_language WHERE setup = 1');
while (list ($lang) = $language_query->fetch(3)) 
{
    // Lấy tất cả các module và module ảo của nó
    $mquery = $db->query("SELECT title, module_data FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file = 'news'");
    while (list ($mod, $mod_data) = $mquery->fetch(3)) 
    {
        try 
        {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $mod_data . "_cat ADD `ad_block_cat` varchar(250) NOT NULL default '' AFTER `featured`");
        } 
        catch (PDOException $e) 
        {
            //
        }
    }
}
```
## Cập nhật CSDL module News
```sql
ALTER TABLE nv4_vi_news_cat ADD ad_block_cat VARCHAR(255) NOT NULL DEFAULT '' AFTER featured`;
```

## Cập nhật CSDL module Users
```sql
RENAME TABLE  nv4_groups TO  nv4_users_groups;
RENAME TABLE  nv4_groups_users TO  nv4_users_groups_users;
UPDATE nv4_setup_extensions SET is_virtual = '1' WHERE type = 'module' AND title = 'users';
ALTER TABLE `nv4_users_groups` ADD email varchar(100) DEFAULT '' AFTER `title`;
ALTER TABLE `nv4_users_groups` ADD config varchar(250) DEFAULT '' AFTER `siteus`;
```
## Xóa cronjob siteDiagnostic_update 
```sql
DELETE FROM nv4_cronjobs WHERE run_file='siteDiagnostic_update.php'
```
## Thay đổi code do jquery.ui đã bố trí lại các file
Tìm kiếm các đoạn liên quan đến js/ui/jquery.ui. để thay thế lại đường dẫn:

Ví dụ
```html
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.core.css">
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.theme.css">
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.datepicker.css">
```
Thay bằng:
```html
<link rel="stylesheet" type="text/css"
href="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/jquery-ui/jquery-ui.min.css">
```


Tìm các đoạn:
```html
<script type="text/javascript"
src="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.core.min.js"></script>
<script type="text/javascript"
src="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/ui/jquery.ui.datepicker.min.js"></script>
```

Thay bằng
```html
<script type="text/javascript"
src="{NV_BASE_SITEURL}{NV_ASSETS_DIR}/js/jquery-ui/jquery-ui.min.js"></script>
```
(Tương tự nếu code jquery-ui viết vào trong file php)



## Cập nhật giao diện module contact
Nếu giao diện của bạn có thư mục themes\ten-theme\modules\contact. Mở themes\ten-theme\modules\contact\sendcontact.tpl
Xóa 

```html
<a href="{URL_VIEW}" title="" target="_blank">{LANG.view_website}</a>
```

## Cập nhật giao diện module news
Nếu giao diện của bạn có thư mục themes\ten-theme\modules\news thì trong thư mục đó
Mở content.tpl
Tìm
```html
<em class="fa fa-refresh pull-right" style="cursor: pointer; vertical-align: middle; margin: 9px 0 0 4px" onclick="get_alias();" alt="Click">&nbsp;</em>
```
Trong đó thay `get_alias();` thành `get_alias('{OP}');`

Mở viewcat_main_bottom.tpl
Tìm 

```html
		<div class="panel-body">
			<!-- BEGIN: image -->
			<a href="{CONTENT.link}" title="{CONTENT.title}"><img alt="{HOMEIMGALT}" src="{HOMEIMG}" width="{IMGWIDTH}" class="img-thumbnail pull-left imghome" /></a>
			<!-- END: image -->
```

Thêm lên trên

```html
		<!-- BEGIN: block_topcat -->
		<div class="block-top clear">
			{BLOCK_TOPCAT}
		</div>
		<!-- END: block_topcat -->
```

Mở viewcat_main_left.tpl

Tìm 
```html
		<div class="panel-body">
			<div class="row">
				<!-- BEGIN: related -->
				<div class="col-md-8">
```

Thêm lên trên

```html
		<!-- BEGIN: block_topcat -->
		<div class="block-top clear">
			{BLOCK_TOPCAT}
		</div>
		<!-- END: block_topcat -->
```

Mở viewcat_main_right.tpl

Tìm 

```html
		<div class="panel-body">
			<div class="row">
				<div class="{WCT}">
					<!-- BEGIN: image -->
					<a title="{CONTENT.title}" href="{CONTENT.link}"><img src="{HOMEIMG}" alt="{HOMEIMGALT}" width="{IMGWIDTH}" class="img-thumbnail pull-left imghome" /></a>
```

Thêm lên trên

```html
		<!-- BEGIN: block_topcat -->
		<div class="block-top clear">
			{BLOCK_TOPCAT}
		</div>
		<!-- END: block_topcat -->
```

## Cập nhật giao diện module users
Nếu giao diện của bạn có thư mục themes\ten-theme\modules\users cần đối chiếu block block.login.tpl để cập nhật vì block này có nhiều thay đổi lớn
Mở themes\ten-theme\modules\users\login_form.tpl 

Tìm

```html
<!-- BEGIN: openid -->
```

Thêm lên trên

```html
        <!-- BEGIN: allowuserreg2_form -->
        <div class="form-group">
            <div class="text-right clearfix">
                <a href="#" onclick="modalShowByObj('#guestReg_{BLOCKID}')">{GLANG.register}</a>
            </div>
        </div>
        <!-- END: allowuserreg2_form -->
        
        <!-- BEGIN: allowuserreg_linkform -->
        <div class="form-group">
            <div class="text-right clearfix">
                <a href="{USER_REGISTER}">{GLANG.register}</a>
            </div>
        </div>
        <!-- END: allowuserreg_linkform -->
``` 

Mở themes\ten-theme\modules\users\register_form.tpl

Tìm 

```html
                <input type="text" class="required form-control" placeholder="{LANG.account}" value="" name="username" maxlength="{NICK_MAXLENGTH}" data-pattern="/^(.){{NICK_MINLENGTH},{NICK_MAXLENGTH}}$/" onkeypress="validErrorHidden(this);" data-mess="{GLANG.username_empty}">
```

Trong đó thay `data-mess="{GLANG.username_empty}"` thành `data-mess="{USERNAME_RULE}"`

Tìm 

```html
                <input type="password" class="password required form-control" placeholder="{LANG.password}" value="" name="password" maxlength="{PASS_MAXLENGTH}" data-pattern="/^(.){{PASS_MINLENGTH},{PASS_MAXLENGTH}}$/" onkeypress="validErrorHidden(this);" data-mess="{GLANG.password_empty}">
```

Trong đó thay `data-mess="{GLANG.password_empty}"` thành `data-mess="{PASSWORD_RULE}"`


## Tải lại file đã loại khỏi hệ thống
Nếu module có sử dụng Class Diagnostic cần tải lại file tại https://github.com/nukeviet/plugin-sitediagnostic/tree/master/vendor/vinades/nukeviet/Client do class này đã bị loại khỏi bản mặc định

Xóa tất cả các file của giao diện ngoài site /themes/my_theme/system/dump.tpl (Trừ giao diện admin)