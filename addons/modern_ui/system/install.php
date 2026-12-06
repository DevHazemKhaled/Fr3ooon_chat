<?php
if(!defined('BOOM')){ die(); }

$ad = array(
    'name' => 'modern_ui',
    'access' => 100, 
    'custom1' => '1' 
);

$mysqli->query("DROP TABLE IF EXISTS `boom_modern_ui_btns`;");

$mysqli->query("CREATE TABLE `boom_modern_ui_btns` (
    `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `b_key` varchar(50) NOT NULL,
    `b_group` varchar(10) NOT NULL,
    `b_order` int(11) NOT NULL DEFAULT '0',
    `b_title` varchar(100) NOT NULL,
    `b_icon` varchar(100) NOT NULL,
    `b_action` text NOT NULL,
    `b_title_reg` varchar(100) NOT NULL,
    `b_icon_reg` varchar(100) NOT NULL,
    `b_action_reg` text NOT NULL,
    `b_status` int(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

// ترتيب من اليمين (1) إلى اليسار (8)
$defaults = array(
    // الهيدر
    array('top_8', 'top', 1, 'إشعار', 'fa-bell', 'getNotification();', 'إشعار', 'fa-bell', 'getNotification();'),
    array('top_7', 'top', 2, 'رسالة', 'fa-envelope', 'getPrivate();', 'رسالة', 'fa-envelope', 'getPrivate();'),
    array('top_6', 'top', 3, 'اشترك', 'fa-star', 'openChatSubscribeBox();', 'اشترك', 'fa-star', 'openChatSubscribeBox();'),
    array('top_5', 'top', 4, 'الأثرياء', 'fa-crown', 'getLeaderboard(\'leader_gold\');', 'الأثرياء', 'fa-crown', 'getLeaderboard(\'leader_gold\');'),
    array('top_4', 'top', 5, 'بث', 'fa-tv', 'openLiveTv();', 'بث', 'fa-tv', 'openLiveTv();'),
    array('top_3', 'top', 6, 'جماعي', 'fa-phone-volume', 'getCallList();', 'جماعي', 'fa-phone-volume', 'getCallList();'),
    array('top_2', 'top', 7, 'تحديث', 'fa-refresh', 'location.reload();', 'تحديث', 'fa-refresh', 'location.reload();'),
    array('top_1', 'top', 8, 'القائمة', 'fa-bars', 'toggleLeftMenu();', 'القائمة', 'fa-bars', 'toggleLeftMenu();'),
    
    // الفوتر
    array('bot_8', 'bot', 1, 'بحث', 'fa-search', 'getSearchUser();', 'بحث', 'fa-search', 'getSearchUser();'),
    array('bot_7', 'bot', 2, 'المتصلين', 'fa-users', 'userReload(1);', 'المتصلين', 'fa-users', 'userReload(1);'),
    array('bot_6', 'bot', 3, 'الأصدقاء', 'fa-user-plus', 'myFriends(1);', 'الأصدقاء', 'fa-user-plus', 'myFriends(1);'),
    array('bot_5', 'bot', 4, 'الغرف', 'fa-home', 'getRoomList(2);', 'الغرف', 'fa-home', 'getRoomList(2);'),
    array('bot_4', 'bot', 5, 'تسجيل', 'fa-microphone', 'openChatGuestRegister();', 'حائط', 'fa-rss', 'getWall();'),
    array('bot_3', 'bot', 6, 'الاصوات', 'fa-volume-up', 'getSoundSetting(1);', 'الاصوات', 'fa-volume-up', 'getSoundSetting(1);'),
    array('bot_2', 'bot', 7, 'الضبط', 'fa-cog', 'getPreference(1);', 'الضبط', 'fa-cog', 'getPreference(1);'),
    array('bot_1', 'bot', 8, 'راديو', 'fa-play-circle', 'if($(\'.show_menu[data-menu=player_menu]\').length){$(\'.show_menu[data-menu=player_menu]\').click(); }', 'راديو', 'fa-play-circle', 'if($(\'.show_menu[data-menu=player_menu]\').length){$(\'.show_menu[data-menu=player_menu]\').click(); }')
);

foreach ($defaults as $btn) {$k = $mysqli->real_escape_string($btn[0]); $g =$mysqli->real_escape_string($btn[1]);$o = (int)$btn[2];$t = $mysqli->real_escape_string($btn[3]); $i =$mysqli->real_escape_string($btn[4]);$a = $mysqli->real_escape_string($btn[5]);
    $tr =$mysqli->real_escape_string($btn[6]);$ir = $mysqli->real_escape_string($btn[7]); $ar =$mysqli->real_escape_string($btn[8]);$mysqli->query("INSERT INTO `boom_modern_ui_btns` (`b_key`, `b_group`, `b_order`, `b_title`, `b_icon`, `b_action`, `b_title_reg`, `b_icon_reg`, `b_action_reg`, `b_status`) 
    VALUES ('$k', '$g', '$o', '$t', '$i', '$a', '$tr', '$ir', '$ar', 1)");
}
?>
