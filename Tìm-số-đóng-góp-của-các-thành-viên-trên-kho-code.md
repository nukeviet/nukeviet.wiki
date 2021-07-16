Chạy lệnh git sau để liệt kê ra file change.txt
```
git log --pretty=format:"%h#@#%ct#@#%ae#@#%ce#@#%s" >change.txt
```

Sau đó dùng php để phân tích:
```php
<?php
define('NV_SYSTEM', true);
// Xac dinh thu muc goc cua site
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __file__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';

//git log --pretty=format:"%h#@#%ct#@#%ae#@#%ce#@#%s" >t4.txt
$string = file_get_contents(NV_ROOTDIR . '/change.txt');
$array_expression = explode("\n", $string);
$t1 = mktime(16, 0, 1, 6, 22, 2021);
echo '<pre>';
$array_author = array();
foreach ($array_expression as $string) {
    if (strpos($string, 'Merge pull request') === false and strpos($string, 'Merge branch') === false) {
        $array_cm = explode("#@#", $string);
        $t = $array_cm[1];
        if ($t > $t1) {
            $array_cm[1] = date('d/m/Y H:i', $array_cm[1]);
            // print_r($array_cm);
            $email = $array_cm[2];
            if ($email == 'thao@vinades.vn') {
                $email = 'contact@vinades.vn';
            }
            $array_author[$email] = (isset($array_author[$email])) ? $array_author[$email] + 1 : 1;
        }
    }

}

arsort($array_author);
$Array_Link = array(
    'contact@vinades.vn' => 'vinades',
    'anhtu@vinades.vn' => 'anhtunguyen',
    'vuthao27@gmail.com' => 'vuthao',
    'phantandung92@gmail.com' => 'hoaquynhtim99',
    'anhyeuviolet@users.noreply.github.com' => 'anhyeuviolet',
    'hongoctrien@2mit.org' => 'mynukeviet',
    'thehung@vinades.vn' => 'thehung',
    'thao@vinades.vn' => 'vinades'
);
foreach ($array_author as $key => $commits) {
    $urli = $Array_Link[$key];
    echo "<a target=\"_blank\" href=\"https://github.com/" . $urli . "\">" . $urli . " (" . $commits . " commits)</a>,\n";
}
print_r($array_author);

echo '</pre>';

```