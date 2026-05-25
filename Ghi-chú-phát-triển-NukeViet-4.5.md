## Phiên bản 4.5.09

### Xóa bỏ chức năng bài viết tức thời của Facebook

SQL (Chú ý đa ngôn ngữ và ảo hóa):
```sql
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_active';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_template';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_httpauth';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_username';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_password';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_livetime';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_gettime';
DELETE FROM nv4_config WHERE lang='vi' AND module='news' AND config_name='instant_articles_auto';

ALTER TABLE nv4_vi_news_row_histories DROP instant_active, DROP instant_template, DROP instant_creatauto;

DELETE FROM nv4_vi_modfuncs WHERE func_name='instant-rss' AND in_module='news';
```

Đăng nhập quyền quản trị tối cao, [[ đưa file này | /delete-fbinstance/update.php ]] lên hosting và chạy https://domain.com/update.php để xem màn hình có chữ `Xong!` ở cuối cùng là thành công.

### Chỉnh sửa chức năng bình luận

Các module sử dụng chức năng bình luận bắt buộc phải cập nhật như sau:   
Tìm trong code chỗ tạo checkss như sau:
```php
        $checkss = md5($module_name . '-' . $area . '-' . NV_COMM_ID . '-' . $allowed . '-' . NV_CACHE_PREFIX);
```
Sửa thành
```php
        $checkss = md5($module_name . '-' . $area . '-' . NV_COMM_ID . '-' . $allowed . '-' . NV_CHECK_SESSION);
```

Tức đổi `NV_CACHE_PREFIX` thành `NV_CHECK_SESSION`. Xác định module có dùng comment của hệ thống bằng cách kiểm tra modules/ten-module/action_mysql.php có insert `activecomm` vào bảng `NV_CONFIG_GLOBALTABLE`

## Phiên bản 4.5.08

### Sửa các nút chia sẻ mạng xã hội

> Hướng dẫn này không bắt buộc

**Cập nhật css của giao diện**

Mở themes/ten-theme/css/style.css tìm 
```css
.socialList li a .fa {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
}
```
Thêm xuống bên dưới
```css
/* Social share */
.social-share-container {
    display: flex;
    align-items: center;
}

.social-share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.social-share-buttons button {
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 5px 10px;
    color: #fff;
    border: none;
    border-radius: 9999px;
    cursor: pointer;
    line-height: 1;
    font-size: 12px;
}

.social-share-buttons button.social-share-facebook {
    background-color: #1877F2;
}

.social-share-buttons button.social-share-twitter {
    background-color: #1DA1F2;
}

.social-share-label {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-right: 10px;
}
```
Nếu bạn không tìm thấy đoạn nào giống `.socialList` thì cứ thêm vào cuối file.

**Cập nhật module news**

Nếu giao diện của bạn có theme/ten-theme/modules/news/detail.tpl thì mở lên tìm
```html
<div class="news_column panel panel-default">
    <div class="panel-body" style="margin-bottom:0">
        <div style="display:flex;align-items:flex-start;">
            <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" style="float:left!important;margin-right:0!important" data-href="{DETAIL.link}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
            <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
            <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="" data-oaid="{ZALO_OAID}" data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
        </div>
     </div>
</div>
```
Thay thành
```html
<div class="news_column panel panel-default panel-body">
    <div class="social-share-container">
        <div class="social-share-label"><i class="fa fa-share-alt" aria-hidden="true"></i> {LANG_GLOBAL.share}:</div>
        <div class="social-share-buttons">
            <!-- BEGIN: facebook --><button type="button" class="social-share-facebook" data-toggle="nv-social-share" data-platform="facebook" data-url="{DETAIL.link}" data-title="{DETAIL.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg> Facebook</button><!-- END: facebook -->
            <!-- BEGIN: twitter --><button type="button" class="social-share-twitter" data-toggle="nv-social-share" data-platform="twitter" data-url="{DETAIL.link}" data-title="{DETAIL.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg> Tweet</button><!-- END: twitter -->
        </div>
    </div>
</div>
```

**Cập nhật module page**

Nếu giao diện của bạn có theme/ten-theme/modules/page/main.tpl thì mở lên tìm
```css
        <div class="margin-bottom">
            <div style="display:flex;align-items:flex-start;">
                <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" style="float:left!important;margin-right:0!important" data-href="{CONTENT.link}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
                <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
                <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="" data-oaid="{ZALO_OAID}" data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
            </div>
        </div>
```
Thay thành
```html
        <div class="margin-bottom-lg">
            <div class="social-share-container">
                <div class="social-share-label"><i class="fa fa-share-alt" aria-hidden="true"></i> {GLANG.share}:</div>
                <div class="social-share-buttons">
                    <!-- BEGIN: facebook --><button type="button" class="social-share-facebook" data-toggle="nv-social-share" data-platform="facebook" data-url="{CONTENT.link}" data-title="{CONTENT.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg> Facebook</button><!-- END: facebook -->
                    <!-- BEGIN: twitter --><button type="button" class="social-share-twitter" data-toggle="nv-social-share" data-platform="twitter" data-url="{CONTENT.link}" data-title="{CONTENT.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg> Tweet</button><!-- END: twitter -->
                </div>
            </div>
        </div>
```

**Các module bên ngoài**

Đối với các module bên ngoài hoặc module tùy chỉnh có sử dụng các nút chia sẻ mạng xã hội, hãy áp dụng nguyên tắc chung sau:

**1. Tìm và thay thế cấu trúc HTML cũ:**

Tìm đoạn code có cấu trúc tương tự:
```html
<div style="display:flex;align-items:flex-start;">
    <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" data-href="..." data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
    <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
    <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="..." data-oaid="..." data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
</div>
```

**2. Thay thế bằng cấu trúc mới:**
```html
<div class="social-share-container">
    <div class="social-share-label"><i class="fa fa-share-alt" aria-hidden="true"></i> {LANG_GLOBAL.share}:</div>
    <div class="social-share-buttons">
        <!-- BEGIN: facebook --><button type="button" class="social-share-facebook" data-toggle="nv-social-share" data-platform="facebook" data-url="{URL_VARIABLE}" data-title="{TITLE_VARIABLE}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg> Facebook</button><!-- END: facebook -->
        <!-- BEGIN: twitter --><button type="button" class="social-share-twitter" data-toggle="nv-social-share" data-platform="twitter" data-url="{URL_VARIABLE}" data-title="{TITLE_VARIABLE}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg> Tweet</button><!-- END: twitter -->
    </div>
</div>
```

**3. Nguyên tắc thay thế biến:**
- `{URL_VARIABLE}`: Thay thế bằng biến chứa URL của module (ví dụ: `{DETAIL.link}`, `{CONTENT.link}`, `{DATA.link}`)
- `{TITLE_VARIABLE}`: Thay thế bằng biến chứa tiêu đề (ví dụ: `{DETAIL.title}`, `{CONTENT.title}`, `{DATA.title}`)
- `{LANG_GLOBAL.share}`: Sử dụng `{GLANG.share}` nếu module sử dụng global language hoặc biến ngôn ngữ tương ứng

**4. Các thuộc tính data- quan trọng:**
- `data-toggle="nv-social-share"`: Bắt buộc để kích hoạt chức năng chia sẻ
- `data-platform="facebook|twitter"`: Xác định nền tảng chia sẻ
- `data-url`: URL được chia sẻ
- `data-title`: Tiêu đề được chia sẻ

**5. CSS classes cần sử dụng:**
- Container: `social-share-container`
- Label: `social-share-label`  
- Button wrapper: `social-share-buttons`
- Button Facebook: `social-share-facebook`
- Button Twitter: `social-share-twitter`

**6. Lưu ý về template:**
- Giữ nguyên các comment `<!-- BEGIN: facebook -->` và `<!-- END: facebook -->` để hệ thống kiểm soát hiển thị
- Đảm bảo các biến template tương ứng với cấu trúc dữ liệu của module
- Kiểm tra file `.tpl` trong thư mục themes/ten-theme/modules/ten-module/

### Sửa không hiển thị icon ở trình phát Audio module news

Vào cấu hình => Thiết lập tiêu đề HTTP => Cấu hình CSP thêm chỗ connect-src giá trị `cdn.plyr.io`

### Sửa lỗi xung đột với Ckeditor 4 cũ

> Hướng dẫn này không bắt buộc

Mở themes/ten-theme/css/style.css tìm:
```css
figure:not(.table):not(.media):not(.nv-media) {
```
Bên trong đoạn đó sửa margin giá trị left right thành auto. Ví dụ sửa:
```css
figure:not(.table):not(.media):not(.nv-media) {
    position: relative;
    margin: 5px 0 10px 0;
    text-align: center;
}
```
Thành
```css
figure:not(.table):not(.media):not(.nv-media) {
    position: relative;
    margin: 5px auto 10px auto;
    text-align: center;
}
```

Tìm:
```css
.image-style-block-align-right {
    margin-right: 0;
    margin-left: auto;
}

.image-style-block-align-left {
    margin-left: 0;
    margin-right: auto;
}
```
Sửa thành:
```css
.image-style-block-align-right {
    margin-right: 0 !important;
    margin-left: auto !important;
}

.image-style-block-align-left {
    margin-left: 0 !important;
    margin-right: auto !important;
}
```

## Phiên bản 4.5.07

### Tích hợp CKEditor 5 phiên bản 47.0.0 và gỡ bỏ CKEditor 4

Kể từ NukeViet 4.5.07 ckeditor4 bị gỡ bỏ khỏi bản cài đặt hoặc khi nâng cấp từ phiên bản thấp hơn lên.  
Nếu bạn có nhu cầu sử dụng CKEditor 4 hãy làm theo hướng dẫn này https://nukeviet.vn/vi/news/nhom-phat-trien/huong-dan-tiep-tuc-su-dung-trinh-soan-thao-ckeditor-4-tren-nukeviet-sau-4-5-07-849.html

Chạy SQL:
```sql
UPDATE `nv4_authors` SET `editor`='ckeditor5-classic' WHERE `editor`='ckeditor';
```

**Cập nhật giao diện:**

