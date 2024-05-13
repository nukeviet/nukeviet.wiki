<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2023 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

define('NV_SYSTEM', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';

echo '<pre><code>';

if (file_exists(NV_ROOTDIR . '/emailtemplates46.txt')) {
    die("Đã hoàn tất trước đó rồi\n");
}

$array_data = [];
$module_file_by_title = [];
$error = 0;

foreach ($global_config['setup_langs'] as $lang) {
    echo "<h1>Kiểm tra trên ngôn ngữ " . $lang . ":</h1>\n";

    $sql = "SELECT * FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file IN('news', 'two-step-verification', 'users')";
    $result = $db->query($sql);

    while ($module = $result->fetch()) {
        $module_file_by_title[$lang][$module['title']] = $module['module_file'];

        echo "Kiểm tra module " . $module['title'] . ":\n";

        $file_email = NV_ROOTDIR . '/modules/' . $module['module_file'] . '/language/email_' . $lang . '.php';
        if (file_exists($file_email)) {
            echo "Tệp email_" . $lang . ".php tồn tại\n";

            $module_emails = [];
            $module_name = $module['title'];
            require $file_email;

            $array_data[$lang][$module_name] = $module_emails;
            foreach ($module_emails as $emailid => $emaildata) {
                $array_data[$lang][$module_name][$emailid]['langs'][$lang] = [
                    't' => $emaildata['t'],
                    's' => '',
                    'c' => '',
                ];

                if (!empty($emaildata['pfile'])) {
                    $error++;
                    echo "Email ID: " . $emailid . " không xử lý được vì pfile\n";
                }
            }

            // Đọc trên các ngôn ngữ khác
            foreach ($global_config['setup_langs'] as $lang_i) {
                if ($lang_i == $lang) {
                    continue;
                }
                $file_email = NV_ROOTDIR . '/modules/' . $module['module_file'] . '/language/email_' . $lang_i . '.php';
                if (!file_exists($file_email)) {
                    foreach ($array_data[$lang][$module_name] as $emailid => $emaildata) {
                        $array_data[$lang][$module_name][$emailid]['langs'][$lang_i] = [
                            't' => $emaildata['t'],
                            's' => '',
                            'c' => '',
                        ];
                    }
                    continue;
                }
                $module_emails = [];
                require $file_email;
                foreach ($array_data[$lang][$module_name] as $emailid => $emaildata) {
                    $array_data[$lang][$module_name][$emailid]['langs'][$lang_i] = [
                        't' => isset($module_emails[$emailid]) ? $module_emails[$emailid]['t'] : $emaildata['t'],
                        's' => isset($module_emails[$emailid]) ? $module_emails[$emailid]['s'] : '',
                        'c' => isset($module_emails[$emailid]) ? $module_emails[$emailid]['c'] : '',
                    ];
                }
            }
        } else {
            echo "Tệp email_" . $lang . ".php không tại\n";
            $error++;
        }
        echo "\n";
    }
    $result->closeCursor();

    echo "\n";
}

if ($error) {
    die("Có " . $error . " lỗi, xin mời kiểm tra lại\n");
}

$field_title = $field_value = '';
foreach ($global_config['setup_langs'] as $lang_i) {
    $field_title .= ', ' . $lang_i . '_title, ' . $lang_i . '_subject, ' . $lang_i . '_content';
    $field_value .= ', :' . $lang_i . '_title, :' . $lang_i . '_subject, :' . $lang_i . '_content';
}

$db->beginTransaction();

foreach ($array_data as $lang => $values) {
    echo "<h1>Cài đặt email ngôn ngữ " . $lang . ":</h1>\n";

    foreach ($values as $module_name => $emails) {
        echo "<strong>Cài đặt cho module " . $module_name . ":</strong>\n";

        foreach ($emails as $key => $value) {
            try {
                $sql = 'INSERT INTO ' . $db_config['prefix'] . '_emailtemplates (
                    lang, module_file, module_name, id, catid, sys_pids, time_add, send_name, send_email,
                    send_cc, send_bcc, attachments, is_system, is_plaintext, is_disabled,
                    is_selftemplate, default_subject, default_content' . $field_title . '
                ) VALUES (
                    ' . $db->quote($lang) . ', ' . $db->quote($module_file_by_title[$lang][$module_name]) . ', ' . $db->quote($module_name) . ',
                    ' . $key . ', ' . intval($value['catid'] ?? 4) . ',
                    ' . $db->quote($value['sys_pids'] ?? $value['pids'] ?? '') . ', ' . NV_CURRENTTIME . ',
                    :send_name, :send_email, :send_cc, :send_bcc, :attachments, ' . intval($value['is_system'] ?? 0) . ',
                    ' . intval($value['is_plaintext'] ?? 0) . ', ' . intval($value['is_disabled'] ?? 0) . ',
                    ' . intval($value['is_selftemplate'] ?? 0) . ', :default_subject, :default_content' . $field_value . '
                )';

                $sth = $db->prepare($sql);
                $sth->bindValue(':send_name', $value['send_name'] ?? '', PDO::PARAM_STR);
                $sth->bindValue(':send_email', $value['send_email'] ?? '', PDO::PARAM_STR);
                $sth->bindValue(':send_cc', $value['send_cc'] ?? '', PDO::PARAM_STR);
                $sth->bindValue(':send_bcc', $value['send_bcc'] ?? '', PDO::PARAM_STR);
                $sth->bindValue(':attachments', $value['attachments'] ?? '', PDO::PARAM_STR);
                $sth->bindValue(':default_subject', $value['s'], PDO::PARAM_STR);
                $sth->bindValue(':default_content', $value['c'], PDO::PARAM_STR);

                foreach ($global_config['setup_langs'] as $lang_i) {
                    if ($lang_i == $lang) {
                        $sth->bindValue(':' . $lang_i . '_title', $value['t'], PDO::PARAM_STR);
                        $sth->bindValue(':' . $lang_i . '_subject', '', PDO::PARAM_STR);
                        $sth->bindValue(':' . $lang_i . '_content', '', PDO::PARAM_STR);
                    } else {
                        $sth->bindValue(':' . $lang_i . '_title', $value['langs'][$lang_i]['t'], PDO::PARAM_STR);
                        $sth->bindValue(':' . $lang_i . '_subject', $value['langs'][$lang_i]['s'], PDO::PARAM_STR);
                        $sth->bindValue(':' . $lang_i . '_content', $value['langs'][$lang_i]['c'], PDO::PARAM_STR);
                    }
                }

                $sth->execute();
            } catch (Throwable $e) {
                $db->rollBack();
                echo htmlspecialchars(print_r($e, true));
                die('</code></pre>');
            }
        }

        echo "\n";
    }

    echo "\n";
}

$db->commit();

file_put_contents(NV_ROOTDIR . '/emailtemplates46.txt', NV_CURRENTTIME, LOCK_EX);

echo "Xong!\n";

die('</code></pre>');
