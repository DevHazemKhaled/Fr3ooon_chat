<?php 
if (boomAllow($addons['addons_access'])) { 
    $get_ad = $mysqli->query("SELECT custom1 FROM boom_addons WHERE addons = 'royal_sidebar'");
    $ad_data = $get_ad->fetch_assoc();
    $welcome_msg = (!empty($ad_data['custom1'])) ? $ad_data['custom1'] : 'الف هلا نورت 🎉';

    $hour = date('H');
    $greet = ($hour >= 5 && $hour < 17) ? 'صباح الخير ☀️' : 'مساء الخير 🌙';
    $user_cover = myCover($data['user_cover']);
    $user_avatar = myAvatar($data['user_tumb']);
    $user_name = $data['user_name'];
    $room = roomDetails($data['user_roomid']);
    $room_icon = myRoomIcon($room['room_icon']);
    $room_name = $room['room_name'];

    $all_btns = [];
    $custom_mob = '';
    $custom_desk = '';
    
    $q = $mysqli->query("SELECT * FROM boom_royal_menu ORDER BY m_order ASC");
    if($q) {
        while($m = $q->fetch_assoc()){
            // سحب الاسم الحقيقي لزر النظام 
            if($m['is_system'] == 1 && isset($lang[$m['m_title']])) {
                $m['m_title'] = $lang[$m['m_title']];
            }
            $all_btns[] = $m;
            
            if($m['is_system'] == 0 && $m['m_status'] == 1) {
                $action_cmd = $m['m_action'];
                if(strpos($action_cmd, '.php') !== false && strpos($action_cmd, '(') === false) {
                    $action_cmd = "$.post('".$action_cmd."', {token: utk}, function(r){ $('body').append(r); });";
                }
                $custom_mob .= '<div class="fmenu_item bhover mmenu_item royal_custom_btn" onclick="'.$action_cmd.'"><div class="fmenu_icon"><i class="fa '.$m['m_icon'].' menui theme_co"></i></div><div class="fmenu_text left_text">'.htmlspecialchars($m['m_title']).'</div></div>';
                $custom_desk .= '<div title="'.htmlspecialchars($m['m_title']).'" class="bhover left_menu_item royal_custom_btn" onclick="'.$action_cmd.'"><div class="left_menu_icon"><i class="fa '.$m['m_icon'].' leftmenui theme_co"></i></div></div>';
            }
        }
    }
?>
<style>
#mmenul_top { display: none !important; }
.welcome_panel_amir {
    background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.85)), url('<?php echo $user_cover; ?>') no-repeat center center;
    background-size: cover; border-bottom: 2px solid var(--border);
    padding-bottom: 10px; overflow: hidden;
}
.welcome_panel_amir .room_top_bar { display: flex; align-items: center; padding: 8px 10px; border-bottom: 1px solid rgba(255,255,255,0.1); }
.welcome_panel_amir .room_top_bar img { width: 32px; height: 32px; border-radius: 8px; margin-left: 10px; border: 1px solid rgba(255,255,255,0.3); flex-shrink: 0; }
.welcome_panel_amir .room_top_info { display: flex; flex-direction: column; text-align: right; white-space: nowrap; }
.welcome_panel_amir .w_avatar { width: 50px; height: 50px; border-radius: 12px; border: 2px solid rgba(255,255,255,0.8); margin: 10px auto 5px auto; display: block; }

#chat_left_menu .fmenu_item, #chat_left_menu .lmenu_item, #chat_left_menu .main_item, #left_menu_content .left_menu_item {
    background: rgba(128, 128, 128, 0.08) !important; border: 1px solid rgba(128, 128, 128, 0.15) !important;
    border-radius: 8px !important; transition: background 0.3s ease !important;
}
#chat_left_menu .fmenu_item:hover, #chat_left_menu .lmenu_item:hover, #chat_left_menu .main_item:hover, #left_menu_content .left_menu_item:hover { background: rgba(128, 128, 128, 0.15) !important; }
#chat_left_menu .fmenu_arrow { display: none !important; }
#left_menu .welcome_panel_amir .room_top_info, #left_menu .welcome_panel_amir .room_top_bar img, #left_menu .welcome_panel_amir > div > div { display: none; }
#left_menu .welcome_panel_amir:hover .room_top_info, #left_menu .welcome_panel_amir:hover .room_top_bar img, #left_menu .welcome_panel_amir:hover > div > div { display: block; }
</style>

