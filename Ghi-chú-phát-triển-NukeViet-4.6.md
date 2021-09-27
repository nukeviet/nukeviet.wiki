## Phát triển 4.6.00
Ghi chú: Đây là code được phát triển từ nhánh NukeViet 4.5, cập nhật code ở nhánh này sẽ phải sửa lại giao diện. Cập nhật theo hướng dẫn dưới đây **với trình tự từ dưới lên trên**!
### Tách các thuộc tính xử lý sự kiện nội tuyến (`onclick`, `onsubmit`...) ra khỏi mã HTML
_Lưu ý: không bắt buộc phải thay đổi nếu như không bật tính năng script nonce trong CSP_

Tìm và thay thế trong thư mục themes (bằng từ khóa `on[a-z]+="`, dạng `Regular expression`):
- `onclick="cookie_notice_hide();"` => `data-toggle="cookie_notice_hide"`
- `onclick="timeoutsesscancel();"` => `data-toggle="timeoutsesscancel"`
- `onclick="showSubBreadcrumbs(this, event);"` => `data-toggle="showSubBreadcrumbs"`


Tìm và thay thế trong thư mục themes/tên_theme/modules/banners (bằng từ khóa `on[a-z]+="`, dạng `Regular expression`):
- `onsubmit="return afSubmit(event, this)"` => `data-toggle="afSubmit"`
- `onkeypress="errorHidden(this);"` => `data-toggle="errorHidden" data-event="keypress"`
- `onchange="errorHidden(this);"` => `data-toggle="errorHidden" data-event="change"`

### Thay thế jquery rating plugin đã lỗi thời (dùng eval) bằng rating riêng của NV
*  themes/tên_theme/modules/news/detail.tpl

Xóa đoạn:
```html
<script type="text/javascript" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/star-rating/jquery.rating.pack.js"></script>
<script src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/star-rating/jquery.MetaData.js" type="text/javascript"></script>
<link href="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/star-rating/jquery.rating.css" type="text/css" rel="stylesheet"/>
```
Tìm đến:
```html
<!-- BEGIN: allowed_rating -->...<!-- END: allowed_rating -->
```
Thay bằng:
```html
<!-- BEGIN: allowed_rating -->
<div class="news_column panel panel-default">
    <div class="panel-body">
        <form id="form3B" action="" data-toggle="rating" data-id="{NEWSID}" data-checkss="{NEWSCHECKSS}" data-checked="{DETAIL.numberrating_star}">
            <div class="margin-bottom">
                <section class="rating<!-- BEGIN: disablerating --> disabled<!-- END: disablerating -->">
                    <input type="radio" id="rat_5" name="rate" value="5"/>
                    <label for="rat_5" data-title="{LANG.star_verygood}"></label>
                    <input type="radio" id="rat_4" name="rate" value="4"/>
                    <label for="rat_4" data-title="{LANG.star_good}"></label>
                    <input type="radio" id="rat_3" name="rate" value="3"/>
                    <label for="rat_3" data-title="{LANG.star_ok}"></label>
                    <input type="radio" id="rat_2" name="rate" value="2"/>
                    <label for="rat_2" data-title="{LANG.star_poor}"></label>
                    <input type="radio" id="rat_1" name="rate" value="1"/>
                    <label for="rat_1" data-title="{LANG.star_verypoor}"></label>
                </section>
                <span class="feedback small" data-default="{RATINGFEEDBACK}" data-success="{LANG.rating_success}">{RATINGFEEDBACK}</span>
            </div>
            <div class="ratingInfo margin-top hidden">
                <div id="stringrating">{STRINGRATING}</div>
                <!-- BEGIN: data_rating -->
                <div>
                    <span itemscope itemtype="https://schema.org/AggregateRating"> <span class="hidden" itemprop="itemReviewed" itemscope itemtype="https://schema.org/CreativeWorkSeries"><span class="hidden" itemprop="name">{DETAIL.title}</span></span>{LANG.rating_average}: <span id="numberrating" itemprop="ratingValue">{DETAIL.numberrating}</span> / <span id="click_rating" itemprop="ratingCount">{DETAIL.click_rating}</span> {LANG.rating_count} <span class="hidden" itemprop="bestRating">5</span></span>
                </div>
                <!-- END: data_rating -->
            </div>
        </form>
    </div>
</div>
<!-- END: allowed_rating -->
```
*  themes/tên_theme/js/news.js
Tìm đến:
```js
$(document).ready(function() {...});
```
Thêm vào trong:
```js
    if ($('[data-toggle=rating]').length) {
        var rat = $('[data-toggle=rating]'),
            isDisabled = $('.rating', rat).is('.disabled'),
            checkLoad = function(v) {
                $('input[value=' + v + ']', rat).prop('checked', true)
            },
            sendrating = function(id, point, newscheckss) {
                if (point >= 1 && point <= 5) {
                    $.post(nv_base_siteurl + 'index.php?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=' + nv_module_name + '&' + nv_fc_variable + '=rating&nocache=' + new Date().getTime(), 'id=' + id + '&checkss=' + newscheckss + '&point=' + point, function(res) {
                        res = res.split('|');
                        if (res[1] != '0' && res[2] != '0') {
                            $('#stringrating').html(res[0]);
                            $('#numberrating').text(res[1]);
                            $('#click_rating').text(res[2]);
                            checkLoad(Math.round(parseFloat(res[1])));
                            $(".feedback", rat).text($(".feedback", rat).data('success'));
                        } else {
                            checkLoad(rat.data('checked'));
                            $(".feedback", rat).text(res[0]);
                        }

                        $('.ratingInfo', rat).removeClass('hidden');
                    })
                }
            };
        $('label', rat).on("mouseenter", function() {
            !isDisabled && $(".feedback", rat).text($(this).data('title'))
        }).on("mouseleave", function() {
            !isDisabled && $(".feedback", rat).text($(".feedback", rat).data('default'))
        });
        $('input', rat).on('click', function() {
            if (!isDisabled) {
                var point = $('input:checked', rat).val();
                $('.rating', rat).addClass('disabled');
                $('label', rat).off('mouseenter mouseleave click');
                $(".feedback", rat).html('<span class="load-bar"></span>');
                sendrating(rat.data('id'), point, rat.data('checkss'))
            }
        });

        $('[type=radio]', rat).prop('checked', false);
        if (!!rat.data('checked')) {
            $('.ratingInfo', rat).removeClass('hidden');
            checkLoad(rat.data('checked'))
        }
    }
```
*  themes/tên_theme/css/news.css
Thêm xuống dưới cùng:
```css
.rating {
    display: inline-flex;
    align-items: center;
    flex-wrap: nowrap;
    padding: 0 4px;
    line-height: 1;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    background-color: #fff;
    unicode-bidi: bidi-override;
    direction: rtl
}

.rating input {
    display: none
}

.rating label {
    width: 18px;
    height: 20px;
    margin: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    text-align: center
}

.rating label::before {
    font-family: FontAwesome;
    content: "\f005";
    display: inline-block;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    text-decoration: none
}

.rating.disabled input,
.rating.disabled label {
    pointer-events: none
}

.rating:not(.disabled) input + label {
    cursor: pointer
}

.rating:not(.disabled) input + label:hover,
.rating:not(.disabled) input + label:hover ~ label {
    color: #dc0312
}

.rating:not(.disabled) input:checked + label:hover,
.rating:not(.disabled) input:checked + label:hover ~ label,
.rating:not(.disabled) input:checked ~ label:hover,
.rating:not(.disabled) input:checked ~ label:hover ~ label,
label:hover ~ .rating:not(.disabled) input:checked ~ label {
    color: #dc0312
}

.rating input:checked ~ label {
    color: #02659d
}
```