Mở themes/ten-theme/css/style.css tìm 
```css
.text-huge {
    font-size: var(--nv-font-size-xxl);
}

```
Thêm vào sau đó 
```css
/* NV Iframe */
.nvck-iframe {
    position: relative;
    width: 100%;
    margin-bottom: 10px;
}

.nvck-iframe>.nvck-iframe-inner>.nvck-iframe-element {
    border: none;
    margin: 0 auto;
    display: block;
}

.nvck-iframe.nvck-iframe-responsive {
    height: 0;
}

.nvck-iframe.nvck-iframe-responsive>.nvck-iframe-inner {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.nvck-iframe.nvck-iframe-responsive>.nvck-iframe-inner>.nvck-iframe-element {
    width: 100%;
    height: 100%;
}

/* NV Docs */
.nvck-docs {
    position: relative;
    width: 100%;
    margin-bottom: 10px;
}

.nvck-docs>.nvck-docs-inner>.nvck-docs-element {
    border: none;
    margin: 0 auto;
    display: block;
}

.nvck-docs.nvck-docs-responsive {
    height: 0;
}

.nvck-docs.nvck-docs-responsive>.nvck-docs-inner {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.nvck-docs.nvck-docs-responsive>.nvck-docs-inner>.nvck-docs-element {
    width: 100%;
    height: 100%;
}

```

Nếu giao diện của bạn không có tệp style.css hoặc không tìm thấy đoạn `.text-huge` thì cứ thêm đoạn css bên trên vào cuối của CSS giao diện.

Nếu giao diện của bạn có themes/ten-theme/js/comment.js thì mở lên tìm
```js
        if (data.editor) {
            window.nveditor["commentcontent"].editing.view.document.on('keydown', (event, data) => {
                if (data.ctrlKey && data.keyCode == 13) {
                    commentform.submit();
                }
            });
        } else {
```
Thay lại thành
```js
        if (!data.editor) {
```

Nếu giao diện của bạn có themes/ten-theme/modules/comment/main.tpl thì mở lên tìm code trong đoạn bắt đầu bằng `<!-- BEGIN: editor -->` và kết thúc bằng `<!-- END: editor -->` tính cả 2 dòng đó, thay thế toàn bộ thành
```html
                <!-- BEGIN: editor -->
                <link rel="stylesheet" href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.css?t={TIMESTAMP}">
                <script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
                <script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
                <script type="text/javascript">
                (async () => {
                    await ClassicEditor
                    .create(document.getElementById("commentcontent"), {
                        language: '{NV_LANG_INTERFACE}',
                        removePlugins: ["NVBox"],
                        image: {insert: {integrations: ["url"]}},
                        nvmedia: {insert: {integrations: ["url"]}},
                        toolbar: {
                            items: [
                                'undo',
                                'redo',
                                'selectAll',
                                '|',
                                'link',
                                'bookmark',
                                'imageInsert',
                                'nvmediaInsert',
                                'insertTable',
                                'nviframeInsert',
                                'nvdocsInsert',
                                'code',
                                'codeBlock',
                                'horizontalLine',
                                'specialCharacters',
                                'pageBreak',
                                '|',
                                'findAndReplace',
                                'showBlocks',
                                '|',
                                'bulletedList',
                                'numberedList',
                                'outdent',
                                'indent',
                                'blockQuote',
                                'heading',
                                'fontSize',
                                'fontFamily',
                                'fontColor',
                                'fontBackgroundColor',
                                'highlight',
                                'alignment',
                                '|',
                                'bold',
                                'italic',
                                'underline',
                                'emoji',
                                'strikethrough',
                                'subscript',
                                'superscript',
                                '|',
                                'sourceEditing',
                                'nvtools',
                                'removeFormat',
                                'fullscreen'
                            ],
                            shouldNotGroupWhenFull: false
                        },
                        nukeviet: {
                            editorId: 'commentcontent'
                        }
                    }).then(editor => {
                        editor.editing.view.document.on('keydown', (event, data) => {
                            if (data.ctrlKey && data.keyCode == 13) {
                                $('#formcomment form').submit();
                            }
                        });
                    }).catch(error => {
                        console.error(error);
                    });
                })();
                </script>
                <!-- END: editor -->
```

**Thiết lập an ninh**

Đăng nhập quản trị tối cao, vào Cấu hình => Thiết lập tiêu đề HTTP mục `connect-src` nhập thêm `*.ckeditor.com` và lưu lại

**Cập nhật module:**

**Nếu module của bạn đã từng cập nhật tương thích với Ckeditor5** ở hướng dẫn tại `**Làm bước này cho các module trước ngày 01/08/2025**` trong tài liệu này thì làm thêm các thao tác sau:

Khi gọi js của editor ví dụ như

```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
```

Thì bổ sung thêm css lên bên trên đoạn đó
```html
<link rel="stylesheet" href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.css?t={TIMESTAMP}">
```

Trong phần khởi tạo `await ClassicEditor.create(...` ở `toolbar` thêm các toolbar: bookmark, nviframeInsert, nvdocsInsert, emoji, nvtools, fullscreen. Đồng thời bỏ toolbar restrictedEditingException

Bổ sung thêm vào đoạn khởi tạo 
```
nukeviet: {
    editorId: 'commentcontent'
}
```
Trong đó commentcontent là id của trình soạn thảo (được hiểu là name của textarea). 

Xóa bỏ `.then(editor => {...})` nếu trong đó bạn không có code riêng nào.

Bạn có thể tham khảo code đầy đủ sau cập nhật ở ngay đoạn code phía bên trên.

**Nếu module của bạn chưa từng cập nhật tương thích với Ckeditor5 thì:**

Trường hợp dùng CKEditor trực tiếp qua js:
```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/ckeditor.js?t={TIMESTAMP}"></script>
CKEDITOR.replace('content', {width: '100%',height: '200px',removePlugins: 'uploadfile,uploadimage,autosave'});
```
Cần thay thành dạng như
```html
<link rel="stylesheet" href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.css?t={TIMESTAMP}">
<script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
<script type="text/javascript" src="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
<script type="text/javascript">
(async () => {
    await ClassicEditor
    .create(document.getElementById("commentcontent"), {
        language: '{NV_LANG_INTERFACE}',
        removePlugins: ["NVBox"],
        image: {insert: {integrations: ["url"]}},
        nvmedia: {insert: {integrations: ["url"]}},
        toolbar: {
            items: [
                'undo',
                'redo',
                'selectAll',
                '|',
                'link',
                'bookmark',
                'imageInsert',
                'nvmediaInsert',
                'insertTable',
                'nviframeInsert',
                'nvdocsInsert',
                'code',
                'codeBlock',
                'horizontalLine',
                'specialCharacters',
                'pageBreak',
                '|',
                'findAndReplace',
                'showBlocks',
                '|',
                'bulletedList',
                'numberedList',
                'outdent',
                'indent',
                'blockQuote',
                'heading',
                'fontSize',
                'fontFamily',
                'fontColor',
                'fontBackgroundColor',
                'highlight',
                'alignment',
                '|',
                'bold',
                'italic',
                'underline',
                'emoji',
                'strikethrough',
                'subscript',
                'superscript',
                '|',
                'sourceEditing',
                'nvtools',
                'removeFormat',
                'fullscreen'
            ],
            shouldNotGroupWhenFull: false
        },
        nukeviet: {
            editorId: 'commentcontent'
        }
    }).catch(error => {
        console.error(error);
    });
})();
</script>
```

Trường hợp dùng CKEditor thông qua PHP:
```php
if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
} elseif (!nv_function_exists('nv_aleditor') and file_exists(NV_ROOTDIR . '/' . NV_EDITORSDIR . '/ckeditor/ckeditor.js')) {
    define('NV_EDITOR', true);
    define('NV_IS_CKEDITOR', true);
    $my_head .= '<script type="text/javascript" src="' . NV_BASE_SITEURL . NV_EDITORSDIR . '/ckeditor/ckeditor.js"></script>';

    /**
     * nv_aleditor()
     *
     * @param mixed $textareaname
     * @param string $width
     * @param string $height
     * @param string $val
     * @param string $customtoolbar
     * @return
     */
    function nv_aleditor($textareaname, $width = '100%', $height = '450px', $val = '', $customtoolbar = '')
    {
        global $module_data;
        $return = '<textarea style="width: ' . $width . '; height:' . $height . ';" id="' . $module_data . '_' . $textareaname . '" name="' . $textareaname . '">' . $val . '</textarea>';
        $return .= "<script type=\"text/javascript\">
        CKEDITOR.replace( '" . $module_data . '_' . $textareaname . "', {" . (!empty($customtoolbar) ? 'toolbar : "' . $customtoolbar . '",' : '') . " width: '" . $width . "',height: '" . $height . "',removePlugins: 'uploadfile,uploadimage'});
        </script>";
        return $return;
    }
}
```
Thay lại thành
```php
if (!defined('NV_EDITOR')) {
    define('NV_EDITOR', 'ckeditor5-classic');
}
require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
```

### Sửa giao diện tương thích với Ckeditor5
> Mục này có thể làm hoặc không, không ảnh hưởng đến các giao diện đang hoạt động.

Thêm vào themes/ten-theme/css/style.css
```css
:root {
    --ck-z-default: 100;
    --ck-z-panel: calc(var(--ck-z-default) + 999);
}
```

Cũng trong tệp themes/ten-theme/css/style.css tìm 
```css
figure {
...
}
```
Nếu bên trong dấu ... có `text-align: center;` thì sửa `figure {` thành `figure:not(.table):not(.media):not(.nv-media) {`  
Đồng thời bên trong `margin: 5px 0 10px 0;` hai tham số left right cần để auto ví dụ `margin: 5px auto 10px auto;`

Tìm
```css
.image-style-block-align-right {
    margin-right: 0;
    margin-left: auto;
}

.image-style-block-align-left {
    margin-left: 0;
    margin-right: auto;
}
```
Sửa lại thành
```css
.image-style-block-align-right {
    margin-right: 0 !important;
    margin-left: auto !important;
}

.image-style-block-align-left {
    margin-left: 0 !important;
    margin-right: auto !important;
}
```

### Cải tiến quyền sử dụng module Zalo
```sql
UPDATE `nv4_authors_module` SET `act_2`=1 WHERE `module`='zalo';
```

### Sửa lỗi lấy lại mật khẩu khi dùng ReCAPTCHA 3
Nếu giao diện của bạn có themes/ten-theme/modules/users/lostpass_form.tpl thì mở lên tìm và xoá dòng 
```html
                        <input type="hidden" value="" name="gcaptcha_session"/>
```
Tìm dòng
```html
             <input type="hidden" name="checkss" value="{DATA.checkss}" />
```
Thêm xuống dưới
```html
            <input type="hidden" value="" name="gcaptcha_session"/>
```

### Thêm công cụ từ chối duyệt bài, từ chối đăng bài
```sql
ALTER TABLE `nv4_vi_news_detail` ADD reject_reason text NULL DEFAULT NULL COMMENT 'Nguyên nhân từ chối' AFTER `files`;
```
Chú ý ảo hoá và đa ngôn ngữ.

