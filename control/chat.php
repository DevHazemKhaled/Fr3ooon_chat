<?php
if(!defined('BOOM')){
	die();
}
$room = roomDetails($data['user_roomid']);
if(usePlayer()){
	$player = playerDetails($room['room_player_id']);
}
setUserRoom();

/* =====================================
   🔥 كود قراءة الألوان المباشر 🔥
   ===================================== */
global $mysqli;
$my_room_id = $data['user_roomid'];
$get_colors = $mysqli->query("SELECT cust_back_chat, cust_bfoot, cust_chat_head FROM `boom_rooms` WHERE `id` = '$my_room_id'");

$cust_bg = '';
$cust_foot = '';
$cust_head = '';

if($get_colors && $get_colors->num_rows > 0){
    $c = $get_colors->fetch_assoc();
    $cust_bg   = $c['cust_back_chat'];
    $cust_foot = $c['cust_bfoot'];
    $cust_head = $c['cust_chat_head'];
}

/* =====================================
   🎨 ألوان التصميم (أسود × ذهبي للحواف فقط) 🎨
   ===================================== */
$GOLD        = '#d4af37';  // الذهبي الأساسي
$GOLD_LIGHT  = '#f5d76e';  // ذهبي فاتح
$GOLD_DARK   = '#a67c00';  // ذهبي غامق
$BLACK       = '#0a0a0a';  // أسود عميق
$BLACK_2     = '#141414';  // أسود ثانوي
$BLACK_3     = '#1e1e1e';  // أسود ثالث

// 🌐 رابط الأيقونات الأساسي
$ICON_URL = 'https://el-fara3na.cc.cd/custom_icons';
?>

<!-- ============================================================
     🎨 ستايل الحواف الذهبية (Header / Footer / Borders فقط)
     ============================================================ -->
<style>
:root {
    --gold: <?php echo $GOLD; ?>;
    --gold-light: <?php echo $GOLD_LIGHT; ?>;
    --gold-dark: <?php echo $GOLD_DARK; ?>;
    --black: <?php echo $BLACK; ?>;
    --black-2: <?php echo $BLACK_2; ?>;
    --black-3: <?php echo $BLACK_3; ?>;
}

/* ====== الهيدر (أسود × ذهبي) ====== */
#chat_head,
.chat_head {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 12px rgba(212, 175, 55, 0.35) !important;
}

#chat_head .head_option:hover,
#chat_head .head_burger:hover {
    background: rgba(212, 175, 55, 0.2) !important;
    border-radius: 6px !important;
}

#chat_head img {
    filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;
}

/* ====== الفوتر (أسود × ذهبي) ====== */
#wrap_footer,
#my_menu,
.bfoot {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-top: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 -2px 12px rgba(212, 175, 55, 0.35) !important;
}

.footer_item {
    transition: all 0.25s ease !important;
}

.footer_item:hover {
    background: rgba(212, 175, 55, 0.2) !important;
    border-radius: 8px !important;
}

.footer_item img {
    filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;
}

/* ====== رأس القوائم المنسدلة (float_top) - أسود × ذهبي ====== */
.ftop_elem,
.float_top {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    color: <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;
}

.ftop_opt_btn,
.ftop_action,
.ftop_opt_text {
    color: <?php echo $GOLD; ?> !important;
}

.ftop_opt_btn:hover,
.ftop_action:hover {
    color: <?php echo $GOLD_LIGHT; ?> !important;
    background: rgba(212, 175, 55, 0.2) !important;
    border-radius: 6px !important;
}

/* رأس القوائم الرئيسية (chat_main_menu / chat_left_menu) */
.float_ctop,
#mmenu_top,
#mmenul_top {
    background: linear-gradient(135deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(135deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 10px rgba(212, 175, 55, 0.35) !important;
}

/* ====== البوردرات والشادو الذهبية للعناصر المختلفة ====== */
#chat_left {
    border-left: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 0 12px rgba(212, 175, 55, 0.3) !important;
}

#chat_right {
    border-left: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 0 12px rgba(212, 175, 55, 0.3) !important;
}

/* ============================================================
   🔥 شريط الأيقونات في البانل الأيمن (أسود × ذهبي) 🔥
   ============================================================ */
#right_panel_bar,
#right_panel_bar.panel_bar,
#chat_right .panel_bar {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 8px rgba(212, 175, 55, 0.35) !important;
}

#right_panel_bar .panel_option,
#right_panel_bar .panel_bar_item {
    color: <?php echo $GOLD; ?> !important;
    transition: all 0.25s ease !important;
}

#right_panel_bar .panel_option:hover,
#right_panel_bar .panel_bar_item:hover {
    background: rgba(212, 175, 55, 0.2) !important;
    border-radius: 6px !important;
}

#right_panel_bar .panel_option img,
#right_panel_bar .panel_bar_item img {
    filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;
}

/* شريط البانل الأيسر */
#left_panel_bar,
#left_panel_bar.panel_bar,
#chat_left .panel_bar {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 8px rgba(212, 175, 55, 0.35) !important;
    color: <?php echo $GOLD; ?> !important;
}

#chat_left .panel_bar .left_bar_item {
    color: <?php echo $GOLD; ?> !important;
}

#chat_left .panel_bar .left_bar_item:hover {
    background: rgba(212, 175, 55, 0.2) !important;
    border-radius: 6px !important;
}

/* ============================================================
   🔥 رأس البانل الداخلي (الذي يظهر عند الضغط على عنصر من القائمة)
   مثل: room_list, user_list, staff_list, news ... إلخ
   ============================================================ */
#left_content .sub_head,
#left_content .panel_head,
#left_content .cpanel_head,
#chat_left_data .sub_head,
#chat_left_data .panel_head,
#chat_left_data .cpanel_head,
#chat_right_data .sub_head,
#chat_right_data .panel_head,
#chat_right_data .cpanel_head {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    color: <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;
}

/* أي عنصر داخل البانل الداخلي يحمل كلاس "panel_head" أو "sub_head" أو "head" */
.bleftpan .panel_head,
.bleftpan .sub_head,
.bleftpan .chat_head_sub,
.cright .panel_head,
.cright .sub_head,
.cright .chat_head_sub {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
    color: <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;
}

/* رؤوس العناصر الفرعية داخل البانلز */
.left_head,
.right_head,
.panel_title,
.sub_title,
.cpanel_title {
    background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    background-image: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important;
    border-bottom: 1px solid <?php echo $GOLD; ?> !important;
    color: <?php echo $GOLD; ?> !important;
    box-shadow: 0 2px 6px rgba(212, 175, 55, 0.25) !important;
}

/* رأس البانل الأيسر */
#leftpanel_head {
    background: transparent !important;
    color: <?php echo $GOLD; ?> !important;
}

/* ============================================================
   شادو وبوردرات ذهبية أخرى
   ============================================================ */
#chat_toping,
.chat_topping {
    border-bottom: 1px solid rgba(212, 175, 55, 0.5) !important;
}

#top_chat_container,
.input_wrap {
    border-top: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 -2px 10px rgba(212, 175, 55, 0.25) !important;
}

.back_ptop,
#private_top {
    border-bottom: 2px solid <?php echo $GOLD; ?> !important;
}

#private_box {
    border: 2px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 0 15px rgba(212, 175, 55, 0.4) !important;
}

#main_emoticon,
#private_emoticon,
.back_box {
    border: 1px solid <?php echo $GOLD_DARK; ?> !important;
    box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;
}

.emo_head,
.main_emo_head,
.private_emo_head {
    border-bottom: 1px solid <?php echo $GOLD_DARK; ?> !important;
}

#quote_controller,
#pquote_controller,
.back_quote {
    border-right: 3px solid <?php echo $GOLD; ?> !important;
    box-shadow: 0 0 8px rgba(212, 175, 55, 0.3) !important;
}

.sysmenu,
.float_menu,
.back_menu {
    border: 1px solid <?php echo $GOLD_DARK; ?> !important;
    box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;
}

/* الأزرار الذهبية */
.send_btn {
    background: linear-gradient(135deg, <?php echo $GOLD; ?> 0%, <?php echo $GOLD_DARK; ?> 100%) !important;
    background-image: linear-gradient(135deg, <?php echo $GOLD; ?> 0%, <?php echo $GOLD_DARK; ?> 100%) !important;
    color: <?php echo $BLACK; ?> !important;
    border: none !important;
    border-radius: 50% !important;
    box-shadow: 0 2px 10px rgba(212, 175, 55, 0.6) !important;
    transition: all 0.25s ease !important;
}

.send_btn:hover {
    background: linear-gradient(135deg, <?php echo $GOLD_LIGHT; ?> 0%, <?php echo $GOLD; ?> 100%) !important;
    background-image: linear-gradient(135deg, <?php echo $GOLD_LIGHT; ?> 0%, <?php echo $GOLD; ?> 100%) !important;
    box-shadow: 0 4px 16px rgba(212, 175, 55, 0.9) !important;
    transform: scale(1.08) !important;
}

/* الإشعارات - ذهبية */
.bnotify,
.head_notify,
.foot_notify,
.side_notify {
    background: <?php echo $GOLD; ?> !important;
    color: <?php echo $BLACK; ?> !important;
    font-weight: bold !important;
    border: 1px solid <?php echo $GOLD_DARK; ?> !important;
    box-shadow: 0 0 6px rgba(212, 175, 55, 0.6) !important;
}

#main_mob_menu .avatar_menu,
.avmmenu .glob_av {
    border: 2px solid <?php echo $GOLD; ?> !important;
    border-radius: 50% !important;
    box-shadow: 0 0 8px rgba(212, 175, 55, 0.7) !important;
}

