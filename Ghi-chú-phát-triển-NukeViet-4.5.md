## Phát triển 4.5.00

### Chức năng thành viên chỉnh bình chọn một lần

```sql
ALTER TABLE `nv4_vi_voting` ADD `vote_one` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '0 cho phép vote nhiều lần 1 cho phép vote 1 lần' AFTER `act`;
```

### Chức năng đánh dấu đã xử lý module contact

```sql
ALTER TABLE `nv4_vi_contact_send` ADD `is_processed` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER `is_reply`, ADD `processed_by` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `is_processed`, ADD `processed_time` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `processed_by`;
```