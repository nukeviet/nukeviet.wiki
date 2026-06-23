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

if (!defined('NV_IS_GODADMIN')) {
    die('Only GOD can access this file!');
}

echo '<pre><code>';

foreach ($global_config['setup_langs'] as $lang) {
    echo "<h1>Xóa trên ngôn ngữ " . $lang . ":</h1>\n";

    $sql = "SELECT * FROM " . $db_config['prefix'] . "_" . $lang . "_modules WHERE module_file='news'";
    $result = $db->query($sql);

    while ($module = $result->fetch()) {
        echo "Xóa trên module " . $module['title'] . ":\n";

        // Xóa loạt config
        $keys = [
            'instant_articles_active',
            'instant_articles_template',
            'instant_articles_httpauth',
            'instant_articles_username',
            'instant_articles_password',
            'instant_articles_livetime',
            'instant_articles_gettime',
            'instant_articles_auto',
        ];
        foreach ($keys as $key) {
            echo "Drop config " . $key . " =&gt; ";
            try {
                $db->query("DELETE FROM " . NV_CONFIG_GLOBALTABLE . " WHERE lang='" . $lang . "' AND module='" . $module['title'] . "'
                AND config_name='" . $key . "'");
                echo "OK\n";
            } catch (\Exception $e) {
                echo "Failed: " . $e->getMessage() . "\n";
            }
        }

        // Xóa bảng history
        echo "Drop INDEX instant_active cat " . $catid . " =&gt; ";
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_row_histories DROP instant_active, DROP instant_template, DROP instant_creatauto");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        // Xóa bảng modfuncs
        echo "Delete from modfuncs =&gt; ";
        try {
            $db->query("DELETE FROM " . $db_config['prefix'] . "_" . $lang . "_modfuncs WHERE func_name='instant-rss' AND in_module='" . $module['title'] . "';");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        $sql = "SELECT catid FROM " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_cat";
        $catids = $db->query($sql)->fetchAll(PDO::FETCH_COLUMN);

        foreach ($catids as $catid) {
            echo "Drop INDEX instant_active cat " . $catid . " =&gt; ";
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_" . $catid . " DROP INDEX instant_active");
                echo "OK\n";
            } catch (\Exception $e) {
                echo "Failed: " . $e->getMessage() . "\n";
            }

            echo "Drop INDEX instant_creatauto cat " . $catid . " =&gt; ";
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_" . $catid . " DROP INDEX instant_creatauto");
                echo "OK\n";
            } catch (\Exception $e) {
                echo "Failed: " . $e->getMessage() . "\n";
            }

            echo "Drop column instant_active cat " . $catid . " =&gt; ";
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_" . $catid . " DROP instant_active");
                echo "OK\n";
            } catch (\Exception $e) {
                echo "Failed: " . $e->getMessage() . "\n";
            }

            echo "Drop column instant_template cat " . $catid . " =&gt; ";
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_" . $catid . " DROP instant_template");
                echo "OK\n";
            } catch (\Exception $e) {
                echo "Failed: " . $e->getMessage() . "\n";
            }

            echo "Drop column instant_creatauto cat " . $catid . " =&gt; ";
            try {
                $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_" . $catid . " DROP instant_creatauto");
                echo "OK\n";
            } catch (\Exception $e) {
                echo "Failed: " . $e->getMessage() . "\n";
            }
        }

        // Xóa trên bảng rows
        echo "Drop INDEX instant_active bảng rows =&gt; ";
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_rows DROP INDEX instant_active");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        echo "Drop INDEX instant_creatauto bảng rows =&gt; ";
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_rows DROP INDEX instant_creatauto");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        echo "Drop column instant_active bảng rows =&gt; ";
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_rows DROP instant_active");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        echo "Drop column instant_template bảng rows =&gt; ";
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_rows DROP instant_template");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        echo "Drop column instant_creatauto bảng rows =&gt; ";
        try {
            $db->query("ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module['module_data'] . "_rows DROP instant_creatauto");
            echo "OK\n";
        } catch (\Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }
    $result->closeCursor();

    echo "\n";
}

echo "Xong!\n";

die('</code></pre>');
