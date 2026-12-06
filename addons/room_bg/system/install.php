<?php
if(!defined('BOOM')){ die(); }

$ad = array(
    'name' => 'room_bg',
    'access' => 100, 
    'custom1' => '1' // 1 مفعل ، 0 معطل
);

$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_room_backgrounds` (
    `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `room_id` int(11) NOT NULL,
    `bg_url` varchar(255) NOT NULL,
    UNIQUE KEY `room_id` (`room_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
?>
