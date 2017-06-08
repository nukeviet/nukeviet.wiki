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
(1, 'first_name', 1, 'textbox', '', '', 'none', '', '', 0, 255, 0, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:4:"Tên";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:10:"First name";i:1;s:0:"";}}', '', 1),
(2, 'last_name', 2, 'textbox', '', '', 'none', '', '', 0, 255, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:20:"Họ và tên đệm";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:9:"Last name";i:1;s:0:"";}}', '', 1),
(3, 'gender', 3, 'select', 'a:3:{s:1:"N";s:0:"";s:1:"M";s:0:"";s:1:"F";s:0:"";}', '', 'none', '', '', 0, 255, 0, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:12:"Giới tính";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:6:"Gender";i:1;s:0:"";}}', '2', 1),
(4, 'birthday', 4, 'date', 'a:1:{s:12:"current_date";i:0;}', '', 'none', '', '', 0, 0, 0, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:10:"Ngày sinh";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:8:"Birthday";i:1;s:0:"";}}', '0', 1),
(5, 'sig', 5, 'textarea', '', '', 'none', '', '', 0, 255, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:9:"Chữ ký";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:3:"Sig";i:1;s:0:"";}}', '', 1),
(6, 'answer', 6, 'textbox', '', '', 'none', '', '', 0, 255, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:11:"Trả lời";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:6:"Answer";i:1;s:0:"";}}', '', 1),
(7, 'question', 7, 'textbox', '', '', 'none', '', '', 0, 255, 1, 1, 1, 1, 'input', 'a:2:{s:2:"vi";a:2:{i:0;s:22:"Câu hỏi bảo mật";i:1;s:0:"";}s:2:"en";a:2:{i:0;s:8:"Question";i:1;s:0:"";}}', '', 1);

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