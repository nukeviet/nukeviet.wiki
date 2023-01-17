Để có thể dịch ngôn ngữ tự động được thì các file ngôn ngữ không được chứa biến trong các dòng, chỉ chứ mã html và text. Nếu có biến thì cần xử lý trong file php của theme

ví dụ, thay vì viết
```php
$lang_module['same_solicitor_link'] = 'Để nhận được thông báo mời thầu sớm nhất của bên mời thầu này qua email, mời bạn <a href="' . NV_MY_DOMAIN . '/vip/?plan=1&vip=1" >gia hạn gói VIP1.</a>';
```
Cần viết thành
```php
$lang_module['same_solicitor_link'] = 'Để nhận được thông báo mời thầu sớm nhất của bên mời thầu này qua email, mời bạn <a href="%s" >gia hạn gói VIP1.</a>';
```

Trong file theme sẽ xử lý:
```php
$lang_module['same_solicitor_link'] = sprintf($lang_module['same_solicitor_link'], NV_MY_DOMAIN . '/vip/?plan=1&vip=1');
```
