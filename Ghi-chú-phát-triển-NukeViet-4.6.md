## Phát triển 4.6.00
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
