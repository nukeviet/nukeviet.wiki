# HƯỚNG DẪN KỸ THUẬT: SỬ DỤNG `dblikeescape()` & PHÒNG NGỪA LỖI DOUBLE-ESCAPING TRONG NUKEVIET 5.X

### 1. Vấn đề (Bug cũ)
Trước đây, hàm `$db->dblikeescape($value)` mặc định gọi hàm `$db->quote()` để escape các ký tự nháy đơn `'` và nháy kép `"`. 
Nếu chúng ta đem kết quả của hàm này truyền tiếp vào **Prepared Statement** (`$stmt->bindValue(...)`), driver PDO sẽ escape dấu nháy thêm một lần nữa (**Double-escaping**).
*   **Hậu quả:** Khi người dùng tìm kiếm từ khóa có chứa dấu nháy đơn (ví dụ: `O'Neal` hoặc `father's_email`), hệ thống sẽ sinh ra chuỗi có dấu gạch chéo ngược thực tế (`O\\\'Neal`) gửi xuống database và **kết quả tìm kiếm sẽ bị trống (thất bại)**.

---

### 2. Giải pháp mới trong Core NukeViet 5.x
Phương thức core trong `Database.php` đã được nâng cấp tham số thứ hai là `$is_prepared` (mặc định là `false`):
```php
public function dblikeescape($value, $is_prepared = false)
```

Tùy vào ngữ cảnh câu lệnh SQL, các thành viên trong nhóm cần tuân thủ nghiêm ngặt **3 Quy tắc vàng** dưới đây:

---

## 3 QUY TẮC KHI VIẾT CODE TÌM KIẾM (SQL LIKE)

### 📌 Quy tắc 1: Nếu sử dụng Prepared Statement (Cơ chế bindValue)
> **BẮT BUỘC** truyền thêm tham số `true` vào hàm `dblikeescape(..., true)`.

*   **Tại sao:** Để báo cho Core chỉ escape các ký tự đại diện của `LIKE` (`%`, `_`, `\`), giữ nguyên dấu nháy đơn để PDO tự escape an toàn.
*   **Code mẫu chuẩn:**
    ```php
    // Chuẩn bị câu lệnh SQL
    $stmt = $db->prepare('SELECT * FROM ' . NV_USERS_GLOBALTABLE . ' WHERE username LIKE :username');
    
    // 1. Escape an toàn cho Prepared Statement (truyền tham số thứ hai là true)
    $username_escape = $db->dblikeescape($username, true);
    
    // 2. Thực hiện bindValue bình thường
    $stmt->bindValue(':username', '%' . $username_escape . '%', PDO::PARAM_STR);
    $stmt->execute();
    ```

---

### 📌 Quy tắc 2: Nếu ghép chuỗi SQL trực tiếp (Raw SQL Concatenation)
> Giữ nguyên mặc định hoặc truyền `false` vào hàm `dblikeescape(..., false)`.

*   **Tại sao:** Để Core tự động quote dấu nháy đơn và tránh SQL Injection khi ghép chuỗi trần.
*   **Code mẫu chuẩn:**
    ```php
    // 1. Escape mặc định cho ghép chuỗi trực tiếp
    $dbkey = $db->dblikeescape($key); // hoặc $db->dblikeescape($key, false);
    
    // 2. Ghép trực tiếp vào SQL
    $where = "tb1.title LIKE '%" . $dbkey . "%'";
    $result = $db->query("SELECT * FROM table WHERE " . $where);
    ```

---

### 📌 Quy tắc 3: Nếu truy vấn ElasticSearch (elas_use == 1)
> **KHÔNG ĐƯỢC** sử dụng `dblikeescape()` cho các tham số truyền thẳng vào ElasticSearch.

*   **Tại sao:** ElasticSearch không phải SQL, không dùng cú pháp LIKE và tự mã hóa dữ liệu an toàn qua JSON. Dùng `dblikeescape` sẽ sinh ra các ký tự gạch chéo ngược làm lỗi từ khóa tìm kiếm trên ES.
*   **Code mẫu chuẩn:**
    ```php
    // ❌ SAI:
    'query' => $db->dblikeescape($q)
    
    //  ĐÚNG:
    'query' => $q  // Hoặc nv_EncString($q) nếu cần loại bỏ dấu tiếng Việt
    ```

---

### 📌 Lưu ý phụ: Tránh lỗi Double-Escape do gọi hàm 2 lần
Không gọi `dblikeescape` ở đầu hàm lên biến `$key`, sau đó ở câu lệnh SQL bên dưới lại gọi tiếp `dblikeescape($key)` lần nữa. Chỉ thực hiện escape **1 lần duy nhất** ngay trước khi gán hoặc bind giá trị.