### Sửa tính năng block phụ của news
```sql
CREATE TABLE nv4_vi_modblocks (
  module_name varchar(50) NOT NULL COMMENT 'Tên module',
  tag varchar(100) NOT NULL COMMENT 'Tag của khối block',
  ini_tag varchar(160) NOT NULL COMMENT 'Tag tương đương trong config ini',
  title varchar(250) NOT NULL DEFAULT '' COMMENT 'Tên gọi nếu có',
  UNIQUE KEY modblock (module_name, tag),
  KEY module_name (module_name),
  KEY tag (tag)
) ENGINE=MyISAM COMMENT 'Vị trí block tùy chỉnh theo từng module';
```
Chú ý đa ngôn ngữ thì thêm trên các ngôn ngữ khác nữa.

Tạo file [update.php](https://raw.githubusercontent.com/wiki/nukeviet/update/4.5.07/update.php) đặt ở thư mục gốc, sau đó đăng nhập quản trị tối cao rồi chạy https://domain.com/update.php để cập nhật. Khi màn hình có chữ `Done!` là thành công.

Nếu giao diện của bạn có themes/ten-theme/modules/news/theme.php thì cập nhật như [ở đây](https://github.com/nukeviet/nukeviet/commit/d8805acc8394a20bd2f2d30b02d9a5f8f53271c6#diff-be140877bce37114054d43b09567c10ec0e2a35c7c960f621d09c4eb0a9016e0L436-R678)
 
> Lưu ý: Không bắt buộc thực hiện nếu bạn thấy khó, nếu không cập nhật thì các block phụ cũ bên trên và dưới các chuyên mục hiện tại của module news và module ảo của nó không bị ảnh hưởng. Chỉ các chuyên mục mới nếu cấu hình thêm block phụ sẽ không hoạt động.

## Phiên bản 4.5.06

### Chuyển ckeditor 4 sang 5 và tiến tới gỡ bỏ ckeditor 4 sau 1 năm

**Làm bước này nếu bạn muốn tối ưu. Không bắt buộc**

Nếu giao diện của bạn có themes/ten_theme/module/users/theme.php thì mở lên tìm và xóa  
```php
        if (defined('CKEDITOR')) {
            $xtpl->parse('main.tab_edit_others.ckeditor');
        }
```

Nếu giao diện của bạn có themes/ten_theme/module/users/info.tpl thì mở lên tìm và xóa 
```html
            <!-- BEGIN: ckeditor --><script>for(var i in CKEDITOR.instances){CKEDITOR.instances[i].on('change',function(){CKEDITOR.instances[i].updateElement()})}</script><!-- END: ckeditor -->
```

Nếu giao diện của bạn có themes/ten_theme/js/users.js thì mở lên tìm xóa đoạn code sau trong hàm `reg_validForm`   
```js 
    // Xử lý các trình soạn thảo
    if ("undefined" != typeof CKEDITOR)
        for (var c in CKEDITOR.instances) $("#" + c).val(CKEDITOR.instances[c].getData());
```

**Bắt buộc làm các bước này**

Nếu giao diện của bạn có themes/ten_theme/module/comment/main.tpl thì mở lên tìm  
```html
                <!-- BEGIN: editor -->
                <script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/ckeditor.js?t={TIMESTAMP}"></script>
                <script type="text/javascript">CKEDITOR.replace('commentcontent', { width: '100%', height: '200px', removePlugins: 'uploadfile,uploadimage,autosave' });</script>
                <!-- END: editor -->
```
Thay lại thành  
```html
                <!-- BEGIN: editor -->
                <script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
                <script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
                <script type="text/javascript">
                (async () => {
                    await ClassicEditor
                    .create(document.getElementById("commentcontent"), {
                        language: '{NV_LANG_INTERFACE}',
                        removePlugins: ["NVBox"],
                        image: {insert: {integrations: ["url"]}},
                        nvmedia: {insert: {integrations: ["url"]}},
                        toolbar: {
                            items: [
                                'undo',
                                'redo',
                                'selectAll',
                                '|',
                                'link',
                                'imageInsert',
                                'nvmediaInsert',
                                'insertTable',
                                'code',
                                'codeBlock',
                                'horizontalLine',
                                'specialCharacters',
                                'pageBreak',
                                '|',
                                'findAndReplace',
                                'showBlocks',
                                '|',
                                'bulletedList',
                                'numberedList',
                                'outdent',
                                'indent',
                                'blockQuote',
                                'heading',
                                'fontSize',
                                'fontFamily',
                                'fontColor',
                                'fontBackgroundColor',
                                'highlight',
                                'alignment',
                                '|',
                                'bold',
                                'italic',
                                'underline',
                                'strikethrough',
                                'subscript',
                                'superscript',
                                '|',
                                'sourceEditing',
                                'restrictedEditingException',
                                'removeFormat'
                            ],
                            shouldNotGroupWhenFull: false
                        }
                    })
                    .then(editor => {
                        window.nveditor = window.nveditor || [];
                        window.nveditor["commentcontent"] = editor;
                        if (editor.sourceElement && editor.sourceElement instanceof HTMLTextAreaElement && editor.sourceElement.form) {
                            editor.sourceElement.dataset.editorname = "commentcontent";
                            editor.sourceElement.form.addEventListener("submit", event => {
                                // Xử lý khi submit form thông thường
                                editor.sourceElement.value = editor.getData();
                            });
                        }
                    })
                    .catch(error => {
                        console.error(error);
                    });
                })();
                </script>
                <!-- END: editor -->
```

Nếu giao diện của bạn có themes/ten_theme/js/comment.js thì mở lên tìm    
```js
        CKEDITOR.instances['commentcontent'].setData('', function() {
            this.updateElement()
        })
```
Sửa lại thành  
```js
        window.nveditor['commentcontent'].setData('');
        $('#commentcontent').val('');
```

Tìm  
```js
            CKEDITOR.instances['commentcontent'].insertText("@" + post_name + " ");
```
Sửa lại thành  
```js
            window.nveditor['commentcontent'].model.change(() => {
                window.nveditor['commentcontent'].model.insertContent(window.nveditor['commentcontent'].data.toModel(window.nveditor['commentcontent'].data.processor.toView("@" + post_name + "&nbsp;")), window.nveditor['commentcontent'].model.document.selection);
            });
            window.nveditor['commentcontent'].editing.view.focus();
```

Tìm  
```js
        CKEDITOR.instances['commentcontent'].updateElement()
```
Sửa lại thành  
```js
        $('#commentcontent').val(window.nveditor['commentcontent'].getData());
```

Tìm   
```js
            CKEDITOR.instances['commentcontent'].on('key', function(event) {
                if (event.data.keyCode === 1114125) {
                    commentform.submit()
                }
            });
```
Sửa lại thành  
```js
            window.nveditor["commentcontent"].editing.view.document.on('keydown', (event, data) => {
                if (data.ctrlKey && data.keyCode == 13) {
                    commentform.submit();
                }
            });
```

Nếu giao diện của bạn có themes/ten_theme/module/news/detail.tpl thì mở lên tìm  
```html
<link href="{NV_STATIC_URL}{NV_EDITORSDIR}/ckeditor/plugins/codesnippet/lib/highlight/styles/github.css" rel="stylesheet">
```
Sửa lại thành   
```html
<link href="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/highlight/github.min.css" rel="stylesheet">
```

Tìm  
```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/plugins/codesnippet/lib/highlight/highlight.pack.js"></script>
```
Sửa lại thành  
```html
<script type="text/javascript" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/highlight/highlight.min.js"></script>
```

**Làm bước này cho các module trước ngày 01/08/2025**

Nếu module của bạn sử dụng trình soạn thảo ngoài site cho một số tính năng đặc biệt cần cập nhật nó sang ckeditor 5 theo nguyên tắc sau:

**Dùng CKEditor trực tiếp qua js**
```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor/ckeditor.js?t={TIMESTAMP}"></script>
CKEDITOR.replace('content', {width: '100%',height: '200px',removePlugins: 'uploadfile,uploadimage,autosave'});
```

Cần thay thành dạng như  
```html
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/ckeditor.js?t={TIMESTAMP}"></script>
<script type="text/javascript" src="{NV_BASE_SITEURL}{NV_EDITORSDIR}/ckeditor5-classic/language/{NV_LANG_INTERFACE}.js?t={TIMESTAMP}"></script>
<script type="text/javascript">
(async () => {
    await ClassicEditor
    .create(document.getElementById("commentcontent"), {
        language: '{NV_LANG_INTERFACE}',
        removePlugins: ["NVBox"],
        image: {insert: {integrations: ["url"]}},
        nvmedia: {insert: {integrations: ["url"]}},
        toolbar: {
            items: [
                'undo',
                'redo',
                'selectAll',
                '|',
                'link',
                'imageInsert',
                'nvmediaInsert',
                'insertTable',
                'code',
                'codeBlock',
                'horizontalLine',
                'specialCharacters',
                'pageBreak',
                '|',
                'findAndReplace',
                'showBlocks',
                '|',
                'bulletedList',
                'numberedList',
                'outdent',
                'indent',
                'blockQuote',
                'heading',
                'fontSize',
                'fontFamily',
                'fontColor',
                'fontBackgroundColor',
                'highlight',
                'alignment',
                '|',
                'bold',
                'italic',
                'underline',
                'strikethrough',
                'subscript',
                'superscript',
                '|',
                'sourceEditing',
                'restrictedEditingException',
                'removeFormat'
            ],
            shouldNotGroupWhenFull: false
        }
    })
    .then(editor => {
        window.nveditor = window.nveditor || [];
        window.nveditor["commentcontent"] = editor;
        if (editor.sourceElement && editor.sourceElement instanceof HTMLTextAreaElement && editor.sourceElement.form) {
            editor.sourceElement.dataset.editorname = "commentcontent";
            editor.sourceElement.form.addEventListener("submit", event => {
                // Xử lý khi submit form thông thường
                editor.sourceElement.value = editor.getData();
            });
        }
    })
    .catch(error => {
        console.error(error);
    });
})();
</script>
```

**Dùng CKEditor thông qua PHP**
```php
if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
} elseif (!nv_function_exists('nv_aleditor') and file_exists(NV_ROOTDIR . '/' . NV_EDITORSDIR . '/ckeditor/ckeditor.js')) {
    define('NV_EDITOR', true);
    define('NV_IS_CKEDITOR', true);
    $my_head .= '<script type="text/javascript" src="' . NV_BASE_SITEURL . NV_EDITORSDIR . '/ckeditor/ckeditor.js"></script>';

    /**
     * nv_aleditor()
     *
     * @param mixed $textareaname
     * @param string $width
     * @param string $height
     * @param string $val
     * @param string $customtoolbar
     * @return
     */
    function nv_aleditor($textareaname, $width = '100%', $height = '450px', $val = '', $customtoolbar = '')
    {
        global $module_data;
        $return = '<textarea style="width: ' . $width . '; height:' . $height . ';" id="' . $module_data . '_' . $textareaname . '" name="' . $textareaname . '">' . $val . '</textarea>';
        $return .= "<script type=\"text/javascript\">
        CKEDITOR.replace( '" . $module_data . '_' . $textareaname . "', {" . (!empty($customtoolbar) ? 'toolbar : "' . $customtoolbar . '",' : '') . " width: '" . $width . "',height: '" . $height . "',removePlugins: 'uploadfile,uploadimage'});
        </script>";
        return $return;
    }
}
```

Thay lại thành 
```php
if (!defined('NV_EDITOR')) {
    define('NV_EDITOR', 'ckeditor5-classic');
}
require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
```

### Thời gian kiểm tra xác thực API
```
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'api_check_time', '5');
```
Hãy thực hiện theo thứ tự sau để đảm bảo API hoạt động thông suốt:
- Chạy SQL trên
- Dọn dẹp hệ thống
- Upload code thay đổi (file api.php)

### Cập nhật giao diện (không bắt buộc)

Mở themes/theme-cua-ban/css/style.css tìm đoạn:
```css
/* Media */
figure.media {
    clear: both;
    margin: 5px 0 10px 0;
    display: block;
    min-width: 10px;
}
```
Thêm xuống dưới
```css

/* NV-Media */
figure.nv-media {
    clear: both;
    margin: 5px 0 10px 0;
    display: block;
    min-width: 10px;
}

figure.nv-media video,
figure.nv-media audio {
    max-width: 100%;
    margin: 0 auto;
    display: block;
}
```
Để hỗ trợ chèn media trong ckeditor 5

## Phiên bản 4.5.05

### Hỗ trợ chọn layout cho chuyên mục module news
```sql
ALTER TABLE `nv4_vi_news_cat` ADD layout_func varchar(100) NOT NULL DEFAULT '' COMMENT 'Layout khi xem chuyên mục' AFTER ad_block_cat;
```

Chú ý chạy SQL trên cho tất cả module ảo và ngôn ngữ khác.

### Thêm quản lý tiêu đề Permissions-Policy
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_pp', 'accelerometer=(self), autoplay=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), camera=(self), display-capture=(self), encrypted-media=(self), fullscreen=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), gamepad=(self), geolocation=(self), gyroscope=(self), hid=(self), identity-credentials-get=(self), idle-detection=(self), local-fonts=(self), magnetometer=(self), microphone=(self), midi=(self), otp-credentials=(self), payment=(self), picture-in-picture=(self "https://youtube.com" "https://www.youtube.com" "https://*.youtube.com"), publickey-credentials-get=(self), screen-wake-lock=(self), serial=(self), storage-access=(self), usb=(self), web-share=(self), window-management=(self), xr-spatial-tracking=(self)');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_pp_act', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_fp', 'accelerometer \'self\'; autoplay \'self\' https://youtube.com https://www.youtube.com; camera \'self\'; display-capture \'self\'; encrypted-media \'self\'; fullscreen \'self\' https://youtube.com https://www.youtube.com; gamepad \'self\'; geolocation \'self\'; gyroscope \'self\'; hid \'self\'; identity-credentials-get \'self\'; idle-detection \'self\'; local-fonts \'self\'; magnetometer \'self\'; microphone \'self\'; midi \'self\'; otp-credentials \'self\'; payment \'self\'; picture-in-picture \'self\' https://youtube.com https://www.youtube.com; publickey-credentials-get \'self\'; screen-wake-lock \'self\'; serial \'self\'; storage-access \'self\'; usb \'self\'; web-share \'self\'; window-management \'self\'; xr-spatial-tracking \'self\'');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_fp_act', '1');
```

### CSS cho giao diện hỗ trợ CKEditor 5

Nếu bạn muốn giao diện của mình hỗ trợ CKEditor 5 thì thêm vào style.css của giao diện đoạn CSS như [ở đây](https://github.com/nukeviet/nukeviet45-ckeditor5-classic/blob/main/contents.css)

Nếu bạn không có kế hoạch đó thì không cần phải làm gì.

### Hỗ trợ thêm thẻ mark

Vào cấu hình => Thiết lập an ninh thêm `mark` vào ô **Mã HTML được chấp nhận sử dụng trong hệ thống** hoặc chạy tool sau   
```php
<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2021 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';

