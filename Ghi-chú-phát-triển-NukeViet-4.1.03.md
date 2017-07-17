## Ngôn ngữ giao diện
Cần lưu CSDL các ngôn ngữ đang dịch xuống file, sau đó emty 2 bảng nv4_language_file, nv4_language trước khi nâng cấp phần này

## Cập nhât CSDL cho module users
```
#thêm 3 trường lưu vào bảng :nv4_users_reg
ALTER TABLE `nv4_users_reg` ADD gender CHAR(1)  NOT NULL DEFAULT '' AFTER `last_name`; 
ALTER TABLE `nv4_users_reg` ADD birthday INT(11) NOT NULL AFTER `gender`;
ALTER TABLE `nv4_users_reg` ADD sig TEXT NULL DEFAULT NULL AFTER `birthday`;  

#Thêm 1 dòng dữ liệu vào bảng nv4_users_config
INSERT INTO `nv4_users_config` (`config`, `content`, `edit_time`) VALUES ('min_old_user', '16', '0');


#Thêm 1 trường bảng nv4_users_field
ALTER TABLE nv4_users_field ADD system TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'trường dữ liệu hệ thống' AFTER default_value;

INSERT INTO `nv4_users_field` (`fid`, `field`, `weight`, `field_type`, `field_choices`, `sql_choices`, `match_type`, `match_regex`, `func_callback`, `min_length`, `max_length`, `required`, `show_register`, `user_editable`, `show_profile`, `class`, `language`, `default_value`, `system`) VALUES
(1, 'first_name', 1, 'textbox', '', '', 'none', '', '', 0, 100, 0, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:4:"Tên";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:10:"First name";i:1;s:0:"";}}', '', 1),
(2, 'last_name', 2, 'textbox', '', '', 'none', '', '', 0, 100, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:20:"Họ và tên đệm";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:9:"Last name";i:1;s:0:"";}}', '', 1),
(3, 'gender', 3, 'select', 'a:3:{s:1:"N";s:0:"";s:1:"M";s:0:"";s:1:"F";s:0:"";}', '', 'none', '', '', 0, 1, 0, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:12:"Giới tính";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:6:"Gender";i:1;s:0:"";}}', '2', 1),
(4, 'birthday', 4, 'date', 'a:1:{s:12:"current_date";i:0;}', '', 'none', '', '', 0, 0, 0, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:10:"Ngày sinh";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:8:"Birthday";i:1;s:0:"";}}', '0', 1),
(5, 'sig', 5, 'textarea', '', '', 'none', '', '', 0, 1000, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:9:"Chữ ký";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:3:"Sig";i:1;s:0:"";}}', '', 1),
(6, 'answer', 6, 'textbox', '', '', 'none', '', '', 3, 255, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:11:"Trả lời";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:6:"Answer";i:1;s:0:"";}}', '', 1),
(7, 'question', 7, 'textbox', '', '', 'none', '', '', 3, 255, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:22:"Câu hỏi bảo mật";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:8:"Question";i:1;s:0:"";}}', '', 1);

```
## Cấu hình thời gian thành viên chờ để active

```sql
INSERT INTO `nv4_users_config` (`config`, `content`, `edit_time`) VALUES ('register_active_time', '86400', UNIX_TIMESTAMP());
```

## Bật tắt site MAP

```sql
ALTER TABLE `nv4_vi_modules` ADD `sitemap` TINYINT(4) NOT NULL DEFAULT '1' AFTER `rss`;
```
 
> Chạy cho tất cả ngôn ngữ

## Tùy chọn chỉnh sửa các module

Thay các phần `header('location...` bằng hàm `nv_redirect_location`

## Yêu cầu xác thực hai bước cho từng nhóm thành viên

```sql
ALTER TABLE `nv4_users_groups` ADD `require_2step_admin` TINYINT(1) UNSIGNED NOT NULL AFTER `group_avatar`;
ALTER TABLE `nv4_users_groups` ADD `require_2step_site` TINYINT(1) UNSIGNED NOT NULL AFTER `require_2step_admin`;
```

> Chú ý module users có thể ảo hóa.
## Thay đổi link click vào banner quảng cáo
ở các phiên bản trước, link banner như sau:
```
$banners['link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=banners&amp;' . NV_OP_VARIABLE . '=click&amp;id=' . $banners['id'];
```
Từ phiên bản này, cần sửa lại link quảng cáo như sau
```
$banners['link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=banners&amp;' . NV_OP_VARIABLE . '=click&amp;id=' . $banners['id'] . '&amp;s=' . md5($banners['id'] . NV_CHECK_SESSION);

```

