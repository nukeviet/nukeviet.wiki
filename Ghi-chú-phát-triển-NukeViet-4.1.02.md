 Câu lệnh thêm mới cơ sở dữ liệu khi nâng cấp đối với news:
```
INSERT INTO `nv4_config`(`lang`, `module`, `config_name`, `config_value`) VALUES ('en','news','copy_news',0);
INSERT INTO `nv4_config`(`lang`, `module`, `config_name`, `config_value`) VALUES ('vi','news','copy_news',0);
```
Câu lệnh thêm mới cơ sở dữ liệu khi nâng cấp đối với page:
```
INSERT INTO `nv4_config`(`lang`, `module`, `config_name`, `config_value`) VALUES ('vi','about','copy_page',0);
INSERT INTO `nv4_config`(`lang`, `module`, `config_name`, `config_value`) VALUES ('vi','page','copy_page',0);
```

Xóa bảng không dùng đến:
```
DROP TABLE IF EXISTS nv4_setup
```