### Tách việc quản lý hiển thị captcha ra khỏi module
Chú ý: Nếu vẫn để như cũ, captcha vẫn sử dụng được.
* themes/tên_theme/layout/footer_only.tpl
Thêm lên trên cùng:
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
                            <img class="captchaImg mr-1" src="{NV_STATIC_URL}{NV_ASSETS_DIR}/images/pix.gif" width="{NV_GFX_WIDTH}" height="{NV_GFX_HEIGHT}" alt="" title="" /><span class="pointer" data-toggle="change_captcha" data-obj="#modal-captcha-value" title="{LANG.captcharefresh}"><em class="fa fa-refresh"></em></span>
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
* Tìm đến (ở các file TPL):
```html
<!-- BEGIN: captcha -->...<!-- END: captcha -->
```
Tìm ở trong đó input[type=text], ghi nhớ giá trị của thuộc tính [name] (captcha, nv_seccode, fcode...) và xóa toàn bộ đoạn mã `<!-- BEGIN: captcha -->...<!-- END: captcha -->`

Sau đó tìm ngược lên trên đến dòng form, thêm vào trong nó:
```html
<!-- BEGIN: captcha --> data-captcha="xxx"<!-- END: captcha -->
```
xxx chính là giá trị của thuộc tính [name] mà ta ghi nhớ trên.
* Tìm đến (ở các file TPL):
```html
<!-- BEGIN: recaptcha -->...<!-- END: recaptcha -->
```
Xóa toàn bộ đoạn mã này. Sau đó tìm ngược lên trên đến dòng form, thêm vào trong nó:
```html
<!-- BEGIN: recaptcha --> data-recaptcha2="1"<!-- END: recaptcha -->
```
* Tìm và xóa (ở các file TPL):
```html
 onclick="btnClickSubmit(event,this.form);"
```
* Tìm đến (ở các file JS bằng từ khóa `change_captcha`) đoạn mã kiểu như:
```js
                var b = $("[onclick*='change_captcha']", form);
                b.length && b.click();
                if ($('[data-toggle=recaptcha]', form).length || $("[data-recaptcha3]", $(form).parent()).length) {
                    change_captcha()
                }
```
Thay bằng:
```js
                formChangeCaptcha(form);
```
* Tìm đến (ở các file JS bằng từ khóa `reCaptcha2Recreate`) đoạn mã kiểu như:
```js
                if ($('[data-toggle=recaptcha]', $(fm)).length) {
                    reCaptcha2Recreate($(fm));
                    "undefined" != typeof grecaptcha ? reCaptcha2OnLoad() : reCaptcha2ApiLoad()
                } else if ($("[data-recaptcha3]", $(fm)).length && "undefined" === typeof grecaptcha) {
                    reCaptcha3ApiLoad()
                }
```
Thay bằng:
```js
                loadCaptcha($(fm));
```
* Tìm đến (thư mục modules, các file PHP dùng để kiểm tra tính hợp lệ của captcha bằng từ khóa `nv_capcha_txt`) đoạn mã kiểu như:
```php
    if (isset($post['captcha']) and !nv_capcha_txt($post['captcha'], $module_captcha)) {
        nv_jsonOutput([
            'status' => 'error',
            'input' => 'captcha',
            'mess' => ($module_captcha == 'recaptcha') ? $lang_global['securitycodeincorrect1'] : $lang_global['securitycodeincorrect']
        ]);
    }
```
Thay bằng:
```php
    if (isset($post['captcha']) and !nv_capcha_txt($post['captcha'], $module_captcha)) {
        nv_jsonOutput([
            'status' => 'error',
            'input' => '',// Giá trị rỗng
            'mess' => ($module_captcha == 'recaptcha') ? $lang_global['securitycodeincorrect1'] : $lang_global['securitycodeincorrect']
        ]);
    }
```