## Xóa code thừa trong file themes/my_theme/system/info_die.tpl
Tìm và xóa đoạn:
```
		<!--[if lt IE 9]>
		<script type="text/javascript" src="{NV_BASE_SITEURL}themes/{TEMPLATE}/js/html5shiv.js"></script>
		<script type="text/javascript" src="{NV_BASE_SITEURL}themes/{TEMPLATE}/js/respond.min.js"></script>
		<![endif]-->
```
## Quản lý các lỗi 404
Thêm vào file theme.php của giao diện đoạn code sau:
```
/**
 *  nv_error_theme()
 *
 * @param string $title
 * @param string $content
 * @param integer $code
 */
function nv_error_theme($title, $content, $code)
{
    nv_info_die($title, $title, $content, $code);
}
```
Nếu cần tùy biến giao diện lỗi 404 hãy sửa funcion nv_error_theme bằng cách copy từ nội dung của function nv_info_die  (Không can thiệp vào function nv_info_die)
## Thêm chuẩn html5 "Prerender, Prefetch, Preload" (Giảm thời gian tải tài nguyên trực quan)
Giải thích:
- Prefetch:
```css
<link rel="prefetch" href="url_den_tai_nguyen">
```
Cú pháp trên thông báo cho trình duyệt là tài nguyên nhất định nào đó sẽ được sử dụng trong tương lai. Sau khi tải xong trang hiện tại, trình duyệt sẽ âm thầm tải tài nguyên này và lưu trong bộ nhớ đệm.
- Prerender:
```css
<link rel="prerender" href="url_den_tai_nguyen">
```
Cú pháp trên, cũng giống như Prefetch, thông báo cho trình duyệt là tài nguyên nhất định nào đó sẽ được sử dụng trong tương lai. Sau khi tải xong trang hiện tại, trình duyệt không chỉ âm thầm tải tài nguyên này mà còn các js, css liên quan, sau đó cho hiển thị ở chế độ ẩn.
- Preload:
```css
<link rel="preload" as="script|font|style" href="url_den_tai_nguyen">
```
Cú pháp trên thông báo trước cho trình duyệt là tài nguyên nhất định nào đó sẽ được sử dụng. Trình duyệt sẽ ưu tiên tải tài nguyên này song song (chứ không phải sau khi tải xong trang hiện tại) với HTML (HTML không bị chặn). Tài nguyên tải về sẽ được đặt ở chế độ chờ. Nó chỉ được thực thi khi gặp các cú pháp gọi nó (ví dụ, <script src="url_den_tai_nguyen"></script>).

Áp dụng vào NukeViet:
- Tất cả các javascript dạng external được xác định và áp dụng Preload (xem vendor/vinades/nukeviet/Core/Optimizer.php, người dùng không cần chỉnh sửa gì khác)
- Khi khách rê chuột đến một link nào đó, trình duyệt ngay lập tức áp dụng Prefetch và Prerender cho link này. Khi click, trang đích của link sẽ hiển thị trong nháy mắt. Việc sửa đổi file themes/ten_theme/js/main.js được khuyến khích chứ không bắt buộc.

Thêm function add_hint:
```js
function add_hint(type, url) {
	if (!type || !url) return;
	var el = document.createElement("link");
	el.setAttribute("rel", type);
	el.setAttribute("href", url);
	document.getElementsByTagName("head")[0].appendChild(el)
}
```
Thêm vào khu vực $(function() {...} đoạn mã:
```js
    $(document).bind("mousemove", function(e) {
    	if (!e.target.href || e.target.href.indexOf(location.host) == -1 || e.target.hintAdded) return;
        add_hint("prefetch", e.target.href);
    	add_hint("prerender", e.target.href);
    	e.target.hintAdded = true
    });
```

## Thêm mới hàm nv_jsonOutput
Ví dụ, thay vì viết
```
die(json_encode(array(
    'status' => 'error',
    'input' => $field_input_name,
    'mess' => sprintf($lang_module['field_match_type_error'], $row_f['title'])
)));
```

Nên viết lại thành
```
nv_jsonOutput(array(
    'status' => 'error',
    'input' => $field_input_name,
    'mess' => sprintf($lang_module['field_match_type_error'], $row_f['title'])
));
```


## Thêm mới hàm nv_htmlOutput

Thay ví lúc trước viết die("Noi dung");  hoặc exit("Noi dung");

Nên chuyển sang viết  nv_htmlOutput("Noi dung");