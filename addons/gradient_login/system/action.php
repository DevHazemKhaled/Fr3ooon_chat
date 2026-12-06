<?php
require(__DIR__ . '/../../../system/config_session.php');
if (!boomAllow(100)) { die(); }

// توسيع قاعدة البيانات
$mysqli->query("ALTER TABLE boom_addons MODIFY custom2 LONGTEXT");

if (isset($_POST['save_mode'])) {
    $status = (int)$_POST['status'];
    $mysqli->query("UPDATE boom_addons SET custom1 = '$status' WHERE addons = 'gradient_login'");
    if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
    echo 1; 
    die();
}

// دالة الحقن الذكي مع التنظيف
function inject_gl_hook($file_path, $hook_code, $is_login = false) {
    if(file_exists($file_path)) {
        $content = file_get_contents($file_path);
        // تنظيف أي حقن قديم
        $content = preg_replace('/<\?php \/\* gradient_login_hook(.*?) \?>\n?/s', '', $content);
        
        if ($is_login) {
            if(strpos($content, '<div id="login_wrap"') !== false) {
                $content = str_replace('<div id="login_wrap"', "\n".$hook_code."\n" . '<div id="login_wrap"', $content);
            } else {
                $content .= "\n".$hook_code."\n";
            }
        } else {
            $content .= "\n".$hook_code."\n";
        }
        file_put_contents($file_path, $content);
    }
}

if (isset($_FILES['design_file'])) {
    $json_data = file_get_contents($_FILES['design_file']['tmp_name']);
    $new_arr = json_decode($json_data, true);
    
    if (is_array($new_arr)) {
        $check = $mysqli->query("SELECT custom2 FROM boom_addons WHERE addons = 'gradient_login'");
        $old_arr = json_decode($check->fetch_assoc()['custom2'], true);
        if(!is_array($old_arr)) $old_arr = [];
        if(isset($old_arr['custom_font'])){ $new_arr['custom_font'] = $old_arr['custom_font']; }
        
        $final_json = $mysqli->real_escape_string(json_encode($new_arr, JSON_UNESCAPED_UNICODE));
        $mysqli->query("UPDATE boom_addons SET custom2 = '$final_json' WHERE addons = 'gradient_login'");
        
        // 🚀 توليد كودين مختلفين للتقسيم 🚀
        $hook_main = "<?php /* gradient_login_hook_main */ \$gl_path = __DIR__; while(!file_exists(\$gl_path.'/addons/gradient_login/gradient_login.php') && strlen(\$gl_path)>10){ \$gl_path = dirname(\$gl_path); } if(file_exists(\$gl_path.'/addons/gradient_login/gradient_login.php')){ include_once(\$gl_path.'/addons/gradient_login/gradient_login.php'); } /* /gradient_login_hook_main */ ?>";
        $hook_chat = "<?php /* gradient_login_hook_chat */ \$gl_path = __DIR__; while(!file_exists(\$gl_path.'/addons/gradient_login/files/gradient_login.php') && strlen(\$gl_path)>10){ \$gl_path = dirname(\$gl_path); } if(file_exists(\$gl_path.'/addons/gradient_login/files/gradient_login.php')){ include_once(\$gl_path.'/addons/gradient_login/files/gradient_login.php'); } /* /gradient_login_hook_chat */ ?>";
        
        // أهداف الملف الرئيسي (الدخول واللوبي)
        inject_gl_hook(__DIR__ . '/../../../control/login/Default/login.php', $hook_main, true);
        inject_gl_hook(__DIR__ . '/../../../index.php', $hook_main);
        inject_gl_hook(__DIR__ . '/../../../control/lobby.php', $hook_main);
        
        // هدف ملف الدردشة
        inject_gl_hook(__DIR__ . '/../../../chat.php', $hook_chat);
        
        if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
        echo 1; 
        die();
    }
    echo 0;
    die();
}

if (isset($_FILES['font_file'])) {
    $ext = strtolower(pathinfo($_FILES['font_file']['name'], PATHINFO_EXTENSION));
    $allowed = ['ttf', 'otf', 'woff', 'woff2'];
    if (in_array($ext, $allowed)) {
        $font_name = 'font_' . time() . '.' . $ext;
        $upload_path = __DIR__ . '/../' . $font_name; 
        if (move_uploaded_file($_FILES['font_file']['tmp_name'], $upload_path)) {
            $check = $mysqli->query("SELECT custom2 FROM boom_addons WHERE addons = 'gradient_login'");
            $arr = json_decode($check->fetch_assoc()['custom2'], true);
            if (!is_array($arr)) $arr = [];
            if (isset($arr['custom_font']) && file_exists(__DIR__ . '/../' . $arr['custom_font'])) {
                @unlink(__DIR__ . '/../' . $arr['custom_font']);
            }
            $arr['custom_font'] = $font_name;
            $new_json = $mysqli->real_escape_string(json_encode($arr, JSON_UNESCAPED_UNICODE));
            $mysqli->query("UPDATE boom_addons SET custom2 = '$new_json' WHERE addons = 'gradient_login'");
            if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
            echo 1;
            die();
        }
    }
    echo 0;
    die();
}
?>
