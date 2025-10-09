## Phát triển 4.6.00

Ghi chú: Đây là code được phát triển từ nhánh NukeViet 4.5, cập nhật code ở nhánh này sẽ phải sửa lại giao diện. Cập nhật theo hướng dẫn dưới đây **với trình tự từ dưới lên trên**!

> Lưu ý: Các cập nhật ở bản 4.6 dừng lại tại đây. Các cập nhật sau này được thực hiện [[ trên bản 5.0.00 | Ghi-chú-phát-triển-NukeViet-5.0 ]] 

### 04/01/2024 Sửa lỗi phân quyền module news
Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì cập nhật [như ở đây](https://github.com/nukeviet/nukeviet/commit/68465c106e693da1ff25b7a82f0a7869b900aea5#diff-9e8df355e97062a88eee5c3c795d4f720629201b5f421a42e0495efb99a1c10c)

### 31/12/2024 Tự động lưu bài đăng ở trạng thái nháp vào CSDL
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'auto_save', '0');
DROP TABLE `nv4_vi_news_tmp`;
CREATE TABLE nv4_vi_news_tmp (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  type tinyint(1) NOT NULL DEFAULT '0' COMMENT '0: thao tác sửa bài, 1: bản nháp',
  new_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'ID bài viết',
  admin_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'ID người thao tác',
  time_edit int(11) NOT NULL DEFAULT '0' COMMENT 'Thời gian thao tác',
  time_late int(11) NOT NULL DEFAULT '0' COMMENT 'Thời gian cuối cùng thao tác',
  ip varchar(40) NOT NULL DEFAULT '' COMMENT 'IP thao tác',
  uuid varchar(36) NOT NULL DEFAULT '' COMMENT 'ID bản nháp nếu soạn bài mới',
  properties mediumtext NULL DEFAULT NULL COMMENT 'Json khác',
  PRIMARY KEY (id),
  KEY tmp_id (new_id, type, admin_id),
  KEY draft_id (admin_id, type),
  KEY uuid (uuid)
) ENGINE=MyISAM COMMENT 'Bản nháp và ghi nhận sửa bài';
```
Chú ý ảo hóa và đa ngôn ngữ news

### 31/12/2024 Tệp cấu hình block mới
Giờ đây bạn có thể sử dụng định dạng json thay thế cho các tệp .ini cấu hình block trước đây.  
Chúng tôi khuyến cáo nên dùng định dạng mới vì định dạng ini có thể sẽ bị loại bỏ trong tương lai.  
Vào thư mục `tools/blocks/` chạy `php block-config-ini2json.php` nếu bạn có nhu cầu chuyển tệp ini sang json trong các block viết riêng của mình. Điều này không bắt buộc, các tệp ini cũ vẫn hoạt động bình thường mà không gặp vấn đề gì.

Hướng dẫn về tệp cấu hình json [xem tại đây](https://wiki.nukeviet.vn/programming4:block#c%E1%BA%A5u_hinh_block_b%E1%BA%B1ng_t%E1%BB%87p_json)

### 27/12/2024 Thêm bài đăng liên quan module news
```sql
ALTER TABLE `nv4_vi_news_detail`
ADD related_ids varchar(255) NOT NULL DEFAULT '' COMMENT 'ID bài đăng liên quan' AFTER localization,
ADD related_pos tinyint(1) NOT NULL DEFAULT '2' COMMENT 'Vị trí bài liên quan: 0 tắt, 1 dưới mô tả ngắn gọn, 2 dưới cùng bài đăng' AFTER related_ids;
```

Chú ý ảo hóa news và đa ngôn ngữ. 
- Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php mở nó thêm vào [như ở đây](https://github.com/nukeviet/nukeviet/commit/a5255ab9643398597914fe90da1bc64a14fff0e6#diff-9e8df355e97062a88eee5c3c795d4f720629201b5f421a42e0495efb99a1c10cR1047-R1077)
- CSS chính của giao diện tối ưu như [ở đây](https://github.com/nukeviet/nukeviet/commit/a5255ab9643398597914fe90da1bc64a14fff0e6#diff-282c2898b1777621a1b4ab2cb4610431c9e65412ac234d842c114b54165063c4L1081-R1089) nếu cần thiết
- Nếu giao diện của bạn có themes/ten-theme/modules/news/detail.tpl mở nó và sửa [như ở đây](https://github.com/nukeviet/nukeviet/commit/a5255ab9643398597914fe90da1bc64a14fff0e6#diff-c1b0c574db07bd6968d9400f57b4e7bfe9b4486b6f62f8836ec285462a4cf9f1)

### 26/12/2024 Cập nhật giao diện block của theme
Mở themes/ten-theme/theme.php thêm vào cuối:
```php
/**
 * Giao diện xử lý khung các block
 *
 * @param string $content
 * @param array $row
 * @param string $template
 * @return string
 */
function nv_block_theme($content, $row, $template)
{
    $xtpl = new XTemplate('block.' . $row['template'] . '.tpl', NV_ROOTDIR . '/themes/' . $template . '/layout');
    $xtpl->assign('BLOCK_ID', $row['bid']);
    $xtpl->assign('BLOCK_TITLE', $row['blockTitle']);
    $xtpl->assign('BLOCK_CONTENT', $content);
    $xtpl->assign('TEMPLATE', $template);

    $xtpl->parse('mainblock');
    return $xtpl->text('mainblock');
}
```

### 02/11/2024 Cập nhật phần cấu hình opensearch
Chép tệp tools/opensearch_update.php vào thư mục gốc của website (ngang hàng sload.php)  
Đăng nhập quản trị tối cao sau đó chạy https://domain.com/opensearch_update.php khi có dòng `Success!` trên màn hình là thành công.

**Cập nhật giao diện**

Mở themes/tên_theme/theme.php tìm đoạn như này  
```php
    if (!empty($opensearch_link)) {
        foreach ($opensearch_link as $ol => $nd) {
            if ($ol == 'site') {
                $html_links[] = [
                    'rel' => 'search',
                    'type' => 'application/opensearchdescription+xml',
                    'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=seek&' . NV_OP_VARIABLE . '=opensearch',
                    'title' => $nd[0]
                ];
            } else {
                if (!empty($site_mods[$ol]['is_search'])) {
                    $html_links[] = [
                        'rel' => 'search',
                        'type' => 'application/opensearchdescription+xml',
                        'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=seek&' . NV_OP_VARIABLE . '=opensearch/' . $ol,
                        'title' => $nd[0]
                    ];
                }
            }
        }
    }
```

Sửa lại thành   
```php
    if (!empty($opensearch_link)) {
        foreach ($opensearch_link as $ol => $nd) {
            if ($ol == '_site') {
                if (!empty($nd['active'])) {
                    $html_links[] = [
                        'rel' => 'search',
                        'type' => 'application/opensearchdescription+xml',
                        'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=seek&' . NV_OP_VARIABLE . '=opensearch',
                        'title' => $nd['shortname']
                    ];
                }
                continue;
            }
            if (isset($site_mods[$ol]) and !empty($site_mods[$ol]['is_search']) and !empty($nd['active'])) {
                $html_links[] = [
                    'rel' => 'search',
                    'type' => 'application/opensearchdescription+xml',
                    'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=seek&' . NV_OP_VARIABLE . '=opensearch/' . $ol,
                    'title' => $nd['shortname']
                ];
            }
        }
    }
```

### 02/11/2024 Thay đổi cách hiển thị N/A ở module users
Nếu giao diện của bạn có themes\tên_theme\modules\users\theme.php thì mở nó tìm hàm user_welcome, trong hàm đó tìm:
```php
    $_user_info['gender'] = ($user_info['gender'] == 'M') ? $nv_Lang->getModule('male') : ($user_info['gender'] == 'F' ? $nv_Lang->getModule('female') : $nv_Lang->getModule('na'));
    $_user_info['birthday'] = empty($user_info['birthday']) ? $nv_Lang->getModule('na') : nv_date_format(1, $user_info['birthday']);
```

Sửa lại thành
```php
    $_user_info['gender'] = ($user_info['gender'] == 'M') ? $nv_Lang->getModule('male') : ($user_info['gender'] == 'F' ? $nv_Lang->getModule('female') : '');
    $_user_info['birthday'] = empty($user_info['birthday']) ? '' : nv_date_format(1, $user_info['birthday']);
```

Tìm hàm nv_memberslist_detail_theme, trong đó tìm:
```php
    $item['gender'] = ($item['gender'] == 'M') ? $nv_Lang->getModule('male') : ($item['gender'] == 'F' ? $nv_Lang->getModule('female') : $nv_Lang->getModule('na'));
    $item['birthday'] = empty($item['birthday']) ? $nv_Lang->getModule('na') : nv_date_format(1, $item['birthday']);
```

Sửa lại thành:
```php
    $item['gender'] = ($item['gender'] == 'M') ? $nv_Lang->getModule('male') : ($item['gender'] == 'F' ? $nv_Lang->getModule('female') : '');
    $item['birthday'] = empty($item['birthday']) ? '' : nv_date_format(1, $item['birthday']);
```

### 29/10/2024 Rewrite link trong quản trị
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'admin_rewrite', '1');
```

Dọn dẹp hệ thống để ghi ra file config_global.php một lần

### 15/10/2024 Cập nhật nội dung email yêu cầu lấy lại mật khẩu

Nếu có tiếng Anh + Việt thì chạy:
```sql
UPDATE nv4_emailtemplates SET
default_content='{$greeting_user}<br /><br />Bạn vừa gửi đề nghị thay đổi mật khẩu tài khoản người dùng tại website {$site_name}. Để thay đổi mật khẩu, bạn cần nhập mã xác minh dưới đây vào ô tương ứng tại khu vực thay đổi mật khẩu.<br /><br />Mã xác minh: <strong>{$code}</strong><br /><br />Mã này chỉ được sử dụng một lần và trước thời hạn: {$deadline}.<br />Yêu cầu này xuất phát từ:<br />- IP: <strong>{$ip}</strong><br />- Trình duyệt: <strong>{$user_agent}</strong><br />- Thời gian gửi yêu cầu: <strong>{$request_time}</strong><br /><br />Đây là thư tự động được gửi đến email của bạn từ website {$site_name}. Nếu bạn không hiểu gì về nội dung bức thư này, đơn giản hãy xóa nó đi.',
en_content='{$greeting_user}<br /><br />You propose to change my login password at the website {$site_name}. To change your password, you will need to enter the verification code below in the corresponding box at the password change area.<br /><br />Verification code: <strong>{$code}</strong><br /><br />This code is only used once and before the deadline of {$deadline}.<br />More information about this request:<br />- IP: <strong>{$ip}</strong><br />- Browser: <strong>{$user_agent}</strong><br />- Time: <strong>{$request_time}</strong><br /><br />This letter is automatically sent to your email inbox from site {$site_name}. If you do not know anything about the contents of this letter, just delete it.'
WHERE lang='vi' AND module_name='users' AND id=14;
UPDATE nv4_emailtemplates SET
default_content='{$greeting_user}<br /><br />You propose to change my login password at the website {$site_name}. To change your password, you will need to enter the verification code below in the corresponding box at the password change area.<br /><br />Verification code: <strong>{$code}</strong><br /><br />This code is only used once and before the deadline of {$deadline}.<br />More information about this request:<br />- IP: <strong>{$ip}</strong><br />- Browser: <strong>{$user_agent}</strong><br />- Time: <strong>{$request_time}</strong><br /><br />This letter is automatically sent to your email inbox from site {$site_name}. If you do not know anything about the contents of this letter, just delete it.',
vi_content='{$greeting_user}<br /><br />Bạn vừa gửi đề nghị thay đổi mật khẩu tài khoản người dùng tại website {$site_name}. Để thay đổi mật khẩu, bạn cần nhập mã xác minh dưới đây vào ô tương ứng tại khu vực thay đổi mật khẩu.<br /><br />Mã xác minh: <strong>{$code}</strong><br /><br />Mã này chỉ được sử dụng một lần và trước thời hạn: {$deadline}.<br />Yêu cầu này xuất phát từ:<br />- IP: <strong>{$ip}</strong><br />- Trình duyệt: <strong>{$user_agent}</strong><br />- Thời gian gửi yêu cầu: <strong>{$request_time}</strong><br /><br />Đây là thư tự động được gửi đến email của bạn từ website {$site_name}. Nếu bạn không hiểu gì về nội dung bức thư này, đơn giản hãy xóa nó đi.'
WHERE lang='en' AND module_name='users' AND id=14;
```

Nếu chỉ có tiếng Việt thì chạy:
```sql
UPDATE nv4_emailtemplates SET
default_content='{$greeting_user}<br /><br />Bạn vừa gửi đề nghị thay đổi mật khẩu tài khoản người dùng tại website {$site_name}. Để thay đổi mật khẩu, bạn cần nhập mã xác minh dưới đây vào ô tương ứng tại khu vực thay đổi mật khẩu.<br /><br />Mã xác minh: <strong>{$code}</strong><br /><br />Mã này chỉ được sử dụng một lần và trước thời hạn: {$deadline}.<br />Yêu cầu này xuất phát từ:<br />- IP: <strong>{$ip}</strong><br />- Trình duyệt: <strong>{$user_agent}</strong><br />- Thời gian gửi yêu cầu: <strong>{$request_time}</strong><br /><br />Đây là thư tự động được gửi đến email của bạn từ website {$site_name}. Nếu bạn không hiểu gì về nội dung bức thư này, đơn giản hãy xóa nó đi.'
WHERE lang='vi' AND module_name='users' AND id=14;
```

### 16/09/2024 Đưa module zalo vào module hệ thống
```sql
UPDATE `nv4_setup_extensions` SET `id`='517' WHERE `type`='module' AND `title`='zalo';
```

### 12/09/2024 Thêm config blank_operation
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'blank_operation', '1');
```

### 27/08/2024 Chỉnh sửa cấu hình module users
```sql
UPDATE nv4_config SET config_value='username' WHERE lang='sys' AND module='site' AND config_name='login_name_type' AND config_value NOT IN('email', 'email_username', 'username');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'remove_2step_allow', '0');
```

Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì mở nó lên tìm  
```php
function user_login($is_ajax = false)
```

Bên trong hàm đó xác định dòng  
```php
    $_lis = $module_info['funcs'];
    $_alias = $module_info['alias'];
```

Thêm lên trên  
```php
    // Cho phép gửi yêu cầu tắt xác thực 2 bước
    if (!empty($global_config['remove_2step_allow'])) {
        $xtpl->parse('main.cant_do_2step');
    }

```

Nếu giao diện của bạn có themes/ten-theme/modules/users/login_form.tpl thì mở nó lên tìm  
```html
        <div class="form-group text-center cant_do_2step hidden">
            <label class="check-box small"><input type="checkbox" name="cant_do_2step" id="cant_do_2step" value="1" style="margin-top:0"> {GLANG.cant_do_2step}</label>
        </div>
```
Thêm lên trên   
```html
        <!-- BEGIN: cant_do_2step -->
```
Thêm xuống dưới  
```html
        <!-- END: cant_do_2step -->
```

### 19/08/2024 Cập nhật các block có cấu hình
> Cập nhật này không bắt buộc, làm nó nếu muốn cấu hình các block khi thêm/sửa đẹp hơn

Mở block có cấu hình trong các giao diện, module của bạn tìm đến hàm cấu hình của block chỉnh sửa như sau:

- Thay `form-group` thành `row mb-3`
- Thay `control-label col-sm-6` hoặc `col-sm-6 control-label` thành `col-sm-3 col-form-label text-sm-end text-truncate fw-medium`
- Thay `col-sm-9` thành `col-sm-5`
- Thay `col-sm-18` thành `col-sm-9`
- Thay `btn-default` thành `btn-secondary`
- Thay `btn-xs` thành `btn-sm`
- Thay `margin-bottom` thành `mb-3`
- Thay `class="ellipsis"` thành `class="text-truncate"`
- Thay `input-group-addon` thành `input-group-text`
- Thay `form-control` thành `form-select` cho các select box 
- Thực hiện các cập nhật khác để tương thích Bootstrap 5.3

### 11/07/2024 Sửa lỗi giao diện module news
Nếu giao diện của bạn có themes/ten-theme/js/news.js thì tìm  
```js
    // Xóa tin
    $('body').on('click', '[data-toggle=nv_del_content]', function(e) {
        e.preventDefault();
        nv_del_content($(this).data('id'), $(this).data('checkss'), $(this).data('adminurl'), $(this).data('detail'))
    });
```
Thay lại thành  
```js
    // Admin xóa tin
    $('body').on('click', '[data-toggle=nv_del_content]', function(e) {
        e.preventDefault();
        nv_del_content($(this).data('id'), $(this).data('checkss'), $(this).data('adminurl'), $(this).data('detail'))
    });

    // Người dùng xóa tin
    $('body').on('click', '[data-toggle=author_del_content]', function(e) {
        e.preventDefault();
        if (!confirm(nv_is_del_confirm[0])) {
            return;
        }
        window.location = $(this).data('href');
    });
```

Nếu giao diện của bạn có themes/ten-theme/modules/news/content.tpl thì mở nó tìm 
```html
                <!-- BEGIN: del --><a class="btn btn-outline-main btn-sm" href="#" data-toggle="author_del_content" data-href="{DELLINK}"><em class="fa fa-trash-o"></em> {LANG_GLOBAL.delete}</a><!-- END: del -->
```
Thay lại thành  
```html
                <!-- BEGIN: del --><a class="btn btn-danger btn-xs" href="#" data-toggle="author_del_content" data-href="{DELLINK}"><em class="fa fa-trash-o"></em> {LANG_GLOBAL.delete}</a><!-- END: del -->
```
Tìm  
```html
                <a href="{CONTENT.link}" title="{CONTENT.title}" {CONTENT.target_blank}>{CONTENT.title}</a>
```
Thay lại thành  
```html
                <!-- BEGIN: title_link --><a href="{CONTENT.link}" title="{CONTENT.title}" {CONTENT.target_blank}>{CONTENT.title}</a><!-- END: title_link -->
                <!-- BEGIN: title_text -->{CONTENT.title}<!-- END: title_text -->
```

Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì mở nó tìm 
```php
        if (!empty($array_row_i['status_note'])) {
            $xtpl->parse('your_articles.news.status_note');
        }
```
Thêm xuống dưới
```php
        if ($array_row_i['status'] != 1 and !defined('NV_IS_MODADMIN')) {
            $xtpl->parse('your_articles.news.title_text');
        } else {
            $xtpl->parse('your_articles.news.title_link');
        }
```

### 09/07/2024 Chuyển ckeditor 4 sang 5

> Nếu bạn đọc lần đầu ở đây thì bỏ qua đoạn này, hiện đã có hướng dẫn mới chi tiết hơn ngày 07/10/2025 [tại đây](https://github.com/nukeviet/nukeviet/wiki/Ghi-ch%C3%BA-ph%C3%A1t-tri%E1%BB%83n-NukeViet-5.0#07102025-t%C3%ADch-h%E1%BB%A3p-ckeditor5-phi%C3%AAn-b%E1%BA%A3n-4700-lts) 

**Module comment**   
Nếu giao diện của bạn có themes/ten-theme/js/comment.js thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/c3dcb83c37b205c0caa0b73bc06f9726c36a15f8#diff-ac207ae9e8bf09af3479bebba6ae0ed7174c717d3ce3132abff46b889a4a7e5d)

Nếu giao diện của bạn có themes/ten-theme/modules/comment/main.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/c3dcb83c37b205c0caa0b73bc06f9726c36a15f8#diff-f642c85f1dc1626726f792e59c9149eba8ce45cf08956f13fcf5fa3089ae349b)

**Module users**  
Nếu giao diện của bạn có themes/ten-theme/js/users.js thì tìm trong nó và xóa đoạn   
```js
    // Xử lý các trình soạn thảo
    if ("undefined" != typeof CKEDITOR)
        for (var c in CKEDITOR.instances) $("#" + c).val(CKEDITOR.instances[c].getData());
```

**Module news**  
Nếu giao diện của bạn có themes/ten-theme/modules/news/detail.tpl thì mở nó tìm 
```html
<link href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor/plugins/codesnippet/lib/highlight/styles/github.css" rel="stylesheet">
```
Thay lại thành  
```html
<link href="{ASSETS_STATIC_URL}/js/highlight/github.min.css" rel="stylesheet">
```
Tìm   
```html
<script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor/plugins/codesnippet/lib/highlight/highlight.pack.js"></script>
```
Thay lại thành  
```html
<script type="text/javascript" src="{ASSETS_STATIC_URL}/js/highlight/highlight.min.js"></script>
```

### 18/06/2024 Cập nhật hiển thị ngày tháng module news
Nếu giao diện của bạn có themes/ten-theme/modules/news/search.tpl thì mở nó lên:  
Tìm `dateFormat: "dd.mm.yy",` sửa thành `dateFormat: nv_jsdate_get.replace('yyyy', 'yy'),`

### 17/06/2024 Cập nhật hiển thị ngày tháng module users

> Nội dung này quan trọng, cần làm cẩn thận nếu không website sẽ không đăng kí thành viên, không chỉnh sửa thông tin tài khoản được.

Nếu giao diện của bạn có themes/ten-theme/js/users.js thì:  
Xác định vị trí của hàm `datepickerShow`, bên trong nó tìm `"dd/mm/yy"` sửa thành `nv_jsdate_post.replace('yyyy', 'yy')`

Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì:  

Tìm `date(` thay cách dùng hàm đó thành `nv_u2d_post`:
- Hàm user_register có 2 chỗ
- Hàm user_info có 2 chỗ

Và thay thành `nv_date_format`:
- Hàm `user_welcome` 1 chỗ
- Hàm `nv_memberslist_detail_theme` 1 chỗ

Giống như [ở đây](https://github.com/nukeviet/nukeviet/commit/f9d29b3120ce9353ce86b64d925358302b982cc4#diff-0029cf87b6d4c6d1368b6c50b27835783a9ea5d3261ba918fcf0d55ca9753959)

### 10/06/2024 Cấu hình hiển thị thời gian, tiền tệ và số theo ngôn ngữ.
```sql
DELETE FROM `nv4_config` WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'date_pattern';
DELETE FROM `nv4_config` WHERE `lang` = 'sys' AND `module` = 'site' AND `config_name` = 'time_pattern';
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'region', '');
```

Tìm trong code php `$global_config['date_pattern']` và `$global_config['time_pattern']` nếu có phải xóa nó. Đồng thời chuyển dùng nó sang hàm `nv_date_format` và `nv_time_format`. Ví dụ sửa từ
```php
$xtpl->assign('NV_CURRENTTIME', nv_date($global_config['date_pattern'] . ', ' . $global_config['time_pattern'], NV_CURRENTTIME));
```
Thành
```php
$xtpl->assign('NV_CURRENTTIME', nv_datetime_format(NV_CURRENTTIME, 0, 0));
```

**Thay đổi khi lập trình**

- Nếu viết `nv_date('H:i d/m/Y', $time)` sửa lại thành `nv_datetime_format($time, 1)`
- Nếu viết `nv_date('d/m/Y H:i', $time)` sửa lại thành `nv_datetime_format($time)`
- Nếu viết `nv_date('d/m/Y', $time)` sửa lại thành `nv_date_format(1, $time)`
- Nếu viết `number_format($num)` hoặc `number_format($num, 2, ',', '.')` hoặc tương đương, sửa lại thành `nv_number_format($num)`. Nếu số là dạng số tiền thì dùng hàm `nv_currency_format`
- Thay đổi khi submit một form tìm kiếm, form nhập liệu và xử lý thời gian từ PHP trả về html.

Trong js trước đây viết kiểu

```js
$('.datepicker').datepicker({
    language: '{NV_LANG_INTERFACE}',
    format: 'dd-mm-yyyy', // Hoặc dd/mm/yyyy
    weekStart: 1,
    todayBtn: 'linked',
    autoclose: true,
    todayHighlight: true,
    zIndexOffset: 1000
});
```

Bây giờ không dùng `dd-mm-yyyy` hay `dd/mm/yyyy` nữa mà dùng `nv_jsdate_get` nếu ô đó trong form GET và `nv_jsdate_post` nếu ô đó trong form POST. Lưu ý nếu thư viện JS của bạn định dạng yy thay vì yyyy (giả sử jquery UI datepicker) hãy dùng `nv_jsdate_get.replace('yyyy', 'yy')` hoặc `nv_jsdate_post.replace('yyyy', 'yy')`

Trong php để lấy và xử lý chuỗi ngày tháng submit lên trước đây dùng dạng 
```php
if (preg_match('/^([0-9]{1,2})\-([0-9]{1,2})\-([0-9]{4})$/', $array_search['from'], $m)) {
    $array_search['from'] = mktime(0, 0, 0, intval($m[2]), intval($m[1]), intval($m[3]));
} else {
    $array_search['from'] = 0;
}
if (preg_match('/^([0-9]{1,2})\-([0-9]{1,2})\-([0-9]{4})$/', $array_search['to'], $m)) {
    $array_search['to'] = mktime(23, 59, 59, intval($m[2]), intval($m[1]), intval($m[3]));
} else {
    $array_search['to'] = 0;
}
```

Bây giờ sửa lại thành
```php
$array_search['from'] = nv_d2u_get($array_search['from']);
$array_search['to'] = nv_d2u_get($array_search['to'], 23, 59, 59);
```

Nếu form của bạn phương thức POST hãy thay thế bằng hàm `nv_d2u_post`.

Để xuất ngược lại value cho các thẻ input trước đây viết
```php
$array_search['from'] = empty($array_search['from']) ? '' : nv_date('d-m-Y', $array_search['from']);
$array_search['from'] = empty($array_search['from']) ? '' : nv_date('d/m/Y', $array_search['from']);
```

Bây giờ sửa lại Thành
```php
$array_search['from'] = nv_u2d_get($array_search['from']);
$array_search['from'] = nv_u2d_post($array_search['from']);
```

### 10/06/2024 Icon của các module
```sql
ALTER TABLE `nv4_vi_modules` ADD `icon` VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'Icon' AFTER `keywords`;
ALTER TABLE `nv4_authors_module` ADD `icon` VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'Icon' AFTER `checksum`;

UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-server' WHERE `module`='siteinfo';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-user-gear' WHERE `module`='authors';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-gears' WHERE `module`='settings';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-database' WHERE `module`='database';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-toolbox' WHERE `module`='webtools';
UPDATE `nv4_authors_module` SET `icon`='fa-brands fa-searchengin' WHERE `module`='seotools';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-language' WHERE `module`='language';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-cubes' WHERE `module`='modules';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-palette' WHERE `module`='themes';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-cubes-stacked' WHERE `module`='extensions';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-folder-plus' WHERE `module`='upload';
UPDATE `nv4_authors_module` SET `icon`='fa-solid fa-at' WHERE `module`='emailtemplates';

UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-rectangle-ad' WHERE module_file='banners';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-comments' WHERE module_file='comment';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-phone' WHERE module_file='contact';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-rss' WHERE module_file='feeds';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-cube' WHERE module_file='freecontent';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-bell' WHERE module_file='inform';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-network-wired' WHERE module_file='menu';
UPDATE `nv4_vi_modules` SET `icon`='fa-brands fa-nfc-symbol' WHERE module_file='myapi';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-newspaper' WHERE module_file='news';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-file-pen' WHERE module_file='page';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-magnifying-glass' WHERE module_file='seek';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-chart-simple' WHERE module_file='statistics';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-shield-halved' WHERE module_file='two-step-verification';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-users' WHERE module_file='users';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-square-poll-vertical' WHERE module_file='voting';
UPDATE `nv4_vi_modules` SET `icon`='fa-solid fa-z' WHERE module_file='zalo';
```

### 30/05/2024 Dùng giao diện admin_future để trải nghiệm và test.
Tích hợp plugin get_module_admin_theme.php trước và get_global_admin_theme.php sau.

### 28/05/2024 Thêm các config tạm thời của quản trị
```sql
CREATE TABLE nv4_authors_vars (
  id mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  admin_id int(11) unsigned NOT NULL COMMENT 'ID của quản trị',
  lang varchar(3) NOT NULL DEFAULT 'all' COMMENT 'Ngôn ngữ hoặc tất cả',
  theme varchar(100) NOT NULL DEFAULT '' COMMENT 'Giao diện',
  config_name varchar(60) NOT NULL DEFAULT '' COMMENT 'Khóa cấu hình',
  config_value text NULL DEFAULT NULL COMMENT 'Nội dung cấu hình',
  weight smallint(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Sắp xếp',
  PRIMARY KEY (id),
  KEY admin_id (admin_id),
  KEY lang (lang),
  KEY theme (theme),
  KEY config_name (config_name),
  KEY weight (weight)
) ENGINE=InnoDB COMMENT 'Các config khác của quản trị';
```

### 11/05/2024 Thay đổi hàm nv_setup_data_module
Trước đây trả về `OK_TenModule` hoặc `NO_TenModule` giờ trả về `['success' => 1]` hoặc `['success' => 0]`

### 24/04/2024 Module emailtemplates

> Lưu ý: Nếu site của bạn ảo hóa module users thì bước chạy emailtemplates46.php bên dưới sẽ không chạy được. Cần tự nghiên cứu xử lý phần đó riêng.

Hướng dẫn cập nhật:

- Chép các file includes/plugin/emf_xxx.php và modules/users/hooks/*.php lên server trước.
- Chạy đoạn SQL bên dưới

```sql
INSERT INTO nv4_plugins (pid, plugin_file, plugin_area, plugin_module_name, plugin_module_file, weight) VALUES
(3, 'emf_code_user.php', 'get_email_merge_fields', 'users', 'users', 1),
(4, 'emf_core_author.php', 'get_email_merge_fields', '', '', 2),
(5, 'emf_all.php', 'get_email_merge_fields', '', '', 3)
```

- Vào quản trị dọn dẹp hệ thống để ghi nhận các hook mới.
- Chạy đoạn SQL này:

```
CREATE TABLE nv4_emailtemplates (
  emailid mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  lang varchar(2) NOT NULL DEFAULT '' COMMENT 'Ngôn ngữ',
  module_file varchar(50) NOT NULL DEFAULT '' COMMENT 'Module file của email',
  module_name varchar(50) NOT NULL DEFAULT '' COMMENT 'Module name của email',
  id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'ID mẫu theo module',
  sys_pids varchar(255) NOT NULL DEFAULT '' COMMENT 'Các plugin xử lý dữ liệu của hệ thống',
  pids varchar(255) NOT NULL DEFAULT '' COMMENT 'Các plugin xử lý dữ liệu',
  catid smallint(4) unsigned NOT NULL DEFAULT '0',
  time_add int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Tạo lúc',
  time_update int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Cập nhật lúc',
  send_name varchar(255) NOT NULL DEFAULT '' COMMENT 'Tên người gửi',
  send_email varchar(255) NOT NULL DEFAULT '' COMMENT 'Email người gửi',
  send_cc text NOT NULL COMMENT 'CC Emails',
  send_bcc text NOT NULL COMMENT 'BCC Emails',
  attachments text NOT NULL COMMENT 'Đính kèm',
  is_system tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT 'Của hệ thống hay không',
  is_plaintext tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'Gửi dạng text thuần hay có định dạng',
  is_disabled tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'Đình chỉ gửi mail hay không',
  is_selftemplate tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '1 thì không dùng template của giao diện, 0 thì dùng',
  mailtpl varchar(255) NOT NULL DEFAULT '' COMMENT 'Tên mẫu cứng trong file nếu chọn',
  default_subject varchar(250) NOT NULL DEFAULT '' COMMENT 'Tiêu đề email tất cả các ngôn ngữ',
  default_content mediumtext NOT NULL COMMENT 'Nội dung email tất cả các ngôn ngữ',
  PRIMARY KEY (emailid),
  UNIQUE KEY module_id (lang, module_name, id),
  KEY lang (lang),
  KEY module_file (module_file),
  KEY catid (catid),
  KEY time_add (time_add),
  KEY time_update (time_update)
) ENGINE=InnoDB COMMENT 'Bảng mẫu email';
ALTER TABLE nv4_emailtemplates AUTO_INCREMENT=1001;
CREATE TABLE nv4_emailtemplates_categories (
  catid smallint(4) unsigned NOT NULL AUTO_INCREMENT,
  time_add int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Tạo lúc',
  time_update int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Cập nhật lúc',
  weight smallint(4) unsigned NOT NULL DEFAULT '0' COMMENT 'Sắp thứ tự',
  is_system tinyint(1) unsigned NOT NULL DEFAULT '1',
  status tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '0 ẩn, 1 hiển thị',
  PRIMARY KEY (catid),
  KEY status (status)
) ENGINE=InnoDB COMMENT 'Bảng danh mục mẫu email';
ALTER TABLE nv4_emailtemplates_categories AUTO_INCREMENT=101;

# Chạy nếu có tiếng Việt
ALTER TABLE nv4_emailtemplates
ADD vi_title varchar(250) NOT NULL DEFAULT '',
ADD vi_subject varchar(250) NOT NULL DEFAULT '',
ADD vi_content mediumtext NOT NULL,
ADD INDEX vi_title (vi_title(191));
ALTER TABLE nv4_emailtemplates_categories
ADD vi_title varchar(250) NOT NULL,
ADD UNIQUE vi_title (vi_title(191));

# Chạy nếu có tiếng Anh
ALTER TABLE nv4_emailtemplates
ADD en_title varchar(250) NOT NULL DEFAULT '',
ADD en_subject varchar(250) NOT NULL DEFAULT '',
ADD en_content mediumtext NOT NULL,
ADD INDEX en_title (en_title(191));
ALTER TABLE nv4_emailtemplates_categories
ADD en_title varchar(250) NOT NULL,
ADD UNIQUE en_title (en_title(191));
```

- Import CSDL từ [[ file này | /emailtemplates46/vi_en.sql ]] nếu có tiếng Anh, từ [[ file này | /emailtemplates46/vi.sql ]] nếu chỉ có tiếng Việt
- Upload các thư mục/file này lên server:

```
modules/news/language/email_*.php
modules/news/Shared/Emails.php
modules/two-step-verification/language/email_*.php
modules/users/language/email_*.php
modules/users/Shared/*
includes/vendor/vinades/nukeviet/Template/Email/*
```

- Tạo và chạy qua https file [[ emailtemplates46.php | /emailtemplates46/emailtemplates46.php ]] tại thư mục gốc của website để cài đặt các mẫu email của module. Khi cuối cùng của kết quả hiển thị có chữ `Xong!` là hoàn tất. Nhớ xóa emailtemplates46.php và emailtemplates46.txt khi hoàn tất.
- Upload code tất cả các file thay đổi.
- Chạy SQL này

```sql
INSERT INTO nv4_authors_module (mid, module, lang_key, weight, act_1, act_2, act_3, checksum) VALUES (12, 'emailtemplates', 'mod_emailtemplates', 12, 1, 1, 0, '');
```

- Dọn dẹp hệ thống

### 18/04/2024 Xem email phụ là phiên bản của email chính
```
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'email_plus_equivalent', '1');
```

### 04/04/2024 Thời gian kiểm tra xác thực API
```
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'api_check_time', '5');
```
Hãy thực hiện theo thứ tự sau để đảm bảo API hoạt động thông suốt:
- Chạy SQL trên
- Dọn dẹp hệ thống
- Upload code thay đổi (file api.php)

### 31/03/2024 CKEditor 5 Classic

- Thêm vào style.css của giao diện đoạn CSS như [ở đây](https://github.com/nukeviet/nukeviet45-ckeditor5-classic/blob/main/contents.css)
- Vào cấu hình => Thiết lập an ninh thêm `mark` vào ô **Mã HTML được chấp nhận sử dụng trong hệ thống**

### 08/03/2024 Hỗ trợ chọn layout cho chuyên mục module news
```sql
ALTER TABLE `nv4_vi_news_cat` ADD layout_func varchar(100) NOT NULL DEFAULT '' COMMENT 'Layout khi xem chuyên mục' AFTER ad_block_cat;
```

Chú ý chạy SQL trên cho tất cả module ảo và ngôn ngữ khác.

### 06/03/2024 Thêm quản lý tiêu đề Permissions-Policy
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_pp', 'accelerometer=(self), autoplay=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), camera=(self), display-capture=(self), encrypted-media=(self), fullscreen=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), gamepad=(self), geolocation=(self), gyroscope=(self), hid=(self), identity-credentials-get=(self), idle-detection=(self), local-fonts=(self), magnetometer=(self), microphone=(self), midi=(self), otp-credentials=(self), payment=(self), picture-in-picture=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), publickey-credentials-get=(self), screen-wake-lock=(self), serial=(self), storage-access=(self), usb=(self), web-share=(self), window-management=(self), xr-spatial-tracking=(self)');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_pp_act', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_fp', 'accelerometer \'self\'; autoplay \'self\' https://youtube.com https://www.youtube.com; camera \'self\'; display-capture \'self\'; encrypted-media \'self\'; fullscreen \'self\' https://youtube.com https://www.youtube.com; gamepad \'self\'; geolocation \'self\'; gyroscope \'self\'; hid \'self\'; identity-credentials-get \'self\'; idle-detection \'self\'; local-fonts \'self\'; magnetometer \'self\'; microphone \'self\'; midi \'self\'; otp-credentials \'self\'; payment \'self\'; picture-in-picture \'self\' https://youtube.com https://www.youtube.com; publickey-credentials-get \'self\'; screen-wake-lock \'self\'; serial \'self\'; storage-access \'self\'; usb \'self\'; web-share \'self\'; window-management \'self\'; xr-spatial-tracking \'self\'');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_fp_act', '1');
```

### 22/02/2024 Thêm iframe live.com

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
figure.avatar figcaption
```

Thêm xuống dưới khối đó:

```css

.nv-docviewer {
    margin-bottom: 8px;
}
```

### 05/01/2024 Cho phép khai báo phiên bản ngôn ngữ của bài viết
```sql
ALTER TABLE `nv4_vi_news_detail` ADD COLUMN `localization` TEXT NULL DEFAULT NULL AFTER `group_view`;
```
### 18/12/2023: api.php: Chấp nhận dạng GET của các biến language, module, action
- Nếu dùng Apache: Mở file rootdir/.htaccess, tìm đến:
```conf
<IfModule mod_rewrite.c>
```
Thêm lên trên:
```conf
<IfModule mod_negotiation.c>
  Options -MultiViews
</IfModule>
```
```conf
RewriteRule ^(.*?)sitemap\-([a-z]{2})\.([a-zA-Z0-9-]+)\.([a-zA-Z0-9-]+)\.xml$ index.php?language=$2&nv=$3&op=sitemap/$4 [L]
```
Thêm xuống dưới:
```conf
  RewriteRule ^(.*?)api\/(en|fr|vi)\/([a-zA-Z0-9]+)\/([a-zA-Z0-9]+)\/?$ api.php?language=$2&module=$3&action=$4 [L]
  RewriteRule ^(.*?)api\/(en|fr|vi)\/([a-zA-Z0-9]+)\/?$ api.php?language=$2&action=$3 [L]
  RewriteRule ^(.*?)api\/([a-zA-Z0-9]+)\/([a-zA-Z0-9]+)\/?$ api.php?module=$2&action=$3 [L]
  RewriteRule ^(.*?)api\/([a-zA-Z0-9]+)\/?$ api.php?action=$2 [L]
```
- Nếu sử dụng IIS, mở file web.conf, tìm đến sector `<rules></rules>` và thêm vào bên trong:
```conf
        <rule name="nv_rule_7">
          <match url="^(.*?)api\/(en|fr|vi)\/([a-zA-Z0-9]+)\/([a-zA-Z0-9]+)\/?$" ignoreCase="false"/>
          <action type="Rewrite" url="api.php?language={R:2}&amp;module={R:3}&amp;action={R:4}" appendQueryString="false"/>
        </rule>
        <rule name="nv_rule_8">
          <match url="^(.*?)api\/(en|fr|vi)\/([a-zA-Z0-9]+)\/?$" ignoreCase="false"/>
          <action type="Rewrite" url="api.php?language={R:2}&amp;action={R:3}" appendQueryString="false"/>
        </rule>
        <rule name="nv_rule_9">
          <match url="^(.*?)api\/([a-zA-Z0-9]+)\/([a-zA-Z0-9]+)\/?$" ignoreCase="false"/>
          <action type="Rewrite" url="api.php?module={R:2}&amp;action={R:3}" appendQueryString="false"/>
        </rule>
        <rule name="nv_rule_10">
          <match url="^(.*?)api\/([a-zA-Z0-9]+)\/?$" ignoreCase="false"/>
          <action type="Rewrite" url="api.php?action={R:2}" appendQueryString="false"/>
        </rule>
```
Trong đó tên của rule (nv_rule_8, nv_rule_9, nv_rule_10) là nv_rule_... (... là số tiếp theo của rule cuối cùng)
- Nếu dùng Nginx, mở file cấu hình của site, tìm đến:
```conf
rewrite ^/sitemap\-([a-z]+)\.([a-zA-Z0-9\-]+)\.([a-zA-Z0-9\-]+)\.xml$ /index.php?language=$1&nv=$2&op=sitemap/$3 last;
```
Thêm xuống dưới:
```conf
        rewrite ^/api\/(en|fr|vi)\/([a-zA-Z0-9]+)\/([a-zA-Z0-9]+)\/?$ api.php?language=$1&module=$2&action=$3 last;
        rewrite ^/api\/(en|fr|vi)\/([a-zA-Z0-9]+)\/?$ api.php?language=$1&action=$2 last;
        rewrite ^/api\/([a-zA-Z0-9]+)\/([a-zA-Z0-9]+)\/?$ api.php?module=$1&action=$2 last;
        rewrite ^/api\/([a-zA-Z0-9]+)\/?$ api.php?action=$1 last;
```
### 13/12/2024 Kiểm tra tính hợp lệ của biểu mẫu trước khi kiểm tra captcha (Add banner form)
- themes/tên_theme/js/banners.js (nếu có), thêm function `afSubmit_precheck` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/95cce727409eaa892f24571da33f9264ef23f637/themes/default/js/banners.js#L10-L41), sửa lại function `afSubmit` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/95cce727409eaa892f24571da33f9264ef23f637/themes/default/js/banners.js#L43-L69)
- themes/tên_theme/modules/banners/addads.tpl (nếu có), tìm đến:
```html
<form id="frm" action="{FORM_ACTION}" method="post" enctype="multipart/form-data" role="form" class="form-horizontal" data-toggle="afSubmit"<!-- BEGIN: captcha --> data-captcha="captcha"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Thay bằng:
```html
<form id="frm" action="{FORM_ACTION}" method="post" enctype="multipart/form-data" role="form" class="form-horizontal" data-toggle="afSubmit" data-precheck="afSubmit_precheck"<!-- BEGIN: captcha --> data-captcha="captcha"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
### 12/12/2024 Kiểm tra tính hợp lệ của biểu mẫu trước khi kiểm tra captcha (NewSendMail form)
- themes/tên_theme/js/news.js (nếu có), thêm function `newsSendMail_precheck` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/977be92236f181ab9b4b0b3a6d3c1db0afe498cf/themes/default/js/news.js#L149-L195), sửa lại function `newsSendMail` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/977be92236f181ab9b4b0b3a6d3c1db0afe498cf/themes/default/js/news.js#L197-L214)
- themes/tên_theme/modules/news/sendmail.tpl (nếu có), tìm đến:
```html
<form id="sendmailForm" action="{SENDMAIL.action}" method="post" class="margin-lg" role="form" data-toggle="newsSendMail" <!-- BEGIN: captcha --> data-captcha="nv_seccode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Thay bằng:
```html
<form id="sendmailForm" action="{SENDMAIL.action}" method="post" class="margin-lg" role="form" data-toggle="newsSendMail" data-precheck="newsSendMail_precheck" <!-- BEGIN: captcha --> data-captcha="nv_seccode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```

### 12/12/2024 Kiểm tra tính hợp lệ của biểu mẫu trước khi kiểm tra captcha (Comment form)
- themes/tên_theme/js/comment.js (nếu có), tìm và xóa:
```js
        // Comment form submit button
        commentform.on('submit', function() {
            return commFormSubmit(this)
        });
```
- themes/tên_theme/modules/comment/main.tpl (nếu có), tìm đến:
```html
        <form method="post" role="form" target="submitcommentarea" action="{FORM_ACTION}" autocomplete="off" novalidate data-gfxnum="{GFX_NUM}" data-editor="{EDITOR_COMM}" {ENCTYPE}<!-- BEGIN: captcha --> data-captcha="code"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Thay bằng:
```html
        <form method="post" role="form" target="submitcommentarea" action="{FORM_ACTION}" data-precheck="commFormSubmit" autocomplete="off" novalidate data-gfxnum="{GFX_NUM}" data-editor="{EDITOR_COMM}" {ENCTYPE}<!-- BEGIN: captcha --> data-captcha="code"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
### 12/12/2024 Kiểm tra tính hợp lệ của biểu mẫu trước khi kiểm tra captcha (User login form)
- themes/tên_theme/js/users.js (nếu có), thêm function `login_form_precheck` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/f8f86ae8e6bc8cc454405080bc955763296ef391/themes/default/js/users.js#L212-L227), sửa lại function `login_validForm` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/f8f86ae8e6bc8cc454405080bc955763296ef391/themes/default/js/users.js#L229-L284)
- themes/tên_theme/modules/users/login_form.tpl (nếu có), tìm đến:
```html
<form action="{USER_LOGIN}" method="post" data-toggle="userLogin" autocomplete="off" novalidate<!-- BEGIN: captcha --> data-captcha="nv_seccode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Thay bằng:
```html
<form action="{USER_LOGIN}" method="post" data-toggle="userLogin" data-precheck="login_form_precheck" autocomplete="off" novalidate<!-- BEGIN: captcha --> data-captcha="nv_seccode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
### 12/12/2024 Kiểm tra tính hợp lệ của biểu mẫu trước khi kiểm tra captcha (User register form)
- themes/tên_theme/js/users.js (nếu có), thêm function `reg_form_precheck` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/e54708b5b15f2c1622a0f4e2842b2dd1c52c0107/themes/default/js/users.js#L274-L293), sửa lại function `reg_validForm` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/e54708b5b15f2c1622a0f4e2842b2dd1c52c0107/themes/default/js/users.js#L295-L339)
- themes/tên_theme/modules/users/register_form.tpl (nếu có), tìm đến:
```html
<form class="user-reg-form" action="{USER_REGISTER}" method="post" data-toggle="reg_validForm" autocomplete="off" novalidate<!-- BEGIN: reg_captcha --> data-captcha="nv_seccode"<!-- END: reg_captcha --><!-- BEGIN: reg_recaptcha --> data-recaptcha2="1"<!-- END: reg_recaptcha --><!-- BEGIN: reg_recaptcha3 --> data-recaptcha3="1"<!-- END: reg_recaptcha3 -->>
```
Thay bằng:
```html
<form class="user-reg-form" action="{USER_REGISTER}" method="post" data-toggle="reg_validForm" data-precheck="reg_form_precheck" autocomplete="off" novalidate<!-- BEGIN: reg_captcha --> data-captcha="nv_seccode"<!-- END: reg_captcha --><!-- BEGIN: reg_recaptcha --> data-recaptcha2="1"<!-- END: reg_recaptcha --><!-- BEGIN: reg_recaptcha3 --> data-recaptcha3="1"<!-- END: reg_recaptcha3 -->>
```
### 12/12/2023: Kiểm tra tính hợp lệ của biểu mẫu trước khi kiểm tra captcha (Feedback form)
- themes/tên_theme/js/contact.js (nếu có), thêm function `feedback_precheck` giống [ở đây](https://github.com/nukeviet/nukeviet/blob/6c1405ebb894902b4310abb37f3d62bea9081398/themes/default/js/contact.js#L46-L61), sửa lại function `nv_validForm` giống[ở đây](https://github.com/nukeviet/nukeviet/blob/6c1405ebb894902b4310abb37f3d62bea9081398/themes/default/js/contact.js#L63-L106)
- themes/tên_theme/modules/contact/form.tpl (nếu có), tìm đến:
```html
    <form method="post" action="{ACTION_FILE}" data-toggle="feedback" novalidate<!-- BEGIN: captcha --> data-captcha="fcode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Thay bằng:
```html
    <form method="post" action="{ACTION_FILE}" data-toggle="feedback" data-precheck="feedback_precheck" novalidate<!-- BEGIN: captcha --> data-captcha="fcode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```

### 09/12/2023 Thêm thời gian hết hạn quyền quản trị
```sql
ALTER TABLE `nv4_authors` ADD COLUMN `lev_expired` INT(11) UNSIGNED NOT NULL DEFAULT 0 AFTER `lev`;
ALTER TABLE `nv4_authors` ADD COLUMN `after_exp_action` MEDIUMTEXT NULL DEFAULT NULL AFTER `lev_expired`;
INSERT INTO `nv4_cronjobs` (`start_time`, `inter_val`, `inter_val_type`, `run_file`, `run_func`, `params`, `del`, `is_sys`, `act`, `last_time`, `last_result`, `vi_cron_name`) VALUES (1701774543, 60, 0, 'expadmin_handling.php', 'cron_expadmin_handling', '', 0, 1, 1, 0, 0, 'Xử lý admin quá hạn');
```
### 09/12/2023 Cho phép truy cập vào các tập tin ngôn ngữ của admin mà không cần phải từ khu vực quản trị
Mở tất cả các file ngôn ngữ có tên gọi bắt đầu bằng `admin_` trong các thư mục `inludes/language/en`, `inludes/language/vi`, `inludes/language/fr`, tìm đến:
```php
if (!defined('NV_ADMIN') or !defined('NV_MAINFILE')) {
```
Thay bằng:
```php
if (!defined('NV_MAINFILE')) {
```
### 05/12/2023 Nâng cấp tính năng tạo mục lục bài viết tự động
- themes/tên_theme/js/news.js, tìm đến:
```js
            }).tooltip({title: 'Link is copied to clipboard!', placement: 'top', container: 'body', trigger: 'hover focus', animation: false});
```
Thay bằng:
```js
            }).tooltip({title: $('#navigation').data('copied'), placement: 'top', container: 'body', trigger: 'hover focus', animation: false});
```
- themes/tên_theme/modules/news/detail.tpl, tìm đến:
```html
        <div id="navigation" class="navigation-cont auto_nav{DETAIL.auto_nav}">
```
Thay bằng:
```html
        <div id="navigation" class="navigation-cont auto_nav{DETAIL.auto_nav}" data-copied="{LANG.link_copied}">
```
### 04/12/2023 Quản lý Lời chào trong email
1. tìm và xóa trong các file ngôn ngữ tiếng Anh: `<br />Site administration`, `<br />Administrator`, `<br />Administration site`, `<br />Site Admin` (Nếu trước các cụm từ này còn <br /> thì xóa luôn nó)
1. Tìm và xóa trong các file ngô ngữ tiếng Pháp: `<br />Administration du site`, `<br />Administrator`, `<br />Site Administration`, `<br />Site d\'administration` (Nếu trước các cụm từ này còn <br /> thì xóa luôn nó)
1. Tìm và xóa trong các file ngô ngữ tiếng Việt: `<br />Ban quản trị website`, `<br />Quản trị site` (Nếu trước các cụm từ này còn <br /> thì xóa luôn nó)
1. Tìm và thay thế trong các file ngôn ngữ tiếng Anh: `Hello, %1$s!` => `%1$s`, `Hello %1$s,` => `%1$s`, `Hi %1$s,` => `%1$s`
1. Tìm và thay thế trong các file ngôn ngữ tiếng Pháp: `Salut, %1$s!` => `%1$s`, `Bonjour %1$s,` => `%1$s`, `Hello %1$s,` => `%1$s`, `Hi %1$s,` => `%1$s`
1. Tìm và thay thế trong các file ngôn ngữ tiếng Việt: `Xin chào, %1$s!` => `%1$s`, `Xin chào %1$s,` => `%1$s`
1. Tìm đến khu vực gửi mail bằng từ khóa là key ngôn ngữ đã sửa ở mục 4, 5 và 6 sẽ thấy dạng tương tự như:
```php
$mail_message = $nv_Lang->getModule('key', $full_name,...);
```
Thay `$full_name` bằng `$greeting`. Thêm lên phía trên dòng này:
```php
$greeting = greeting_for_user_create($username, $first_name, $last_name, $gender, $userlang);
```
Trong đó các tham số `$username`, `$first_name`, `$last_name`, `$gender`, `$userlang` phải được xác định từ trước (Tên của các tham số này có thể khác nhau, tùy vào từng trường hợp).

### 03/12/2023 Nâng cấp tính năng tạo mục lục bài viết tự động
- themes/tên_theme/css/news.css, tìm đến:
```css
ol.navigation {
    list-style-type: upper-roman;
    padding-left:10px;
    margin-left:10px;
}

ol.sub-navigation {
    list-style-type: decimal;
    padding-left:20px;
    margin-top: 7px;
}

ol.navigation a {
    font-size: 14px;
    outline: none;
}

ol.navigation > li > a {
    font-weight: 600;
}

ol.navigation li:not(:last-child) {
    margin-bottom: 7px;
}

h2[data-id], h3[data-id] {
    cursor: pointer;
}
```
Thay bằng:
```css
ol.navigation {
    list-style-type: upper-roman;
    padding-left:15px;
    margin-left:0;
    margin-bottom: 0;
}

.auto_nav2 ol.navigation {
    list-style-type:disc !important;
}

.auto_nav3 ol.navigation {
    list-style-type:none !important;
    padding-left:0 !important;
}

ol.sub-navigation {
    list-style-type: decimal;
    padding-left:15px;
    margin-top: 7px;
}

.auto_nav2 ol.sub-navigation {
    list-style-type:circle !important;
}

.auto_nav3 ol.sub-navigation {
    list-style-type:none !important;
    padding-left:0 !important;
}

ol.navigation a {
    font-size: 14px;
    outline: none;
}

ol.navigation > li > a {
    font-weight: 600;
}

ol.navigation li:not(:last-child) {
    margin-bottom: 7px;
}

h2[data-id], h3[data-id] {
    margin-top: 15px !important;
    margin-bottom: 12px !important;
}

h2[data-id] .btns, h3[data-id] .btns {
    float: right;
    margin-left: 4px;
}

h2[data-id] button, h3[data-id] button {
    border: 0;
    padding: 0;
    cursor: pointer;
    background: 0 0;
    appearance: none;
    font-size: 16px;
    font-weight: 700;
    line-height: 1;
    color: #000;
    text-shadow: 0 1px 0 #fff;
    opacity: .2;
}

h2[data-id] button:not(:last-child), h3[data-id] button:not(:last-child) {
    margin-right: 4px;
}

h2[data-id] button:hover,
h2[data-id] button:focus,
h3[data-id] button:hover,
h3[data-id] button:focus {
    opacity: 1;
}
```
- themes/tên_theme,/js/news.js, tìm đến:
```js
    // Mục lục bài viết
    $('a[data-scroll-to]').on('click', function(e) {
        e.preventDefault;
        var id = $(this).data('scroll-to');
        $("html, body").animate({
            scrollTop: $('[data-id=' + id + ']').offset().top
        }, 800);
    });
    $('h2[data-id], h3[data-id]').on('click', function() {
        $("html, body").animate({
            scrollTop: $('#navigation').offset().top
        }, 800);
    });
```
Thay bằng:
```js
    // Mục lục bài viết
    if ($('#navigation').length) {
        $('a[data-scroll-to]').on('click', function(e) {
            e.preventDefault;
            var id = $(this).data('scroll-to');
            $("html, body").animate({
                scrollTop: $('[data-id=' + id + ']').offset().top
            }, 800);
        });
        $('h2[data-id] button.gonav, h3[data-id] button.gonav').on('click', function() {
            $("html, body").animate({
                scrollTop: $('#navigation').offset().top
            }, 800);
        });
        var clipboard = new ClipboardJS('[data-clipboard-text]');
        clipboard.on('success', function(e) {
            $(e.trigger).on('hidden.bs.tooltip', function() {
                setTimeout(function() {
                    $(e.trigger).tooltip('destroy');
                })
            }).tooltip({title: 'Link is copied to clipboard!', placement: 'top', container: 'body', trigger: 'hover focus', animation: false});
            $(e.trigger).tooltip('show');
        });
        var match = /[\?\&]ml\=([a-zA-Z0-9\-]+)/i.exec(window.location);
        if (match != null && match[1] && $('[data-id="' + match[1] + '"]').length) {
            $("html, body").animate({
                scrollTop: $('[data-id=' + match[1] + ']').offset().top
            }, 800);
        }
    }
```
- themes/tên_theme/modules/news/detail.tpl, tìm đến:
```html
        <!-- BEGIN: navigation -->
        <div id="navigation" class="navigation-cont">
```
Thay bằng:
```html
        <!-- BEGIN: navigation -->
        <script type="text/javascript" src="{ASSETS_STATIC_URL}/js/clipboard/clipboard.min.js"></script>
        <div id="navigation" class="navigation-cont auto_nav{DETAIL.auto_nav}">
```
Tìm đến:
```html
<a href="#" data-scroll-to="{NAVIGATION.1}">{NAVIGATION.0}</a>
```
Thay bằng:
```html
<a href="#" data-scroll-to="{NAVIGATION.1}" data-location="{NAVIGATION.2}">{NAVIGATION.0}</a>
```
Tìm đến:
```html
<a href="#" data-scroll-to="{SUBNAVIGATION.1}">{SUBNAVIGATION.0}</a>
```
Thay bằng:
```html
<a href="#" data-scroll-to="{SUBNAVIGATION.1}" data-location="{SUBNAVIGATION.2}">{SUBNAVIGATION.0}</a>
```
### 29/11/2023 Thêm tính năng Tắt xác thực 2 bước khi mất điện thoại
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'remove_2step_method', '0');
```
themes\tên_theme\js\users.js (nếu có), tìm đến:
```js
            } else if (d.status == "2step") {
```
Thêm lên trên:
```js
            } else if (d.status == 'remove2step') {
                window.location.href = d.input
```
Tìm đến:
```js
                $('.loginstep1, .loginstep2, .loginCaptcha', a).toggleClass('hidden');
```
Thay bằng:
```js
                $('[name=cant_do_2step]', a).on('change', function() {
                    if ($(this).is(':checked')) {
                        $('.loginstep2,.loginstep3', a).addClass('hidden');
                    } else {
                        $('.loginstep2', a).removeClass('hidden');
                    }
                });
                $('.loginstep1, .loginstep2, .cant_do_2step, .loginCaptcha', a).toggleClass('hidden');
```
Tìm đến:
```js
function changemail_validForm(a) {
```
Thêm lên trên:
```js
function remove2step_submit(a) {
    $(".has-error", a).removeClass("has-error");
    var c = 0,
        b = [];
    $(a).find(".required").each(function() {
        $(this).val(trim(strip_tags($(this).val())));
        if (!validCheck(this)) return c++, $(".tooltip-current", a).removeClass("tooltip-current"), $(this).addClass("tooltip-current").attr("data-current-mess", $(this).attr("data-mess")), validErrorShow(this), !1
    });
    c || (b.type = $(a).prop("method"), b.url = $(a).prop("action"), b.data = $(a).serialize(), formErrorHidden(a), $(a).find("input,button").prop("disabled", !0), $.ajax({
        type: b.type,
        cache: !1,
        url: b.url,
        data: b.data,
        dataType: "json",
        success: function(d) {
            if (d.status == "error") {
                if ("undefined" != typeof d.redirect && "" != d.redirect) {
                    $(".nv-info", a).html('<a href="' + d.redirect + '">' + d.mess + '<span class="load-bar"></span></a>').removeClass("error").removeClass("info").addClass("success").show();
                    $(".form-detail", a).hide();
                    setTimeout(function() {
                        window.location.href = d.redirect
                    }, 5E3)
                } else {
                    $("input,button", a).not("[type=submit]").prop("disabled", !1);
                    $(".tooltip-current", a).removeClass("tooltip-current");
                    ("" != d.input && $("[name=\"" + d.input + "\"]:visible", a).length) ? $(a).find("[name=\"" + d.input + "\"]:visible").each(function() {
                        $(this).addClass("tooltip-current").attr("data-current-mess", d.mess);
                        validErrorShow(this)
                    }): $(".nv-info", a).html(d.mess).removeClass("success").removeClass("info").addClass("error").show();
                    setTimeout(function() {
                        $("[type=submit]", a).prop("disabled", !1)
                    }, 1E3)
                }
            } else if (d.status == "OK") {
                $(".nv-info", a).html('<a href="' + d.redirect + '">' + d.mess + '<span class="load-bar"></span></a>').removeClass("error").removeClass("info").addClass("success").show();
                $(".form-detail", a).hide();
                setTimeout(function() {
                    window.location.href = d.redirect
                }, 5E3)
            } else if (d.status == "failed") {
                $(".nv-info", a).html('<a href="' + d.redirect + '">' + d.mess + '<span class="load-bar"></span></a>').removeClass("success").removeClass("info").addClass("error").show();
                $(".form-detail", a).hide();
                setTimeout(function() {
                    window.location.href = d.redirect
                }, 5E3)
            } else if (d.status == "step2") {
                $('[name=email_sent]', a).val(1);
                $("input,button", a).not("[type=submit]").prop("disabled", !1);
                $(".step1", a).hide(), $(".step2", a).show();
                $(".nv-info", a).html(d.mess).removeClass("error").removeClass("success").addClass("info").show();
                setTimeout(function() {
                    $("[type=submit]", a).prop("disabled", !1)
                }, 1E3)
            }
        }
    }));
    return !1
}

```
Tìm đến:
```js
    $('body').on('click', '[data-toggle=validReset]', function(e) {
```
Thêm lên trên:
```js
    $('body').on('submit', '#remove2step', function(e) {
        e.preventDefault();
        return remove2step_submit(this)
    });

```
themes\tên_theme\modules\users\login_form.tpl (nếu có), tìm đến:
```html
        <div class="form-group loginstep3 hidden">
...
        </div>
```
Thêm xuống dưới:
```html
        <div class="form-group text-center cant_do_2step hidden">
            <label class="check-box small"><input type="checkbox" name="cant_do_2step" id="cant_do_2step" value="1" style="margin-top:0"> {GLANG.cant_do_2step}</label>
        </div>
```

Nếu giao diện của bạn có themes\tên_theme\modules\users thì chép themes\default\modules\users\r2s.tpl sang themes\tên_theme\modules\users\r2s.tpl sau đó chỉnh sửa cho phù hợp

- Vào khu vực quản lý modules => Danh sách các function thuộc module “Tài khoản người dùng” (https://tên_site.com/admin/index.php?language=vi&nv=modules&op=show&mod=users) để hệ thống nhận diện function "r2s".
- Vào khu vực Thiết lập layout để thiết lập cho function Tài khoản người dùng=>R2s (left-main)

### 16/11/2023 Cập nhật module Zalo
```sql
ALTER TABLE `nv4_zalo_followers` ADD COLUMN `is_sensitive` TINYINT(1) NOT NULL DEFAULT 0 AFTER `display_name`;
```

### 18/09/2023 Thêm tùy chọn "Ghi từng lỗi vào một tệp riêng"
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'error_separate_file', '0');
```
### 30/08/2023 Cập nhật module Inform
```sql
ALTER TABLE `nv4_users_info` ADD COLUMN `inform` CHAR(30) NOT NULL DEFAULT '' AFTER `userid`;
```
### 20/07/2023 Thay đổi cách quản lý ngôn ngữ bằng class Language
```sql
ALTER TABLE `nv4_language` ADD COLUMN `weight` SMALLINT(4) UNSIGNED NOT NULL DEFAULT 0 AFTER `lang_key`;
```
1. Tìm và thay thế trong các file PHP không phải trong các thư mục language:

Từ:
```php
sprintf($lang_global['xxx'], $a, $b,...)
```
thành:
```php
$nv_Lang->getGlobal('xxx', $a, $b,...)
```
Từ:
```php
sprintf($lang_module['xxx'], $a, $b,...)
```
thành:
```php
$nv_Lang->getModule('xxx', $a, $b,...)
```
Từ:
```php
$xtpl->assign('GLANG', $lang_global);
```
thành:
```php
$xtpl->assign('GLANG', \NukeViet\Core\Language::$lang_global);
```
Từ:
```php
$xtpl->assign('LANG', $lang_module);
```
thành (nếu như ngôn ngữ sử dụng là ngôn ngữ của module hiện tại):
```php
$xtpl->assign('LANG', \NukeViet\Core\Language::$lang_module);
```
hoặc (nếu như ngôn ngữ sử dụng là ngôn ngữ của module khác module hiện tại):
```php
$xtpl->assign('LANG', \NukeViet\Core\Language::$tmplang_module);
```
Xem ví dụ [ở đây.](https://github.com/nukeviet/nukeviet/blob/c7bcd47ac6c50a61f28007ff853a03b7e3e1a21c/modules/users/blocks/global.login.php#L42-L47).

Từ:
```php
isset($lang_module['xxx'])
```
Thành:
```php
$nv_Lang->existsModule('xxx')
```
Từ:
```php
isset($lang_global['xxx'])
```
Thành:
```php
$nv_Lang->existsGlobal('xxx')
```
Từ:
```php
$lang_module['xxx'] = 'yyy'
```
Thành:
```php
$nv_Lang->setModule('xxx', 'yyy')
```
Từ:
```php
$lang_global['xxx'] = 'yyy'
```
Thành:
```php
$nv_Lang->setGlobal('xxx', 'yyy')
```
Từ:
```php
$lang_global['xxx']
```
thành:
```php
$nv_Lang->getGlobal('xxx')
```
Từ:
```php
$lang_module['xxx']
```
thành:
```php
$nv_Lang->getModule('xxx')
```
Từ
```php
global ...$lang_global/$lang_module
```
Thành:
```php
global ...$nv_Lang
```

2. Tìm ở trong các thư mục blocks:
```php
function xyz(...$lang_block)
```
Xóa tham số `$lang_block`. Nếu ở trong function đó có sử dụng $lang_block:
Tìm:
```php
$lang_block['xyz']
```
Thay bằng:
```php
$nv_Lang->getModule('xyz')
```
Và thêm vào dòng global `$nv_Lang`

3. Để load tạm thời các biến ngôn ngữ của một module khác:
- Nếu module chỉ dành cho ACP (Nằm trong thư mục admin):
```php
$nv_Lang->loadModule($ten_module_khac, true, true);
```
- Nếu module cho cả ngoài site (Nằm trong thư mục modules):
```php
$nv_Lang->loadModule($ten_module_khac, false, true);
```
Sau khi xử lý xong, cần xóa các biến ngôn ngữ tạm thời đó:
```php
$nv_Lang->changeLang();
```

4. Để load tạm thời các biến ngôn ngữ của một ngôn ngữ khác:
```php
$nv_Lang->loadFile('đường_dẫn_đến_file_ngôn_ngữ_cần_load', true);
```
Sau khi xử lý xong, cần xóa các biến ngôn ngữ tạm thời đó:
```php
$nv_Lang->changeLang();
```
5. Gộp tất cả các file ngôn ngữ kiểu như: modules/tên_module/language/en.php, modules/tên_module/language/admin_en.php, modules/tên_module/language/block..._en.php vào một file duy nhất modules/tên_module/language/en.php với tên biến là $lang_module

### 08/07/2023 [Cải thiện việc dùng chung các file TPL của module](https://github.com/nukeviet/nukeviet/commit/a470f230e72c22a74a02921e1c9b5985e3ca4489)
Tìm kiếm theo kiểu Regular Experssion trong thư mục modules:
```php
new XTemplate\(([^,]+), NV_ROOTDIR \. '\/themes\/' \. \$module_info\['template'\] \. '\/modules\/' \. \$module_info\['module_theme'\]\)
```
Thay thế tự động bằng:
```php
new XTemplate($1, get_module_tpl_dir($1))
```

### 07/07/2023 [Tạo cache danh sách các file trong thư mục modules và themes](https://github.com/nukeviet/nukeviet/commit/5d85bf212502b8fcea0d0ce710a76718cc70d95c)
Tìm kiếm:
```php
file_exists(NV_ROOTDIR . '/themes
```
Thay `file_exists` bằng `theme_file_exists`. Đường dẫn file cần kiểm tra không nhất thiết phải chứa `NV_ROOTDIR . '/themes/'`

Tìm kiếm:
```php
file_exists(NV_ROOTDIR . '/modules
```
Thay `file_exists` bằng `module_file_exists`. Đường dẫn file cần kiểm tra không nhất thiết phải chứa `NV_ROOTDIR . '/modules/'`

Chú ý:
- Khi thêm/xóa file trong các thư mục modules hoặc themes cần vào xóa cache
- Không nên áp dụng `module_file_exists`, `theme_file_exists` để kiểm tra các file được thêm hoặc xóa tức thì.
 
### 22/06/2023 Không cho kiểm tra lại captcha khi xác thực 2 bước
Mở file themes/tên_theme/js/users.js, function login_validForm, tìm đến:
```js
            } else {
                $("input,button", a).prop("disabled", !1);
                $('.loginstep1, .loginstep2, .loginCaptcha', a).toggleClass('hidden');
            }
```
Thay bằng:
```js
            } else if (d.status == "2step") {
                $(a).removeAttr('data-captcha data-recaptcha2 data-recaptcha3');
                $("input,button", a).prop("disabled", !1);
                $('[data-toggle=validReset]', a).on('click', function(e) {
                    e.preventDefault();
                    location.reload()
                });
                $('.loginstep1, .loginstep2, .loginCaptcha', a).toggleClass('hidden');
            }
```
###  20/06/2023 Giải quyết vấn đề ngôn ngữ trong gửi mail 
Tạo và cho chạy file db_update.php ở thư mục gốc với nội dung:
```php
<?php
define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));
require NV_ROOTDIR . '/includes/mainfile.php';

foreach ($global_config['setup_langs'] as $lg) {
    $dbs[] = "('" . $lg . "', 'global', 'mail_tpl', '')";
}

$db->query('INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $dbs));

$nv_Cache->delAll(true);
echo "Updated";

```
Sau đó xóa file này
### Chuyển cấu hình email sang hỗ trợ đa ngôn ngữ
Tạo và cho chạy file db_update.php ở thư mục gốc với nội dung:
```php
<?php
define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));
require NV_ROOTDIR . '/includes/mainfile.php';
$array_config = [];
$array_config['mailer_mode'] = $global_config['mailer_mode'];
$array_config['smtp_host'] = $global_config['smtp_host'];
$array_config['smtp_port'] = $global_config['smtp_port'];
$array_config['smtp_username'] = $global_config['smtp_username'];
$array_config['smtp_password'] = $global_config['smtp_password'];
$array_config['sender_name'] = $global_config['sender_name'];
$array_config['sender_email'] = $global_config['sender_email'];
$array_config['reply_name'] = $global_config['reply_name'];
$array_config['reply_email'] = $global_config['reply_email'];
$array_config['force_sender'] = $global_config['force_sender'];
$array_config['force_reply'] = $global_config['force_reply'];
$array_config['smtp_ssl'] = $global_config['smtp_ssl'];
$array_config['verify_peer_ssl'] = $global_config['verify_peer_ssl'];
$array_config['verify_peer_name_ssl'] = $global_config['verify_peer_name_ssl'];
$array_config['notify_email_error'] = $global_config['notify_email_error'];
$array_config['dkim_included'] = $global_config['dkim_included'];
$array_config['smime_included'] = $global_config['smime_included'];

$dbs = [];
foreach ($global_config['setup_langs'] as $lg) {
    foreach ($array_config as $key => $value) {
        $dbs[] = "('" . $lg . "', 'global', '" . $key . "', '" . $value . "')";
    }
}

$db->query('INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $dbs));

foreach (array_keys($array_config) as $key) {
    $db->query('DELETE FROM ' . NV_CONFIG_GLOBALTABLE . " WHERE lang = 'sys' AND module = 'site' AND config_name = '" . $key . "'");
}

$nv_Cache->delAll(true);
echo "Updated";

```
Sau đó xóa file này

### 18/05/2023 Thêm cấu hình API module cho API-role ở tất cả ngôn ngữ
File themes/tên_theme/modules/myapi/main.tpl cần sửa lại như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/910c1dfaaf8950cb95a3be5e2722342b64f0043e/themes/default/modules/myapi/main.tpl)

### 14/05/2023 Tách html-code ra khỏi php-code
File themes/tên_theme/css/admin.css (nếu có), tìm đến:
```css
.column .add em {
    display: inline-block;
    vertical-align: middle;
}
```
Thay bằng:
```css
.column .ic::before {
    display: inline-block;
    font-family: FontAwesome;
    font-weight: normal;
    font-style: normal;
    font-display: swap;
    line-height: 1;
    vertical-align: middle;
}

.column .add > .ic::before {
    content: "\f067";
}

.column .block_content:not(.add) > .ic::before {
    content: "\f0ad";
}

.column .delblock > .ic::before {
    content: "\f1f8";
}

.column .actblock > .ic::before {
    content: "\f046";
}

.column .actblock > .ic.act0::before {
    content: "\f096";
}

.column .outgroupblock > .ic::before {
    content: "\f045";
}
```
### 01/05/2023 Đổi tên module Push thành Inform 
```sql
RENAME TABLE `nv4_push` TO `nv4_inform`;
RENAME TABLE `nv4_push_status` TO `nv4_inform_status`;
UPDATE `nv4_config` SET `config_name`='inform_active' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='push_active';
UPDATE `nv4_config` SET `config_name`='inform_default_exp' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='push_default_exp';
UPDATE `nv4_config` SET `config_name`='inform_exp_del' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='push_exp_del';
UPDATE `nv4_config` SET `config_name`='inform_refresh_time' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='push_refresh_time';
UPDATE `nv4_config` SET `config_name`='inform_max_characters' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='push_max_characters';
UPDATE `nv4_config` SET `config_name`='inform_numrows' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='push_numrows';
UPDATE `nv4_cronjobs` SET `run_file`='remove_expired_inform.php', `run_func`='cron_remove_expired_inform' WHERE  `run_func`='cron_remove_expired_push';
UPDATE `nv4_setup_extensions` SET `title`='inform', `basename`='inform', `table_prefix`='inform' WHERE  `type`='module' AND `title`='push';
UPDATE `nv4_upload_dir` SET `dirname`='uploads/inform' WHERE  `dirname`='uploads/push';
UPDATE `nv4_vi_blocks_groups` SET `module`='inform', `file_name`='global.inform.php', `title`='Thông báo' WHERE  `module`='push' AND `file_name`='global.push.php';
UPDATE `nv4_vi_modfuncs` SET `in_module`='inform' WHERE  `in_module`='push';
UPDATE `nv4_vi_modules` SET `title`='inform', `module_file`='inform', `module_data`='inform', `module_upload`='inform', `module_theme`='inform', `custom_title`='Thông báo' WHERE  `title`='push';
```
Sửa lại như [ở đây](https://github.com/nukeviet/nukeviet/commit/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65):
- themes/tên_theme/config.ini
- themes/tên_theme/modules/users/groups.tpl

Xóa file:
- themes/tên_theme/css/block.push.css
- themes/tên_theme/css/push-manager.css
- themes/tên_theme/css/push.css
- themes/tên_theme/js/block.push.js
- themes/tên_theme/js/push-manager.js
- themes/tên_theme/modules/push/block.push.tpl
- themes/tên_theme/modules/push/main.tpl

Tạo file:
- themes/tên_theme/css/block.inform.css như [ở đây](https://github.com/nukeviet/nukeviet/blob/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65/themes/default/css/block.inform.css)
- themes/tên_theme/css/inform-manager.css như [ở đây](https://github.com/nukeviet/nukeviet/blob/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65/themes/default/css/inform-manager.css)
- themes/tên_theme/css/inform.css như [ở đây](https://github.com/nukeviet/nukeviet/blob/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65/themes/default/css/inform.css)
- themes/tên_theme/js/block.inform.js như [ở đây](https://github.com/nukeviet/nukeviet/blob/c4c86eb8e65c61c085916a6bfa80dc0967723b18/themes/default/js/block.inform.js)
- themes/tên_theme/js/inform-manager.js như [ở đây](https://github.com/nukeviet/nukeviet/blob/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65/themes/default/js/inform-manager.js)
- themes/tên_theme/modules/inform/block.inform.tpl như [ở đây](https://github.com/nukeviet/nukeviet/blob/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65/themes/default/modules/inform/block.inform.tpl)
- themes/tên_theme/modules/inform/main.tpl như [ở đây](https://github.com/nukeviet/nukeviet/blob/f6db5d852cf8b313da1c4eeb9c4394b67be6ab65/themes/default/modules/inform/main.tpl)


### 30/04/2023 Thêm đa ngôn ngữ cho thông báo đẩy
Cần thay đổi nội dung giống [ở đây](https://github.com/nukeviet/nukeviet/commit/dd1054fb98546fdd253b5bce9b9118ae933a428d):
- themes/tên_theme/js/push-manager.js
- themes/tên_theme/modules/push/main.tpl
### 28/04/2023 Thêm nút xác nhận khi người dùng gửi dữ liệu
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'data_warning', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'antispam_warning', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'data_warning_content', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'antispam_warning_content', '');
```
Cần sửa lại như [ở đây](https://github.com/nukeviet/nukeviet/commit/b40f12a6147e9d31154ba13814a32a0aff1b263d):
- themes/tên_theme/css/style.css
- themes/tên_theme/js/comment.js
- themes/tên_theme/js/contact.js
- themes/tên_theme/js/news.js
- themes/tên_theme/modules/comment/main.tpl
- themes/tên_theme/modules/contact/form.tpl
- themes/tên_theme/modules/news/content.tpl
- themes/tên_theme/modules/news/sendmail.tpl
- themes/tên_theme/modules/news/theme.php (nếu có)

### 26/04/2023 Thêm cấu hình bật/tắt hiển thị tác giả của News
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'hide_author', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'hide_inauthor', '0');
```
### 14/04/2023 Sửa đăng nhập Google Identity 
Nếu giao diện của bạn có file themes/ten-theme/modules/users/theme.php mở nó tìm hàm user_login, trong đó xác định đoạn code
```php
    if (!empty($nv_redirect)) {
        $xtpl->assign('REDIRECT', $nv_redirect);
```
Sửa thành
```php
    $xtpl->assign('REDIRECT', $nv_redirect);
    if (!empty($nv_redirect)) {
```
Mở file themes/ten-theme/modules/users/login_form.tpl tìm
```html
        <div id="g_id_onload" data-client_id="{GOOGLE_CLIENT_ID}" data-context="signin" data-ux_mode="popup" data-callback="GIDHandleCredentialResponse" data-itp_support="true" data-url="{GOOGLE_IDENTITY_URL}" data-csrf="{CHECKSS}">
```
Thay lại thành
```html
        <div id="g_id_onload" data-client_id="{GOOGLE_CLIENT_ID}" data-context="signin" data-ux_mode="popup" data-callback="GIDHandleCredentialResponse" data-itp_support="true" data-url="{GOOGLE_IDENTITY_URL}" data-csrf="{CHECKSS}" data-redirect="{REDIRECT}">
```

### 11/04/2023 Thêm JS bật cửa sổ chọn file cho toàn ACP 
Từ giờ sẽ không cần viết riêng từng đoạn mã JS để xử lý việc bật cửa sổ chọn file. Để thêm nút bật cửa sổ chọn file, chỉ cần đặt trong html đoạn mã như sau:
```html
<button type="button" data-toggle="selectfile" data-target="input-id" data-alt="input-alt-id" data-path="{UPLOADS_DIR}" data-currentpath="{CURRENT_DIR}" data-type="file" class="btn btn-info" title="{GLANG.browse_file}"><em class="fa fa-folder-open-o"></em></button>
```
Trong đó:
- `data-toggle="selectfile"`: Bắt buộc
- `data-target="input-id"`: Bắt buộc, là id của input chứa file trả về
- `data-alt="input-alt-id"`: Không bắt buộc, là id của input chứa mô tả file trả về
- `data-path="{UPLOADS_DIR}"`: Không bắt buộc, là thư mục gốc chứa file cần chọn
- `data-currentpath="{CURRENT_DIR}"`: Không bắt buộc, là thư mục chứa file hiện tại
- `data-type="file"`: Không bắt buộc, là loại file. Không được liệt kê = image
### 07/04/2023 Fix lỗi CKEDITOR.instances[i] is undefined ở module Users
themes/tên_theme/modules/users/info.tpl, tìm và xóa block:
```html
<!-- BEGIN: ckeditor --><script>for(var i in CKEDITOR.instances){CKEDITOR.instances[i].on('change',function(){CKEDITOR.instances[i].updateElement()})}</script><!-- END: ckeditor -->
```
### 06/04/2023 Thêm "Đọc nhật ký lỗi" vào module Công cụ web
Lưu ý: Bắt buộc sau khi cập nhật xong cần vào "Dọn dẹp hệ thống" và xóa hết các bản ghi nhật ký lỗi trước đó. Công cụ này chỉ tương thích với nội dung ghi log mới từ class Error.

### 02/04/2023 Thêm tính năng quản lý chia sẻ Cookies cho subdomains
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'cookie_share', '0');
```
Sau khi cập nhật xong cần:
- Vào ACP => Cấu hình => Cấu hình cookie, session => Chọn/bỏ chọn ở dòng "Chia sẻ cookie cho tên miền phụ", sau đó Lưu cấu hình.
- Xóa toàn bộ cookie cũ ở trình duyệt.

### 29/03/2023 Cập nhật cấu hình thumbnail: 
Sửa theo https://github.com/nukeviet/nukeviet/issues/3583
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'thumb_max_width', '350');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'thumb_max_height', '350');
```
Trong trường hợp nếu buộc phải thay đổi tham số này, Lập trình viên vào CSDL và xóa Cache để thay đổi

Các cấu hình ảnh thumb của các thư mục cụ thể khác (ví dụ như trong ảnh là: uploads/news) không bị ảnh hướng vởi cấu hình này.

### 29/03/2023 Quản lý việc thêm tiêu đề Access-Control-Allow-Origin
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'auto_acao', '1');
```
- Sau khi cập nhật, cần vào Thiết lập an ninh => Thiết lập Cross-Site, tích chọn dòng: "Thêm tiêu đề Access-Control-Allow-Origin" và lưu cấu hình.
- Nếu máy chủ là Apache, mở file .htaccess và xóa đoạn:
```
  <IfModule mod_setenvif.c>
    SetEnvIf Origin "https?://(www\.)?(.*)$" cors_origins=$0
    Header add Access-Control-Allow-Origin %{cors_origins}e env=cors_origins
    Header merge Vary Origin
  </IfModule>
```
### 28/03/2023 Cập nhật module Users
Các file sau cần cập nhật lại như [ở đây](https://github.com/nukeviet/nukeviet/commit/e0b9d27cfc1d162dafb052cb9aabdf65b6d71e4f)
- themes/tên_theme/modules/users/info.tpl
- themes/tên_theme/modules/users/register_form.tpl

### 28/03/2023 Cập nhật các block của module Users 
Cập nhật nội dung các file giống như [ở đây](https://github.com/nukeviet/nukeviet/commit/d0b7ea2bde55342b44225060644aa2d5c5e5938f):
- themes/tên_theme/modules/users/block.login.tpl
- themes/tên_theme/modules/users/block.user_button.tpl

### 28/03/2023 Cập nhật module Contact 
```sql
ALTER TABLE `nv4_vi_contact_send` ADD COLUMN `auto_forward` VARCHAR(250) NOT NULL DEFAULT '' AFTER `sender_ip`;
ALTER TABLE `nv4_vi_contact_send` ADD COLUMN `read_admins` TEXT NULL DEFAULT NULL AFTER `is_reply`;
ALTER TABLE `nv4_vi_contact_reply` ADD COLUMN `reply_recipient` VARCHAR(255) NOT NULL DEFAULT '' AFTER `id`;
ALTER TABLE `nv4_vi_contact_reply` ADD COLUMN `reply_cc` VARCHAR(255) NOT NULL DEFAULT '' AFTER `reply_recipient`;
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'contact', 'silent_mode', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'contact', 'feedback_phone', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'contact', 'feedback_address', '0');
```
Cập nhật lại các file tương ứng như [ở đây](https://github.com/nukeviet/nukeviet/commit/2f818a31480285a10a42796652532e9dcf9d4936):
- themes/tên_theme/css/contact.css
- themes/tên_theme/js/contact.js
- themes/tên_theme/modules/contact/block.contact_default.tpl
- themes/tên_theme/modules/contact/block.contact_list.tpl
- themes/tên_theme/modules/contact/block.department.tpl
- themes/tên_theme/modules/contact/block.supporter.tpl (đã sửa lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/a10771c1aaca0e5501642b8a17ec83d81654a519/themes/default/modules/contact/block.supporter.tpl))
- themes/tên_theme/modules/contact/form.tpl
- themes/tên_theme/modules/contact/main.tpl

### 19/03/2023 Tích hợp đăng nhập Google Identity
Các file:
- themes\tên_theme\modules\users\ajax_login.tpl cần cập nhật lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/57a96e14d8815962d9793ea99f2a9c13e44cb38e/themes/default/modules/users/ajax_login.tpl)
- themes\tên_theme\modules\users\confirm.tpl cần cập nhật lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/57a96e14d8815962d9793ea99f2a9c13e44cb38e/themes/default/modules/users/confirm.tpl)
- themes\tên_theme\modules\users\login.tpl cần cập nhật lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/57a96e14d8815962d9793ea99f2a9c13e44cb38e/themes/default/modules/users/login.tpl)
- themes\tên_theme\modules\users\login_form.tpl cần cập nhật lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/57a96e14d8815962d9793ea99f2a9c13e44cb38e/themes/default/modules/users/login_form.tpl)
- themes\tên_theme\modules\users\openid_login.tpl cần cập nhật lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/57a96e14d8815962d9793ea99f2a9c13e44cb38e/themes/default/modules/users/openid_login.tpl)
### 14/03/2023 Thêm phân quyền xem chi tiết ở cấp độ bài viết 
```sql
ALTER TABLE `nv4_vi_news_detail` ADD COLUMN `group_view` VARCHAR(255) NULL DEFAULT '' AFTER `auto_nav`;
ALTER TABLE `nv4_vi_news_row_histories` ADD COLUMN `group_view` VARCHAR(255) NULL DEFAULT '' AFTER `auto_nav`;
```
### 13/03/2023 Hỗ trợ Google Tag Manager 
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'google_tag_manager', '');
```
### 13/03/2023 Quản lý quyền truy cập load-files từ cross-site 
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'load_files_seccode', '');
```

### 12/03/2023 Thêm files: sload.php và mload.php

2 file này giúp giảm tải lưu lượng truy vấn vào file index.php
1. File sload.php áp dụng cho các truy vấn được xử lý và trả về kết quả ở mức hệ thống (trong file mainfile.php, không truy vấn vào module cụ thể nào).
2. File mload.php được áp dụng cho các truy vấn vào module nhất định nào đó bằng cách chạy ngầm qua trình duyệt nhưng không hiển thị kết quả trực quan. Truy vấn này không kết nối với giao diện, không sử dụng headr.php và footer.php, không được xác định tư cách thành viên và bắt buộc phải truyền dạng POST hoặc GET 3 tham số: $module (tên module), $op (chức năng cũng là file của module, được chứa trong thư mục funcs hoặc load), $_csrf (mã chống truy vấn giả, được tạo bởi hàm mhash_create)

Để tạo URL thông qua mload.php, hãy sử dụng hàm:

```
$url = mload_url_generate($module, $op);
```
**Sau đó sửa lại Code theo hướng dẫn:**

TÌm:
```php
index.php?scaptcha
```
Thay bằng:
```php
sload.php?scaptcha
```
Tìm:
```php
index.php?rewritesupport
```
Thay bằng:
```php
sload.php?rewritesupport
```
Nếu bật rewrite ở máy chủ, tìm `index.php?rewritesupport` và thay bằng: `sload.php?rewritesupport`

**Khi dùng mload.php, sload.php không được dùng**
```php
include NV_ROOTDIR . '/includes/header.php';
echo $content_html
include NV_ROOTDIR . '/includes/footer.php';
```

Mà thay vào đó hãy dùng:
```php
nv_htmlOutput($content_html);
```
Hoặc:
```php
nv_jsonOutput($json)
```

### 12/03/2023 Tìm và xóa tất cả các dòng assign trong XTemplate :
Khi sử dụng XTemplate không nên viết kiểu như $xtpl->assign('ABC', ABC); Vì ABC nếu đã là hằng thì nó tự động được thay thế cho {ABC} trong file tpl rồi

```php
$xtpl->assign('SRC_CAPTCHA', ...);
$xtpl->assign('GFX_WIDTH', ...);
$xtpl->assign('GFX_HEIGHT', ..);
$xtpl->assign('NV_GFX_NUM', ...);
$xtpl->assign('GFX_NUM', NV_GFX_NUM);
$xtpl->assign('CAPTCHA_REFR_SRC', ...);
$xtpl->assign('CAPTCHA_REFRESH', ...);
$xtpl->assign('GFX_MAXLENGTH', NV_GFX_NUM);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('NV_LANG_INTERFACE', NV_LANG_INTERFACE);
$xtpl->assign('NV_BASE_ADMINURL', NV_BASE_ADMINURL);
$xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
$xtpl->assign('NV_OP_VARIABLE', NV_OP_VARIABLE);
$xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
$xtpl->assign('NV_ADMINDIR', NV_ADMINDIR);
$xtpl->assign('NV_ASSETS_DIR', NV_ASSETS_DIR);
$xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
$xtpl->assign('NV_MY_DOMAIN', NV_MY_DOMAIN);
```
### 10/03/2023 Cập nhật block.push.js: Không cho lấy dữ liệu cookie liên tục

Cập nhật lại nội dung file themes\tên_theme\js\block.push.js (nếu có) giống như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/2e0aebad35400593aac544b6d51ea0e654b8bad0/themes/default/js/block.push.js)
### 09/03/2023 Thêm Dữ liệu có cấu trúc: Thông tin doanh nghiệp
```sql
INSERT INTO `nv4_config` (`module`, `config_name`, `config_value`) VALUES ('site', 'localbusiness', '0');
```
### 08/03/2023 Quản lý thiết lập Dữ liệu có cấu trúc dành cho Google Search
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'organization_logo', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'breadcrumblist', '0');
```
- Mở file themes\tên_theme\layout\header_only.tpl, tìm và xóa đoạn:
```html
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "url": "{NV_MY_DOMAIN}",
            "logo": "{NV_MY_DOMAIN}{LOGO_SRC}"
        }
        </script>
```
- Mở file themes\tên_theme\theme.php, tìm đến:
```html
        // Breadcrumbs
        if (!$home) {
...
        }
```
Thay toàn bộ nội dung của block đó bằng đoạn:
```html
        // Breadcrumbs
        if (!$home) {
            if ($global_config['rewrite_op_mod'] != $module_name) {
                array_unshift($array_mod_title, [
                    'catid' => 0,
                    'title' => $module_info['custom_title'],
                    'link' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name
                ]);
            }
            if (!empty($array_mod_title)) {
                $border = 1;
                foreach ($array_mod_title as $arr_cat_title_i) {
                    ++$border;
                    $arr_cat_title_i['position'] = $border;
                    $xtpl->assign('BREADCRUMBS', $arr_cat_title_i);
                    $xtpl->parse('main.breadcrumbs.loop');
                }
            }
            $xtpl->parse('main.breadcrumbs');
        }
```


### 05/03/2023 Thêm Hộp tìm kiếm liên kết trang web
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'sitelinks_search_box_schema', '1');
```

### 03/03/2023  Thêm dữ liệu tùy biến dạng file
```sql
ALTER TABLE `nv4_users_field`
	CHANGE COLUMN `field_type` `field_type` ENUM('number','date','textbox','textarea','editor','select','radio','checkbox','multiselect','file') NOT NULL DEFAULT 'textbox' COLLATE 'utf8mb4_unicode_ci' AFTER `weight`,
	ADD COLUMN `limited_values` TEXT NULL DEFAULT NULL AFTER `max_length`;
```
- Mở file themes/tên_theme/css/users.css, thêm vào đoạn như [ở đây](https://github.com/nukeviet/nukeviet/blob/82f30b649f644c03aaaf77733af53fa2b181571a/themes/default/css/users.css#L352-L386)

- Mở file themes/tên_theme/js/users.js, tìm đến khu vực
```js
$(function() {
...
});
```
Thêm vào đoạn như [ở đây](https://github.com/nukeviet/nukeviet/blob/82f30b649f644c03aaaf77733af53fa2b181571a/themes/default/js/users.js#L591-L722)

- Mở file themes/tên_theme/modules/users/info.tpl, tìm đến:
```html
                    <!-- END: multiselect -->
```
Thêm xuống dưới đoạn như [ở đây](https://github.com/nukeviet/nukeviet/blob/82f30b649f644c03aaaf77733af53fa2b181571a/themes/default/modules/users/info.tpl#L642-L678)

- Mở file themes/tên_theme/modules/users/register_form.tpl, tìm đến đoạn:
```html
        <!-- END: multiselect -->
```
Thêm xuống dưới đoạn như [ở đây](https://github.com/nukeviet/nukeviet/blob/82f30b649f644c03aaaf77733af53fa2b181571a/themes/default/modules/users/register_form.tpl#L231-L266)

### 23/02/2023 Đa ngôn ngữ phần tùy biến dữ liệu module users

Vào khu vực quản lý dữ liệu tùy biến và khai báo lại: Ấn nút sửa vào các trường dữ liệu cần đa ngôn ngữ, ấn nút lưu lại. Các loại trường dữ liệu cần sửa:
- Nhiều lựa chọn thả xuống (multi selectbox)
- Nhiều lựa chọn (checkbox)
- Lựa chọn thả xuống (selectbox)
- Một lựa chọn (radio)

### 14/02/2023 Bổ sung cấu hình và chức năng hiển thị dung lượng thư mục upload
```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'show_folder_size', '0');
ALTER TABLE `nv4_upload_dir` ADD `total_size` DOUBLE UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Dung lượng thư mục' AFTER `time`;
```
### 14/02/2023 Đổi tên module api thành myapi 
```sql
UPDATE `nv4_vi_modfuncs` SET `in_module`='myapi' WHERE `in_module`='api';
UPDATE `nv4_vi_blocks_groups` SET `module`='myapi' WHERE `module`='api';
UPDATE `nv4_setup_extensions` SET `title`='myapi', `basename`='myapi', `table_prefix`='myapi' WHERE `type`='module' AND `title`='api';
UPDATE `nv4_vi_modules` SET `title`='myapi', `module_file`='myapi', `module_data`='myapi', `module_upload`='myapi', `module_theme`='myapi' WHERE `title`='api';
UPDATE `nv4_upload_dir` SET `dirname`='uploads/myapi' WHERE  `dirname`='uploads/api';
```
Mở file themes\tên_theme\blocks\global.module_menu.php (nếu có), tìm đến:
```php
if (!empty($site_mods['api']) and $_li['func_name'] == 'logout') {
```
Thay bằng:
```php
if (!empty($site_mods['myapi']) and $_li['func_name'] == 'logout') {
```
Tìm đến:
```php
'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=api',
```
Thay bằng:
```php
'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=myapi',
```
Mở file themes\tên_theme\modules\users\block.user_button.tpl (nếu có), tìm đến:
```html
<!-- BEGIN: myapis --><li><a href="{NV_BASE_SITEURL}index.php?{NV_LANG_VARIABLE}={NV_LANG_DATA}&amp;{NV_NAME_VARIABLE}=api">{GLANG.myapis}</a></li><!-- END: myapis -->
```
Thay bằng:
```html
<!-- BEGIN: myapis --><li><a href="{NV_BASE_SITEURL}index.php?{NV_LANG_VARIABLE}={NV_LANG_DATA}&amp;{NV_NAME_VARIABLE}=myapi">{GLANG.myapis}</a></li><!-- END: myapis -->
```

### 07/02/2023  Hoàn thiện chức năng kích hoạt tài khoản 
File: themes\tên_theme\modules\users\register_form.tpl tìm đến:
```html
{LANG.account}
```
Thay bằng:
```
{LANG.username}
```
Các file: themes\tên_theme\modules\users\lostactivelink.tpl, lostpass_form.tpl tìm đến:
```html
{GLANG.username_email}
```
Thay bằng:
```html
{LANG.username_or_email}
```

### 17/01/2023: Thêm cấu hình
```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'over_capacity', '0');
```

### 16/01/2023: Thêm lựa chọn "Chỉ dành cho quản trị" của Dữ liệu tùy biến
```sql
ALTER TABLE `nv4_users_field` ADD COLUMN `for_admin` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 AFTER `max_length`;
```

### 13/01/2023: Thêm mô tả trường dữ liệu ở module Users

Mở các file: modules/users/info.tpl và modules/users/register_form.tpl, tìm đến các blocks:
```html
<!-- BEGIN: show_last_name-->...<!-- END: show_last_name -->
<!-- BEGIN: show_first_name -->...<!-- END: show_first_name -->
<!-- BEGIN: show_gender -->...<!-- END: show_gender -->
<!-- BEGIN: show_birthday -->...<!-- END: show_birthday -->
<!-- BEGIN: show_sig -->...<!-- END: show_sig -->
<!-- BEGIN: show_question -->...<!-- END: show_question -->
<!-- BEGIN: show_answer -->...<!-- END: show_answer -->
<!-- BEGIN: textbox -->...<!-- END: textbox -->
<!-- BEGIN: date -->...<!-- END: date -->
<!-- BEGIN: textarea -->...<!-- END: textarea -->
<!-- BEGIN: editor -->...<!-- END: editor -->
<!-- BEGIN: select -->...<!-- END: select -->
<!-- BEGIN: radio -->...<!-- END: radio -->
<!-- BEGIN: checkbox -->...<!-- END: checkbox -->
<!-- BEGIN: multiselect -->...<!-- END: multiselect -->
```
Thêm đoạn code:
```html
<!-- BEGIN: description --><div class="small help-block" style="margin-bottom:0">{FIELD.description}</div><!-- END: description -->
```
Xuống dưới:
1. ```<div class="input-group">...</div>``` Nếu nó có trong block
2. ```<div class="btn-group">...</div>``` Nếu nó có trong block
3. ```<input type="text"...>```,  ```<textarea...>...</textarea>```, ```<select...>...</select>```, ```{EDITOR}```
4.
```
<!-- BEGIN: loop -->
    <label ...class="radio-box">...</label><br/>
<!-- END: loop -->
```
5.
```
<!-- BEGIN: loop -->
    <label ...class="check-box">...</label><br/>
<!-- END: loop -->
```

### 05/01/2023: Thêm tự động tạo mục lục cho bài viết
```sql
ALTER TABLE `nv4_vi_news_detail` ADD COLUMN `auto_nav` TINYINT(1) NOT NULL DEFAULT '0' AFTER `allowed_save`;
ALTER TABLE `nv4_vi_news_row_histories` ADD COLUMN `auto_nav` TINYINT(1) NOT NULL DEFAULT '0' AFTER `allowed_save`;
```
themes/tên_theme/css/news.css, thêm xuống dưới cùng:
```css
.navigation-cont {
    position: relative;
    background-color: #f5f5f5;
    margin-top: 10px;
    margin-bottom: 20px;
}

.navigation-cont .navigation-head {
    padding: 6px 10px;
    background-color: #d4d4d4;
    border-bottom: 1px solid #ccc;
}

.navigation-cont .navigation-body {
    padding: 10px;
}

ol.navigation {
    list-style-type: upper-roman;
    padding-left:10px;
    margin-left:10px;
}

ol.sub-navigation {
    list-style-type: decimal;
    padding-left:20px;
    margin-top: 7px;
}

ol.navigation a {
    font-size: 14px;
    outline: none;
}

ol.navigation > li > a {
    font-weight: 600;
}

ol.navigation li:not(:last-child) {
    margin-bottom: 7px;
}

h2[data-id], h3[data-id] {
    cursor: pointer;
}
```
themes/tên_theme/js/news.js, tìm đến:
```js
$(document).ready(function() {
```
Thêm xuống dưới:
```js
    // Mục lục bài viết
    $('a[data-scroll-to]').on('click', function(e) {
        e.preventDefault;
        var id = $(this).data('scroll-to');
        $("html, body").animate({
            scrollTop: $('[data-id=' + id + ']').offset().top
        }, 800);
    });
    $('h2[data-id], h3[data-id]').on('click', function() {
        $("html, body").animate({
            scrollTop: $('#navigation').offset().top
        }, 800);
    });
```
themes/tên_theme/modules/news/detail.tpl, tìm đến:
```html
        <!-- END: showhometext -->
```
Thêm xuống dưới:
```html
        <!-- BEGIN: navigation -->
        <div id="navigation" class="navigation-cont">
            <div class="navigation-head">
                <em class="fa fa-list-ol"></em> {LANG.table_of_contents}
            </div>
            <div class="navigation-body">
                <ol class="navigation">
                    <!-- BEGIN: navigation_item -->
                    <li>
                        <a href="#" data-scroll-to="{NAVIGATION.1}">{NAVIGATION.0}</a>
                        <!-- BEGIN: sub_navigation -->
                        <ol class="sub-navigation">
                            <!-- BEGIN: sub_navigation_item -->
                            <li>
                                <a href="#" data-scroll-to="{SUBNAVIGATION.1}">{SUBNAVIGATION.0}</a>
                            </li>
                            <!-- END: sub_navigation_item -->
                        </ol>
                        <!-- END: sub_navigation -->
                    </li>
                    <!-- END: navigation_item -->
                </ol>
            </div>
        </div>
        <!-- END: navigation -->
```

### 28/12/2022: Sửa lại CSDL description bảng nv4_vi_modfuncs
```sql
ALTER TABLE `nv4_vi_modfuncs` CHANGE `func_description` `description` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '';
```

### 26/12/2022:Đổi tên module push-notification thành push
```sql
UPDATE `nv4_vi_modfuncs` SET `in_module`='push' WHERE `in_module`='push-notification';
UPDATE `nv4_vi_blocks_groups` SET `module`='push' WHERE `module`='push-notification';
UPDATE `nv4_setup_extensions` SET `title`='push', `basename`='push', `table_prefix`='push' WHERE `type`='module' AND `title`='push-notification';
UPDATE `nv4_vi_modules` SET `title`='push', `module_file`='push', `module_data`='push', `module_upload`='push', `module_theme`='push' WHERE `title`='push-notification';
UPDATE `nv4_upload_dir` SET `dirname`='uploads/push' WHERE  `dirname`='uploads/push-notification';
```

### 22/12/2022: Chuyển định dạng JSON của MySQL sang TEXT
```sql
ALTER TABLE `nv4_api_role`
	CHANGE COLUMN `role_data` `role_data` TEXT NOT NULL AFTER `role_description`,
	CHANGE COLUMN `flood_rules` `flood_rules` TEXT NOT NULL AFTER `log_period`;
ALTER TABLE `nv4_api_user`
	CHANGE COLUMN `ips` `ips` TEXT NOT NULL AFTER `secret`;
ALTER TABLE `nv4_vi_blocks_groups`
	CHANGE COLUMN `dtime_details` `dtime_details` TEXT NULL DEFAULT NULL AFTER `dtime_type`;
```

### 17/12/2022: Cập nhật CSDL của API module 
```sql
ALTER TABLE `nv4_api_role_credential` ADD `id` INT(11) NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`);
ALTER TABLE `nv4_api_user` ADD `id` INT(11) NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`);
```
### 17/12/2022: Update API module 
```sql
ALTER TABLE `nv4_api_role_logs` DROP INDEX `id`, DROP `id`;
ALTER TABLE `nv4_api_role_logs` ADD  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`);
```
### 16/12/2022: Update API module 
```sql
ALTER TABLE `nv4_api_user` DROP INDEX `userid`;
ALTER TABLE `nv4_api_user` ADD UNIQUE INDEX `userid_method` (`userid`, `method`);
```

### 15/12/2022: Thêm tùy chọn "Ngôn ngữ giao diện" dành cho User
```sql
ALTER TABLE `nv4_users` ADD COLUMN `language` CHAR(2) NOT NULL DEFAULT '' AFTER `active_obj`;
```
Sửa file themes/tên_theme/modules/users/info.tpl:

Tìm đến:
```html
                <!-- END: edit_password -->
```
Thêm xuống dưới:
```html
                <!-- BEGIN: edit_langinterface -->
                <li class="{LANGINTERFACE_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/langinterface" href="#edit_langinterface">{GLANG.langinterface}</a></li>
                <!-- END: edit_langinterface -->
```
Tìm đến:
```html
        <!-- END: tab_edit_password -->
```
Thêm xuống dưới:
```html
        <!-- BEGIN: tab_edit_langinterface -->
        <div id="edit_langinterface" class="well-lg tab-pane fade {TAB_LANGINTERFACE_ACTIVE}">
            <form action="{EDITINFO_FORM}/langinterface" method="post" role="form" class="form-horizontal" data-toggle="reg_validForm">
                <div class="nv-info margin-bottom" data-default="" style="display: none"></div>
                <div class="form-detail">
                    <div class="form-group">
                        <label for="new_langinterface" class="control-label col-md-6 text-normal">{GLANG.langinterface}</label>
                        <div class="col-md-12">
                            <select name="langinterface" class="form-control" style="width:fit-content;">
                                <option value="">{LANG.bydatalang}</option>
                                <!-- BEGIN: lang_option -->
                                <option value="{OPTION.val}"{OPTION.sel}>{OPTION.name}</option>
                                <!-- END: lang_option -->
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-6">
                            <input type="hidden" name="checkss" value="{DATA.checkss}" />
                        </div>
                        <div class="col-md-10">
                            <input type="submit" class="btn btn-primary" value="{GLANG.submit}" />
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- END: tab_edit_langinterface -->
```

Sửa file themes/tên_theme/modules/users/userinfo.tpl:

Tìm đến:
```html
            <!-- BEGIN: field -->
```
Thêm lên trên:
```html
            <!-- BEGIN: langinterface -->
            <tr>
                <td>{GLANG.langinterface}</td>
                <td>{USER.langinterface}</td>
            </tr>
            <!-- END: langinterface -->
```

### 27/11/2022: Thêm cấu hình lựa chọn tên đăng nhập
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'login_name_type', '3');
```
Mở file (nếu có): themes/tên_theme/modules/users/userinfo.tpl

Tìm đến:
```html
                <td>{USER.st_login}</td>
            </tr>
```
Thêm xuống dưới:
```html
            <tr>
                <td>{LANG.login_name}</td>
                <td>{USER.login_name}</td>
            </tr>
```

### 26/11/2022: Thêm ghi log, hạn chế truy vấn, hạn ngạch cho API 
```sql
ALTER TABLE `nv4_api_role` ADD COLUMN `log_period` INT(11) NOT NULL DEFAULT 0 AFTER `role_data`;
ALTER TABLE `nv4_api_role` ADD COLUMN `flood_rules` JSON NOT NULL AFTER `log_period`;
UPDATE nv4_api_role SET flood_rules = '[]', log_period = 60 WHERE role_id != 0;
ALTER TABLE `nv4_api_role_credential` ADD COLUMN `endtime` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `addtime`, ADD COLUMN `quota` INT(20) UNSIGNED NOT NULL DEFAULT '0' AFTER `endtime`;

DELETE FROM `nv4_config` WHERE  `lang`='sys' AND `module`='global' AND `config_name`='remote_api_log';
INSERT INTO `nv4_cronjobs` (`start_time`, `inter_val`, `inter_val_type`, `run_file`, `run_func`, `params`, `del`, `is_sys`, `act`, `last_time`, `last_result`, `vi_cron_name`) VALUES (UNIX_TIMESTAMP(), 60, 0, 'apilogs_autodel.php', 'cron_apilogs_autodel', '', 0, 1, 1, 0, 0, 'Xóa các API-log hết hạn');

CREATE TABLE `nv4_api_role_logs` (
	`id` CHAR(50) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`role_id` SMALLINT(4) NOT NULL DEFAULT '0',
	`userid` INT(11) NOT NULL DEFAULT '0',
	`command` CHAR(100) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`log_time` INT(11) NOT NULL DEFAULT '0',
	`log_ip` CHAR(50) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	UNIQUE INDEX `id` (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=MyISAM
ROW_FORMAT=DYNAMIC
;
```
### 23/11/2022: Thêm module API
```sql
CREATE TABLE `nv4_api_role` (
	`role_id` SMALLINT(4) NOT NULL AUTO_INCREMENT,
	`role_md5title` CHAR(32) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`role_type` ENUM('private','public') NOT NULL DEFAULT 'private' COLLATE 'utf8mb4_unicode_ci',
	`role_object` ENUM('admin','user') NOT NULL DEFAULT 'admin' COLLATE 'utf8mb4_unicode_ci',
	`role_title` VARCHAR(250) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`role_description` VARCHAR(250) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`role_data` JSON NOT NULL,
	`addtime` INT(11) NOT NULL DEFAULT '0',
	`edittime` INT(11) NOT NULL DEFAULT '0',
	`status` TINYINT(1) NOT NULL DEFAULT '1',
	PRIMARY KEY (`role_id`) USING BTREE,
	UNIQUE INDEX `role_md5title` (`role_md5title`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=MyISAM;

CREATE TABLE `nv4_api_role_credential` (
	`userid` INT(11) UNSIGNED NOT NULL,
	`role_id` SMALLINT(4) UNSIGNED NOT NULL DEFAULT '0',
	`access_count` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`last_access` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`addtime` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`status` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
	UNIQUE INDEX `userid_role_id` (`userid`, `role_id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=MyISAM;

CREATE TABLE `nv4_api_user` (
	`userid` INT(11) UNSIGNED NOT NULL,
	`ident` VARCHAR(50) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`secret` VARCHAR(250) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`ips` JSON NOT NULL,
	`method` ENUM('none','password_verify','md5_verify') NOT NULL DEFAULT 'password_verify' COLLATE 'utf8mb4_unicode_ci',
	`addtime` INT(11) NOT NULL DEFAULT '0',
	`edittime` INT(11) NOT NULL DEFAULT '0',
	`last_access` INT(11) NOT NULL DEFAULT '0',
	UNIQUE INDEX `userid` (`userid`) USING BTREE,
	UNIQUE INDEX `ident` (`ident`) USING BTREE,
	UNIQUE INDEX `secret` (`secret`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=MyISAM;
```
File themes/tên_theme/modules/users/block.user_button.tpl

Tìm đến:
```html
<!-- BEGIN: regroups --><li><a href="{URL_HREF}editinfo/group">{LANG.in_group}</a></li><!-- END: regroups -->
```
Thêm xuống dưới
```html
<!-- BEGIN: myapis --><li><a href="{NV_BASE_SITEURL}index.php?{NV_LANG_VARIABLE}={NV_LANG_DATA}&amp;{NV_NAME_VARIABLE}=api">{GLANG.myapis}</a></li><!-- END: myapis -->
```
themes/tên_theme/blocks/global.module_menu.php

Tìm đến:
```php
function nv_module_menu()
```
Thêm vào dòng global: $site_mods

Tìm đến:
```php
if ($_li['func_name'] == 'groups') {
                        if (!isset($user_info['group_manage'])) {
                            $user_info['group_manage'] = $db->query('SELECT COUNT(*) FROM ' . NV_MOD_TABLE . '_groups_users WHERE userid=' . $user_info['userid'] . ' AND is_leader=1')->fetchColumn();
                        }
                        if (!$user_info['group_manage']) {
                            continue;
                        }
                    }
```
Thêm xuống dưới
```php
if (!empty($site_mods['api']) and $_li['func_name'] == 'logout') {
                        $xtpl->assign('LOOP', [
                            'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=api',
                            'active' => '',
                            'title' => $lang_global['myapis']
                        ]);
                        $xtpl->parse('main.loop');
                    }
```
Nội dung file chuyển từ bảng nv4_authors_api_role... sang nv4_api_role...:
```php
<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2022 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

define('NV_SYSTEM', true);

// Xac dinh thu muc goc cua site
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';

$db->query('TRUNCATE TABLE ' . $db_config['prefix'] . '_api_role');
$db->query('TRUNCATE TABLE ' . $db_config['prefix'] . '_api_role_credential');
$db->query('TRUNCATE TABLE ' . $db_config['prefix'] . '_api_user');

$sth = $db->prepare('INSERT IGNORE INTO ' . $db_config['prefix'] . '_api_role (
    role_id, role_md5title, role_type, role_object, role_title, role_description, role_data, addtime, edittime, flood_rules
) VALUES (
    :role_id, :role_md5title, :role_type, :role_object, :role_title, :role_description, :role_data, :addtime, :edittime, \'[]\'
)');

$db_slave->sqlreset()->select('*')->from(NV_AUTHORS_GLOBALTABLE . '_api_role')->order('role_id ASC');
$result = $db_slave->query($db_slave->sql());
while ($row = $result->fetch()) {
    $row['role_md5title'] = md5($row['role_title']);
    $row['role_type'] = 'private';
    $row['role_object'] = 'admin';
    $row['role_data'] = !empty($row['role_data']) ? unserialize($row['role_data']) : [];
    $row['role_data'] = json_encode($row['role_data']);

    $sth->bindParam(':role_id', $row['role_id'], PDO::PARAM_INT);
    $sth->bindParam(':role_md5title', $row['role_md5title'], PDO::PARAM_STR);
    $sth->bindParam(':role_type', $row['role_type'], PDO::PARAM_STR);
    $sth->bindParam(':role_object', $row['role_object'], PDO::PARAM_STR);
    $sth->bindParam(':role_title', $row['role_title'], PDO::PARAM_STR);
    $sth->bindParam(':role_description', $row['role_description'], PDO::PARAM_STR);
    $sth->bindParam(':role_data', $row['role_data'], PDO::PARAM_STR);
    $sth->bindParam(':addtime', $row['addtime'], PDO::PARAM_INT);
    $sth->bindParam(':edittime', $row['edittime'], PDO::PARAM_INT);
    $sth->execute();
    echo 'Thêm row vào bảng ' . $db_config['prefix'] . "_api_role<br/>\n";
}
echo "<br/>\n";

$sth = $db->prepare('INSERT IGNORE INTO ' . $db_config['prefix'] . '_api_role_credential (
    userid, role_id, addtime
) VALUES (
    :userid, :role_id, :addtime
)');

$api_user = [];
$api_credentials = [];
$db_slave->sqlreset()->select('*')->from(NV_AUTHORS_GLOBALTABLE . '_api_credential');
$result = $db_slave->query($db_slave->sql());
while ($row = $result->fetch()) {
    $row['userid'] = $row['admin_id'];
    $row['api_roles'] = array_filter(array_map('intval', explode(',', $row['api_roles'])));
    $row['ips'] = !empty($row['credential_ips']) ? $row['credential_ips'] : '[]';
    if (!isset($api_user[$row['userid']])) {
        $api_user[$row['userid']] = [
            'ident' => $row['credential_ident'],
            'secret' => $row['credential_secret'],
            'ips' => $row['ips'],
            'method' => $row['auth_method'],
            'addtime' => $row['addtime']
        ];
    }

    foreach ($row['api_roles'] as $role_id) {
        if (!isset($api_credentials[$row['userid'] . '_' . $role_id])) {
            $sth->bindParam(':userid', $row['userid'], PDO::PARAM_INT);
            $sth->bindParam(':role_id', $role_id, PDO::PARAM_INT);
            $sth->bindParam(':addtime', $row['addtime'], PDO::PARAM_INT);
            $sth->execute();
            echo 'Thêm row vào bảng ' . $db_config['prefix'] . "_api_role_credential<br/>\n";
            $api_credentials[$row['userid'] . '_' . $role_id] = 0;
        }
    }
}
echo "<br/>\n";

if (!empty($api_user)) {
    $sth = $db->prepare('INSERT IGNORE INTO ' . $db_config['prefix'] . '_api_user (
        userid, ident, secret, ips, method, addtime
    ) VALUES (
        :userid, :ident, :secret, :ips, :method, :addtime
    )');

    foreach ($api_user as $userid => $row) {
        $sth->bindParam(':userid', $userid, PDO::PARAM_INT);
        $sth->bindParam(':ident', $row['ident'], PDO::PARAM_STR);
        $sth->bindParam(':secret', $row['secret'], PDO::PARAM_STR);
        $sth->bindParam(':ips', $row['ips'], PDO::PARAM_STR);
        $sth->bindParam(':method', $row['method'], PDO::PARAM_STR);
        $sth->bindParam(':addtime', $row['addtime'], PDO::PARAM_INT);
        $sth->execute();
        echo 'Thêm row vào bảng ' . $db_config['prefix'] . "_api_user<br/>\n";
    }
}
echo "<br/>\n";
echo "Kết thúc chuyển CSDL<br/>\n";
echo "<br/>\n";

```

### 15/11/2022: Thêm tiện ích thay đổi chất lượng ảnh, nén ảnh
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'tinify_active', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'global', 'tinify_api', '');
```
### 12/11/2022:  Cải tiến CSDL comment 
```sql
ALTER TABLE `nv4_vi_comment`
	CHANGE COLUMN `area` `area` CHAR(50) NOT NULL DEFAULT '' AFTER `module`,
	CHANGE COLUMN `id` `id` CHAR(50) NOT NULL DEFAULT '' AFTER `area`;
```
### 12/11/2022: Thêm tính năng báo cáo lỗi cho module News
```sql
CREATE TABLE `nv4_vi_news_report` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`newsid` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`md5content` CHAR(32) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`post_ip` CHAR(50) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`post_email` VARCHAR(100) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`post_time` INT(11) NOT NULL DEFAULT '0',
	`orig_content` VARCHAR(255) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`repl_content` VARCHAR(255) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	PRIMARY KEY (`id`) USING BTREE,
	UNIQUE KEY `newsid_md5content_post_ip` (`newsid`, `md5content`, `post_ip`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=MyISAM;

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'report_active', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'report_group', '4');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'report_limit', '2');
```
Nếu trong themes/tên_theme/modules/news có file theme.php thì:
- Tìm đến function detail_theme, dòng:
```php
$xtpl->assign('DETAIL', $news_contents);
```
Thêm lên trên:
```php
!empty($news_contents['hometext']) && $news_contents['hometext'] = '<div data-toggle="error-report">' . $news_contents['hometext'] . '</div>';
!empty($news_contents['bodyhtml']) && $news_contents['bodyhtml'] = '<div data-toggle="error-report">' . $news_contents['bodyhtml'] . '</div>';
```

- Tìm đến function detail_theme, dòng:
```php
return $xtpl->text('main');
```

Thay bằng:
```php
$contents = $xtpl->text('main');
if (!empty($module_config[$module_name]['report_active']) and (!empty($module_config[$module_name]['report_group']) and nv_user_in_groups($module_config[$module_name]['report_group']))) {
    $contents .= theme_report($news_contents['id'], $news_contents['newscheckss']);
}

return $contents;
```
- Thêm xuống dưới cùng của file:
```php
/**
 * theme_report()
 * 
 * @param mixed $newsid 
 * @param mixed $newscheckss 
 * @return string 
 */
function theme_report($newsid, $newscheckss)
{
    global $lang_global, $lang_module, $module_name, $module_captcha, $global_config;

    $xtpl = new XTemplate('report.tpl', NV_ROOTDIR . '/themes/default/modules/news');
    $xtpl->assign('LANG', $lang_module);
    $xtpl->assign('GLANG', $lang_global);
    $xtpl->assign('REPORT_URL', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name);
    $xtpl->assign('NEWSID', $newsid);
    $xtpl->assign('NEWSCHECKSS', $newscheckss);

    if (defined('NV_IS_USER')) {
        $xtpl->parse('main.report_email_none');
    }
    // Nếu dùng reCaptcha v3
    if ($module_captcha == 'recaptcha' and $global_config['recaptcha_ver'] == 3) {
        $xtpl->parse('main.recaptcha3');
    }
    // Nếu dùng reCaptcha v2
    elseif ($module_captcha == 'recaptcha' and $global_config['recaptcha_ver'] == 2) {
        $xtpl->parse('main.recaptcha');
    }
    // Nếu dùng captcha hình
    elseif ($module_captcha == 'captcha') {
        $xtpl->parse('main.captcha');
    }

    $xtpl->parse('main');

    return $xtpl->text('main');
}
```

### 07/11/2022: Thêm Quản lý thời gian hiển thị của block
```sql
ALTER TABLE `nv4_vi_blocks_groups` DROP INDEX `exp_time`;
ALTER TABLE `nv4_vi_blocks_groups` DROP COLUMN `exp_time`;
ALTER TABLE `nv4_vi_blocks_groups` ADD COLUMN `dtime_type` CHAR(50) NOT NULL DEFAULT 'regular' AFTER `position`;
ALTER TABLE `nv4_vi_blocks_groups` ADD COLUMN `dtime_details` JSON NULL AFTER `dtime_type`;
UPDATE `nv4_vi_blocks_groups` SET `dtime_details`='[]' WHERE  `bid`!=0;
```

### 03/11/2022 Thêm thời hạn của phiên đăng nhập admin
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'admin_login_duration', '10800');
```

### 31/10/2022  Cho phép khai báo description cho từng function 
```sql
ALTER TABLE `nv4_vi_modfuncs` ADD COLUMN `description` VARCHAR(255) NOT NULL DEFAULT '' AFTER `func_site_title`;
```

### 28/10/2022 Tích hợp module Thông báo đẩy
```sql
INSERT INTO `nv4_setup_extensions` (`id`, `type`, `title`, `is_sys`, `is_virtual`, `basename`, `table_prefix`, `version`, `addtime`, `author`, `note`) VALUES (22, 'module', 'push-notification', 1, 0, 'push-notification', 'push_notification', '4.6.00 1666092814', 1666092814, 'VINADES <contact@vinades.vn>', '');
INSERT INTO `nv4_vi_modules` (`title`, `module_file`, `module_data`, `module_upload`, `module_theme`, `custom_title`, `site_title`, `admin_title`, `set_time`, `main_file`, `admin_file`, `theme`, `mobile`, `description`, `keywords`, `groups_view`, `weight`, `act`, `admins`, `rss`, `sitemap`) SELECT 'push-notification', 'push-notification', 'push_notification', 'push-notification', 'push-notification', 'Thông báo đẩy', '', '', 1666092829, 1, 1, '', '', '', '', '6', MAX(weight)+1, 1, '', 0, 0 FROM `nv4_vi_modules`;
INSERT INTO `nv4_vi_modfuncs` (`func_name`, `alias`, `func_custom_name`, `func_site_title`, `in_module`, `show_func`, `in_submenu`, `subweight`, `setting`) VALUES ('main', 'main', 'Main', '', 'push-notification', 1, 0, 1, '');
INSERT INTO `nv4_vi_modthemes` (`func_id`, `layout`, `theme`) VALUES ((SELECT  func_id FROM nv4_vi_modfuncs WHERE func_name = 'main' AND in_module = 'push-notification'), 'left-main', 'default');
INSERT INTO `nv4_vi_modthemes` (`func_id`, `layout`, `theme`) VALUES ((SELECT  func_id FROM nv4_vi_modfuncs WHERE func_name = 'main' AND in_module = 'push-notification'), 'main', 'mobile_default');

CREATE TABLE `nv4_push` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`receiver_grs` VARCHAR(1000) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`receiver_ids` VARCHAR(1000) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`sender_role` ENUM('system','group','admin') NOT NULL DEFAULT 'system' COLLATE 'utf8mb4_unicode_ci',
	`sender_group` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT '0',
	`sender_admin` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT '0',
	`message` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`link` VARCHAR(500) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	`add_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`exp_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`) USING BTREE
)ENGINE=MyISAM;