<script data-cfasync="false" type="text/javascript">
$(document).ready(function(){
    var royalHeader = `
    <div class="welcome_panel_amir" dir="rtl">
        <div class="room_top_bar">
            <img class="bshadow" src="<?php echo $room_icon; ?>" />
            <div class="room_top_info">
                <span style="color: rgba(255,255,255,0.7); font-size:11px;">الغرفة الحالية</span>
                <span style="color: #fff; text-shadow: 1px 1px 3px #000; font-size:14px; font-weight:bold;"><?php echo $room_name; ?></span>
            </div>
        </div>
        <div>
            <img class="w_avatar bshadow" src="<?php echo $user_avatar; ?>" />
            <div style="color: #fff; font-size:14px; font-weight:bold; margin-bottom:5px; text-shadow: 1px 1px 3px #000; text-align:center;"><?php echo $greet; ?></div>
            <div style="color: #fff; font-size:16px; font-weight:bold; margin-bottom:4px; text-shadow: 1px 1px 3px #000; text-align:center;"><?php echo $user_name; ?></div>
            <div style="font-size:11px; font-weight:bold; color: #f1f1f1; text-shadow: 1px 1px 3px #000; margin-top:5px; padding: 0 5px; text-align:center;"><?php echo htmlspecialchars($welcome_msg); ?></div>
        </div>
    </div>
    `;

    var dbSettings = <?php echo json_encode($all_btns, JSON_UNESCAPED_UNICODE); ?>;

    function applyRoyalStructure() {
        var mode1 = $('#left_menu #left_menu_content');
        var mode2 = $('#chat_left_menu');
        var mode2_list = $('#left_main_content');
        
        if(mode1.length > 0) {
            if(mode1.find('.welcome_panel_amir').length === 0) mode1.prepend(royalHeader);
            if(mode1.find('.royal_custom_btn').length === 0) mode1.append(`<?php echo $custom_desk; ?>`);
        }
        if(mode2.length > 0) {
            if(mode2.find('.welcome_panel_amir').length === 0) mode2.prepend(royalHeader);
            if(mode2_list.length > 0 && mode2_list.find('.royal_custom_btn').length === 0) mode2_list.append(`<?php echo $custom_mob; ?>`);
        }
        $('#chat_left_menu i.fa, #left_menu_content i.fa').addClass('theme_co');

        dbSettings.forEach(function(btn) {
            if(btn.is_system == "1") {
                var searchClass = '.fa-' + btn.m_icon.replace('fa-', '');
                var elem1 = mode1.find(searchClass).closest('.left_menu_item');
                var elem2 = mode2_list.find(searchClass).closest('.fmenu_item, .lmenu_item');
                
                if(btn.m_status == "0") {
                    if(elem1.length > 0) elem1.hide();
                    if(elem2.length > 0) elem2.hide();
                } else {
                    if(elem1.length > 0) {
                        elem1.show();
                        elem1.attr('title', btn.m_title); 
                    }
                    if(elem2.length > 0) {
                        elem2.show();
                        var txtElem = elem2.find('.fmenu_text, .left_text');
                        if(txtElem.length > 0) txtElem.text(btn.m_title); 
                    }
                }
            }
        });
    }

    setTimeout(applyRoyalStructure, 100);
    $('#head_burger').on('click', function() { setTimeout(applyRoyalStructure, 50); });
});
</script>
<?php } ?>
