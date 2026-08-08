## Phiên bản 4.6.01

### Cập nhật CSP hỗ trợ Store NukeViet
Thêm `nukeviet.vn` vào `img-src`, đổi `static.nukeviet.vn` thành `*.nukeviet.vn`

### Thêm cấu hình proxy tin cậy và bỏ chặn proxy
```sql
DELETE FROM nv4_config WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'proxy_blocker';
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'trusted_proxy_enable', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'trusted_proxies', '["127.0.0.0/8","::1","10.0.0.0/8","172.16.0.0/12","192.168.0.0/16","fc00::/7","173.245.48.0/20","103.21.244.0/22","103.22.200.0/22","103.31.4.0/22","141.101.64.0/18","108.162.192.0/18","190.93.240.0/20","188.114.96.0/20","197.234.240.0/22","198.41.128.0/17","162.158.0.0/15","104.16.0.0/13","104.24.0.0/14","172.64.0.0/13","131.0.72.0/22","2400:cb00::/32","2606:4700::/32","2803:f800::/32","2405:b500::/32","2405:8100::/32","2a06:98c0::/29","2c0f:f248::/32"]');
```
