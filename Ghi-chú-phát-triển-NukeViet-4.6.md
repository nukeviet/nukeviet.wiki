## Phát triển 4.6.00
Ghi chú: Đây là code được phát triển từ nhánh NukeViet 4.5, cập nhật code ở nhánh này vào sẽ phải sửa lại giao diện

### Thêm quản lý thay đổi mật khẩu đăng nhập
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

### Sửa lỗi chuyển hướng khi tích hợp SSO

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