#dpriv {
    border: 2px solid <?php echo $GOLD; ?> !important;
    border-radius: 50% !important;
    box-shadow: 0 0 8px rgba(212, 175, 55, 0.7) !important;
}

#back_to_bottom {
    background: <?php echo $GOLD; ?> !important;
    color: <?php echo $BLACK; ?> !important;
    border-radius: 50% !important;
    box-shadow: 0 2px 10px rgba(212, 175, 55, 0.7) !important;
}

/* الأيقونات داخل القوائم - ذهبية */
.menui,
.fmenu_icon i,
.fmenu_arrow i,
.left_menu_icon i {
    color: <?php echo $GOLD; ?> !important;
    filter: drop-shadow(0 0 2px rgba(212, 175, 55, 0.5)) !important;
}

.fmenu_icon img,
.panel_option img,
.left_menu_icon img,
.footer_item img {
    filter: drop-shadow(0 0 3px rgba(212, 175, 55, 0.6)) !important;
}

/* عناصر القوائم */
.fmenu_item,
.mmenu_item,
.lmenu_item {
    border-bottom: 1px solid rgba(212, 175, 55, 0.25) !important;
    transition: all 0.25s ease !important;
}

.fmenu_item:hover,
.mmenu_item:hover,
.lmenu_item:hover {
    background: rgba(212, 175, 55, 0.12) !important;
    border-right: 3px solid <?php echo $GOLD; ?> !important;
}

.panel_option,
.panel_bar_item {
    transition: all 0.25s ease !important;
}

.panel_option:hover,
.panel_bar_item:hover {
    background: rgba(212, 175, 55, 0.15) !important;
    color: <?php echo $GOLD; ?> !important;
}

.head_option i,
.head_burger i {
    color: <?php echo $GOLD; ?> !important;
}

/* السكرول */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
}

::-webkit-scrollbar-thumb {
    background: <?php echo $GOLD_DARK; ?>;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: <?php echo $GOLD; ?>;
}

/* حقول الإدخال */
#main_input_box input,
#content,
#message_content,
#private_input_box input {
    border: 1px solid <?php echo $GOLD_DARK; ?> !important;
    border-radius: 8px !important;
    transition: all 0.25s ease !important;
}

#main_input_box input:focus,
#content:focus,
#message_content:focus,
#private_input_box input:focus {
    border-color: <?php echo $GOLD; ?> !important;
    box-shadow: 0 0 8px rgba(212, 175, 55, 0.5) !important;
    outline: none !important;
}

.menuranktxt,
.theme_color {
    color: <?php echo $GOLD; ?> !important;
}

.quotequote {
    color: <?php echo $GOLD; ?> !important;
}
</style>

<?php
/* =====================================
   تطبيق ألوان الغرفة المخصصة إن وجدت
   ===================================== */
if(!empty($cust_head) || !empty($cust_bg) || !empty($cust_foot)){
    echo "<style>\n";
    if(!empty($cust_head)) {
        echo "body #chat_head, body .chat_head { background: {$cust_head} !important; background-image: none !important; border-bottom: 2px solid {$GOLD} !important; }\n";
    }
    if(!empty($cust_bg)) {
        echo "body #global_chat, body #show_chat, body #wrap_chat, body #top_chat_container, body .back_chat, body .back_input { background-color: {$cust_bg} !important; background-image: none !important; }\n";
    }
    if(!empty($cust_foot)) {
        echo "body #wrap_footer, body #my_menu, body .bfoot { background-color: {$cust_foot} !important; background-image: none !important; border-top: 2px solid {$GOLD} !important; }\n";
    }
    echo "</style>\n";
}
?>



<div id="chat_head" class="bhead chat_head" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 2px 12px rgba(212, 175, 55, 0.35) !important;">
	<?php if(leftMode(2)){ ?>
	<div id="head_burger" class="head_option head_burger show_menu menutrig" data-menu="chat_left_menu">
		<div class="btable notif_zone">
			<div class="bcell_mid">
                <img src="<?php echo $ICON_URL; ?>/menu.png" class="fa fa-bars i_btm" width="25" height="25" alt="menu" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
			</div>
		</div>
		<div id="left_notify" class="head_notify bnotify"></div>
	</div>
	<?php } ?>
	<?php if(leftMode(1)){ ?>
	<div id="head_burger" class="head_option head_burger" onclick="toggleLeftMenu();">
		<div class="btable notif_zone">
			<div class="bcell_mid">
                <img src="<?php echo $ICON_URL; ?>/menu.png" class="fa fa-bars i_btm" width="25" height="25" alt="menu" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
			</div>
		</div>
		<div id="left_notify" class="head_notify bnotify"></div>
	</div>
	<?php } ?>
	<?php if(!embedMode()){?>
	<div class="chat_head_logo hide_mobile">
		<img id="main_logo" alt="logo" src="https://chat-test-1.gt.tc/default_images/logo.png" style="filter: drop-shadow(0 0 6px <?php echo $GOLD; ?>) !important;"/>
	</div>
	<?php } ?>
	<div id="empty_top_mob" class="bcell_mid hpad10">
	</div>
	<div class="privelem head_option <?php echo privCheck(); ?> boom_load_request" data-boom="float/private_notify" data-check-menu="private_menu">
		<div class="btable notif_zone">
			<div class="bcell_mid">
                <img src="<?php echo $ICON_URL; ?>/msg.png" class="fa fa-envelope i_btm" width="25" height="25" alt="msg" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
			</div>
		</div>
		<div id="notify_private" class="head_notify bnotify"></div>
	</div>
	<?php if(boomAllow(1)){ ?>
	<div class="head_option boom_load_request" data-boom="float/friend_request" data-check-menu="friends_menu">
		<div class="btable notif_zone">
			<div class="bcell_mid">
                <img src="<?php echo $ICON_URL; ?>/add_frind.png" class="fa fa-user-plus" width="25" height="25" alt="add friend" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
			</div>
		</div>
		<div id="notify_friends" class="head_notify bnotify"></div>
	</div>
	<?php } ?>
	<div class="head_option boom_load_request" data-boom="float/notification" data-check-menu="notification_menu">
		<div class="btable notif_zone">
			<div class="bcell_mid">
                <img src="<?php echo $ICON_URL; ?>/notify.png" class="fa fa-bell" width="25" height="25" alt="notify" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
			</div>
		</div>
		<div id="notify_notify" class="head_notify bnotify"></div>
	</div>
	<?php if(canManageReport()){ ?>
	<div class="head_option boom_load_request" data-boom="float/report_notify" data-check-menu="report_menu">
		<div class="btable notif_zone">
			<div class="bcell_mid">
                <img src="<?php echo $ICON_URL; ?>/report.png" width="25" height="25" alt="report" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
			</div>
		</div>
		<div id="report_notify" class="head_notify bnotify"></div>
	</div>
	<?php } ?>
	<div data-menu="chat_main_menu" id="main_mob_menu" class="show_menu menutrig">
		<img class="avatar_menu glob_av" src="<?php echo myAvatar($data['user_tumb']); ?>" style="border: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 0 8px rgba(212, 175, 55, 0.7) !important; border-radius: 50% !important;"/>
		<img id="status_icon" class="top_status status_icon" src="default_images/status/<?php echo statusIcon($data['user_status']); ?>"/>
	</div>
</div>

