## Phát triển 5.0.00

## 24/12/2026 Bỏ chức năng trưởng nhóm ngoài site module users, inform
Xem https://github.com/nukeviet/nukeviet/commit/3b159a1ad818d9ce18de6c5aa1fdaedce1f5741a

Bỏ các chức năng trưởng nhóm làm ngoài site: quản lý thành viên nhóm, sửa nhóm, tạo và sửa tài khoản thành viên trong nhóm, gửi thông báo cho nhóm. Quản lý nhóm trong quản trị giữ nguyên.

**Cập nhật CSDL**

Chạy SQL trước khi đưa code lên. Phần 1 chạy một lần.

```sql
DELETE FROM nv5_emailtemplates WHERE module_file = 'users' AND id IN (6, 12, 17, 19);
```

Phần 2 chạy cho từng ngôn ngữ, ví dụ dưới đây cho tiếng Việt. Ngôn ngữ khác thì thay `vi` ở `nv5_vi_`.

```sql
DELETE FROM nv5_vi_blocks_weight WHERE func_id IN (SELECT func_id FROM nv5_vi_modfuncs WHERE in_module = 'users' AND func_name = 'groups');
DELETE FROM nv5_vi_modthemes WHERE func_id IN (SELECT func_id FROM nv5_vi_modfuncs WHERE in_module = 'users' AND func_name = 'groups');
DELETE FROM nv5_vi_modfuncs WHERE in_module = 'users' AND func_name = 'groups';
```

**Cập nhật giao diện**

Giao diện riêng sửa module users như sau:

**theme.php của module users (`themes/ten_theme/modules/users/theme.php`)**
- Hàm `user_register`: bỏ tham số `$group_id`, còn lại 6 tham số `$gfx_chk, $checkss, $data_questions, $array_field_config, $custom_fields, $consent_items`. Bỏ phần xử lý khi trưởng nhóm tạo tài khoản: link form đăng ký luôn là op `register`, không nối thêm ID nhóm; khối đồng ý điều khoản hiện mỗi khi có văn bản hoặc mục đích
- Hàm `user_info`:
  - Bỏ `$group_lists`, `$group_id` khỏi global
  - Bỏ các phần chạy khi có hằng `ACCESS_EDITUS`, `ACCESS_PASSUS` (các hằng này không còn): link form sửa thông tin luôn là op `editinfo`, ô mật khẩu cũ hiện khi tài khoản đã có mật khẩu, link tải tệp của trường tùy biến không nối `groupid`, `userid`
  - Bỏ liên kết quay lại trang quản lý nhóm (key `return_group_manage`)
  - Ở tab nhóm, bỏ liên kết Quản lý nhóm hiện cho trưởng nhóm
- Hàm `user_welcome`: bỏ phần hiển thị số nhóm đang quản lý và link tới op `groups`, `$user_info['group_manage']` không còn
- Xóa các hàm `user_groups`, `user_groups_list_users`, `user_groups_getuserid`, `user_groups_getuserid_result`, `user_groups_edit`, `user_groups_inform`

**Template module users**
- Xóa các tệp `groups.tpl`, `groups_edit.tpl`, `groups_getuserid.tpl`, `groups_getuserid_result.tpl`, `groups_inform.tpl`, `groups_users.tpl`
- Template sửa thông tin (info): bỏ liên kết quay lại trang quản lý nhóm ở các form, bỏ liên kết Quản lý nhóm ở tab nhóm
- Template trang thành viên (userinfo): bỏ dòng Số nhóm quản lý

**JS của module users (users.js)**
- Bỏ đoạn xử lý trang quản lý nhóm: duyệt, từ chối, loại, xóa thành viên, thêm thành viên, kích hoạt tài khoản chờ, nạp danh sách thông báo của nhóm

Giao diện riêng sửa module inform như sau:
- `themes/ten_theme/modules/inform/theme.php`: xóa các hàm `getlist_theme`, `notifications_manager_theme`, `notification_action_theme`
- Xóa các tệp `themes/ten_theme/modules/inform/notifications_manager.tpl`, `notification_action.tpl`, `notifications_list.tpl` và `themes/ten_theme/js/inform-manager.js`

Các key ngôn ngữ đã xóa, giao diện riêng có dùng thì bỏ:
- Module users: `STT`, `UserNotInGroup`, `actived_users`, `add_users`, `addusers`, `choiceUserID`, `del_user_err`, `error_users_not_found`, `group_desc`, `group_edit`, `group_edit_saved`, `group_manage`, `group_manage_count`, `group_manage_list`, `group_title_empty`, `info_user`, `min_search`, `no_premission`, `no_premission_leader`, `no_premission_pass`, `not_del_leader`, `not_del_user`, `not_exclude_leader`, `note_remove_leader`, `return_group_manage`
- Module inform: `after_1_day`, `after_2_days`, `after_7_days`, `after_10_days`, `after_15_days`, `after_30_days`, `group_not_defined`, `not_group_manager`, `to_be_removed`, `to_group_all`

**Thay đổi các module bên ngoài cần tuân theo**
- Bỏ các chỗ gọi hàm `nv_del_user()` của module users, hàm này đã xóa
- Bỏ các chỗ dùng hằng `Emails::ADDED_BY_LEADER`, `Emails::GROUP_JOIN`, `Emails::OAUTH_LEADER_ADD`, `Emails::OAUTH_LEADER_DEL` của module users
- Bỏ các chỗ gọi API `InformGroupAction`, `InformGroupGetInfo`, `InformGroupGetList` của module inform

## 23/12/2026 Chuyển Điều khoản sử dụng, Chính sách bảo mật về module users, bỏ module siteterms
Xem https://github.com/nukeviet/nukeviet/commit/0387cebdddccb41c7e33504fed990005022b314d và https://github.com/nukeviet/nukeviet/commit/6a1856806688ef55fe191e1b0134a2a28a6ebe14

**Cập nhật CSDL**

Chạy SQL trước khi đưa code lên. Phần 1 chạy một lần.

```sql
CREATE TABLE IF NOT EXISTS nv5_users_consent (
    id smallint(5) unsigned NOT NULL AUTO_INCREMENT,
    code varchar(50) NOT NULL DEFAULT '' COMMENT 'terms, privacy là hai văn bản; mã khác là mục đích xử lý dữ liệu',
    is_required tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'Mục đích bắt buộc nằm trong ô đồng ý chung',
    weight smallint(5) unsigned NOT NULL DEFAULT '0',
    status tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '0: ẩn, 1: hiển thị',
    version_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'ID phiên bản hiện hành, 0 là chưa phát hành',
    add_time int(11) unsigned NOT NULL DEFAULT '0',
    edit_time int(11) unsigned NOT NULL DEFAULT '0',
    PRIMARY KEY (id),
    UNIQUE KEY code (code)
) ENGINE=InnoDB COMMENT 'Các mục xin đồng ý';

CREATE TABLE IF NOT EXISTS nv5_users_consent_version (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    consent_id smallint(5) unsigned NOT NULL DEFAULT '0',
    code varchar(50) NOT NULL DEFAULT '',
    version smallint(5) unsigned NOT NULL DEFAULT '0' COMMENT 'Số thứ tự phiên bản trong từng mục',
    version_name varchar(30) NOT NULL DEFAULT '' COMMENT 'Tên phiên bản do admin nhập, ví dụ v1.0',
    is_required tinyint(1) unsigned NOT NULL DEFAULT '0',
    publish_time int(11) unsigned NOT NULL DEFAULT '0',
    admin_id mediumint(8) unsigned NOT NULL DEFAULT '0',
    PRIMARY KEY (id),
    UNIQUE KEY consent_version (consent_id, version),
    UNIQUE KEY version_name (consent_id, version_name),
    KEY code (code)
) ENGINE=InnoDB COMMENT 'Phiên bản đã phát hành của các mục xin đồng ý';

CREATE TABLE IF NOT EXISTS nv5_users_consent_log (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    userid mediumint(8) unsigned NOT NULL DEFAULT '0',
    version_id int(11) unsigned NOT NULL DEFAULT '0',
    lang char(2) NOT NULL DEFAULT '' COMMENT 'Ngôn ngữ của bản dịch người dùng đã đọc',
    action tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '1: đồng ý, 0: rút lại',
    source varchar(50) NOT NULL DEFAULT '' COMMENT 'Nơi ghi nhận, ví dụ register',
    ip varchar(45) NOT NULL DEFAULT '',
    add_time int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Thời điểm người dùng thao tác',
    PRIMARY KEY (id),
    KEY userid (userid),
    KEY version_id (version_id)
) ENGINE=InnoDB COMMENT 'Nhật ký đồng ý của người dùng';

ALTER TABLE nv5_users_reg ADD consent_info text NULL DEFAULT NULL COMMENT 'Các phiên bản đã đồng ý khi đăng ký, ghi vào nhật ký đồng ý khi kích hoạt' AFTER openid_info;

INSERT INTO nv5_users_consent (code, is_required, weight, status, version_id, add_time, edit_time) VALUES
('terms', 1, 0, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('privacy', 1, 0, 1, 0, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());
```

Phần 2 chạy cho từng ngôn ngữ, ví dụ dưới đây cho tiếng Việt. Ngôn ngữ khác thì thay `vi` ở `vi_title`, `vi_content`, `siteterms_vi`, `nv5_vi_siteterms` và đổi tiêu đề `Điều khoản sử dụng` theo ngôn ngữ đó.

Vào module siteterms hoặc module tương đương, tìm bài viết có alias = `privacy` nếu nó không phải để thay vào SQL bên dưới.

```sql
ALTER TABLE nv5_users_consent ADD vi_title varchar(250) NOT NULL DEFAULT '', ADD vi_content mediumtext NULL DEFAULT NULL;
ALTER TABLE nv5_users_consent_version ADD vi_title varchar(250) NOT NULL DEFAULT '', ADD vi_content mediumtext NULL DEFAULT NULL;

-- Điều khoản sử dụng lấy từ Quy định đăng ký cũ
UPDATE nv5_users_consent c, nv5_users_config cf SET c.vi_title = 'Điều khoản sử dụng', c.vi_content = cf.content
WHERE c.code = 'terms' AND cf.config = 'siteterms_vi';

-- Chính sách bảo mật lấy từ bài viết alias privacy của module siteterms. Không có bảng nv5_vi_siteterms thì bỏ câu này
UPDATE nv5_users_consent c, nv5_vi_siteterms s SET c.vi_title = s.title, c.vi_content = s.bodytext
WHERE c.code = 'privacy' AND s.alias = 'privacy';

DELETE FROM nv5_users_config WHERE config = 'siteterms_vi';
```

Phần 3 chạy một lần sau khi xong phần 2 của mọi ngôn ngữ. Site có nhiều ngôn ngữ thì thêm cặp cột `{lang}_title`, `{lang}_content` của các ngôn ngữ đó vào cả hai danh sách cột của câu INSERT.

```sql
-- Phát hành phiên bản v1.0
INSERT INTO nv5_users_consent_version (consent_id, code, version, version_name, is_required, publish_time, admin_id, vi_title, vi_content)
SELECT id, code, 1, 'v1.0', is_required, UNIX_TIMESTAMP(), 0, vi_title, vi_content
FROM nv5_users_consent WHERE version_id = 0 AND code IN ('terms', 'privacy');

UPDATE nv5_users_consent c INNER JOIN nv5_users_consent_version v ON v.consent_id = c.id AND v.version = 1
SET c.version_id = v.id WHERE c.version_id = 0 AND c.code IN ('terms', 'privacy');
```

Sau khi đưa code lên:
1. Vào Quản trị > Quản lý module, mở danh sách function của module users. Hệ thống tự thêm hai function `terms`, `privacy`
2. Vào Quản trị > Quản lý giao diện, thiết lập layout, lưu lại cho function `terms`, `privacy` của users
3. Vào Quản trị > Quản lý giao diện > Quản lý block, sửa block Copyright, đổi đường dẫn Điều khoản sử dụng thành `/index.php?language=vi&nv=users&op=terms`, ngôn ngữ khác thì thay `vi`. Nếu đã đổi alias của function `terms` thì thay `terms` bằng alias đó

Thực hiện 3 việc trên cho tất cả các ngôn ngữ. Sau đó vào quản trị module users, mục Điều khoản và đồng ý, rà lại nội dung hai văn bản ở tab của từng ngôn ngữ, thêm các mục đích xử lý dữ liệu nếu cần, bấm Lưu

**Cập nhật giao diện**

Giao diện riêng có ghi đè module users sửa như sau:

**theme.php của module users (`themes/ten_theme/modules/users/theme.php`)**
- Hàm `user_register`: thêm tham số thứ bảy `$consent_items` (các văn bản và mục đích đã phát hành, khóa là mã). Từ đó tạo hai danh sách truyền ra template:
  - Văn bản: các phần tử có mã `terms`, `privacy`. Mỗi phần tử gồm `code`, `title` và `link` tới trang công khai của văn bản, phần op của link lấy `$module_info['alias'][code]`
  - Mục đích không bắt buộc: các phần tử còn lại có `is_required` rỗng. Mỗi phần tử gồm `code`, `title` và `link` tới trang Chính sách bảo mật kèm `#purpose-<code>`
- Thêm hàm `user_consent_page(array $item, array $purposes, array $other, bool $popup = false)` dựng trang văn bản từ template mới ở dưới. Tham khảo hàm cùng tên ở `modules/users/theme.php`
  - `$item`: văn bản đang xem, gồm `title`, `content`, `publish_time`
  - `$purposes`: các mục đích (chỉ có ở Chính sách bảo mật), khóa là mã, mỗi mục gồm `title`, `content`, `is_required`, `publish_time`
  - `$other`: `title`, `link` của văn bản còn lại, có thể rỗng
  - `$popup`: hiển thị trong popup ở form đăng ký
  - Ngày cập nhật hiển thị là `publish_time` lớn nhất của văn bản và các mục đích
- Hàm `user_security_privacy`: thêm tham số thứ ba `$array_consents` rồi truyền ra template. Mỗi phần tử gồm `code`, `title`, `link` (trang văn bản, hoặc trang Chính sách bảo mật kèm `#purpose-<code>` với mục đích), `required` (văn bản hoặc mục đích bắt buộc), `agreed` (đã đồng ý phiên bản hiện hành)

**Template trang Bảo mật và Quyền riêng tư (security_privacy.tpl)**
- Thêm phần Đồng ý xử lý dữ liệu khi có phần tử: tiêu đề (key `consent_my`), dòng giới thiệu (key `consent_my_explain`), danh sách các phần tử
- Mỗi phần tử gồm link tới `link` với tiêu đề `title`, chữ Bắt buộc hoặc Không bắt buộc (key `consent_required`, `consent_optional`)
- Phần tử `required`: hiện trạng thái Đã đồng ý hoặc Chưa đồng ý bản hiện hành (key `consent_agreed`, `consent_notagreed`)
- Phần tử không bắt buộc: một công tắc có `data-toggle="usersConsentToggle"`, `data-code` là mã, bật sẵn khi `agreed`
- Cuối danh sách thêm dòng hướng dẫn rút lại mục bắt buộc (key `consent_withdraw_required`, tham số là link trang xóa tài khoản)

**Template trang văn bản (tệp mới, default dùng consent_page.tpl)**
- Tiêu đề văn bản, bỏ khi hiển thị trong popup
- Dòng "Cập nhật lần cuối" theo ngày ở trên (key ngôn ngữ `consent_updated`)
- Nội dung văn bản
- Có mục đích thì thêm phần Phụ lục (key `consent_appendix`). Mỗi mục đích nằm trong phần tử có `id="purpose-<mã>"`, gồm tiêu đề kèm chữ Bắt buộc hoặc Không bắt buộc (key `consent_required`, `consent_optional`) và nội dung
- Có văn bản còn lại thì thêm liên kết sang văn bản đó

**Template form đăng ký (register_form.tpl)**
- Ô đồng ý `agreecheck`: nhãn ghi `accept2` rồi liệt kê các văn bản, nối bằng key `consent_and`. Mỗi văn bản là một link có `data-toggle="usageTermsShow"`, `data-code` là mã, `data-title` là tiêu đề. Chỉ hiện ô này khi có văn bản
- Mỗi mục đích không bắt buộc thêm một ô `consent[]`, giá trị là mã, không tích sẵn, kèm link xem chi tiết (key `consent_detail`) cùng các thuộc tính `data-toggle`, `data-code`, `data-title` như trên
- Không có văn bản và mục đích nào thì ẩn cả khối đồng ý
- Bỏ dùng key ngôn ngữ `usage_terms` (đã xóa)

**JS của module users (users.js)**
- Ajax mở popup khi bấm link `usageTermsShow`: gửi POST tới `action` của form đăng ký (thêm `nocache`, nối bằng `?` hoặc `&` tùy action đã có `?` chưa), dữ liệu `get_consent` giá trị `1` và `code` lấy từ `data-code`, thay cho `get_usage_terms=1`. Kết quả trả về là HTML
- Khi bật, tắt công tắc `usersConsentToggle`: gửi POST tới trang Bảo mật và Quyền riêng tư gồm `checkss` (lấy từ `data-checkss` của khối trang), `consent_code` lấy từ `data-code`, `consent_action` là `1` khi bật, `0` khi tắt. Kết quả JSON có `status`, `mess`; `status` khác `ok` thì trả công tắc về trạng thái cũ

Giao diện riêng có thông báo cookie hoặc block copyright sửa như sau:

**theme.php của giao diện (`themes/ten_theme/theme.php`)**
- Hàm `nv_site_theme`: tạo link tới trang Chính sách bảo mật của module users rồi truyền ra template layout. Link có dạng `index.php?language=<ngôn ngữ>&nv=users&op=<alias>`, `<alias>` lấy `$site_mods['users']['alias']['privacy']`, không có thì dùng `privacy`. Tham khảo biến `COOKIE_NOTICE_URL` ở `themes/default/theme.php`

**Template layout có thông báo cookie (default dùng layout/footer_extended.tpl)**
- Key ngôn ngữ `cookie_notice` nhận link ở trên, thay cho link cũ tới `nv=siteterms&op=privacy`

**Block copyright (`themes/ten_theme/blocks/global.copyright.*`)**
- Giá trị mặc định của `siteterms_url` trong tệp `.json` (hoặc `.ini`) đổi thành `/index.php?language=vi&nv=users&op=terms`

## 15/12/2026 Thêm cấu hình bật tắt ghi thống kê cho API Role
```sql
ALTER TABLE nv5_api_role ADD stat_access TINYINT(1) NOT NULL DEFAULT '1' AFTER flood_rules;
```

## 04/12/2026 Đổi cách kiểm tra CSRF bình chọn module voting
Xem https://github.com/nukeviet/nukeviet/commit/6a3d214abd499fcc6785a2879c830d8a2e0aca60

Giao diện riêng sửa như sau:

**PHP block bình chọn (`themes/ten_theme/modules/voting/global.voting.php`)**
- Phần tử `checkss` của dữ liệu bình chọn truyền ra template tạo bằng `csrf_create($module . '_' . $current_voting['vid'])` thay cho `md5(... NV_CHECK_SESSION)`

## 04/12/2026 Đổi cách kiểm tra CSRF form đăng nhập và đăng nhập passkey module users
Xem https://github.com/nukeviet/nukeviet/commit/677b689a74f2222e0621e0e6b7828d61f844bcb1

Giao diện riêng sửa như sau:

**theme.php của module users (`themes/ten_theme/modules/users/theme.php`)**
- Hàm `user_login`: thêm global `$csrf_key`, token truyền ra template (`CSRF`) tạo bằng `csrf_create($csrf_key)` thay cho `md5(NV_CHECK_SESSION . ...)`

## 04/12/2026 Đổi cách kiểm tra CSRF báo lỗi, đánh giá, gửi bài cho bạn module news
Xem https://github.com/nukeviet/nukeviet/commit/004e7312d2ee379a83260584a1c538e523ca75a4

Giao diện riêng sửa như sau:

**JS của module news (news.js)**
- Ajax mở form gửi bài cho bạn (`newsSendMailModal`): không ép kiểu dữ liệu trả về là HTML. Kết quả trả về là đối tượng JSON thì hiển thị `mess` báo lỗi và không mở form

## 04/12/2026 Đổi cách kiểm tra CSRF thích, xóa bình luận module comment
Xem https://github.com/nukeviet/nukeviet/commit/74b3fe2b784e21c9627141363069df21b3ffc39e

**Module riêng có gọi hàm `nv_comment_get_reply()`**
- Tham số thứ ba truyền token tạo bằng `csrf_create('comment_action')` thay cho `NV_CHECK_SESSION`

## 04/12/2026 Đổi cách kiểm tra CSRF tham số nv_header trang đăng nhập module users
Xem https://github.com/nukeviet/nukeviet/commit/53f1216c501b869af520010500fdac28e609cf31

Giao diện hoặc module riêng có mở trang đăng nhập dạng rút gọn (không header, footer) sửa như sau:

**PHP tạo link hoặc form mở trang đăng nhập**
- Giá trị tham số `nv_header` tạo bằng `csrf_create('nv_header')` thay cho `NV_CHECK_SESSION`

## 04/12/2026 Đổi cách kiểm tra CSRF trang quản lý và trang thiết lập module two-step-verification
Xem https://github.com/nukeviet/nukeviet/commit/9e59cb7ac614a20299aaa87b62814d1be4ecd34e

Giao diện riêng sửa như sau:

**theme.php của module two-step-verification (`themes/ten_theme/modules/two-step-verification/theme.php`)**
- Hàm `nv_theme_info_2step` và `nv_theme_config_2step`: thêm global `$csrf_key`, tạo token bằng `csrf_create($csrf_key)` và truyền ra template

**Template trang quản lý xác thực hai bước (main.tpl)**
- Ô chọn phương thức xác thực ưu tiên, nút tạo lại mã dự phòng, nút tắt xác thực hai bước: bỏ thuộc tính chứa `NV_CHECK_SESSION` (`data-checkss`, `data-tokend`), thêm thuộc tính `data-checkss` chứa token trên

**Template form thiết lập ứng dụng xác thực (form-setup-app.tpl, dùng chung cho trang quản lý và trang thiết lập)**
- Input ẩn `checkss` lấy giá trị token trên thay cho `NV_CHECK_SESSION`

**JS của module (two-step-verification.js)**
- Ajax tắt xác thực hai bước gửi `turnoff2step` giá trị `1` và `checkss` thay cho `tokend`
- Ajax tạo lại mã dự phòng gửi `changecode2step` giá trị `1` và `checkss` thay cho `tokend`
- Ajax đổi phương thức xác thực ưu tiên gửi `change_preferred_2fa` giá trị `1` và `checkss` chứa token

