# Cập nhật class Upload
Với các module không nằm trong mặc định, Tìm đến đoạn
```php
$upload = new NukeViet\Files\Upload
```
Thêm xuống duới dòng sau:
```php
$upload->setLanguage($lang_global);
```
Nếu không làm việc này module vẫn chạy, nhưng nếu có lỗi thì ngôn ngữ báo lỗi của phần upload sẽ là tiếng Anh

# Cập nhật chức năng của module quảng cáo

```sql
ALTER TABLE `nv4_banners_plans` ADD `uploadtype` VARCHAR(255) NOT NULL DEFAULT '' AFTER `require_image`;
ALTER TABLE `nv4_banners_plans` ADD `uploadgroup` VARCHAR(255) NOT NULL DEFAULT '' AFTER `uploadtype`;
ALTER TABLE `nv4_banners_plans` ADD `exp_time` INT(11) UNSIGNED NOT NULL DEFAULT '0' AFTER `uploadgroup`;
DROP TABLE nv4_banners_clients;
```

Xóa các file sau:

```
modules\banners\admin\add_client.php
modules\banners\admin\banners_client.php
modules\banners\admin\change_act_client.php
modules\banners\admin\cl_list.php
modules\banners\admin\client_list.php
modules\banners\admin\del_client.php
modules\banners\admin\edit_client.php
modules\banners\admin\info_cl.php
modules\banners\admin\info_client.php
themes\admin_default\modules\banners\add_client.tpl
themes\admin_default\modules\banners\banners_client.tpl
themes\admin_default\modules\banners\cl_list.tpl
themes\admin_default\modules\banners\client_list.tpl
themes\admin_default\modules\banners\edit_client.tpl
themes\admin_default\modules\banners\info_cl.tpl
themes\admin_default\modules\banners\info_client.tpl
```


Tool update khách hàng sang thành viên