<div id="global_chat" class="backglob chatheight">
	
	<?php if(leftMode(1)){ ?>
	<div id="left_menu" class="pheight bleftpan fhide">
		<div id="left_menu_content" class="bsidebar">
			<div title="<?php echo $lang['room_list']; ?>" class="bhover left_menu_item boom_request" data-boom="panel/room_list">
				<div class="left_menu_icon">
                    <img src="<?php echo $ICON_URL; ?>/home.png" class="fa fa-house-user leftmenui" width="25" height="25" alt="home" style="filter: drop-shadow(0 0 4px <?php echo $GOLD; ?>) !important;">
				</div>
			</div>
			<?php if(useWall() && boomAllow(1)){ ?>
			<div title="<?php echo $lang['wall']; ?>" class="bhover left_menu_item boom_request" data-boom="panel/friend_wall">
				<div class="left_menu_icon">
					<i class="fa fa-rss leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
					<div id="wall_notify" class="head_notify side_notify bnotify"></div>
				</div>
			</div>
			<?php  } ?>
			<div title="<?php echo $lang['system_news']; ?>" class="bhover left_menu_item boom_request" data-boom="panel/news">
				<div class="left_menu_icon">
					<i class="fa fa-newspaper leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
					<div id="news_notify" class="head_notify side_notify bnotify"></div>
				</div>
			</div>
			<div id="game_menu_btn" title="<?php echo $lang['games']; ?>" class="bhover left_menu_item menutrig show_menu fhide" data-menu="game_menu">
				<div class="left_menu_icon">
					<i class="fa fa-dice leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="app_menu_btn" title="<?php echo $lang['apps']; ?>" class="bhover left_menu_item menutrig show_menu fhide" data-menu="app_menu">
				<div class="left_menu_icon">
					<i class="fa fa-tablet-screen-button leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="tool_menu_btn" title="<?php echo $lang['tools']; ?>" class="bhover left_menu_item menutrig show_menu fhide" data-menu="tool_menu">
				<div class="left_menu_icon">
					<i class="fa fa-toolbox leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="store_menu_btn" title="<?php echo $lang['store']; ?>" class="bhover left_menu_item menutrig show_menu fhide" data-menu="store_menu">
				<div class="left_menu_icon">
					<i class="fa fa-store leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="leaderboard_menu_btn" title="<?php echo $lang['leaderboard']; ?>" class="bhover left_menu_item menutrig show_menu fhide" data-menu="leaderboard_menu">
				<div class="left_menu_icon">
					<i class="fa fa-medal leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="help_menu_btn" title="<?php echo $lang['help']; ?>" class="bhover left_menu_item menutrig show_menu fhide" data-menu="help_menu">
				<div class="left_menu_icon">
					<i class="fa fa-life-ring leftmenui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
		</div>
	</div>
	<?php } ?>

	<div id="chat_left" class="left_hide back_panel rborder lborder bshadow pheight" style="border-left: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 0 12px rgba(212, 175, 55, 0.3) !important;">
		<div id="left_content">
			<div id="left_panel_bar" class="btable no_rtl bborder panel_bar" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.35) !important;">
				<div id="leftpanel_head" class="left_head_empty bcell_mid" style="color: <?php echo $GOLD; ?> !important;">
				</div>
				<div class="left_bar_item" onclick="resetLeftPanel();" style="color: <?php echo $GOLD; ?> !important;">
					<i class="fa fa-times"></i>
				</div>
			</div>
			<div id="chat_left_data" class="clheight">
			</div>
		</div>
	</div>
	
	<div id="chat_center" class="chatheight" style="position:relative;">
		<div  id="container_chat">
			<div id="wrap_chat" style="background-image: url('background.png'); background-size: cover; background-repeat: no-repeat; background-position: center;">
				<div id="chat_toping" class="chat_topping" style="border-bottom: 1px solid rgba(212, 175, 55, 0.5) !important;">
					<?php echo boomTemplate('../control/element/top'); ?>
				</div>
				<div id="warp_show_chat">
					<div id="container_show_chat">
						<div id="inside_wrap_chat">
							<ul class="back_chat" id="show_chat" value="1">
								<ul id="chat_logs_container">
								</ul>
							</ul>
						</div>
						<div value="0" id="main_emoticon" class="back_box bshadow" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;">
							<div class="emo_head bborder main_emo_head" style="border-bottom: 1px solid <?php echo $GOLD_DARK; ?> !important;">
								<?php if(canEmo()){ ?>
									<div data="base_emo" class="bselected emo_menu emo_menu_item"><img class="emo_select" src="emoticon_icon/base_emo.png"/></div>
									<?php echo emoItem(1); ?>
								<?php } ?>
								<div class="empty_emo">
								</div>
								<div class="emo_menu" onclick="hideEmoticon();" style="color: <?php echo $GOLD; ?> !important;">
									<i class="fa fa-times"></i>
								</div>
							</div>
							<div id="main_emo" class="emo_content">
								<?php listSmilies(1); ?>
							</div>
						</div>
						<div id="main_input_extra" class="bshadow back_box" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;">
						</div>
						<div id="quote_controller" class="qwraper back_quote bshadow" style="border-right: 3px solid <?php echo $GOLD; ?> !important; box-shadow: 0 0 8px rgba(212, 175, 55, 0.3) !important;">
							<div id="quote_control" class="qcontrol" data="0">
								<div class="qavatarwrap">
									<img id="quote_avatar" class="qavatar" src=""/>
								</div>
								<div class="qusername_wrap">
									<p class="text_xsmall bold quotequote theme_color" style="color: <?php echo $GOLD; ?> !important;"><?php echo $lang['quote']; ?></p>
									<p id="quoted_user" class="qusername"></p>
								</div>
								<div class="qcancel" onclick="resetQuote();" style="color: <?php echo $GOLD; ?> !important;">
									<i class="fa fa-times"></i>
								</div>
							</div>
						</div>
						<div id="back_to_bottom" class="lite_olay pad10" style="background: <?php echo $GOLD; ?> !important; color: <?php echo $BLACK; ?> !important; border-radius: 50% !important; box-shadow: 0 2px 10px rgba(212,175,55,0.7) !important;">
							<i class="fa fa-angle-down"></i>
						</div>
					</div>
				</div>
				
				<div id="top_chat_container" class="back_input input_wrap" style="border-top: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 -2px 10px rgba(212, 175, 55, 0.25) !important;">
					<div id="container_input" class="no_rtl hidden">
						<form id="main_input" name="chat_data" action="" method="post">
							<div class="input_table">
								<div id="ok_sub_item" class="input_item main_item base_main sub_hidden" onclick="getChatSub();" style="color: <?php echo $GOLD; ?> !important;">
									<i class="fa fa-plus input_icon bblock"></i>
								</div>
								<?php if(canUploadChat()){ ?>
								<div id="upchat" class="input_item main_item base_main bclick" id="cfile_trigger" style="color: <?php echo $GOLD; ?> !important;">
									<p id="chat_file_icon" class="bblock"><i class="fa-solid fa-paperclip"></i></p>
									<input id="chat_file" class="up_input boom_file_request" type="file" name="acu_chat_upload" data-boom="action/file_chat" data-trigger="chat_file_icon" data-max="fileMax">
								</div>
								<?php } ?>
								<div value="0" class="input_item main_item base_main keep_main" onclick="showEmoticon();" id="emo_item" style="color: <?php echo $GOLD; ?> !important;">
									<i class="fa-regular fa-face-smile bblock"></i>
								</div>
								<div id="main_input_box" class="td_input">
									<input data-paste="<?php echo mainPaste(); ?>" type="text" spellcheck="false" name="content" placeholder="<?php echo $lang['type_something']; ?>" maxlength="<?php echo $setting['max_main']; ?>" id="content" autocomplete="off" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; border-radius: 8px !important;"/>
								</div>
								<div id="inputt_right" class="main_item keep_main">
									<button type="submit"  class="send_btn" id="submit_button" style="background: linear-gradient(135deg, <?php echo $GOLD; ?> 0%, <?php echo $GOLD_DARK; ?> 100%) !important; color: <?php echo $BLACK; ?> !important; border-radius: 50% !important; box-shadow: 0 2px 10px rgba(212,175,55,0.6) !important;"><i class="fa fa-paper-plane"></i></button>
								</div>
							</div>
						</form>
					</div>
					<div id="main_disabled" class="hidden">
						<div id="disabled_content" class="btable">
							<div class="bcell_mid bellips centered_element hpad10" style="color: <?php echo $GOLD; ?> !important;">
								<?php echo $lang['main_disabled']; ?>
							</div>
						</div>
					</div>
					<div id="main_load">
						<div id="main_load_content">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="private_center" class="privelem privhide pvheight ppanel">
		<div id="private_box" class="privelem back_priv prifoff <?php echo privCheck(); ?>" style="border: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 0 15px rgba(212, 175, 55, 0.4) !important;">
			<div class="top_panel btable back_ptop bborder" id="private_top" style="border-bottom: 2px solid <?php echo $GOLD; ?> !important;">
				<div id="private_av_wrap" class="bcell_mid">
					<img data="" id="private_av" class="get_info" src="" style="border: 2px solid <?php echo $GOLD; ?> !important; border-radius: 50% !important;">
				</div>
				<div onclick="" id="private_name" class="bcell_mid bellips">
					<p class="bellips" style="font-weight: bold !important;"></p>
				</div>
				<div id="priv_minimize" onclick="togglePrivate(1);" class="private_opt" style="color: <?php echo $GOLD; ?> !important;">
					<i class="fa fa-minus"></i>
				</div>
				<div id="private_call" data="" class="opencall private_opt" style="color: <?php echo $GOLD; ?> !important;">
					<i class="fa fa-phone"></i>
				</div>
				<div id="private_min" data-menu="private_opt" class="show_menu menutrig private_opt" style="color: <?php echo $GOLD; ?> !important;">
					<i class="fa fa-cog"></i>
				</div>
				<div id="private_close" class="private_opt" style="color: <?php echo $GOLD; ?> !important;">
					<i class="fa fa-times"></i>
				</div>
			</div>
			<div id="private_wrap_content" class="pcontent">
				<div id="private_content" class="back_priv pcontent" value="1">
					<div id="inside_wrap_private">
						<ul id="show_private_wrap">
							<ul id="show_private" class="vpad15">
							</ul>
						</ul>
					</div>
				</div>
				<div id="priv_input_extra" class="back_box bshadow" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;">
				</div>
				<div id="pquote_controller" class="qwraper back_quote bshadow" style="border-right: 3px solid <?php echo $GOLD; ?> !important; box-shadow: 0 0 8px rgba(212, 175, 55, 0.3) !important;">
					<div id="pquote_control" class="qcontrol" data="0">
						<div class="qavatarwrap">
							<img id="pquote_avatar" class="qavatar" src=""/>
						</div>
						<div class="qusername_wrap">
							<p class="text_xsmall bold theme_color quotequote" style="color: <?php echo $GOLD; ?> !important;"><?php echo $lang['quote']; ?></p>
							<p id="pquoted_user" class="qusername"></p>
						</div>
						<div class="qcancel" onclick="resetPrivateQuote();" style="color: <?php echo $GOLD; ?> !important;">
							<i class="fa fa-times"></i>
						</div>
					</div>
				</div>
				<div id="private_opt" class="sysmenu float_menu back_menu bshadow" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
					<div id="ignore_private" class="submenu_item bhover boom_request" data-boom="action/action_member" name="acu_ignore" data-target="">
						<?php echo subMenu('ban', $lang['ignore'], $lang['ignore_text']); ?>
					</div>
					<?php if(!canManageReport() && canReport()){ ?>
					<div class="submenu_item bhover" onclick="reportPrivateLog();">
						<?php echo subMenu('exclamation-circle', $lang['report'], $lang['report_text']); ?>
					</div>
					<?php } ?>
					<?php if(canDeletePrivate()){ ?>
					<div class="submenu_item bhover boom_request" onclick="confirmClearPrivate();">
						<?php echo subMenu('trash', $lang['delete'], $lang['clear_text']); ?>
					</div>
					<?php } ?>
				</div>
				<div id="private_emoticon" class="back_box bshadow" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;">
					<div class="emo_head bborder private_emo_head" style="border-bottom: 1px solid <?php echo $GOLD_DARK; ?> !important;">
						<?php if(canEmo()){ ?>
							<div data="base_emo" class="bselected emo_menu emo_menu_item_priv"><img class="emo_select" src="emoticon_icon/base_emo.png"/></div>
							<?php echo emoItem(2); ?>
						<?php } ?>
						<div class="empty_emo">
						</div>
						<div class="emo_menu" id="emo_close_priv" onclick="hidePrivEmoticon();" style="color: <?php echo $GOLD; ?> !important;">
							<i class="fa fa-times"></i>
						</div>
					</div>
					<div id="private_emo" class="emo_content_priv">
						<?php listSmilies(2); ?>
					</div>
				</div>
				<div id="ptyping">
					<div class="btable_auto">
						<div id="ptyping_avatar" class="bcell_mid">
							<img id="ptyping_av" src=""/>
						</div>
						<div id="ptyping_text" class="bcell_mid hpad5" style="color: <?php echo $GOLD; ?> !important;">
							<i class="fa-solid fa-ellipsis fa-beat-fade"></i>
						</div>
					</div>
				</div>
			</div>
			<div id="priv_input" class="back_pinput input_wrap" style="border-top: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 -2px 10px rgba(212, 175, 55, 0.25) !important;">
				<div id="private_input" class="no_rtl back_input">
					<form id="message_form"  action="" method="post" name="private_form">
						<div class="input_table">
							<div id="ok_priv_item" class="input_item main_item sub_hidden" onclick="getPrivSub();" style="color: <?php echo $GOLD; ?> !important;">
								<i class="fa fa-plus input_icon bblock"></i>
							</div>
							<?php if(canUploadPrivate()){ ?>
							<div id="upprivchat" class="input_item main_item  bclick" style="color: <?php echo $GOLD; ?> !important;">
								<p id="private_file_icon" class="bblock"><i class="fa-solid fa-paperclip"></i></p>
								<input id="private_file" class="up_input boom_file_request" type="file" name="acu_private_upload" data-boom="action/file_private" data-private="true" data-trigger="private_file_icon" data-max="fileMax">
							</div>
							<?php } ?>
							<div value="0" id="emo_item_priv" class="input_item main_item keep_main" onclick="showPrivEmoticon();" style="color: <?php echo $GOLD; ?> !important;">
								<i class="fa-regular fa-face-smile"></i>
							</div>
							<div id="private_input_box" class="td_input">
								<input data-paste="<?php echo privatePaste(); ?>" spellcheck="false" id="message_content" placeholder="<?php echo $lang['type_something']; ?>" maxlength="<?php echo $setting['max_private']; ?>" autocomplete="off" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; border-radius: 8px !important;"/>
							</div>
							<div id="message_send" class="main_item keep_main">
								<button class="send_btn" id="private_send" style="background: linear-gradient(135deg, <?php echo $GOLD; ?> 0%, <?php echo $GOLD_DARK; ?> 100%) !important; color: <?php echo $BLACK; ?> !important; border-radius: 50% !important; box-shadow: 0 2px 10px rgba(212,175,55,0.6) !important;"><i class="fa fa-paper-plane"></i></button>
							</div>
						</div>
					</form>
				</div>
				<div id="private_disabled" class="hidden">
					<div id="private_disable" class="btable">
						<div class="bcell_mid bellips centered_element hpad10" style="color: <?php echo $GOLD; ?> !important;">
							<?php echo $lang['private_disabled']; ?>
						</div>
					</div>
				</div>
				<div id="private_load">
					<div id="private_load_content">
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="chat_right" class="cright back_panel lborder bshadow pheight" style="border-left: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 0 12px rgba(212, 175, 55, 0.3) !important;">
		<!-- ============================================================
		     🔥 شريط الأيقونات في البانل الأيمن (أسود × ذهبي) 🔥
		     ============================================================ -->
		<div id="right_panel_bar" class="bborder panel_bar" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.35) !important;">
			<div onclick="closeRight();" class="panel_bar_item" style="color: <?php echo $GOLD; ?> !important;">
				<i class="fa fa-times"></i>
			</div>
			<div class="bcell_mid">
			</div>
			<div id="users_option"title="<?php echo $lang['user_list']; ?>" class="bselected panel_option boom_load_request" data-boom="panel/user_list" data-reset="1">
                <img src="<?php echo $ICON_URL; ?>/all_user.png" class="fa fa-users" width="25" height="25" alt="all users" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
			<?php if(boomAllow(1)){ ?>
			<div id="friends_option" title="<?php echo $lang['friend_list']; ?>" class="panel_option boom_load_request" data-boom="panel/friend_list" data-reset="1">
                <img src="<?php echo $ICON_URL; ?>/one_user.png" class="fa fa-user" width="25" height="25" alt="one person" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
			<?php } ?>
			<div id="staff_option"title="<?php echo $lang['staff_list']; ?>" class="panel_option boom_load_request" data-boom="panel/staff_list" data-reset="1">
                <img src="<?php echo $ICON_URL; ?>/lock_person.png" class="fa fa-user-shield" width="25" height="25" alt="lock person" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
			<?php if(canGroupCall()){ ?>
			<div id="gcall_option"title="<?php echo $lang['group_call']; ?>" class="panel_option boom_load_request" data-boom="panel/call_list">
			    <img id="mstream_img" class="fa fa-call" width="25px" height="25px" src="<?php echo $ICON_URL; ?>/call.png" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;"/>
			</div>
			<?php } ?>
            <div id="rooms_option" title="<?php echo $lang['room_list']; ?>" class="bhover panel_option boom_load_request" data-boom="panel/room_list" data-reset="1">
				<img src="<?php echo $ICON_URL; ?>/home.png" class="fa fa-house-user" width="25" height="25" alt="home" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
			<div id="search_option" title="<?php echo $lang['search_user']; ?>" class="panel_option boom_load_request" data-boom="panel/user_search">
                <img src="<?php echo $ICON_URL; ?>/search.png" class="fa fa-search" alt="search" width="20" height="20" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
		</div>
		<div id="chat_right_data" class="crheight">
		</div>
	</div>
	