$sql = "SELECT config_value FROM " . NV_CONFIG_GLOBALTABLE . " WHERE module='define' AND lang='sys' AND config_name='nv_allowed_html_tags'";
$nv_allowed_html_tags = $db->query($sql)->fetchColumn();
$nv_allowed_html_tags = array_filter(array_unique(array_map('trim', explode(',', $nv_allowed_html_tags))));
if (!in_array('mark', $nv_allowed_html_tags)) {
    $nv_allowed_html_tags[] = 'mark';
}
$nv_allowed_html_tags = implode(', ', $nv_allowed_html_tags);

$sql = "UPDATE " . NV_CONFIG_GLOBALTABLE . " SET config_value=" . $db->quote($nv_allowed_html_tags) . " WHERE module='define' AND lang='sys' AND config_name='nv_allowed_html_tags'";
$db->query($sql);

echo "Thực hiện xong, đăng nhập quản trị vào dọn dẹp hệ thống để có hiệu lực";
```

### Thêm iframe live.com

Vào cấu hình CSP mục `frame-src` thêm  `*.live.com` vào; vào cấu hình => Thiết lập an ninh thêm vào  **Tên miền tin cậy** dòng view.officeapps.live.com    
Hoặc chạy tool sau nếu muốn xử lý hàng loạt.

```php
<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2021 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';

$domain = 'view.officeapps.live.com';
$sql = "SELECT config_value FROM " . NV_CONFIG_GLOBALTABLE . " WHERE module='global' AND lang='sys' AND config_name='domains_whitelist'";
$domains_whitelist = $db->query($sql)->fetchColumn();
$domains_whitelist = json_decode($domains_whitelist, true);
if (!is_array($domains_whitelist)) {
    $domains_whitelist = [];
}
if (!in_array($domain, $domains_whitelist)) {
    $domains_whitelist[] = $domain;
}
$domains_whitelist = json_encode($domains_whitelist);
$sql = "UPDATE " . NV_CONFIG_GLOBALTABLE . " SET config_value=" . $db->quote($domains_whitelist) . " WHERE module='global' AND lang='sys' AND config_name='domains_whitelist'";
$db->query($sql);

$sql = "SELECT config_value FROM " . NV_CONFIG_GLOBALTABLE . " WHERE module='site' AND lang='sys' AND config_name='nv_csp'";
$nv_csp = $db->query($sql)->fetchColumn();
if (!empty($nv_csp)) {
    $nv_csp = nv_unhtmlspecialchars($nv_csp);

    $matches = [];
    preg_match_all("/([a-zA-Z0-9\-]+)[\s]+([^\;]+)/i", $nv_csp, $matches);
    $directives = [];
    foreach ($matches[1] as $key => $name) {
        $directives[$name] = trim($matches[2][$key]);
    }

    $frame_src = empty($directives['frame-src']) ? "'self' *.google.com *.youtube.com *.facebook.com *.facebook.net *.twitter.com *.zalo.me" : $directives['frame-src'];
    if (strpos($frame_src, '*.live.com') === false) {
        $frame_src .= ' *.live.com';
    }
    $directives['frame-src'] = $frame_src;

    $nv_csp = '';
    foreach ($directives as $key => $directive) {
        $directive = trim(strip_tags($directive));
        if (!empty($directive)) {
            $directive = str_replace(["\r\n", "\r", "\n"], ' ', $directive);
            $nv_csp .= $key . ' ' . preg_replace('/[ ]+/', ' ', str_replace(["'", '"', '<', '>'], ['&#039;', '&quot;', '&lt;', '&gt;'], $directive)) . ';';
        }
    }

    $sql = "UPDATE " . NV_CONFIG_GLOBALTABLE . " SET config_value=" . $db->quote($nv_csp) . " WHERE module='site' AND lang='sys' AND config_name='nv_csp'";
    $db->query($sql);
}

echo "Thực hiện xong, đăng nhập quản trị vào dọn dẹp hệ thống để có hiệu lực";

```

**Sửa giao diện (tùy chọn, không bắt buộc)**

Mở themes/theme-cua-ban/css/style.css tìm

```css
figure.avatar figcaption
```

Thêm xuống dưới khối đó:

```css

.nv-docviewer {
    margin-bottom: 8px;
}
```

## Phiên bản 4.5.04

### Thêm cấu hình bật tắt hiển thị tác giả bên ngoài/bên trong module news

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'hide_author', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'hide_inauthor', '0');
```

### Thêm chức năng quản lý chia sẻ cookie

```php
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'global', 'cookie_share', '0');
```

### Thêm cấu hình hiển thị dung lượng thư mục
```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'show_folder_size', '0');
ALTER TABLE `nv4_upload_dir` ADD `total_size` DOUBLE UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Dung lượng thư mục' AFTER `time`;
```

### Bổ sung cấu hình
```sql
INSERT INTO nv4_config (lang, module, config_name, config_value) VALUES ('sys', 'site', 'over_capacity', '0');
```

## Phiên bản 4.5.03

### 11/08/2022 thêm chức năng đọc báo cho module news.

Các câu lệnh SQL
```sql
ALTER TABLE `nv4_vi_news_row_histories` ADD voicedata text NULL DEFAULT NULL COMMENT 'Data giọng đọc json' AFTER `bodyhtml`;
ALTER TABLE `nv4_vi_news_detail` ADD voicedata text NULL DEFAULT NULL COMMENT 'Data giọng đọc json' AFTER `bodyhtml`;
CREATE TABLE nv4_vi_news_voices (
  id smallint(4) unsigned NOT NULL AUTO_INCREMENT,
  voice_key varchar(50) NOT NULL DEFAULT '' COMMENT 'Khóa dùng trong Api sau này',
  title varchar(250) NOT NULL DEFAULT '',
  description text NOT NULL,
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  weight smallint(4) unsigned NOT NULL DEFAULT '0',
  status tinyint(4) NOT NULL DEFAULT '1' COMMENT '0: Dừng, 1: Hoạt động',
  PRIMARY KEY (id),
  KEY weight (weight),
  KEY status (status),
  UNIQUE KEY title (title)
) ENGINE=MyISAM;
```

