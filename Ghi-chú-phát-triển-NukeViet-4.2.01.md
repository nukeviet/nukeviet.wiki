# Cập nhật chức năng của module quảng cáo

```sql
ALTER TABLE `nv4_banners_plans` ADD `uploadtype` VARCHAR(255) NOT NULL DEFAULT '' AFTER `require_image`;
ALTER TABLE `nv4_banners_plans` ADD `uploadgroup` VARCHAR(255) NOT NULL DEFAULT '' AFTER `uploadtype`;
ALTER TABLE `nv4_banners_plans` ADD `exp_time` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `uploadgroup`;
DROP TABLE nv4_banners_clients;
```