</div>


<div id="wrap_footer" style="padding:0px 10px; background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-top: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 -2px 12px rgba(212, 175, 55, 0.35) !important;" class="bfoot" data="1">
	<div id="my_menu" style="background: transparent !important;">
		<?php if(usePlayer()){ ?>
		<div class="show_menu footer_item menutrig" data-menu="player_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-play-circle footer_play i_btm"></i>
		</div>
		<?php } ?>
		<div class="bcell_mid">
		</div>
		<div id="mstream" onclick="toggleStream(2)" class="footer_item streamhide">
			<img id="mstream_img" class="fa fa-call" width="40px" height="40px" src="<?php echo $ICON_URL; ?>/call.png" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;"/>
		</div>
		<div id="mstream_call" onclick="toggleCall(2)" class="footer_item streamhide">
			<img id="mstream_img" class="fa fa-call" width="40px" height="40px" src="<?php echo $ICON_URL; ?>/call.png" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;"/>
		</div>
		<div id="mstream_audio" onclick="toggleStreamAudio(2)" class="footer_item streamhide">
			<img id="mstream_img" class="fa fa-call" width="40px" height="40px" src="<?php echo $ICON_URL; ?>/call.png" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;"/>
		</div>
		<div id="dpriv" onclick="togglePrivate(2);" class="privelem footer_item privhide <?php echo privCheck(); ?>" style="border: 2px solid <?php echo $GOLD; ?> !important; border-radius: 50% !important; box-shadow: 0 0 8px rgba(212,175,55,0.7) !important;">
			<img id="dpriv_av" src=""/>
			<div id="dpriv_notify" class="foot_notify bnotify">
			</div>
		</div>
        <?php if(guestCanRegister()){ ?>
<div id="guest_register_option" style="margin:10px;" title="<?php echo $lang['register_guest']; ?>" class="bselected panel_option boom_request" data-boom="box/guest_register">
	<img src="<?php echo $ICON_URL; ?>/key.png" class="fa fa-key" width="40" height="40" alt="register guest" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
</div>
<?php } ?>
        <div id="users_option" style="margin:10px;" onclick="toggleRight();" title="<?php echo $lang['user_list']; ?>" class="bselected panel_option boom_load_request" data-boom="panel/user_list" data-reset="1">
                <img src="<?php echo $ICON_URL; ?>/all_user.png" class="fa fa-users" width="40" height="40" alt="all users" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
        <div id="rooms_option" style="margin:20px;" title="<?php echo $lang['room_list']; ?>" class="bhover panel_option boom_load_request" data-boom="panel/room_list" data-reset="1">
			<img src="<?php echo $ICON_URL; ?>/home.png" class="fa fa-house-user" width="40" height="40" alt="home" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
		</div>
        <?php if(boomAllow(1)){ ?>
			<div id="friends_option" style="margin:10px;" title="<?php echo $lang['friend_list']; ?>" class="panel_option boom_load_request" data-boom="panel/friend_list" data-reset="1">
                <img src="<?php echo $ICON_URL; ?>/one_user.png" class="fa fa-user" width="40" height="40" alt="one person" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div><?php } ?>
        <div id="staff_option" style="margin:10px;" title="<?php echo $lang['staff_list']; ?>" class="panel_option boom_load_request" data-boom="panel/staff_list" data-reset="1">
                <img src="<?php echo $ICON_URL; ?>/lock_person.png" class="fa fa-user-shield" width="40" height="40" alt="lock person" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;">
			</div>
        <?php if(canGroupCall()){ ?>
			<div id="gcall_option"title="<?php echo $lang['group_call']; ?>" class="panel_option boom_load_request" data-boom="panel/call_list">
			    <img id="mstream_img" class="fa fa-call" width="40px" height="40px" src="<?php echo $ICON_URL; ?>/call.png" style="filter: drop-shadow(0 0 4px rgba(212, 175, 55, 0.7)) !important;"/>
			</div>
			<?php } ?>
        
	</div>
