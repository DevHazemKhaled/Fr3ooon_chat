<?php
if(!defined('BOOM')){ die(); }

$login_file = __DIR__ . '/../../../control/login/Default/login.php';

if(file_exists($login_file)) {
    $content = file_get_contents($login_file);
    $pattern = '/\n?<\?php \/\* gradient_login_hook \*\/.*?\/\* \/gradient_login_hook \*\/ \?>\n?/s';
    $new_content = preg_replace($pattern, "\n", $content);
    
    if($new_content !== null && $new_content !== $content) {
        file_put_contents($login_file, $new_content);
    }
}
?>
