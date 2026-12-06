<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'slide_welcome';
require('../../../system/config_addons.php');

if(!canManageAddons()){
    die();
}

if(isset($_POST['slide_status'])){
    global $mysqli;
    
    $status = escape($_POST['slide_status']);
    $pos = escape($_POST['slide_pos']);
    $color = escape($_POST['slide_color']);
    $time = escape($_POST['slide_time']);
    $msg = escape($_POST['slide_msg']); // استقبال نص الرسالة الجديد
    
    // تحديث قاعدة البيانات وحفظ النص في custom5
    $mysqli->query("UPDATE boom_addons SET custom1 = '$status', custom2 = '$pos', custom3 = '$color', custom4 = '$time', custom5 = '$msg' WHERE addons = '$load_addons'");
    
    echo 1;
    die();
}
?>
