<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'welcomebot';
require('../../../system/config_addons.php');

if(!canManageAddons()){
    die();
}

if(isset($_POST['wb_status'])){
    $status = $mysqli->real_escape_string($_POST['wb_status']);
    $botid = $mysqli->real_escape_string($_POST['wb_botid']);
    $target = $mysqli->real_escape_string($_POST['wb_target']);
    $msg_guest = $mysqli->real_escape_string($_POST['wb_msg_guest']);
    $msg_member = $mysqli->real_escape_string($_POST['wb_msg_member']);
    $reg = $mysqli->real_escape_string($_POST['wb_reg']);
    $color = $mysqli->real_escape_string($_POST['wb_color']);
    $size = $mysqli->real_escape_string($_POST['wb_size']);
    $font = $mysqli->real_escape_string($_POST['wb_font']);
    
    // الحفظ في قاعدة البيانات
    $mysqli->query("UPDATE boom_addons SET 
        custom1 = '$status', 
        custom2 = '$botid', 
        custom3 = '$msg_guest', 
        custom4 = '$target', 
        custom5 = '$reg',
        custom6 = '$msg_member',
        custom7 = '$color',
        custom8 = '$size',
        custom9 = '$font' 
        WHERE addons = '$load_addons'");
    
    echo 1;
    die();
}
?>