CREATE TABLE `nv4_push_status` (
	`pid` INT(11) UNSIGNED NOT NULL,
	`userid` INT(11) UNSIGNED NOT NULL,
	`shown_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`viewed_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`favorite_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`hidden_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	UNIQUE INDEX `pid_userid` (`pid`, `userid`) USING BTREE
)ENGINE=MyISAM;

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'push_active', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'push_default_exp', '604800');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'push_exp_del', '604800');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'push_refresh_time', '30');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'push_max_characters', '200');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'push_numrows', '10');

INSERT INTO `nv4_cronjobs` (`id`, `start_time`, `inter_val`, `inter_val_type`, `run_file`, `run_func`, `params`, `del`, `is_sys`, `act`, `last_time`, `last_result`, `vi_cron_name`) VALUES (10, 1666857600, 1440, 0, 'remove_expired_push.php', 'cron_remove_expired_push', '', 0, 1, 1, 0, 0, 'Xóa thông báo đẩy quá hạn');
```
- Sau khi thêm CSDL, vào ACP và thêm block global.push.php vào khu vực PERSONALAREA đối với theme Default, hoặc khu vực MENU SITE đối với theme Mobile-default. Nếu theme không có các khu vực đó, hãy thêm block này vào một khu vực nào đó ở phía trên header của site với thuộc tính Áp dụng cho module: Tất cả các module.

- Thêm vào file themes/tên_theme/modules/users/groups.tpl như [ở đây](https://github.com/nukeviet/nukeviet/blob/f2526c9ffc078b8f9eefe1a4b47266d14ab0c12b/themes/default/modules/users/groups.tpl#L209-L211) và [ở đây](https://github.com/nukeviet/nukeviet/blob/f2526c9ffc078b8f9eefe1a4b47266d14ab0c12b/themes/default/modules/users/groups.tpl#L370-L397)

- Thêm vào file themes/Tên_theme/config.ini như [ở đây](https://github.com/nukeviet/nukeviet/blob/f2526c9ffc078b8f9eefe1a4b47266d14ab0c12b/themes/default/config.ini#L198-L206)

### 12/10/2022 Thêm quản lý nút ẩn/hiện mật khẩu
```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'passshow_button', '0');
```

- Mở file themes/tên_theme/modules/users/ajax_login.tpl và thêm vào trước `<!-- END: main -->` đoạn mã sau:
```js
<script>
$(function() {
    // Ẩn/hiển thị mật khẩu
    "function" === typeof addPassBtn && addPassBtn()
})
</script>
```

- Mở file themes/tên_theme/theme.php, tìm đến `foreach ($html_links as $links) {` thêm lên trên:
```php
    // CSS của nút ẩn/hiện mật khẩu
    if (($global_config['passshow_button'] === 1) or ($global_config['passshow_button'] === 2 and defined('NV_IS_USER')) or ($global_config['passshow_button'] === 3 and defined('NV_IS_ADMIN'))) {
        $html_links[] = [
            'rel' => 'stylesheet',
            'href' => ASSETS_STATIC_URL . '/js/show-pass-btn/bootstrap3-show-pass.css'
        ];
    }
```

Tìm đến `foreach ($html_js as $js) {` thêm lên trên:
```php
    // JS của nút ẩn/hiện mật khẩu
    if (($global_config['passshow_button'] === 1) or ($global_config['passshow_button'] === 2 and defined('NV_IS_USER')) or ($global_config['passshow_button'] === 3 and defined('NV_IS_ADMIN'))) {
        $html_js[] = [
            'ext' => 1,
            'content' => ASSETS_STATIC_URL . '/js/show-pass-btn/bootstrap3-show-pass.js'
        ];
    }
```

Mặc định không tích hợp nút ẩn/hiện mật khẩu. Để thay đổi, vào Cấu hình -> Thiết lập an ninh -> Tích hợp nút «Hiển thị/ẩn mật khẩu»

### 09/10/2022 Thêm function nv_sendmail_async
Tìm tất cả khu vực có sử dụng hàm nv_sendmail bằng từ khóa `nv_sendmail(`. Nếu tại đây không kiểm tra kết quả mà hàm nv_sendmail trả về (không có biến kiểu như `$send = nv_sendmail(...);`) thì thay thế bằng `nv_sendmail_async(` sẽ khiến cho tốc độ phản hồi nhanh hơn nhiều.

### 22/08/2022 tách error log và notice log ra 2 file riêng tiện theo dõi

Chú ý file includes/constants.php có thêm
```php
// Ten file notice_log
define('NV_NOTICELOGS_FILENAME', 'notice_log');
```

Sau dòng
```php
define('NV_ERRORLOGS_FILENAME', 'error_log');
```

### 15/08/2022 thêm chức năng đọc báo cho module news.

Các câu lệnh SQL
```sql
ALTER TABLE `nv4_vi_news_row_histories` ADD voicedata text NULL DEFAULT NULL COMMENT 'Data giọng đọc json' AFTER `bodyhtml`;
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

[Hướng dẫn cập nhật giao diện tại đây](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-giao-di%E1%BB%87n-t%C6%B0%C6%A1ng-th%C3%ADch-t%E1%BB%AB-NukeViet-4.4.05-l%C3%AAn-NukeViet-4.4.06#c%E1%BA%ADp-nh%E1%BA%ADt-giao-di%E1%BB%87n-module-news)

### 20/07/2022 Fix lỗi selectable của ui-jquery:
Lưu ý khi nâng cấp jquery-ui:
Mở file jquery-ui.min.css, tìm đến các khu vực có từ khóa `touch-action:none`.
- Nếu css chỉ chứa `-ms-touch-action:none;touch-action:none` thì thêm vào sau tên css đó `:not(.accept-touch-action)`.

Ví dụ:
```css
.ui-draggable-handle{-ms-touch-action:none;touch-action:none}
```
Sửa thành:
```css
.ui-draggable-handle:not(.accept-touch-action){-ms-touch-action:none;touch-action:none}
```

- Nếu ngoài `-ms-touch-action:none;touch-action:none` còn chứa các thuộc tính khác thì cần tách css đó ra thành 2 như ví dụ sau:
```css
.ui-resizable-handle{position:absolute;font-size:0.1px;display:block;-ms-touch-action:none;touch-action: none}
```
Sửa thành:
```css
.ui-resizable-handle{position:absolute;font-size:0.1px;display:block}.ui-resizable-handle:not(.accept-touch-action){-ms-touch-action:none;touch-action: none}
```

### 04/07/2022 Thêm phương thức xác thực API bằng md5
```
ALTER TABLE `nv4_authors_api_credential` CHANGE `auth_method` `auth_method` ENUM('none','password_verify','md5_verify') NOT NULL DEFAULT 'password_verify' COMMENT 'Phương thức xác thực';
```

### 16/06/2022 tính năng lịch sử bài viết, lịch sử thay đổi status news

```sql
ALTER TABLE `nv4_vi_news_logs` ADD log_key varchar(60) NOT NULL DEFAULT '' COMMENT 'Khóa loại log, tùy vào lập trình' AFTER userid, ADD INDEX log_key (log_key);
ALTER TABLE `nv4_vi_news_logs` ADD INDEX `status` (`status`);
ALTER TABLE `nv4_vi_news_logs` CHANGE note note varchar(255) NOT NULL DEFAULT '';

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'active_history', '0');

CREATE TABLE nv4_vi_news_row_histories (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  new_id int(11) unsigned NOT NULL DEFAULT '0',
  historytime int(11) unsigned NOT NULL DEFAULT '0',
  catid smallint(5) unsigned NOT NULL DEFAULT '0',
  listcatid varchar(255) NOT NULL DEFAULT '',
  topicid smallint(5) unsigned NOT NULL DEFAULT '0',
  admin_id mediumint(8) unsigned NOT NULL DEFAULT '0' COMMENT 'ID người đăng',
  author varchar(250) NOT NULL DEFAULT '',
  sourceid mediumint(8) unsigned NOT NULL DEFAULT '0',
  publtime int(11) unsigned NOT NULL DEFAULT '0',
  exptime int(11) unsigned NOT NULL DEFAULT '0',
  archive tinyint(1) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL DEFAULT '',
  alias varchar(250) NOT NULL DEFAULT '',
  hometext text NOT NULL,
  homeimgfile varchar(255) DEFAULT '',
  homeimgalt varchar(255) DEFAULT '',
  inhome tinyint(1) unsigned NOT NULL DEFAULT '0',
  allowed_comm varchar(255) DEFAULT '',
  allowed_rating tinyint(1) unsigned NOT NULL DEFAULT '0',
  external_link tinyint(1) unsigned NOT NULL DEFAULT '0',
  instant_active tinyint(1) NOT NULL DEFAULT '0',
  instant_template varchar(100) NOT NULL DEFAULT '',
  instant_creatauto tinyint(1) NOT NULL DEFAULT '0',
  titlesite varchar(255) NOT NULL DEFAULT '',
  description text NOT NULL,
  bodyhtml longtext NOT NULL,
  keywords varchar(255) default '',
  sourcetext varchar(255) default '',
  files TEXT NULL DEFAULT NULL,
  tags TEXT NULL DEFAULT NULL,
  internal_authors VARCHAR(255) NOT NULL DEFAULT '',
  imgposition tinyint(1) NOT NULL default '1',
  layout_func varchar(100) DEFAULT '',
  copyright tinyint(1) NOT NULL default '0',
  allowed_send tinyint(1) NOT NULL default '0',
  allowed_print tinyint(1) NOT NULL default '0',
  allowed_save tinyint(1) NOT NULL default '0',
  changed_fields text NOT NULL COMMENT 'Các field thay đổi',
  PRIMARY KEY (id),
  KEY new_id (new_id),
  KEY historytime (historytime),
  KEY admin_id (admin_id)
) ENGINE=MyISAM COMMENT 'Lịch sử bài viết';
```

### 02/06/2022 mở rộng trường lưu kích thước file upload

```sql
ALTER TABLE `nv4_upload_file` CHANGE `filesize` `filesize` DOUBLE NOT NULL DEFAULT '0';
```

### 02/06/2022 mở rộng trường admins bảng module

```sql
ALTER TABLE `nv4_vi_modules` CHANGE `admins` `admins` VARCHAR(4000) NOT NULL DEFAULT '';
```

### [Cập nhật module RSS-feeds - 30/05/2022](https://github.com/nukeviet/nukeviet/commit/1a51dd8c383720d436911561cbc7fa6ec29213ea)
* Themes/tên_theme/css/feeds.css: Thay toàn bộ nội dung bằng nội dung giống như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/nukeviet4.6/themes/default/css/feeds.css).

### [Fix lỗi block global.rss.php - 16/05/2022](https://github.com/nukeviet/nukeviet/commit/1be6660961049ce23da08831b182d5de4fc62b54)
Mở: themes/tên_theme/modules/feeds/global.rss.tpl (nếu có)
Tìm:
```html
<!-- BEGIN: main  -->
```
Thêm xuống dưới:
```html
<style>
.nv-block-rss li::after {
    display: block;
    content: "";
    clear: both;
}
.nv-block-rss img {
    float: left;
    width: 180px;
    height: 120px;
    background-color: #fff;
    background-position: center;
    background-repeat: no-repeat;
    background-size:cover;
}
@media (max-width: 499.98px) {
    .nv-block-rss img {
        width: 120px;
        height: 80px;
    }
}
</style>
```

### [Chuyển $global_config['core_cdn_url'] từ includes/constants.php ra config.php - 11/05/2022](https://github.com/nukeviet/nukeviet/commit/6bfd67b305dabffe851994f57cf232f962648f04)
Mở file config.php ở thư mục gốc của site, thêm xuống dưới cùng:
```php
$global_config['core_cdn_url'] = 'https://cdn.jsdelivr.net/gh/nukeviet/nukeviet@nukeviet4.6/';
```
### [Thêm bật/tắt hỗ trợ tìm kiếm chữ Việt không dấu  - 09/05/22](https://github.com/nukeviet/nukeviet/commit/a228cf0d98dbe07181efc8fbe4fe5fcdfc405f1b)
```sql
INSERT INTO `nv4_config` (`config_name`, `config_value`) VALUES ('unsign_vietwords', '1');
```

### [Cập nhật các files TPL để có thể chạy CDN  - 06/05/22](https://github.com/nukeviet/nukeviet/commit/48879fbcdfbc15678177aa5ab46025a75444682c)
(Tùy chỉnh dưới đây không bắt buộc)

Tìm theo chế độ Regular Expression:
```
((NV_BASE_SITEURL|NV_STATIC_URL)[\}\s\.\{]*NV_ASSETS_DIR)([\}\s\.'"]*/(css|fonts|images|js(/(amr-player|clipboard|cropper|chart|DOMPurify|jquery|jquery-ui|language|perfect-scrollbar|plupload|select2|star-rating|superfish))?)/(.+)\.(js|css|svg)(\\|\?|'|"))
```
Thay thế bằng:
```
ASSETS_STATIC_URL$3
```
(Riêng các file sau không thay thế: admin/settings/cdn_backendhost.php và trong thư mục install).

Cần kiểm tra xem các khu vực vừa thay thế đó có đúng là đường dẫn đến các file có trong thư mục assets của kho mã nguồn NukeViet hay không: https://github.com/nukeviet/nukeviet/tree/nukeviet4.6/assets. Nếu không, cần hoàn lại như cũ.

Tiếp theo: Tìm theo chế độ Regular Expression:
```
ASSETS_STATIC_URL([\}\s\.'"]+/js/(language/|select2/i18n/)(([a-zA-Z0-9\-_\.\{\}]+)\.js))
```
Và thay thế bằng:
```
ASSETS_LANG_STATIC_URL$1
```


### [Thêm quản lý việc thêm chuỗi truy vấn vào cuối tệp tĩnh - 05/05/2022](https://github.com/nukeviet/nukeviet/commit/2509f324529130aaa63a7cc9049da0334f059d8d)
```sql
INSERT INTO `nv4_config` (`config_name`, `config_value`) VALUES ('static_noquerystring', '0');
```

### [Hỗ trợ CDN jsDelivr - 03/05/2022](https://github.com/nukeviet/nukeviet/commit/93b6f7ea7347215370907e60a3b45bc32d2801c8)

Hỗ trợ thay thế URL tương đối của các file tĩnh trong thư assets bằng URL tuyệt đối đến các file tương ứng trên kho mã nguồn NukeViet thông qua mạng CDN jsDelivr (sử dụng ASSETS_STATIC_URL thay thế cho NV_STATIC_URL . NV_ASSETS_DIR)
```sql
INSERT INTO `nv4_config` (`config_name`, `config_value`) VALUES ('assets_cdn', '0');
```
Và vào trong Cấu hình chung của site để Bật/Tắt tính năng "Sử dụng các file tĩnh có sẵn trên Kho mã nguồn NukeViet kết hợp mạng CDN jsDelivr".

Tìm tất cả (ngoại trừ file data/config/config_global.php) bằng từ khóa:
```php
$global_config['cdn_url']
```
Nếu phía trước nó có `http://` hoặc `https://` hoặc `//' cần xóa nó đi

### [Thêm Tải trước file tùy thuộc vào từng theme - 01/05/2022](https://github.com/nukeviet/nukeviet/commit/4445d71890f790f1e546cbf291ecdbf47e12f9d7)
(Tùy chỉnh dưới đây không bắt buộc)

- themes/tên_theme/theme.php: Tìm đến:
```php
function nv_site_theme($contents, $full = true)
{
    global [...];
```
Sửa thành:
```php
function nv_site_theme($contents, $full = true)
{
    global [...], $custom_preloads;
```
Ở trong function nv_site_theme xác định giá trị của biến $custom_preloads - tải trước tập tin, ví dụ:
```php
    // XÁC ĐỊNH BIẾN $custom_preloads - TẢI TRƯỚC TẬP TIN (không bắt buộc)
    // Các tập tin hình ảnh, font chữ được liệt kê trong các file css nguồn
    // theo mặc định sẽ được tải sau khi trình duyệt đã phân tích xong toàn bộ file css.
    // Tải trước các tập tin hình ảnh, font chữ này sẽ khiến việc load trang nhanh hơn.
    // Thuộc tính 'as' và 'href' bắt buộc khai báo, thuộc tính 'type' - không bắt buộc,
    // thuộc tính 'crossorigin' - bắt buộc nếu tập tin đòi hỏi CORS (ví dụ: font chữ).
    // Nếu đường dẫn của tập tin trong file css nguồn là tương đối thì giá trị của thuộc tính 'href'
    // sẽ là đường dẫn đến nó tính từ thư mục gốc của site (tương tự như của file css nguồn).
    $custom_preloads[] = [
        'as' => 'font',
        // File fontawesome-webfont.woff2 được tải từ font-awesome.min.css,
        // nên đường dẫn đến thư mục của font-awesome.min.css thế nào thì của fontawesome-webfont.woff2 như thế
        'href' => NV_STATIC_URL . NV_ASSETS_DIR . '/fonts/fontawesome-webfont.woff2',
        'type' => 'font/woff2',
        'crossorigin' => true
    ];
```
Thêm tương tự như trên đối với các tập tin mà bạn muốn tải trước.

### [Fix lỗi URL khi bật plugin get_rewrite_domain - 06/04/2022](https://github.com/nukeviet/nukeviet/commit/3d908bdceeac8e1d452c6e8d9ea8235d3a56ca8a)
Tìm tất cả chỗ nào có: `NV_MY_DOMAIN . nv_url_rewrite(..., true)` hoặc `NV_MAIN_DOMAIN . nv_url_rewrite(..., true)` (... là URL nào đó), thay bằng:
`urlRewriteWithDomain(..., NV_MY_DOMAIN)` hoặc `urlRewriteWithDomain(..., NV_MAIN_DOMAIN)`. Ví dụ:
```php
$current_page_url = NV_MAIN_DOMAIN . nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA, true);
```
Thay bằng:
```php
$current_page_url = urlRewriteWithDomain(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA, NV_MAIN_DOMAIN);
```
Note: Tìm kiếm nhanh các tổ hợp này bằng cách sử dụng Regular Expresion:
```
(NV_MY_DOMAIN|NV_MAIN_DOMAIN)\s*\.\s*nv_url_rewrite\(([^,]+),\s*true\)
```
và thay thế bằng:
```
urlRewriteWithDomain($2, $1)
```

### [Cấu hình việc kiểm tra và thực thi cronjobs - 23/02/2022](https://github.com/nukeviet/nukeviet/commit/04f34bf75792c91e68e96b4a40fc6faf58379a72)
```sql
INSERT INTO `nv4_config` (`module`, `config_name`, `config_value`) VALUES 
('site', 'cronjobs_last_time', '0'),
('site', 'cronjobs_interval', '5'),
('site', 'cronjobs_launcher', 'system');
DELETE FROM `nv4_config` WHERE  `module`='global' AND `config_name`='cronjobs_next_time';
```

### [Fix lỗi không thêm được plugin/hook 19/02/2022](https://github.com/nukeviet/nukeviet/commit/600592a0a834a687098ef934adeca64c1387c8bd)
Lưu ý khi thêm plugin/hook: Để tránh lỗi 500, ở tất cả các plugin/hook (được lưu trong thư mục includes/plugin) nếu có function thì function đó cần phải để trong vòng điều kiện kiểu như:
```php
if (!function_exists('ten_function') {
    function ten_function() {
....
    }
}
```

### [Bổ sung OpenSearch cho site - 18/02/2022](https://github.com/nukeviet/nukeviet/commit/2380a80cb91df9049cd158f1376ae11f0f40c8b1)
```sql
INSERT INTO `nv4_config` (`lang`, `config_name`, `config_value`) VALUES ('vi', 'opensearch_link', '');
```
- themes/tên_theme/theme.php

Tìm đến function `nv_site_theme`, ở dòng `global` thêm vào `$opensearch_link`

Tìm đến dòng:
```php
foreach ($html_links as $links) {
```
Thêm lên trên:
```php
    if (!empty($opensearch_link)) {
        foreach ($opensearch_link as $ol => $nd) {
            if ($ol == 'site') {
                $html_links[] = [
                    'rel' => 'search',
                    'type' => 'application/opensearchdescription+xml',
                    'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=seek&' . NV_OP_VARIABLE . '=opensearch',
                    'title' => $nd[0]
                ];
            } else {
                if (!empty($site_mods[$ol]['is_search'])) {
                    $html_links[] = [
                        'rel' => 'search',
                        'type' => 'application/opensearchdescription+xml',
                        'href' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=seek&' . NV_OP_VARIABLE . '=opensearch/' . $ol,
                        'title' => $nd[0]
                    ];
                }
            }
        }
    }
```
- Truy cập `https://mysite.com/admin/index.php?language=vi&nv=modules&op=show&mod=seek` để hệ thống nhận diện function mới của module Seek.
- Truy cập `https://mysite.com/admin/index.php?language=vi&nv=seotools&op=linktags` để cấu hình "thẻ link OpenSearch cho việc tìm kiếm tại các khu vực"

### [Thêm tùy chỉnh Buộc đăng xuất khỏi tài khoản người dùng khi đăng nhập admin - 17/02/2022](https://github.com/nukeviet/nukeviet/commit/6f7ea39badd0373179f4db082ad50cf4900fc41b)
```sql
INSERT INTO `nv4_config` (`config_name`, `config_value`) VALUES ('admin_user_logout', '0');
```

### [Thay đổi cơ chế Đăng nhập/thoát của module Thành viên - 19/01/2022](https://github.com/nukeviet/nukeviet/commit/062d9546cb33f51aefd1cf471c2a96602604020b)
```sql
CREATE TABLE `nv4_users_login` (
	`userid` MEDIUMINT(8) UNSIGNED NOT NULL,
	`clid` CHAR(32) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`logtime` INT(11) UNSIGNED NOT NULL,
	`mode` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
	`agent` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`ip` CHAR(50) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`openid` VARCHAR(255) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
	UNIQUE INDEX `userid` (`userid`, `clid`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB;
```

### [Thêm thiết lập an ninh: Lọc các mã HTML nguy hiểm - 07/01/2022](https://github.com/nukeviet/nukeviet/commit/2f8b4b6d790874ea820d16502792cf843ae80e04)
```sql
INSERT INTO `nv4_config` (`lang`,`module`,`config_name`, `config_value`) VALUES ('sys','global','XSSsanitize', '1');
INSERT INTO `nv4_config` (`lang`,`module`,`config_name`, `config_value`) VALUES ('sys','global','admin_XSSsanitize', '1');
```

### [Loại bỏ trường hợp tự động thêm rel="noopener noreferrer nofollow" vào link của menu - 03/01/2022](https://github.com/nukeviet/nukeviet/commit/45dc05813ce4c08a467331b4c69fcebbbec3c566)
Tìm ở tất cả các file trong thư mục themes/tên_theme/modules/menu/:
```html
<a... href="..."...>
```
Sửa thành:
```html
<a... href="..." rel="dofollow"...>
```

### [Thêm cấu hình tải trước tài nguyên - 01/01/2022](https://github.com/nukeviet/nukeviet/commit/122634656a5ed686cea1e0041fa7bd978dd359e7)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'resource_preload', '1');
```
Vào khu vực Cấu hình chung của site và thiết lập thuộc tính "Áp dụng tải trước tài nguyên".

### [ Thêm thiết lập Cross-Site: Không chặn truy vấn POST có chứa các biến được phép - 27/12/2021](https://github.com/nukeviet/nukeviet/commit/6b6eb61014f6a2159729488ede4af22ce4cc64d3)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'crosssite_allowed_variables', '');
```

…được phép
### [Fix lỗi JS của module Users - 25/12/2021](https://github.com/nukeviet/nukeviet/commit/9749089435b0a2e961fc6f8633b5af82245189c5)
* themes/tên_theme/js/users.js:

Tìm đến:
```js
    $('body').on('click', '[data-toggle=login2step_change]', function(e) {
        e.preventDefault();
```
Thay bằng:
```js
    $('body').on('click', '[data-toggle=login2step_change]', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();
```

### [Thêm tính năng "Buộc đăng nhập lại" ở mọi nơi - 23/12/2021](https://github.com/nukeviet/nukeviet/commit/6f0aeaeedc5ba201e2e088fac566e85641630342)
*  themes/tên_theme/js/two-step-verification.js (nếu có):

Tìm đến trong function opt_validForm:
```js
            } else {
                window.location.href = (typeof d.redirect != 'undefined' && d.redirect != '') ? d.redirect : window.location.href;
            }
```
Thay bằng:
```js
            } else if (d.status == "ok") {
                if (typeof d.mess != 'undefined' && d.mess != '') {
                    alert(d.mess)
                }
                window.location.href = (typeof d.redirect != 'undefined' && d.redirect != '') ? d.redirect : window.location.href;
            }
```
* themes/tên_theme/modules/two-step-verification/config.tpl (nếu có):

Tìm đến ```<form...>...</form>``` thêm vào trong đoạn mã giống như [ở đây](https://github.com/nukeviet/nukeviet/blob/6f0aeaeedc5ba201e2e088fac566e85641630342/themes/default/modules/two-step-verification/config.tpl#L44-L50)

* themes/tên_theme/modules/users/info.tpl (nếu có):

+Tìm đến ```<!-- END: edit_safemode -->``` Thêm xuống dưới đoạn mã giống [ở đây](https://github.com/nukeviet/nukeviet/blob/6f0aeaeedc5ba201e2e088fac566e85641630342/themes/default/modules/users/info.tpl#L47-L49)

+Tìm đến khu vực ```<!-- BEGIN: tab_edit_username -->...<!-- END: tab_edit_username -->``` thêm vào trong đoạn mã giống [ở đây](https://github.com/nukeviet/nukeviet/blob/6f0aeaeedc5ba201e2e088fac566e85641630342/themes/default/modules/users/info.tpl#L182-L190)

+Tìm đến khu vực ```<!-- BEGIN: tab_edit_email -->...<!-- END: tab_edit_email -->``` thêm vào trong đoạn mã giống [ở đây](https://github.com/nukeviet/nukeviet/blob/6f0aeaeedc5ba201e2e088fac566e85641630342/themes/default/modules/users/info.tpl#L242-L250)

+Tìm đến khu vực ```<!-- BEGIN: tab_edit_password -->...<!-- END: tab_edit_password -->``` thêm vào trong đoạn mã giống [ở đây](https://github.com/nukeviet/nukeviet/blob/6f0aeaeedc5ba201e2e088fac566e85641630342/themes/default/modules/users/info.tpl#L289-L297)

+Tìm đến ```<!-- END: tab_edit_safemode -->``` Thêm xuống dưới đoạn mã giống [ở đây](https://github.com/nukeviet/nukeviet/blob/6f0aeaeedc5ba201e2e088fac566e85641630342/themes/default/modules/users/info.tpl#L657-L681)

### [Fix lỗi reCaptcha ở khu vực lostpass của module Users - 20/12/2021](https://github.com/nukeviet/nukeviet/commit/009de3bbfbb75ef7c1ae095ed9704aa6cf962eae)
- themes/tên_theme/js/users.js, tìm đến dòng 327:
```js
if (($('[data-toggle=recaptcha]', $(a)).length || $("[data-recaptcha3]", $(a).parent()).length) && $("[name=step]", a).val() == 'step1') {
```
Thay bằng:
```js
if (($('[data-toggle=recaptcha]', $(a)).length || $("[data-recaptcha2], [data-recaptcha3]", $(a).parent()).length) && $("[name=step]", a).val() == 'step1') {
```
- themes/tên_theme/modules/users/lostpass_form.tpl, tìm đến dòng 49:
```html
<input type="hidden" name="checkss" value="{DATA.checkss}" />
```
Thêm xuống dưới:
```html
<input type="hidden" name="gcaptcha_session" value="" />
```

### [Fix lỗi không đăng nhập được bằng IE11 - 20/12/2021](https://github.com/nukeviet/nukeviet/commit/ece60e8aa154595d312c6da0b7bbee940e7c144f)
Đã sửa lại [ở đây](https://github.com/nukeviet/nukeviet/commit/f0c4726f12d50bf35bf7f65ca8023113eccba21a).

- themes/tên_theme/js/users.js, Tìm function login_check và thay thế bằng:
```js
function login_check(val, type, max, min) {
    if ('' == val || val.length > max || val.length < min) return false;
    if (type == '1' && !/^[0-9]+$/.test(val)) return false;
    if (type == '2' && !/^[a-z0-9]+$/i.test(val)) return false;
    if (type == '3' && !/^[a-z0-9]+[a-z0-9\-\_\s]+[a-z0-9]+$/i.test(val)) return false;
    if (type == '4' && nv_unicode_login_pattern.test(val)) return false;
    return true;
}
```

### [Fix Lỗi không thể tạo tài khoản tường lửa](https://github.com/nukeviet/nukeviet/commit/cdc7fac4802f99a81221cb5d6f3411b39394d1f8)
```sql
ALTER TABLE `nv4_authors_config`
	CHANGE COLUMN `mask` `mask` TINYINT(4) NOT NULL DEFAULT '0' AFTER `keyname`;
```

### [Thêm quản lý việc kiểm tra URL người dùng](https://github.com/nukeviet/nukeviet/commit/d8b2108541689c00fb4cf4c195dc37d83e27642c)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES 
('sys', 'global', 'end_url_variables', ''),
('sys', 'global', 'request_uri_check', 'page');
```

### [Thêm nhận diện CoccocBot](https://github.com/nukeviet/nukeviet/commit/785a9b3815657dcc1fe49cde695d3b966578ffa4)
```sql
INSERT INTO `nv4_counter` (`c_type`, `c_val`) VALUES 
('bot', 'coccocbot'),
('browser', 'coccocbot');
UPDATE `nv4_counter` SET `c_val`='coccoc' WHERE  `c_type`='browser' AND `c_val`='cococ';
```

### Fix lỗi không gõ được chữ trong module Banners

themes/tên_theme/js/banners.js

Tìm đến:
```js
    $('body').on('keypress', '[data-toggle=errorHidden][data-event=keypress]', function(e) {
        e.preventDefault();
        $(this).parent().removeClass("has-error")
    });
```
Thay bằng:
```js
    $('body').on('keypress', '[data-toggle=errorHidden][data-event=keypress]', function() {
        $(this).parent().removeClass("has-error")
    });
```

### Thêm vị trí mặc định của hook

themes/tên_theme/theme.php:

Tìm đến:
```html
    $xtpl = new XTemplate($layout_file, NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/layout');
```
Thêm lên trên:
```html
    // Hook sector 4
    nv_apply_hook('', 'sector4');
```

### Phương thức xác thực API

```sql
ALTER TABLE `nv4_authors_api_credential` ADD `auth_method` ENUM('none','password_verify') NOT NULL DEFAULT 'password_verify' COMMENT 'Phương thức xác thực' AFTER `credential_ips`;
```

### [Thêm tùy chọn email_dot_equivalent trong module Users](https://github.com/nukeviet/nukeviet/commit/1438800a64fde086dc0c00a8d7898b6f9f36a2e6)

Tùy chọn xác định email có dấu chấm trong phần trước @ là phiên bản của email không có dấu chấm hay không. Mặc định là Có
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'email_dot_equivalent', '1');
```

### [Sửa block global.company_info](https://github.com/nukeviet/nukeviet/commit/854e26f1300eed042f643a6793e3c5d9f27c6f4d)
* themes/tên_theme/blocks/global.company_info.tpl:

Tìm đến:
```html
<div class="modal fade company-map-modal" id="company-map-modal-{DATA.bid}" data-trigger="false" data-apikey="{DATA.company_mapapikey}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <iframe allowfullscreen class="company-map" id="company-map-{DATA.bid}" data-src="{DATA.company_mapurl}" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/index.html" data-loaded="false"></iframe>
            </div>
        </div>
    </div>
</div>
```
Thay bằng:
```html
<div class="modal fade company-map-modal" id="company-map-modal-{DATA.bid}" data-src="{DATA.company_mapurl}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body"></div>
        </div>
    </div>
</div>
```
* themes/tên_theme/js/main.js:

Tìm đến:
```js
    // Google map
    if ($('.company-address').length) {
        $('.company-map-modal').on('shown.bs.modal', function() {
            var iframe = $(this).find('iframe');
            if (!iframe.data('loaded')) {
                iframe.attr('src', iframe.data('src'));
                iframe.data('loaded', true);
            }
        });
    };
```
Thay bằng:
```js
    // Google map
    if ($('.company-address').length) {
        $('.company-map-modal').on('shown.bs.modal', function() {
            if (!$('iframe', this).length) {
                $('.modal-body', this).html('<iframe class="company-map" frameborder="0" src="' + $(this).data('src') +'" allowfullscreen></iframe>')
            }
        })
    };
```

### [Thêm module Zalo vào hệ thống](https://github.com/nukeviet/nukeviet/commit/a8104acedc9cd0751a65c1d022ebc6030379fa5f)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOASecretKey', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'zaloWebhookIPs', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'check_zaloip_expired', '0');
DELETE FROM `nv4_authors_module` WHERE  `module`='zalo';
INSERT INTO `nv4_setup_extensions` (`type`, `title`, `is_sys`, `basename`, `table_prefix`, `version`, `addtime`, `author`) VALUES ('module', 'zalo', '1', 'zalo', 'zalo', '4.6.00 1637048941', UNIX_TIMESTAMP(), 'VINADES.,JSC <contact@vinades.vn>');
INSERT INTO `nv4_vi_modules` (`title`, `module_file`, `module_data`, `module_upload`, `module_theme`, `custom_title`, `admin_title`, `set_time`, `admin_file`, `keywords`, `groups_view`, `weight`, `act`, `rss`, `sitemap`) VALUES ('zalo', 'zalo', 'zalo', 'zalo', 'zalo', 'Zalo', 'Zalo', UNIX_TIMESTAMP(), 1, '', '3', (SELECT MAX(p.weight) FROM `nv4_vi_modules` p)+1, 1, 0, 0);

CREATE TABLE `nv4_zalo_settings` (
	`skey` CHAR(100) NOT NULL,
	`type` CHAR(20) NOT NULL DEFAULT '',
	`svalue` TEXT NOT NULL,
	UNIQUE INDEX `info_key` (`skey`, `type`)
);

CREATE TABLE `nv4_zalo_followers` (
	`user_id` CHAR(30) NOT NULL,
	`app_id` CHAR(30) NOT NULL,
	`user_id_by_app` CHAR(30) NOT NULL DEFAULT '',
	`display_name` VARCHAR(250) NOT NULL DEFAULT '',
	`avatar120` VARCHAR(250) NOT NULL DEFAULT '',
	`avatar240` VARCHAR(250) NOT NULL DEFAULT '',
	`user_gender` CHAR(1) NOT NULL DEFAULT '',
	`tags_info` TEXT NOT NULL,
	`notes_info` TEXT NOT NULL,
	`isfollow` TINYINT(1) NOT NULL DEFAULT '1',
	`weight` MEDIUMINT(8) NOT NULL DEFAULT '0',
	`name` CHAR(100) NOT NULL DEFAULT '',
	`phone_code` CHAR(10) NOT NULL DEFAULT '',
	`phone_number` CHAR(20) NOT NULL DEFAULT '',
	`address` VARCHAR(250) NOT NULL DEFAULT '',
	`city_id` CHAR(10) NOT NULL DEFAULT '',
	`district_id` CHAR(10) NOT NULL DEFAULT '',
	`is_sync` TINYINT(1) NOT NULL DEFAULT '0',
	`updatetime` INT(11) NOT NULL DEFAULT '0',
	UNIQUE INDEX `user_id` (`user_id`)
);

CREATE TABLE `nv4_zalo_tags` (
	`alias` CHAR(50) NOT NULL,
	`name` CHAR(100) NOT NULL,
	UNIQUE INDEX `alias` (`alias`)
);

CREATE TABLE `nv4_zalo_tags_follower` (
	`tag` CHAR(50) NOT NULL,
	`user_id` CHAR(30) NOT NULL,
	UNIQUE INDEX `tag` (`tag`, `user_id`)
);

CREATE TABLE `nv4_zalo_conversation` (
	`message_id` CHAR(50) NOT NULL,
	`user_id` CHAR(30) NOT NULL,
	`src` TINYINT(1) NOT NULL DEFAULT '0',
	`time` INT(11) NOT NULL DEFAULT '0',
	`type` CHAR(20) NOT NULL DEFAULT '',
	`message` TEXT NOT NULL,
	`links` TEXT NOT NULL,
	`thumb` VARCHAR(250) NOT NULL DEFAULT '',
	`url` VARCHAR(250) NOT NULL DEFAULT '',
	`description` TEXT NOT NULL,
	`location` CHAR(150) NOT NULL DEFAULT '',
	`note` TEXT NOT NULL,
	`displayed` TINYINT(1) NOT NULL DEFAULT '0',
	PRIMARY KEY (`message_id`)
);

CREATE TABLE `nv4_zalo_upload` (
	`id` TINYINT(8) NOT NULL AUTO_INCREMENT,
	`type` CHAR(50) NOT NULL,
	`extension` CHAR(10) NOT NULL,
	`file` VARCHAR(250) NOT NULL,
	`localfile` VARCHAR(250) NOT NULL DEFAULT '',
	`width` SMALLINT(4) NOT NULL DEFAULT '0',
	`height` SMALLINT(4) NOT NULL DEFAULT '0',
	`zalo_id` VARCHAR(250) NOT NULL DEFAULT '',
	`description` VARCHAR(250) NOT NULL DEFAULT '',
	`addtime` INT(11) NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`),
	INDEX `type` (`type`)
);

CREATE TABLE `nv4_zalo_template` (
	`id` SMALLINT(4) NOT NULL AUTO_INCREMENT,
	`type` CHAR(10) NOT NULL,
	`content` TEXT NOT NULL,
	PRIMARY KEY (`id`)
);

CREATE TABLE `nv4_zalo_article` (
	`id` MEDIUMINT(8) NOT NULL AUTO_INCREMENT,
	`zalo_id` CHAR(100) NOT NULL DEFAULT '',
	`token` TEXT NOT NULL,
	`type` CHAR(10) NOT NULL DEFAULT '',
	`title` VARCHAR(150) NOT NULL DEFAULT '',
	`author` CHAR(50) NOT NULL DEFAULT '',
	`cover_type` CHAR(20) NOT NULL DEFAULT '',
	`cover_photo_url` VARCHAR(250) NOT NULL DEFAULT '',
	`cover_video_id` CHAR(100) NOT NULL DEFAULT '',
	`cover_view` CHAR(10) NOT NULL DEFAULT 'horizontal',
	`cover_status` CHAR(10) NOT NULL DEFAULT 'hide',
	`description` TEXT NOT NULL,
	`body` TEXT NOT NULL,
	`related_medias` TEXT NOT NULL,
	`tracking_link` VARCHAR(250) NOT NULL DEFAULT '',
	`video_id` CHAR(100) NOT NULL DEFAULT '',
	`video_avatar` VARCHAR(250) NOT NULL DEFAULT '',
	`status` CHAR(10) NOT NULL DEFAULT 'show',
	`comment` CHAR(10) NOT NULL DEFAULT 'show',
	`create_date` INT(11) NOT NULL DEFAULT '0',
	`update_date` INT(11) NOT NULL DEFAULT '0',
	`total_view` INT(11) NOT NULL DEFAULT '0',
	`total_share` INT(11) NOT NULL DEFAULT '0',
	`is_sync` TINYINT(1) NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`),
	UNIQUE INDEX `zalo_id` (`zalo_id`),
	INDEX `is_sync` (`is_sync`)
);

CREATE TABLE `nv4_zalo_video` (
	`id` MEDIUMINT(8) NOT NULL AUTO_INCREMENT,
	`video_id` CHAR(100) NOT NULL DEFAULT '',
	`token` TEXT NOT NULL,
	`video_name` CHAR(100) NOT NULL DEFAULT '',
	`video_size` INT(11) NOT NULL DEFAULT '0',
	`description` VARCHAR(250) NOT NULL DEFAULT '',
	`view` CHAR(10) NOT NULL DEFAULT 'horizontal',
	`thumb` VARCHAR(250) NOT NULL DEFAULT '',
	`status` TINYINT(1) NOT NULL DEFAULT '0',
	`status_message` CHAR(100) NOT NULL DEFAULT '',
	`convert_percent` INT(11) NOT NULL DEFAULT '0',
	`convert_error_code` INT(11) NOT NULL DEFAULT '0',
	`addtime` INT(11) NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`)
);

```

### [Fix lỗi tự tạo tại khoản khi tiếp nhận Oauth mới](https://github.com/nukeviet/nukeviet/commit/e0413a8d1c3f04b4fbeef852800f921b57d52cc7)
```sql
UPDATE `nv4_config` SET `config_value`='connect,create,auto' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='openid_processing';
```
*  themes/tên_theme/modules/users/openid_login.tpl: Thay toàn nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/e0413a8d1c3f04b4fbeef852800f921b57d52cc7/themes/default/modules/users/openid_login.tpl)

### Thêm cấu hình bật tắt gửi email thông báo cho người dùng khi quản trị thực hiện các thao tác làm thay đổi thông tin tài khoản

```sql
INSERT INTO `nv4_users_config` (`config`, `content`, `edit_time`) VALUES ('admin_email', '0', '0');
```

### Tích hợp zalo vào hệ thống
```sql
INSERT INTO `nv4_authors_module` (`module`, `lang_key`, `weight`, `act_1`, `act_2`, `act_3`) VALUES ('zalo', 'mod_zalo', 12, 1, 0, 0);
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloAppID', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloAppSecretKey', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOAAccessToken', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOARefreshToken', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOAAccessTokenTime', '0');
ALTER TABLE `nv4_users_openid` DROP PRIMARY KEY, CHANGE COLUMN `openid` `openid` CHAR(50) NOT NULL DEFAULT '' AFTER `userid`, ADD COLUMN `id` CHAR(50) NOT NULL DEFAULT '' AFTER `opid`, ADD UNIQUE INDEX `opid` (`openid`, `opid`);
ALTER TABLE `nv4_authors_oauth` ADD COLUMN `oauth_id` VARCHAR(50) NOT NULL DEFAULT '' AFTER `oauth_email`;
```
* themes/tên_theme/css/users.css: Thêm nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ea266b2e67eb5d340e97f8833856197f88d692d/themes/default/css/users.css#L197-L230)
* Thêm vào thư mục  themes/tên_theme/images/users/ file [zalo.png](https://raw.githubusercontent.com/nukeviet/nukeviet/0ea266b2e67eb5d340e97f8833856197f88d692d/themes/default/images/users/zalo.png)
*  themes/tên_theme/modules/users/info.tpl

Tìm đến:
```html
                               <td class="text-uppercase">{LANG.openid_server}</td>
                                <td class="text-uppercase">{LANG.email}</td>
```
Thay bằng:
```html
                                <td class="text-uppercase">{LANG.openid_server}</td>
                                <td class="text-uppercase">{LANG.openid_email_or_id}</td>
```
Tìm đến:
```html
{OPENID_LIST.email}
```
Thay bằng:
```html
{OPENID_LIST.email_or_id}
```
*  themes/tên_theme/modules/users/openid_login.tpl: Thay toàn bộ nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/0ea266b2e67eb5d340e97f8833856197f88d692d/themes/default/modules/users/openid_login.tpl)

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

### [Cập nhật lại CSP](https://github.com/nukeviet/nukeviet/commit/43e9f85d7e008aa414ae5b76f85b453db954de68)
```sql
UPDATE `nv4_config` SET `config_value`='{"default-src":{"self":1},"script-src":{"self":1,"unsafe-inline":1,"unsafe-eval":1,"hosts":"*.google.com *.google-analytics.com *.googletagmanager.com *.gstatic.com *.facebook.com *.facebook.net *.twitter.com *.zalo.me *.zaloapp.com *.tawk.to"},"style-src":{"self":1,"data":1,"unsafe-inline":1,"hosts":"*.google.com *.googleapis.com *.tawk.to"},"img-src":{"self":1,"data":1,"hosts":"*.twitter.com *.google.com *.googleapis.com *.gstatic.com *.facebook.com tawk.link *.tawk.to static.nukeviet.vn"},"font-src":{"self":1,"data":1,"hosts":"*.googleapis.com *.gstatic.com *.tawk.to"},"connect-src":{"self":1,"hosts":"*.zalo.me *.tawk.to wss:\\/\\/*.tawk.to"},"media-src":{"self":1,"hosts":"*.tawk.to"},"frame-src":{"self":1,"hosts":"*.google.com *.youtube.com *.facebook.com *.facebook.net *.twitter.com *.zalo.me"},"form-action":{"self":1,"hosts":"*.google.com"}}' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='nv_csp';
```

### [Add hook to system](https://github.com/nukeviet/nukeviet/commit/e7fcb2aacf182c076ffb2829936d8413245ea53d)
```sql
CREATE TABLE `nv4_plugins` (
	`pid` MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
	`plugin_lang` VARCHAR(3) NOT NULL DEFAULT 'all',
	`plugin_file` VARCHAR(50) NOT NULL,
	`plugin_area` VARCHAR(50) NOT NULL DEFAULT '',
	`plugin_module_name` VARCHAR(50) NOT NULL DEFAULT '',
	`plugin_module_file` VARCHAR(50) NOT NULL DEFAULT '',
	`hook_module` VARCHAR(50) NOT NULL DEFAULT '',
	`weight` TINYINT(4) NOT NULL,
	PRIMARY KEY (`pid`),
	UNIQUE INDEX `plugin` (`plugin_lang`, `plugin_file`, `plugin_area`, `plugin_module_name`, `hook_module`)
) ENGINE=MyISAM AUTO_INCREMENT=1001;

INSERT INTO `nv4_plugins` (pid, plugin_file, plugin_area, plugin_module_name, plugin_module_file, weight) VALUES 
(1, 'qrcode.php', 'get_qr_code', '', '', 1),
(2, 'cdn_js_css_image.php', 'change_site_buffer', '', '', 1);
```
### Tách các thuộc tính xử lý sự kiện nội tuyến (`onclick`, `onsubmit`...) ra khỏi mã HTML
_Lưu ý: không bắt buộc phải thay đổi nếu như không bật tính năng script nonce trong CSP_

Tìm và thay thế trong thư mục themes (bằng từ khóa `on[a-z]+="`, dạng `Regular expression`):
- `onclick="cookie_notice_hide();"` => `data-toggle="cookie_notice_hide"`
- `onclick="timeoutsesscancel();"` => `data-toggle="timeoutsesscancel"`
- `onclick="showSubBreadcrumbs(this, event);"` => `data-toggle="showSubBreadcrumbs"`
- `onclick="this.target='{DATA.target}'"` => `data-target="{DATA.target}"`
- `onclick="loginForm('');"` => `data-toggle="loginForm"`
- `onclick="return loginForm('');"` => `data-toggle="loginForm"`
- `onclick="modalShowByObj('xxx');"` => `data-toggle="modalShowByObj" data-obj="xxx"` (xxx là giá trị của thuộc tính [id] hoặc [class])
- `onclick="modalShowByObj(this);"` => `data-toggle="modalShowByObj"`
- `onclick="modalShowByObj('xxx', 'recaptchareset')"` => `data-toggle="modalShowByObj" data-obj="xxx" data-callback="recaptchareset"` (xxx là giá trị của thuộc tính [id] hoặc [class])
- `onclick="window.print()"` => `data-toggle="winCMD" data-cmd="print"`
- `onclick="window.close()"` => `data-toggle="winCMD" data-cmd="close"`
- `onclick=" window.close();return!1"` => `data-toggle="winCMD" data-cmd="close"`
- `onclick="checkAll(this.form);"` => `data-toggle="checkAll"`
- `onclick="checkSingle(this.form);"` => `data-toggle="checkSingle"`
- `onclick="return openID_load(this);"` => `data-toggle="openID_load"`
- `onclick="nv_admin_logout();"` => `data-toggle="nv_admin_logout"`


Tìm và thay thế trong thư mục modules, themes (bằng từ khóa `javascript:`):
- `href="javascript:void(0);"` => `href="#"`

Chỉnh sửa các file của module banners:
-  [themes/tên_theme/js/banners.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-9701a508aa0221e04738eee8a63a94779b8e989c469d47f36ec075d61ce82aa1)
- [themes/tên_theme/modules/banners/addads.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-46c5cdec6b881dd60388ab9bca03d99f0d636696b4ae32faedca4fce89b3e9f0)
- [themes/tên_theme/modules/banners/global.banners.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-efa731b43f0d484e9cdf12f7a7a374c20cd3ecffb73a662fcc64caf5d58819f1)
- [themes/tên_theme/modules/banners/home.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-cf5cdbf6fc34e4f1f2a8eaa310cac62d8b1b6a9d6312d7c017a0bfd3aeb07771)
- [themes/tên_theme/modules/banners/stats.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-ebb0c1a0f8201c0c2cf98f5c7a663c08bce85cae850f89cbec00751f6641c350)
- [themes/tên_theme/modules/comment/comment.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c11df0b2fe7dccb5699c902a4af51d4732c0641aea56d155d77b0cd49da5bf7b)

Chỉnh sửa các file của module comment:
- [themes/tên_theme/js/comment.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-3e34e265b33e43a25f69865a53417ca1b06e792e9bce0a657b6ad987e814a4e5)
- [themes/tên_theme/modules/comment/comment.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c11df0b2fe7dccb5699c902a4af51d4732c0641aea56d155d77b0cd49da5bf7b)
- [themes/tên_theme/modules/comment/main.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-e2615926e866e82faac05a93d545ee68d596429a637b441843e58b43eecccc08) 

Chỉnh sửa các file của module contact:
- [ themes/tên_theme/js/contact.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c0163a1d66da0f2fe3905a5a3346471cad158dfb1a61a1892b9fbe1fbec19a0d)
- [themes/tên_theme/modules/contact/form.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-aee5efa9bfca65d45608ea994d83dd5f978f7e83c24c5a99a8ed05e1fc78470c)

Chỉnh sửa các file của module news:
- [ themes/tên_theme/js/news.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-9db6f0e373e9afafd07d230cce44db73281b765f2dbecb27be83489044559471)
- [themes/tên_theme/modules/news/content.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c1fd88ce132eb49f8956e9cb8edd6b78977c4bc7410dc4f1c28c0ab5c62450bf)
- [themes/tên_theme/modules/news/detail.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-ffa59695a8435e46765991d7d73fb90d4da58bc42fa3602ad13a309343f57c49)
- [themes/tên_theme/modules/news/print.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-ed7f05817b56b6facd86d285a7a7c47c44918a77f176a6bf5063f3abc167ad4e)
- [themes/tên_theme/modules/news/search.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-32632f58be9fa0cf356520dfad1fc4927297a6e0a1a0a6b98920db5077eedbd0)
- [themes/tên_theme/modules/news/sendmail.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-10e6baeee8fa97bbf9e25a847f4b93e4ba96bf993670e64d12ea4f76ba2096d8)

Chỉnh sửa các file của module page:
- [themes/tên_theme/js/page.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-200e620cbb3b5d6763d3abc5f442cbb38902665f4bff3f2bbf5983a584fc60c3)
- [themes/tên_theme/modules/page/main.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-cf47c351522e2a8dde5b2047b8861a64e9ceb4a6f234642bc45c2e4600507af2)
- [themes/tên_theme/modules/page/main_list.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-79be899b583fe12b08951140e33b6d17dd7071dc5e38493d9a694814fa7815ca)

Chỉnh sửa các file của module seek:
- [themes/tên_theme/modules/seek/form.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-2921a6cc3e8daf64061d070b490a421eb837875bd024887e9b3de24a9264e1e3)

Chỉnh sửa các file của module two-step-verification:
- [themes/tên_theme/js/two-step-verification.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-f01e430416937547b78e97764c96ee1dd6e6b9de314b35d1c9ee2f7f9e402d78)
- [themes/tên_theme/modules/two-step-verification/config.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c0a279ab8a04da4895047997008560c20377e5c0f637543e0375632019d4e0d0)
- [themes/tên_theme/modules/two-step-verification/confirm_password.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-25fbe842456aab5835c34d81033e3f80f5fff9990a2dc020a60955e0ef1b643f)

Chỉnh sửa các file của module users:
- Thêm file [themes/tên_theme/js/avatar.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-e7da3781aad7e9eee682a01bd036277d5a97b860dacd0a0ee23080a6187c8fd2)
- [themes/tên_theme/js/users.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-a2e5dea784ca299224f2622c44d06145757c9289fb5765abfd26b27de0c0e2ec)
- [themes/tên_theme/modules/users/avatar.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c386d6f1bf922540fa9cfdb76cbd0dc2f9755c1dd61f80d0159cbe240e02ff5c)
- [themes/tên_theme/modules/users/block.login.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-b299480c97bec5d6204db62a032ecf989e4980c3f4dc8744c85185e006162b22)
- [themes/tên_theme/modules/users/block.user_button.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-ef5da38021862c143d1388f5d75d631d01f542752eaf0d6143e2c0cce0c8fa27)
- [themes/tên_theme/modules/users/changepass.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-bf5a4ef44f4090436148e770bc15374a4fa29df07bb721f9d32334564fa743cb)
- [themes/tên_theme/modules/users/confirm.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c14ab7e81eb06c77a5fa14398829ca2c2a32252ec9d86eaeb0503341b6538254)
- [themes/tên_theme/modules/users/getuserid.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-17a6c2b3f9d4df2ba4c8abe9b8ce4bb20cb4f478656177c2c3397139c44f9ba8)
- [themes/tên_theme/modules/users/groups.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-c32e95d47e794763341fac4d9cedfe70105f3db4df78ae227c3b59a899eadc28)
- [themes/tên_theme/modules/users/info.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-3ac47c3eaee472ce4a6151fcfe018f731ed0efbc3335ca4d6209acb83759162b)
- [themes/tên_theme/modules/users/login_form.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-74ac46af2235d276d3f50b0f529762c43d593fbd43328a6cfbc127566ddada15)
- [themes/tên_theme/modules/users/lostactivelink.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-db3475fffe47f613e4fa0ae272affa1e30b4452047390450e387c5fd631ea270)
- [themes/tên_theme/modules/users/lostpass_form.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-1bac32a242d142676184584565bb138b70057aa7426926a8f85df72b045ded7f)
- [themes/tên_theme/modules/users/openid_login.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-848751510cb275c482146f97b8bc26973222d08c39b1a02fe9e97e1512fd8d77)
- [themes/tên_theme/modules/users/register_form.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-ba12aae40debb4c51873009dec9073b7b41e3a5d22defc3b19a2456470d890e0)
- [themes/tên_theme/modules/users/safe.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-230a80e25840e8efbce3c0c1873f84f87a007096f713fccb5455e42c4fd06699)
- [themes/tên_theme/modules/users/userinfo.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-f4f5fc5f0cfc3ccd70530d1420d0a8177b9a4c893dff9a0664b73d2c42ef23d1)

Chỉnh sửa các file của module voting:
- [themes/tên_theme/js/voting.js](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-10dc973f2fe59417e24801770b7125dcb3ecd2012d00dbacaf00e7574c3523ee)
- [themes/tên_theme/modules/voting/global.voting.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-283c96ac9c8310d33f0acf6bdd15ab2e09d90993f2bc896e19720c818fde3b8c)
- [themes/tên_theme/modules/voting/main.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-b9c9f5399058d1511432688b21b6cac596d32901865869425eeb0ac451b40ec5)

Chỉnh sửa file [themes/default/system/config.tpl](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-7b454c4d0718a9db8194ddd980da8cc949e3918cacc7cddf622b23399240d81a)

Tìm tất cả các thuộc tính quản lý sự kiện nội tuyến như onclick, onsubmit... (bằng từ khóa `on[a-z]+="`, dạng `Regular expression`) và thay thế kiểu như ví dụ sau:
Tìm đến:
```html
<button type="button" onclick="myFunction();">My Button</button>
```

Thay bằng:
```html
<button type="button" data-toggle="myFunction">My Button</button>
<script>
$(function() {
    $('body').on('click', '[data-toggle=myFunction]', function(e) {
        e.preventDefault();
        myFunction()
    })
})
</script>
```
Lưu ý là đoạn mã JS trên có thể chuyển vào file JS của module.


### Thay thế jquery rating plugin đã lỗi thời (dùng eval) bằng rating riêng của NV
*  themes/tên_theme/modules/news/detail.tpl

Xóa đoạn:
```html
<script type="text/javascript" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/star-rating/jquery.rating.pack.js"></script>
<script src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/star-rating/jquery.MetaData.js" type="text/javascript"></script>
<link href="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/star-rating/jquery.rating.css" type="text/css" rel="stylesheet"/>
```
Tìm đến:
```html
<!-- BEGIN: allowed_rating -->...<!-- END: allowed_rating -->
```
Thay bằng:
```html
<!-- BEGIN: allowed_rating -->
<div class="news_column panel panel-default">
    <div class="panel-body">
        <form id="form3B" action="" data-toggle="rating" data-id="{NEWSID}" data-checkss="{NEWSCHECKSS}" data-checked="{DETAIL.numberrating_star}">
            <div class="margin-bottom">
                <section class="rating<!-- BEGIN: disablerating --> disabled<!-- END: disablerating -->">
                    <input type="radio" id="rat_5" name="rate" value="5"/>
                    <label for="rat_5" data-title="{LANG.star_verygood}"></label>
                    <input type="radio" id="rat_4" name="rate" value="4"/>
                    <label for="rat_4" data-title="{LANG.star_good}"></label>
                    <input type="radio" id="rat_3" name="rate" value="3"/>
                    <label for="rat_3" data-title="{LANG.star_ok}"></label>
                    <input type="radio" id="rat_2" name="rate" value="2"/>
                    <label for="rat_2" data-title="{LANG.star_poor}"></label>
                    <input type="radio" id="rat_1" name="rate" value="1"/>
                    <label for="rat_1" data-title="{LANG.star_verypoor}"></label>
                </section>
                <span class="feedback small" data-default="{RATINGFEEDBACK}" data-success="{LANG.rating_success}">{RATINGFEEDBACK}</span>
            </div>
            <div class="ratingInfo margin-top hidden">
                <div id="stringrating">{STRINGRATING}</div>
                <!-- BEGIN: data_rating -->
                <div>
                    <span itemscope itemtype="https://schema.org/AggregateRating"> <span class="hidden" itemprop="itemReviewed" itemscope itemtype="https://schema.org/CreativeWorkSeries"><span class="hidden" itemprop="name">{DETAIL.title}</span></span>{LANG.rating_average}: <span id="numberrating" itemprop="ratingValue">{DETAIL.numberrating}</span> / <span id="click_rating" itemprop="ratingCount">{DETAIL.click_rating}</span> {LANG.rating_count} <span class="hidden" itemprop="bestRating">5</span></span>
                </div>
                <!-- END: data_rating -->
            </div>
        </form>
    </div>
</div>
<!-- END: allowed_rating -->
```
*  themes/tên_theme/js/news.js
Tìm đến:
```js
$(document).ready(function() {...});
```
Thêm vào trong:
```js
    if ($('[data-toggle=rating]').length) {
        var rat = $('[data-toggle=rating]'),
            isDisabled = $('.rating', rat).is('.disabled'),
            checkLoad = function(v) {
                $('input[value=' + v + ']', rat).prop('checked', true)
            },
            sendrating = function(id, point, newscheckss) {
                if (point >= 1 && point <= 5) {
                    $.post(nv_base_siteurl + 'index.php?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=' + nv_module_name + '&' + nv_fc_variable + '=rating&nocache=' + new Date().getTime(), 'id=' + id + '&checkss=' + newscheckss + '&point=' + point, function(res) {
                        res = res.split('|');
                        if (res[1] != '0' && res[2] != '0') {
                            $('#stringrating').html(res[0]);
                            $('#numberrating').text(res[1]);
                            $('#click_rating').text(res[2]);
                            checkLoad(Math.round(parseFloat(res[1])));
                            $(".feedback", rat).text($(".feedback", rat).data('success'));
                        } else {
                            checkLoad(rat.data('checked'));
                            $(".feedback", rat).text(res[0]);
                        }

                        $('.ratingInfo', rat).removeClass('hidden');
                    })
                }
            };
        $('label', rat).on("mouseenter", function() {
            !isDisabled && $(".feedback", rat).text($(this).data('title'))
        }).on("mouseleave", function() {
            !isDisabled && $(".feedback", rat).text($(".feedback", rat).data('default'))
        });
        $('input', rat).on('click', function() {
            if (!isDisabled) {
                var point = $('input:checked', rat).val();
                $('.rating', rat).addClass('disabled');
                $('label', rat).off('mouseenter mouseleave click');
                $(".feedback", rat).html('<span class="load-bar"></span>');
                sendrating(rat.data('id'), point, rat.data('checkss'))
            }
        });

        $('[type=radio]', rat).prop('checked', false);
        if (!!rat.data('checked')) {
            $('.ratingInfo', rat).removeClass('hidden');
            checkLoad(rat.data('checked'))
        }
    }
```
*  themes/tên_theme/css/news.css
Thêm xuống dưới cùng:
```css
.rating {
    display: inline-flex;
    align-items: center;
    flex-wrap: nowrap;
    padding: 0 4px;
    line-height: 1;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    background-color: #fff;
    unicode-bidi: bidi-override;
    direction: rtl
}

.rating input {
    display: none
}

.rating label {
    width: 18px;
    height: 20px;
    margin: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    text-align: center
}

.rating label::before {
    font-family: FontAwesome;
    content: "\f005";
    display: inline-block;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    text-decoration: none
}

.rating.disabled input,
.rating.disabled label {
    pointer-events: none
}

.rating:not(.disabled) input + label {
    cursor: pointer
}

.rating:not(.disabled) input + label:hover,
.rating:not(.disabled) input + label:hover ~ label {
    color: #dc0312
}

.rating:not(.disabled) input:checked + label:hover,
.rating:not(.disabled) input:checked + label:hover ~ label,
.rating:not(.disabled) input:checked ~ label:hover,
.rating:not(.disabled) input:checked ~ label:hover ~ label,
label:hover ~ .rating:not(.disabled) input:checked ~ label {
    color: #dc0312
}

.rating input:checked ~ label {
    color: #02659d
}
```

### Tách việc quản lý hiển thị captcha ra khỏi module
Chú ý: Nếu vẫn để như cũ, captcha vẫn sử dụng được.
* themes/tên_theme/layout/footer_only.tpl
Thêm lên trên cùng:
```html
        <!-- Captcha-Modal Required!!! -->
        <div id="modal-img-captcha" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <div class="modal-title">{LANG.securitycode1}</div>
                    </div>
                    <div class="modal-body text-center">
                        <div class="margin-bottom">
                            <img class="captchaImg mr-1" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/images/pix.gif" width="{NV_GFX_WIDTH}" height="{NV_GFX_HEIGHT}" alt="" title="" /><span class="pointer" data-toggle="change_captcha" data-obj="#modal-captcha-value" title="{LANG.captcharefresh}"><em class="fa fa-refresh"></em></span>
                        </div>
                        <div class="margin-bottom">
                            <div>
                                <p>{LANG.securitycode}</p>
                                <p><input type="text" id="modal-captcha-value" value="" class="form-control display-inline-block required" maxlength="{NV_GFX_NUM}" style="width:200px" data-toggle="enterToEvent" data-obj="#modal-captcha-button" data-obj-event="click"/></p>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <p><button type="button" id="modal-captcha-button" class="btn btn-primary">{LANG.confirm}</button></p>
                    </div>
                </div>
            </div>
        </div>
```
* Tìm đến (ở các file TPL):
```html
<!-- BEGIN: captcha -->...<!-- END: captcha -->
```
Tìm ở trong đó input[type=text], ghi nhớ giá trị của thuộc tính [name] (captcha, nv_seccode, fcode...) và xóa toàn bộ đoạn mã `<!-- BEGIN: captcha -->...<!-- END: captcha -->`

Sau đó tìm ngược lên trên đến dòng form, thêm vào trong nó:
```html
<!-- BEGIN: captcha --> data-captcha="xxx"<!-- END: captcha -->
```
xxx chính là giá trị của thuộc tính [name] mà ta ghi nhớ trên.
* Tìm đến (ở các file TPL):
```html
<!-- BEGIN: recaptcha -->...<!-- END: recaptcha -->
```
Xóa toàn bộ đoạn mã này. Sau đó tìm ngược lên trên đến dòng form, thêm vào trong nó:
```html
<!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha -->
```
* Tìm và xóa (ở các file TPL):
```html
 onclick="btnClickSubmit(event,this.form);"
```
* Tìm đến (ở các file JS bằng từ khóa `change_captcha`) đoạn mã kiểu như:
```js
                var b = $("[onclick*='change_captcha']", form);
                b.length && b.click();
                if ($('[data-toggle=recaptcha]', form).length || $("[data-recaptcha3]", $(form).parent()).length) {
                    change_captcha()
                }
```
Thay bằng:
```js
                formChangeCaptcha(form);
```
* Tìm đến (ở các file JS bằng từ khóa `reCaptcha2Recreate`) đoạn mã kiểu như:
```js
                if ($('[data-toggle=recaptcha]', $(fm)).length) {
                    reCaptcha2Recreate($(fm));
                    "undefined" != typeof grecaptcha ? reCaptcha2OnLoad() : reCaptcha2ApiLoad()
                } else if ($("[data-recaptcha3]", $(fm)).length && "undefined" === typeof grecaptcha) {
                    reCaptcha3ApiLoad()
                }
```
Thay bằng:
```js
                loadCaptcha($(fm));
```
* Tìm đến (thư mục modules, các file PHP dùng để kiểm tra tính hợp lệ của captcha bằng từ khóa `nv_capcha_txt`) đoạn mã kiểu như:
```php
    if (isset($post['captcha']) and !nv_capcha_txt($post['captcha'], $module_captcha)) {
        nv_jsonOutput([
            'status' => 'error',
            'input' => 'captcha',
            'mess' => ($module_captcha == 'recaptcha') ? $lang_global['securitycodeincorrect1'] : $lang_global['securitycodeincorrect']
        ]);
    }
```
Thay bằng:
```php
    if (isset($post['captcha']) and !nv_capcha_txt($post['captcha'], $module_captcha)) {
        nv_jsonOutput([
            'status' => 'error',
            'input' => '',// Giá trị rỗng
            'mess' => ($module_captcha == 'recaptcha') ? $lang_global['securitycodeincorrect1'] : $lang_global['securitycodeincorrect']
        ]);
    }
```

### Tách các mã JS dùng chung cho tất cả các theme ra 1 file riêng
*  themes/tên_theme/js/main.js
1. Xóa các variable: `myTimerPage`, `myTimersecField`, `tip_autoclose`, `ftip_autoclose`, `reCapIDs`
2. Xóa các function (nếu có): timeoutsesscancel, timeoutsessrun, locationReplace, checkAll, checkSingle, tipAutoClose, ftipAutoClose, loginForm, modalShow, modalShowByObj, cookie_notice_hide, change_captcha, isRecaptchaCheck, reCaptcha2Recreate, btnClickSubmit, reCaptcha2OnLoad, reCaptcha2Callback, reCaptcha2ApiLoad, reCaptchaExecute, reCaptcha3ApiLoad
3. Thay đổi các function (nếu có): [tipHide](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L55-L58), [ftipHide](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L61-L65), [tipShow](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L67-L85), [ftipShow](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L87-L108), [openID_load](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L110-L113), [showSubBreadcrumbs](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L185-L192)
4. Tìm và xóa:
```js
    // Modify all empty link
    $('a[href="#"], a[href=""]').on("click", function(e) {
        e.preventDefault();
    });
```
```js
    // Add rel="noopener noreferrer nofollow" to all external links
    $('a[href^="http"]').not('a[href*="' + location.hostname + '"]').not('[rel*=dofollow]').attr({
        target: "_blank",
        rel: "noopener noreferrer nofollow"
    });
```
```js
    // Show messger timeout login users
    nv_is_user && (myTimerPage = setTimeout(function() {
        timeoutsessrun()
    }, nv_check_pass_mstime));
```
```js
    //Tip + Ftip
    $("[data-toggle=collapse]").click(function() {
        tipHide();
        ftipHide();
    });
```
```js
    $(document).on("keydown", function(a) {
        27 === a.keyCode && (tip_active && tip_autoclose && tipHide(), ftip_active && ftip_autoclose && ftipHide())
    });
```
```js
    $(document).on("click", function() {
        tip_active && tip_autoclose && tipHide();
        ftip_active && ftip_autoclose && ftipHide()
    });
```
```js
    $("#tip, #ftip").on("click", function(a) {
        a.stopPropagation()
    });
```
```js
    $("[data-toggle=tip], [data-toggle=ftip]").click(function() {...});
```
```js
    // maxLength for textarea
    $("textarea").on("input propertychange", function() {
        var a = $(this).prop("maxLength");
        if (!a || "number" != typeof a) {
            var a = $(this).attr("maxlength"),
                b = $(this).val();
            b.length > a && $(this).val(b.substr(0, a))
        }
    });
```
```js
    //Alerts
    $("[data-dismiss=alert]").on("click", function() {
        $(this).is(".close") && $(this).parent().remove()
    });
```
```js
    $("[data-location]").on("click", function() {
        if (window.location.origin + $(this).data("location") != window.location.href) {
            locationReplace($(this).data("location"))
        }
    });
```
```js
$(document).on({
    'show.bs.modal': function() {
        var zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function() {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    },
    'hidden.bs.modal': function() {
        if ($('.modal:visible').length > 0) {
            setTimeout(function() {
                $(document.body).addClass('modal-open');
            }, 0);
        }
    }
}, '.modal');
```
```js
    (0 < $(".fb-like").length) && (1 > $("#fb-root").length && $("body").append('<div id="fb-root"></div>'), function(a, b, c) {
        var d = a.getElementsByTagName(b)[0];
        var fb_app_id = ($('[property="fb:app_id"]').length > 0) ? '&appId=' + $('[property="fb:app_id"]').attr("content") : '';
        var fb_locale = ($('[property="og:locale"]').length > 0) ? $('[property="og:locale"]').attr("content") : ((nv_lang_data == "vi") ? 'vi_VN' : 'en_US');
        a.getElementById(c) || (a = a.createElement(b), a.id = c, a.src = "//connect.facebook.net/" + fb_locale + "/all.js#xfbml=1" + fb_app_id, d.parentNode.insertBefore(a, d));
    }(document, "script", "facebook-jssdk"));
    0 < $(".twitter-share-button").length && function() {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.src = "//platform.twitter.com/widgets.js";
        var b = document.getElementsByTagName("script")[0];
        b.parentNode.insertBefore(a, b);
    }();
    0 < $(".zalo-share-button, .zalo-follow-only-button, .zalo-follow-button, .zalo-chat-widget").length && function() {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.src = "//sp.zalo.me/plugins/sdk.js";
        var b = document.getElementsByTagName("script")[0];
        b.parentNode.insertBefore(a, b);
    }();
    if ($('[data-toggle=recaptcha]').length) {
        reCaptcha2ApiLoad()
    } else if ($("[data-recaptcha3]").length) {
        reCaptcha3ApiLoad()
    }
```
5. Thêm vào trong khu vực `$(function() {...})`:
```js
    $('body').on('click', '[data-toggle=showSubBreadcrumbs]', function(e) {
        e.preventDefault();
        showSubBreadcrumbs(this)
    });

    $(document).on('click', function(event) {
        if (tip_active && !($(event.target).closest("[data-toggle=tip]", this).length || $(event.target).closest("#tip", this).length || $(event.target).closest(".modal").length)) {
            tipHide()
        } else if (ftip_active && !($(event.target).closest("[data-toggle=ftip]", this).length || $(event.target).closest("#ftip", this).length || $(event.target).closest(".modal").length)) {
            ftipHide()
        }
    });

    $("[data-toggle=tip], [data-toggle=ftip]").click(function(e) {
        e.preventDefault();
        var a = $(this).attr("data-target"),
            b = $(this).attr("data-toggle"),
            c = $("#" + b).attr("data-content");
        var callback = $(this).data("callback");
        if (a != c) {
            "" != c && $('[data-target="' + c + '"]').attr("data-click", "y");
            $("#" + b + " .bg").html($(a).html());
            "tip" == b ? tipShow(this, a, callback) : ftipShow(this, a, callback)
        } else {
            if ("n" == $(this).attr("data-click")) {
                "tip" == b ? tipHide() : ftipHide()
            } else {
                "tip" == b ? tipShow(this, a) : ftipShow(this, a)
            }
        }
    });

    //Đăng nhập bằng OpenID
    $('body').on('click', '[data-toggle=openID_load]', function(e) {
        e.preventDefault();
        openID_load(this)
    });
```
Xem chi tiết thay đổi như [ở đây](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-690d75316605b2c4295f2d37838f68e9f4e6a3e5bfa614102bb6606e0a870f0a)

### [Kích hoạt thuộc tính nonce cho các script](https://github.com/nukeviet/nukeviet/commit/f4148969bbe136f41e0277dfd64d9d44781b701e)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_csp_script_nonce', '0');
```
Ghi chú:
* Thuộc tính `nonce` phục vụ cho chính sách bảo mật nội dung của một trang web, quyết định việc script nào đó có được áp dụng hay không (script chỉ được thực thi khi có thuộc tính `nonce` do hệ thống tự động xác định và thêm vào). Nó được coi là an toàn và dùng để thay thế `unsafe-inline` trong CSP.
* Khi bật thuộc tính này, hệ thống sẽ tự động tạo mã `nonce` 20 ký tự ngẫu nhiên và thêm vào các script được liệt kê trong các file TPL (chứ không phải do người dùng đưa vào). Lúc đó, chỉ các script có `nonce` mới được thực thi.
* Hệ thống không thể tự động thêm nonce vào các script được chèn vào html từ mã php, cho nên cần thực hiện việc này thủ công như sau:

Tìm trong thư mục modules tất cả các trường hợp có chứa khóa:
```html
<script
```
Kiểm tra xem nó đã được thêm nonce chưa, nếu chưa thì thay thế bằng:
```html
<script' . (defined('NV_SCRIPT_NONCE') ? ' nonce="' . NV_SCRIPT_NONCE . '"' : '') . '
```
* Thuộc tính này cũng vô hiệu hóa các thuộc tính quản lý sự kiện nội tuyến trong mã HTML (bắt đầu bằng `on` như `onclick`, `onload`, `onsubmit`...) hay các giá trị có `javascript:`. Như vậy, trước khi bật thuộc tính này cần sửa lại như ví dụ sau:

Tìm đến:
```html
<button type="button" onclick="myFunction();">My Button</button>
```
Thay bằng:
```html
<button type="button" data-toggle="myFunction">My Button</button>
<script>
$(function() {
    $('[data-toggle=myFunction]').on('click', function(e) {
        e.preventDefault();
        myFunction()
    })
})
</script>
```
Tốt nhất nên ghi `$(function() {...})` trên vào trong file JS chạy cùng trang (ví dụ: main.js, news.js...)

### Tách HTML ra khỏi PHP code của module Voting
* themes/tên_theme/modules/voting/global.voting.tpl

Tìm đến:
```html
<!-- BEGIN: main -->
```
Thêm xuống dưới:
```html
<script src="{NV_STATIC_URL}themes/{TEMPLATE}/js/voting.js"></script>
```

### Viết lại module Statistics
* Thêm file [themes/tên_theme/js/chartstat.js](https://raw.githubusercontent.com/nukeviet/nukeviet/884357e30e0c455af65904d4811918a775dd4502/themes/default/js/chartstat.js)
* Thay mới [themes/tên_theme/modules/statistics/allbots.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allbots.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allbrowsers.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allbrowsers.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allcountries.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allcountries.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allos.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allos.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allreferers.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allreferers.tpl)
* Thay mới [themes/tên_theme/modules/statistics/main.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/884357e30e0c455af65904d4811918a775dd4502/themes/default/modules/statistics/main.tpl)
* Thay mới [themes/tên_theme/modules/statistics/referer.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/referer.tpl)

### Sửa lại module Feeds
* `themes/tên_theme/css/feeds.css`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/ae9be60e6183fae505fc4ae7c515e525732d8105/themes/default/css/feeds.css)

### Sửa lại module Banners
* `themes/tên_theme/js/banners.js`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/js/banners.js)
* `themes/tên_theme/modules/banners/addads.tpl`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/modules/banners/addads.tpl)
* `themes/tên_theme/modules/banners/home.tpl`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/modules/banners/home.tpl)
* `themes/tên_theme/modules/banners/stats.tpl`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/modules/banners/stats.tpl)


### [Cập nhật quản lý tập trung Captcha](https://github.com/nukeviet/nukeviet/commit/4defc8bc2e0cf99742421c0a75ed36baaa8e1c55)
_(Đã cập nhật vào NukeViet 4.5.01)_

```sql
DELETE FROM `nv4_config` WHERE  `lang`='vi' AND `config_name`='captcha_type_comm';
DELETE FROM `nv4_config` WHERE  `lang`='vi' AND `module`='news' AND `config_name`='ucaptcha_type';
DELETE FROM `nv4_config` WHERE  `lang`='vi' AND `module`='news' AND `config_name`='scaptcha_type';

UPDATE `nv4_config` SET `config_name`='captcha_type' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='ucaptcha_type';
UPDATE `nv4_config` SET `config_name`='captcha_area' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='ucaptcha_area';

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'comment', 'captcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'captcha_type', 'captcha');
```
Ghi chú nâng cấp các module ngoài hệ thống:
* Thêm vào cơ sở dữ liệu:
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'tên_module', 'captcha_type', 'captcha');
```
* Xóa toàn bộ phần cấu hình captcha của module (Nếu có)
* Ở khu vực kiểm tra captcha (thường ở trong các file trong thư mục `modules/tên_module/funcs` cần chỉnh lại giống [ở đây](https://github.com/nukeviet/nukeviet/blob/e22f2ebb325f7dc04cc4bb7e8897c02e0c8ed5b0/modules/contact/funcs/main.php#L115-L132) (Biến `$module_captcha` được xác định ở phương diện toàn cục, thay thế cho `$module_config[$module_name]['captcha_type']` ở phiên bản 4.5.00 hoặc `$global_config['captcha_type']` ở phiên bản 4.4.00 về trước).
* Ở function hiển thị captcha (thường ở trong file `modules/tên_module/theme.php` cần gọi biến toàn cục:
```php
global ..., $module_captcha;
```
Và chỉnh lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/e22f2ebb325f7dc04cc4bb7e8897c02e0c8ed5b0/modules/contact/theme.php#L243-L259)

### Fix lỗi JS liên quan đến reCaptcha
* themes/tên_theme/js/news.js

Thay đổi function newsSendMailModal với nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ab697d2d695799410f9fe937ac4a9647c11bfc0/themes/default/js/news.js#L101-L124)
* themes/tên_theme/js/users.js

Thay đổi function lostpass_validForm với nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ab697d2d695799410f9fe937ac4a9647c11bfc0/themes/default/js/users.js#L320-L384)

### [Chuyển kết nối file css ra ngoài giao diện](https://github.com/nukeviet/nukeviet/commit/cf771513e9ffc05aafe0f4f01026c16fb80ffcea)
Thay đổi giao diện:
*  themes/tên_theme/modules/users/block.login.tpl

Tìm đến:
```html
<!-- BEGIN: main -->
```
Thêm xuống dưới:
```html
<link rel="StyleSheet" href="{NV_STATIC_URL}themes/{BLOCK_CSS}/css/users.css">
```

### Cập nhật trang hiển thị thông tin thành viên
Thay đổi giao diện:
* themes/tên_theme/modules/users/viewdetailusers.tpl

Thay mới toàn bộ nội dung giống như [ở đây](https://github.com/nukeviet/nukeviet/blob/nukeviet4.6/themes/default/modules/users/viewdetailusers.tpl)

### Thêm link quay lại khu vực "Quản lý nhóm" từ khu vực "Thiết lập tài khoản"
Thay đổi giao diện
* themes/tên_theme/modules/users/info.tpl

Tìm đến:
```html
<div id="edit_basic"...>
...
<input type="button" value="{GLANG.reset}" class="btn btn-default" onclick="validReset(this.form);return!1;" />
```
và:
```html
<div id="edit_password"...>
...
<input type="button" value="{GLANG.reset}" class="btn btn-default" onclick="validReset(this.form);return!1;" />
```
và:
```html
<div id="edit_others"...>
...
<input type="button" value="{GLANG.reset}" class="btn btn-default" onclick="validReset(this.form);return!1;" />
```
Thêm xuống dưới (3 khu vực):
```html
<!-- BEGIN: return_group_manage -->
<br/><br/>
<a href="{GROUP_MANAGE.link}"><em class="fa fa-caret-right margin-right-sm"></em>{GROUP_MANAGE.title}</a>
<!-- END: return_group_manage -->
```

### [Cập nhật function lostpass_validForm](https://github.com/nukeviet/nukeviet/commit/5e809866dde86cac9c3e9089dde69c5a8e686e11)
Thay đổi giao diện:
* themes/tên_theme/js/users.js

Thay function lostpass_validForm như [ở đây](https://github.com/nukeviet/nukeviet/blob/5e809866dde86cac9c3e9089dde69c5a8e686e11/themes/default/js/users.js#L320-L381)

### [Cập nhật biểu mẫu đăng ký của module Users](https://github.com/nukeviet/nukeviet/commit/8267fb2f8463454a8be64de6d87573c86581385c)
Thay đổi giao diện:
* themes/tên_theme/modules/users/register_form.tpl

Tìm đến:
```html
data-pattern="/^(.){{PASS_MINLENGTH},{PASS_MAXLENGTH}}$/"
```
Thay bằng:
```html
data-pattern="{PASSWORD_PATTERN}"
```


### [Sửa lỗi popup không đóng khi hoàn thành cập nhật hình đại diện](https://github.com/nukeviet/nukeviet/commit/862b998e6ed3fd1b442daa05e5b96246ed11ba96)
Sửa giao diện:
*  themes/tên_theme/modules/users/avatar.tpl

Tìm đến:
```html
        <!-- BEGIN: complete2 -->
        if ('{DATA.client}' != '') {
            window.opener.postMessage('nv.reload', '{DATA.client}');
        } else {
            window.opener.location.reload();
        }
        window.close();
        <!-- END: complete2 -->
```
Thay bằng:
```html
        <!-- BEGIN: complete2 -->
        $(window).on("unload", function() {
            if ('{DATA.client}' != '') {
                window.opener.postMessage('nv.reload', '{DATA.client}');
            } else {
                window.opener.location.reload();
            }
        });
        window.close();
        <!-- END: complete2 -->
```

### [Thêm phương án trình bày RSS ở cấp độ theme](https://github.com/nukeviet/nukeviet/commit/f819507cc5f38bf0209129db344947e27aff8913)
* Tìm đến nv_rss_generate trong chức năng rss (thường ở các file modules/modules_name/funcs/rss.php của các module không phải trong nukeviet mặc định):
```php
nv_rss_generate(...);
exit();
```
Thêm lên trên:
```php
if (file_exists(NV_ROOTDIR . '/themes/' . $module_info['template'] . '/css/rss.xsl')) {
    $channel['xsltheme'] = $module_info['template'];
}
```

### [Xóa "Yahoo" đã lỗi thời khỏi module Contact](https://github.com/nukeviet/nukeviet/commit/e1063742bdfb59a672b89d4153250a2268e83635)
Thay đổi giao diện:
* Tìm và xóa trong các file nếu có thư mục: themes/my_theme/modules/contact:
```html
<!-- BEGIN: yahoo -->...<!-- END: yahoo -->
```

### [Block Headline của module News: Chuyển mã JS trong PHP sang file TPL](https://github.com/nukeviet/nukeviet/commit/e6063f4c5c6cec055a94d9365edfd4de276f31e7)
Thay đổi giao diện:
* themes/tên_theme/modules/news/block_headline.tpl

Tìm đến:
```html
<link type="text/css" rel="stylesheet" href="{NV_STATIC_URL}themes/{TEMPLATE}/css/contentslider.css" />
```
Thêm xuống dưới:
```html
<script src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/jquery/jquery.imgpreload.min.js"></script>
<script src="{NV_STATIC_URL}themes/{TEMPLATE}/js/contentslider.js"></script>
<script src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/jquery-ui/jquery-ui.min.js"></script>
```
Tìm đến:
```html
<!-- BEGIN: tooltip -->
<script type="text/javascript">
$(document).ready(function() {$("[data-rel='block_headline_tooltip'][data-content!='']").tooltip({
    placement: "{TOOLTIP_POSITION}",
    html: true,
    title: function(){return ( $(this).data('img') == '' ? '' : '<img class="img-thumbnail pull-left margin_image" src="' + $(this).data('img') + '" width="90" />' ) + '<p class="text-justify">' + $(this).data('content') + '</p><div class="clearfix"></div>';}
});});
</script>
<!-- END: tooltip -->
```
Thay bằng:
```html
<script>
$(function() {
<!-- BEGIN: imgpreload -->
    var b = [{IMGPRELOAD}];
    $.imgpreload(b, function() {
        for (var c = b.length, a = 0; a < c; a++) $("#slImg" + a).attr("src", b[a]);
        featuredcontentslider.init({
            id: "slider1",
            contentsource: ["inline", ""],
            toc: "#increment",
            nextprev: ["&nbsp;", "&nbsp;"],
            revealtype: "click",
            enablefade: [true, 0.2],
            autorotate: [true, 3E3],
            onChange: function() {}
        });
        $("#tabs").tabs({
            ajaxOptions: {
                error: function(e, f, g, d) {
                    $(d.hash).html("Couldnt load this tab.")
                }
            }
        });
        $("#topnews").show()
    });
<!-- END: imgpreload -->
<!-- BEGIN: tooltip -->
    $("[data-rel='block_headline_tooltip'][data-content!='']").tooltip({
        placement: "{TOOLTIP_POSITION}",
        html: true,
        title: function(){return ( $(this).data('img') == '' ? '' : '<img class="img-thumbnail pull-left margin_image" src="' + $(this).data('img') + '" width="90" />' ) + '<p class="text-justify">' + $(this).data('content') + '</p><div class="clearfix"></div>';}
    });
<!-- END: tooltip -->
});
</script>
```

### [Cải thiện tính năng quản lý bài viết của tác giả trong module tin tức](https://github.com/nukeviet/nukeviet/commit/de11500c654ebc1ef8fa1d52ce9a57025b22280b)
Thay đổi giao diện:
* themes/tên_theme/modules/news/content.tpl
Tìm đến:
```html
<!-- END: your_articles -->
```
Thêm lên trên:
```html

<div class="news_column">
    <!-- BEGIN: news -->
    <div class="panel panel-default">
        <div class="panel-body">
            <!-- BEGIN: status_note -->
            <div class="alert alert-warning">
                {CONTENT.status_note}
            </div>
            <!-- END: status_note -->
            <!-- BEGIN: image -->
            <a href="{CONTENT.link}" title="{CONTENT.title}" {CONTENT.target_blank}><img alt="{HOMEIMGALT1}" src="{HOMEIMG1}" width="{IMGWIDTH1}" class="img-thumbnail pull-left imghome" /></a>
            <!-- END: image -->
            <h3>
                <a href="{CONTENT.link}" title="{CONTENT.title}" {CONTENT.target_blank}>{CONTENT.title}</a>
            </h3>
            <div class="text-muted">
                <ul class="list-unstyled list-inline">
                    <li><em class="fa fa-clock-o">&nbsp;</em> {CONTENT.publtime}</li>
                    <li><em class="fa fa-eye">&nbsp;</em> {LANG.view}: {CONTENT.hitstotal}</li>
                </ul>
            </div>
            {CONTENT.hometext}
            <!-- BEGIN: adminlink -->
            <p class="text-right">
                {ADMINLINK}
            </p>
            <!-- END: adminlink -->
        </div>
    </div>
    <!-- END: news -->
</div>
<!-- BEGIN: generate_page -->
<div class="clearfix"></div>
<div class="text-center">
    {GENERATE_PAGE}
</div>
<!-- END: generate_page -->
```
Tìm đến:
```html
     <ul class="list-inline text-center">
        <input type="hidden" name="contentid" value="{DATA.id}" />
        <input type="hidden" name="checkss" value="{CHECKSS}" />
        ...
    </ul>
    <br />
</form>
<!-- END: main -->
```
Thay bằng:
```html
    <div class="form-inline text-center">
        <div class="form-group">
            <select class="form-control" name="status" style="width: auto">
                <!-- BEGIN: save_status -->
                <option value="{SAVE_STATUS.val}" {SAVE_STATUS.sel}>{SAVE_STATUS.name}</option>
                <!-- END: save_status -->
            </select>
            <input type="hidden" name="save" value="1" />
            <input type="submit" class="btn btn-primary" value="{GLANG.submit}" onclick="btnClickSubmit(event,this.form);">
        </div>
    </div>
    <br />
</form>
<!-- END: main -->
```

### [Thêm khả năng loại trừ kết nối đến các tệp js của Giao diện mặc định](https://github.com/nukeviet/nukeviet/commit/7ba0c58b2ee59ea41a1176f1eb3a2108bfa38932)
_Ghi chú: Mặc định, khi ở giao diện đang sử dụng không có file js của module nào đó, nhưng tồn tại ở theme Default, thì hệ thống kết nối với file js của theme Default. Nếu không muốn module nào đó kết nối với file js của theme Default, hãy thêm file rỗng sau: themes/tên_theme_đang_sử_dụng/js/tên_module.nojs_

### [Thêm nút Zalo vào module Contact](https://github.com/nukeviet/nukeviet/commit/0560c798b97342085aa246f3d136c8e708cc653f)
Thay đổi giao diện:
* Kiểm tra xem có tồn tại các files sau hay không. Nếu có thì chép các file tương ứng từ thư mục themes/default/fonts/ sang thư mục themes/tên_theme/fonts/: NukeVietIcons.svg, NukeVietIcons.ttf, NukeVietIcons.woff, NukeVietIcons.woff2
* themes/tên_theme/css/style.css

Tìm đến:
```css
.icon-nukeviet:before {...}
```
Thêm lên trên:
```css
.icon-zalo:before {
    content: "\e90b";
}

.icon-skype:before {
    content: "\e90a";
}

.icon-caret-right:before {
    content: "\e906";
}

.icon-caret-left:before {
    content: "\e907";
}

.icon-caret-up:before {
    content: "\e908";
}

.icon-caret-down:before {
    content: "\e909";
}

.icon-crown:before {
    content: "\e905";
}

.icon-error:before {
    content: "\e902";
}

.icon-success:before {
    content: "\e903";
}

.icon-info:before {
    content: "\e904";
}

.icon-eye:before {
    content: "\e900";
}

.icon-eye-slash:before {
    content: "\e901";
}
```
* themes/tên_theme/modules/contact/block.contact_default.tpl, themes/tên_theme/modules/contact/block.contact_list.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other --><li>{OTHER.name}:&nbsp; {OTHER.value}</li><!-- END: other -->
```
Thêm lên trên:
```html
<!-- BEGIN: zalo --><li><em class="icon-zalo"></em>&nbsp;<!-- BEGIN: item --><!-- BEGIN: comma -->&nbsp; <!-- END: comma --><a href="https://zalo.me/{ZALO.value}" title="{ZALO.name}">{ZALO.value}</a><!-- END: item --></li><!-- END: zalo -->
```
* themes/tên_theme/modules/contact/block.department.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other -->
```
Thêm lên trên:
```html
                <!-- BEGIN: zalo -->
                <tr>
                    <td>{ZALO.name}</td>
                    <td><!-- BEGIN: item --><!-- BEGIN: comma -->&nbsp; <!-- END: comma --><a href="https://zalo.me/{ZALO.value}" title="{ZALO.name}">{ZALO.value}</a><!-- END: item --></td>
                </tr>
                <!-- END: zalo -->
```
* themes/tên_theme/modules/contact/block.supporter.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other -->
```
Thêm lên trên:
```html
        <!-- BEGIN: zalo -->
        <li><em class="icon-zalo"></em>&nbsp;<!-- BEGIN: item -->
            <!-- BEGIN: comma -->&nbsp; <!-- END: comma -->
            <a href="https://zalo.me/{ZALO.value}" title="{ZALO.name}">{ZALO.value}</a>
        <!-- END: item --></li>
        <!-- END: zalo -->
```
* themes/tên_theme/modules/contact/main.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other -->
```
Thêm lên trên:
```html
                    <!-- BEGIN: zalo -->
                    <p>
                        <em class="icon-zalo fa-horizon margin-right"></em>{ZALO.name}: <span>
                            <!-- BEGIN: item -->
                            <!-- BEGIN: comma -->&nbsp; <!-- END: comma -->
                            <a href="https://zalo.me/{ZALO.value}" class="black">{ZALO.value}</a>
                        <!-- END: item -->
                        </span>
                    </p>
                    <!-- END: zalo -->
```

### [Thêm Anti-CSRF token vào form Login](https://github.com/nukeviet/nukeviet/commit/937e0d0e0ff02a7f77c837150d2840d94f4487a0)
Thay đổi giao diện:
* themes/tên_theme/modules/users/login_form.tpl

Tìm đến:
```html
<form action="{USER_LOGIN}"...>
```
Thêm ngay xuống dưới:
```html
   <input type="hidden" name="_csrf" value="{CSRF}"/>
```

### [Fix lỗi đăng nhập khi mở cùng lúc 2 sửa sổ đăng nhập](https://github.com/nukeviet/nukeviet/commit/1cdbbb10a116143761730fe70ad512d391f37f4c)

Thay đổi giao diện:
* themes/tên_theme/modules/users/block.user_button.tpl

Tìm đến:
```js
function loginFormLoad() {...}
```
Thay bằng:
```js
function loginFormLoad() {
    $.ajax({
        type: 'POST',
        url: nv_base_siteurl + 'index.php?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=users&' + nv_fc_variable + '=login',
        cache: !1,
        data: {
            nv_ajax: 1,
            nv_redirect: '{NV_REDIRECT}'
        },
        dataType: "html"
    }).done(function(a) {
        if ('reload' == a) {
            location.reload()
        } else {
            $("#tip .log-area").html(a);
            change_captcha()
        }
    });
}
```

### [Thay đổi nguyên lý hoạt động của reCaptcha 3](https://github.com/nukeviet/nukeviet/commit/c3959e68af8415630365f0e5e770b8af74fe2aae)
Mã `g-recaptcha-response` sẽ không tự động sinh ra khi load trang. Nó chỉ được tạo khi click vào nút submit của form có chứa data-recaptcha3.

Thay đổi giao diện:
* themes/tên_theme/js/main.js: thay đổi function [tipShow](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L148-L150), [ftipShow](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L175-L177), [modalShow](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L269-L271), [change_captcha](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L355-L357); Thêm function [btnClickSubmit](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L386-L396); Xóa function [reCaptcha3OnLoad ](https://github.com/nukeviet/nukeviet/blob/40e9a576b55b27034ba930c923ee167a2b9eedc3/themes/default/js/main.js#L464-L481); Thêm function [reCaptchaExecute](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L474-L486); 

Tìm: 
`a.src = "//www.google.com/recaptcha/api.js?render=" + nv_recaptcha_sitekey + "&onload=reCaptcha3OnLoad";` 

thay bằng: 
`a.src = "//www.google.com/recaptcha/api.js?render=" + nv_recaptcha_sitekey;`

* themes/tên_theme/js/voting.js: thay đổi function [nv_sendvoting](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/voting.js#L33-L37)
* themes/tên_theme/js/comment.js: Thêm function [commentFormSubmit](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/comment.js#L94-L111)
* Tìm ở các files TPL bằng từ khóa: `<!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->` Tại form tìm được tìm tiếp đến button hay input có: `[type=submit]` Thêm vào: ` onclick="btnClickSubmit(event,this.form);"`
* Trong các trường hợp khác cần xem xét cụ thể. Quan trọng nhất có chứa đoạn js dùng để sinh ra mã g-recaptcha-response trước khi submit:
```js
if ($(form).data('recaptcha3')) {
    reCaptchaExecute(form, function() {
        ...
        $(form).submit()
    })
} else {
    ...
    $(form).submit()
}
```
Hoặc dùng trực tiếp đoạn mã của reCaptcha:
```js
if ($(form).data('recaptcha3')) {
    grecaptcha.execute(nv_recaptcha_sitekey, {
        action: "formSubmit"
    }).then(function (a) {
        $("[name=g-recaptcha-response]", form).length ? $("[name=g-recaptcha-response]", form).val(a) : (a = $('<input type="hidden" name="g-recaptcha-response" value="' + a + '"/>'), $(form).append(a));
        ...
        $(form).submit()
    })
} else {
    ...
    $(form).submit()
}
```
**Ghi chú:**

* Các `input[type=submit]` có `[name=submit]` được coi là lỗi JS khiến submit() không được thực thi.
* Nếu gặp trường hợp có `[name=submit]` cần thay bằng `[name=fsubmit]` (sửa trong các file TPL và PHP)

### [Thêm quản lý thay đổi mật khẩu đăng nhập](https://github.com/nukeviet/nukeviet/commit/8728f99a4086a89df1476ed3648ca4b2900ebc26)
```sql
ALTER TABLE `nv4_users`
	ADD COLUMN `pass_creation_time` INT(11) NOT NULL DEFAULT 0 AFTER `safekey`,
	ADD COLUMN `pass_reset_request` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 AFTER `pass_creation_time`;

CREATE TABLE IF NOT EXISTS nv4_users_oldpass (
    userid mediumint(8) unsigned NOT NULL DEFAULT '0',
    password varchar(150) NOT NULL DEFAULT '',
    pass_creation_time INT(11) NOT NULL DEFAULT '0',
    UNIQUE KEY pass_creation_time (userid, pass_creation_time)
);

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'pass_timeout', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'oldpass_num', '5');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'send_pass', '1');
```
Sửa giao diện:
* themes/tên_theme/css/users.css: Thêm xuống dưới cùng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/css/users.css#L286-L316)
* themes/tên_theme/modules/users/info.tpl: Thêm xuống dưới `<!-- BEGIN: main -->` đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/modules/users/info.tpl#L5-L9)
* themes/tên_theme/modules/users/userinfo.tpl: Thêm xuống dưới `<!-- BEGIN: main -->` đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/modules/users/userinfo.tpl#L2-L6)

Thêm file:
* themes/tên_theme/modules/users/changepass.tpl: Có nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/modules/users/changepass.tpl#L1-L49)

### [Sửa lỗi chuyển hướng khi tích hợp SSO](https://github.com/nukeviet/nukeviet/commit/4cdbb4fce3f53a43eff8c45ff9d443144960731e)

Sửa giao diện:
* themes/tên_theme/layout/footer_only.tpl: Sửa lại đoạn mã javascript `function nvgSSOReciver(event) { ... window.addEventListener('message', nvgSSOReciver, false);` giống như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/layout/footer_only.tpl#L10-L27)
* themes/tên_theme/modules/users/avatar.tpl: Tìm đến đoạn `window.opener.postMessage('SUCCESS', '{DATA.client}');` và sửa thành `window.opener.postMessage('nv.reload', '{DATA.client}');`
* themes/tên_theme/modules/users/block.login.tpl, themes/tên_theme/modules/users/block.user_button.tpl, themes/tên_theme/modules/users/userinfo.tpl: Tìm và xóa đoạn mã:
```html
                <!-- BEGIN: crossdomain_listener -->
                <script type="text/javascript">
                function SSOReciver(event) {
                    if (event.origin !== '{SSO_REGISTER_ORIGIN}') {
                        return false;
                    }
                    location.reload();
                }
                window.addEventListener("message", SSOReciver, false);
                </script>
                <!-- END: crossdomain_listener -->
```
