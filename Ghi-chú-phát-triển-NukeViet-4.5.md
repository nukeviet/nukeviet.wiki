## Phát triển 4.5.00

### Chức năng thành viên chỉnh bình chọn một lần

```sql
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


