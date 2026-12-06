<?php
error_reporting(0);
ini_set('display_errors', 0);

$load_addons = 'full_cover';
require('../../../system/config_addons.php');

if(!canManageAddons()){
    die();
}

if(isset($_POST['fc_status'])){
    global $mysqli;
    
    // إعدادات الغلاف
    $status = escape($_POST['fc_status']);
    $opacity = escape($_POST['fc_opacity']);
    $radius = escape($_POST['fc_radius']); 
    $rank = escape($_POST['fc_rank']); 
    
    // إعدادات الصورة الشخصية
    $avatar_pos = escape($_POST['fc_avatar_pos']);
    $avatar_shape = escape($_POST['fc_avatar_shape']);
    $avatar_rank = escape($_POST['fc_avatar_rank']); 
    
    // 📏 الأحجام
    $size_profile = (int)$_POST['fc_size_profile'];
    $size_chat = (int)$_POST['fc_size_chat'];
    $size_list = (int)$_POST['fc_size_list'];
    
    // استقبال طول البروفايل الجديد
    $profile_height = (int)$_POST['fc_profile_height'];
    
    // قيم افتراضية للحماية
    if($size_profile <= 0) $size_profile = 120;
    if($size_chat <= 0) $size_chat = 40;
    if($size_list <= 0) $size_list = 40;
    if($profile_height <= 0) $profile_height = 400; // قيمة افتراضية للطول
    
    // إضافة الطول الجديد ($profile_height) إلى المصفوفة
    $custom5 = $avatar_pos . ',' . $avatar_shape . ',' . $avatar_rank . ',' . $size_profile . ',' . $size_chat . ',' . $size_list . ',' . $profile_height;
    
    $mysqli->query("UPDATE boom_addons SET custom1 = '$status', custom2 = '$opacity', custom3 = '$radius', custom4 = '$rank', custom5 = '$custom5' WHERE addons = '$load_addons'");
    
    echo 1;
    die();
}
?>
