<?php
if(!defined('BOOM')){ die(); }
if(boomAllow(10)){
    $ad = array(
        'name' => 'royal_sidebar',
        'access'=> 0, 
        'custom1'=> 'الف هلا نورت 🎉',
    );
}

$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_royal_menu` (
    `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `m_title` varchar(255) NOT NULL,
    `m_icon` varchar(255) NOT NULL,
    `m_action` varchar(255) NOT NULL,
    `m_order` int(11) NOT NULL DEFAULT '0',
    `is_system` int(1) NOT NULL DEFAULT '0',
    `m_status` int(1) NOT NULL DEFAULT '1'
)");

// تخزين مفاتيح اللغة الأصلية (بدون نصوص ثابتة)
$sys_buttons = [
    ['room_list', 'fa-house-user', 'system_room'],
    ['wall', 'fa-rss', 'system_wall'],
    ['system_news', 'fa-newspaper', 'system_news'],
    ['games', 'fa-dice', 'system_game'],
    ['apps', 'fa-tablet-screen-button', 'system_app'],
    ['tools', 'fa-toolbox', 'system_tool'],
    ['store', 'fa-store', 'system_store'],
    ['leaderboard', 'fa-medal', 'system_leader'],
    ['help', 'fa-life-ring', 'system_help']
];

$check_empty = $mysqli->query("SELECT id FROM boom_royal_menu LIMIT 1");
if($check_empty->num_rows == 0) {
    foreach ($sys_buttons as $index => $btn) {
        $ord = $index + 1;
        $title = escape($btn[0]);
        $icon = escape($btn[1]);
        $action = escape($btn[2]);
        $mysqli->query("INSERT INTO boom_royal_menu (m_title, m_icon, m_action, m_order, is_system, m_status) VALUES ('$title', '$icon', '$action', $ord, 1, 1)");
    }
}
?>
