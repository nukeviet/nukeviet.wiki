Sửa lại header khi báo lỗi.
Thay vì viết 
```php
   header('HTTP/1.1 304 Not Modified');
```
Cần sửa lại thành:
```php
   http_response_code(304);
```