Hướng dẫn cập nhật giao diện [tại đây](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-giao-di%E1%BB%87n-t%C6%B0%C6%A1ng-th%C3%ADch-t%E1%BB%AB-NukeViet-4.5.02-l%C3%AAn-NukeViet-4.5.03#c%E1%BA%ADp-nh%E1%BA%ADt-giao-di%E1%BB%87n-module-news)

## Phiên bản 4.5.02

### 12/06/2022 bổ sung dữ liệu bảng log module news để thống kê.

```sql
ALTER TABLE `nv4_vi_news_logs` ADD log_key varchar(60) NOT NULL DEFAULT '' COMMENT 'Khóa loại log, tùy vào lập trình' AFTER userid, ADD INDEX log_key (log_key);
ALTER TABLE `nv4_vi_news_logs` ADD INDEX `status` (`status`);
ALTER TABLE `nv4_vi_news_logs` CHANGE note note varchar(255) NOT NULL DEFAULT '';
```

### 02/06/2022 mở rộng trường lưu kích thước file upload

```sql
ALTER TABLE `nv4_upload_file` CHANGE `filesize` `filesize` DOUBLE NOT NULL DEFAULT '0';
```

### 02/06/2022 mở rộng trường admins bảng module

```sql
ALTER TABLE `nv4_vi_modules` CHANGE `admins` `admins` VARCHAR(4000) NOT NULL DEFAULT '';
```

### 02/06/2022 thêm chức năng lịch sử bài viết trong quản trị cho module news

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'active_history', '0');
CREATE TABLE nv4_vi_news_row_histories (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  new_id int(11) unsigned NOT NULL DEFAULT '0',
  historytime int(11) unsigned NOT NULL DEFAULT '0',
  catid smallint(5) unsigned NOT NULL DEFAULT '0',
  listcatid varchar(255) NOT NULL DEFAULT '',
  topicid smallint(5) unsigned NOT NULL DEFAULT '0',
  admin_id mediumint(8) unsigned NOT NULL DEFAULT '0' COMMENT 'ID người đăng',
  author varchar(250) NOT NULL DEFAULT '',
  sourceid mediumint(8) unsigned NOT NULL DEFAULT '0',
  publtime int(11) unsigned NOT NULL DEFAULT '0',
  exptime int(11) unsigned NOT NULL DEFAULT '0',
  archive tinyint(1) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL DEFAULT '',
  alias varchar(250) NOT NULL DEFAULT '',
  hometext text NOT NULL,
  homeimgfile varchar(255) DEFAULT '',
  homeimgalt varchar(255) DEFAULT '',
  inhome tinyint(1) unsigned NOT NULL DEFAULT '0',
  allowed_comm varchar(255) DEFAULT '',
  allowed_rating tinyint(1) unsigned NOT NULL DEFAULT '0',
  external_link tinyint(1) unsigned NOT NULL DEFAULT '0',
  instant_active tinyint(1) NOT NULL DEFAULT '0',
  instant_template varchar(100) NOT NULL DEFAULT '',
  instant_creatauto tinyint(1) NOT NULL DEFAULT '0',
  titlesite varchar(255) NOT NULL DEFAULT '',
  description text NOT NULL,
  bodyhtml longtext NOT NULL,
  keywords varchar(255) default '',
  sourcetext varchar(255) default '',
  files TEXT NULL DEFAULT NULL,
  tags TEXT NULL DEFAULT NULL,
  internal_authors VARCHAR(255) NOT NULL DEFAULT '',
  imgposition tinyint(1) NOT NULL default '1',
  layout_func varchar(100) DEFAULT '',
  copyright tinyint(1) NOT NULL default '0',
  allowed_send tinyint(1) NOT NULL default '0',
  allowed_print tinyint(1) NOT NULL default '0',
  allowed_save tinyint(1) NOT NULL default '0',
  changed_fields text NOT NULL COMMENT 'Các field thay đổi',
  PRIMARY KEY (id),
  KEY new_id (new_id),
  KEY historytime (historytime),
  KEY admin_id (admin_id)
) ENGINE=MyISAM COMMENT 'Lịch sử bài viết';
```

### [Thêm thiết lập an ninh: Lọc các mã HTML nguy hiểm - 29/05/2022](https://github.com/nukeviet/nukeviet/commit/15f7ed5e0c570bd042c5dae92483c9f2edc1d77b)
```sql
INSERT INTO `nv4_config` (`config_name`, `config_value`) VALUES ('XSSsanitize', '1');
INSERT INTO `nv4_config` (`config_name`, `config_value`) VALUES ('admin_XSSsanitize', '1');
```

### [Fix Lỗi không thể tạo tài khoản tường lửa - 15/12/2021](https://github.com/nukeviet/nukeviet/commit/b6a440cfbb41274eee1a08e443ebea7f7808b0d6)
```sql
ALTER TABLE `nv4_authors_config`
	CHANGE COLUMN `mask` `mask` TINYINT(4) NOT NULL DEFAULT '0' AFTER `keyname`;
```

### Phương thức xác thực API

```sql
ALTER TABLE `nv4_authors_api_credential` ADD `auth_method` ENUM('none','password_verify') NOT NULL DEFAULT 'password_verify' COMMENT 'Phương thức xác thực' AFTER `credential_ips`;
```

## Phát triển 4.5.01
### [Fix lỗi tự tạo tại khoản khi tiếp nhận Oauth mới](https://github.com/nukeviet/nukeviet/commit/cbf0240ba2aedd797b995c1e547b329e68a0253d)
```sql
UPDATE `nv4_config` SET `config_value`='connect,create,auto' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='openid_processing';
```
*  themes/tên_theme/modules/users/openid_login.tpl: Thay toàn nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/cbf0240ba2aedd797b995c1e547b329e68a0253d/themes/default/modules/users/openid_login.tpl)

### Thêm cấu hình bật tắt gửi email thông báo cho người dùng khi quản trị thực hiện các thao tác làm thay đổi thông tin tài khoản

```sql
INSERT INTO `nv4_users_config` (`config`, `content`, `edit_time`) VALUES ('admin_email', '0', '0');
```

## Phát triển 4.5.00
### Tích hợp zalo vào hệ thống
```sql
INSERT INTO `nv4_authors_module` (`module`, `lang_key`, `weight`, `act_1`, `act_2`, `act_3`) VALUES ('zalo', 'mod_zalo', 12, 1, 0, 0);
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloAppID', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloAppSecretKey', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOAAccessToken', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOARefreshToken', '');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'zaloOAAccessTokenTime', '0');
ALTER TABLE `nv4_users_openid` DROP PRIMARY KEY, CHANGE COLUMN `openid` `openid` CHAR(50) NOT NULL DEFAULT '' AFTER `userid`, ADD COLUMN `id` CHAR(50) NOT NULL DEFAULT '' AFTER `opid`, ADD UNIQUE INDEX `opid` (`openid`, `opid`);
ALTER TABLE `nv4_authors_oauth` ADD COLUMN `oauth_id` VARCHAR(50) NOT NULL DEFAULT '' AFTER `oauth_email`;
```
* themes/tên_theme/css/users.css: Thêm nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/1bed5df5c123334beaa09296bff122e5e6e4d47d/themes/default/css/users.css#L197-L230)
* Thêm vào thư mục  themes/tên_theme/images/users/ file [zalo.png](https://raw.githubusercontent.com/nukeviet/nukeviet/1bed5df5c123334beaa09296bff122e5e6e4d47d/themes/default/images/users/zalo.png)
*  themes/tên_theme/modules/users/info.tpl

Tìm đến:
```html
                               <td class="text-uppercase">{LANG.openid_server}</td>
                                <td class="text-uppercase">{LANG.email}</td>
```
Thay bằng:
```html
                                <td class="text-uppercase">{LANG.openid_server}</td>
                                <td class="text-uppercase">{LANG.openid_email_or_id}</td>
```
Tìm đến:
```html
{OPENID_LIST.email}
```
Thay bằng:
```html
{OPENID_LIST.email_or_id}
```
*  themes/tên_theme/modules/users/openid_login.tpl: Thay toàn bộ nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/1bed5df5c123334beaa09296bff122e5e6e4d47d/themes/default/modules/users/openid_login.tpl)

### Thay thư viện endroid/qrcode bằng tecnickcom/tc-lib-barcode
```sql
UPDATE `nv4_vi_blocks_groups` SET `config`='' WHERE `file_name`='global.QR_code.php';
```

* Xóa file themes/tên_theme/blocks/global.QR_code.ini
* Sửa file themes/tên_theme/blocks/global.QR_code.php:

Xóa 2 function: nv_block_qr_code_config và nv_block_qr_code_config_submit.

Tìm đến:
```php
$block_config['selfurl'] = NV_MAIN_DOMAIN . nv_url_rewrite($current_page_url, true);
```
Thay bằng:
```php
str_starts_with($current_page_url, NV_MY_DOMAIN) && $current_page_url = substr($current_page_url, strlen(NV_MY_DOMAIN));
$block_config['selfurl'] = NV_MY_DOMAIN . nv_url_rewrite($current_page_url, true);
```
* Sửa file themes/tên_theme/blocks/global.QR_code.tpl:

Tìm và xóa:
```html
 data-level="{QRCODE.level}" data-ppp="{QRCODE.pixel_per_point}" data-of="{QRCODE.outer_frame}"
```
* Sửa file themes/tên_theme/config.ini:

Tìm và xóa:
```
<config>a:3:{s:5:"level";s:1:"M";s:15:"pixel_per_point";i:4;s:11:"outer_frame";i:1;}</config>
```
* Sửa file themes/tên_theme/js/main.js
Tìm và xóa (trong function qrcodeLoad):
```js
 + "&l=" + $(a).data("level") + "&ppp=" + $(a).data("ppp") + "&of=" + $(a).data("of")
