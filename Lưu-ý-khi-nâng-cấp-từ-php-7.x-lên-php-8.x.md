Những lưu ý khi lập trình tương thích với tất cả các phiên bản của php (php 8.x)
### Không được phép gọi các phương thức không tĩnh của class như cách gọi các phương thức tĩnh:

Phương thức tĩnh được ký hiệu bằng từ khóa "static" trước từ khóa "function":
```php
class ClassName {
  public static function staticMethod() {
    echo "Hello World!";
  }

  public function nonStaticMethod() {
    echo "Hello World!";
  }
}
```
Đúng:
```php
ClassName::staticMethod();
```
Sai:
```php
ClassName::nonStaticMethod();
```

### Không chấp nhận thêm tham số bắt buộc sau tham số tùy chọn của hàm

Ví dụ:
```php
function foo($param_optional = null, $param_required) {
...
}
```
Hàm trên sẽ bị báo lỗi (php8.0) hoặc cảnh báo $param_optional sẽ trở thành bắt buộc (php8.1)

### Không được dùng null gán cho tham số của hàm không được khai báo là nullable

Ví dụ:
```php
strlen(null);
```
Sẽ bị báo lỗi vì tham số $string của hàm strlen được xác định dạng chuỗi

### Từ php 8.1 Khi một phương thức của lớp con trùng với phương thức tương tự của lớp cha, nếu kiểu trả về không trùng khớp sẽ xuất hiện thông báo lỗi.

Để tránh các thông báo lỗi này, có thể thêm vào trước phương thức thuộc tính thông báo #[ReturnTypeWillChange]. Thuộc tính thông báo này không gây ra lỗi đối với phiên bản php nhỏ hơn 8.1 vì nó được coi như một comment, không mang tính thực thi.
Ví dụ trong Database.php:
```php
    #[\ReturnTypeWillChange]
    public function exec($statement)
    {
        if ($this->debug) {
            $this->sqls[] = $statement;
        }

        return parent::exec($statement);
    }
```

### Kể từ php 8.0, do có sự thay thế từ định dạng tài nguyên (resource) sang định dạng đối tượng (object) đối với một số hàm của các tiện ích mở rộng như curl, gd, socket, OpenSSL, xml, ftp, imap, finfo, LDAP... nên việc áp dụng hàm is_resource sẽ không cho kết quả như mong đợi.
Ví dụ:
```php
$finfo = finfo_open();
if (is_resource($finfo)) {...}
```
Trước php 8.0 `is_resource($finfo)` cho kết quả `true`, từ php 8.0 cho kết quả `false`;
Để tránh sự cố này, cần viết lại như sau:
```php
$finfo = finfo_open();
if ($finfo !== false) {...}
```

### Từ php 8.2 các function: utf8_encode và utf8_decode đã lỗi thời.

Cần thay `utf8_encode` (nếu có) bằng `nv_utf8_encode` và `utf8_decode` (nếu có) bằng `nv_utf8_decode`

### Chú ý khi sử dụng `call_user_func/call_user_func_array` trong class:
Ví dụ:
```php
class Test {
    public static function myMethod(): void {
        echo "Called";
    }

    public static function call(): void {
        $callable = 'self::myMethod';
        call_user_func($callable);
    }
}

$callable = Test::call();
```
Nếu trong biến `$callable` có từ khóa "self" hoặc "parent" sẽ phát sinh thông báo đã lỗi thời.
Để tránh thông báo lỗi này, cần thêm `::class` vào sau các từ khóa trên:
Ví dụ:
```php
$callable = 'self::myMethod';
```
được viết lại là:
```php
"$callable = self::class . '::myMethod';
```