</div>

<?php if(usePlayer()){ ?>
<div id="player_menu" class="float_menu back_menu sysmenu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div id="player_menu_content" class="float_content">
		<div class="player_wrap hpad5">
			<div id="current_player" class="cur_play">
				<div class="btable bborder vpad10" style="border-bottom: 1px solid rgba(212, 175, 55, 0.3) !important;">
					<div id="player_actual_status" class="splay_btn bcell_mid turn_on_play">
						<i class="fa fa-play-circle i_btm" id="current_play_btn" style="color: <?php echo $GOLD; ?> !important;"></i>
					</div>
					<div class="bcell_mid hpad5">
						<p class="text_xsmall theme_color" style="color: <?php echo $GOLD; ?> !important;"><?php echo $lang['station']; ?></p>
						<p id="current_station"><?php echo $player['stream_alias']; ?></p>
					</div>
					<div data-menu="station_menu" class="bcell_mid player_change show_menu" style="color: <?php echo $GOLD; ?> !important;">
						<i class="fa fa-list"></i>
					</div>
				</div>
			</div>
			<div class="player_volume">
				<div id="sound_display" class="bcell_mid">
					<i class="fa fa-volume-down show_sound" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div id="player_volume" class="bcell_mid boom_slider">
					<div id="slider"></div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="station_menu" class="float_menu back_menu sysmenu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_btn show_menu" data-menu="player_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<div class="ftop_opt_text">
			<?php echo $lang['station_list']; ?>
		</div>
	</div>
	<div id="station_menu_content" class="float_content">
		<?php echo playerList(); ?>
	</div>
</div>
<?php } ?>


<div id="private_menu" data="private_menu_content" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_text">
			<?php echo $lang['private']; ?>
		</div>
		<div class="ftop_empty">
		</div>
		<div class="ftop_action boom_request" data-boom="box/private_read" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-square-check"></i>
		</div>
		<div class="ftop_action boom_request" data-boom="box/clear_private" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-trash-can"></i>
		</div>
	</div>
	<div class="float_content">
		<div id="private_menu_content">
		</div>
	</div>
</div>


<div id="report_menu" data="report_menu_content" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_text">
			<?php echo $lang['report']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="report_menu_content">
		</div>
	</div>
</div>


<div id="friends_menu" data="friends_menu_content" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_text">
			<?php echo $lang['friend_request']; ?>
		</div>
	</div>
	<div id="friends_menu_content" class="float_content">
	</div>
</div>


<div id="notification_menu" data="notification_menu_content" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div id="float_top_ref" class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_text">
			<?php echo $lang['notification']; ?>
		</div>
		<div class="ftop_action boom_request" data-boom="box/clear_notify" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-trash-can"></i>
		</div>
	</div>
	<div class="float_content">
		<div id="notification_menu_content">
		</div>
	</div>
</div>


<div id="status_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_text">
			<?php echo $lang['status']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="status_menu_content">
			<?php echo listAllStatus(); ?>
		</div>
	</div>
</div>

<div id="room_options_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_btn show_menu" data-menu="chat_main_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<div class="ftop_opt_text">
			<?php echo $lang['room_options']; ?>
		</div>
	</div>
	<div id="room_options_menu_content" class="float_content">
		<div class="float_section bborder" style="border-bottom: 1px solid rgba(212, 175, 55, 0.25) !important;">
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/room_setting">
				<div class="fmenu_icon">
					<i class="fa fa-cogs menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['settings']; ?>
				</div>
			</div>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/room_staff">
				<div class="fmenu_icon">
					<i class="fa fa-shield menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['manage_staff']; ?>
				</div>
			</div>
		</div>
		<div class="float_section">
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/room_actions">
				<div class="fmenu_icon">
					<i class="fa fa-bolt menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['manage_action']; ?>
				</div>
			</div>
		</div>
<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/room_design">
    <div class="fmenu_icon">
        <i class="fa fa-paint-roller menui" style="color: <?php echo $GOLD; ?> !important;"></i>
    </div>
    <div class="fmenu_text">
        تصميم الغرفة
    </div>
</div>



	</div>
</div>