```

### Viết lại mã JS của module Statistics khi nâng cấp Chart.js lên v3.x

Sửa file themes/tên_theme/modules/statistics/main.tpl
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/80b37c6824a5b9832d71b51841c9ccd897b4bc6f/themes/default/modules/statistics/main.tpl#L17-L74) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/d758a58057b05eae95cb72d0cb82bab7aba38bf5/themes/default/modules/statistics/main.tpl#L17-L70)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/80b37c6824a5b9832d71b51841c9ccd897b4bc6f/themes/default/modules/statistics/main.tpl#L91-L123) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/d758a58057b05eae95cb72d0cb82bab7aba38bf5/themes/default/modules/statistics/main.tpl#L87-L108)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/80b37c6824a5b9832d71b51841c9ccd897b4bc6f/themes/default/modules/statistics/main.tpl#L140-L197) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/d758a58057b05eae95cb72d0cb82bab7aba38bf5/themes/default/modules/statistics/main.tpl#L125-L178)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/80b37c6824a5b9832d71b51841c9ccd897b4bc6f/themes/default/modules/statistics/main.tpl#L214-L271) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/d758a58057b05eae95cb72d0cb82bab7aba38bf5/themes/default/modules/statistics/main.tpl#L195-L247)
* Tìm đến đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/80b37c6824a5b9832d71b51841c9ccd897b4bc6f/themes/default/modules/statistics/main.tpl#L288-L345) và thay bằng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/d758a58057b05eae95cb72d0cb82bab7aba38bf5/themes/default/modules/statistics/main.tpl#L264-L317)

### [Cập nhật quản lý tập trung Captcha](https://github.com/nukeviet/nukeviet/commit/e22f2ebb325f7dc04cc4bb7e8897c02e0c8ed5b0)
```sql
DELETE FROM `nv4_config` WHERE  `lang`='vi' AND `config_name`='captcha_type_comm';
DELETE FROM `nv4_config` WHERE  `lang`='vi' AND `module`='news' AND `config_name`='ucaptcha_type';
DELETE FROM `nv4_config` WHERE  `lang`='vi' AND `module`='news' AND `config_name`='scaptcha_type';

UPDATE `nv4_config` SET `config_name`='captcha_type' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='ucaptcha_type';
UPDATE `nv4_config` SET `config_name`='captcha_area' WHERE  `lang`='sys' AND `module`='site' AND `config_name`='ucaptcha_area';

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'comment', 'captcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'captcha_type', 'captcha');
```
Ghi chú nâng cấp các module ngoài hệ thống:
* Thêm vào cơ sở dữ liệu:
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'tên_module', 'captcha_type', 'captcha');
```
* Xóa toàn bộ phần cấu hình captcha của module (Nếu có)
* Ở khu vực kiểm tra captcha (thường ở trong các file trong thư mục `modules/tên_module/funcs` cần chỉnh lại giống [ở đây](https://github.com/nukeviet/nukeviet/blob/e22f2ebb325f7dc04cc4bb7e8897c02e0c8ed5b0/modules/contact/funcs/main.php#L115-L132) (Biến `$module_captcha` được xác định ở phương diện toàn cục, thay thế cho `$module_config[$module_name]['captcha_type']` ở phiên bản 4.5.00 hoặc `$global_config['captcha_type']` ở phiên bản 4.4.00 về trước).
* Ở function hiển thị captcha (thường ở trong file `modules/tên_module/theme.php` cần gọi biến toàn cục:
```php
global ..., $module_captcha;
```
Và chỉnh lại như [ở đây](https://github.com/nukeviet/nukeviet/blob/e22f2ebb325f7dc04cc4bb7e8897c02e0c8ed5b0/modules/contact/theme.php#L243-L259)

### Thêm thuộc tính SameSite vào cookie
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'cookie_SameSite', 'Lax');
```

### Fix error "Email Hyperlink Injection"
```sql
ALTER TABLE `nv4_users_field` CHANGE COLUMN `match_type` `match_type` ENUM('none','alphanumeric','unicodename','email','url','regex','callback') NOT NULL DEFAULT 'none' AFTER `sql_choices`;
UPDATE `nv4_users_field` SET `match_type`='unicodename' WHERE  `field` IN ('first_name','last_name');
```

### Lỗi Cross-site Scripting (XSS) tiềm ẩn
Trong tất cả các file ở thư mục modules/ten_module/func/ cần thêm vào biến $page_url (Nơi nào định nghĩa biến $canonicalUrl - nơi đó thêm lên trên $page_url), ví dụ:
```php
$page_url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $op;
$canonicalUrl = getCanonicalUrl($page_url, true, true);
```
Tìm ở các nơi:
```php
nv_rss_generate($channel, $items)
```
Thay bằng:
```php
$atomlink = NV_BASE_SITEURL . "index.php?" . NV_LANG_VARIABLE . "=" . NV_LANG_DATA . "&amp;" . NV_NAME_VARIABLE . "=" . $module_name . "&amp;" . NV_OP_VARIABLE . "=" . $module_info['alias']['rss'];
nv_rss_generate($channel, $items, $atomlink);
```
chỗ nào dùng $client_info['selfurl'] để hiển thị trong html-output - chỗ đó cần thay bằng:
```php
global $page_url;
// $current_page_url thay cho $client_info['selfurl']
$current_page_url = NV_MAIN_DOMAIN . nv_url_rewrite($page_url, true);
```

### Thêm nút bật/tắt cấp module cho chức năng đánh giá bài viết (module News)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'allowed_rating', '1');
```

### Tạo và quản lý header Referrer-Policy
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_rp_act', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_rp', 'no-referrer-when-downgrade, strict-origin-when-cross-origin');
```

### Thêm rel="noopener noreferrer nofollow" vào các liên kết bên ngoài
Mở file theme/ten_theme/js/main.js, tìm đến khu vực $(function() {...} và thêm như sau:
```js
$(function() {
    // Add rel="noopener noreferrer nofollow" to all external links
    $('a[href^="http"]').not('a[href*="' + location.hostname + '"]').not('[rel*=dofollow]').attr({target: "_blank", rel: "noopener noreferrer nofollow"});
    ...
}
```
Lưu ý: Nếu chỗ nào không muốn thêm rel="noopener noreferrer nofollow", chỗ đó cần thêm rel="dofollow".

### Thêm cấu hình hình ảnh mặc định cho thẻ Open Graph
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'ogp_image', '');
```

### Thêm Content-Security-Policy
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_csp_act', '1');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_csp', 'script-src &#039;self&#039; *.google.com *.google-analytics.com *.googletagmanager.com *.gstatic.com *.facebook.com *.facebook.net *.twitter.com *.zalo.me *.zaloapp.com &#039;unsafe-inline&#039; &#039;unsafe-eval&#039;;style-src &#039;self&#039; *.google.com &#039;unsafe-inline&#039;;frame-src &#039;self&#039; *.google.com *.youtube.com *.facebook.com *.facebook.net *.twitter.com *.zalo.me;base-uri &#039;self&#039;;');
```

### Chế độ hình ảnh cho mobile
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'define', 'nv_mobile_mode_img', '480');
```

### Đính kèm thư chữ ký số DKIM và chứng chỉ S/MIME
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'dkim_included', 'sendmail,mail');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'smime_included', 'sendmail,mail');
```


### Thông báo bảo trì site
```sql
UPDATE `nv4_config` SET `module`='global' WHERE `lang`='sys' AND `module`='site' AND `config_name` IN ('closed_site','site_reopening_time');
```

### Thêm popup thông báo về việc sử dụng cookie khi người dùng truy cập website lần đầu
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'cookie_notice_popup', '0');
```
Thêm vào file theme/ten_theme/layout/footer_only.tpl:
```html
<!-- BEGIN: cookie_notice --><div class="cookie-notice"><div><button onclick="cookie_notice_hide();">&times;</button>{COOKIE_NOTICE}</div></div><!-- END: cookie_notice -->
```
Thêm vào file themes/ten_theme/js/main.js
```js
// Hide Cookie Notice Popup
function cookie_notice_hide() {
    nv_setCookie(nv_cookie_prefix + '_cn', '1', 365);
    $(".cookie-notice").hide()
}
```
Thêm vào file themes/ten_theme/css/style.css
```css
/*cookie-notice popup*/
.cookie-notice {
    position:fixed;
    bottom: 20px;
    left: 20px;
    width: 350px;
    z-index:99999999999999;
    background-color: #eee;
    border: solid 1px #dedede;
    border-radius: 4px;
    box-shadow:0 0 4px rgba(0,0,0,0.15);
}

.cookie-notice a {
    color: #1a3f5e;
    text-decoration: underline;
}

.cookie-notice div {
    position: relative;
    width: 100%;
    padding: 20px;
    color: #333;
}

.cookie-notice button {
    float: right;
    margin-top: -20px;
    margin-right: -20px;
    margin-left: 10px;
    margin-bottom: 10px;
    width: 40px;
    height: 40px;
    border: 0;
    font-size: 24px;
}
```

### Di chuyển việc quản lý captcha đến từng function [Commit](https://github.com/nukeviet/nukeviet/commit/dff52a7be5ae4e4f686f2fc30db3e327312a8cc0)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'ucaptcha_area', 'r,m,p');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'ucaptcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'banners', 'captcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'contact', 'captcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'ucaptcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'scaptcha_type', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'voting', 'captcha_type', 'captcha');
UPDATE `nv4_config` SET `config_name`='captcha_area_comm' WHERE  `lang`='vi' AND `module` IN ('about','news','page','siteterms') AND `config_name`='captcha';
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'about', 'captcha_type_comm', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'captcha_type_comm', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'page', 'captcha_type_comm', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'siteterms', 'captcha_type_comm', 'captcha');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'recaptcha_ver', '2');
DELETE FROM `nv4_config` WHERE  `lang`='sys' AND `module`='global' AND `config_name` IN ('captcha_type','gfx_chk');
```
Tìm trong các file TPL:
```html
id="{RECAPTCHA_ELEMENT}"
```

Thay bằng:
```html
id="{RECAPTCHA_ELEMENT}" data-toggle="recaptcha" data-pnum="4" data-btnselector="[type=submit]"
```
Trong đó giá trị data-pnum bằng pnum của nv_recaptcha_elements.push ngay dưới,
data-btnselector bằng giá trị btnselector của nv_recaptcha_elements.push ngay dưới.
Xóa toàn bộ đoạn js chứa nv_recaptcha_elements.push.

### Trình bày lại module Users + chức năng đăng ký và quản lý nhóm [Commit](https://github.com/nukeviet/nukeviet/commit/f1fbad32115db7a56959cda8f6d0c5ea5fb28b9e)
```sql
UPDATE IGNORE `nv4_vi_modthemes` SET `layout`='left-main' WHERE `func_id` IN (SELECT `func_id` FROM `nv4_vi_modfuncs` WHERE `in_module` = 'users') AND `theme`='default';
UPDATE `nv4_vi_modfuncs` SET `in_submenu`='1' WHERE `alias`='groups' AND `in_module`='users';

