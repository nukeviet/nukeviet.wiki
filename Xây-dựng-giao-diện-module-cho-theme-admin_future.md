Giao diện admin_future của NukeViet 4.6 trong giai đoạn phát triển và admin_default trong bản phát hành chính thức sử dụng Bootstrap 5.3 và có đầy đủ tính năng Dark Mode và RTL. Nếu bạn có nhu cầu xây dựng giao diện trong admin của module có đầy đủ các tính năng đó hãy lưu tâm một số vấn đề bên dưới. Nếu bạn không có nhu cầu thì vẫn viết như NukeViet 4.5 hay NukeViet 4.4, nó vẫn hoạt động bình thường.

Bootstrap 5 cung cấp rất nhiều class để dàn trang và định dạng, thông thường bạn sẽ không cần phải có thêm css riêng. Tuy nhiên trong một số trường hợp đặc biệt nếu có nhu cầu vẫn phải cần có CSS riêng của module.

Tổng kết lại để xây dựng giao diện trong quản trị của module một cách đầy đủ bạn làm theo các bước sau

## Bật giao diện admin_future cho cả module hoặc 1 function của module

> Phần này chỉ làm trong giai đoạn phát triển, trong phiên bản chính thức sẽ không cần.

Chỉnh sửa:
- src/includes/plugin/get_global_admin_theme.php
- src/includes/plugin/get_module_admin_theme.php

Để trả về giao diện admin_future. Ví dụ:
```php
    if ($module_name == 'supportticket' and in_array($op, ['add'])) {
        return $new_theme;
    }
```

## Thêm css của module vào giao diện

Tạo file scss/admin_future/supportticket.scss nội dung ít nhất cần có như sau 
```scss
/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2021 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

// Define variable
@import "../functions";
@import "variables";
@import "variables-dark";
@import "../../node_modules/bootstrap/scss/functions";
@import "../../node_modules/bootstrap/scss/variables";

```

Sau đó bên dưới có thể tùy ý viết css theo nhu cầu của bạn.

## Các file khác

- File js của module tạo và viết bình thường như NukeViet 4.5 hay NukeViet 4.4
- File .tpl của module sử dụng Smarty thay vì Xtemplate 