<?php if(leftMode(2)){ ?>
<div id="chat_left_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="float_ctop" id="mmenul_top" style="background: linear-gradient(135deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 2px 10px rgba(212, 175, 55, 0.35) !important;">
		<div class="btable pad10">
			<div class="bcell_mid roomcv">
				<img class="glob_ricon" src="<?php echo myRoomIcon($room['room_icon']); ?>" style="border: 2px solid <?php echo $GOLD; ?> !important; border-radius: 50% !important;"/>
			</div>
			<div class="bcell_mid hpad10">
				<div class="mroom_text sub_text">
					<?php echo $lang['current_room']; ?>
				</div>
				<div class="mroom_name bellips glob_rname" style="color: <?php echo $GOLD; ?> !important; font-weight: bold !important;">
					<?php echo $room['room_name']; ?>
				</div>
			</div>
		</div>
	</div>
	<div id="left_menu_content" class="float_content">
		<div id="left_main_content">
			<div id="room_menu" class="fmenu_item bhover lmenu_item boom_request" data-boom="panel/room_list">
				<div class="fmenu_icon">
					<i class="fa fa-house-user menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text left_text">
					<?php echo $lang['room_list']; ?>
				</div>
			</div>
			<?php if(useWall() && boomAllow(1)){ ?>
			<div id="wall_menu" class="fmenu_item bhover lmenu_item boom_request" data-boom="panel/friend_wall">
				<div class="fmenu_icon">
					<i class="fa fa-rss menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['wall']; ?>
				</div>
				<div class="fmenu_notify">
					<div id="wall_notify" class="fnotify bnotify"></div>
				</div>
			</div>
			<?php } ?>
			<div id="news_menu" class="fmenu_item bhover lmenu_item boom_request" data-boom="panel/news">
				<div class="fmenu_icon">
					<i class="fa fa-newspaper menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['system_news']; ?>
				</div>
				<div class="fmenu_notify">
					<div id="news_notify" class="fnotify bnotify"></div>
				</div>
			</div>
			<div id="game_menu_btn" data-menu="game_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-dice menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['games']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="app_menu_btn" data-menu="app_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-tablet-screen-button menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['apps']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="tool_menu_btn" data-menu="tool_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-toolbox menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['tools']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="store_menu_btn" data-menu="store_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-store menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['store']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="leaderboard_menu_btn" data-menu="leaderboard_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-medal menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['leaderboard']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<div id="leaderboard_menu_btn" data-menu="help_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-medal menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['help']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-life_ring" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>

<div id="leaderboard_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<?php if(leftMode(2)){ ?>
		<div class="ftop_opt_btn show_menu" data-menu="chat_left_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<?php } ?>
		<div class="ftop_opt_text">
			<?php echo $lang['leaderboard']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="leaderboard_menu_content">
			<?php if(useLevel()){ ?>
			<div class="fmenu_item bhover boom_request" data-boom="panel/leaderboard/leader_xp">
				<div class="fmenu_img">
					<img src="default_images/menu/top_xp.svg"></img>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['xp_leaderboard']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(useLevel()){ ?>
			<div class="fmenu_item bhover boom_request" data-boom="panel/leaderboard/leader_level">
				<div class="fmenu_img">
					<img src="default_images/menu/top_level.svg"></img>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['level_leaderboard']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(useWallet()){ ?>
			<div class="fmenu_item bhover boom_request" data-boom="panel/leaderboard/leader_gold">
				<div class="fmenu_img">
					<img src="default_images/menu/top_gold.svg"></img>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['gold_leaderboard']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(useGift()){ ?>
			<div class="fmenu_item bhover boom_request" data-boom="panel/leaderboard/leader_gift">
				<div class="fmenu_img">
					<img src="default_images/menu/top_gift.svg"></img>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['gift_leaderboard']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(useLike()){ ?>
			<div class="fmenu_item bhover boom_request" data-boom="panel/leaderboard/leader_like">
				<div class="fmenu_img">
					<img src="default_images/menu/top_like.svg"></img>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['like_leaderboard']; ?>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>

<div id="game_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<?php if(leftMode(2)){ ?>
		<div class="ftop_opt_btn show_menu" data-menu="chat_left_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<?php } ?>
		<div class="ftop_opt_text">
			<?php echo $lang['games']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="game_menu_content">
		</div>
	</div>
</div>

<div id="store_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<?php if(leftMode(2)){ ?>
		<div class="ftop_opt_btn show_menu" data-menu="chat_left_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<?php } ?>
		<div class="ftop_opt_text">
			<?php echo $lang['store']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="store_menu_content">
		</div>
	</div>
</div>

<div id="app_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<?php if(leftMode(2)){ ?>
		<div class="ftop_opt_btn show_menu" data-menu="chat_left_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<?php } ?>
		<div class="ftop_opt_text">
			<?php echo $lang['apps']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="app_menu_content">
		</div>
	</div>
</div>

<div id="tool_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<?php if(leftMode(2)){ ?>
		<div class="ftop_opt_btn show_menu" data-menu="chat_left_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<?php } ?>
		<div class="ftop_opt_text">
			<?php echo $lang['tools']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="tool_menu_content">
		</div>
	</div>
</div>

<div id="help_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<?php if(leftMode(2)){ ?>
		<div class="ftop_opt_btn show_menu" data-menu="chat_left_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<?php } ?>
		<div class="ftop_opt_text">
			<?php echo $lang['help']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="help_menu_content">
		</div>
	</div>
</div>

<div id="setting_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="ftop_elem float_top" style="background: linear-gradient(180deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; color: <?php echo $GOLD; ?> !important; box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3) !important;">
		<div class="ftop_opt_btn show_menu" data-menu="chat_main_menu" style="color: <?php echo $GOLD; ?> !important;">
			<i class="fa fa-chevron-left"></i> 
		</div>
		<div class="ftop_opt_text">
			<?php echo $lang['settings']; ?>
		</div>
	</div>
	<div class="float_content">
		<div id="setting_menu_content">
			<?php if(canNameColor()){ ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/edit_color">
				<div class="fmenu_icon">
					<i class="fa fa-signature menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['username_color']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(canColor()){ ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/tcolor">
				<div class="fmenu_icon">
					<i class="fa fa-comments menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo logMode(1) ? $lang['chat_bubble'] : $lang['chat_text']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(canProfileStyle()){ ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/profile_style">
				<div class="fmenu_icon">
					<i class="fa fa-address-card menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['pstyle']; ?>
				</div>
			</div>
			<?php } ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/sound">
				<div class="fmenu_icon">
					<i class="fa fa-volume-up menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['sound']; ?>
				</div>
			</div>
			<?php if(canTheme()){ ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/display">
				<div class="fmenu_icon">
					<i class="fa fa-palette menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['user_theme']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(userDj($data)){ ?>
			<div class="fmenu_item  bhover mmenu_item boom_request" data-boom="box/onair">
				<div class="fmenu_icon">
					<i class="fa fa-microphone menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['onair_status']; ?>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>

<div id="chat_main_menu" class="sysmenu back_menu float_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div class="float_ctop" id="mmenu_top" style="background: linear-gradient(135deg, <?php echo $BLACK_2; ?> 0%, <?php echo $BLACK; ?> 100%) !important; border-bottom: 2px solid <?php echo $GOLD; ?> !important; box-shadow: 0 2px 10px rgba(212, 175, 55, 0.35) !important;">
		<div class="btable pad10">
			<div class="bcell_mid avmmenu boom_request" data-boom="box/edit_profile">
				<img class="glob_av" src="<?php echo myAvatar($data['user_tumb']); ?>" style="border: 2px solid <?php echo $GOLD; ?> !important; border-radius: 50% !important; box-shadow: 0 0 8px rgba(212,175,55,0.7) !important;"/>
			</div>
			<div class="bcell_mid hpad10 boom_request" data-boom="box/edit_profile">
				<div class="menuranktxt" style="color: <?php echo $GOLD_LIGHT; ?> !important;">
				<?php echo menuRank($data); ?>
				</div>
				<div class="menuname bellips globname" style="color: <?php echo $GOLD; ?> !important; font-weight: bold !important;">
					<?php echo $data['user_name']; ?>
				</div>
				<div class="text_xsmall sub_text">
					<?php echo $lang['edit_profile']; ?>
				</div>
			</div>
			<div data-menu="status_menu" class="bcell_mid editstatus show_menu">
				<img class="stat_icon status_icon" src="default_images/status/<?php echo statusIcon($data['user_status']); ?>"/>
			</div>
		</div>
	</div>
	<div class="float_content">
		<div id="section_tmmenu" class="float_section bborder tpad0" style="border-bottom: 1px solid rgba(212, 175, 55, 0.25) !important;">
			<div id="setting_menu_on" data-menu="setting_menu" class="fmenu_item bhover mmenu_item show_menu fhide">
				<div class="fmenu_icon">
					<i class="fa fa-gear menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['chat_settings']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<?php if(useWallet()){ ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="box/wallet">
				<div class="fmenu_icon">
					<i class="fa fa-wallet menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['wallet']; ?>
				</div>
			</div>
			<?php } ?>
		</div>
		<div id="section_bmmenu" class="float_section bpad0">
			<div class="fmenu_item bhover mmenu_item room_granted nogranted show_menu" data-menu="room_options_menu">
				<div class="fmenu_icon">
					<i class="fa fa-cog menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['room_options']; ?>
				</div>
				<div class="fmenu_arrow">
					<i class="fa fa-chevron-right" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
			</div>
			<?php if(boomAllow(80)){ ?>
			<div class="fmenu_item bhover mmenu_item" onclick="openLinkPage('admin.php');">
				<div class="fmenu_icon">
					<i class="fa fa-dashboard menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['admin_panel']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(useApp()){ ?>
			<div id="app_install" class="fmenu_item bhover mmenu_item fhide">
				<div class="fmenu_icon">
					<i class="fa fa-mobile-screen menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['app_add']; ?>
				</div>
			</div>
			<div id="app_reload" class="fmenu_item bhover mmenu_item fhide">
				<div class="fmenu_icon">
					<i class="fa fa-rotate-right menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['app_reload']; ?>
				</div>
			</div>
			<?php } ?>
			<?php if(useLobby()){ ?>
			<div class="fmenu_item bhover mmenu_item boom_request" data-boom="action/action_room" name="acu_leave_room">
				<div class="fmenu_icon">
					<i class="fa fa-arrow-circle-left menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['exit_room']; ?>
				</div>
			</div>
			<?php } ?>
			<div class="fmenu_item bhover mmenu_item" onclick="logOut();">
				<div class="fmenu_icon">
					<i class="fa fa-sign-out menui" style="color: <?php echo $GOLD; ?> !important;"></i>
				</div>
				<div class="fmenu_text">
					<?php echo $lang['logout']; ?>
				</div>
			</div>
		</div>
	</div>
</div>


<div id="av_menu" class="avmenu bshadow back_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div id="avcontent" class="avcontent">
	</div>
</div>
<div id="log_menu" class="bshadow back_menu" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<div id="logmenu" class="logmenu">
	</div>
</div>


<div id="monitor_data" onclick="getMonitor();" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 0 10px rgba(212, 175, 55, 0.3) !important;">
	<p>Active: <span id="current_active">0</span></p>
	<p>Count: <span id="logs_counter">0</span></p>
	<p>Speed: <span id="current_speed">0</span></p>
	<p>Latency: <span id="current_latency">0</span></p>
</div>
<div id="action_menu" class="bshadow hidden" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<?php echo boomTemplate('element/actions_card'); ?>
</div>
<div id="log_menu_content" class="bshadow hidden" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<?php echo boomTemplate('element/actions_logs'); ?>
</div>
<div id="private_actions" class="bshadow hidden" style="border: 1px solid <?php echo $GOLD_DARK; ?> !important; box-shadow: 0 4px 20px rgba(212, 175, 55, 0.3) !important;">
	<?php echo boomTemplate('element/actions_private'); ?>
</div>
<script data-cfasync="false">
	var curPage = 'chat';
	var user_name = <?php echo boomJson($data['user_name']); ?>;
	var roomTitle = '<?php echo $room['room_name']; ?>';
	var user_room = <?php echo $data['user_roomid']; ?>;
	var userAction = '<?php echo $data['user_action']; ?>';
	var	globNotify = 0;
	var pCount = "<?php echo $data['pcount']; ?>";
	var uCall = '<?php echo $data['ucall']; ?>';
	var callLock = '<?php echo $data['bcall']; ?>';
	var ignoreList = new Set(<?php echo boomJson(loadIgnore($data['user_id'])); ?>);
	var ububble = '<?php echo $data['user_bubble']; ?>';
</script>
<?php if(usePlayer()){ ?>
<script data-cfasync="false">
	var source = "<?php echo $player['stream_url']; ?>";
</script>
<?php } ?>

<?php loadAddonsJs();?>

<script data-cfasync="false" src="js/function_main.js<?php echo $bbfv; ?>"></script>
<script data-cfasync="false" src="js/function_temp.js<?php echo $bbfv; ?>"></script>
<script data-cfasync="false" src="js/function_menu.js<?php echo $bbfv; ?>"></script>
<script data-cfasync="false" src="js/function_player.js<?php echo $bbfv; ?>"></script>
<script data-cfasync="false" src="js/function_call.js<?php echo $bbfv; ?>"></script>

<script>
var systemLog = <?php echo jsonSystemChatMessage(); ?>;
</script>

<?php if(canUploadChat() || canUploadPrivate()){ ?>
<script data-cfasync="false" src="js/function_paste.js<?php echo $bbfv; ?>"></script>
<?php } ?>


<?php if (boomAllow(100)) { ?>
    <link rel="stylesheet" href="css/live_edit.css?v=<?php echo time(); ?>">
    <style>
        #dev_pen {
            position: fixed; bottom: 50px; left: 50px; width: 50px; height: 50px;
            background: #ff0055; color: white; border-radius: 50%;
            display: none;
            font-size: 20px; cursor: pointer; z-index: 99999999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5); border: 2px solid #fff;
            touch-action: none; 
        }
        .inspect-mode * { cursor: crosshair !important; pointer-events: auto !important; }
        .inspect-hover { outline: 2px dashed #00ccff !important; background: rgba(0, 204, 255, 0.2) !important; box-shadow: inset 0 0 10px rgba(0,204,255,0.5) !important; }
        
        #dev_editor {
            position: fixed; top: 5%; left: 50%; transform: translateX(-50%);
            width: 440px; background: #1a1a1a; color: #fff; z-index: 99999999;
            padding: 20px; border-radius: 8px; display: none; direction: rtl; text-align: right;
            box-shadow: 0 10px 40px rgba(0,0,0,0.9); border-top: 4px solid #00ccff;
            max-height: 90vh; overflow-y: auto;
        }
        
        .dev-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 15px 0; }
        .dev-grid label { font-size: 11px; color: #aaa; display:block; margin-bottom: 4px; }
        .dev-grid input { width: 100%; padding: 8px; background: #333; color: #fff; border: 1px solid #555; box-sizing: border-box; border-radius: 4px; direction: ltr; text-align: left; font-size: 12px;}
        .dev-grid input:focus { outline: 1px solid #00ccff; }
        .dev-grid input::placeholder { color: #888; font-style: italic; }
        
        #dev_selector_dropdown { width: 100%; padding: 10px; background: #222; color: #00ffcc; border: 1px solid #555; font-weight: bold; direction: ltr; margin-bottom: 10px; border-radius: 4px; font-size: 13px; }
        #dev_selector_dropdown option { padding: 5px; background: #222; color: #fff; }
        #dev_selector_dropdown option.opt-btn { color: #ffcc00; }
        #dev_selector_dropdown option.opt-container { color: #00ccff; }
        
        .dev-color-preview-box { display: flex; align-items: center; justify-content: center; gap: 15px; background: #222; padding: 10px; border-radius: 4px; border: 1px solid #555; margin-bottom: 10px; }
        .dev-color-item { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #aaa; }
        .dev-color-square { width: 22px; height: 22px; border-radius: 4px; border: 1px solid #fff; box-shadow: 0 0 5px rgba(0,0,0,0.5); }
        
        .dev-btn { background: #00ccff; color: #000; padding: 10px; border: none; font-weight: bold; cursor: pointer; width: 100%; border-radius: 4px; margin-top: 5px;}
        .dev-btn-move { padding: 10px; border: none; font-weight: bold; cursor: pointer; width: 100%; border-radius: 4px; }
        .dev-close { background: #555; color: #fff; padding: 8px; border: none; cursor: pointer; width: 100%; border-radius: 4px; margin-top: 5px; }
        
        .dev-condition-box { background: rgba(255, 204, 0, 0.1); padding: 10px; border-radius: 4px; border-right: 3px solid #ffcc00; margin-bottom: 10px; }
        .dev-condition-box label { color: #ffcc00; font-weight: bold; font-size: 12px; }
        .dev-condition-box input { width: 100%; padding: 8px; background: #222; color: #fff; border: 1px solid #ffcc00; margin-top: 5px; border-radius: 4px; direction: ltr;}
    </style>

    <script data-cfasync="false">
        $(function() {
            var $pen = $('<div id="dev_pen" title="اسحبني لأي مكان! اضغطني للتفعيل"><i class="fa-solid fa-pen-nib"></i></div>');
            var $editor = $('<div id="dev_editor">\
                <h3 style="margin-top:0; color:#00ccff; text-align:center;">🎨 محرر الشات الشرطي الذكي</h3>\
                <label style="color:#ff0055; font-weight:bold;">اختر العنصر المستخرج:</label>\
                <select id="dev_selector_dropdown"></select>\
                <input type="hidden" id="dev_selector_hidden">\
                \
                <div class="dev-color-preview-box">\
                    <div class="dev-color-item"><span>لون الخلفية:</span><div id="dev_show_bg" class="dev-color-square"></div></div>\
                    <div class="dev-color-item"><span>لون النص/الأيقونة:</span><div id="dev_show_text" class="dev-color-square"></div></div>\
                </div>\
                \
                <div style="display:flex; gap:5px; margin-top:10px;">\
                    <button class="dev-btn-move" data-mode="rel" style="background:#ffcc00; color:#000; font-size:11px;">تحريك نسبي 🖐️ (نفس المكان)</button>\
                    <button class="dev-btn-move" data-mode="fix" style="background:#ff5500; color:#fff; font-size:11px;">تحريك حر 🚀 (نزع وتثبيت)</button>\
                </div>\
                \
                <div class="dev-condition-box" style="margin-top:15px;">\
                    <label>👑 تطبيق التعديل على رتبة معينة فقط (اختياري):</label>\
                    <input type="text" id="dev_condition_rank" placeholder="رقم الرتبة (مثال: 100) أو اتركه فارغاً">\
                </div>\
                \
                <div class="dev-grid">\
                    <div><label>التموضع (Position)</label><input type="text" data-prop="position"></div>\
                    <div><label>طبقة العمق (z-index)</label><input type="text" data-prop="z-index"></div>\
                    <div><label>الإزاحة من الأعلى (Top)</label><input type="text" data-prop="top"></div>\
                    <div><label>الإزاحة من اليسار (Left)</label><input type="text" data-prop="left"></div>\
                    <div><label>الشفافية (Opacity)</label><input type="text" data-prop="opacity"></div>\
                    <div><label>انحناء الزوايا (Border-Radius)</label><input type="text" data-prop="border-radius" placeholder="مثال: 10px أو 50%"></div>\
                    <div><label>الطول (Height)</label><input type="text" data-prop="height"></div>\
                    <div><label>العرض (Width)</label><input type="text" data-prop="width"></div>\
                    <div style="grid-column: span 2;"><label>تغيير الأيقونة (Content) - يطبق على ::before</label><input type="text" data-prop="content" placeholder="مثال: \'\\f015\' لأيقونة المنزل"></div>\
                    <div style="grid-column: span 2;"><label>لون الخلفية (Background)</label><input type="text" data-prop="background-color"></div>\
                    <div style="grid-column: span 2;"><label>لون النص (Color)</label><input type="text" data-prop="color"></div>\
                </div>\
                <button class="dev-btn" id="dev_save">حفظ جميع التعديلات معاً</button>\
                <button class="dev-close">إغلاق اللوحة</button>\
            </div>');
            
            $('body').append($pen).append($editor);

            var isInspecting = false;
            var activeElement = null;
            window.inspectTreeElements = []; 
            window.inspectTreeSelectors = [];
            
            var isDragging = false, hasMoved = false; 
            var startX, startY, initialTop, initialLeft;

            function getEventCoords(e) {
                var evt = e.type.indexOf('touch') !== -1 ? (e.originalEvent.touches[0] || e.originalEvent.changedTouches[0]) : e;
                return { x: evt.clientX, y: evt.clientY };
            }

            $pen.on('mousedown touchstart', function(e) {
                isDragging = true; hasMoved = false;
                var coords = getEventCoords(e);
                startX = coords.x; startY = coords.y;
                initialTop = $(this).offset().top - $(window).scrollTop();
                initialLeft = $(this).offset().left - $(window).scrollLeft();
            });

            $(document).on('mousemove touchmove', function(e) {
                if (!isDragging) return;
                var coords = getEventCoords(e);
                var dx = coords.x - startX; var dy = coords.y - startY;
                if (Math.abs(dx) > 5 || Math.abs(dy) > 5) {
                    hasMoved = true; 
                    if (e.type.indexOf('touch') !== -1 && e.cancelable) e.preventDefault(); 
                    $pen.css({ top: initialTop + dy, left: initialLeft + dx, bottom: 'auto', right: 'auto' });
                }
            });

            $(document).on('mouseup touchend', function(e) { isDragging = false; });
            $pen.on('click', function(e) { if (hasMoved) { e.preventDefault(); return false; } toggleInspect(); });

            function toggleInspect() {
                isInspecting = !isInspecting;
                if(isInspecting) {
                    $('body').addClass('inspect-mode'); $pen.css('background', '#00ccff'); $editor.fadeOut();
                    $('.inspect-hover').removeClass('inspect-hover');
                } else { stopInspect(); }
            }

            function stopInspect() {
                isInspecting = false;
                $('body').removeClass('inspect-mode'); $pen.css('background', '#ff0055');
            }

            function rgb2hex(rgb) {
                if (!rgb || rgb === 'rgba(0, 0, 0, 0)' || rgb === 'transparent') return 'شفاف';
                if (/^#[0-9A-F]{6}$/i.test(rgb)) return rgb;
                var match = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
                if (!match) return rgb; 
                function hex(x) { return ("0" + parseInt(x).toString(16)).slice(-2); }
                return "#" + hex(match[1]) + hex(match[2]) + hex(match[3]);
            }

            $(document).on('mouseover.dev', function(e) {
                if(!isInspecting) return;
                var target = $(e.target);
                if(target.closest('#dev_pen').length || target.closest('#dev_editor').length) return;
                $('.inspect-hover').removeClass('inspect-hover');
                target.addClass('inspect-hover');
            });

            document.addEventListener('click', function(e) {
                if(!isInspecting) return;
                
                var target = e.target;
                if($(target).closest('#dev_pen').length || $(target).closest('#dev_editor').length) return;
                
                e.preventDefault(); 
                e.stopPropagation(); 
                
                stopInspect();
                window.inspectTreeElements = [];
                window.inspectTreeSelectors = [];
                var optionsHtml = '';
                var curr = target;
                var index = 0;
                
                var ignoreClasses = ['inspect-hover', 'inspect-mode', 'fa', 'fas', 'far', 'fa-solid', 'i_btm'];
                var containerID = '';
                
                var parentSearch = curr.parentNode;
                while(parentSearch && parentSearch.tagName && parentSearch.tagName.toLowerCase() !== 'body') {
                    if(parentSearch.id) { containerID = '#' + parentSearch.id + ' '; break; }
                    parentSearch = parentSearch.parentNode;
                }

                while(curr && curr.tagName && curr.tagName.toLowerCase() !== 'body' && curr.tagName.toLowerCase() !== 'html') {
                    var tagName = curr.tagName.toLowerCase();
                    var $curr = $(curr);
                    
                    var elementType = 'عنصر ('+tagName+')';
                    var optClass = '';
                    if (['div', 'section', 'ul', 'li', 'header', 'footer', 'nav', 'form'].indexOf(tagName) > -1) {
                        elementType = '📦 حاوية ('+tagName+')';
                        optClass = 'opt-container';
                    }
                    if (['button', 'a', 'i'].indexOf(tagName) > -1 || (tagName === 'input' && ['submit', 'button'].indexOf(curr.type) > -1) || $curr.hasClass('head_option')) {
                        elementType = '👆 زر ('+tagName+')';
                        optClass = 'opt-btn';
                    }
                    if (['span', 'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'label'].indexOf(tagName) > -1) {
                        elementType = '📝 نص ('+tagName+')';
                    }

                    var bgColor = rgb2hex($curr.css('background-color'));
                    var colorInfo = bgColor !== 'شفاف' ? ' | 🎨 خلفية: ' + bgColor : '';
                    var added = false;
                    
                    if(curr.className && typeof curr.className === 'string' && curr.className.trim() !== '') {
                        var classes = curr.className.trim().split(/\s+/);
                        for(var i=0; i<classes.length; i++){
                            var cls = classes[i];
                            if (ignoreClasses.indexOf(cls) !== -1) continue; 
                            
                            var selectorTxt = '.' + cls;
                            var displayTxt = elementType + ' | ' + selectorTxt + colorInfo;
                            
                            window.inspectTreeElements.push(curr); window.inspectTreeSelectors.push(selectorTxt);
                            optionsHtml += '<option class="'+optClass+'" value="' + index + '">' + displayTxt + '</option>'; 
                            index++; added = true;
                            
                            if(containerID !== '') {
                                window.inspectTreeElements.push(curr); window.inspectTreeSelectors.push(containerID + selectorTxt);
                                optionsHtml += '<option class="'+optClass+'" value="' + index + '">🔒 مخصص: ' + containerID + selectorTxt + colorInfo + '</option>'; 
                                index++;
                            }
                        }
                    }
                    if(!added && curr.id && curr.id !== '') {
                        var idSelector = '#' + curr.id;
                        window.inspectTreeElements.push(curr); window.inspectTreeSelectors.push(idSelector);
                        optionsHtml += '<option class="'+optClass+'" value="' + index + '">' + elementType + ' | ' + idSelector + colorInfo + '</option>'; 
                        index++;
                    }
                    if(!added) {
                        window.inspectTreeElements.push(curr); window.inspectTreeSelectors.push(tagName);
                        optionsHtml += '<option class="'+optClass+'" value="' + index + '">' + elementType + colorInfo + '</option>';
                        index++;
                    }

                    curr = curr.parentNode;
                }

                $('#dev_selector_dropdown').html(optionsHtml);
                $('#dev_editor input[data-prop]').val(''); 
                $('#dev_condition_rank').val('');
                
                $('#dev_selector_dropdown').trigger('change');
                $editor.fadeIn();
                
            }, true);

            $('#dev_selector_dropdown').on('change', function() {
                var idx = $(this).val();
                if(idx === null || !window.inspectTreeElements[idx]) return;
                
                activeElement = $(window.inspectTreeElements[idx]);
                $('#dev_selector_hidden').val(window.inspectTreeSelectors[idx]);
                
                $('.inspect-hover').removeClass('inspect-hover');
                activeElement.addClass('inspect-hover');
                
                var cBg = activeElement.css('background-color');
                var cColor = activeElement.css('color');
                
                $('#dev_show_bg').css('background', cBg !== 'rgba(0, 0, 0, 0)' ? cBg : 'transparent');
                $('#dev_show_text').css('background', cColor !== 'rgba(0, 0, 0, 0)' ? cColor : 'transparent');
                
                $('#dev_editor input[data-prop="background-color"]').attr('placeholder', 'الحالي: ' + (cBg.includes('rgba') ? cBg : rgb2hex(cBg)));
                $('#dev_editor input[data-prop="color"]').attr('placeholder', 'الحالي: ' + (cColor.includes('rgba') ? cColor : rgb2hex(cColor)));
                $('#dev_editor input[data-prop="border-radius"]').attr('placeholder', 'الحالي: ' + activeElement.css('border-radius'));
                $('#dev_editor input[data-prop="width"]').attr('placeholder', 'الحالي: ' + activeElement.css('width'));
                $('#dev_editor input[data-prop="height"]').attr('placeholder', 'الحالي: ' + activeElement.css('height'));
                $('#dev_editor input[data-prop="position"]').attr('placeholder', 'الحالي: ' + activeElement.css('position'));
                $('#dev_editor input[data-prop="z-index"]').attr('placeholder', 'الحالي: ' + activeElement.css('z-index'));
                $('#dev_editor input[data-prop="opacity"]').attr('placeholder', 'الحالي: ' + activeElement.css('opacity'));
            });

            $('.dev-btn-move').on('click', function() {
                if(!activeElement) return;
                var mode = $(this).attr('data-mode'); 
                $editor.fadeOut(); 
                
                var rect = activeElement[0].getBoundingClientRect();
                var currentPos = (mode === 'fix') ? 'fixed' : 'relative';

                activeElement[0].style.setProperty('position', currentPos, 'important');
                activeElement[0].style.setProperty('z-index', '999999', 'important');
                activeElement[0].style.setProperty('cursor', 'move', 'important');
                activeElement[0].style.setProperty('touch-action', 'none', 'important');
                activeElement[0].style.setProperty('right', 'auto', 'important'); 
                activeElement[0].style.setProperty('bottom', 'auto', 'important');
                activeElement[0].style.setProperty('transform', 'none', 'important');

                if (mode === 'fix') {
                    activeElement[0].style.setProperty('top', rect.top + 'px', 'important');
                    activeElement[0].style.setProperty('left', rect.left + 'px', 'important');
                    activeElement[0].style.setProperty('margin', '0', 'important');
                }

                activeElement.on('dragstart.moveElem', function(e) { e.preventDefault(); });

                var isElemDragging = false, elemHasMoved = false;
                var elStartX, elStartY, elInitTop, elInitLeft;

                activeElement.on('mousedown.moveElem touchstart.moveElem', function(e) {
                    isElemDragging = true; elemHasMoved = false;
                    var coords = getEventCoords(e);
                    elStartX = coords.x; elStartY = coords.y;
                    
                    var t = parseFloat(activeElement.css('top')); var l = parseFloat(activeElement.css('left'));
                    elInitTop = isNaN(t) ? (mode === 'fix' ? rect.top : 0) : t;
                    elInitLeft = isNaN(l) ? (mode === 'fix' ? rect.left : 0) : l;
                    
                    e.stopPropagation(); if(e.type === 'mousedown') e.preventDefault();
                });

                $(document).on('mousemove.moveElem touchmove.moveElem', function(e) {
                    if (!isElemDragging) return;
                    elemHasMoved = true;
                    if (e.type.includes('touch') && e.cancelable) e.preventDefault(); 
                    var coords = getEventCoords(e);
                    var dx = coords.x - elStartX; var dy = coords.y - elStartY;
                    
                    activeElement[0].style.setProperty('top', (elInitTop + dy) + 'px', 'important');
                    activeElement[0].style.setProperty('left', (elInitLeft + dx) + 'px', 'important');
                });

                $(document).on('mouseup.moveElem touchend.moveElem touchcancel.moveElem', function(e) {
                    if (!isElemDragging) return;
                    isElemDragging = false;
                    
                    if(elemHasMoved) {
                        activeElement.off('.moveElem'); $(document).off('.moveElem');
                        activeElement[0].style.removeProperty('cursor');
                        
                        $('#dev_editor input[data-prop="position"]').val(currentPos);
                        $('#dev_editor input[data-prop="top"]').val(activeElement.css('top'));
                        $('#dev_editor input[data-prop="left"]').val(activeElement.css('left'));
                        $('#dev_editor input[data-prop="z-index"]').val('99');
                        
                        $editor.fadeIn();
                    }
                });
            });

            $('#dev_save').on('click', function() {
                var sel = $('#dev_selector_hidden').val();
                var rankCondition = $('#dev_condition_rank').val().trim();
                
                if(rankCondition !== '') {
                    sel = sel + ':has([data-r="' + rankCondition + '"])';
                }

                var propsData = {};
                $('#dev_editor input[data-prop]').each(function() {
                    var val = $(this).val().trim();
                    var prop = $(this).attr('data-prop');
                    
                    if(val !== '') {
                        if (prop === 'content') {
                            sel += '::before';
                            if(!val.startsWith("'") && !val.startsWith('"')) val = "'" + val + "'";
                        }
                        propsData[prop] = val;
                    }
                });
                
                if(Object.keys(propsData).length === 0) { alert('لم تقم بكتابة أي تعديل!'); return; }
                $(this).text('جاري الحفظ...');

                $.post('system/action/live_style.php', {
                    selector: sel, properties: propsData
                }, function(res) {
                    $('#dev_save').text('حفظ جميع التعديلات معاً');
                    try {
                        var data = JSON.parse(res);
                        if(data.success) {
                            if(rankCondition === '') {
                                $.each(propsData, function(prop, val) { 
                                    if(prop !== 'content') activeElement[0].style.setProperty(prop, val, 'important'); 
                                });
                            }
                            $('.inspect-hover').removeClass('inspect-hover'); 
                            alert(data.msg);
                        } else {
                            alert(data.error);
                        }
                    } catch(err) {
                        alert('حدث خطأ في الخادم.');
                    }
                });
            });

            $('.dev-close').on('click', function() { $editor.fadeOut(); $('.inspect-hover').removeClass('inspect-hover'); });
        });
    </script>
<?php } ?>