### Tách các mã JS dùng chung cho tất cả các theme ra 1 file riêng
*  themes/tên_theme/js/main.js
1. Xóa các variable: `myTimerPage`, `myTimersecField`, `tip_autoclose`, `ftip_autoclose`, `reCapIDs`
2. Xóa các function (nếu có): timeoutsesscancel, timeoutsessrun, locationReplace, checkAll, checkSingle, tipAutoClose, ftipAutoClose, loginForm, modalShow, modalShowByObj, cookie_notice_hide, change_captcha, isRecaptchaCheck, reCaptcha2Recreate, btnClickSubmit, reCaptcha2OnLoad, reCaptcha2Callback, reCaptcha2ApiLoad, reCaptchaExecute, reCaptcha3ApiLoad
3. Thay đổi các function (nếu có): [tipHide](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L55-L58), [ftipHide](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L61-L65), [tipShow](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L67-L85), [ftipShow](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L87-L108), [openID_load](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L110-L113), [showSubBreadcrumbs](https://github.com/nukeviet/nukeviet/blob/553f711076a9a616c7958eeb9f128a1d4eb694af/themes/default/js/main.js#L185-L192)
4. Tìm và xóa:
```js
    // Modify all empty link
    $('a[href="#"], a[href=""]').on("click", function(e) {
        e.preventDefault();
    });
```
```js
    // Add rel="noopener noreferrer nofollow" to all external links
    $('a[href^="http"]').not('a[href*="' + location.hostname + '"]').not('[rel*=dofollow]').attr({
        target: "_blank",
        rel: "noopener noreferrer nofollow"
    });
```
```js
    // Show messger timeout login users
    nv_is_user && (myTimerPage = setTimeout(function() {
        timeoutsessrun()
    }, nv_check_pass_mstime));
```
```js
    //Tip + Ftip
    $("[data-toggle=collapse]").click(function() {
        tipHide();
        ftipHide();
    });
```
```js
    $(document).on("keydown", function(a) {
        27 === a.keyCode && (tip_active && tip_autoclose && tipHide(), ftip_active && ftip_autoclose && ftipHide())
    });
```
```js
    $(document).on("click", function() {
        tip_active && tip_autoclose && tipHide();
        ftip_active && ftip_autoclose && ftipHide()
    });
```
```js
    $("#tip, #ftip").on("click", function(a) {
        a.stopPropagation()
    });
```
```js
    $("[data-toggle=tip], [data-toggle=ftip]").click(function() {...});
```
```js
    // maxLength for textarea
    $("textarea").on("input propertychange", function() {
        var a = $(this).prop("maxLength");
        if (!a || "number" != typeof a) {
            var a = $(this).attr("maxlength"),
                b = $(this).val();
            b.length > a && $(this).val(b.substr(0, a))
        }
    });
```
```js
    //Alerts
    $("[data-dismiss=alert]").on("click", function() {
        $(this).is(".close") && $(this).parent().remove()
    });
```
```js
    $("[data-location]").on("click", function() {
        if (window.location.origin + $(this).data("location") != window.location.href) {
            locationReplace($(this).data("location"))
        }
    });
```
```js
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
```js
    (0 < $(".fb-like").length) && (1 > $("#fb-root").length && $("body").append('<div id="fb-root"></div>'), function(a, b, c) {
        var d = a.getElementsByTagName(b)[0];
        var fb_app_id = ($('[property="fb:app_id"]').length > 0) ? '&appId=' + $('[property="fb:app_id"]').attr("content") : '';
        var fb_locale = ($('[property="og:locale"]').length > 0) ? $('[property="og:locale"]').attr("content") : ((nv_lang_data == "vi") ? 'vi_VN' : 'en_US');
        a.getElementById(c) || (a = a.createElement(b), a.id = c, a.src = "//connect.facebook.net/" + fb_locale + "/all.js#xfbml=1" + fb_app_id, d.parentNode.insertBefore(a, d));
    }(document, "script", "facebook-jssdk"));
    0 < $(".twitter-share-button").length && function() {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.src = "//platform.twitter.com/widgets.js";
        var b = document.getElementsByTagName("script")[0];
        b.parentNode.insertBefore(a, b);
    }();
    0 < $(".zalo-share-button, .zalo-follow-only-button, .zalo-follow-button, .zalo-chat-widget").length && function() {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.src = "//sp.zalo.me/plugins/sdk.js";
        var b = document.getElementsByTagName("script")[0];
        b.parentNode.insertBefore(a, b);
    }();
    if ($('[data-toggle=recaptcha]').length) {
        reCaptcha2ApiLoad()
    } else if ($("[data-recaptcha3]").length) {
        reCaptcha3ApiLoad()
    }
```
5. Thêm vào trong khu vực `$(function() {...})`:
```js
    $('body').on('click', '[data-toggle=showSubBreadcrumbs]', function(e) {
        e.preventDefault();
        showSubBreadcrumbs(this)
    });

    $(document).on('click', function(event) {
        if (tip_active && !($(event.target).closest("[data-toggle=tip]", this).length || $(event.target).closest("#tip", this).length || $(event.target).closest(".modal").length)) {
            tipHide()
        } else if (ftip_active && !($(event.target).closest("[data-toggle=ftip]", this).length || $(event.target).closest("#ftip", this).length || $(event.target).closest(".modal").length)) {
            ftipHide()
        }
    });

    $("[data-toggle=tip], [data-toggle=ftip]").click(function(e) {
        e.preventDefault();
        var a = $(this).attr("data-target"),
            b = $(this).attr("data-toggle"),
            c = $("#" + b).attr("data-content");
        var callback = $(this).data("callback");
        if (a != c) {
            "" != c && $('[data-target="' + c + '"]').attr("data-click", "y");
            $("#" + b + " .bg").html($(a).html());
            "tip" == b ? tipShow(this, a, callback) : ftipShow(this, a, callback)
        } else {
            if ("n" == $(this).attr("data-click")) {
                "tip" == b ? tipHide() : ftipHide()
            } else {
                "tip" == b ? tipShow(this, a) : ftipShow(this, a)
            }
        }
    });

    //Đăng nhập bằng OpenID
    $('body').on('click', '[data-toggle=openID_load]', function(e) {
        e.preventDefault();
        openID_load(this)
    });
```
Xem chi tiết thay đổi như [ở đây](https://github.com/nukeviet/nukeviet/commit/553f711076a9a616c7958eeb9f128a1d4eb694af#diff-690d75316605b2c4295f2d37838f68e9f4e6a3e5bfa614102bb6606e0a870f0a)

### [Kích hoạt thuộc tính nonce cho các script](https://github.com/nukeviet/nukeviet/commit/f4148969bbe136f41e0277dfd64d9d44781b701e)
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'nv_csp_script_nonce', '0');
```
Ghi chú:
* Thuộc tính `nonce` phục vụ cho chính sách bảo mật nội dung của một trang web, quyết định việc script nào đó có được áp dụng hay không (script chỉ được thực thi khi có thuộc tính `nonce` do hệ thống tự động xác định và thêm vào). Nó được coi là an toàn và dùng để thay thế `unsafe-inline` trong CSP.
* Khi bật thuộc tính này, hệ thống sẽ tự động tạo mã `nonce` 20 ký tự ngẫu nhiên và thêm vào các script được liệt kê trong các file TPL (chứ không phải do người dùng đưa vào). Lúc đó, chỉ các script có `nonce` mới được thực thi.
* Hệ thống không thể tự động thêm nonce vào các script được chèn vào html từ mã php, cho nên cần thực hiện việc này thủ công như sau:

Tìm trong thư mục modules tất cả các trường hợp có chứa khóa:
```html
<script
```
Kiểm tra xem nó đã được thêm nonce chưa, nếu chưa thì thay thế bằng:
```html
<script' . (defined('NV_SCRIPT_NONCE') ? ' nonce="' . NV_SCRIPT_NONCE . '"' : '') . '
```
* Thuộc tính này cũng vô hiệu hóa các thuộc tính quản lý sự kiện nội tuyến trong mã HTML (bắt đầu bằng `on` như `onclick`, `onload`, `onsubmit`...) hay các giá trị có `javascript:`. Như vậy, trước khi bật thuộc tính này cần sửa lại như ví dụ sau:

Tìm đến:
```html
<button type="button" onclick="myFunction();">My Button</button>
```
Thay bằng:
```html
<button type="button" data-toggle="myFunction">My Button</button>
<script>
$(function() {
    $('[data-toggle=myFunction]').on('click', function(e) {
        e.preventDefault();
        myFunction()
    })
})
</script>
```
Tốt nhất nên ghi `$(function() {...})` trên vào trong file JS chạy cùng trang (ví dụ: main.js, news.js...)

### Tách HTML ra khỏi PHP code của module Voting
* themes/tên_theme/modules/voting/global.voting.tpl

Tìm đến:
```html
<!-- BEGIN: main -->
```
Thêm xuống dưới:
```html
<script src="{NV_STATIC_URL}themes/{TEMPLATE}/js/voting.js"></script>
```

### Viết lại module Statistics
* Thêm file [themes/tên_theme/js/chartstat.js](https://raw.githubusercontent.com/nukeviet/nukeviet/884357e30e0c455af65904d4811918a775dd4502/themes/default/js/chartstat.js)
* Thay mới [themes/tên_theme/modules/statistics/allbots.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allbots.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allbrowsers.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allbrowsers.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allcountries.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allcountries.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allos.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allos.tpl)
* Thay mới [themes/tên_theme/modules/statistics/allreferers.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/allreferers.tpl)
* Thay mới [themes/tên_theme/modules/statistics/main.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/884357e30e0c455af65904d4811918a775dd4502/themes/default/modules/statistics/main.tpl)
* Thay mới [themes/tên_theme/modules/statistics/referer.tpl](https://raw.githubusercontent.com/nukeviet/nukeviet/ba0035c8f7f7a3b2a62eb008f9a486ccb5324edc/themes/default/modules/statistics/referer.tpl)

### Sửa lại module Feeds
* `themes/tên_theme/css/feeds.css`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/ae9be60e6183fae505fc4ae7c515e525732d8105/themes/default/css/feeds.css)

### Sửa lại module Banners
* `themes/tên_theme/js/banners.js`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/js/banners.js)
* `themes/tên_theme/modules/banners/addads.tpl`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/modules/banners/addads.tpl)
* `themes/tên_theme/modules/banners/home.tpl`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/modules/banners/home.tpl)
* `themes/tên_theme/modules/banners/stats.tpl`: Sửa lại nội dung như [ở đây](https://raw.githubusercontent.com/nukeviet/nukeviet/9f0a1b7139f2f0a004e279891866a99b8b28ee95/themes/default/modules/banners/stats.tpl)


### [Cập nhật quản lý tập trung Captcha](https://github.com/nukeviet/nukeviet/commit/4defc8bc2e0cf99742421c0a75ed36baaa8e1c55)
_(Đã cập nhật vào NukeViet 4.5.01)_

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

### Fix lỗi JS liên quan đến reCaptcha
* themes/tên_theme/js/news.js

Thay đổi function newsSendMailModal với nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ab697d2d695799410f9fe937ac4a9647c11bfc0/themes/default/js/news.js#L101-L124)
* themes/tên_theme/js/users.js

Thay đổi function lostpass_validForm với nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/0ab697d2d695799410f9fe937ac4a9647c11bfc0/themes/default/js/users.js#L320-L384)

### [Chuyển kết nối file css ra ngoài giao diện](https://github.com/nukeviet/nukeviet/commit/cf771513e9ffc05aafe0f4f01026c16fb80ffcea)
Thay đổi giao diện:
*  themes/tên_theme/modules/users/block.login.tpl

Tìm đến:
```html
<!-- BEGIN: main -->
```
Thêm xuống dưới:
```html
<link rel="StyleSheet" href="{NV_STATIC_URL}themes/{BLOCK_CSS}/css/users.css">
```

### Cập nhật trang hiển thị thông tin thành viên
Thay đổi giao diện:
* themes/tên_theme/modules/users/viewdetailusers.tpl

Thay mới toàn bộ nội dung giống như [ở đây](https://github.com/nukeviet/nukeviet/blob/nukeviet4.6/themes/default/modules/users/viewdetailusers.tpl)

### Thêm link quay lại khu vực "Quản lý nhóm" từ khu vực "Thiết lập tài khoản"
Thay đổi giao diện
* themes/tên_theme/modules/users/info.tpl

Tìm đến:
```html
<div id="edit_basic"...>
...
<input type="button" value="{GLANG.reset}" class="btn btn-default" onclick="validReset(this.form);return!1;" />
```
và:
```html
<div id="edit_password"...>
...
<input type="button" value="{GLANG.reset}" class="btn btn-default" onclick="validReset(this.form);return!1;" />
```
và:
```html
<div id="edit_others"...>
...
<input type="button" value="{GLANG.reset}" class="btn btn-default" onclick="validReset(this.form);return!1;" />
```
Thêm xuống dưới (3 khu vực):
```html
<!-- BEGIN: return_group_manage -->
<br/><br/>
<a href="{GROUP_MANAGE.link}"><em class="fa fa-caret-right margin-right-sm"></em>{GROUP_MANAGE.title}</a>
<!-- END: return_group_manage -->
```

### [Cập nhật function lostpass_validForm](https://github.com/nukeviet/nukeviet/commit/5e809866dde86cac9c3e9089dde69c5a8e686e11)
Thay đổi giao diện:
* themes/tên_theme/js/users.js

Thay function lostpass_validForm như [ở đây](https://github.com/nukeviet/nukeviet/blob/5e809866dde86cac9c3e9089dde69c5a8e686e11/themes/default/js/users.js#L320-L381)

### [Cập nhật biểu mẫu đăng ký của module Users](https://github.com/nukeviet/nukeviet/commit/8267fb2f8463454a8be64de6d87573c86581385c)
Thay đổi giao diện:
* themes/tên_theme/modules/users/register_form.tpl

Tìm đến:
```html
data-pattern="/^(.){{PASS_MINLENGTH},{PASS_MAXLENGTH}}$/"
```
Thay bằng:
```html
data-pattern="{PASSWORD_PATTERN}"
```


### [Sửa lỗi popup không đóng khi hoàn thành cập nhật hình đại diện](https://github.com/nukeviet/nukeviet/commit/862b998e6ed3fd1b442daa05e5b96246ed11ba96)
Sửa giao diện:
*  themes/tên_theme/modules/users/avatar.tpl

Tìm đến:
```html
        <!-- BEGIN: complete2 -->
        if ('{DATA.client}' != '') {
            window.opener.postMessage('nv.reload', '{DATA.client}');
        } else {
            window.opener.location.reload();
        }
        window.close();
        <!-- END: complete2 -->
```
Thay bằng:
```html
        <!-- BEGIN: complete2 -->
        $(window).on("unload", function() {
            if ('{DATA.client}' != '') {
                window.opener.postMessage('nv.reload', '{DATA.client}');
            } else {
                window.opener.location.reload();
            }
        });
        window.close();
        <!-- END: complete2 -->
```

### [Thêm phương án trình bày RSS ở cấp độ theme](https://github.com/nukeviet/nukeviet/commit/f819507cc5f38bf0209129db344947e27aff8913)
* Tìm đến nv_rss_generate trong chức năng rss (thường ở các file modules/modules_name/funcs/rss.php của các module không phải trong nukeviet mặc định):
```php
nv_rss_generate(...);
exit();
```
Thêm lên trên:
```php
if (file_exists(NV_ROOTDIR . '/themes/' . $module_info['template'] . '/css/rss.xsl')) {
    $channel['xsltheme'] = $module_info['template'];
}
```

### [Xóa "Yahoo" đã lỗi thời khỏi module Contact](https://github.com/nukeviet/nukeviet/commit/e1063742bdfb59a672b89d4153250a2268e83635)
Thay đổi giao diện:
* Tìm và xóa trong các file nếu có thư mục: themes/my_theme/modules/contact:
```html
<!-- BEGIN: yahoo -->...<!-- END: yahoo -->
```

### [Block Headline của module News: Chuyển mã JS trong PHP sang file TPL](https://github.com/nukeviet/nukeviet/commit/e6063f4c5c6cec055a94d9365edfd4de276f31e7)
Thay đổi giao diện:
* themes/tên_theme/modules/news/block_headline.tpl

Tìm đến:
```html
<link type="text/css" rel="stylesheet" href="{NV_STATIC_URL}themes/{TEMPLATE}/css/contentslider.css" />
```
Thêm xuống dưới:
```html
<script src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/jquery/jquery.imgpreload.min.js"></script>
<script src="{NV_STATIC_URL}themes/{TEMPLATE}/js/contentslider.js"></script>
<script src="{NV_STATIC_URL}{NV_ASSETS_DIR}/js/jquery-ui/jquery-ui.min.js"></script>
```
Tìm đến:
```html
<!-- BEGIN: tooltip -->
<script type="text/javascript">
$(document).ready(function() {$("[data-rel='block_headline_tooltip'][data-content!='']").tooltip({
    placement: "{TOOLTIP_POSITION}",
    html: true,
    title: function(){return ( $(this).data('img') == '' ? '' : '<img class="img-thumbnail pull-left margin_image" src="' + $(this).data('img') + '" width="90" />' ) + '<p class="text-justify">' + $(this).data('content') + '</p><div class="clearfix"></div>';}
});});
</script>
<!-- END: tooltip -->
```
Thay bằng:
```html
<script>
$(function() {
<!-- BEGIN: imgpreload -->
    var b = [{IMGPRELOAD}];
    $.imgpreload(b, function() {
        for (var c = b.length, a = 0; a < c; a++) $("#slImg" + a).attr("src", b[a]);
        featuredcontentslider.init({
            id: "slider1",
            contentsource: ["inline", ""],
            toc: "#increment",
            nextprev: ["&nbsp;", "&nbsp;"],
            revealtype: "click",
            enablefade: [true, 0.2],
            autorotate: [true, 3E3],
            onChange: function() {}
        });
        $("#tabs").tabs({
            ajaxOptions: {
                error: function(e, f, g, d) {
                    $(d.hash).html("Couldnt load this tab.")
                }
            }
        });
        $("#topnews").show()
    });
<!-- END: imgpreload -->
<!-- BEGIN: tooltip -->
    $("[data-rel='block_headline_tooltip'][data-content!='']").tooltip({
        placement: "{TOOLTIP_POSITION}",
        html: true,
        title: function(){return ( $(this).data('img') == '' ? '' : '<img class="img-thumbnail pull-left margin_image" src="' + $(this).data('img') + '" width="90" />' ) + '<p class="text-justify">' + $(this).data('content') + '</p><div class="clearfix"></div>';}
    });
<!-- END: tooltip -->
});
</script>
```

### [Cải thiện tính năng quản lý bài viết của tác giả trong module tin tức](https://github.com/nukeviet/nukeviet/commit/de11500c654ebc1ef8fa1d52ce9a57025b22280b)
Thay đổi giao diện:
* themes/tên_theme/modules/news/content.tpl
Tìm đến:
```html
<!-- END: your_articles -->
```
Thêm lên trên:
```html

<div class="news_column">
    <!-- BEGIN: news -->
    <div class="panel panel-default">
        <div class="panel-body">
            <!-- BEGIN: status_note -->
            <div class="alert alert-warning">
                {CONTENT.status_note}
            </div>
            <!-- END: status_note -->
            <!-- BEGIN: image -->
            <a href="{CONTENT.link}" title="{CONTENT.title}" {CONTENT.target_blank}><img alt="{HOMEIMGALT1}" src="{HOMEIMG1}" width="{IMGWIDTH1}" class="img-thumbnail pull-left imghome" /></a>
            <!-- END: image -->
            <h3>
                <a href="{CONTENT.link}" title="{CONTENT.title}" {CONTENT.target_blank}>{CONTENT.title}</a>
            </h3>
            <div class="text-muted">
                <ul class="list-unstyled list-inline">
                    <li><em class="fa fa-clock-o">&nbsp;</em> {CONTENT.publtime}</li>
                    <li><em class="fa fa-eye">&nbsp;</em> {LANG.view}: {CONTENT.hitstotal}</li>
                </ul>
            </div>
            {CONTENT.hometext}
            <!-- BEGIN: adminlink -->
            <p class="text-right">
                {ADMINLINK}
            </p>
            <!-- END: adminlink -->
        </div>
    </div>
    <!-- END: news -->
</div>
<!-- BEGIN: generate_page -->
<div class="clearfix"></div>
<div class="text-center">
    {GENERATE_PAGE}
</div>
<!-- END: generate_page -->
```
Tìm đến:
```html
     <ul class="list-inline text-center">
        <input type="hidden" name="contentid" value="{DATA.id}" />
        <input type="hidden" name="checkss" value="{CHECKSS}" />
        ...
    </ul>
    <br />
</form>
<!-- END: main -->
```
Thay bằng:
```html
    <div class="form-inline text-center">
        <div class="form-group">
            <select class="form-control" name="status" style="width: auto">
                <!-- BEGIN: save_status -->
                <option value="{SAVE_STATUS.val}" {SAVE_STATUS.sel}>{SAVE_STATUS.name}</option>
                <!-- END: save_status -->
            </select>
            <input type="hidden" name="save" value="1" />
            <input type="submit" class="btn btn-primary" value="{GLANG.submit}" onclick="btnClickSubmit(event,this.form);">
        </div>
    </div>
    <br />
</form>
<!-- END: main -->
```

### [Thêm khả năng loại trừ kết nối đến các tệp js của Giao diện mặc định](https://github.com/nukeviet/nukeviet/commit/7ba0c58b2ee59ea41a1176f1eb3a2108bfa38932)
_Ghi chú: Mặc định, khi ở giao diện đang sử dụng không có file js của module nào đó, nhưng tồn tại ở theme Default, thì hệ thống kết nối với file js của theme Default. Nếu không muốn module nào đó kết nối với file js của theme Default, hãy thêm file rỗng sau: themes/tên_theme_đang_sử_dụng/js/tên_module.nojs_

### [Thêm nút Zalo vào module Contact](https://github.com/nukeviet/nukeviet/commit/0560c798b97342085aa246f3d136c8e708cc653f)
Thay đổi giao diện:
* Kiểm tra xem có tồn tại các files sau hay không. Nếu có thì chép các file tương ứng từ thư mục themes/default/fonts/ sang thư mục themes/tên_theme/fonts/: NukeVietIcons.svg, NukeVietIcons.ttf, NukeVietIcons.woff, NukeVietIcons.woff2
* themes/tên_theme/css/style.css

Tìm đến:
```css
.icon-nukeviet:before {...}
```
Thêm lên trên:
```css
.icon-zalo:before {
    content: "\e90b";
}

.icon-skype:before {
    content: "\e90a";
}

.icon-caret-right:before {
    content: "\e906";
}

.icon-caret-left:before {
    content: "\e907";
}

.icon-caret-up:before {
    content: "\e908";
}

.icon-caret-down:before {
    content: "\e909";
}

.icon-crown:before {
    content: "\e905";
}

.icon-error:before {
    content: "\e902";
}

.icon-success:before {
    content: "\e903";
}

.icon-info:before {
    content: "\e904";
}

.icon-eye:before {
    content: "\e900";
}

.icon-eye-slash:before {
    content: "\e901";
}
```
* themes/tên_theme/modules/contact/block.contact_default.tpl, themes/tên_theme/modules/contact/block.contact_list.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other --><li>{OTHER.name}:&nbsp; {OTHER.value}</li><!-- END: other -->
```
Thêm lên trên:
```html
<!-- BEGIN: zalo --><li><em class="icon-zalo"></em>&nbsp;<!-- BEGIN: item --><!-- BEGIN: comma -->&nbsp; <!-- END: comma --><a href="https://zalo.me/{ZALO.value}" title="{ZALO.name}">{ZALO.value}</a><!-- END: item --></li><!-- END: zalo -->
```
* themes/tên_theme/modules/contact/block.department.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other -->
```
Thêm lên trên:
```html
                <!-- BEGIN: zalo -->
                <tr>
                    <td>{ZALO.name}</td>
                    <td><!-- BEGIN: item --><!-- BEGIN: comma -->&nbsp; <!-- END: comma --><a href="https://zalo.me/{ZALO.value}" title="{ZALO.name}">{ZALO.value}</a><!-- END: item --></td>
                </tr>
                <!-- END: zalo -->
```
* themes/tên_theme/modules/contact/block.supporter.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other -->
```
Thêm lên trên:
```html
        <!-- BEGIN: zalo -->
        <li><em class="icon-zalo"></em>&nbsp;<!-- BEGIN: item -->
            <!-- BEGIN: comma -->&nbsp; <!-- END: comma -->
            <a href="https://zalo.me/{ZALO.value}" title="{ZALO.name}">{ZALO.value}</a>
        <!-- END: item --></li>
        <!-- END: zalo -->
```
* themes/tên_theme/modules/contact/main.tpl

Tìm đến dòng:
```html
<!-- BEGIN: other -->
```
Thêm lên trên:
```html
                    <!-- BEGIN: zalo -->
                    <p>
                        <em class="icon-zalo fa-horizon margin-right"></em>{ZALO.name}: <span>
                            <!-- BEGIN: item -->
                            <!-- BEGIN: comma -->&nbsp; <!-- END: comma -->
                            <a href="https://zalo.me/{ZALO.value}" class="black">{ZALO.value}</a>
                        <!-- END: item -->
                        </span>
                    </p>
                    <!-- END: zalo -->
```

### [Thêm Anti-CSRF token vào form Login](https://github.com/nukeviet/nukeviet/commit/937e0d0e0ff02a7f77c837150d2840d94f4487a0)
Thay đổi giao diện:
* themes/tên_theme/modules/users/login_form.tpl

Tìm đến:
```html
<form action="{USER_LOGIN}"...>
```
Thêm ngay xuống dưới:
```html
   <input type="hidden" name="_csrf" value="{CSRF}"/>
```

### [Fix lỗi đăng nhập khi mở cùng lúc 2 sửa sổ đăng nhập](https://github.com/nukeviet/nukeviet/commit/1cdbbb10a116143761730fe70ad512d391f37f4c)

Thay đổi giao diện:
* themes/tên_theme/modules/users/block.user_button.tpl

Tìm đến:
```js
function loginFormLoad() {...}
```
Thay bằng:
```js
function loginFormLoad() {
    $.ajax({
        type: 'POST',
        url: nv_base_siteurl + 'index.php?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=users&' + nv_fc_variable + '=login',
        cache: !1,
        data: {
            nv_ajax: 1,
            nv_redirect: '{NV_REDIRECT}'
        },
        dataType: "html"
    }).done(function(a) {
        if ('reload' == a) {
            location.reload()
        } else {
            $("#tip .log-area").html(a);
            change_captcha()
        }
    });
}
```

### [Thay đổi nguyên lý hoạt động của reCaptcha 3](https://github.com/nukeviet/nukeviet/commit/c3959e68af8415630365f0e5e770b8af74fe2aae)
Mã `g-recaptcha-response` sẽ không tự động sinh ra khi load trang. Nó chỉ được tạo khi click vào nút submit của form có chứa data-recaptcha3.

Thay đổi giao diện:
* themes/tên_theme/js/main.js: thay đổi function [tipShow](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L148-L150), [ftipShow](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L175-L177), [modalShow](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L269-L271), [change_captcha](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L355-L357); Thêm function [btnClickSubmit](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L386-L396); Xóa function [reCaptcha3OnLoad ](https://github.com/nukeviet/nukeviet/blob/40e9a576b55b27034ba930c923ee167a2b9eedc3/themes/default/js/main.js#L464-L481); Thêm function [reCaptchaExecute](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/main.js#L474-L486); 

Tìm: 
`a.src = "//www.google.com/recaptcha/api.js?render=" + nv_recaptcha_sitekey + "&onload=reCaptcha3OnLoad";` 

thay bằng: 
`a.src = "//www.google.com/recaptcha/api.js?render=" + nv_recaptcha_sitekey;`

* themes/tên_theme/js/voting.js: thay đổi function [nv_sendvoting](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/voting.js#L33-L37)
* themes/tên_theme/js/comment.js: Thêm function [commentFormSubmit](https://github.com/nukeviet/nukeviet/blob/c3959e68af8415630365f0e5e770b8af74fe2aae/themes/default/js/comment.js#L94-L111)
* Tìm ở các files TPL bằng từ khóa: `<!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->` Tại form tìm được tìm tiếp đến button hay input có: `[type=submit]` Thêm vào: ` onclick="btnClickSubmit(event,this.form);"`
* Trong các trường hợp khác cần xem xét cụ thể. Quan trọng nhất có chứa đoạn js dùng để sinh ra mã g-recaptcha-response trước khi submit:
```js
if ($(form).data('recaptcha3')) {
    reCaptchaExecute(form, function() {
        ...
        $(form).submit()
    })
} else {
    ...
    $(form).submit()
}
```
Hoặc dùng trực tiếp đoạn mã của reCaptcha:
```js
if ($(form).data('recaptcha3')) {
    grecaptcha.execute(nv_recaptcha_sitekey, {
        action: "formSubmit"
    }).then(function (a) {
        $("[name=g-recaptcha-response]", form).length ? $("[name=g-recaptcha-response]", form).val(a) : (a = $('<input type="hidden" name="g-recaptcha-response" value="' + a + '"/>'), $(form).append(a));
        ...
        $(form).submit()
    })
} else {
    ...
    $(form).submit()
}
```
**Ghi chú:**

* Các `input[type=submit]` có `[name=submit]` được coi là lỗi JS khiến submit() không được thực thi.
* Nếu gặp trường hợp có `[name=submit]` cần thay bằng `[name=fsubmit]` (sửa trong các file TPL và PHP)

### [Thêm quản lý thay đổi mật khẩu đăng nhập](https://github.com/nukeviet/nukeviet/commit/8728f99a4086a89df1476ed3648ca4b2900ebc26)
```sql
ALTER TABLE `nv4_users`
	ADD COLUMN `pass_creation_time` INT(11) NOT NULL DEFAULT 0 AFTER `safekey`,
	ADD COLUMN `pass_reset_request` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 AFTER `pass_creation_time`;

CREATE TABLE IF NOT EXISTS nv4_users_oldpass (
    userid mediumint(8) unsigned NOT NULL DEFAULT '0',
    password varchar(150) NOT NULL DEFAULT '',
    pass_creation_time INT(11) NOT NULL DEFAULT '0',
    UNIQUE KEY pass_creation_time (userid, pass_creation_time)
);

INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'pass_timeout', '0');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'oldpass_num', '5');
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('sys', 'site', 'send_pass', '1');
```
Sửa giao diện:
* themes/tên_theme/css/users.css: Thêm xuống dưới cùng đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/css/users.css#L286-L316)
* themes/tên_theme/modules/users/info.tpl: Thêm xuống dưới `<!-- BEGIN: main -->` đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/modules/users/info.tpl#L5-L9)
* themes/tên_theme/modules/users/userinfo.tpl: Thêm xuống dưới `<!-- BEGIN: main -->` đoạn mã như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/modules/users/userinfo.tpl#L2-L6)

Thêm file:
* themes/tên_theme/modules/users/changepass.tpl: Có nội dung như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/modules/users/changepass.tpl#L1-L49)

### [Sửa lỗi chuyển hướng khi tích hợp SSO](https://github.com/nukeviet/nukeviet/commit/4cdbb4fce3f53a43eff8c45ff9d443144960731e)

Sửa giao diện:
* themes/tên_theme/layout/footer_only.tpl: Sửa lại đoạn mã javascript `function nvgSSOReciver(event) { ... window.addEventListener('message', nvgSSOReciver, false);` giống như [ở đây](https://github.com/nukeviet/nukeviet/blob/8728f99a4086a89df1476ed3648ca4b2900ebc26/themes/default/layout/footer_only.tpl#L10-L27)
* themes/tên_theme/modules/users/avatar.tpl: Tìm đến đoạn `window.opener.postMessage('SUCCESS', '{DATA.client}');` và sửa thành `window.opener.postMessage('nv.reload', '{DATA.client}');`
* themes/tên_theme/modules/users/block.login.tpl, themes/tên_theme/modules/users/block.user_button.tpl, themes/tên_theme/modules/users/userinfo.tpl: Tìm và xóa đoạn mã:
```html
                <!-- BEGIN: crossdomain_listener -->
                <script type="text/javascript">
                function SSOReciver(event) {
                    if (event.origin !== '{SSO_REGISTER_ORIGIN}') {
                        return false;
                    }
                    location.reload();
                }
                window.addEventListener("message", SSOReciver, false);
                </script>
                <!-- END: crossdomain_listener -->
```
