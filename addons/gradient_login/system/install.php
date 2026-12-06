<?php
if(!defined('BOOM')){ die(); }

$ad = array(
    'name' => 'gradient_login',
    'access' => 100, 
    'custom1' => '1'
);

$login_file = __DIR__ . '/../../../control/login/Default/login.php';

if(file_exists($login_file)) {
    $content = file_get_contents($login_file);
    
    // استخدام __DIR__ في كود الاستدعاء ليعمل بقوة
    $hook = "\n<?php /* gradient_login_hook */ if(file_exists(__DIR__ . '/../../../addons/gradient_login/gradient_login.php')){ include(__DIR__ . '/../../../addons/gradient_login/gradient_login.php'); } /* /gradient_login_hook */ ?>\n";
    
    if(strpos($content, 'gradient_login_hook') === false) {
        if(strpos($content, '<div id="login_wrap"') !== false) {
            $content = str_replace('<div id="login_wrap"', $hook . '<div id="login_wrap"', $content);
            file_put_contents($login_file, $content);
        }
    }
}
?>