CREATE TABLE `nv4_users_groups_detail` (
	`group_id` SMALLINT(5) UNSIGNED NOT NULL DEFAULT '0',
	`lang` CHAR(2) NOT NULL DEFAULT '',
	`title` VARCHAR(240) NOT NULL,
	`description` VARCHAR(240) NOT NULL DEFAULT '',
	`content` TEXT,
	UNIQUE INDEX `group_id_lang` (`lang`, `group_id`)
);

DROP PROCEDURE IF EXISTS ROWPERROW;
DELIMITER ;;
CREATE PROCEDURE ROWPERROW()
BEGIN
DECLARE i INT DEFAULT 0;
SELECT @count := COUNT(*) FROM `nv4_users_groups`;
SET i=0;
WHILE i < @count DO 
  SELECT @group_id := `group_id`, @title := `title`, @description := `description`, @content := `content` FROM `nv4_users_groups` LIMIT i,1;
  INSERT INTO `nv4_users_groups_detail`(`lang`, `group_id`, `title`, `description`, `content`) VALUES ('vi', @group_id, @title, @description, @content);
  SET i = i + 1;
END WHILE;
End;
;;
DELIMITER ;
CALL ROWPERROW();

UPDATE `nv4_users_groups` SET `title` = REPLACE(`title`, ' ', '-') WHERE `title` REGEXP ' ';
ALTER TABLE `nv4_users_groups`
	CHANGE COLUMN `title` `alias` VARCHAR(240) NOT NULL AFTER `group_id`,
	DROP COLUMN `description`,
	DROP COLUMN `content`,
	DROP INDEX `ktitle`,
	ADD UNIQUE INDEX `kalias` (`alias`, `idsite`);
```

### Thay đổi cách quản lý các nút công cụ mạng xã hội
```sql
INSERT INTO `nv4_config` (`module`, `config_name`, `config_value`) VALUES ('site', 'zaloOfficialAccountID', '');
INSERT INTO `nv4_vi_page_config` (`config_name`, `config_value`) VALUES ('socialbutton', 'facebook,twitter');
INSERT INTO `nv4_vi_about_config` (`config_name`, `config_value`) VALUES ('socialbutton', 'facebook,twitter');
INSERT INTO `nv4_vi_siteterms_config` (`config_name`, `config_value`) VALUES ('socialbutton', 'facebook,twitter');
```
**themes/ten_theme/js/main.js**

tìm đến:
```js
    0 < $(".twitter-share-button").length && function() {
            var a = document.createElement("script");
            a.type = "text/javascript";
            a.src = "//platform.twitter.com/widgets.js";
            var b = document.getElementsByTagName("script")[0];
            b.parentNode.insertBefore(a, b);
    }();
```
thêm xuống dưới:
```js
    0 < $(".zalo-share-button, .zalo-follow-only-button, .zalo-follow-button, .zalo-chat-widget").length && function() {
            var a = document.createElement("script");
            a.type = "text/javascript";
            a.src = "//sp.zalo.me/plugins/sdk.js";
            var b = document.getElementsByTagName("script")[0];
            b.parentNode.insertBefore(a, b);
    }();
```
**themes/ten_theme/modules/news/detail.tpl**

Tìm đến:
```html
        <div class="socialicon clearfix">
            <div class="fb-like" data-href="{SELFURL}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true">&nbsp;</div>
            <a href="http://twitter.com/share" class="twitter-share-button">Tweet</a>
        </div>
```
Thay bằng:
```html
        <div style="display:flex;align-items:flex-start;">
            <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" style="float:left!important;margin-right:0!important;margin-bottom:0!important;top:0!important" data-href="{SELFURL}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
            <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
            <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="" data-oaid="{ZALO_OAID}" data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
        </div>
```
**themes/default/modules/page/main.tpl**

Tìm đến:
```html
        <div class="well well-sm">
            <ul class="nv-social-share">
                <li class="facebook">
                    <div class="fb-like" data-href="{SELFURL}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true">&nbsp;</div>
                </li>
                <li>
                    <a href="http://twitter.com/share" class="twitter-share-button">Tweet</a>
                </li>
            </ul>
        </div>
```
Thay bằng:
```html
        <div class="margin-bottom">
            <div style="display:flex;align-items:flex-start;">
                <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" style="float:left!important;margin-right:0!important" data-href="{SELFURL}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
                <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
                <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="" data-oaid="{ZALO_OAID}" data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
            </div>
        </div>
```


### Thêm quản lý tác giả bài viết
```sql
CREATE TABLE `nv4_vi_news_author` (
	`id` MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
	`uid` INT(11) UNSIGNED NOT NULL,
	`alias` VARCHAR(100) NOT NULL DEFAULT '',
	`pseudonym` VARCHAR(100) NOT NULL DEFAULT '',
	`image` VARCHAR(255) NULL DEFAULT '',
	`description` TEXT NULL DEFAULT NULL,
	`add_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`edit_time` INT(11) UNSIGNED NOT NULL DEFAULT '0',
	`active` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
	`numnews` MEDIUMINT(8) NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`),
	UNIQUE KEY `uid` (`uid`),
	UNIQUE KEY `alias` (`alias`)
);

CREATE TABLE `nv4_vi_news_authorlist` (
	`id` INT(11) NOT NULL,
	`aid` MEDIUMINT(8) NOT NULL,
	`alias` VARCHAR(100) NOT NULL DEFAULT '',
	`pseudonym` VARCHAR(100) NOT NULL DEFAULT '',
	UNIQUE KEY `id_aid` (`id`, `aid`),
	KEY `aid` (`aid`),
	KEY `alias` (`alias`)
);

INSERT INTO `nv4_vi_modfuncs` (`func_name`, `alias`, `func_custom_name`, `in_module`, `show_func`, `subweight`) VALUES ('author', 'author', 'Author', 'news', '1', '10');

INSERT INTO `nv4_vi_modthemes` (`func_id`, `layout`, `theme`) VALUES ((SELECT `func_id` FROM `nv4_vi_modfuncs` WHERE `alias` = 'author'), 'left-main-right', 'default');

INSERT INTO `nv4_vi_modthemes` (`func_id`, `layout`, `theme`) VALUES ((SELECT `func_id` FROM `nv4_vi_modfuncs` WHERE `alias` = 'author'), 'main', 'mobile_default');
```


### Thêm tiêu đề phản hồi "Retry-After" khi trang web ở trạng thái đóng
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'site_reopening_time', '0');
```

### Thêm tiêu đề cho tag của module news

```sql
ALTER TABLE `nv4_vi_news_tags` ADD `title` VARCHAR(250) NOT NULL DEFAULT '' AFTER `numnews`;
```

> Lưu ý: Module news có thể ảo hóa

### Thêm vào cấu hình module News chế độ: "Phương án thể hiện trang chủ ở giao diện mobile"
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'news', 'mobile_indexfile', 'viewcat_page_new');
```

### Tích hợp Google Analytics 4
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'googleAnalytics4ID', '');
```


### Máy chủ chứa các tệp tĩnh
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'nv_static_url', '');
```

Lưu ý về hosting chứa các tệp tĩnh:

- Hosting chứa các tập tin tĩnh phải hỗ trợ giao thức truyền tải siêu văn bản (http/https) giống với giao thức của site kết nối đến.
- Hosting chứa các tập tin tĩnh phải cấu hình hỗ trợ Access-Control-Allow-Origin, trong đó phải liệt kê tên của site được phép gọi các tệp tin hoặc có giá trị là *.
Ví dụ, site của tôi là nukeviet.site (hoặc nukeviet.tk), máy chủ chứa các tập tin tĩnh là nukeviet.host dùng apache. Trong cấu hình site nukeviet.host cần có đoạn sau:
```text
		SetEnvIf Origin "http(s)?://(www\.)?(nukeviet.site|nukeviet.tk)$" AccessControlAllowOrigin=$0
		Header add Access-Control-Allow-Origin %{AccessControlAllowOrigin}e env=AccessControlAllowOrigin
		Header add Access-Control-Allow-Headers "origin, x-requested-with, content-type"
		Header add Access-Control-Allow-Methods "PUT, GET, POST, DELETE, OPTIONS"
```


### Tích hợp reCaptcha v3
Nguyên tắc sửa:

**Khu vực xác thực captcha, thường ở trong các file kiểu như modules/tên_module/funcs/tên_file.php**

Chỗ nào có:
```php
$global_config['captcha_type'] == 2
```
Thay bằng:
```php
($global_config['captcha_type'] == 2 or $global_config['captcha_type'] == 3)
```

**Khu vực quản lý hiển thị captcha, thường ở trong các file kiểu như modules/tên_module/theme.php**

Chỗ nào có:
```php
if ($global_config['captcha_type'] == 2) {
    ...
    $xtpl->parse('main.recaptcha');
}
```
Thay bằng:
```php
if ($global_config['captcha_type'] == 3) {
    $xtpl->parse('main.recaptcha3');
} elseif ($global_config['captcha_type'] == 2) {
    ...
    $xtpl->parse('main.recaptcha');
}
```

**Các file tpl hiển thị captcha, ví dụ: themes/default/module/users/login_form.tpl**

Tìm đến form có chứa mã hiển thị captcha (có chứa các dòng như BEGIN: captcha, BEGIN: recaptcha)
```html
<form action="{USER_LOGIN}" method="post" onsubmit="return login_validForm(this);" autocomplete="off" novalidate>
```
Thay bằng:
```html
<form action="{USER_LOGIN}" method="post" onsubmit="return login_validForm(this);" autocomplete="off" novalidate<!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```

**Thay đổi: themes/tên_theme/js/main.js**
- khai báo biến gEInterval (var gEInterval)
- Thay đổi các functions: tipShow, ftipShow, change_captcha, modalShow
- Thêm functions: grecaptchaExecute, reCaptchaApiLoad
- Thay đổi nội dung $(window).on('load', function() {...})
Tham khảo [Tại đây](https://github.com/nukeviet/nukeviet/blob/2cf6103243b0d9ed210a952528656cacd6aa1ce1/themes/default/js/main.js)


### Cập nhật giao diện [#3069](https://github.com/nukeviet/nukeviet/commit/66030fbc9e317cc3c832e83b795b4fe7e4b05639)
**themes/default/modules/news/detail.tpl**

Tìm dòng 168:
```html
                    <input class="hover-star" type="radio" value="1" title="{LANGSTAR.verypoor}" /><input class="hover-star" type="radio" value="2" title="{LANGSTAR.poor}" /><input class="hover-star" type="radio" value="3" title="{LANGSTAR.ok}" /><input class="hover-star" type="radio" value="4" title="{LANGSTAR.good}" /><input class="hover-star" type="radio" value="5" title="{LANGSTAR.verygood}" /><span id="hover-test" style="margin: 0 0 0 20px;">{LANGSTAR.note}</span>
