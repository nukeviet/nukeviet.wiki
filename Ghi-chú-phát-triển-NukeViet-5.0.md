## Phát triển 5.0.00

## 11/01/2025 thêm chức năng yêu cầu đổi email
```sql
ALTER TABLE nv5_users
ADD email_creation_time INT(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Thời gian cập nhật email' AFTER pass_reset_request,
ADD email_reset_request TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Yêu cầu thay đổi email: 0: không; 1: Bắt buộc; 2: Khuyến khích' AFTER email_creation_time;
UPDATE nv5_users SET `email_creation_time`=regdate;
```

Nếu có tiếng Việt chạy:
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`) VALUES
('vi', 'users', 'users', 27, '3', '', 3, 1736583957, 0, '', '', '', '', '', 1, 0, 0, 0, '', '{if $email_reset eq 2}Khuyến cáo thay đổi email{else}Cần thay đổi email{/if}', '{$greeting_user}<br /><br />Ban quản trị website {$site_name} xin thông báo: Vì lý do bảo mật chúng tôi {if $email_reset eq 2}khuyến cáo bạn nên{else}đề nghị bạn nhanh chóng{/if} thay đổi email tài khoản của mình. Để thay đổi email, trước hết bạn cần truy cập vào trang <a href=\"{$link}\">Quản lý tài khoản cá nhân</a>, chọn nút Thiết lập tài khoản, sau đó chọn nút Email và làm theo hướng dẫn.', 'Email yêu cầu người dùng thay đổi email', '', '');
```

Nếu có tiếng Anh + Việt chạy:
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`, `en_title`, `en_subject`, `en_content`) VALUES
('vi', 'users', 'users', 27, '3', '', 3, 1736583709, 0, '', '', '', '', '', 1, 0, 0, 0, '', '{if $email_reset eq 2}Khuyến cáo thay đổi email{else}Cần thay đổi email{/if}', '{$greeting_user}<br /><br />Ban quản trị website {$site_name} xin thông báo: Vì lý do bảo mật chúng tôi {if $email_reset eq 2}khuyến cáo bạn nên{else}đề nghị bạn nhanh chóng{/if} thay đổi email tài khoản của mình. Để thay đổi email, trước hết bạn cần truy cập vào trang <a href=\"{$link}\">Quản lý tài khoản cá nhân</a>, chọn nút Thiết lập tài khoản, sau đó chọn nút Email và làm theo hướng dẫn.', 'Email yêu cầu người dùng thay đổi email', '', '', 'Email requesting user to change email', '{if $email_reset eq 2}Recommended email change{else}Need to change email{/if}', '{$greeting_user}<br /><br />The {$site_name} website administration informs: For security reasons, {if $email_reset eq 2}we recommend that you{else}you need to{/if} change your account email as soon as possible. To change your email, you need to first visit the <a href=\"{$link}\">Manage Personal Account page</a>, select the Account Settings button, then the Email button, and follow the instructions.'),
('en', 'users', 'users', 27, '3', '', 3, 1736583871, 0, '', '', '', '', '', 1, 0, 0, 0, '', '{if $email_reset eq 2}Recommended email change{else}Need to change email{/if}', '{$greeting_user}<br /><br />The {$site_name} website administration informs: For security reasons, {if $email_reset eq 2}we recommend that you{else}you need to{/if} change your account email as soon as possible. To change your email, you need to first visit the <a href=\"{$link}\">Manage Personal Account page</a>, select the Account Settings button, then the Email button, and follow the instructions.', 'Email yêu cầu người dùng thay đổi email', '{if $email_reset eq 2}Khuyến cáo thay đổi email{else}Cần thay đổi email{/if}', '{$greeting_user}<br /><br />Ban quản trị website {$site_name} xin thông báo: Vì lý do bảo mật chúng tôi {if $email_reset eq 2}khuyến cáo bạn nên{else}đề nghị bạn nhanh chóng{/if} thay đổi email tài khoản của mình. Để thay đổi email, trước hết bạn cần truy cập vào trang <a href=\"{$link}\">Quản lý tài khoản cá nhân</a>, chọn nút Thiết lập tài khoản, sau đó chọn nút Email và làm theo hướng dẫn.', 'Email requesting user to change email', '', '');
```

Vào module email template tìm email: Thông báo các thay đổi về tài khoản vừa được quản trị thực hiện  
Tại dòng đầu tiên tìm được ấn nút sửa, kéo xuống đoạn "Bạn hãy nhấp nút bên dưới để khôi phục lại email gốc" ấn nút Thực hiện bên dưới đó. Thực hiện lại tương tự cho email: 
- Email thông báo cho người dùng khi quản trị kích hoạt tài khoản
- Thông báo tài khoản được quản trị khởi tạo

Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6fbf73b4ae0e925b7c06b07dec39967fc2672db0#diff-0029cf87b6d4c6d1368b6c50b27835783a9ea5d3261ba918fcf0d55ca9753959)  
Nếu giao diện của bạn có themes/ten-theme/modules/users/info.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6fbf73b4ae0e925b7c06b07dec39967fc2672db0#diff-0c26afe22bb1c54f2f9179f7a1d366c74e11033ddd2f43a0484d1b59acdfd484)  
Nếu giao diện của bạn có themes/ten-theme/modules/users/userinfo.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6fbf73b4ae0e925b7c06b07dec39967fc2672db0#diff-95b1f7cc399dcca13eb236b746e8eb2ea010c13604ded701524a2a3e64670de7)  

## 06/01/2025 thêm cấu hình loại trừ thống kê từ BOT
```sql
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'stat_excl_bot', '0');
```

## 06/01/2025 thay đổi CDN url
Mở config.php tìm
```php
$global_config['core_cdn_url'] = 'https://cdn.jsdelivr.net/gh/nukeviet/nukeviet@nukeviet4.6/';
```
Sửa thành
```php
$global_config['core_cdn_url'] = 'https://cdn.jsdelivr.net/gh/nukeviet/nukeviet@nukeviet5.0/src/';
```

> Các cập nhật cũ hơn xem tại [[ Ghi chú phát triển NukeViet 4.6 | Ghi-chú-phát-triển-NukeViet-4.6 ]] 

