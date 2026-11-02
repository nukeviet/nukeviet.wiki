## Phiên bản 4.6.03

### Xóa bỏ dữ liệu có cấu trúc micro-data thay bằng json-ld

Tùy chọn cập nhật giao diện, không bắt buộc.

**Module page**  
Nếu giao diện của bạn có themes/ten_theme/modules/page/theme.php thì mở lên tìm hàm `nv_page_main` bên trong hàm đó xóa đoạn
```php
    // Khai báo các tham số dữ liệu có cấu trúc
    $xtpl->assign('SCHEMA_ORGNAME', $global_config['site_name']);
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $row['number_add_time']));
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $row['number_edit_time']));
    $xtpl->assign('SCHEMA_URL', $row['link']);
    $xtpl->assign('SCHEMA_ORGLOGO', NV_MAIN_DOMAIN . NV_BASE_SITEURL . $global_config['site_logo']);

    if (preg_match('/^' . nv_preg_quote(NV_BASE_SITEURL) . '/i', $row['image'])) {
        $xtpl->assign('SCHEMA_IMAGE', NV_MAIN_DOMAIN . $row['image']);
    } elseif (nv_is_url($row['image'])) {
        $xtpl->assign('SCHEMA_IMAGE', $row['image']);
    } else {
        $xtpl->assign('SCHEMA_IMAGE', NV_BASE_SITEURL . 'themes/' . $module_info['template'] . '/images/no_image.gif');
    }
 
```

Nếu giao diện của bạn có themes/ten_theme/modules/page/main.tpl thì mở lên xóa các thuộc tính có liên quan itemtype, itemscope, itemprop nếu thẻ có thuộc tính đó và có class hide, hidden, d-none thì xóa cả thẻ

**Module news**   
Nếu giao diện của bạn có themes/ten_theme/modules/news/theme.php thì mở lên tìm hàm `detail_theme` bên trong hàm đó xóa đoạn
```php
    // Khai báo dữ liệu có cấu trúc
    $news_contents['number_edittime'] = (empty($news_contents['edittime']) or $news_contents['edittime'] < $news_contents['number_publtime']) ? $news_contents['number_publtime'] : $news_contents['edittime'];

    $xtpl->assign('SCHEMA_AUTHOR', $news_contents['schema_author']);
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $news_contents['number_publtime']));
    $xtpl->assign('SCHEMA_DATEPUBLISHED', date('c', $news_contents['number_edittime']));
    $xtpl->assign('SCHEMA_ORGLOGO', NV_MAIN_DOMAIN . NV_BASE_SITEURL . $global_config['site_logo']);
    $xtpl->assign('SCHEMA_ORGNAME', $global_config['site_name']);
    $xtpl->assign('SCHEMA_URL', $news_contents['link']);

    if (preg_match('/^' . nv_preg_quote(NV_BASE_SITEURL) . '/i', $news_contents['homeimgfile'])) {
        $xtpl->assign('SCHEMA_IMAGE', NV_MAIN_DOMAIN . $news_contents['homeimgfile']);
    } elseif (nv_is_url($news_contents['homeimgfile'])) {
        $xtpl->assign('SCHEMA_IMAGE', $news_contents['homeimgfile']);
    } else {
        $xtpl->assign('SCHEMA_IMAGE', NV_STATIC_URL . 'themes/' . $module_info['template'] . '/images/no_image.gif');
    }

```

Nếu giao diện của bạn có themes/ten_theme/modules/news/detail.tpl thì mở lên xóa các thuộc tính có liên quan itemtype, itemscope, itemprop nếu thẻ có thuộc tính đó và có class hide, hidden, d-none thì xóa cả thẻ

## Phiên bản 4.6.01

### Cập nhật CSP hỗ trợ Store NukeViet
Thêm `nukeviet.vn` vào `img-src`, đổi `static.nukeviet.vn` thành `*.nukeviet.vn`

### Thêm cấu hình proxy tin cậy và bỏ chặn proxy
```sql
DELETE FROM nv4_config WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'proxy_blocker';
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'trusted_proxy_enable', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'trusted_proxies', '["127.0.0.0/8","::1","10.0.0.0/8","172.16.0.0/12","192.168.0.0/16","fc00::/7","173.245.48.0/20","103.21.244.0/22","103.22.200.0/22","103.31.4.0/22","141.101.64.0/18","108.162.192.0/18","190.93.240.0/20","188.114.96.0/20","197.234.240.0/22","198.41.128.0/17","162.158.0.0/15","104.16.0.0/13","104.24.0.0/14","172.64.0.0/13","131.0.72.0/22","2400:cb00::/32","2606:4700::/32","2803:f800::/32","2405:b500::/32","2405:8100::/32","2a06:98c0::/29","2c0f:f248::/32"]');
```
