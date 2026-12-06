<?php
error_reporting(0);
if(!defined('BOOM')){
    die();
}
global $mysqli;

// 1. حذف جدول الإضافة بكل مميزاته من قاعدة البيانات
$mysqli->query("DROP TABLE IF EXISTS `boom_users_vip`");

// 2. تنظيف جدول الأعضاء الأصلي من الأعمدة الدخيلة
$check_cover = $mysqli->query("SHOW COLUMNS FROM boom_users LIKE 'user_cover_type'");
if($check_cover && $check_cover->num_rows > 0) {
    $mysqli->query("ALTER TABLE boom_users DROP COLUMN user_cover_type");
}

// 3. حذف ملفات المعالجة
$system_dir = __DIR__ . '/';
if(file_exists($system_dir . 'action_user.php')) @unlink($system_dir . 'action_user.php');
if(file_exists($system_dir . 'action_get_data.php')) @unlink($system_dir . 'action_get_data.php');

// 4. حذف جميع اللوحات المنبثقة (Popups) من مجلد system/box
$box_path = __DIR__ . '/../../../system/box/';
$files_to_delete = array(
    'name_color_edit.php', 
    'avatar_frame_edit.php', 
    'user_emo_edit.php', 
    'user_verify_edit.php',
    'admin_name_color_edit.php', 
    'admin_avatar_frame_edit.php', 
    'admin_user_emo_edit.php', 
    'admin_user_verify_edit.php',
    'profile_color_edit_v3.php',
    'list_bg_edit.php',
    'name_bg_edit.php',
    'name_font_edit.php',
    'profile_lock_edit.php',
    'admin_badge_edit.php',
    'add_likes_edit.php',
    'profile_bg_edit.php',
    'profile_layout_edit.php',
    'avatar_pos_edit.php',
    'avatar_shape_edit.php'
);

foreach($files_to_delete as $file) {
    if(file_exists($box_path . $file)) {
        @unlink($box_path . $file);
    }
}
?>
