## Nâng cấp cơ sở dữ liệu:
**1.Add button Show/hide for drag_block**

`ALTER TABLE `nv4_vi_blocks_groups` ADD `act` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER `active`;`

## Nâng cấp files:
**Add button Show/hide for drag_block**

1.Change: file admin/themes/admin.menu.php
2.Add file: File admin/themes/block_change_show.php
3.Change file: assets/js/admin.js, tìm đến dòng
4.Change file: includes/action_mysql.php
5.Change file: includes/core/user_functions.php
6.Change file: includes/language/vi/global.php
7.Change file:  themes/default/css/admin.css
[Detail]( https://github.com/nukeviet/nukeviet/commit/27384dbabcc344f2dd1d1ece263d4ed875b3799b)