## 04/12/2026 Đổi cách kiểm tra CSRF trang xác nhận mật khẩu module two-step-verification
Xem https://github.com/nukeviet/nukeviet/commit/850f32018b2a3274a3a9dfc0151981f5978ac7ff

Giao diện riêng sửa như sau:

**theme.php của module two-step-verification (`themes/ten_theme/modules/two-step-verification/theme.php`)**
- Hàm `nv_theme_confirm_password`: thêm global `$csrf_key`, tạo token bằng `csrf_create($csrf_key)` và truyền ra template

**Template form xác nhận mật khẩu (confirm_password.tpl)**
- Input ẩn `checkss` lấy giá trị token trên thay cho `NV_CHECK_SESSION`

## 04/12/2026 Đổi cách kiểm tra CSRF giọng đọc module news
Xem https://github.com/nukeviet/nukeviet/commit/60564fe3e028aee863dadd856087aa6268e217d2

Giao diện riêng sửa như sau:

**theme.php của module news (`themes/ten_theme/modules/news/theme.php`)**
- Hàm `detail_theme`: tạo token bằng `csrf_create($module_name . '_voice')` và truyền ra template trang chi tiết bài viết

**Template trang chi tiết bài viết (detail.tpl)**
- Nút chọn giọng đọc và ô bật/tắt tự phát: bỏ thuộc tính `data-tokend` chứa `NV_CHECK_SESSION`, thêm thuộc tính `data-checkss` chứa token trên

**JS của module news (news.js)**
- Ajax chọn giọng đọc gửi `setDefaultVoice` giá trị `1`, `id` và `checkss` lấy từ `data-checkss` của nút
- Ajax bật/tắt tự phát gửi `setAutoPlayVoice` giá trị `1` và `checkss` lấy từ `data-checkss` của ô
- Kết quả trả về của hai ajax trên có `status`, khác `OK` thì hiển thị `mess` báo lỗi và không đổi trạng thái giao diện

## 04/12/2026 Đổi cách kiểm tra CSRF module contact
Xem https://github.com/nukeviet/nukeviet/commit/5eec23ed15dd7465027099412789fd5466a156a0

Giao diện riêng sửa như sau:

**PHP block form liên hệ nhanh (`themes/ten_theme/modules/contact/global.contact_form.php`)**
- Bỏ biến `REQUEST_FORM` truyền ra template
- Tạo token bằng `csrf_create($block_config['module'] . '_request_form')` và truyền ra template

**Template block form liên hệ nhanh (block.contact_form.tpl)**
- Input ẩn `checkss` lấy giá trị token trên thay cho `NV_CHECK_SESSION`
- Xóa input ẩn `request_form`

## 04/12/2026 Đổi cách kiểm tra CSRF ở trang thiết lập giao diện (config.php của theme)
Xem https://github.com/nukeviet/nukeviet/commit/663371f8cf3deae102c965ef861172881aaac288

Giao diện riêng có tệp `themes/ten_theme/config.php` sửa như sau:

**config.php**
- Điều kiện lưu thiết lập: kiểm tra token bằng `csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)` thay cho so sánh với `NV_CHECK_SESSION`
- Tạo token bằng `csrf_create($csrf_key)` và truyền ra template form thiết lập

**Template form thiết lập (config.tpl)**
- Input ẩn `checkss` lấy giá trị token trên thay cho `NV_CHECK_SESSION`

## 04/12/2026 Đổi cách kiểm tra CSRF khi chọn giao diện (nv-choose-theme)
Xem https://github.com/nukeviet/nukeviet/commit/df452314e157e56ac502dc0700c2ce44636b04b8

Giao diện riêng có chức năng cho thành viên tự chọn giao diện sửa như sau:

**PHP tạo ô chọn giao diện (block trong `themes/ten_theme/blocks/` hoặc `theme.php` của giao diện)**
- Tạo token bằng `csrf_create('nv-choose-theme')` thay cho `NV_CHECK_SESSION` và truyền ra template

**Template và JS ô chọn giao diện**
- Ajax gửi đến `nv=nv-choose-theme` gửi token bằng tham số `checkss` thay cho `tokend`
- Tham số `theme` và `checkss` gửi bằng POST

## 04/12/2026 Cải tiến các tính năng CSRF module inform
Xem https://github.com/nukeviet/nukeviet/commit/b10f5d7d6914d2072a07e5dd3b5310f8aa2539dd

Tham số CSRF gửi lên của module inform đổi tên từ `_csrf` thành `checkss`. Giao diện riêng sửa như sau:

**Block thông báo (global.inform)**
- Biến token truyền ra giao diện đổi từ `CSRF` thành `CHECKSS`
- Ajax đếm thông báo (`__checkInform` gửi đến sload.php) gửi token bằng tham số `checkss` thay cho `_csrf`
- Kết quả trả về của ajax đó nếu có `checkss` thì thay token đang lưu bằng giá trị mới, các ajax sau dùng token mới
- Ajax đổi trạng thái thông báo (`setStatus`) gửi kèm tham số `checkss`

**Trang danh sách thông báo (main)**
- Hàm `main_theme` thêm global `$_csrf_key`, tạo token bằng `csrf_create($_csrf_key)` và truyền ra giao diện với tên `CHECKSS`
- Ajax đổi trạng thái thông báo (`setStatus`) gửi kèm tham số `checkss` lấy từ token trên

**Trang quản lý thông báo của nhóm (notifications_manager, notification_action)**
- Form thêm/sửa thông báo: trường ẩn token đổi `name` từ `_csrf` thành `checkss`
- Ajax xóa thông báo gửi token bằng tham số `checkss` thay cho `_csrf`

## 03/12/2026 Thêm csrf cho users:openid login
Xem https://github.com/nukeviet/nukeviet/commit/50477b26b609cb44e79d4d5efd7c58718d396729
- theme.php global `$csrf_key` và assign ra
- tpl thêm input `<input type="hidden" name="checkss" value="{$CHECKSS}">` (lưu ý có 3 vị trí cho 3 form khác nhau)

## 03/12/2026 Thêm csrf cho banners:addads
Xem https://github.com/nukeviet/nukeviet/commit/8f769487454c4d7fabc1a4403da35bb6d77bdbbe
- theme.php global `$csrf_key` và assign ra
- tpl thêm input `<input type="hidden" name="checkss" value="{$CHECKSS}">`

## 30/11/2026 Thêm cấu hình bật tắt thư viện GeoIP
```sql
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'geoip_data', '0');
```
Vào dọn dẹp hệ thống để build lại config_global.php

## 03/11/2026 Chỉnh sửa logo trong email
```sql
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('vi', 'global', 'mail_logo', '');
```
Có tiếng Anh thì chạy thêm
```sql
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('en', 'global', 'mail_logo', '');
```
Nếu cấu hình => Cấu hình site của bạn đang để logo của site không phải một trong 3 định dạng PNG, JPG, GIF thì vào cấu hình => Cấu hình gửi email chọn "Logo trong email" cho tiếng Việt + Tiếng Anh riêng.

Mở themes/ten_theme/theme.php tìm hàm `nv_mailHTML` nếu trong đó Xtemplate dẫn đến default thì sửa default thành tên giao diện của bạn

## 15/10/2026 Thêm chức năng link đến chuyên mục ở các dòng rss

Tính năng này phụ thuộc gần như hoàn toàn vào các module thứ 3 và giao diện riêng (nếu không dùng giao diện mặc định)

**Đối với giao diện**

Mở `themes/ten_theme/modules/feeds/theme.php`:

1. Trong hàm `nv_get_rss_link`, tìm đoạn
    ```php
    '<div class="item"><span>' . $mod_info['custom_title'] . '</span>
    ```
    Sửa thành
    ```php
    '<div class="item"><a href="' . NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod_name . '">' . $mod_info['custom_title'] . '</a>
    ```
2. Cũng trong hàm đó, tìm đoạn
    ```php
    '<div class="item"><span>' . $value['title'] . '</span>
    ```
    Sửa thành
    ```php
    '<div class="item">' . (empty($value['url']) ? '<span>' . $value['title'] . '</span>' : '<a href="' . $value['url'] . '">' . $value['title'] . '</a>') . '
    ```

**Đối với các module khác**

Module có tệp `modules/ten-module/rssdata.php` thì thêm key `url` (link đến trang chuyên mục) cho mỗi phần tử của `$rssarray`. Ví dụ module news:
```php
foreach ($list as $value) {
    $value['link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod_name . '&amp;' . NV_OP_VARIABLE . '=' . $mod_info['alias']['rss'] . '/' . $value['alias'];
    $value['url'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod_name . '&amp;' . NV_OP_VARIABLE . '=' . $value['alias'];
    $rssarray[] = $value;
}
```

Phần tử không có `url` thì tiêu đề hiển thị như cũ, không có link.

## 15/10/2026 Thêm chức năng gom nhóm menu trái trong quản trị
```sql
-- Tiếng Việt
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('vi', 'global', 'admin_menu_groups', '');
-- Tiếng Anh
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('en', 'global', 'admin_menu_groups', '');
```

## 14/10/2026 Cập nhật thống nhất định dạng ngày tháng
Xem https://github.com/nukeviet/nukeviet/commit/1fbc4aa2cbe1633a0179bb39d4bc04f7deb1d5b5
- Cập nhật tệp themes/ten_theme/js/inform-manager.js

## 10/10/2026 Xóa giao diện admin_default và default cũ
Đọc kỹ và làm theo hướng dẫn tại đây: https://github.com/nukeviet/nukeviet/blob/nukeviet5.0/docs/CHANGE-2026.md#10102026-x%C3%B3a-giao-di%E1%BB%87n-admin_default-v%C3%A0-default-c%C5%A9

## 10/10/2026 Xóa giao diện mobile_default khỏi bản cài đặt mặc định
Trước khi trộn core, hãy chạy SQL sau để kiểm tra bạn có đang dùng giao diện mobile_default hay không
```sql
SELECT lang, config_name, config_value
FROM nv5_config
WHERE module = 'global'
  AND config_name IN ('mobile_theme', 'preview_theme', 'user_allowed_theme')
  AND config_value LIKE '%mobile_default%';

-- Nếu có tiếng Anh thì chạy thêm cho tiếng Anh
SELECT title, custom_title, mobile
FROM nv5_vi_modules
WHERE mobile = 'mobile_default';
```
Nếu có hãy xem xét đổi giao diện khác nếu được, nếu vẫn muốn giữ lại hãy sao chép themes/mobile_default cất, sau khi trộn core hãy khôi phục lại.  
Nếu quyết định xóa giao diện này, upload code xong rồi chạy SQL:
```sql
DELETE FROM nv5_extension_files WHERE type = 'theme' AND title = 'mobile_default';
DELETE FROM nv5_setup_extensions WHERE type = 'theme' AND title = 'mobile_default';
```

## 09/10/2026 Cải tiến chức năng chống dò mật khẩu
```sql
CREATE TABLE IF NOT EXISTS nv5_users_login_attempts (
    keyname varchar(64) NOT NULL COMMENT 'Khóa đếm: u + userid hoặc n + md5 tên đăng nhập không tồn tại',
    count smallint(5) unsigned NOT NULL DEFAULT '0' COMMENT 'Số lần đăng nhập sai',
    starttime int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Thời điểm bắt đầu cửa sổ đếm',
    lasttime int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Thời điểm sai gần nhất',
    PRIMARY KEY (keyname),
    KEY lasttime (lasttime)
) ENGINE=InnoDB COMMENT 'Đếm số lần đăng nhập sai theo tài khoản, độc lập với IP';
```
Xem https://github.com/nukeviet/nukeviet/commit/8da699aacbf9b1dab721d3baf32db2c6701e25db
- themes/ten_theme/js/users.js trong hàm `login_validForm` thêm và sửa một số đoạn

## 06/10/2026 Xóa bỏ module Zalo
Xóa plugin zalo_webhook trong quản trị trước khi thực hiện thay đổi về code.

```sql
DROP TABLE IF EXISTS nv5_zalo_article, nv5_zalo_conversation, nv5_zalo_followers,
    nv5_zalo_settings, nv5_zalo_tags, nv5_zalo_tags_follower, nv5_zalo_template,
    nv5_zalo_upload, nv5_zalo_video;
DELETE FROM nv5_config WHERE module = 'zalo';
DELETE FROM nv5_config WHERE config_name IN ('zaloOASecretKey', 'zaloWebhookIPs', 'check_zaloip_expired');
DELETE FROM nv5_setup_extensions WHERE type = 'module' AND title = 'zalo';
DELETE FROM nv5_upload_file WHERE did IN (SELECT did FROM nv5_upload_dir WHERE dirname = 'uploads/zalo' OR dirname LIKE 'uploads/zalo/%');
DELETE FROM nv5_upload_dir WHERE dirname = 'uploads/zalo' OR dirname LIKE 'uploads/zalo/%';

-- Theo ngôn ngữ
DELETE FROM nv5_vi_blocks_weight WHERE bid IN (SELECT bid FROM nv5_vi_blocks_groups WHERE module = 'zalo');
DELETE FROM nv5_vi_blocks_groups WHERE module = 'zalo';
DELETE FROM nv5_vi_modthemes WHERE func_id IN (SELECT func_id FROM nv5_vi_modfuncs WHERE in_module = 'zalo');
DELETE FROM nv5_vi_modfuncs WHERE in_module = 'zalo';
DELETE FROM nv5_vi_modblocks WHERE module_name = 'zalo';
DELETE FROM nv5_vi_modules WHERE title = 'zalo';
```

Tìm trong khu vực quản lý plugin nếu có plugin nào dùng `zalo_webhook` thì đổi thành khu vực `sector2`

## 05/10/2026 Giao diện mới cho các block menu
- Chép themes/default/modules/menu/menu_blocks.php sang giao diện của bạn 
- Tìm trong thư mục themes/ten_theme/modules/menu/ từ khóa `menu_blocks.php` được dòng dạng như
```php
    require_once NV_ROOTDIR . '/modules/menu/menu_blocks.php';
```
Đổi thành
```php
    require_once pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME) . '/menu_blocks.php';
``` 

## 05/10/2026 Xóa block news module.block_content.php
Chạy SQL
```sql
-- Site tiếng Việt
SELECT * FROM `nv5_vi_blocks_groups` WHERE file_name='module.block_content.php';
-- Site tiếng Anh
SELECT * FROM `nv5_en_blocks_groups` WHERE file_name='module.block_content.php';
-- Nếu có ngôn ngữ khác chạy tiếp SQL tương tự bên trên
```
Khi có dòng nào thì cần chuyển block đó sang cơ chế khác ví dụ block menu site.     
Xóa trên giao diện của bạn
- themes/ten_theme/modules/news/block_content.tpl
- themes/ten_theme/modules/news/module.block_content.json
- themes/ten_theme/modules/news/module.block_content.php

## 05/10/2026 Tách mục lục bài viết ra tệp tpl
Xem https://github.com/nukeviet/nukeviet/commit/60654a3d96c02f95e4664584aabde365be460ba1
- Chép tệp themes/default/modules/news/detail_heading_btns.tpl sang giao diện của bạn
- themes/default/modules/news/theme.php copy hàm `theme_detail_heading_btns` từ default sang

## 02/10/2026 Thay đổi module comment
**Cập nhật giao diện:**
Xem https://github.com/nukeviet/nukeviet/commit/883a27b9c6251a980da83448adb72e9a40ea8280   
- themes/ten_theme/js/comment.js hàm `commentDelete`, `nv_commment_reload`, `nv_comment_sort_change` liên quan bỏ đi biến allowed và checkss
- themes/ten_theme/modules/comment/main.tpl
- themes/ten_theme/modules/comment/tpl.php

**Thay đổi các module bên ngoài cần tuân theo**
- Thêm modules/ten_module/Shared/Comment.php mục đích là implements ICommentable, nhận `$moduleName, $area, $id` và xử lý để trả về null (nếu không có quyền) hoặc string (chuỗi các nhóm được xem). Tham khảo của module page https://github.com/nukeviet/nukeviet/commit/883a27b9c6251a980da83448adb72e9a40ea8280#diff-e68dd6390d9ed0a84f6b3b80410fec65f2857434b7cc18a1326f004f328188b8
- Đoạn gọi comment sửa lại như ở đây https://github.com/nukeviet/nukeviet/blob/883a27b9c6251a980da83448adb72e9a40ea8280/src/modules/page/funcs/main.php#L159-L167

## 01/10/2026 Cập nhật giao diện các nút chia sẻ mạng xã hội
Xem https://github.com/nukeviet/nukeviet/commit/93eed47a1e9a5768eaac2518942f7ad3bfbc478b  

Xem cập nhật như ở đây https://github.com/nukeviet/nukeviet/wiki/Ghi-ch%C3%BA-ph%C3%A1t-tri%E1%BB%83n-NukeViet-4.5#s%E1%BB%ADa-c%C3%A1c-n%C3%BAt-chia-s%E1%BA%BB-m%E1%BA%A1ng-x%C3%A3-h%E1%BB%99i

## 29/09/2026 Cập nhật giao diện gửi mail bài viết module news
- Mở themes/ten_theme/modules/news/theme.php tìm hàm `sendmail_themme` đổi tên thành `sendmail_theme`
- Mở themes/ten_theme/modules/news/theme.php trong hàm `theme_report` tìm sửa default thành ten_theme
- Mở themes/ten_theme/modules/news/report.tpl ngay dòng số 2, sửa default thành ten_theme

## 29/09/2026 Cập nhật giao diện tìm kiếm module news
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/e0c37c4b58c82011727eaa5fba361f3b2f9c066a).
- themes/ten_theme/modules/news/theme.php hàm `search_result_theme` liên quan việc bỏ tham số `$per_pages, $page`, bổ sung tham số `$generate_page` và sửa đoạn `if ($numRecord > $per_pages) {`

## 29/09/2026 Cải tiến chức năng in và lưu bài viết module news
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/e0b3274ec435a692071436d0f2d89ed89518e3f0).
- themes/ten_theme/css/news.print.css chép từ giao diện default sang 
- themes/ten_theme/modules/news/savefile.tpl chép từ giao diện default sang
- themes/ten_theme/modules/news/theme.php bổ sung hàm `news_savefile` bên dưới hàm `news_print`

## 25/09/2026 Cải tiến chức năng đăng bài news ngoài site
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/a18a813d7c1c143664b20d63d04805e79d51154d).
- themes/ten_theme/js/news.js 
- themes/ten_theme/modules/news/content.tpl 

## 24/09/2026 Xóa block global.login.php vì không còn hợp thời đại
Chạy SQL
```sql
-- Site tiếng Việt
SELECT * FROM `nv5_vi_blocks_groups` WHERE file_name='global.login.php';
-- Site tiếng Anh
SELECT * FROM `nv5_en_blocks_groups` WHERE file_name='global.login.php';
-- Nếu có ngôn ngữ khác chạy tiếp SQL tương tự bên trên
```

Khi có dòng nào thì cần chuyển block đó sang block khác ví dụ global.user_button.php trước khi upload code.   
Xóa trên giao diện của bạn
- themes/ten_theme/modules/users/block.login.tpl
- themes/ten_theme/modules/users/global.login.json
- themes/ten_theme/modules/users/global.login.php

## 24/09/2026 Bổ sung CSRF cho Oauth confirm
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/8d40b98dcbc609b3ad34d5fa7a3e788a26988cc6).
- themes/ten_theme/modules/users/confirm.tpl => Bổ sung input checkss
- themes/ten_theme/modules/users/theme.php => Sửa hàm openid_account_confirm

## 15/09/2026 Xóa code thừa
- Xóa themes/ten_theme/modules/users/info_exit_redirect.tpl
- Mở themes/ten_theme/modules/users/theme.php tìm và xóa hàm `user_info_exit_redirect`

## 15/09/2026 Cải tiến chức năng quên mật khẩu
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/b9b409b5afd2f8aecdecb76a49e22b33e28bb24c). Cụ thể làm như sau:
- themes/ten_theme/js/users.js sửa hàm lostpass_validForm và bổ sung thêm 1 đoạn trên `$('body').on('submit', '[data-toggle=lostPass]', function() {`'
- themes/ten_theme/modules/users/lostpass_form.tpl bỏ input gcaptcha_session

## 22/08/2026 Cải tiến chức năng nhóm tài khoản ngoài site
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/0d947a20dc925d4042ef20b04e15d7a36d8b9386). Cụ thể làm như sau:
- themes/ten_theme/js/users.js bổ sung đoạn `if (nv_func_name == 'groups') { .....`
- Xóa themes/ten_theme/modules/users/getuserid.tpl
- Chép các tệp themes/default/modules/users/groups*.tpl sang giao diện của bạn, có 6 tệp.
- themes/ten_theme/modules/users/theme.php bổ sung các hàm `user_groups*`, cũng có 6 hàm

## 11/08/2026 Sửa lỗi đổi ảnh đại diện SSO - tiếp
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/2a16f16b3ed0d1b81d0419a81929500d16bfff2c) các tệp:
- themes/ten_theme/js/avatar.js
- themes/ten_theme/modules/users/avatar.tpl
- themes/ten_theme/modules/users/theme.php

## 11/08/2026 Sửa lỗi đổi ảnh đại diện SSO
Cập nhật avatar.js và avatar.tpl như [ở đây](https://github.com/nukeviet/nukeviet/commit/817c38977522bc6afa57770d359ed63f31719871)

## 11/08/2026 Thay đổi cơ chế đổi ảnh đại diện
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/ba386a3d85991fcd596a79283b21c049f6e4c440) có các tệp:
- themes/ten_theme/modules/users/global.user_button.php
- themes/ten_theme/modules/users/info.tpl
- themes/ten_theme/modules/users/theme.php

## 10/08/2026 Sửa lỗi load js đổi ảnh đại diện
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/bb1eec5b56c27bc79b6244e91578f8e5a7023a1a)

## 10/08/2026 Sửa lỗi avatar trong môi trường SSO
Cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/f2853475b9efcc5bc6cbebb9c96e29c1fc84bb4d) 2 tệp:
- js/avatar.js
- modules/users/avatar.tpl

## 10/08/2026 Sửa frame_ancestors và X-Frame-Options đang xung đột.
```sql
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'frame_ancestors', '0');
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'frame_ancestors_hosts', '');
```
Vào cấu hình > Cấu hình an ninh > CSP lưu lại 1 cái.

