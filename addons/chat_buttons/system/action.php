<?php
ob_start();
require('../../../system/config_session.php');
if (!boomAllow(10)) { die(); }

// إضافة زر جديد
if (isset($_POST['add_btn'])) {
    $title = escape($_POST['title']);
    $icon = escape($_POST['icon']);
    $action = escape($_POST['action']);
    $pos = (int)$_POST['pos'];
    
    $mysqli->query("INSERT INTO boom_chat_buttons (b_title, b_icon, b_action, b_position) VALUES ('$title', '$icon', '$action', '$pos')");
    ob_clean(); echo 1; die();
}

// حذف الزر
if (isset($_POST['del_btn'])) {
    $id = escape($_POST['del_btn'], true);
    $mysqli->query("DELETE FROM boom_chat_buttons WHERE id = '$id'");
    ob_clean(); echo 1; die();
}
?>