```php
/**
 * nv_get_banner_language()
 *
 * @param mixed $lang
 * @param mixed $langkey
 * @return
 */
function nv_get_banner_language($lang, $langkey)
{
    $langreturn = nv_ucfirst($langkey);
    $keyfound = false;
    $lang_module = $lang_translator = array();

    if (file_exists(NV_ROOTDIR . '/modules/banners/language/' . $lang . '.php')) {
        include NV_ROOTDIR . '/modules/banners/language/' . $lang . '.php';
        if (isset($lang_module[$langkey])) {
            $langreturn = $lang_module[$langkey];
            $keyfound = true;
        }
    }

    if (!$keyfound and file_exists(NV_ROOTDIR . '/modules/banners/language/en.php')) {
        include NV_ROOTDIR . '/modules/banners/language/en.php';
        if (isset($lang_module[$langkey])) {
            $langreturn = $lang_module[$langkey];
        }
    }

    return $langreturn;
}

// Nếu site có banner clients mới tác động đến fields
$sql = "SELECT * FROM " . NV_BANNERS_GLOBALTABLE . "_clients";
$array_banner_clients = $db->query($sql)->fetchAll();

if (!empty($array_banner_clients)) {
    $sql = 'SELECT * FROM ' . $db_config['prefix'] . '_setup_language WHERE setup=1';
    $array_langsetup = $db->query($sql)->fetchAll();

    // Chuẩn bị các trường dữ liệu
    $array_bannercl_fields = array(
        'website' => array('url'),
        'location' => array('none'),
        'yim' => array('none'),
        'phone' => array('none'),
        'fax' => array('none'),
        'mobile' => array('none')
    );
    $custom_fields = array();

    $sql = 'SELECT * FROM ' . NV_USERS_GLOBALTABLE . '_field';
    $result = $db->query($sql);

    while ($row = $result->fetch()) {
        $custom_fields[$row['field']] = $row;
    }

    // Chuẩn bị các trường dữ liệu
    $weight = sizeof($custom_fields);
    foreach ($array_bannercl_fields as $field => $field_data) {
        if (!isset($custom_fields[$field])) {
            $weight++;

            $language = array();
            foreach ($array_langsetup as $lang) {
                $language[$lang['lang']] = array(
                    0 => nv_get_banner_language($lang['lang'], $field),
                    1 => ''
                );
            }

            $array = array();
            $array['field'] = $field;
            $array['weight'] = $weight;
            $array['field_type'] = 'textbox';
            $array['field_choices'] = '';
            $array['sql_choices'] = '';
            $array['match_type'] = $field_data[0];
            $array['match_regex'] = '';
            $array['func_callback'] = '';
            $array['min_length'] = 0;
            $array['max_length'] = 255;
            $array['required'] = 0;
            $array['show_register'] = 0;
            $array['user_editable'] = 1;
            $array['show_profile'] = 0;
            $array['class'] = '';
            $array['language'] = serialize($language);
            $array['default_value'] = '';

            $sql = 'INSERT INTO ' . NV_USERS_GLOBALTABLE . '_field (
                field, weight, field_type, field_choices, sql_choices, match_type, match_regex, func_callback, min_length, max_length, required,
                show_register, user_editable, show_profile, class, language, default_value
            ) VALUES (
                :field, :weight, :field_type, :field_choices, :sql_choices, :match_type, :match_regex, :func_callback, :min_length, :max_length, :required,
                :show_register, :user_editable, :show_profile, :class, :language, :default_value
            )';

            $fid = $db->insert_id($sql, 'fid', $array);

            if ($fid) {
                try {
                    $db->exec('ALTER TABLE ' . NV_USERS_GLOBALTABLE . '_info ADD ' . $field . ' VARCHAR(255) NOT NULL DEFAULT \'\'');
                } catch (PDOException $e) {
                    trigger_error($e->getMessage());
                }
            }
        }
    }

    // Bắt đầu lưu client vào
    foreach ($array_banner_clients as $client) {
        // Xác định trùng email
        $sql = 'SELECT userid FROM ' . NV_USERS_GLOBALTABLE . ' WHERE email=:email';
        $sth = $db->prepare($sql);
        $sth->bindParam(':email', $client['email'], PDO::PARAM_STR);
        $sth->execute();
        $user = $sth->fetch();
        if (empty($user)) {
            // Xác định tên đăng nhập không bị trùng
            $username = $client['login'];
            $offset = 0;
            while ($db->query('SELECT userid FROM ' . NV_USERS_GLOBALTABLE . ' WHERE username=' . $db->quote($username))->rowCount()) {
                $offset++;
                $username = $username . $offset;
            }
            // Thêm tài khoản
            $sql = "INSERT INTO " . NV_USERS_GLOBALTABLE . " (
                group_id, username, md5username, password, email, first_name, last_name, gender, birthday, sig, regdate,
                question, answer, passlostkey, view_mail,
                remember, in_groups, active, checknum, last_login, last_ip, last_agent, last_openid, idsite
            ) VALUES (
                4,
                :username,
                :md5_username,
                :password,
                :email,
                :first_name,
                :last_name,
                '', 0, '', " . $client['reg_time'] . ", '', '',
                '', 0, 1, '4', " . $client['act'] . ", '', 0, '', '', '', " . $global_config['idsite'] . "
            )";

            $data_insert = array();
            $data_insert['username'] = $username;
            $data_insert['md5_username'] = nv_md5safe($username);
            $data_insert['password'] = $client['pass'];
            $data_insert['email'] = $client['email'];
            $data_insert['first_name'] = '';
            $data_insert['last_name'] = $client['full_name'];

            $userid = $db->insert_id($sql, 'userid', $data_insert);

            if ($userid) {
                try {
                    $db->exec('INSERT INTO ' . NV_USERS_GLOBALTABLE . '_info (userid) VALUES (' . $userid . ')');
                } catch (PDOException $e) {
                    trigger_error($e->getMessage());
                }
                $user = array('userid' => $userid);
            }
        }

        if (!empty($user)) {
            $array_info = array();
            foreach ($array_bannercl_fields as $fkey => $fval) {
                if (!empty($client[$fkey])) {
                    $array_info[$fkey] = $db->quote($client[$fkey]);
                }
            }

            if (!empty($array_info)) {
                $sql = array();
                foreach ($array_info as $fkey => $fval) {
                    $sql[] = $fkey . '=' . $fval;
                }
                $sql = 'UPDATE ' . NV_USERS_GLOBALTABLE . '_info SET ' . implode(', ', $sql) . ' WHERE userid=' . $user['userid'];
                try {
                    $db->query($sql);
                } catch (PDOException $e) {
                    trigger_error($e->getMessage());
                }
            }

            // Cập nhật các quảng cáo
            $db->query('UPDATE ' . NV_BANNERS_GLOBALTABLE . '_rows SET clid=' . $user['userid'] . ' WHERE clid=' . $client['id']);
        }
    }
}
```