## 10/08/2026 Cập nhật trang quản lý avatar mới
Thêm `blob:` vào `img-src`. Cập nhật giao diện như [ở đây](https://github.com/nukeviet/nukeviet/commit/d6770d384561e99b7f3be2df82b8bfd7ce30e35a), các file cần cập nhật:
- css/users.css: đoạn `Upload, crop avatar` xóa và thay thế hoàn toàn bằng đoạn của default
- js/avatar.js: Chép đè tệp của default sang.
- js/users.js
- modules/users/avatar.tpl: Chép đè tệp của default sang.
- modules/users/block.user_button.tpl
- modules/users/info.tpl
- modules/users/theme.php
- modules/users/userinfo.tpl

## 08/08/2026 Cập nhật CSP hỗ trợ Store NukeViet
Thêm `nukeviet.vn` vào `img-src`, đổi `static.nukeviet.vn` thành `*.nukeviet.vn`

## 05/08/2026 Xóa bỏ hàm không an toàn
Tìm trong code `Site::unhtmlentities(` nếu có thay bằng `Sanitizer::canonicalize(`

## 03/08/2026 Sửa lỗi tải lên tệp đính kèm của trường dữ liệu tùy biến
Mở themes/ten_theme/modules/users/theme.php:  
Trong hàm `user_register` tìm:
```php
                    $xtpl->assign('CSRF', md5(NV_CHECK_SESSION . '_' . $module_name . $row['field']));
```
Sửa thành
```php
                    $xtpl->assign('CSRF', csrf_create($module_name . '_field_' . $row['field']));
```
Trong hàm `user_info` tìm:
```php
                    $xtpl->assign('CSRF', md5(NV_CHECK_SESSION . '_' . $module_name . $row['field']));
```
Sửa thành
```php
                    $xtpl->assign('CSRF', csrf_create($module_name . '_field_' . $row['field']));
```

## 30/07/2026 Bổ sung ghi log cả địa chỉ IP
```sql
ALTER TABLE `nv5_logs`
  ADD `log_ip` varchar(45) NOT NULL DEFAULT '' COMMENT 'IP người dùng sau khi xử lý proxy' AFTER `userid`,
  ADD `log_remote_addr` varchar(45) NOT NULL DEFAULT '' COMMENT 'IP kết nối trực tiếp, chỉ ghi khi khác log_ip' AFTER `log_ip`;
```

## 30/07/2026 Loại bỏ sử dụng các header không chuẩn, đã lỗi thời và các biến public không an toàn trong Ip class.
Tìm trong code:
- `NV_FORWARD_IP` nếu có thay bằng `NV_CLIENT_IP`
- `$ips::$forward_ip` nếu có thay bằng `NV_CLIENT_IP`
- `$ips::$client_ip` nếu có thay bằng `NV_CLIENT_IP`
- `$ips::nv_get_clientip()` nếu có thay bằng `NV_CLIENT_IP`
- `$ips::nv_get_forwardip()` nếu có thay bằng `NV_CLIENT_IP`

Regex để tìm tất cả `\b(?:NV_FORWARD_IP|\$ips::(?:forward_ip|client_ip|nv_get_clientip\(\)|nv_get_forwardip\(\)))`

## 29/07/2026 Cải tiến bảo mật phần trường dữ liệu tùy biến users
Vào phần tùy biến trường dữ liệu, sửa các trường dữ liệu tùy biến, những trường nào có nhập ở ô Yêu cầu kiểm tra với giá trị > Sử dụng hàm thì ghi lại toàn bộ các tên hàm, sau đó tạo biến
```php
$global_config['user_field_callbacks'] = ['ham1', 'ham2', '...'];
```
Lưu vào config.php nếu không khi sửa trường dữ liệu sau này phần sử dụng hàm này sẽ bị vô hiệu hóa.

## 27/07/2026 Chuẩn hóa json key trả về ngoài site module users
Cập nhật themes/ten_theme/js/users.js như https://github.com/nukeviet/nukeviet/commit/60ff41b8c1a8b8f31f0891effda0594ee6ba4d28#diff-e49466b97a275bf5ce47b6e5ae17426551e4204a38bbd56efa6bfa612ce6ba39   
Các hàm cần cập nhật:
- login_validForm 3 chỗ
- reg_validForm 1 chỗ
- lostpass_validForm 1 chỗ
- changemail_validForm 1 chỗ

Bản chất tìm chỗ chuyển hướng mà đọc từ `.input` thì chuyển thành `.redirect`

## 13/07/2026 Cập nhật cơ chế bảo mật news:site/content

- Cập nhật themes/theme_cua_ban/modules/news/theme.php (nếu có) như [ở đây](https://github.com/nukeviet/nukeviet/commit/156dd61b805b02af8e3ac3a771cb95680de8d564#diff-9e8df355e97062a88eee5c3c795d4f720629201b5f421a42e0495efb99a1c10c)
- Cập nhật themes/theme_cua_ban/js/news.js như [ở đây](https://github.com/nukeviet/nukeviet/commit/156dd61b805b02af8e3ac3a771cb95680de8d564#diff-92dbd47ceea176e40facf42762fc9676f1fb9eef3720c1fc73e5202968fcca65)
- Cập nhật themes/theme_cua_ban/modules/news/content.tpl như [ở đây](https://github.com/nukeviet/nukeviet/commit/156dd61b805b02af8e3ac3a771cb95680de8d564#diff-dc219cc436aff9bb32b1a7460801b311512d70b03ae465783ea4e0bdcd51c313)

## 13/07/2026 Thay đổi cơ chế mã hóa encrypt/decrypt

Trước khi cập nhật, cần tìm từ khóa `$crypt->encrypt(` ghi lại hết các chỗ đang encrypt/decrypt của bạn.  
Nếu kết quả encrypt của bạn được ghi xuống file/db bạn cần viết tool chuyển đổi các giá trị đã lưu giống như tool `tools/migrate_encryption_gcm.php`.

Lưu ý: Tool này chỉ hoạt động sau khi upload code mới lên server. Vì vậy cần nhanh chóng chạy cập nhật sau khi upload code, chọn một thời điểm ít người truy cập để thực hiện.

Cách test an toàn:
- Trước khi cập nhật cấu hình đầy đủ các cái - áp dụng cho localhost: Cấu hình gửi mail (smtp), cấu hình FTP, Redis, recaptcha, turnstile, Mã bí mật truy cập load-files (thiết lập an ninh)
- Cập nhật code, chạy tool `tools/migrate_encryption_gcm.php`
- Test lại bằng unix test trên local `php vendor/bin/codecept run tests/Unit/EncryptionTest.php`
- Thử một trong các tính năng thật: Gửi email test, recaptcha trong các form, các tính năng riêng khác của bạn.

## 10/07/2026 Thay đổi cơ chế mã hóa SSO
Tìm `SSO_REGISTER_SECRET` trong code, nếu nó dùng cho openssl_encrypt/openssl_decrypt thì chuyển sang Sso::encrypt/Sso::decrypt đồng bộ. Việc này cần cập nhật đồng bộ với tất cả các site

## 10/07/2026 Loại bỏ phương thức băm salt yếu và không dùng trong hash
Tìm trong code regex này `\$crypt->hash\([^\)]+,` nếu có kết quả cần bỏ tham số true hoặc chuyển sang cách dùng khác.

## 10/07/2026 Cải tiến chức năng mã dự phòng 2FA
```
ALTER TABLE `nv5_users_backupcodes` MODIFY code varchar(64) NOT NULL;
```

Chạy SQL trên sau đó chạy tool tools/migrate_2step_backupcodes.php qua CLI

Cách test an toàn:
- User bật xác thực 2 bước, có mã dự phòng.
- Cập nhật như hướng dẫn.
- Test lại xem dùng mã dự phòng cũ còn được không.

## 09/07/2026 Gỡ bỏ chức năng proxy blocker
```
DELETE FROM nv5_config WHERE `lang` = 'sys' AND `module` = 'global' AND `config_name` = 'proxy_blocker';
```

## 09/07/2026 Thay đổi cách mã hóa mật khẩu tường lửa khu vực quản trị
Trước khi cập nhật vui lòng kiểm tra Quản trị > Cấu hình (/admin/vi/authors/config/) nếu bạn có bật "Kiểm tra tường lửa cho khu vực admin" vui lòng tắt, mục "Tài khoản tường lửa" vui lòng xóa tất cả.

Sau khi cập nhật thì bật và tạo lại các tài khoản với mật khẩu cũ.

## 08/07/2026 Thêm cấu hình Proxy tin cậy
```
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'trusted_proxy_enable', '1');
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'trusted_proxies', '["127.0.0.0/8","::1","10.0.0.0/8","172.16.0.0/12","192.168.0.0/16","fc00::/7","173.245.48.0/20","103.21.244.0/22","103.22.200.0/22","103.31.4.0/22","141.101.64.0/18","108.162.192.0/18","190.93.240.0/20","188.114.96.0/20","197.234.240.0/22","198.41.128.0/17","162.158.0.0/15","104.16.0.0/13","104.24.0.0/14","172.64.0.0/13","131.0.72.0/22","2400:cb00::/32","2606:4700::/32","2803:f800::/32","2405:b500::/32","2405:8100::/32","2a06:98c0::/29","2c0f:f248::/32"]');
```

## 29/06/2026 Thay đổi cột ngày sinh của user
```sql
ALTER TABLE `nv5_users` CHANGE `birthday` `birthday` BIGINT NOT NULL DEFAULT '0';
```

## 27/06/2026 Cài đặt thư viện firebase/php-jwt
Kiểm tra lại nếu bạn có composer.json ngay webroot mà có `require firebase/php-jwt` thì remove nó cho gọn. Vì hiện tại core đã tích hợp sẵn

## 25/05/2026 Thay đổi  $db->dblikeescape
```php
$db->dblikeescape($value, $is_prepared = false) 
```
* Mặc định $is_prepared = false dùng khi ghép chuỗi trực tiếp. 
* Nếu dùng Prepared Statement (bindValue), hãy truyền true: $db->dblikeescape($value, true) để tránh lỗi double-escaping.
* ElasticSearh không dùng $db->dblikeescape

Sửa code hiện tại: Tìm từ khóa `->dblikeescape` trong code của bạn, nếu kết quả của nó dùng trong bindValue/bindParam thì thêm tham số true, không thì không cần làm gì. ElasticSearh không dùng $db->dblikeescape

## 25/05/2026 Xóa chức năng bài viết tức thời Facebook

SQL (Chú ý đa ngôn ngữ và ảo hóa):
```sql
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_active';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_template';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_httpauth';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_username';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_password';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_livetime';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_gettime';
DELETE FROM nv5_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_auto';

ALTER TABLE nv5_vi_news_row_histories DROP instant_active, DROP instant_template, DROP instant_creatauto;

DELETE FROM nv5_vi_modfuncs WHERE func_name='instant-rss' AND in_module='news';
```

Đăng nhập quyền quản trị tối cao, [[ đưa file này | /delete-fbinstance/update.php ]] lên hosting và chạy https://domain.com/update.php để xem màn hình có chữ `Xong!` ở cuối cùng là thành công.

## 22/05/2026 Cập nhật lên PDF.js v5
- Tìm trong các tệp php của module, giao diện của bạn hàm có tên `nv_theme_viewpdf`. Nếu nó chỉ có một tham số truyền vào là url của file pdf thì chỉ cần xóa hàm đó đi. Nếu nó khác tham số hãy tìm cách xóa hàm và chuyển lệnh gọi hàm bằng hàm `nv_theme_viewpdf` được định nghĩa [tại đây](https://github.com/nukeviet/nukeviet/blob/6b9a1ff875165c9a807c0500da50871f5820fb95/src/includes/functions.php#L4551)
- Sau khi làm bước trên, hãy tìm mở rộng bằng từ khóa `pdf.js` để xác định trong module/giao diện những chỗ gọi giao diện xem pdf, xóa và chuyển lệnh gọi nó thành cách dùng của hàm `nv_theme_viewpdf` như bên trên.

## 12/05/2026 Cập nhật giao diện module statistics
Do có nhiều thay đổi nên chép themes/default/modules/statistics/theme.php sang giao diện của bạn

## 11/05/2026 Xóa module freecontent
Tìm kiếm xem bạn đang dùng block của module freecontent ở đâu:
- Tìm từ khóa freecontent trong thư mục themes/ten_theme/blocks
- Kết quả các SQL sau:
```sql
-- Theo ngôn ngữ
SELECT * FROM nv5_vi_blocks_groups WHERE module='freecontent' AND theme='ten_theme';
```

Nếu có dùng, hãy nghiên cứu cách chuyển qua block của module khác như menu hoặc banners.

SQL xóa:
```sql
DELETE FROM `nv5_config` WHERE module='freecontent';
DELETE FROM `nv5_setup_extensions` WHERE type='module' AND title='freecontent';

-- Block theo ngôn ngữ
DELETE FROM `nv5_vi_blocks_weight` WHERE bid IN(
	SELECT bid FROM nv5_vi_blocks_groups WHERE module='freecontent'
);
DELETE FROM nv5_vi_blocks_groups WHERE module='freecontent';

-- Module theo ngôn ngữ
DELETE FROM `nv5_vi_modules` WHERE `module_file`='freecontent';
```

## 18/04/2026 Đổi tên namespace Uapi

Tìm trong các module của bạn:
- Đổi tên thư mục uapi thành Uapi. Ví dụ `modules/inform/uapi` => `modules/inform/Uapi`
- Tìm các tệp trong thư mục đó đổi uapi thành Uapi. Ví dụ sửa `namespace NukeViet\Module\inform\uapi;` thành `namespace NukeViet\Module\inform\Uapi;`

## 11/04/2026 Sửa giao diện module voting 
- Trước khi đưa code lên hãy vào phpmyadmin chạy SQL sau:
```sql
DELIMITER //

DROP PROCEDURE IF EXISTS _migrate_voting_blocks //

CREATE PROCEDURE _migrate_voting_blocks()
BEGIN
    DECLARE v_lang VARCHAR(10);
    DECLARE done   INT DEFAULT FALSE;
    DECLARE cur CURSOR FOR
        SELECT lang FROM nv5_setup_language WHERE setup = 1;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    -- Đặt biến bên trong procedure để tránh mất context khi chạy trong phpMyAdmin
    SET @configValue = 'a:2:{s:3:"vid";i:0;s:9:"show_type";s:6:"random";}';

    OPEN cur;
    lang_loop: LOOP
        FETCH cur INTO v_lang;
        IF done THEN LEAVE lang_loop; END IF;

        SET @sql = CONCAT(
            'UPDATE nv5_', v_lang, '_blocks_groups ',
            'SET file_name = ''global.voting.php'', config = @configValue ',
            'WHERE file_name = ''global.voting_random.php'' ',
            'AND module IN (',
                'SELECT title FROM nv5_', v_lang, '_modules WHERE module_file = ''voting''',
            ')'
        );
        PREPARE stmt FROM @sql;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;

    END LOOP;
    CLOSE cur;
END //

DELIMITER ;

CALL _migrate_voting_blocks();
DROP PROCEDURE IF EXISTS _migrate_voting_blocks;
```
- Xóa thư mục themes/ten-theme/modules/voting và chép bên default sang
- Xóa file themes/ten-theme/js/voting.js và chép bên default sang

## 11/04/2026 Sửa giao diện module comment
- Chép themes/default/modules/comment/tpl.php sang giao diện của bạn
- Mở themes/ten-theme/js/comment.js:

Tìm `$(function() {` thêm lên trên nó:
```js
var cmtEditorCallback = (editor) => {
    let eventInited = false;
    editor.model.document.on('change', () => {
        if (!eventInited) {
            eventInited = true;
            return;
        }
        const commentform = $('#formcomment form');
        $('.confirm', commentform).slideDown();
    });
};

```

Xóa:
```js
    if (window.nveditor && window.nveditor['commentcontent']) {
        window.nveditor['commentcontent'].model.document.on('change', () => {
            $('.confirm', commentform).slideDown();
        });
    }

```
- Mở themes/ten-theme/modules/comment/main.tpl tìm
```html
                            editorId: 'commentcontent'
```
Sửa thành
```html
                            editorId: 'commentcontent',
                            initCallback: 'cmtEditorCallback'
```

## 10/04/2026 Sửa giao diện module news
- Tìm ở đâu có dùng hàm `get_homeimgfile` của module news thì chuyển sang dùng hàm `extend_articles`
- Chép hai hàm `nv_link_edit_page` và `nv_link_delete_page` từ themes/default/modules/news/theme.php sang giao diện của bạn
- Mở themes/ten-theme/js/news.js tìm `=del_content&` sửa thành `=content-del&`
- Mở themes/ten-theme/modules/news/topic.tpl

```html
        <a href="{TOPIC.link}" title="{TOPIC.title}" {TOPIC.target_blank}><img alt="{TOPIC.alt}" src="{TOPIC.src}" width="{TOPIC.width}" class="img-thumbnail pull-left imghome" /></a>
```
Sửa thành
```html
        <a href="{TOPIC.link}" title="{TOPIC.title}" {TOPIC.target_blank}><img alt="{TOPIC.alt}" src="{TOPIC.imghome}" width="{TOPIC.width}" class="img-thumbnail pull-left imghome" /></a>
```
Tức đổi chữ `src` thành `imghome` của biến TOPIC

- Mở themes/ten-theme/modules/news/theme.php:
  - Tìm `$topic_array_i['src']` sửa thành `$topic_array_i['imghome']` có 2 chỗ như vậy ở hàm topic_theme và author_theme

## 10/04/2026 Sửa giao diện module page
Mở themes/ten-theme/modules/page/theme.php tìm hàm nv_page_main, trong đó:   
Sửa: 
```php
        $xtpl->assign('ADMIN_CHECKSS', md5($row['id'] . NV_CHECK_SESSION));
        $xtpl->assign('ADMIN_EDIT', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $row['id']);
```
Thành
```php
        $xtpl->assign('ADMIN_CHECKSS', $row['admin_checkss']);
        $xtpl->assign('ADMIN_EDIT', $row['admin_edit']);
```
Tìm hàm nv_page_main_list trong đó:  
Xóa:
```php
            if (!empty($row['image'])) {
                if (file_exists(NV_ROOTDIR . '/' . NV_ASSETS_DIR . '/' . $module_upload . '/' . $row['image'])) {
                    $row['image'] = NV_BASE_SITEURL . NV_ASSETS_DIR . '/' . $module_upload . '/' . $row['image'];
                } elseif (file_exists(NV_ROOTDIR . '/' . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $row['image'])) {
                    $row['image'] = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $row['image'];
                } else {
                    $row['image'] = '';
                }
                $row['imagealt'] = !empty($row['imagealt']) ? $row['imagealt'] : $row['title'];
            }

```
Sửa 
```php
                $xtpl->assign('ADMIN_CHECKSS', md5($row['id'] . NV_CHECK_SESSION));
                $xtpl->assign('ADMIN_EDIT', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $row['id']);
```
Thành:
```php
                $xtpl->assign('ADMIN_CHECKSS', $row['admin_checkss']);
                $xtpl->assign('ADMIN_EDIT', $row['admin_edit']);
```

Mở themes/ten-theme/js/page.js tìm
```js
                var r_split = res.split('_');
                if (r_split[0] == 'OK') {
                    window.location.href = strHref;
                } else {
                    alert(nv_is_del_confirm[2]);
                }
```
Sửa thành
```js
                if (!res.success) {
                    return nukeviet.alert(res.text);
                }
                location.reload();
```

## 10/04/2026 Sửa các block menu
Nếu giao diện có themes/ten-theme/module/menu/:

Chép themes/default/module/menu/menu_config.php sang giao diện của bạn.

Mở các tệp php trong thư mục đó lên, tìm:
```php
    require NV_ROOTDIR . '/modules/menu/menu_config.php';
```
Nếu có sửa thành
```php
    require pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME) . '/menu_config.php';
```

## 09/04/2026 Cập nhật để chạy future và default + các giao diện tùy biến được song song

- Chép tools/default-to-other-theme/update-theme.php vào thư mục gốc website của bạn (chứa api.php)
- Đăng nhập quản trị tối cao và chạy https://domain.com/update-theme.php và xử lý đến khi có thông báo thành công.
- Từ giờ bạn sửa toàn bộ ở giao diện tùy biến, không quan tâm giao diện default nữa.

## 31/03/2026 Cập nhật cách xử lý js Oauth
Mở themes/ten-theme/js/main.js tìm và xóa
```js
function openID_result() {
    var resElement = $("#openidResult");
    resElement.fadeIn();
    setTimeout(function() {
        if (resElement.data('redirect') != '') {
            window.location.href = resElement.data('redirect');
        } else if (resElement.data('result') == 'success') {
            location.reload();
        } else {
            resElement.hide(0).html('').data('result', '').data('redirect', '');
        }
    }, 5000);
}
```
Tìm và xóa
```js
    //OpenID
    $("#openidBt").on("click", function() {
        openID_result();
        return !1
    });
```

Mở themes/ten-theme/layout/footer_only.tpl:   
Tìm
```html
        <div id="openidResult" class="nv-alert" style="display:none"></div>
```
Sửa thành
```html
        <div id="openidResult" data-sso-domain="{SSO_REGISTER_DOMAIN}" class="nv-alert" style="display:none"></div>
```

Tìm và xóa:
```html
        <!-- BEGIN: crossdomain_listener -->
        <script type="text/javascript">
        function nvgSSOReciver(event) {
            if (event.origin !== '{SSO_REGISTER_ORIGIN}') {
                return false;
            }
            if (event.data == 'nv.reload') {
                location.reload();
            }
        }
        window.addEventListener('message', nvgSSOReciver, false);
        </script>
        <!-- END: crossdomain_listener -->
```

Mở themes/ten-theme/theme.php tìm và xóa:
```php
    if (defined('SSO_REGISTER_DOMAIN')) {
        /** @disregard P1011 */
        // phpcs:ignore
        $xtpl->assign('SSO_REGISTER_ORIGIN', SSO_REGISTER_DOMAIN);
        $xtpl->parse('main.crossdomain_listener');
    }
```

## 02/02/2026 Thêm bật tắt block với máy chủ tìm kiếm
```sql
ALTER TABLE nv5_vi_blocks_groups ADD COLUMN bot_visible TINYINT(1) DEFAULT '1' COMMENT 'Hiển thị với bot' AFTER active;
```
Chú ý đa ngôn ngữ.

## 14/01/2026 Cập nhật giao diện trang tác giả
Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì mở lên:  
Tìm hàm `author_theme` bên trong nó xác định dòng `$xtpl->assign('IMGWIDTH1', $module_config[$module_name]['homewidth']);`. Thêm sau dòng đó:
```php
    $xtpl->assign('AUTHOR_LIST_TITLE', $nv_Lang->getModule('list_articles_by_author', $author_info['pseudonym']));
    $xtpl->parse('main.author_list_title');
```
Tìm
```php
            $xtpl->parse('main.topic');
```
Thêm lên trên
```php
            $xtpl->parse('main.topic.h3');
```

Tìm hàm `topic_theme` bên trong đó xác định
```php
            $xtpl->parse('main.topic')
```
Thêm lên trên dòng đó
```php
            $xtpl->parse('main.topic.h2');
```

Nếu giao diện của bạn có themes/ten-theme/modules/news/topic.tpl thì mở lên:   
Tìm:
```html
<!-- BEGIN: topic -->
```
Thêm lên trên
```html
<!-- BEGIN: author_list_title -->
<h2 class="author-article-title">
    {AUTHOR_LIST_TITLE}
</h2>
<!-- END: author_list_title -->
```
Tìm 
```html
        <h2 class="h3"><a href="{TOPIC.link}" title="{TOPIC.title}" {TOPIC.target_blank}>{TOPIC.title}</a></h2>
```
Sửa thành
```html
        <!-- BEGIN: h2 -->
        <h2 class="h3"><a href="{TOPIC.link}" title="{TOPIC.title}" {TOPIC.target_blank}>{TOPIC.title}</a></h2>
        <!-- END: h2 -->
        <!-- BEGIN: h3 -->
        <h3><a href="{TOPIC.link}" title="{TOPIC.title}" {TOPIC.target_blank}>{TOPIC.title}</a></h3>
        <!-- END: h3 -->
```

## 15/12/2025 Thay đổi cơ chế thích/không thích, xóa bình luận sang json
Nếu giao diện của bạn có themes/ten-theme/js/comment.js thì mở lên: 
- Tìm hàm `commLike` và thay thế toàn bộ hàm đó thành như [ở đây](https://github.com/nukeviet/nukeviet/blob/f2edfb79235d3932f3ccc67fe0d48f5ae78fb023/src/themes/default/js/comment.js#L44-L51)   
- Tìm hàm `commentDelete` và thay thế toàn bộ hàm đó thành như [ở đây](https://github.com/nukeviet/nukeviet/blob/649df01722d281594e74ed93f0b962caadf497b8/src/themes/default/js/comment.js#L53-L64)   

## 13/12/2025 Chuyển xử lý post comment từ text sang json
Nếu giao diện của bạn có themes/ten-theme/js/comment.js thì mở lên tìm hàm `nv_commment_reload` và thay thế toàn bộ hàm đó thành như ở đây   
https://github.com/nukeviet/nukeviet/blob/54f93606ef7d29bb0b29e609ba31be28ccde69ed/src/themes/default/js/comment.js#L69-L93 

## 04/12/2025 Cải tiến giao diện main banners
- Nếu giao diện của bạn có themes/ten-theme/modules/banners/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6d4537244a5dccee172478bc8d8f60be949031bd#diff-38cd557ce16d7db611ebcfdce0b067a2cb05fe3f225f469fcb3e8a736cf15fd8)
- Nếu giao diện của bạn có themes/ten-theme/modules/banners/home.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6d4537244a5dccee172478bc8d8f60be949031bd#diff-be70c1074f8f99c0fb867d859ecb228e6584423a43bada3e7d9521f86142de67)

## 16/11/2025 Tính năng bảo mật và quyền riêng tư
Chạy SQL này, sau khi chạy toàn bộ user đăng nhập sẽ bị thoát ra
```sql
TRUNCATE TABLE `nv5_users_login`;
```
Sau đó chạy sql
```sql
ALTER TABLE `nv5_users_login` ADD `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`);
ALTER TABLE `nv5_users_info` ADD deletion_checkcode varchar(25) NOT NULL DEFAULT '' COMMENT 'Mã xác nhận yêu cầu xóa dữ liệu cá nhân' AFTER inform;
ALTER TABLE `nv5_users` ADD delete_at int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Thời điểm xóa tài khoản đã lên lịch' AFTER `language`;
DROP TABLE IF EXISTS `nv5_users_deleted`;
CREATE TABLE IF NOT EXISTS nv5_users_deleted (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    userid mediumint(8) unsigned NOT NULL,
    request_source varchar(50) NOT NULL DEFAULT '' COMMENT 'Nguồn yêu cầu ví dụ facebook, rỗng là thành viên tự yêu cầu',
    request_time int(11) unsigned NOT NULL COMMENT 'Thời điểm nhận yêu cầu',
    uniqid varchar(25) NOT NULL DEFAULT '' COMMENT 'Mã phục vụ xử lý',
    md5username varchar(32) NOT NULL DEFAULT '' COMMENT 'MD5 của username tại thời điểm xóa nếu xóa cả tài khoản',
    md5email varchar(32) NOT NULL DEFAULT '' COMMENT 'MD5 của email tại thời điểm xóa nếu xóa cả tài khoản',
    opid char(50) NOT NULL DEFAULT '' COMMENT 'ID bên nguồn yêu cầu',
    confirmation_code varchar(36) NOT NULL DEFAULT '' COMMENT 'Mã xác nhận yêu cầu xóa dữ liệu cá nhân, UUIDv4 application tự sinh',
    issued_at int(11) unsigned NOT NULL COMMENT 'Thời điểm yêu cầu bên nguồn',
    status int(11) NOT NULL DEFAULT '0' COMMENT 'Trạng thái xử lý: 0: Chưa xử lý, 1: Đang xử lý, -time: lỗi, +time: thời gian hoàn thành',
    PRIMARY KEY (id),
    KEY idx_userid_request_source (userid, request_source),
    KEY request_time (request_time),
    KEY uniqid (uniqid),
    KEY md5username (md5username)
) ENGINE=MyISAM COMMENT 'Lưu trữ thông tin thành viên đã yêu cầu xóa dữ liệu cá nhân';
```

Thêm crontab nếu chỉ có tiếng Việt
```sql
INSERT INTO `nv5_cronjobs` (`start_time`, `inter_val`, `inter_val_type`, `run_file`, `run_func`, `params`, `del`, `is_sys`, `act`, `last_time`, `last_result`, `vi_cron_name`) VALUES (1764132059, 360, 0, 'user_datadeletion_handling.php', 'cron_user_datadeletion_handling', '', 0, 1, 1, 0, 0, 'Xóa dữ liệu người dùng đã lên lịch');
```
Nếu có tiếng Việt + Anh
```sql
INSERT INTO `nv5_cronjobs` (`start_time`, `inter_val`, `inter_val_type`, `run_file`, `run_func`, `params`, `del`, `is_sys`, `act`, `last_time`, `last_result`, `vi_cron_name`, `en_cron_name`) VALUES (1764132059, 360, 0, 'user_datadeletion_handling.php', 'cron_user_datadeletion_handling', '', 0, 1, 1, 0, 0, 'Xóa dữ liệu người dùng đã lên lịch', 'Handling scheduled user data deletion');
```

- Vào khu vực quản lý modules => Danh sách các function thuộc module “Tài khoản người dùng” (https://tên_site.com/admin/index.php?language=vi&nv=modules&op=show&mod=users) để hệ thống nhận diện function "security-privacy" và "verify-password".
- Vào khu vực Thiết lập layout để thiết lập cho function Tài khoản người dùng=>security-privacy+verify-password (left-main)

Thêm Emails:
**Nếu chỉ có tiếng Việt**
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`) VALUES
('vi', 'users', 'users', 32, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Mã xác nhận yêu cầu xóa tài khoản của bạn', '<p>{$greeting_user}</p> <p>Chúng tôi đã nhận được yêu cầu xóa tài khoản của bạn. Để tiếp tục, vui lòng sử dụng mã xác nhận dưới đây.</p> <div style=\"text-align: center; margin: 32px 0;\"> <p style=\"font-size: 14px; color: #4b5563; margin-bottom: 8px;\">Mã xác nhận của bạn là:</p> <div style=\"display: inline-block; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 6px; padding: 12px 24px;\"> <span style=\"font-size: 24px; font-weight: bold; letter-spacing: 0.2em; color: #111827; font-family: monospace;\">{$code}</span> </div> </div> <p>Mã này có hiệu lực trong 10 phút. Vui lòng không chia sẻ mã này với bất kỳ ai.</p> <p>Nếu bạn không yêu cầu hành động này, vui lòng bỏ qua email này và liên hệ với bộ phận hỗ trợ của chúng tôi ngay lập tức để bảo vệ tài khoản của bạn.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email mã xác nhận xóa tài khoản', '', ''),
('vi', 'users', 'users', 33, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Tài khoản của bạn đã được lên lịch để xóa', '<p>{$greeting_user}</p> <p>Yêu cầu xóa tài khoản của bạn đã được xác nhận. Tài khoản của bạn sẽ bị xóa vĩnh viễn vào khoảng <strong style=\"color: #111827;\">{$action_time}</strong>.</p> <p>Sau khi xóa, toàn bộ dữ liệu và dịch vụ liên quan sẽ không thể khôi phục.</p> <div style=\"text-align: center; margin: 32px 0;\"> <p style=\"color: #4b5563; margin-bottom: 16px;\">Nếu bạn đổi ý, bạn có thể hủy yêu cầu này bất kỳ lúc nào trước thời hạn trên bằng cách nhấp vào nút bên dưới và đăng nhập lại.</p> <a href=\"{$link}\" style=\"display: inline-block; padding: 12px 32px; font-weight: bold; color: white; background-color: #2563eb; text-decoration: none; border-radius: 6px;\">Hủy yêu cầu xóa tài khoản</a> </div> <p>Nếu bạn không thực hiện yêu cầu này, vui lòng nhấp vào liên kết bên trên để hủy yêu cầu hoặc liên hệ với bộ phận hỗ trợ của chúng tôi ngay lập tức.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email thông báo đã lên lịch xóa tài khoản', '', ''),
('vi', 'users', 'users', 34, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Yêu cầu xóa tài khoản của bạn đã được hủy', '<p>{$greeting_user}</p> <p>Chúng tôi xác nhận rằng yêu cầu xóa tài khoản của bạn đã được hủy thành công theo yêu cầu của bạn.</p> <p>Tài khoản của bạn vẫn <strong>an toàn</strong> và hoạt động bình thường. Bạn có thể tiếp tục sử dụng tất cả các dịch vụ của chúng tôi mà không bị gián đoạn.</p> <p>Nếu bạn không phải là người thực hiện hành động này, vui lòng <a href=\"{$pass_link}\" style=\"color: #2563eb; font-weight: 600; text-decoration: none;\">thay đổi mật khẩu</a> ngay lập tức và xem lại <a href=\"{$link}\" style=\"color: #2563eb; font-weight: 600; text-decoration: none;\">các phiên đăng nhập gần đây</a> để bảo vệ tài khoản của bạn.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email hủy yêu cầu xóa tài khoản', '', ''),
('vi', 'users', 'users', 35, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Tài khoản của bạn đã được xóa vĩnh viễn', '<p>{$greeting_user}</p> <p>Như đã yêu cầu, tài khoản của bạn đã được <strong>xóa vĩnh viễn</strong> khỏi hệ thống của chúng tôi. Hành động này không thể được hoàn tác.</p> <p>Toàn bộ dữ liệu cá nhân, lịch sử hoạt động và các dịch vụ liên quan đến tài khoản này đã bị xóa không thể khôi phục.</p> <p>{$newvalue}.</p> <p>Chúng tôi rất tiếc khi phải chia tay bạn và hy vọng sẽ có cơ hội phục vụ bạn trong tương lai.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email đã xóa tài khoản thành công', '', '');
```
**Nếu tiếng Anh + Tiếng Việt**
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`, `en_title`, `en_subject`, `en_content`) VALUES
('vi', 'users', 'users', 32, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Mã xác nhận yêu cầu xóa tài khoản của bạn', '<p>{$greeting_user}</p> <p>Chúng tôi đã nhận được yêu cầu xóa tài khoản của bạn. Để tiếp tục, vui lòng sử dụng mã xác nhận dưới đây.</p> <div style=\"text-align: center; margin: 32px 0;\"> <p style=\"font-size: 14px; color: #4b5563; margin-bottom: 8px;\">Mã xác nhận của bạn là:</p> <div style=\"display: inline-block; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 6px; padding: 12px 24px;\"> <span style=\"font-size: 24px; font-weight: bold; letter-spacing: 0.2em; color: #111827; font-family: monospace;\">{$code}</span> </div> </div> <p>Mã này có hiệu lực trong 10 phút. Vui lòng không chia sẻ mã này với bất kỳ ai.</p> <p>Nếu bạn không yêu cầu hành động này, vui lòng bỏ qua email này và liên hệ với bộ phận hỗ trợ của chúng tôi ngay lập tức để bảo vệ tài khoản của bạn.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email mã xác nhận xóa tài khoản', '', '', 'Account deletion confirmation code email', 'Confirmation code for your account deletion request', '<p>{$greeting_user}</p> <p>We have received your request to delete your account. To proceed, please use the confirmation code below.</p> <div style=\"text-align: center; margin: 32px 0;\"> <p style=\"font-size: 14px; color: #4b5563; margin-bottom: 8px;\">Your confirmation code is:</p> <div style=\"display: inline-block; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 6px; padding: 12px 24px;\"> <span style=\"font-size: 24px; font-weight: bold; letter-spacing: 0.2em; color: #111827; font-family: monospace;\">{$code}</span> </div> </div> <p>This code is valid for 10 minutes. Please do not share this code with anyone.</p> <p>If you did not request this action, please ignore this email and contact our support team immediately to protect your account.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> This is a mandatory notification related to activity on your account. Please do not reply and ignore this email if you do not understand the content. </p>'),
('vi', 'users', 'users', 33, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Tài khoản của bạn đã được lên lịch để xóa', '<p>{$greeting_user}</p> <p>Yêu cầu xóa tài khoản của bạn đã được xác nhận. Tài khoản của bạn sẽ bị xóa vĩnh viễn vào khoảng <strong style=\"color: #111827;\">{$action_time}</strong>.</p> <p>Sau khi xóa, toàn bộ dữ liệu và dịch vụ liên quan sẽ không thể khôi phục.</p> <div style=\"text-align: center; margin: 32px 0;\"> <p style=\"color: #4b5563; margin-bottom: 16px;\">Nếu bạn đổi ý, bạn có thể hủy yêu cầu này bất kỳ lúc nào trước thời hạn trên bằng cách nhấp vào nút bên dưới và đăng nhập lại.</p> <a href=\"{$link}\" style=\"display: inline-block; padding: 12px 32px; font-weight: bold; color: white; background-color: #2563eb; text-decoration: none; border-radius: 6px;\">Hủy yêu cầu xóa tài khoản</a> </div> <p>Nếu bạn không thực hiện yêu cầu này, vui lòng nhấp vào liên kết bên trên để hủy yêu cầu hoặc liên hệ với bộ phận hỗ trợ của chúng tôi ngay lập tức.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email thông báo đã lên lịch xóa tài khoản', '', '', 'Account scheduled for deletion notification email', 'Your account has been scheduled for deletion', '<p>{$greeting_user}</p> <p>Your account deletion request has been confirmed. Your account will be permanently deleted around <strong style=\"color: #111827;\">{$action_time}</strong>.</p> <p>After deletion, all data and related services will be irreversible.</p> <div style=\"text-align: center; margin: 32px 0;\"> <p style=\"color: #4b5563; margin-bottom: 16px;\">If you change your mind, you can cancel this request at any time before the deadline above by clicking the button below and logging in again.</p> <a href=\"{$link}\" style=\"display: inline-block; padding: 12px 32px; font-weight: bold; color: white; background-color: #2563eb; text-decoration: none; border-radius: 6px;\">Cancel account deletion request</a> </div> <p>If you did not make this request, please click the link above to cancel the request or contact our support team immediately.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> This is a mandatory notification related to activity on your account. Please do not reply and ignore this email if you do not understand the content. </p>'),
('vi', 'users', 'users', 34, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Yêu cầu xóa tài khoản của bạn đã được hủy', '<p>{$greeting_user}</p> <p>Chúng tôi xác nhận rằng yêu cầu xóa tài khoản của bạn đã được hủy thành công theo yêu cầu của bạn.</p> <p>Tài khoản của bạn vẫn <strong>an toàn</strong> và hoạt động bình thường. Bạn có thể tiếp tục sử dụng tất cả các dịch vụ của chúng tôi mà không bị gián đoạn.</p> <p>Nếu bạn không phải là người thực hiện hành động này, vui lòng <a href=\"{$pass_link}\" style=\"color: #2563eb; font-weight: 600; text-decoration: none;\">thay đổi mật khẩu</a> ngay lập tức và xem lại <a href=\"{$link}\" style=\"color: #2563eb; font-weight: 600; text-decoration: none;\">các phiên đăng nhập gần đây</a> để bảo vệ tài khoản của bạn.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email hủy yêu cầu xóa tài khoản', '', '', 'Account deletion request cancellation email', 'Your account deletion request has been cancelled', '<p>{$greeting_user}</p> <p>We confirm that your account deletion request has been successfully cancelled as per your request.</p> <p>Your account remains <strong>safe</strong> and operates normally. You can continue to use all our services without interruption.</p> <p>If you were not the one who performed this action, please <a href=\"{$pass_link}\" style=\"color: #2563eb; font-weight: 600; text-decoration: none;\">change your password</a> immediately and review <a href=\"{$link}\" style=\"color: #2563eb; font-weight: 600; text-decoration: none;\">recent login sessions</a> to protect your account.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> This is a mandatory notification related to activity on your account. Please do not reply and ignore this email if you do not understand the content. </p>'),
('vi', 'users', 'users', 35, '3', '', 3, 1764141545, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Tài khoản của bạn đã được xóa vĩnh viễn', '<p>{$greeting_user}</p> <p>Như đã yêu cầu, tài khoản của bạn đã được <strong>xóa vĩnh viễn</strong> khỏi hệ thống của chúng tôi. Hành động này không thể được hoàn tác.</p> <p>Toàn bộ dữ liệu cá nhân, lịch sử hoạt động và các dịch vụ liên quan đến tài khoản này đã bị xóa không thể khôi phục.</p> <p>{$newvalue}.</p> <p>Chúng tôi rất tiếc khi phải chia tay bạn và hy vọng sẽ có cơ hội phục vụ bạn trong tương lai.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> Đây là thông báo bắt buộc liên quan đến hoạt động trên tài khoản của bạn. Vui lòng không trả lời và hãy bỏ qua email nếu bạn không hiểu nội dung. </p>', 'Email đã xóa tài khoản thành công', '', '', 'Account successfully deleted email', 'Your account has been permanently deleted', '<p>{$greeting_user}</p> <p>As requested, your account has been <strong>permanently deleted</strong> from our system. This action cannot be undone.</p> <p>All personal data, activity history, and services related to this account have been irreversibly deleted.</p> <p>{$newvalue}.</p> <p>We are sorry to part ways with you and hope to have the opportunity to serve you in the future.</p> <p style=\"margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 14px; color: #6b7280; font-style: italic; margin-bottom: 0px;\"> This is a mandatory notification related to activity on your account. Please do not reply and ignore this email if you do not understand the content. </p>');
```

Cập nhật giao diện như [ở đây](https://github.com/nukeviet/nukeviet/commit/c7cd1447d358501d73b03f2552877375dc249415#diff-282c2898b1777621a1b4ab2cb4610431c9e65412ac234d842c114b54165063c4). Lưu ý:
- Cần cập nhật js, css
- Các tệp tpl mới nếu bạn không có nhu cầu tùy biến không cần chép qua giao diện của bạn, cứ để nó ở default

## 16/11/2025 Cải tiến các thông báo khi đăng ký và lấy lại link kích hoạt
Nếu giao diện của bạn có themes/ten-theme/js/users.js thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1669e3dd20dbaaf3608fbcfbeb24cd9a2aab7d97#diff-e49466b97a275bf5ce47b6e5ae17426551e4204a38bbd56efa6bfa612ce6ba39)

## 14/11/2025 Cải tiến các thông báo đăng ký, lấy lại mật khẩu
Nếu giao diện của bạn có themes/ten-theme/js/users.js thì mở lên tìm hàm `reg_validForm`. Bên trong nó tìm đoạn
```js
                    window.location.href = "" != b.input ? b.input : window.location.href
                }, 6E3))
```
Sửa lại thành
```js
                    window.location.href = "" != b.input ? b.input : window.location.href
                }, 30000))
```

Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì mở lên tìm hàm `user_lostpass`. Bên trong hàm đó xác định dòng
```php
    $xtpl->assign('FORM_ACTION', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=lostpass');
```

Thêm xuống dưới
```php

    $password_rule = empty($global_config['nv_upass_type']) ? $nv_Lang->getGlobal('password_rule_nolimit', $global_config['nv_upassmin'], $global_config['nv_upassmax']) : $nv_Lang->getGlobal('password_rule_limit', $nv_Lang->getGlobal('upass_type_' . $global_config['nv_upass_type']), $global_config['nv_upassmin'], $global_config['nv_upassmax']);
    $password_pattern = '/^';
    if ($global_config['nv_upass_type'] == 1) {
        $password_pattern .= "(?=.*[a-zA-Z])(?=.*\d)";
    } elseif ($global_config['nv_upass_type'] == 2) {
        $password_pattern .= "(?=.*[a-zA-Z])(?=.*\d)(?=.*[\W\_])";
    } elseif ($global_config['nv_upass_type'] == 3) {
        $password_pattern .= "(?=.*[a-z])(?=.*[A-Z])(?=.*\d)";
    } elseif ($global_config['nv_upass_type'] == 4) {
        $password_pattern .= "(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W\_])";
    }
    $password_pattern .= '(.){' . $global_config['nv_upassmin'] . ',' . $global_config['nv_upassmax'] . '}$/';

    $xtpl->assign('PASSWORD_PATTERN', $password_pattern);
    $xtpl->assign('PASSWORD_RULE', $password_rule);
    $xtpl->assign('PASS_MAXLENGTH', $global_config['nv_upassmax']);
```

Nếu giao diện của bạn có themes/ten-theme/modules/users/lostpass_form.tpl thì mở lên:

Tìm:
```html
                    <input type="password" autocomplete="off" class="form-control" placeholder="{LANG.pass_new}" value="" name="new_password" maxlength="100" data-pattern="/^(.){3,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.password_empty}">
```
Thay lại thành
```html
                    <input type="password" autocomplete="off" class="form-control" placeholder="{LANG.pass_new}" value="" name="new_password" maxlength="{PASS_MAXLENGTH}" data-pattern="{PASSWORD_PATTERN}" data-toggle="validErrorHidden" data-event="keypress" data-mess="{PASSWORD_RULE}">
```
Tìm
```html
                    <input type="password" autocomplete="off" class="form-control" placeholder="{LANG.pass_new_re}" value="" name="re_password" maxlength="100" data-pattern="/^(.){3,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.passwordsincorrect}">
```
Thay lại thành
```html
                    <input type="password" autocomplete="off" class="form-control" placeholder="{LANG.pass_new_re}" value="" name="re_password" maxlength="{PASS_MAXLENGTH}" data-pattern="/^(.){1,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.re_password_empty}">
```

## 14/11/2025 Cải tiến thông báo tài khoản đang đợi kích hoạt lúc đăng nhập
```sql
ALTER TABLE `nv5_users_reg` ADD lostactivelink int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Thời điểm gửi email kích hoạt lại tài khoản lần trước' AFTER `idsite`;
```

Nếu giao diện của bạn có themes/ten-theme/js/users.js thì mở lên tìm hàm `login_validForm`, bên trong đó xác định điểm cuối của lệnh `if (d.status == "error") {`, bổ sung thêm điều kiện
```js
             else if (d.status == 'activation') {
                $(".nv-info", a).html("<a href=\"" + d.input + "\">" + d.mess + "</a>").removeClass("error").removeClass("success").addClass("info").show();
            }
```

## 22/10/2025 Triển khai lệnh gọi lại xóa dữ liệu

- Vào khu vực quản lý modules => Danh sách các function thuộc module “Tài khoản người dùng” (https://tên_site.com/admin/index.php?language=vi&nv=modules&op=show&mod=users) để hệ thống nhận diện function "datadeletion".
- Vào khu vực Thiết lập layout để thiết lập cho function Tài khoản người dùng=>datadeletion (left-main)

```sql
INSERT INTO `nv5_users_config` (`config`, `content`, `edit_time`) VALUES ('hold_deleted_username', '365', '0');
CREATE TABLE IF NOT EXISTS nv5_users_deleted (
    userid mediumint(8) unsigned NOT NULL,
    md5username varchar(32) NOT NULL DEFAULT '',
    md5email varchar(32) NOT NULL DEFAULT '',
    request_source varchar(50) NOT NULL DEFAULT '' COMMENT 'Nguồn yêu cầu ví dụ facebook',
    opid char(50) NOT NULL DEFAULT '',
    confirmation_code varchar(36) NOT NULL DEFAULT '',
    request_time int(11) unsigned NOT NULL COMMENT 'Thời điểm nhận yêu cầu',
    issued_at int(11) unsigned NOT NULL COMMENT 'Thời điểm yêu cầu bên nguồn',
    PRIMARY KEY (userid),
    UNIQUE KEY openid (request_source, opid),
    UNIQUE KEY confirmation_code (confirmation_code),
    KEY request_time (request_time),
    KEY md5username (md5username)
) ENGINE=MyISAM COMMENT 'Lưu trữ thông tin thành viên đã yêu cầu xóa dữ liệu cá nhân';
```
Chạy trên tất cả các module ảo

- Nếu giao diện của bạn có tệp themes/ten-theme/modules/users/theme.php thì bổ sung hàm như [ở đây](https://github.com/nukeviet/nukeviet/commit/cc1a106fbe985228a141e97da2462ee362124a62#diff-0029cf87b6d4c6d1368b6c50b27835783a9ea5d3261ba918fcf0d55ca9753959R2062-R2085) 
- Nếu giao diện của bạn có thư mục themes/ten-theme/modules/users/ thì chép tệp themes/default/modules/users/data_deletion*.tpl sang, có 4 tệp

## 22/10/2025 Cải tiến hệ thống cache
```
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'cache_prefix', '');
```

**Chỉnh sửa code đặt cache ->setItem**  
Cú pháp cũ:
```php
function setItem(string $moduleName, string $fileName, string $content, int $ttl = 0)
```
Cú pháp mới:
```php
function setItem(string $moduleName, string $fileName, string $content, string $lang = '', int $ttl = 0)
```
Cách sửa: Tìm trong code với regex `che->setItem[\s]*\(`:
- Nếu tham số `$fileName` có chứa hằng của lang ví dụ 
```php
$cache_file = NV_LANG_DATA . '_' . $global_config['module_theme'] . '_' . $module_name . '_' . NV_CACHE_PREFIX . '.cache';
```
Thì xóa `NV_LANG_DATA` khỏi tên, còn lại:
```php
$cache_file = $global_config['module_theme'] . '_' . $module_name . '_' . NV_CACHE_PREFIX . '.cache';
```
- Nếu tham số `$fileName` có chứa biến theo lang ví dụ 
```php
$cache_file = $lang . '_smods_' . NV_CACHE_PREFIX . '.cache';
```
Thì xóa biến lang khỏi tên cache
```php
$cache_file = 'smods_' . NV_CACHE_PREFIX . '.cache';
```
Đồng thời chuyển phần lang đó sang tham số thứ 4 của lệnh `setItem` ví dụ
```php
$nv_Cache->setItem('modules', $cache_file, $cache, $lang);
```
- Nếu có tham số `$ttl` thì thêm `ttl: ` phía trước nó ví dụ
```php
$nv_Cache->setItem($module_name, $cacheFile, serialize($_arr_siteinfo), $cacheTTL);
```
Thành
```php
$nv_Cache->setItem($module_name, $cacheFile, serialize($_arr_siteinfo), ttl: $cacheTTL);
```
Trong trường hợp ở 2 bước trên sau khi sửa có đủ 5 tham số trong lệnh `setItem` thì không cần thêm `ttl: `

**Chỉnh sửa code lấy cache ->getItem**  
Cú pháp cũ:
```php
function getItem(string $moduleName, string $fileName, int $ttl = 0)
```
Cú pháp mới:
```php
function getItem(string $moduleName, string $fileName, string $lang = '', int $ttl = 0)
```
Cách sửa: Tìm trong code những chỗ `getItem` mà có tham số ttl bằng regex `che->getItem[\s]*\(.+?,.+?,` thêm trước tham số ttl đoạn `ttl: ` ví dụ:
```php
$cache = $nv_Cache->getItem($module_name, $cacheFile, $cacheTTL)
```
Sửa thành
```php
$cache = $nv_Cache->getItem($module_name, $cacheFile, ttl: $cacheTTL)
```

## 13/10/2025 Đưa cấu hình cứng về config_global

Code: Tìm trong code tất cả vị trí có sử dụng hàm `$nv_Cache->getItem()`, nếu hàm `getItem()` có sử dụng tham số TTL thì kiểm tra xem hàm `$nv_Cache->setItem()` tương ứng có cài đặt tham số TTL không, nếu không thì bổ sung bằng đúng giá trị của hàm `getItem()`. Có thể dùng regex pattern sau để tìm kiếm `\$nv_Cache->getItem\(.+?,.+?,`

```sql
INSERT INTO nv5_config (config_name, config_value, lang, module) VALUES
    ('cached', 'files', 'sys', 'global'),
    ('memcached_host', '127.0.0.1', 'sys', 'global'),
    ('memcached_port', 11211, 'sys', 'global'),
    ('redis_host', '127.0.0.1', 'sys', 'global'),
    ('redis_port', 6379, 'sys', 'global'),
    ('redis_password', '', 'sys', 'global'),
    ('redis_db_index', 0, 'sys', 'global'),
    ('redis_timeout', 2.5, 'sys', 'global');
```

Lưu ý: Giá trị `cached` là giá trị của biến `$global_config['cached']` trong tệp config.php. Các giá trị còn lại là giá trị tương ứng của các hằng
```php
// Memcached
define('NV_MEMCACHED_HOST', '127.0.0.1');
define('NV_MEMCACHED_PORT', '11211');

// Redis
define('NV_REDIS_HOST', '127.0.0.1');
define('NV_REDIS_PORT', 6379);
define('NV_REDIS_PASSWORD', '');
define('NV_REDIS_DBINDEX', 0);
define('NV_REDIS_TIMEOUT', 2.5);
```
Trong tệp includes/constants.php nếu bạn có tùy biến.

Vào dọn dẹp hệ thống một lần để hệ thống cập nhật các giá trị cấu hình xuống file config

Tùy chọn: Mở config.php tìm và xóa dòng `$global_config['cached'] = 'files';`

## 07/10/2025 Tích hợp CKEditor5 phiên bản 47.0.0 LTS

Chạy SQL:
```sql
UPDATE `nv5_authors` SET `editor`='ckeditor5-classic' WHERE `editor`='ckeditor';
```

Đăng nhập quản trị vào Cấu hình => Thiết lập an ninh => Thiết lập CSP, tại mục `connect-src` thêm vào `*.ckeditor.com`

Cập nhật module và giao diện như hướng dẫn [tại đây](https://github.com/nukeviet/nukeviet/wiki/Ghi-ch%C3%BA-ph%C3%A1t-tri%E1%BB%83n-NukeViet-4.5#t%C3%ADch-h%E1%BB%A3p-ckeditor-5-phi%C3%AAn-b%E1%BA%A3n-4700-v%C3%A0-g%E1%BB%A1-b%E1%BB%8F-ckeditor-4)

## 26/07/2025 Cải tiến đăng nhập Oauth và đăng nhập trong WebView
- Nếu site của bạn có themes/ten-theme/js/main.js thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/82d2057bfe031fc51c311eab1cca7ef400cf6a67#diff-cca2421629714c15f7e3cff0eaed14d7187475f97d7bbad6ccd3f8a8377ad4da)
- Nếu site của bạn có themes/ten-theme/js/users.js thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/82d2057bfe031fc51c311eab1cca7ef400cf6a67#diff-e49466b97a275bf5ce47b6e5ae17426551e4204a38bbd56efa6bfa612ce6ba39)
- Nếu site của bạn có themes/ten-theme/modules/users/login_form.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/82d2057bfe031fc51c311eab1cca7ef400cf6a67#diff-2982343cc8b9e2c84fc1503a6d6ded0cd81dfb0d892218fd7460c74a419aac4c)
- Nếu site của bạn có themes/ten-theme/modules/users/openid_callback.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/82d2057bfe031fc51c311eab1cca7ef400cf6a67#diff-ab18fc50c10f1836945c239cb161f38f5a82ba2fbeb692ff56edc8d90215a1c7)

## 09/07/2025 Tối ưu log API
```sql
ALTER TABLE `nv5_api_role_logs` ADD INDEX idx_log_time_userid (log_time, userid);
```

Nếu bảng của bạn có trên 100k rows, xem xét chạy
```sql
ALTER TABLE `nv5_api_role_logs` ADD INDEX idx_log_time_userid (log_time, userid), ALGORITHM=INPLACE, LOCK=NONE;
```

## 03/07/2025 Thêm công cụ từ chối duyệt bài, từ chối đăng bài
```sql
ALTER TABLE `nv5_vi_news_detail` ADD reject_reason text NULL DEFAULT NULL COMMENT 'Nguyên nhân từ chối' AFTER `files`;
```
Chú ý ảo hoá và đa ngôn ngữ.

## 16/05/2025 Cải tiến đăng nhập Oauth
- Cập nhật themes/ten-theme/js/main.js như [ở đây](https://github.com/nukeviet/nukeviet/commit/ce1104b4c26a1449e80b50eefd52de635e4d3ee0#diff-cca2421629714c15f7e3cff0eaed14d7187475f97d7bbad6ccd3f8a8377ad4da)
- Nếu site của bạn có themes/ten-theme/modules/users/openid_callback.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/ce1104b4c26a1449e80b50eefd52de635e4d3ee0#diff-ab18fc50c10f1836945c239cb161f38f5a82ba2fbeb692ff56edc8d90215a1c7)

## 12/05/2025 Thêm cấu hình loại dữ liệu có cấu trúc module page
```sql
INSERT INTO `nv5_vi_page_config` (`config_name`, `config_value`) VALUES ('schema_type', 'article'), ('schema_about', 'organization');
ALTER TABLE nv5_vi_page
ADD schema_type varchar(20) NOT NULL DEFAULT 'article' COMMENT 'Dữ liệu có cấu trúc của bài viết' AFTER hot_post,
ADD schema_about varchar(50) NOT NULL DEFAULT 'Organization' COMMENT 'Trang viết về gì nếu dữ liệu có cấu trúc là WebPage' AFTER schema_type;
```
Chú ý đa ngôn ngữ và ảo hoá.

- Nếu site của bạn có themes/ten-theme/modules/page/main.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/36f91727ce89f8526efd039c9f7b611c54136612#diff-a386a28c856f9cd4a20fb47e7f3124ec27f426d6eb08bf831843d24cc580e295)
- Nếu site của bạn có themes/ten-theme/modules/page/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/36f91727ce89f8526efd039c9f7b611c54136612#diff-8065e7ec4c47ed85c753d39312427179a80f1ee9ed1756d06872c79ca1f0ff1d)

## 06/05/2025 Thêm cấu hình loại dữ liệu có cấu trúc module news
```sql
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'schema_type', 'newsarticle');
ALTER TABLE `nv5_vi_news_detail` ADD `schema_type` VARCHAR(20) NOT NULL DEFAULT 'newsarticle' COMMENT 'Loại dữ liệu có cấu trúc' AFTER `related_pos`;
ALTER TABLE `nv5_vi_news_row_histories` ADD schema_type varchar(20) NOT NULL DEFAULT 'newsarticle' COMMENT 'Loại dữ liệu có cấu trúc' AFTER `group_view`;
```
Chú ý đa ngôn ngữ và ảo hoá.

Các giao diện cần cập nhật như sau:

**theme.php**

Tìm
```php
    foreach ($html_js as $js) {
```
Thêm xuống dưới
```php
        $xtpl->assign('JS_TYPE', !empty($js['type']) ? (' type="' . $js['type'] . '"') : '');
```

**layout/header_only.tpl**

Tìm
```html
        <script<!-- BEGIN: ext --> src="{JS_SRC}"<!-- END: ext -->><!-- BEGIN: int -->{JS_CONTENT}<!-- END: int --></script>
```
Thay thành
```html
        <script{JS_TYPE}<!-- BEGIN: ext --> src="{JS_SRC}"<!-- END: ext -->><!-- BEGIN: int -->{JS_CONTENT}<!-- END: int --></script>
```

**Giao diện news**

- Nếu site của bạn có themes/ten-theme/modules/news/detail.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/666ebb529397b7ebb73ae6fc6d8adcbf44445914#diff-c1b0c574db07bd6968d9400f57b4e7bfe9b4486b6f62f8836ec285462a4cf9f1)
- Nếu site của bạn có themes/ten-theme/modules/news/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/666ebb529397b7ebb73ae6fc6d8adcbf44445914#diff-9e8df355e97062a88eee5c3c795d4f720629201b5f421a42e0495efb99a1c10c)

## 28/04/2025 Cải tiến giao diện viewcat_top ở loại viewcat_two_column
- Nếu site của bạn có themes/ten-theme/modules/news/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1829850071022c9576269881455234715c34e7e3#diff-9e8df355e97062a88eee5c3c795d4f720629201b5f421a42e0495efb99a1c10c)
- Nếu site của bạn có themes/ten-theme/modules/news/viewcat_main_bottom.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1829850071022c9576269881455234715c34e7e3#diff-705830e15cff3bc857e064fc7f08e1573dd93d7b78602ab76e45951d560afb32)
- Nếu site của bạn có themes/ten-theme/modules/news/viewcat_main_left.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1829850071022c9576269881455234715c34e7e3#diff-82b4ddc014a709319fa037b6834b56524d18a3d913768c494066d4f5f5a4aaf3)
- Nếu site của bạn có themes/ten-theme/modules/news/viewcat_main_right.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1829850071022c9576269881455234715c34e7e3#diff-20c9b21020c8247c36ac1ff9c443d844b177875efceef5dab614618bab744a1a)
- Nếu site của bạn có themes/ten-theme/modules/news/viewcat_top.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1829850071022c9576269881455234715c34e7e3#diff-4000852858b989ace35e37ec6373171c52decdb17c7c56e8481f9759a17dc98e)
- Nếu site của bạn có themes/ten-theme/modules/news/viewcat_two_column.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/1829850071022c9576269881455234715c34e7e3#diff-63fbb6dbc7999d94cd93238ffeefb14f15d550d5622fec32e82d7701e68ea1a6)

## 21/04/2025 Sửa lỗi thêm nhiều passkey
```sql
ALTER TABLE `nv5_users_passkey` DROP INDEX `userhandle`, ADD UNIQUE KEY ukeyid (userhandle(40), keyid(151)), ADD KEY userhandle (userhandle);
```

## 10/04/2025 Đổi bí danh trở lại thành tên đăng nhập
```sql
UPDATE `nv5_emailtemplates` SET default_subject=REPLACE(default_subject, "Bí danh", "Tên đăng nhập"), default_content=REPLACE(default_content, "Bí danh", "Tên đăng nhập"), vi_title=REPLACE(vi_title, "Bí danh", "Tên đăng nhập"), vi_subject=REPLACE(vi_subject, "Bí danh", "Tên đăng nhập"), vi_content=REPLACE(vi_content, "Bí danh", "Tên đăng nhập");
```

## 06/04/2025 Cập nhật tương thích php 8.4
Nếu site của bạn có themes/ten-theme/theme_error_info.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/e4800d42b24aefac8e524d63cd3fcb5f1d46c1b6#diff-cc291f9096494839b051bb29de5b72fe96d2344c21b518094e030cb1c6937e31L66-R84)

## 02/04/2025 Sửa tính năng block phụ của news 
```sql
CREATE TABLE nv5_vi_modblocks (
  module_name varchar(50) NOT NULL COMMENT 'Tên module',
  tag varchar(100) NOT NULL COMMENT 'Tag của khối block',
  ini_tag varchar(160) NOT NULL COMMENT 'Tag tương đương trong config ini',
  title varchar(250) NOT NULL DEFAULT '' COMMENT 'Tên gọi nếu có',
  UNIQUE KEY modblock (module_name, tag),
  KEY module_name (module_name),
  KEY tag (tag)
) ENGINE=InnoDB COMMENT 'Vị trí block tùy chỉnh theo từng module';
```
Chú ý đa ngôn ngữ thì thêm trên các ngôn ngữ khác nữa.

Chạy SQL sau để cập nhật dữ liệu. Yêu cầu MySQL >= 8.0 hoặc MariaDB >= 10.0.5:
```sql
UPDATE nv5_vi_blocks_groups
SET position = CONCAT(
    '[CUSTOM_',
    REGEXP_REPLACE(
        SUBSTRING_INDEX(SUBSTRING_INDEX(position, '[', -1), ']', 1),
        '^([^-]+)-([^_]+)_BOTTOMCAT_', 
        '\\1_\\2_BCAT'
    ),
    ']'
)
WHERE position REGEXP '_BOTTOMCAT_';

UPDATE nv5_vi_blocks_groups
SET position = CONCAT(
    '[CUSTOM_',
    REGEXP_REPLACE(
        SUBSTRING_INDEX(SUBSTRING_INDEX(position, '[', -1), ']', 1),
        '^([^-]+)-([^_]+)_TOPCAT_', 
        '\\1_\\2_TCAT'
    ),
    ']'
)
WHERE position REGEXP '_TOPCAT_';
```
Chú ý đa ngôn ngữ thì chạy trên các ngôn ngữ khác nữa.    
Sau khi chạy xong vào dọn dẹp hệ thống để xóa cache.

Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì mở lên tìm trong hàm viewsubcat_main
```php 
            $_block_topcat_by_id = '[' . strtoupper($module_name) . '_TOPCAT_' . $array_row_i['catid'] . ']';
            if (in_array('1', $array_row_i['ad_block_cat'], true)) {
                if (!nv_check_block_topcat_news($array_row_i['catid'])) {
                    nv_add_block_topcat_news($array_row_i['catid']);
                }
                $xtpl->assign('BLOCK_TOPCAT', $_block_topcat_by_id);
                $xtpl->parse('main.listcat.block_topcat');
            } else {
                if (nv_check_block_topcat_news($array_row_i['catid'])) {
                    nv_remove_block_topcat_news($array_row_i['catid']);
                }
            }

            $_block_bottomcat_by_id = '[' . strtoupper($module_name) . '_BOTTOMCAT_' . $array_row_i['catid'] . ']';
            if (in_array('2', $array_row_i['ad_block_cat'], true)) {
                if (!nv_check_block_block_botcat_news($array_row_i['catid'])) {
                    nv_add_block_botcat_news($array_row_i['catid']);
                }
                $xtpl->assign('BLOCK_BOTTOMCAT', $_block_bottomcat_by_id);
                $xtpl->parse('main.listcat.block_bottomcat');
            } else {
                if (nv_check_block_block_botcat_news($array_row_i['catid'])) {
                    nv_remove_block_botcat_news($array_row_i['catid']);
                }
            }
```
Sửa thành
```php
            if (in_array('1', $array_row_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_TOPCAT', nv_tag2pos_block(nv_get_blcat_tag($array_row_i['catid'], 1)));
                $xtpl->parse('main.listcat.block_topcat');
            }
            if (in_array('2', $array_row_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_BOTTOMCAT', nv_tag2pos_block(nv_get_blcat_tag($array_row_i['catid'], 2)));
                $xtpl->parse('main.listcat.block_bottomcat');
            }
```
Tìm trong hàm viewcat_two_column
```php
            // Block Top
            $array_catpage_i['ad_block_cat'] = isset($array_catpage_i['ad_block_cat']) ? explode(',', $array_catpage_i['ad_block_cat']) : [];
            if (($a + 1) % 2) {
                $_block_topcat_by_id = '[' . strtoupper($module_name) . '_TOPCAT_' . $array_catpage_i['catid'] . ']';
                if (in_array('1', $array_catpage_i['ad_block_cat'], true)) {
                    if (!nv_check_block_topcat_news($array_catpage_i['catid'])) {
                        nv_add_block_topcat_news($array_catpage_i['catid']);
                    }
                    $xtpl->assign('BLOCK_TOPCAT', $_block_topcat_by_id);
                    $xtpl->parse('main.loopcat.block_topcat');
                } else {
                    if (nv_check_block_topcat_news($array_catpage_i['catid'])) {
                        nv_remove_block_topcat_news($array_catpage_i['catid']);
                    }
                }
            }

            // Block Bottom
            if ($a % 2) {
                $_block_bottomcat_by_id = '[' . strtoupper($module_name) . '_BOTTOMCAT_' . $array_catpage_i['catid'] . ']';
                if (in_array('2', $array_catpage_i['ad_block_cat'], true)) {
                    if (!nv_check_block_block_botcat_news($array_catpage_i['catid'])) {
                        nv_add_block_botcat_news($array_catpage_i['catid']);
                    }
                    $xtpl->assign('BLOCK_BOTTOMCAT', $_block_bottomcat_by_id);
                    $xtpl->parse('main.loopcat.block_bottomcat');
                } else {
                    if (nv_check_block_block_botcat_news($array_catpage_i['catid'])) {
                        nv_remove_block_botcat_news($array_catpage_i['catid']);
                    }
                }
            }
```
Sửa thành
```php
            // Block Top
            $array_catpage_i['ad_block_cat'] = isset($array_catpage_i['ad_block_cat']) ? explode(',', $array_catpage_i['ad_block_cat']) : [];
            if (($a + 1) % 2 and in_array('1', $array_catpage_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_TOPCAT', nv_tag2pos_block(nv_get_blcat_tag($array_catpage_i['catid'], 1)));
                $xtpl->parse('main.loopcat.block_topcat');
            }

            // Block Bottom
            if ($a % 2 and in_array('2', $array_catpage_i['ad_block_cat'], true)) {
                $xtpl->assign('BLOCK_BOTTOMCAT', nv_tag2pos_block(nv_get_blcat_tag($array_catpage_i['catid'], 2)));
                $xtpl->parse('main.loopcat.block_bottomcat');
            }
```

## 22/03/2025 Sửa event không hoạt động trên Cloudflare
Tìm toàn bộ trong giao diện của bạn từ khóa `"unload"` và `'unload'`, với những kết quả tìm thấy kiểm tra nếu nó là của lệnh
```js 
$(window).on("unload", function() {
```
Thì sửa lại thành 
```js 
$(window).on("beforeunload", function() {
```

## 09/03/2025 Tối ưu phần modal site
Nếu giao diện của bạn có themes/ten-theme/modules/users/getuserid.tpl mở lên tìm:
```html 
                    $('#sitemodal').modal('hide');
                    window.location.href = window.location.href;
```
Sửa thành 
```html
                    modalHide();
                    location.reload();
```

Nếu giao diện của bạn có themes/default/js/users.js mở lên tìm hàm `usageTermsShow` trong đó tìm đoạn 
```js 
            if ($('#sitemodal').length) {
                if (!$('#sitemodalTerm').length) {
                    $('body').append('<div id="sitemodalTerm" class="modal fade" role="dialog">' + $('#sitemodal').html() + '</div>')
                }
                "" != t && 'undefined' != typeof t && $("#sitemodalTerm .modal-content").prepend('<div class="modal-header"><h2 class="modal-title">' + t + '</h2></div>');
                $("#sitemodalTerm").find(".modal-title").html(t);
                $("#sitemodalTerm").find(".modal-body").html(e);
                $('#sitemodalTerm').on('hidden.bs.modal', function() {
                    $("#sitemodalTerm .modal-content").find(".modal-header").remove()
                });
                $("#sitemodalTerm").modal({
                    backdrop: "static"
                })
            } else {
                alert(strip_tags(e))
            }
```
Sửa lại thành 
```js 
            if (!$('#sitemodalTerm').length) {
                $('body').append(`<div id="sitemodalTerm" class="modal fade" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="${nukeviet.i18n.close}"><span aria-hidden="true">&times;</span></button>
                                <div class="modal-title h2"></div>
                            </div>
                            <div class="modal-body"></div>
                        </div>
                    </div>
                </div>`);
            }
            $("#sitemodalTerm").find(".modal-title").html(`<strong>${t}</strong>`);
            $("#sitemodalTerm").find(".modal-body").html(e);
            $("#sitemodalTerm").modal({
                backdrop: "static"
            });
```

## 07/03/2025 Đưa modalShow về core
**modalShow**  
Nếu giao diện của bạn muốn tùy chỉnh riêng hàm modalShow thì: 
- Chép hai hàm `modalShow` và `modalShowByObj` từ assets/js/site.js sang js của giao diện của bạn, thường trong themes/ten-theme/js/main.js. Lưu ý chép ở site.js trước thời điểm lấy code mới về.
- Mở themes/ten-theme/js/main.js thêm vào
```js
function modalHide() {
    $('#sitemodal').modal('hide');
}
```

Nếu giao diện của bạn không muốn tùy chỉnh riêng hàm modalShow mà dùng của hệ thống thì:   
- Trong themes/ten-theme/layout/footer_extended.tpl tìm và xóa đoạn
```html
    <!-- SiteModal Required!!! -->
    <div id="sitemodal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <i class="fa fa-spinner fa-spin"></i>
                </div>
                <button type="button" class="close" data-dismiss="modal"><span class="fa fa-times"></span></button>
            </div>
        </div>
    </div>
```
- Ghi đè các biến css để có màu sắc các thành phần core tương thích với giao diện của bạn như [ở đây](https://github.com/nukeviet/nukeviet/commit/add4536537bc233e12c898fd258909eb54e129f6). Danh sách các biến có thể ghi đè hãy đọc tại:
    - https://github.com/nukeviet/nukeviet/blob/add4536537bc233e12c898fd258909eb54e129f6/scss/core/_root.scss
    - https://github.com/nukeviet/nukeviet/blob/add4536537bc233e12c898fd258909eb54e129f6/scss/core/_forms.scss#L75-L88

**Các phần khác**
- Trong themes/ten-theme/layout/footer_only.tpl tìm và xóa đoạn 
```html
        <!-- Captcha-Modal Required!!! -->
        <div id="modal-img-captcha" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <div class="modal-title">{LANG.securitycode1}</div>
                    </div>
                    <div class="modal-body text-center">
                        <div class="margin-bottom">
                            <img class="captchaImg mr-1" src="{ASSETS_STATIC_URL}/images/pix.svg" width="{NV_GFX_WIDTH}" height="{NV_GFX_HEIGHT}" alt="" title="" /><span class="pointer" data-toggle="change_captcha" data-obj="#modal-captcha-value" title="{LANG.captcharefresh}"><em class="fa fa-refresh"></em></span>
                        </div>
                        <div class="margin-bottom">
                            <div>
                                <p>{LANG.securitycode}</p>
                                <p><input type="text" id="modal-captcha-value" value="" class="form-control display-inline-block required" maxlength="{NV_GFX_NUM}" style="width:200px" data-toggle="enterToEvent" data-obj="#modal-captcha-button" data-obj-event="click"/></p>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <p><button type="button" id="modal-captcha-button" class="btn btn-primary">{LANG.confirm}</button></p>
                    </div>
                </div>
            </div>
        </div>
```
- Mở themes/ten-theme/js/main.js thêm vào cuối:  
```js
// Fix bootstrap multiple modal
$(document).on({
    'show.bs.modal': function() {
        var zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function() {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    },
    'hidden.bs.modal': function() {
        if ($('.modal:visible').length > 0) {
            setTimeout(function() {
                $(document.body).addClass('modal-open');
            }, 0);
        }
    }
}, '.modal');
```
- Mở themes/ten-theme/js/contact.js nếu có tìm 
```js
                if (!($(event.target).closest("#contactButton").length || $(event.target).closest(".modal").length)) {
```
Sửa thành 
```js 
                if (!($(event.target).closest("#contactButton").length || $(event.target).closest(".modal").length || $(event.target).closest(".cr-md").length || $(event.target).closest(".cr-cap").length)) {
```
- Tìm trong themes/ten-theme/js/main.js sửa 
```js
    $(document).on('click', function(event) {
        if (tip_active && !($(event.target).closest("[data-toggle=tip]", this).length || $(event.target).closest("#tip", this).length || $(event.target).closest(".modal").length)) {
            tipHide()
        } else if (ftip_active && !($(event.target).closest("[data-toggle=ftip]", this).length || $(event.target).closest("#ftip", this).length || $(event.target).closest(".modal").length)) {
            ftipHide()
        }
    });
```
Thành  
```js
    $(document).on('click', function(event) {
        if (tip_active && !(
            $(event.target).closest("[data-toggle=tip]", this).length ||
            $(event.target).closest("#tip", this).length ||
            $(event.target).closest(".modal").length ||
            $(event.target).closest(".cr-md").length ||
            $(event.target).closest(".cr-cap").length
        )) {
            tipHide();
        } else if (ftip_active && !(
            $(event.target).closest("[data-toggle=ftip]", this).length ||
            $(event.target).closest("#ftip", this).length ||
            $(event.target).closest(".modal").length ||
            $(event.target).closest(".cr-md").length ||
            $(event.target).closest(".cr-cap").length
        )) {
            ftipHide();
        }
    });
```
- Tìm trong css themes/ten-theme/css/style.css: 
    - Xóa các đoạn css bắt đầu bằng `#sitemodal`
    - Xóa đoạn 
```css
.nv-recaptcha-default {
    margin: 0 auto;
    width: 304px;
    height: 78px;
}

.nv-recaptcha-compact {
    margin: 0 auto;
    width: 164px;
    height: 144px;
}

.grecaptcha-badge {
    visibility: hidden;
}
```

  - Bổ sung nếu chưa có đoạn như này hoặc font-size cho thẻ html 
    
```css  
html {
    font-size: 16px;
}
```
- Nếu giao diện có themes/ten-theme/js/two-step-verification.js thì mở lên tìm xóa đoạn
```js 
    // View backupcode
    $('[data-toggle="viewcode"]').click(function(e) {
        e.preventDefault();
        modalShowByObj($(this).attr('href'));
    });
```
- Nếu giao diện của bạn có themes/ten-theme/system/admin_toolbar.tpl thì mở lên tìm 
```css 
    z-index: 10000;
```
Sửa thành
```css 
    z-index: 1055;
```

**Phần tùy chọn**  
Có thể tùy chỉnh giao diện các thành phần core modal, modal captcha, button thông qua các biến css như sau:
```css 
:root {
    --cr-md-zindex: 1057;
    --cr-md-zindex-backdrop: 1056;
    --cr-md-backdrop-bg: #000;
    --cr-md-backdrop-opacity: 0.5;
    --cr-md-md-width: 500px;
    --cr-md-content-border-radius: 0.375rem;
    --cr-md-content-border-color: rgba(255, 255, 255, 0.15);
    --cr-md-content-inner-border-radius: calc(0.375rem - 1px);
    --cr-md-header-font-size: 1.25rem;
    --cr-md-header-font-weight: 500;
    --cr-cap-zindex: 9901;
    --cr-cap-zindex-backdrop: 9900;
    --cr-cap-backdrop-bg: #000;
    --cr-cap-backdrop-opacity: 0.5;
    --cr-cap-md-width: 500px;
    --cr-cap-content-border-radius: 0.375rem;
    --cr-cap-content-border-color: rgba(255, 255, 255, 0.15);
    --cr-cap-content-inner-border-radius: calc(0.375rem - 1px);
    --cr-cap-header-font-size: 1.25rem;
    --cr-cap-header-font-weight: 500;
    --cr-btn-close-color: #000;
    --cr-btn-close-bg: url(data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e);
    --cr-btn-close-opacity: 0.5;
    --cr-btn-close-hover-opacity: 0.75;
    --cr-btn-close-focus-opacity: 1;
    --cr-btn-close-disabled-opacity: 0.25;
    --cr-btn-close-white-filter: invert(1) grayscale(100%) brightness(200%);
    --cr-input-border-radius: 0.375rem;
    --cr-input-focus-border-color: #86b7fe;
    --cr-btn-padding-y: 0.375rem;
    --cr-btn-padding-x: 0.75rem;
    --cr-btn-line-height: 1.5;
    --cr-btn-border-radius: 0.375rem;
    --cr-danger: #dc3545;
}

:root, [data-bs-theme=light], [data-theme=light] {
    --cr-md-content-bg: #fff;
    --cr-cap-content-bg: #fff;
    --cr-input-bg: #fff;
    --cr-input-focus-bg: #fff;
    --cr-border-color: #dee2e6;
}

.cr-btn-primary {
    --cr-btn-color: #fff;
    --cr-btn-bg: #0d6efd;
    --cr-btn-border-color: #0d6efd;
    --cr-btn-hover-color: #fff;
    --cr-btn-hover-bg: #0b5ed7;
    --cr-btn-hover-border-color: #0a58ca;
    --cr-btn-active-color: #fff;
    --cr-btn-active-bg: #0a58ca;
    --cr-btn-active-border-color: #0a53be;
    --cr-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --cr-btn-disabled-color: #fff;
    --cr-btn-disabled-bg: #0d6efd;
    --cr-btn-disabled-border-color: #0d6efd;
    --cr-btn-disabled-opacity: 0.65;
}
```

## 20/02/2025 Thêm CloudFlare Turnstile
```sql
INSERT INTO nv5_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'turnstile_sitekey', ''), ('sys', 'global', 'turnstile_secretkey', '');
```

- Vào cấu hình > thiết lập an ninh > CSP thêm vào mục script-src: `*.cloudflare.com`
- Vào cấu hình > thiết lập an ninh > PP thêm vào mục picture-in-picture: `https://challenges.cloudflare.com`

Danh sách các tệp cần cập nhật ở giao diện:
- themes/ten-theme/js/voting.js
- themes/ten-theme/modules/banners/addads.tpl
- themes/ten-theme/modules/comment/main.tpl
- themes/ten-theme/modules/contact/form.tpl
- themes/ten-theme/modules/news/content.tpl
- themes/ten-theme/modules/news/report.tpl
- themes/ten-theme/modules/news/sendmail.tpl
- themes/ten-theme/modules/users/confirm_pass.tpl
- themes/ten-theme/modules/users/login_form.tpl
- themes/ten-theme/modules/users/lostactivelink.tpl
- themes/ten-theme/modules/users/lostpass_form.tpl
- themes/ten-theme/modules/users/register_form.tpl
- themes/ten-theme/modules/voting/global.voting.tpl
- themes/ten-theme/modules/voting/main.tpl
Các cập nhật sửa như [ở đây](https://github.com/nukeviet/nukeviet/commit/a7c5e5ff389beb71d8bd5145ec592fdfc3359777#diff-ec755646bdb42a3e89d55808ab078654ff7bd198e4a3a79160e965df891ca1e3)

Đọc hướng dẫn chung dưới đây:

### Cập nhật code module: 
- Tìm đoạn code sau:
```php
if ($module_captcha == 'recaptcha') {
    $post['captcha'] = $nv_Request->get_title('g-recaptcha-response', 'post', '');
} elseif ($module_captcha == 'captcha') {
    // Xác định giá trị của captcha nhập vào nếu sử dụng captcha hình
    $post['captcha'] = $nv_Request->get_title('captcha', 'post', '');
```
bổ sung thêm điều kiện
```php
elseif ($module_captcha == 'turnstile') {
    // Xác định giá trị của captcha nhập vào nếu sử dụng Turnstile
    $post['captcha'] = $nv_Request->get_title('cf-turnstile-response', 'post', '');
}
```
- Tìm dòng code sau (nếu có)
```php
$captcha_type = (empty($module_config['comment']['captcha_type']) or in_array($module_config['comment']['captcha_type'], ['captcha', 'recaptcha'], true)) ? $module_config['comment']['captcha_type'] : 'captcha';
```
sửa thành (thêm `turnstile` vào array kiểm tra kiểu catpcha
```php
$captcha_type = (empty($module_config['comment']['captcha_type']) or in_array($module_config['comment']['captcha_type'], ['captcha', 'recaptcha', 'turnstile'], true)) ? $module_config['comment']['captcha_type'] : 'captcha';
```
### Sửa theme (đối với Xtemplate)
- Tìm trong file `.tpl` dòng sau
```html
<form action= ... <!-- BEGIN: captcha --> data-captcha="nv_seccode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
bổ sung thêm `<!-- BEGIN: turnstile --> data-turnstile="1"<!-- END: turnstile -->` vào sau `<!-- END: recaptcha3 -->`
```html
<form action= ... <!-- BEGIN: captcha --> data-captcha="nv_seccode"<!-- END: captcha --><!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha --><!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 --><!-- BEGIN: turnstile --> data-turnstile="1"<!-- END: turnstile -->>
```
- Đối với phần xử lý theme php, tìm đoạn code sau
```php
if ($module_captcha == 'recaptcha' and $global_config['recaptcha_ver'] == 3) {
    // Nếu dùng reCaptcha v3
    $xtpl->parse('main.recaptcha3');
} elseif ($module_captcha == 'recaptcha' and $global_config['recaptcha_ver'] == 2) {
    // Nếu dùng reCaptcha v2
    $xtpl->assign('RECAPTCHA_ELEMENT', 'recaptcha' . nv_genpass(8));
    $xtpl->parse('main.recaptcha.default');
    $xtpl->parse('main.recaptcha');
} elseif ($module_captcha == 'captcha') {
    $xtpl->assign('N_CAPTCHA', $nv_Lang->getGlobal('securitycode'));
    $xtpl->parse('main.captcha');
}
```
Bổ sung thêm điều kiện
```php
elseif ($module_captcha == 'turnstile') {
    $xtpl->parse('main.turnstile');
}
``` 
### Sửa theme (đối với Smarty)
- Tìm trong file `.tpl` dòng sau
```smarty
<form action= ... {if $CAPTCHA == 'captcha'} data-captcha="captcha"{elseif $CAPTCHA == 'recaptcha'} data-recaptcha2="1"{elseif $CAPTCHA == 'recaptcha3'} data-recaptcha3="1"{/if}>
```
Bổ sung thêm điều kiện vào cuối
```smarty
{elseif $CAPTCHA == 'turnstile'} data-turnstile="1"
```
- Phần xử lý theme php, tìm đoạn sau
```php
$captcha = '';
if ($module_captcha == 'recaptcha' and $global_config['recaptcha_ver'] == 3) {
    $captcha = 'recaptcha3';
} elseif ($module_captcha == 'recaptcha' and $global_config['recaptcha_ver'] == 2) {
    $captcha = 'recaptcha';
} elseif ($module_captcha == 'captcha') {
    $captcha = 'captcha';
}
```
bổ sung thêm điều kiện
```php
} elseif ($module_captcha == 'turnstile') {
    $captcha = 'turnstile';
```

## 14/02/2025 thêm cấu hình tiêu đề cho các block
```sql
ALTER TABLE `nv5_vi_blocks_groups` ADD `heading` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Thẻ heading mong muốn' AFTER `template`;
```

Cập nhật giao diện themes/ten-theme/theme.php như [ở đây](https://github.com/nukeviet/nukeviet/commit/008a93b66fdc58a42e1b6bb5746d4052c5129f3c#diff-8c3298ef09d2a43b81f55a1714532a6896feafec7e29b029691dbc4e2dc4827e)


## 13/02/2025 cập nhật nút đăng nhập user button
- Nếu giao diện của bạn có themes/ten-theme/modules/users/block.user_button.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/3dbe227c9960edcdc0d40ff817ed1da559b86e07#diff-7480aad99738afc7ff257f438024b4868bd20db54baeea1130a875d9e2bafb47)

## 13/02/2025 cập nhật tính năng đăng nhập OpenID
- Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/f41b3d0249bddfc0147bed3c98957fef6e06dbeb#diff-0029cf87b6d4c6d1368b6c50b27835783a9ea5d3261ba918fcf0d55ca9753959)
- Nếu giao diện của bạn có themes/ten-theme/modules/users/openid_callback.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/f41b3d0249bddfc0147bed3c98957fef6e06dbeb#diff-ab18fc50c10f1836945c239cb161f38f5a82ba2fbeb692ff56edc8d90215a1c7)
- Cập nhật themes/ten-theme/layout/footer_only.tpl như [ở đây](https://github.com/nukeviet/nukeviet/commit/f41b3d0249bddfc0147bed3c98957fef6e06dbeb#diff-e7d6c7961e834b27d9823be2f26f3c16f67f2e2fd1d9007040a1405a238d1a9b)

## 12/02/2025 cải tiến đăng nhập
- Nếu giao diện của bạn có themes/ten-theme/modules/users/block.login.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/67c203c0fad1bdcc65bd204b6d3e4ead5d0e1dd5#diff-69c738b23a5c94899364995a4256953699422ddecb046a378cfd7c6013f20bee)
- Nếu giao diện của bạn có themes/ten-theme/modules/users/block.user_button.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/67c203c0fad1bdcc65bd204b6d3e4ead5d0e1dd5#diff-7480aad99738afc7ff257f438024b4868bd20db54baeea1130a875d9e2bafb47)

## 29/01/2025 đổi link passkey từ mload sang login function 
Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì tìm xóa:
```php
    $xtpl->assign('PASSKEY_AUTH', mload_url_generate($module_name, 'login'));
```
Nếu giao diện của bạn có themes/ten-theme/js/users.js thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/99a1553bd973eb287b08e795f767c4d0844b5dbc#diff-e49466b97a275bf5ce47b6e5ae17426551e4204a38bbd56efa6bfa612ce6ba39)   
Nếu giao diện của bạn có themes/ten-theme/modules/users/login_form.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/99a1553bd973eb287b08e795f767c4d0844b5dbc#diff-2982343cc8b9e2c84fc1503a6d6ded0cd81dfb0d892218fd7460c74a419aac4c)

## 28/01/2025 tích hợp passkey
```sql
CREATE TABLE IF NOT EXISTS nv5_users_passkey (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    userid mediumint(8) unsigned NOT NULL DEFAULT '0',
    keyid varchar(180) NOT NULL DEFAULT '' COMMENT 'Key ID',
    publickey text NOT NULL COMMENT 'Public key',
    userhandle varchar(100) NOT NULL DEFAULT '' COMMENT 'User handle',
    counter int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Bộ đếm phát hiện thiết bị fake',
    aaguid varchar(50) NOT NULL DEFAULT '' COMMENT 'GUID thiết bị',
    type varchar(50) NOT NULL DEFAULT '' COMMENT 'Loại, thường chỉ là public-key',
    created_at int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Tạo',
    last_used_at int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Lần cuối sử dụng',
    clid varchar(32) NOT NULL DEFAULT '' COMMENT 'ID trình duyệt tạo ra nó',
    enable_login tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Cho phép đăng nhập hay không',
    nickname varchar(100) NOT NULL DEFAULT '' COMMENT 'Đặt tên gợi nhớ',
    PRIMARY KEY (id),
    UNIQUE KEY uid (userid, keyid),
    UNIQUE KEY userhandle (userhandle)
) ENGINE=MyISAM COMMENT 'Passkey của thành viên để đăng nhập/xác thực 2 bước';
ALTER TABLE nv5_users ADD pref_2fa tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Xác thực 2 bước ưu tiên: 0 chưa chọn để hệ thống tự xác định, 1 mã ứng dụng, 2 khóa truy cập' AFTER `secretkey`;
ALTER TABLE `nv5_users_login` CHANGE `openid` `mode_extra` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `nv5_users` ADD last_passkey varchar(100) NOT NULL DEFAULT '' COMMENT 'Nickname của passkey cuối cùng' AFTER last_openid;
ALTER TABLE `nv5_users` ADD sec_keys smallint(4) unsigned NOT NULL DEFAULT '0' COMMENT 'Số khóa bảo mật hoặc passkey' AFTER pref_2fa;
```

Thêm function cho module two-step-verification:
```sql
INSERT INTO `nv5_vi_modfuncs` (`func_id`, `func_name`, `alias`, `func_custom_name`, `func_site_title`, `description`, `in_module`, `show_func`, `in_submenu`, `subweight`, `setting`) VALUES (NULL, 'qrimg', 'qrimg', 'QR Image', '', '', 'two-step-verification', '0', '0', '4', '');
```

Chú ý chạy trên tất cả các ngôn ngữ, ví dụ có tiếng Anh chạy thêm:
```sql
INSERT INTO `nv5_en_modfuncs` (`func_id`, `func_name`, `alias`, `func_custom_name`, `func_site_title`, `description`, `in_module`, `show_func`, `in_submenu`, `subweight`, `setting`) VALUES (NULL, 'qrimg', 'qrimg', 'QR Image', '', '', 'two-step-verification', '0', '0', '4', '');
```

Chạy SQL sau để thêm các mẫu email mới nếu chỉ có tiếng Việt:
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`) VALUES
('vi', 'users', 'users', 28, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa bảo mật đã được thêm vào tài khoản của bạn', '{$greeting_user}<br /><br />Một khóa bảo mật có tên &quot;{$security_key}&quot; vừa được thêm vào tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\n<p>Chúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$tstep_link}\">trang quản lí xác thực hai bước</a> để xem lại các khóa bảo mật. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.</p>\nNhắc nhở: Bạn đã lưu trữ mã dự phòng của mình chưa? Nếu chưa xin vui lòng dành chút thời gian tải xuống và lưu trữ cẩn thận, vì đây là phương án cuối cùng đảm bảo bạn có thể truy cập vào tài khoản trong trường hợp mất các thiết bị để truy cập các phương án xác thực hai bước. Bạn có thể <a href=\"{$code_link}\">tải chúng xuống tại đây</a>.', 'Email thêm khóa bảo mật', '', ''),
('vi', 'users', 'users', 29, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa đăng nhập đã được thêm vào tài khoản của bạn', '{$greeting_user}<br /><br />Một khóa đăng nhập có tên &quot;{$passkey}&quot; vừa được thêm vào tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\nChúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$passkey_link}\">trang quản lí khóa đăng nhập</a> để xem lại các khóa đăng nhập. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.', 'Email thêm khóa đăng nhập', '', ''),
('vi', 'users', 'users', 30, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa bảo mật đã bị xóa khỏi tài khoản của bạn', '{$greeting_user}<br /><br />Khóa bảo mật &quot;{$security_key}&quot; vừa bị xóa khỏi tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\n<p>Chúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$tstep_link}\">trang quản lí xác thực hai bước</a> để xem lại các khóa bảo mật. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.</p>\nNhắc nhở: Bạn đã lưu trữ mã dự phòng của mình chưa? Nếu chưa xin vui lòng dành chút thời gian tải xuống và lưu trữ cẩn thận, vì đây là phương án cuối cùng đảm bảo bạn có thể truy cập vào tài khoản trong trường hợp mất các thiết bị để truy cập các phương án xác thực hai bước. Bạn có thể <a href=\"{$code_link}\">tải chúng xuống tại đây</a>.', 'Email xóa khóa bảo mật', '', ''),
('vi', 'users', 'users', 31, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa đăng nhập đã bị xóa khỏi tài khoản của bạn', '{$greeting_user}<br /><br />Khóa đăng nhập có tên &quot;{$passkey}&quot; vừa bị xóa khỏi tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\nChúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$passkey_link}\">trang quản lí khóa đăng nhập</a> để xem lại các khóa đăng nhập. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.', 'Email xóa khóa đăng nhập', '', '');
```

Chạy SQL sau để thêm các mẫu email mới nếu có tiếng Việt + Tiếng Anh:
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`, `en_title`, `en_subject`, `en_content`) VALUES
('vi', 'users', 'users', 28, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa bảo mật đã được thêm vào tài khoản của bạn', '{$greeting_user}<br /><br />Một khóa bảo mật có tên &quot;{$security_key}&quot; vừa được thêm vào tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\n<p>Chúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$tstep_link}\">trang quản lí xác thực hai bước</a> để xem lại các khóa bảo mật. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.</p>\nNhắc nhở: Bạn đã lưu trữ mã dự phòng của mình chưa? Nếu chưa xin vui lòng dành chút thời gian tải xuống và lưu trữ cẩn thận, vì đây là phương án cuối cùng đảm bảo bạn có thể truy cập vào tài khoản trong trường hợp mất các thiết bị để truy cập các phương án xác thực hai bước. Bạn có thể <a href=\"{$code_link}\">tải chúng xuống tại đây</a>.', 'Email thêm khóa bảo mật', '', '', 'Email adding security key', 'A security key has been added to your account', '{$greeting_user}<br /><br />A security key named &quot;{$security_key}&quot; has just been added to your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\n<p>We send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$tstep_link}\">two-step authentication management page</a> to review the security keys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.</p>\nReminder: Have you stored your backup codes? If not, please take a moment to download and store them carefully, as they are the last resort to ensure you can access your account in case you lose the devices used for two-step authentication. You can <a href=\"{$code_link}\">download them here</a>.'),
('vi', 'users', 'users', 29, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa đăng nhập đã được thêm vào tài khoản của bạn', '{$greeting_user}<br /><br />Một khóa đăng nhập có tên &quot;{$passkey}&quot; vừa được thêm vào tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\nChúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$passkey_link}\">trang quản lí khóa đăng nhập</a> để xem lại các khóa đăng nhập. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.', 'Email thêm khóa đăng nhập', '', '', 'Email adding passkey', 'A passkey has been added to your account', '{$greeting_user}<br /><br />A passkey named &quot;{$passkey}&quot; has just been added to your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\nWe send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$passkey_link}\">passkey management page</a> to review the passkeys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.'),
('vi', 'users', 'users', 30, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa bảo mật đã bị xóa khỏi tài khoản của bạn', '{$greeting_user}<br /><br />Khóa bảo mật &quot;{$security_key}&quot; vừa bị xóa khỏi tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\n<p>Chúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$tstep_link}\">trang quản lí xác thực hai bước</a> để xem lại các khóa bảo mật. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.</p>\nNhắc nhở: Bạn đã lưu trữ mã dự phòng của mình chưa? Nếu chưa xin vui lòng dành chút thời gian tải xuống và lưu trữ cẩn thận, vì đây là phương án cuối cùng đảm bảo bạn có thể truy cập vào tài khoản trong trường hợp mất các thiết bị để truy cập các phương án xác thực hai bước. Bạn có thể <a href=\"{$code_link}\">tải chúng xuống tại đây</a>.', 'Email xóa khóa bảo mật', '', '', 'Email deleting security key', 'Security key has been removed from your account', '{$greeting_user}<br /><br />The security key named &quot;{$security_key}&quot; has just been removed from your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\n<p>We send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$tstep_link}\">two-step authentication management page</a> to review the security keys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.</p>\nReminder: Have you stored your backup codes? If not, please take a moment to download and store them carefully, as they are the last resort to ensure you can access your account in case you lose the devices used for two-step authentication. You can <a href=\"{$code_link}\">download them here</a>.'),
('vi', 'users', 'users', 31, '3', '', 3, 1737947920, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Khóa đăng nhập đã bị xóa khỏi tài khoản của bạn', '{$greeting_user}<br /><br />Khóa đăng nhập có tên &quot;{$passkey}&quot; vừa bị xóa khỏi tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\nChúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$passkey_link}\">trang quản lí khóa đăng nhập</a> để xem lại các khóa đăng nhập. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.', 'Email xóa khóa đăng nhập', '', '', 'Email deleting passkey', 'Passkey has been removed from your account', '{$greeting_user}<br /><br />The passkey named &quot;{$passkey}&quot; has just been removed from your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\nWe send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$passkey_link}\">passkey management page</a> to review the passkeys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.'),
('en', 'users', 'users', 28, '3', '', 3, 1737948502, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'A security key has been added to your account', '{$greeting_user}<br /><br />A security key named &quot;{$security_key}&quot; has just been added to your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\n<p>We send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$tstep_link}\">two-step authentication management page</a> to review the security keys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.</p>\nReminder: Have you stored your backup codes? If not, please take a moment to download and store them carefully, as they are the last resort to ensure you can access your account in case you lose the devices used for two-step authentication. You can <a href=\"{$code_link}\">download them here</a>.', 'Email thêm khóa bảo mật', 'Khóa bảo mật đã được thêm vào tài khoản của bạn', '{$greeting_user}<br /><br />Một khóa bảo mật có tên &quot;{$security_key}&quot; vừa được thêm vào tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\n<p>Chúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$tstep_link}\">trang quản lí xác thực hai bước</a> để xem lại các khóa bảo mật. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.</p>\nNhắc nhở: Bạn đã lưu trữ mã dự phòng của mình chưa? Nếu chưa xin vui lòng dành chút thời gian tải xuống và lưu trữ cẩn thận, vì đây là phương án cuối cùng đảm bảo bạn có thể truy cập vào tài khoản trong trường hợp mất các thiết bị để truy cập các phương án xác thực hai bước. Bạn có thể <a href=\"{$code_link}\">tải chúng xuống tại đây</a>.', 'Email adding security key', '', ''),
('en', 'users', 'users', 29, '3', '', 3, 1737948502, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'A passkey has been added to your account', '{$greeting_user}<br /><br />A passkey named &quot;{$passkey}&quot; has just been added to your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\nWe send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$passkey_link}\">passkey management page</a> to review the passkeys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.', 'Email thêm khóa đăng nhập', 'Khóa đăng nhập đã được thêm vào tài khoản của bạn', '{$greeting_user}<br /><br />Một khóa đăng nhập có tên &quot;{$passkey}&quot; vừa được thêm vào tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\nChúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$passkey_link}\">trang quản lí khóa đăng nhập</a> để xem lại các khóa đăng nhập. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.', 'Email adding passkey', '', ''),
('en', 'users', 'users', 30, '3', '', 3, 1737948502, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Security key has been removed from your account', '{$greeting_user}<br /><br />The security key named &quot;{$security_key}&quot; has just been removed from your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\n<p>We send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$tstep_link}\">two-step authentication management page</a> to review the security keys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.</p>\nReminder: Have you stored your backup codes? If not, please take a moment to download and store them carefully, as they are the last resort to ensure you can access your account in case you lose the devices used for two-step authentication. You can <a href=\"{$code_link}\">download them here</a>.', 'Email xóa khóa bảo mật', 'Khóa bảo mật đã bị xóa khỏi tài khoản của bạn', '{$greeting_user}<br /><br />Khóa bảo mật &quot;{$security_key}&quot; vừa bị xóa khỏi tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\n<p>Chúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$tstep_link}\">trang quản lí xác thực hai bước</a> để xem lại các khóa bảo mật. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.</p>\nNhắc nhở: Bạn đã lưu trữ mã dự phòng của mình chưa? Nếu chưa xin vui lòng dành chút thời gian tải xuống và lưu trữ cẩn thận, vì đây là phương án cuối cùng đảm bảo bạn có thể truy cập vào tài khoản trong trường hợp mất các thiết bị để truy cập các phương án xác thực hai bước. Bạn có thể <a href=\"{$code_link}\">tải chúng xuống tại đây</a>.', 'Email deleting security key', '', ''),
('en', 'users', 'users', 31, '3', '', 3, 1737948502, 0, '', '', '', '', '', 1, 0, 0, 0, '', 'Passkey has been removed from your account', '{$greeting_user}<br /><br />The passkey named &quot;{$passkey}&quot; has just been removed from your account on the website {$site_name}. This action originated from:\n<ul>\n    <li>Browser: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Action time: <strong>{$action_time}</strong></li>\n</ul>\nWe send this mandatory notification to your email to ensure that it was you who performed the action. If it was not you, please urgently visit the <a href=\"{$passkey_link}\">passkey management page</a> to review the passkeys. Also, <a href=\"{$pass_link}\">change your password immediately</a> to ensure safety.', 'Email xóa khóa đăng nhập', 'Khóa đăng nhập đã bị xóa khỏi tài khoản của bạn', '{$greeting_user}<br /><br />Khóa đăng nhập có tên &quot;{$passkey}&quot; vừa bị xóa khỏi tài khoản của bạn tại website {$site_name}. Hành động này xuất phát từ:\n<ul>\n    <li>Trình duyệt: <strong>{$user_agent}</strong></li>\n    <li>IP: <strong>{$ip}</strong></li>\n    <li>Thời gian thao tác: <strong>{$action_time}</strong></li>\n</ul>\nChúng tôi gửi thông báo bắt buộc này đến email của bạn để đảm bảo chính bạn là người thực hiện. Trong trường hợp không phải là bạn, vui lòng khẩn trương truy cập <a href=\"{$passkey_link}\">trang quản lí khóa đăng nhập</a> để xem lại các khóa đăng nhập. Đồng thời thực hiện <a href=\"{$pass_link}\">đổi mật khẩu ngay</a> để đảm bảo an toàn.', 'Email deleting passkey', '', '');
```

Nếu site của bạn có xác thực 2 bước trong quản trị thì truy cập cấu hình > thiết lập an ninh chỗ Các phương thức xác nhận hai bước được phép trong quản trị xem xét thêm vào Khóa truy cập

**Cập nhật CSS chính của giao diện**

Tạo thử 1 thẻ
```html
<a class="btn btn-default">Thử</a>
```
Nếu text của nó bị màu trắng thì tìm CSS chỉnh sửa:
```css
a.btn {
    color: #fff;
}
```
Thành
```css
a.btn:not(.btn-default) {
    color: #fff;
}

a.btn-default {
    color: #666;
}
```

Thêm vào:
```css
ul.list-default {
    list-style: disc!important;
    padding-left: 24px!important;
}
```

Thêm vào
```css
:root {
    --nv-primary: #337ab7;
    --nv-success: #5cb85c;
    --nv-white: #fff;
}
```

**Chỉnh sửa giao diện module two-step-verification:**

Nếu giao diện của bạn có tùy biến module two-step-verification thì xem xét xóa hoặc xóa rồi copy default sang chỉnh sửa vì module này gần như viết lại.

**Chỉnh sửa giao diện module users:**

Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì sửa như [ở đây](https://github.com/nukeviet/nukeviet/commit/83fbb5e97381bd6a5d3fafed11f0ee2ccae2a3cd#diff-0029cf87b6d4c6d1368b6c50b27835783a9ea5d3261ba918fcf0d55ca9753959).

Nếu giao diện của bạn có themes/ten-theme/css/users.css thì mở lên thêm vào cuối:
```css

.usr-flex-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.usr-flex {
    display: flex;
}

.usr-justify-between {
    justify-content: space-between;
}

.usr-align-center {
    align-items: center;
}

.usr-gap-1 {
    gap: 5px;
}

.usr-gap-2 {
    gap: 10px;
}
```

Nếu giao diện của bạn có themes/ten-theme/js/users.js thì mở nó làm các bước sau:  
Tìm hàm `login_validForm` bên trong nó xác định đoạn if `} else if (d.status == "2step") {` xóa đoạn bộ sau dòng `$("input,button", a).prop("disabled", !1);` đến hết đoạn if và thay thế bằng đoạn:
```js

                // Trình duyệt không hỗ trợ passkey
                if (d.method_key && !nukeviet.WebAuthnSupported) {
                    d.pref_method = 'app';
                    d.method_key = 0;
                }

                $('.loginstep2-' + d.pref_method, a).removeClass('hidden');
                $('.loginstep2-methods', a).data('is-key', d.method_key ? 1 : 0);
                if (!d.tfa_recovery) {
                    $('[data-toggle="2fa-choose-recovery"]', a).closest('.item').addClass('hidden');
                } else {
                    $('[data-toggle="2fa-choose-recovery"]', a).closest('.item').removeClass('hidden');
                }
                if (!d.method_key || d.pref_method == 'key') {
                    $('[data-toggle="2fa-choose"][data-method="key"]', a).closest('.item').addClass('hidden');
                } else {
                    $('[data-toggle="2fa-choose"][data-method="key"]', a).closest('.item').removeClass('hidden');
                }
                if (d.pref_method == 'app') {
                    $('[data-toggle="2fa-choose"][data-method="app"]', a).closest('.item').addClass('hidden');
                } else {
                    $('[data-toggle="2fa-choose"][data-method="app"]', a).closest('.item').removeClass('hidden');
                }

                $('.loginstep1, .loginstep2, .loginCaptcha', a).toggleClass('hidden');
```
Chú ý sau đó cần kiểm tra lại tính năng đăng nhập xong hỏi xác thực 2 bước.  

Tìm `$(function() {` thêm lên trên:
```js
// Form xác nhận mật khẩu để làm 1 việc nào quan trọng
function confirm_pass_precheck(form) {
    if (trim($('[name="password"]', form).val()) == '') {
        $('[name="password"]', form).focus();
        return false;
    }
    return true;
}
function confirm_pass_validForm(form) {
    const data = {};
    data.type = $(form).prop("method");
    data.url = $(form).prop("action");
    data.data = $(form).serialize();
    formErrorHidden(form);

    $(form).find("input,button,select,textarea").prop("disabled", true);

    $.ajax({
        type: data.type,
        cache: false,
        url: data.url,
        data: data.data,
        dataType: "json",
        success: function(res) {
            formChangeCaptcha(form);

            if ("error" == res.status) {
                $("input,button,select,textarea", form).prop("disabled", false);
                $(".tooltip-current", form).removeClass("tooltip-current");

                if (res.input && "" != res.input && $("[name='" + res.input + "']:visible", form).length) {
                    $(form).find('[name="' + res.input + '"]:visible').each(function() {
                        $(this).addClass("tooltip-current").attr("data-current-mess", res.mess);
                        validErrorShow(this);
                    });
                    return;
                }

                $(".nv-info", form).html(res.mess).addClass("error").show();
                $("html, body").animate({
                    scrollTop: $(".nv-info", form).offset().top
                }, 200);
                return;
            }

            location.reload();
        }
    });

    return false;
}

```

Bên trong đoạn `$(function() {` thêm ở cuối:
```js 
    $('body').on('submit', '[data-toggle=confirm_pass_validForm]', function() {
        return confirm_pass_validForm(this);
    });

    $('[data-toggle="validReset2fa"]').on('click', function() {
        location.reload();
    });

    // Chọn phương thức xác thực 2 bước khi đăng nhập
    $('[data-toggle="2fa-choose"]').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const methods = $('.loginstep2-methods', form);
        $('[data-toggle="2fa-choose"]', methods).closest('.item').removeClass('hidden');
        if (!methods.data('is-key')) {
            $('[data-toggle="2fa-choose"][data-method="key"]', methods).closest('.item').addClass('hidden');
        }
        $(this).closest('.item').addClass('hidden');

        const tstepCtn = $('.loginstep2', form);
        $('[type="text"]', tstepCtn).val('').each(function() {
            validErrorHidden(this);
        });
        $('[name="auth_assertion"]', form).val('');
        $('[data-toggle="passkey-error"]', form).text('').addClass('hidden');
        $('.loginstep2-item', tstepCtn).addClass('hidden');
        $('.loginstep2-' + $(this).data('method'), tstepCtn).removeClass('hidden');
    });

    // Khôi phục 2FA khi không đăng nhập được
    $('[data-toggle="2fa-choose-recovery"]').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        $('[name="cant_do_2step"]', form).val('1');
        form.submit();
    });

    // Xử lý passkey trên toàn bộ các form đăng nhập
    $('form[data-toggle="userLogin"]').each(function() {
        const form = $(this);
        if (form.data('passkey-initialized') || !nukeviet.WebAuthnSupported) {
            return;
        }
        form.data('passkey-initialized', true);

        const ctn = $('[data-toggle="passkey-ctn"]', form);
        const link = $('[data-toggle="passkey-link"]', ctn);
        const btn = $('[data-toggle="passkey-btn"]', ctn);
        const err = $('[data-toggle="passkey-error"]', ctn);
        const icon = $('i', btn);

        ctn.removeClass('hidden');

        if (nv_getCookie(nv_cookie_prefix + '_pkey') == 1) {
            btn.removeClass('hidden');
        } else {
            link.removeClass('hidden');
        }

        link.on('click', function(e) {
            e.preventDefault();
            link.addClass('hidden');
            btn.removeClass('hidden').trigger('click');
        });

        // Đăng nhập bằng passkey
        btn.on('click', function(e) {
            e.preventDefault();
            if (icon.is('.fa-spinner')) {
                return;
            }
            err.text('').addClass('hidden');
            icon.removeClass(icon.data('icon')).addClass('fa-spinner fa-pulse');
            $.ajax({
                url: ctn.data('auth-url'),
                type: 'post',
                data: {
                    create_challenge: 1
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status != 'ok') {
                        icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                        err.text(response.mess || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                        return;
                    }

                    let requestOptions = JSON.parse(response.requestOptions);
                    requestOptions.challenge = base64UrlToArrayBuffer(requestOptions.challenge);

                    try {
                        navigator.credentials.get({
                            publicKey: requestOptions
                        }).then(assertion => {
                            const data = {
                                auth_assertion: 1,
                                nv_redirect: $('[name="nv_redirect"]', form).val(),
                                assertion: JSON.stringify({
                                    id: assertion.id,
                                    type: assertion.type,
                                    rawId: arrayBufferToBase64Url(assertion.rawId),
                                    response: {
                                        clientDataJSON: arrayBufferToBase64Url(assertion.response.clientDataJSON),
                                        authenticatorData: arrayBufferToBase64Url(assertion.response.authenticatorData),
                                        signature: arrayBufferToBase64Url(assertion.response.signature),
                                        userHandle: arrayBufferToBase64Url(assertion.response.userHandle),
                                    }
                                }),
                            };
                            $.ajax({
                                url: ctn.data('auth-url'),
                                type: 'POST',
                                data: data,
                                dataType: 'json',
                                success: function (response) {
                                    if (response.status != 'ok') {
                                        icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                                        err.text(response.mess).removeClass('hidden');
                                        return;
                                    }
                                    nv_setCookie(nv_cookie_prefix + '_pkey', 1, 3650, true, 'Strict');
                                    $(".nv-info", form).html(response.mess + '<span class="load-bar"></span>').removeClass("error").addClass("success").show();
                                    $(".form-detail", form).hide();
                                    $("#other_form").hide();
                                    setTimeout(function() {
                                        if ("undefined" != typeof response.redirect && "" != response.redirect) {
                                            window.location.href = response.redirect;
                                        } else {
                                            $('#sitemodal').modal('hide');
                                            location.reload();
                                        }
                                    }, 3000);
                                },
                                error: function (xhr, status, error) {
                                    console.log(xhr, status, error);
                                    icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                                    err.text(nukeviet.i18n.WebAuthnErrors.get[error.name] || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                                }
                            });
                        }).catch(error => {
                            icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                            err.text(nukeviet.i18n.WebAuthnErrors.get[error.name] || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                        });
                    } catch (error) {
                        icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                        err.text(nukeviet.i18n.WebAuthnErrors.get[error.name] || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr, status, error);
                    icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                    err.text(nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                }
            });
        });
    });

    // Xử lý xác thực 2FA bằng WebAuthn trên tất cả các form đăng nhập
    $('form[data-toggle="userLogin"]').each(function() {
        const form = $(this);
        if (form.data('passkey-verify-initialized') || !nukeviet.WebAuthnSupported) {
            return;
        }
        form.data('passkey-verify-initialized', true);

        const ctn = $('.loginstep2-key', form);
        const btn = $('[data-toggle="passkey-verify"]', ctn);
        const err = $('[data-toggle="passkey-error"]', ctn);
        const icon = $('i', btn);

        btn.on('click', function(e) {
            e.preventDefault();
            if (icon.is('.fa-spinner')) {
                return;
            }
            $('[name="auth_assertion"]', form).val('');
            err.text('').addClass('hidden');
            icon.removeClass(icon.data('icon')).addClass('fa-spinner fa-pulse');

            const formData = new FormData(form[0]);
            formData.append('create_challenge', 1);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                cache: false,
                success: function(response) {
                    if (response.status != 'ok') {
                        icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                        err.text(response.mess || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                        return;
                    }

                    let requestOptions = JSON.parse(response.requestOptions);
                    requestOptions.challenge = base64UrlToArrayBuffer(requestOptions.challenge);
                    if (requestOptions.allowCredentials.length > 0) {
                        requestOptions.allowCredentials = requestOptions.allowCredentials.map(credential => {
                            credential.id = base64UrlToArrayBuffer(credential.id);
                            return credential;
                        });
                    }

                    try {
                        navigator.credentials.get({
                            publicKey: requestOptions
                        }).then(assertion => {
                            $('[name="auth_assertion"]', form).val(JSON.stringify({
                                id: assertion.id,
                                type: assertion.type,
                                rawId: arrayBufferToBase64Url(assertion.rawId),
                                response: {
                                    clientDataJSON: arrayBufferToBase64Url(assertion.response.clientDataJSON),
                                    authenticatorData: arrayBufferToBase64Url(assertion.response.authenticatorData),
                                    signature: arrayBufferToBase64Url(assertion.response.signature),
                                    userHandle: arrayBufferToBase64Url(assertion.response.userHandle),
                                }
                            }));
                            const formData = new FormData(form[0]);
                            $.ajax({
                                url: form.attr('action'),
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                dataType: 'json',
                                cache: false,
                                success: function (response) {
                                    if (response.status != 'ok') {
                                        icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                                        err.text(response.mess).removeClass('hidden');
                                        return;
                                    }
                                    $(".nv-info", form).html(response.mess + '<span class="load-bar"></span>').removeClass("error").addClass("success").show();
                                    $(".form-detail", form).hide();
                                    $("#other_form").hide();
                                    setTimeout(function() {
                                        if ("undefined" != typeof response.redirect && "" != response.redirect) {
                                            window.location.href = response.redirect;
                                        } else {
                                            $('#sitemodal').modal('hide');
                                            location.reload();
                                        }
                                    }, 3000);
                                },
                                error: function (xhr, status, error) {
                                    console.log(xhr, status, error);
                                    icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                                    err.text(nukeviet.i18n.WebAuthnErrors.get[error.name] || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                                }
                            });
                        }).catch(error => {
                            icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                            err.text(nukeviet.i18n.WebAuthnErrors.get[error.name] || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                        });
                    } catch (error) {
                        icon.removeClass('fa-spinner fa-pulse').addClass(icon.data('icon'));
                        err.text(nukeviet.i18n.WebAuthnErrors.get[error.name] || nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                    }
                },
                error: function (xhr, text, err) {
                    console.log(xhr, text, err);
                    err.text(nukeviet.i18n.WebAuthnErrors.unknow).removeClass('hidden');
                }
            });
        });
    });
```

Bổ sung tệp themes/default/modules/users/confirm_pass.tpl từ giao diện default sang giao diện của bạn

Nếu giao diện của bạn có themes/ten-theme/modules/users/info.tpl thì mở lên thực hiện các cập nhật sau:   
Tìm
```html
<script type="text/javascript" src="{ASSETS_LANG_STATIC_URL}/js/language/jquery.ui.datepicker-{NV_LANG_INTERFACE}.js"></script>
```
Thêm xuống dưới
```html
<script src="{NV_STATIC_URL}themes/{TEMPLATE_JS}/js/users.passkey.js"></script>
```
Tìm
```html
                <!-- END: edit_password -->
```
Thêm xuống dưới
```html
                <!-- BEGIN: edit_passkey -->
                <li class="{PASSKEY_ACTIVE}"><a data-toggle="tab" data-location="{EDITINFO_FORM}/passkey" href="#edit_passkey">{LANG.edit_passkey}</a></li>
                <!-- END: edit_passkey -->
```
Tìm 
```html 
        <!-- END: tab_edit_password -->
```
Thêm xuống dưới 
```html 
        <!-- BEGIN: tab_edit_passkey -->
        <div id="edit_passkey" class="well-lg tab-pane fade {TAB_PASSKEY_ACTIVE}">
            <!-- BEGIN: pass_not_confirmed -->
            {HTML}
            <!-- END: pass_not_confirmed -->
            <!-- BEGIN: pass_confirmed -->
            <form action="{EDITINFO_FORM}/passkey" id="passkey-form" method="post" autocomplete="off" novalidate>
                <input type="hidden" name="checkss" value="{DATA.checkss}">
                <!-- BEGIN: no_loginkey -->
                <div class="panel panel-default">
                    <div class="panel-body text-center" data-toggle="ctn">
                        <div class="margin-bottom">
                            <i class="fa fa-key fa-4x" aria-hidden="true"></i>
                        </div>
                        <h2 class="margin-bottom">{LANG.passkey_login_create}</h2>
                        <p>{LANG.passkey_login_create_body}.</p>
                        <button class="btn btn-primary hidden" type="button" data-toggle="passkey-add" data-enable-login="1"><i class="fa fa-plus" aria-hidden="true" data-icon="fa-plus"></i> {LANG.passkey_add}</button>
                        <div class="text-danger hidden" data-toggle="passkey-not-supported">{LANG.passkey_not_supported}</div>
                        <div class="text-danger margin-top hidden" data-toggle="error"></div>
                    </div>
                </div>
                <!-- END: no_loginkey -->
                <!-- BEGIN: loginkeys -->
                <div class="text-danger margin-bottom hidden" data-toggle="passkey-not-supported">{LANG.passkey_not_supported}</div>
                <p>{LANG.passkey_login_create_body}.</p>
                <div class="panel panel-default" data-toggle="ctn">
                    <div class="panel-heading usr-flex-header">
                        <div class="h3">
                            <strong>{LANG.passkey_list}</strong>
                        </div>
                        <button class="btn btn-primary hidden" type="button" data-toggle="passkey-add" data-enable-login="1"><i class="fa fa-plus" aria-hidden="true" data-icon="fa-plus"></i> {LANG.passkey_add}</button>
                    </div>
                    <div class="panel-body text-danger hidden" data-toggle="error"></div>
                    <ul class="list-group">
                        <!-- BEGIN: loop -->
                        <li class="list-group-item">
                            <div class="usr-flex usr-justify-between usr-gap-2">
                                <div>
                                    <strong><i class="fa fa-key" aria-hidden="true"></i> {PUBLICKEY.nickname}</strong> <!-- BEGIN: this_client --><span class="label label-default">{LANG.passkey_seenthis}</span><!-- END: this_client -->
                                    <div class="margin-top-sm text-muted">
                                        {LANG.passkey_created_at}: {PUBLICKEY.created_at} |
                                        {LANG.passkey_last_used_at}: {PUBLICKEY.last_used_at}.
                                    </div>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-sm btn-default" data-toggle="edit" data-id="{PUBLICKEY.id}" data-nickname="{PUBLICKEY.nickname}"><i class="fa fa-pencil" data-icon="fa-pencil" aria-hidden="true"></i> {GLANG.edit}</button>
                                    <button type="button" class="btn btn-sm btn-danger" data-toggle="del" data-id="{PUBLICKEY.id}"><i class="fa fa-trash" data-icon="fa-trash" aria-hidden="true"></i> {GLANG.delete}</button>
                                </div>
                            </div>
                        </li>
                        <!-- END: loop -->
                    </ul>
                </div>
                <!-- END: loginkeys -->
            </form>
            <!-- START FORFOOTER -->
            <div class="modal fade" tabindex="-1" role="dialog" data-toggle="md-complete-passkey">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="{GLANG.close}"><span aria-hidden="true">&times;</span></button>
                            <div class="modal-title h3"><strong>{LANG.passkey_created}</strong></div>
                        </div>
                        <div class="modal-body">
                            {LANG.passkey_created_body}
                        </div>
                        <div class="modal-footer">
                            <div class="text-center">
                                <button type="button" class="btn btn-success" data-toggle="passkey-reload">{GLANG.complete}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" tabindex="-1" role="dialog" data-toggle="md-edit-passkey">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="{GLANG.close}"><span aria-hidden="true">&times;</span></button>
                            <div class="modal-title h3"><strong>{LANG.passkey_nickname_edit}</strong></div>
                        </div>
                        <div class="modal-body">
                            <form action="{EDITINFO_FORM}/passkey" id="passkey-form-nickname" method="post" autocomplete="off" novalidate>
                                <input type="hidden" name="checkss" value="{DATA.checkss}">
                                <input type="hidden" name="id" value="0">
                                <div class="form-group">
                                    <label for="element_nickname" class="control-label">{LANG.passkey_nickname} <span class="text-danger">(*)</span>:</label>
                                    <input type="text" class="form-control" name="nickname" data-nickname="" id="element_nickname" value="" maxlength="100">
                                </div>
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-o" data-icon="fa-floppy-o" aria-hidden="true"></i> {GLANG.save}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END FORFOOTER -->
            <!-- END: pass_confirmed -->
        </div>
        <!-- END: tab_edit_passkey -->
```

Nếu giao diện của bạn có themes/ten-theme/modules/users/login_form.tpl thì mở lên thực hiện các cập nhật:   
Tìm  
```html 
    <input type="hidden" name="_csrf" value="{CSRF}" />
```
Thay thế thành 
```html 
    <input type="hidden" name="_csrf" value="{CSRF}">
    <input type="hidden" name="cant_do_2step" value="0">
    <!-- BEGIN: header --><input name="nv_header" value="{NV_HEADER}" type="hidden"><!-- END: header -->
    <!-- BEGIN: redirect --><input name="nv_redirect" value="{REDIRECT}" type="hidden"><!-- END: redirect -->
```

Tìm và thay thế toàn bộ đoạn code từ `<div class="form-group loginstep1">` đến bên trên `<!-- BEGIN: allowuserreg2_form -->` thành 
```html
        <div class="loginstep1">
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-addon"><em class="fa fa-user fa-lg"></em></span>
                    <input type="text" class="required form-control" placeholder="{GLANG.username_email}" value="" name="nv_login" maxlength="100" data-pattern="/^(.){1,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.username_empty}">
                </div>
            </div>
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-addon"><em class="fa fa-key fa-lg fa-fix"></em></span>
                    <input type="password" autocomplete="off" class="required form-control" placeholder="{GLANG.password}" value="" name="nv_password" maxlength="100" data-pattern="/^(.){3,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.password_empty}">
                </div>
            </div>
            <div class="text-center margin-bottom-lg">
                <input type="button" value="{GLANG.reset}" class="btn btn-default" data-toggle="validReset" />
                <button class="bsubmit btn btn-primary" type="submit">{GLANG.loginsubmit}</button>
            </div>
            <div class="text-center margin-bottom-lg hidden" data-toggle="passkey-ctn" data-auth-url="{PASSKEY_AUTH}">
                <button class="btn btn-default btn-block hidden" type="button" data-toggle="passkey-btn"><i class="fa fa-key" data-icon="fa-key" aria-hidden="true"></i> {GLANG.passkey_login}</button>
                <a class="hidden" href="#" data-toggle="passkey-link">{GLANG.passkey_login}</a>
                <div class="text-danger margin-top-sm hidden" data-toggle="passkey-error"></div>
            </div>
        </div>
        <div class="loginstep2 hidden">
            <div class="loginstep2-item loginstep2-app hidden">
                <div class="form-group">
                    <label class="margin-bottom">{GLANG.2teplogin_totppin_label}</label>
                    <div class="input-group margin-bottom">
                        <span class="input-group-addon"><em class="fa fa-key fa-lg fa-fix"></em></span>
                        <input type="text" class="required form-control" placeholder="{GLANG.2teplogin_totppin_placeholder}" value="" name="nv_totppin" maxlength="6" data-pattern="/^(.){6,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.2teplogin_totppin_placeholder}">
                    </div>
                </div>
                <div class="text-center margin-bottom-lg">
                    <button type="button" class="btn btn-default" data-toggle="validReset2fa">{GLANG.reset}</button>
                    <button class="bsubmit btn btn-primary" type="submit">{GLANG.verify}</button>
                </div>
            </div>
            <div class="loginstep2-item loginstep2-code hidden">
                <div class="form-group">
                    <label class="margin-bottom">{GLANG.2teplogin_code_label}</label>
                    <div class="input-group margin-bottom">
                        <span class="input-group-addon"><em class="fa fa-key fa-lg fa-fix"></em></span>
                        <input type="text" class="required form-control" placeholder="{GLANG.2teplogin_code_placeholder}" value="" name="nv_backupcodepin" maxlength="8" data-pattern="/^(.){8,}$/" data-toggle="validErrorHidden" data-event="keypress" data-mess="{GLANG.2teplogin_code_placeholder}">
                    </div>
                </div>
                <div class="text-center margin-bottom-lg">
                    <button type="button" class="btn btn-default" data-toggle="validReset2fa">{GLANG.reset}</button>
                    <button class="bsubmit btn btn-primary" type="submit">{GLANG.verify}</button>
                </div>
            </div>
            <div class="loginstep2-item loginstep2-key hidden">
                <div class="margin-bottom-lg">
                    <div class="margin-bottom-sm">{GLANG.2fa_method_key2}</div>
                    <div class="text-danger hidden margin-bottom-sm" data-toggle="passkey-error"></div>
                    <button class="btn btn-block btn-success" type="button" data-toggle="passkey-verify"><i class="fa fa-key" data-icon="fa-key" aria-hidden="true"></i> {GLANG.2fa_method_key1}</button>
                </div>
                <input type="hidden" name="auth_assertion" value="">
            </div>
            <div class="loginstep2-methods methods" data-is-key="0">
                <div class="margin-bottom-sm">
                    <strong>{GLANG.2fa_problems}:</strong>
                </div>
                <ul class="list-default">
                    <li class="item"><a href="#" data-toggle="2fa-choose" data-method="key">{GLANG.2fa_method_key}</a></li>
                    <li class="item"><a href="#" data-toggle="2fa-choose" data-method="app">{GLANG.2fa_method_app}</a></li>
                    <li class="item"><a href="#" data-toggle="2fa-choose" data-method="code">{GLANG.2fa_method_code}</a></li>
                    <li class="item"><a href="#" data-toggle="2fa-choose-recovery">{GLANG.2fa_recovery}</a></li>
                </ul>
            </div>
        </div>
```

## 11/01/2025 thêm chức năng yêu cầu đổi email
```sql
ALTER TABLE nv5_users
ADD email_creation_time INT(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Thời gian cập nhật email' AFTER pass_reset_request,
ADD email_reset_request TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Yêu cầu thay đổi email: 0: không; 1: Bắt buộc; 2: Khuyến khích' AFTER email_creation_time;
UPDATE nv5_users SET `email_creation_time`=regdate;
```

Nếu có tiếng Việt chạy:
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`) VALUES
('vi', 'users', 'users', 27, '3', '', 3, 1736583957, 0, '', '', '', '', '', 1, 0, 0, 0, '', '{if $email_reset eq 2}Khuyến cáo thay đổi email{else}Cần thay đổi email{/if}', '{$greeting_user}<br /><br />Ban quản trị website {$site_name} xin thông báo: Vì lý do bảo mật chúng tôi {if $email_reset eq 2}khuyến cáo bạn nên{else}đề nghị bạn nhanh chóng{/if} thay đổi email tài khoản của mình. Để thay đổi email, trước hết bạn cần truy cập vào trang <a href=\"{$link}\">Quản lý tài khoản cá nhân</a>, chọn nút Thiết lập tài khoản, sau đó chọn nút Email và làm theo hướng dẫn.', 'Email yêu cầu người dùng thay đổi email', '', '');
```

Nếu có tiếng Anh + Việt chạy:
```sql
INSERT INTO `nv5_emailtemplates` (`lang`, `module_file`, `module_name`, `id`, `sys_pids`, `pids`, `catid`, `time_add`, `time_update`, `send_name`, `send_email`, `send_cc`, `send_bcc`, `attachments`, `is_system`, `is_plaintext`, `is_disabled`, `is_selftemplate`, `mailtpl`, `default_subject`, `default_content`, `vi_title`, `vi_subject`, `vi_content`, `en_title`, `en_subject`, `en_content`) VALUES
('vi', 'users', 'users', 27, '3', '', 3, 1736583709, 0, '', '', '', '', '', 1, 0, 0, 0, '', '{if $email_reset eq 2}Khuyến cáo thay đổi email{else}Cần thay đổi email{/if}', '{$greeting_user}<br /><br />Ban quản trị website {$site_name} xin thông báo: Vì lý do bảo mật chúng tôi {if $email_reset eq 2}khuyến cáo bạn nên{else}đề nghị bạn nhanh chóng{/if} thay đổi email tài khoản của mình. Để thay đổi email, trước hết bạn cần truy cập vào trang <a href=\"{$link}\">Quản lý tài khoản cá nhân</a>, chọn nút Thiết lập tài khoản, sau đó chọn nút Email và làm theo hướng dẫn.', 'Email yêu cầu người dùng thay đổi email', '', '', 'Email requesting user to change email', '{if $email_reset eq 2}Recommended email change{else}Need to change email{/if}', '{$greeting_user}<br /><br />The {$site_name} website administration informs: For security reasons, {if $email_reset eq 2}we recommend that you{else}you need to{/if} change your account email as soon as possible. To change your email, you need to first visit the <a href=\"{$link}\">Manage Personal Account page</a>, select the Account Settings button, then the Email button, and follow the instructions.'),
('en', 'users', 'users', 27, '3', '', 3, 1736583871, 0, '', '', '', '', '', 1, 0, 0, 0, '', '{if $email_reset eq 2}Recommended email change{else}Need to change email{/if}', '{$greeting_user}<br /><br />The {$site_name} website administration informs: For security reasons, {if $email_reset eq 2}we recommend that you{else}you need to{/if} change your account email as soon as possible. To change your email, you need to first visit the <a href=\"{$link}\">Manage Personal Account page</a>, select the Account Settings button, then the Email button, and follow the instructions.', 'Email yêu cầu người dùng thay đổi email', '{if $email_reset eq 2}Khuyến cáo thay đổi email{else}Cần thay đổi email{/if}', '{$greeting_user}<br /><br />Ban quản trị website {$site_name} xin thông báo: Vì lý do bảo mật chúng tôi {if $email_reset eq 2}khuyến cáo bạn nên{else}đề nghị bạn nhanh chóng{/if} thay đổi email tài khoản của mình. Để thay đổi email, trước hết bạn cần truy cập vào trang <a href=\"{$link}\">Quản lý tài khoản cá nhân</a>, chọn nút Thiết lập tài khoản, sau đó chọn nút Email và làm theo hướng dẫn.', 'Email requesting user to change email', '', '');
```

Vào module email template tìm email: Thông báo các thay đổi về tài khoản vừa được quản trị thực hiện  
Tại dòng đầu tiên tìm được ấn nút sửa, kéo xuống đoạn "Bạn hãy nhấp nút bên dưới để khôi phục lại email gốc" ấn nút Thực hiện bên dưới đó. Thực hiện lại tương tự cho email: 
- Email thông báo cho người dùng khi quản trị kích hoạt tài khoản
- Thông báo tài khoản được quản trị khởi tạo

Nếu giao diện của bạn có themes/ten-theme/modules/users/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6fbf73b4ae0e925b7c06b07dec39967fc2672db0#diff-0029cf87b6d4c6d1368b6c50b27835783a9ea5d3261ba918fcf0d55ca9753959)  
Nếu giao diện của bạn có themes/ten-theme/modules/users/info.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6fbf73b4ae0e925b7c06b07dec39967fc2672db0#diff-0c26afe22bb1c54f2f9179f7a1d366c74e11033ddd2f43a0484d1b59acdfd484)  
Nếu giao diện của bạn có themes/ten-theme/modules/users/userinfo.tpl thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/6fbf73b4ae0e925b7c06b07dec39967fc2672db0#diff-95b1f7cc399dcca13eb236b746e8eb2ea010c13604ded701524a2a3e64670de7)  

## 06/01/2025 thêm cấu hình loại trừ thống kê từ BOT
```sql
INSERT INTO `nv5_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'stat_excl_bot', '0');
```

## 06/01/2025 thay đổi CDN url
Mở config.php tìm
```php
$global_config['core_cdn_url'] = 'https://cdn.jsdelivr.net/gh/nukeviet/nukeviet@nukeviet4.6/';
```
Sửa thành
```php
$global_config['core_cdn_url'] = 'https://cdn.jsdelivr.net/gh/nukeviet/nukeviet@nukeviet5.0/src/';
```

> Các cập nhật cũ hơn xem tại [[ Ghi chú phát triển NukeViet 4.6 | Ghi-chú-phát-triển-NukeViet-4.6-cũ ]] 

