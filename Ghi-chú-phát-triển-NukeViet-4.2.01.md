# Cập nhật chức năng của module quảng cáo

```sql
ALTER TABLE `nv4_banners_plans` ADD `uploadtype` VARCHAR(255) NOT NULL DEFAULT '' AFTER `require_image`;
ALTER TABLE `nv4_banners_plans` ADD `uploadgroup` VARCHAR(255) NOT NULL DEFAULT '' AFTER `uploadtype`;
ALTER TABLE `nv4_banners_plans` ADD `exp_time` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `uploadgroup`;
DROP TABLE nv4_banners_clients;
```

Xóa các file sau:

```
modules\banners\admin\add_client.php
modules\banners\admin\banners_client.php
modules\banners\admin\change_act_client.php
modules\banners\admin\cl_list.php
modules\banners\admin\client_list.php
modules\banners\admin\del_client.php
modules\banners\admin\edit_client.php
modules\banners\admin\info_cl.php
modules\banners\admin\info_client.php
themes\admin_default\modules\banners\add_client.tpl
themes\admin_default\modules\banners\banners_client.tpl
themes\admin_default\modules\banners\cl_list.tpl
themes\admin_default\modules\banners\client_list.tpl
themes\admin_default\modules\banners\edit_client.tpl
themes\admin_default\modules\banners\info_cl.tpl
themes\admin_default\modules\banners\info_client.tpl
```
