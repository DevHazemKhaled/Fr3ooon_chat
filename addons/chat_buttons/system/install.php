<?php
if(!defined('BOOM')){ die(); }
if(boomAllow(10)){
    $ad = array(
        'name' => 'chat_buttons',
        'access'=> 0
    );
}

// بناء جدول أزرار الشات المخصصة
$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_chat_buttons` (
    `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `b_title` varchar(255) NOT NULL,
    `b_icon` varchar(255) NOT NULL,
    `b_action` varchar(255) NOT NULL,
    `b_position` int(11) NOT NULL DEFAULT '1',
    `b_status` int(1) NOT NULL DEFAULT '1'
)");
?>