```
Thay bằng:
```html
                    <!-- BEGIN: star --><input class="hover-star required" type="radio" value="{STAR.val}" title="{STAR.title}"{STAR.checked}/><!-- END: star -->
                    <span id="hover-test" style="margin: 0 0 0 20px;">{LANG.star_note}</span>
```
Tìm đến (từ dòng 174):
```js
        $(function() {
            var sr = 0;
            $(".hover-star").rating({
                focus: function(b, c) {
                    var a = $("#hover-test");
                    2 != sr && (a[0].data = a[0].data || a.html(), a.html(c.title || "value: " + b), sr = 1)
                },
                blur: function(b, c) {
                    var a = $("#hover-test");
                    2 != sr && ($("#hover-test").html(a[0].data || ""), sr = 1)
                },
                callback: function(b, c) {
                    1 == sr && (sr = 2, $(".hover-star").rating("disable"), sendrating("{NEWSID}", b, "{NEWSCHECKSS}"))
                }
            });
            $(".hover-star").rating("select", "{NUMBERRATING}");
            <!-- BEGIN: disablerating -->
            $(".hover-star").rating('disable');
            sr = 2;
            <!-- END: disablerating -->
        })
```
Thay bằng:
```js
        $(function() {
            var isDisable = false;
            $('.hover-star').rating({
                focus : function(value, link) {
                    var tip = $('#hover-test');
                    if (!isDisable) {
                        tip[0].data = tip[0].data || tip.html();
                        tip.html(link.title || 'value: ' + value)
                    }
                },
                blur : function(value, link) {
                    var tip = $('#hover-test');
                    if (!isDisable) {
                        $('#hover-test').html(tip[0].data || '')
                    }
                },
                callback : function(value, link) {
                    if (!isDisable) {
                        isDisable = true;
                        $('.hover-star').rating('disable');
                        sendrating('{NEWSID}', value, '{NEWSCHECKSS}');
                    }
                }
            });
            <!-- BEGIN: disablerating -->
            $(".hover-star").rating('disable');
            isDisable = true;
            <!-- END: disablerating -->
        })
```

**themes/mobile_default/modules/news/detail.tpl**

Tìm đến dòng 160:
```html
                            <input class="hover-star" type="radio" value="1" title="{LANGSTAR.verypoor}" /><input class="hover-star" type="radio" value="2" title="{LANGSTAR.poor}" /><input class="hover-star" type="radio" value="3" title="{LANGSTAR.ok}" /><input class="hover-star" type="radio" value="4" title="{LANGSTAR.good}" /><input class="hover-star" type="radio" value="5" title="{LANGSTAR.verygood}" /><span id="hover-test" style="margin: 0 0 0 20px;">{LANGSTAR.note}</span>
```
Thay bằng:
```html
                            <!-- BEGIN: star --><input class="hover-star required" type="radio" value="{STAR.val}" title="{STAR.title}"{STAR.checked}/><!-- END: star -->
                            <span id="hover-test" style="margin: 0 0 0 20px;">{LANG.star_note}</span>
```
Tìm đến (từ dòng 165):
```html
                <script type="text/javascript">
                    var sr = 0;
                    $('.hover-star').rating({
                        focus : function(value, link) {
                            var tip = $('#hover-test');
                            if (sr != 2) {
                                tip[0].data = tip[0].data || tip.html();
                                tip.html(link.title || 'value: ' + value);
                                sr = 1;
                            }
                        },
                        blur : function(value, link) {
                            var tip = $('#hover-test');
                            if (sr != 2) {
                                $('#hover-test').html(tip[0].data || '');
                                sr = 1;
                            }
                        },
                        callback : function(value, link) {
                            if (sr == 1) {
                                sr = 2;
                                $('.hover-star').rating('disable');
                                sendrating('{NEWSID}', value, '{NEWSCHECKSS}');
                            }
                        }
                    });
                    $('.hover-star').rating('select', '{NUMBERRATING}');
                </script>
                <!-- BEGIN: disablerating -->
                <script type="text/javascript">
                    $(".hover-star").rating('disable');
                    sr = 2;
                </script>
                <!-- END: disablerating -->
```
Thay bằng:
```html
                <script type="text/javascript">
                $(function() {
                    var isDisable = false;
                    $('.hover-star').rating({
                        focus : function(value, link) {
                            var tip = $('#hover-test');
                            if (!isDisable) {
                                tip[0].data = tip[0].data || tip.html();
                                tip.html(link.title || 'value: ' + value)
                            }
                        },
                        blur : function(value, link) {
                            var tip = $('#hover-test');
                            if (!isDisable) {
                                $('#hover-test').html(tip[0].data || '')
                            }
                        },
                        callback : function(value, link) {
                            if (!isDisable) {
                                isDisable = true;
                                $('.hover-star').rating('disable');
                                sendrating('{NEWSID}', value, '{NEWSCHECKSS}');
                            }
                        }
                    });
                    <!-- BEGIN: disablerating -->
                    $(".hover-star").rating('disable');
                    isDisable = true;
                    <!-- END: disablerating -->
                })
                </script>
```

### Cập nhật giao diện [#3066](https://github.com/nukeviet/nukeviet/commit/43f3219a1877df0ca8100e1652aa99977516dcb8)

**themes/tên_theme/theme.php**
Tìm:
```php
if (! defined('NV_SYSTEM') or ! defined('NV_MAINFILE')) {
    die('Stop!!!');
}
```
Thêm xuống dưới:
```php

$theme_config = [
    'pagination' => [
        // Nếu dùng bootstrap 3: 'pagination'
        // Nếu dùng bootstrap 4/5: 'pagination justify-content-center'
        'ul_class' => 'pagination',
        // Nếu dùng bootstrap 3: '',
        // Nếu dùng bootstrap 4/5: 'page-item'
        'li_class' => '',
        // Nếu dùng bootstrap 3: '',
        // Nếu dùng bootstrap 4/5: 'page-link'
        'a_class' => ''
    ]
];
```

### Cho phép Origin = null làm việc với phương thức POST

```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'allow_null_origin', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'ip_allow_null_origin', '');
```

### API

```sql
CREATE TABLE nv4_authors_api_credential (
  admin_id int(11) unsigned NOT NULL,
  credential_title varchar(255) NOT NULL DEFAULT '',
  credential_ident varchar(50) NOT NULL DEFAULT '',
  credential_secret varchar(255) NOT NULL DEFAULT '',
  credential_ips varchar(255) NOT NULL DEFAULT '',
  api_roles varchar(255) NOT NULL DEFAULT '',
  addtime int(11) NOT NULL DEFAULT '0',
  edittime int(11) NOT NULL DEFAULT '0',
  last_access int(11) NOT NULL DEFAULT '0',
  UNIQUE KEY credential_ident (credential_ident),
  UNIQUE KEY credential_secret (credential_secret),
  KEY admin_id (admin_id)
) ENGINE=MyISAM;

CREATE TABLE nv4_authors_api_role (
  role_id smallint(4) NOT NULL AUTO_INCREMENT,
  role_title varchar(250) NOT NULL DEFAULT '',
  role_description text NOT NULL,
  role_data text NOT NULL,
  addtime int(11) NOT NULL DEFAULT '0',
  edittime int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (role_id)
) ENGINE=MyISAM;

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'remote_api_access', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'global', 'remote_api_log', '1');
```

### Chức năng thành viên chỉnh bình chọn một lần

```sql
CREATE TABLE nv4_vi_voting_voted (vid SMALLINT(5) UNSIGNED NOT NULL, voted TEXT, UNIQUE KEY vid (vid));
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'voting', 'difftimeout', '3600');
ALTER TABLE `nv4_vi_voting` ADD `vote_one` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '0 cho phép vote nhiều lần 1 cho phép vote 1 lần' AFTER `act`;
```

### Chức năng đánh dấu đã xử lý module contact

```sql
ALTER TABLE `nv4_vi_contact_send` ADD `is_processed` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER `is_reply`, ADD `processed_by` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `is_processed`, ADD `processed_time` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `processed_by`;
```

### Chỉnh js của giao diện

**main.js**

Sửa hàm

```js
function checkAll(a) {
    $(".checkAll", a).is(":checked") ? $(".checkSingle", a).each(function() {
        $(this).prop("checked", !0)
    }) : $(".checkSingle", a).each(function() {
        $(this).prop("checked", !1)
    });
    return !1
}
```

Thành

```js
function checkAll(a) {
    $(".checkAll", a).is(":checked") ? $(".checkSingle", a).not(":disabled").each(function() {
        $(this).prop("checked", !0)
    }) : $(".checkSingle", a).not(":disabled").each(function() {
        $(this).prop("checked", !1)
    });
    return !1
}
```

### Cập nhật giao diện module users

**themes/default/modules/users/info.tpl**

Tìm

```html
                                <th class="text-center"><input name="in_groups[]" type="checkbox" value="{GROUP_LIST.group_id}" class="checkSingle" onclick="checkSingle(this.form);"{GROUP_LIST.checked} <!-- BEGIN: is_disable_checkbox -->disabled="disabled"<!-- END: is_disable_checkbox --> /></th>
```

Sửa thành

```html
                                <th class="text-center"><input name="in_groups[]" type="checkbox" value="{GROUP_LIST.group_id}" class="checkSingle" onclick="checkSingle(this.form);"{GROUP_LIST.checked}<!-- BEGIN: is_disable_checkbox --> disabled="disabled"/><input type="hidden" name="in_groups[]" value="{GROUP_LIST.group_id}"<!-- END: is_disable_checkbox -->/></th>
```

**themes/default/modules/users/groups.tpl**

Tìm

```html
                                <th class="text-center"><input name="in_groups[]" type="checkbox" value="{GROUP_LIST.group_id}" class="checkSingle" onclick="checkSingle(this.form);"{GROUP_LIST.checked} <!-- BEGIN: is_disable_checkbox -->disabled="disabled"<!-- END: is_disable_checkbox --> /></th>
```

Sửa thành

```html
                                <th class="text-center"><input name="in_groups[]" type="checkbox" value="{GROUP_LIST.group_id}" class="checkSingle" onclick="checkSingle(this.form);"{GROUP_LIST.checked}<!-- BEGIN: is_disable_checkbox --> disabled="disabled"/><input type="hidden" name="in_groups[]" value="{GROUP_LIST.group_id}"<!-- END: is_disable_checkbox -->/></th>
```


