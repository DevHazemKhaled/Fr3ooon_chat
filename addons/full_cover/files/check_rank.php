<?php
// استدعاء جلسة السكربت الرئيسية لضمان قراءة قاعدة البيانات بصلاحيات كاملة
require('../../../system/config_session.php');

if(isset($_POST['user_name'])){
    global $mysqli;
    $uname = escape($_POST['user_name']);
    
    // جلب إعدادات الإضافة
    $fc_set = addonsDetails('full_cover');
    $allowed_rank = isset($fc_set['custom4']) ? (int)$fc_set['custom4'] : 1;
    
    // فحص رتبة العضو في قاعدة البيانات
    $check = $mysqli->query("SELECT user_rank FROM boom_users WHERE user_name = '$uname' LIMIT 1");
    
    if($check->num_rows > 0){
        $user = $check->fetch_assoc();
        // إذا كانت رتبته تسمح له بالغلاف
        if((int)$user['user_rank'] >= $allowed_rank){
            echo 1;
            die();
        }
    }
    
    // غير مسموح
    echo 0;
    die();
}
?>
