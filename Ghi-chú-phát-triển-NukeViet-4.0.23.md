# Tại đây sẽ cập nhật ghi chú phát triển NukeViet 4.0.23 để sau này viết tool nâng cấp.

## Nâng cấp CSDL:
Trong quá trình phát triển chỉ cần viết đoạn SQL cho 1 ngôn ngữ tiếng Việt

1) Nâng cấp dữ liệu phần notification
```
ALTER TABLE `nv4_notification` ADD `obid` INT UNSIGNED NOT NULL DEFAULT '0' AFTER `module`; 
```

## Nâng cấp file
Trong quá trình phát triển chỉ cần viết các ghi chú đến các file thuộc giao diện.

