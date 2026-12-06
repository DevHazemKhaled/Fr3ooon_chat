<?php
if(!function_exists('gl_hex2rgb')){
    function gl_hex2rgb($hex) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else if (strlen($hex) == 6) {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        } else { return "0, 0, 0"; }
        return "$r, $g, $b";
    }
}

if(function_exists('addonsDetails')){
    $grad_log = addonsDetails('gradient_login');
    if(!empty($grad_log) && $grad_log['custom1'] != '0'){ 
        
        $mode = (int)$grad_log['custom1']; 
        
        $def = [
            'bg_img' => '', 
            'logo_type' => 'img', 'logo_url' => '', 'logo_txt' => 'شات غرامك', 'logo_ico' => 'fa-comments', 'logo_color' => '#ffffff',
            'bg_c1' => '#1e5799', 'bg_c2' => '#2989d8', 'bg_c3' => '#207cca',
            'bx_c1' => '#000000', 'bx_c2' => '#000000', 'bx_c3' => '#000000', 'bx_op' => 20,
            'f_c1' => '#153c6a', 'f_c2' => '#1b5c92', 'f_c3' => '#155389', 
            'box_w' => 500, 'box_h' => 600, 
            'btn_w' => 250, 'btn_radius' => 30, 'logo_w' => 200,
            'btn1_ico' => 'fa-sign-in', 'btn2_ico' => 'fa-user-secret', 'btn3_ico' => 'fa-user-plus', 'btn4_ico' => 'fa-language',
            'f_html' => '', 
            'custom_font' => '', 
            'pos' => [
                'logo' => ['t'=>10, 'l'=>50],
                'txt1' => ['t'=>25, 'l'=>50, 'text'=>'قابل أصدقاء جدد'],
                'txt2' => ['t'=>35, 'l'=>50, 'text'=>'أهلاً وسهلاً بكم في موقعنا الجديد..'],
                'btn1' => ['t'=>50, 'l'=>50, 'text'=>'دخول الأعضاء'], 
                'btn2' => ['t'=>60, 'l'=>50, 'text'=>'دخول الزوار'], 
                'btn3' => ['t'=>70, 'l'=>50, 'text'=>'سجل الآن'], 
                'btn4' => ['t'=>80, 'l'=>50, 'text'=>'تغيير اللغة']  
            ]
        ];
        
        $d = $def;
        if(!empty($grad_log['custom2'])){
            $parsed = json_decode($grad_log['custom2'], true);
            if(is_array($parsed)) { $d = array_replace_recursive($def, $parsed); }
        }
        
        $pos = $d['pos'];
        $op = $d['bx_op'] / 100;
        
        $bg_value = (isset($d['bg_img']) && trim($d['bg_img']) !== '') ? "url('".trim($d['bg_img'])."')" : "linear-gradient(to bottom, {$d['bg_c1']} 0%, {$d['bg_c2']} 50%, {$d['bg_c3']} 100%)";
        
        $rgba1 = "rgba(" . gl_hex2rgb($d['bx_c1']) . ", $op)";
        $rgba2 = "rgba(" . gl_hex2rgb($d['bx_c2']) . ", $op)";
        $rgba3 = "rgba(" . gl_hex2rgb($d['bx_c3']) . ", $op)";
?>
<style>
<?php if(!empty($d['custom_font'])): ?>
@font-face { font-family: 'GL_Custom_Font'; src: url('addons/gradient_login/<?php echo $d['custom_font']; ?>'); }
#login_all, .gl_text_edit, .gl_smart_btn, #menu_main_footer, #custom_dropdown_box input, #custom_dropdown_box select, 
body, html, #header_full, .roomtitle, .roomdesc, #search_chat_room, .fmenu_text, .modal_in, .modal_content, .pad_box, .list_element, input, select, textarea, button, .proitem, .modal_menu_item, .selectboxit-text, .selectboxit-option-anchor { font-family: 'GL_Custom_Font', Tahoma, sans-serif !important; }
<?php endif; ?>

img[src*="background.jpg"], .sys_bg, .back_image, #bg_image, .bg_wrap { display: none !important; opacity: 0 !important; visibility: hidden !important; }

:root {
    --gl-box-w: <?php echo $d['box_w']; ?>px; --gl-box-h: <?php echo $d['box_h']; ?>px;
    --gl-btn-w: <?php echo $d['btn_w']; ?>px; --gl-btn-rad: <?php echo $d['btn_radius']; ?>px;
    --gl-logo-w: <?php echo $d['logo_w']; ?>px; --gl-logo-c: <?php echo $d['logo_color']; ?>;
    
    --gl-bg-main: <?php echo $bg_value; ?>;
    --gl-bg-box: linear-gradient(to bottom, <?php echo $rgba1; ?> 0%, <?php echo $rgba2; ?> 50%, <?php echo $rgba3; ?> 100%);
    --gl-bg-foot: linear-gradient(to bottom, <?php echo $d['f_c1']; ?> 0%, <?php echo $d['f_c2']; ?> 50%, <?php echo $d['f_c3']; ?> 100%);
}

body, html { overflow-x: hidden !important; max-width: 100vw !important; }
#login_wrap, .back_login, #intro_top { overflow-x: hidden !important; min-height: 100vh; }

body, html, #intro_top, #login_wrap, .back_login { background-color: <?php echo $d['bg_c2']; ?> !important; background-image: var(--gl-bg-main) !important; background-size: cover !important; background-position: center !important; background-attachment: fixed !important; background-repeat: no-repeat !important; }

/* ==========================================================
   🚀 سحر اللوبي العميق 🚀 
========================================================== */

/* تدمير خلفية بوم شات الصلبة المزعجة */
body #page_content, body #page_global, body .page_indata, body #page_wrapper, body .page_element { 
    background: transparent !important; 
    background-color: transparent !important; 
    box-shadow: none !important; 
    border: none !important; 
}

/* 🚀 الهيدر العلوي المحدث (يعتمد على الخلفية الرئيسية بشكل مدمج) 🚀 */
body #header_full, body .bhead, body .out_head, body #wrap_full_header, body #main_header { 
    background-image: var(--gl-bg-main) !important; 
    background-color: transparent !important; 
    background-size: cover !important; 
    background-position: center !important; 
    background-attachment: fixed !important; /* يجعل الهيدر جزءاً لا يتجزأ من الخلفية */
    border: none !important; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.3) !important; 
}
body .head_logo { display: flex !important; align-items: center !important; justify-content: flex-start !important; height: 100% !important; padding-right: 15px !important; }

/* تصميم الغرف الزجاجي بقوة مضاعفة */
body #container_rooms { background: transparent !important; }
body .room_element, body .room_elem, body .blisting { 
    background-image: var(--gl-bg-box) !important; 
    background-color: transparent !important;
    backdrop-filter: blur(8px) !important; 
    border-radius: var(--gl-btn-rad) !important; 
    border: 1px solid rgba(255, 255, 255, 0.2) !important; 
    margin-bottom: 12px !important; 
    color: #fff !important; 
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15) !important;
}
body .room_element:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.4) !important; background-color: rgba(255,255,255,0.15) !important; }

body .roomtitle { color: #fff !important; font-size: 16px !important; font-weight: bold !important; text-shadow: 1px 1px 3px rgba(0,0,0,0.6) !important; }
body .roomdesc, body .sub_text { color: rgba(255,255,255,0.8) !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.4) !important; }
body .room_count { color: #fff !important; font-weight: bold !important; }
body .room_tag { filter: drop-shadow(1px 1px 2px rgba(0,0,0,0.5)) !important; } 

/* صندوق البحث الخرافي (تدمير الخلفية الصلبة) */
body .lobby_control, body #room_filter, body .room_filters, body .room_search { 
    background: transparent !important; 
    background-color: transparent !important; 
    border: none !important; 
    box-shadow: none !important; 
}
body #search_chat_room { 
    background-color: rgba(255, 255, 255, 0.15) !important; 
    background-image: var(--gl-bg-box) !important; 
    border: 1px solid rgba(255, 255, 255, 0.3) !important; 
    color: #fff !important; 
    border-radius: var(--gl-btn-rad) !important; 
    padding: 12px 20px !important; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    width: 100% !important;
    box-sizing: border-box !important;
    outline: none !important;
}
body #search_chat_room::placeholder { color: rgba(255, 255, 255, 0.7) !important; }

/* القائمة المنسدلة للبروفايل */
#page_main_menu, .back_menu, .sysmenu { 
    background-image: var(--gl-bg-box) !important; 
    background-color: transparent !important;
    backdrop-filter: blur(10px) !important; 
    border: 1px solid rgba(255,255,255,0.2) !important; 
    border-radius: 15px !important; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.4) !important;
}
.fmenu_item { border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
.fmenu_item:last-child { border-bottom: none !important; }
.fmenu_text, .fmenu_icon { color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important; }
.fmenu_item:hover { background: rgba(255,255,255,0.1) !important; border-radius: 10px !important; }

/* الفوتر وتسجيل الدخول */
#main_footer, .foot { background: var(--gl-bg-foot) !important; background-color: <?php echo $d['f_c2']; ?> !important; background-image: var(--gl-bg-foot) !important; border: none !important; box-shadow: 0 -5px 15px rgba(0,0,0,0.2) !important; }
#menu_main_footer li, #menu_main_footer a { color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); }

#login_all { position: relative !important; min-height: var(--gl-box-h) !important; width: 95% !important; max-width: var(--gl-box-w) !important; margin: 20px auto !important; padding:0 !important; background-image: var(--gl-bg-box) !important; backdrop-filter: blur(8px) !important; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
#intro_buttons_wrap { position: relative; width: 100%; height: 100%; min-height: var(--gl-box-h); }
.gl_free_element { position: absolute !important; transform: translate(-50%, -50%) !important; white-space: nowrap; z-index: 10; }
#gl_el_logo img { width: var(--gl-logo-w) !important; transition: 0.1s; }
.gl_text_logo { font-size: var(--gl-logo-w) !important; color: var(--gl-logo-c) !important; font-weight: bold; text-shadow: 2px 2px 5px rgba(0,0,0,0.5); display: flex; align-items: center; gap: 10px; }
.gl_smart_btn { background: rgba(255, 255, 255, 0.1) !important; border: 1px solid rgba(255, 255, 255, 0.3) !important; color: #ffffff !important; border-radius: var(--gl-btn-rad) !important; width: var(--gl-btn-w) !important; max-width: 90vw !important; padding: 12px 20px !important; font-size: 14px !important; font-weight: bold !important; box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important; text-align: center; cursor: pointer; backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; gap: 8px; }
.gl_smart_btn:hover { background: rgba(255, 255, 255, 0.25) !important; }
.gl_text_edit { color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.8); text-align: center; }

/* ==========================================================
   🚀 تعميم التدرج الزجاجي على لوحات اللوبي والبروفايل 🚀
========================================================== */
body .modal_in, body .back_modal, body .small_modal_in, body .large_modal_in, body .over_modal_in, body .modal_pad {
    background-image: var(--gl-bg-box) !important;
    background-color: transparent !important;
    backdrop-filter: blur(15px) !important;
    border-radius: 20px !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important;
}

body .modal_content, body .modal_zone, body .pad_box, body .profile_top, body .profile_bottom, body .box_body, body .tab_zone, body .setting_element, body .back_box, body .list_element, body .add_shadow, body .pdetails, body .bback, body .ulist_item, body .pstylewrap, body .pstyletop, body .pstylemenu, body .pstylecontent, body .profile_background, body .float_content, body .float_section, body .pro_top, body .bborder, body .tpad0, body .bpad0 {
    background: transparent !important; background-color: transparent !important; border-color: rgba(255,255,255,0.1) !important; box-shadow: none !important;
}

body .modal_in, body .modal_in p, body .modal_in span, body .modal_in div, body .modal_in label, body .modal_in h3, body .modal_in .text_small, body .list_element, body .pro_name, body .globname, body .proitem, body .fmenu_text, body .modal_top_item i, body .label {
    color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important;
}

body .tab_menu, body .pro_menu_wrap .modal_menu { border-bottom: 1px solid rgba(255,255,255,0.2) !important; background: transparent !important; }
body .tab_menu .tab_item, body .modal_menu_item { background: transparent !important; color: rgba(255,255,255,0.7) !important; border: none !important; padding: 10px 15px !important; }
body .tab_menu .tab_selected, body .modal_selected { background: rgba(255,255,255,0.2) !important; color: #fff !important; border-radius: 10px 10px 0 0 !important; font-weight: bold !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.8) !important; }

body .fmenu_item, body .proitem, body .blisting, body .mmenu_item {
    border-bottom: 1px solid rgba(255,255,255,0.1) !important; transition: background 0.3s ease !important; border-radius: 8px !important; margin-bottom: 4px !important; padding: 10px !important;
}
body .fmenu_item:hover, body .proitem:hover, body .mmenu_item:hover { background: rgba(255,255,255,0.15) !important; cursor: pointer; }
body .fmenu_item:last-child, body .proitem:last-child { border-bottom: none !important; }

/* 🌟 سحر القوائم المنسدلة (تاريخ الميلاد وغيرها) SelectBoxIt 🌟 */
body .selectboxit-btn {
    background: rgba(255,255,255,0.15) !important; border: 1px solid rgba(255,255,255,0.3) !important; color: #fff !important;
    border-radius: var(--gl-btn-rad) !important; height: 45px !important; display: flex !important; align-items: center !important; box-shadow: 0 4px 10px rgba(0,0,0,0.1) !important;
}
body .selectboxit-text { color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important; max-width: 100% !important; }
body .selectboxit-options {
    background-image: var(--gl-bg-box) !important; background-color: transparent !important; backdrop-filter: blur(15px) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important; border-radius: 15px !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important;
}
body .selectboxit-option { border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
body .selectboxit-option-last { border-bottom: none !important; }
body .selectboxit-option .selectboxit-option-anchor { color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important; }
body .selectboxit-option:hover, body .selectboxit-option.selectboxit-selected { background: rgba(255,255,255,0.2) !important; border-radius: 8px !important; }

body .modal_in input, body .modal_in textarea, body .search_bar input, #custom_dropdown_box input {
    background: rgba(255,255,255,0.15) !important; border: 1px solid rgba(255,255,255,0.3) !important; color: #fff !important; border-radius: var(--gl-btn-rad) !important; padding: 12px 20px !important; width: 100% !important; margin-bottom: 15px !important; box-sizing: border-box !important; outline: none !important;
}
body .modal_in input::placeholder, #custom_dropdown_box input::placeholder { color: rgba(255,255,255,0.6) !important; }

body .modal_in .theme_btn, body .modal_in .ok_btn, body .modal_in .cancel_btn, body .modal_in .default_btn, body .profile_info_box, #custom_dropdown_box .theme_btn, #custom_dropdown_box button.large_button {
    background: rgba(255, 255, 255, 0.1) !important; border: 1px solid rgba(255, 255, 255, 0.3) !important; color: #ffffff !important; border-radius: var(--gl-btn-rad) !important; width: 100% !important; padding: 12px 20px !important; font-size: 14px !important; font-weight: bold !important; box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important; text-align: center; cursor: pointer; backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.3s; margin-top: 10px; box-sizing: border-box !important;
}
body .modal_in .theme_btn:hover, body .modal_in .ok_btn:hover, body .profile_info_box:hover, #custom_dropdown_box .theme_btn:hover, #custom_dropdown_box button.large_button:hover { background: rgba(255, 255, 255, 0.25) !important; }

body .modal_close { background: rgba(0,0,0,0.5) !important; color: #fff !important; border-radius: 50% !important; border: 1px solid rgba(255,255,255,0.2) !important; transition: 0.3s; }
body .modal_close:hover { background: #ff4757 !important; border-color: #ff4757 !important; }

#custom_dropdown_box { display:none; padding: 25px; border-radius: 20px; z-index: 20; position:relative; }
#custom_dropdown_box select { background: rgba(255,255,255,0.15) !important; border: 1px solid rgba(255,255,255,0.3) !important; color: #fff !important; border-radius: var(--gl-btn-rad) !important; padding: 12px 20px !important; width: 100% !important; margin-bottom: 15px !important; box-sizing: border-box !important; outline: none !important; }
#custom_dropdown_box select option { background: rgba(0,0,0,0.8) !important; color: #fff !important; }
.date_form { display: flex !important; gap: 8px !important; width: 100% !important; }
.date_col { flex: 1 !important; float: none !important; width: auto !important; }
.date_col select { margin-bottom: 0 !important; }
#custom_dropdown_box .modal_title { color: #fff !important; font-size: 18px !important; font-weight: bold; margin-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px; text-align: center; }
#custom_dropdown_box .modal_close { display: none !important; }
.back_action_btn { display: inline-block; padding: 6px 15px; background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.2); border-radius: 20px; color: #fff; margin-bottom: 20px; font-size: 12px; font-weight: bold; cursor: pointer; }

<?php if($mode == 2): ?>
.drag-handle { display: inline-block; background: rgba(0,0,0,0.5); color: #4CAF50; padding: 5px 8px; border-radius: 50%; margin-left: 10px; cursor: grab; font-size: 12px; }
.gl_text_edit, #menu_main_footer a, #menu_main_footer span { outline: none; padding: 2px 5px; min-width: 30px; display: inline-block; border-radius: 5px; }
.gl_text_edit:focus, #menu_main_footer a:focus, #menu_main_footer span:focus { border: 1px dashed #4CAF50; background: rgba(0,0,0,0.5); }
.gl_free_element { touch-action: none; }
.tb-details { background: rgba(255,255,255,0.1); padding: 10px; border-radius: 8px; margin-bottom: 8px; }
.tb-details summary { font-weight: bold; color: #4CAF50; cursor: pointer; outline: none; font-size: 13px; }
.tb-group { margin-top: 10px; border-top: 1px dashed rgba(255,255,255,0.2); padding-top: 10px; }
<?php endif; ?>
</style>

<script data-cfasync="false">
$(document).ready(function() {
    
    var isLogin = $('#login_all').length > 0;
    
    // ==========================================
    // 🚀 تطبيق الشعار المخصص (بالقوة) في اللوبي 🚀
    // ==========================================
    if (!isLogin) {
        var logoContentLobby = '';
        <?php if($d['logo_type'] === 'text'): ?>
            logoContentLobby = `<div class="gl_text_logo" style="font-size: 22px !important; text-shadow:none;"><i class="fa <?php echo $d['logo_ico']; ?>"></i> <span style="margin-right:8px;"><?php echo $d['logo_txt']; ?></span></div>`;
        <?php else: ?>
            <?php if(!empty($d['logo_url'])): ?>
                logoContentLobby = `<img src="<?php echo $d['logo_url']; ?>" style="max-height: 45px !important; width: auto !important;">`;
            <?php endif; ?>
        <?php endif; ?>
        
        if (logoContentLobby !== '') {
            setInterval(function() {
                if ($('#main_logo').length > 0) {
                    $('.head_logo').empty().append(logoContentLobby);                 }             }, 500);$('.head_logo').empty().append(logoContentLobby);
        }
    }

    // ==========================================
    // 🚀 أكواد صفحة الدخول والمحرر المباشر 🚀
    // ==========================================
    if (isLogin) {
        
        $('#login_all').empty();
        
        <?php if(!empty($d['f_html'])): ?>
        var fHtml = <?php echo json_encode($d['f_html']); ?>;
        if(fHtml && fHtml.trim() !== '') {
            if ($('#menu_main_footer ul').length > 0) { $('#menu_main_footer ul').html(fHtml); } 
            else { $('#main_footer').html('<div id="menu_main_footer"><ul>' + fHtml + '</ul></div>'); }
        }
        <?php endif; ?>

        var pLogo = <?php echo json_encode($pos['logo']); ?>;
        var pTxt1 = <?php echo json_encode($pos['txt1']); ?>;
        var pTxt2 = <?php echo json_encode($pos['txt2']); ?>;
        var pBtn1 = <?php echo json_encode($pos['btn1']); ?>;
        var pBtn2 = <?php echo json_encode($pos['btn2']); ?>;
        var pBtn3 = <?php echo json_encode($pos['btn3']); ?>;
        var pBtn4 = <?php echo json_encode($pos['btn4']); ?>;
        
        var mode = <?php echo $mode; ?>;
        var dragIcon = (mode === 2) ? '<div class="drag-handle"><i class="fa fa-arrows"></i></div>' : '';
        var editable = (mode === 2) ? 'contenteditable="true"' : '';

        var logoContentLogin = '';
        if('<?php echo $d['logo_type']; ?>' === 'text') {
            logoContentLogin = `<div class="gl_text_logo"><i class="fa ${$('#live_logo_ico').val()}" id="live_logo_ico_preview"></i> <span class="gl_text_edit" ${editable} id="live_logo_txt_preview"><?php echo $d['logo_txt']; ?></span></div>`;
        } else {
            var logoSrc = '<?php echo !empty($d['logo_url']) ?$d['logo_url'] : '../../../default_images/logo.png'; ?>';
            logoContentLogin = `<img src="${logoSrc}" id="live_logo_img_preview">`;
        }

        var elements = `
            <div id="gl_el_logo" class="gl_free_element" style="top:${pLogo.t}%; left:${pLogo.l}%;">
                ${dragIcon} <div style="display:inline-block;" id="logo_container">${logoContentLogin}</div>
            </div>
            <div id="gl_el_txt1" class="gl_free_element" style="top:${pTxt1.t}%; left:${pTxt1.l}%;">
                ${dragIcon} <div class="gl_text_edit" ${editable} style="font-size:22px; font-weight:bold;">${pTxt1.text}</div>
            </div>
            <div id="gl_el_txt2" class="gl_free_element" style="top:${pTxt2.t}%; left:${pTxt2.l}%;">
                ${dragIcon} <div class="gl_text_edit" ${editable} style="font-size:14px;">${pTxt2.text}</div>
            </div>
            <button id="gl_el_btn1" class="gl_free_element gl_smart_btn" style="top:${pBtn1.t}%; left:${pBtn1.l}%;" onclick="getLogin();">
                ${dragIcon} <i class="fa <?php echo $d['btn1_ico']; ?>" id="ic_btn1"></i> <span class="gl_text_edit" ${editable}>${pBtn1.text}</span>
            </button>
            <button id="gl_el_btn2" class="gl_free_element gl_smart_btn" style="top:${pBtn2.t}%; left:${pBtn2.l}%;" onclick="openGuestPanel();">
                ${dragIcon} <i class="fa <?php echo $d['btn2_ico']; ?>" id="ic_btn2"></i> <span class="gl_text_edit" ${editable}>${pBtn2.text}</span>
            </button>
            <button id="gl_el_btn3" class="gl_free_element gl_smart_btn" style="top:${pBtn3.t}%; left:${pBtn3.l}%;" onclick="getRegistration();">
                ${dragIcon} <i class="fa <?php echo $d['btn3_ico']; ?>" id="ic_btn3"></i> <span class="gl_text_edit" ${editable}>${pBtn3.text}</span>
            </button>
            <button id="gl_el_btn4" class="gl_free_element gl_smart_btn" style="top:${pBtn4.t}%; left:${pBtn4.l}%;" onclick="getLanguage();">
                ${dragIcon} <i class="fa <?php echo $d['btn4_ico']; ?>" id="ic_btn4"></i> <span class="gl_text_edit" ${editable}>${pBtn4.text}</span>
            </button>
        `;
        
        var wrapper = $('<div id="intro_buttons_wrap"></div>').append(elements);
        var dropdown = $('<div id="custom_dropdown_box"></div>');
        $('#login_all').append(wrapper).append(dropdown);

        window.openGuestPanel = function() {
            if (typeof guestLogin === 'function') { guestLogin(); }
            else if (typeof getGuestLogin === 'function') { getGuestLogin(); }
            else if (typeof getGuest === 'function') { getGuest(); }
            else { boomLoad('system/box/guest_login.php'); }
        };

        var originalBoomLoad = window.boomLoad;
        window.boomLoad = function(url, data) {
            if ($('#intro_buttons_wrap').is(':visible')) {
                $('#intro_buttons_wrap').animate({opacity: 0, height: 'toggle'}, 300, function() {
                    $('#custom_dropdown_box').show().html('<div class="centered_element pad20"><i class="fa fa-circle-notch fa-spin fa-2x" style="color:#fff;"></i></div>');
                });
            }
            if(typeof originalBoomLoad === 'function') { originalBoomLoad(url, data); }
        };
        
        var originalShowModal = window.showModal;
        window.showModal = function(content, width, type) {
            var backBtn = '<div onclick="closeDropdownMenu();" class="back_action_btn"><i class="fa fa-arrow-right" style="margin-left:8px;"></i> رجوع</div>';
            var safeContent = content;
            if(typeof content === 'string') { safeContent = content.replace(/pad20/g, '').replace(/pad15/g, ''); }
            
            if ($('#intro_buttons_wrap').is(':visible')) {
                $('#intro_buttons_wrap').animate({opacity: 0, height: 'toggle'}, 300, function() {
                    $('#custom_dropdown_box').hide().html(backBtn + safeContent).fadeIn(400);
                });
            } else { $('#custom_dropdown_box').hide().html(backBtn + safeContent).fadeIn(400); }
        };
        
        window.closeDropdownMenu = function() {
            $('#custom_dropdown_box').fadeOut(300, function(){ $(this).empty();$('#intro_buttons_wrap').animate({opacity: 1, height: 'toggle'}, 300); });
        };

        <?php if($mode == 2): ?>$('#menu_main_footer a, #menu_main_footer span').attr('contenteditable', 'true').addClass('gl_text_edit');
        function makeDraggable(elmnt, handle) {
            var startTopPercent = 0, startLeftPercent = 0, startMouseX = 0, startMouseY = 0;
            handle.addEventListener('mousedown', dragStart); handle.addEventListener('touchstart', dragStart, {passive: false});
            function dragStart(e) {
                if (e.target.hasAttribute('contenteditable')) return; 
                e.stopPropagation(); if(e.cancelable) e.preventDefault();
                $('.gl_free_element').css('z-index', 10); elmnt.style.zIndex = 100; handle.style.cursor = 'grabbing';
                startTopPercent = parseFloat(elmnt.style.top); startLeftPercent = parseFloat(elmnt.style.left);
                if (e.type === 'touchstart') {
                    startMouseX = e.touches[0].clientX; startMouseY = e.touches[0].clientY;
                    document.addEventListener('touchend', dragEnd); document.addEventListener('touchmove', dragMove, {passive: false});
                } else {
                    startMouseX = e.clientX; startMouseY = e.clientY; document.onmouseup = dragEnd; document.onmousemove = dragMove;
                }
            }
            function dragMove(e) {
                e.stopPropagation(); if(e.cancelable) e.preventDefault();
                var currentX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
                var currentY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
                var deltaX = currentX - startMouseX; var deltaY = currentY - startMouseY;
                var parent = elmnt.parentElement;
                elmnt.style.left = (startLeftPercent + (deltaX / parent.offsetWidth * 100)) + "%"; 
                elmnt.style.top = (startTopPercent + (deltaY / parent.offsetHeight * 100)) + "%";
            }
            function dragEnd() {
                handle.style.cursor = 'grab'; document.onmouseup = null; document.onmousemove = null;
                document.removeEventListener('touchend', dragEnd); document.removeEventListener('touchmove', dragMove);
            }
        }
        $('.gl_free_element').each(function() { var handle = this.querySelector('.drag-handle') || this; makeDraggable(this, handle); });

        var toolbar = `
        <div id="live_toolbar_wrap" style="position:fixed; top:10px; left:10px; width:300px; max-width:90vw; background:rgba(0,0,0,0.9); backdrop-filter:blur(10px); color:#fff; border-radius:15px; z-index:999999; box-shadow:0 10px 30px rgba(0,0,0,0.5); direction:rtl; text-align:right;">
            <div style="padding:15px; background:rgba(255,255,255,0.1); display:flex; justify-content:space-between; align-items:center; border-radius:15px 15px 0 0;">
                <i id="tb_drag_handle" class="fa fa-arrows" style="cursor:move; color:#fff; font-size:16px; padding:5px;"></i>
                <span style="color:#4CAF50; font-weight:bold;"><i class="fa fa-magic"></i> المحرر الشامل</span>
                <i onclick="$('#live_builder_content').slideToggle(); $(this).toggleClass('fa-chevron-up fa-chevron-down');" class="fa fa-chevron-up" style="cursor:pointer; padding:5px;"></i>
            </div>
            <div id="live_builder_content" style="padding:10px; max-height:60vh; overflow-y:auto;">
                
                <details class="tb-details">
                    <summary>🎨 الخلفيات والفوتر</summary>
                    <div class="tb-group">
                        <label style="font-size:11px;">صورة خلفية (يلغي التدرج):</label>
                        <input type="text" id="live_bg_img" value="${'<?php echo $d['bg_img']; ?>'}" style="width:100%; margin-bottom:10px; padding:5px;">
                        <label style="font-size:11px;">تدرج الخلفية:</label>
                        <div style="display:flex; gap:5px; margin-bottom:10px;"><input type="color" id="l_bg_c1" value="${'<?php echo $d['bg_c1']; ?>'}"><input type="color" id="l_bg_c2" value="${'<?php echo $d['bg_c2']; ?>'}"><input type="color" id="l_bg_c3" value="${'<?php echo $d['bg_c3']; ?>'}"></div>
                        <label style="font-size:11px;">تدرج الفوتر والهيدر:</label>
                        <div style="display:flex; gap:5px;"><input type="color" id="l_f_c1" value="${'<?php echo $d['f_c1']; ?>'}"><input type="color" id="l_f_c2" value="${'<?php echo $d['f_c2']; ?>'}"><input type="color" id="l_f_c3" value="${'<?php echo $d['f_c3']; ?>'}"></div>
                    </div>
                </details>

                <details class="tb-details">
                    <summary>🕋 اللوحة والغرف</summary>
                    <div class="tb-group">
                        <label style="font-size:11px;">تدرج حاوية الدخول والغرف:</label>
                        <div style="display:flex; gap:5px; margin-bottom:5px;"><input type="color" id="l_bx_c1" value="${'<?php echo $d['bx_c1']; ?>'}"><input type="color" id="l_bx_c2" value="${'<?php echo $d['bx_c2']; ?>'}"><input type="color" id="l_bx_c3" value="${'<?php echo $d['bx_c3']; ?>'}"></div>
                        <label style="font-size:11px;">شفافية الحاويات:</label><input type="range" id="live_bx_op" min="0" max="100" value="${'<?php echo $d['bx_op']; ?>'}" style="width:100%; margin-bottom:10px;">
                        <label style="font-size:11px;">العرض:</label><input type="range" id="live_box_w" min="250" max="800" value="${'<?php echo $d['box_w']; ?>'}" style="width:100%; margin-bottom:10px;">
                        <label style="font-size:11px;">الارتفاع:</label><input type="range" id="live_box_h" min="200" max="1000" value="${'<?php echo $d['box_h']; ?>'}" style="width:100%; margin-bottom:10px;">
                    </div>
                </details>

                <details class="tb-details">
                    <summary>✍️ الشعار (Logo)</summary>
                    <div class="tb-group">
                        <select id="live_logo_type" style="width:100%; margin-bottom:10px; padding:5px;">
                            <option value="img" ${'<?php echo $d['logo_type'] == 'img' ? 'selected' : ''; ?>'}>صورة</option>
                            <option value="text" ${'<?php echo $d['logo_type'] == 'text' ? 'selected' : ''; ?>'}>نص وأيقونة</option>
                        </select>
                        <div id="logo_img_inputs" style="display:${'<?php echo $d['logo_type'] == 'img' ? 'block' : 'none'; ?>'};">
                            <input type="text" id="live_logo_url" value="${'<?php echo $d['logo_url']; ?>'}" placeholder="رابط الصورة" style="width:100%; margin-bottom:10px; padding:5px;">
                        </div>
                        <div id="logo_text_inputs" style="display:${'<?php echo $d['logo_type'] == 'text' ? 'block' : 'none'; ?>'};">
                            <input type="text" id="live_logo_ico" value="${'<?php echo $d['logo_ico']; ?>'}" placeholder="أيقونة (fa-heart)" style="width:100%; margin-bottom:5px; padding:5px;">
                            <label style="font-size:11px;">لون النص:</label><input type="color" id="live_logo_c" value="${'<?php echo $d['logo_color']; ?>'}" style="margin-bottom:10px;">
                        </div>
                        <label style="font-size:11px;">حجم الشعار:</label><input type="range" id="live_logo_w" min="20" max="400" value="${'<?php echo $d['logo_w']; ?>'}" style="width:100%;">
                    </div>
                </details>

                <details class="tb-details">
                    <summary>🔘 أيقونات الأزرار</summary>
                    <div class="tb-group">
                        <label style="font-size:11px;">عرض الأزرار:</label><input type="range" id="live_btn_w" min="100" max="450" value="${'<?php echo $d['btn_w']; ?>'}" style="width:100%; margin-bottom:5px;">
                        <label style="font-size:11px;">زوايا الأزرار وصندوق البحث:</label><input type="range" id="live_btn_radius" min="0" max="40" value="${'<?php echo $d['btn_radius']; ?>'}" style="width:100%; margin-bottom:15px;">
                        <input type="text" id="l_btn1_ico" value="${'<?php echo $d['btn1_ico']; ?>'}" placeholder="أيقونة الزر 1" style="width:100%; margin-bottom:5px; padding:5px;">
                        <input type="text" id="l_btn2_ico" value="${'<?php echo $d['btn2_ico']; ?>'}" placeholder="أيقونة الزر 2" style="width:100%; margin-bottom:5px; padding:5px;">
                        <input type="text" id="l_btn3_ico" value="${'<?php echo $d['btn3_ico']; ?>'}" placeholder="أيقونة الزر 3" style="width:100%; margin-bottom:5px; padding:5px;">
                        <input type="text" id="l_btn4_ico" value="${'<?php echo $d['btn4_ico']; ?>'}" placeholder="أيقونة الزر 4" style="width:100%; margin-bottom:5px; padding:5px;">
                    </div>
                </details>

                <button onclick="downloadDesignFile()" style="width:100%; padding:12px; background:#2196F3; color:#fff; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;"><i class="fa fa-download"></i> تحميل التصميم 💾</button>
            </div>
        </div>`;
        $('body').append(toolbar);

        var tbWrapper = document.getElementById('live_toolbar_wrap');
        var tbHandle = document.getElementById('tb_drag_handle');
        var tbX = 0, tbY = 0, tbStartX = 0, tbStartY = 0;
        tbHandle.onmousedown = startTbDrag; tbHandle.ontouchstart = startTbDrag;

        function startTbDrag(e) {
            e.preventDefault();
            if (e.type === 'touchstart') { tbStartX = e.touches[0].clientX; tbStartY = e.touches[0].clientY; document.addEventListener('touchend', endTbDrag); document.addEventListener('touchmove', doTbDrag, {passive: false}); } 
            else { tbStartX = e.clientX; tbStartY = e.clientY; document.onmouseup = endTbDrag; document.onmousemove = doTbDrag; }
        }
        function doTbDrag(e) {
            e.preventDefault(); var currX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX; var currY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
            tbX = tbStartX - currX; tbY = tbStartY - currY; tbStartX = currX; tbStartY = currY;
            tbWrapper.style.top = (tbWrapper.offsetTop - tbY) + "px"; tbWrapper.style.left = (tbWrapper.offsetLeft - tbX) + "px";
        }
        function endTbDrag() { document.onmouseup = null; document.onmousemove = null; document.removeEventListener('touchend', endTbDrag); document.removeEventListener('touchmove', doTbDrag); }

        $('#live_logo_type').on('change', function(){
            if(this.value === 'text') {
                $('#logo_img_inputs').hide(); $('#logo_text_inputs').show();
                $('#logo_container').html(`<div class="gl_text_logo"><i class="fa ${$('#live_logo_ico').val()}" id="live_logo_ico_preview"></i> <span class="gl_text_edit" contenteditable="true" id="live_logo_txt_preview">${'<?php echo $d['logo_txt']; ?>'}</span></div>`);
            } else {
                $('#logo_text_inputs').hide(); $('#logo_img_inputs').show();
                var src = $('#live_logo_url').val() || '../../../default_images/logo.png';
                $('#logo_container').html(`<img src="${src}" id="live_logo_img_preview">`);
            }
        });

        $('#live_toolbar_wrap input').on('input', function() {
            if(this.id === 'live_btn_w') document.documentElement.style.setProperty('--gl-btn-w', this.value + 'px');
            if(this.id === 'live_btn_radius') document.documentElement.style.setProperty('--gl-btn-rad', this.value + 'px');
            if(this.id === 'live_box_w') document.documentElement.style.setProperty('--gl-box-w', this.value + 'px');
            if(this.id === 'live_box_h') document.documentElement.style.setProperty('--gl-box-h', this.value + 'px'); 
            if(this.id === 'live_logo_w') document.documentElement.style.setProperty('--gl-logo-w', this.value + 'px');
            if(this.id === 'live_logo_c') document.documentElement.style.setProperty('--gl-logo-c', this.value);
            
            if(this.id === 'live_bg_img' || this.id.includes('l_bg_')) {
                if($('#live_bg_img').val().trim() !== '') {
                    document.documentElement.style.setProperty('--gl-bg-main', 'url('+$('#live_bg_img').val().trim()+')');
                } else { 
                    document.documentElement.style.setProperty('--gl-bg-main', 'linear-gradient(to bottom, '+$('#l_bg_c1').val()+' 0%, '+$('#l_bg_c2').val()+' 50\%, '+$('#l_bg_c3').val()+' 100%)'); 
                }
            }

            if(this.id.includes('l_bx_') || this.id === 'live_bx_op') {
                function hex2rgba(hex, alpha) { var r = parseInt(hex.slice(1, 3), 16), g = parseInt(hex.slice(3, 5), 16), b = parseInt(hex.slice(5, 7), 16); return 'rgba(' + r + ', ' + g + ', ' + b + ', ' + (alpha/100) + ')'; }
                var op = $('#live_bx_op').val(); var bx1 = hex2rgba($('#l_bx_c1').val(), op), bx2 = hex2rgba($('#l_bx_c2').val(), op), bx3 = hex2rgba($('#l_bx_c3').val(), op);
                document.documentElement.style.setProperty('--gl-bg-box', 'linear-gradient(to bottom, '+bx1+' 0%, '+bx2+' 50%, '+bx3+' 100%)');
            }

            if(this.id.includes('l_f_')) {
                document.documentElement.style.setProperty('--gl-bg-foot', 'linear-gradient(to bottom, '+$('#l_f_c1').val()+' 0%, '+$('#l_f_c2').val()+' 50\%, '+$('#l_f_c3').val()+' 100%)');
            }

            if(this.id === 'live_logo_url') { $('#live_logo_img_preview').attr('src', this.value.trim() || '../../../default_images/logo.png'); }
            if(this.id === 'live_logo_ico') { $('#live_logo_ico_preview').attr('class', 'fa ' + this.value); }
            if(this.id === 'l_btn1_ico') $('#ic_btn1').attr('class', 'fa ' + this.value);
            if(this.id === 'l_btn2_ico') $('#ic_btn2').attr('class', 'fa ' + this.value);
            if(this.id === 'l_btn3_ico') $('#ic_btn3').attr('class', 'fa ' + this.value);
            if(this.id === 'l_btn4_ico') $('#ic_btn4').attr('class', 'fa ' + this.value);
        });

        window.downloadDesignFile = function() {
            var cloneFooter = $('#menu_main_footer ul').clone();
            cloneFooter.find('[contenteditable]').removeAttr('contenteditable').removeClass('gl_text_edit');
            var fHTML = cloneFooter.html();

            var layoutData = {
                bg_img: $('#live_bg_img').val().trim(), 
                logo_url: $('#live_logo_url').val().trim(), 
                logo_type: $('#live_logo_type').val(), logo_ico: $('#live_logo_ico').val(), logo_color: $('#live_logo_c').val(), logo_txt: $('#live_logo_txt_preview').text() || 'شات غرامك',
                bg_c1: $('#l_bg_c1').val(), bg_c2: $('#l_bg_c2').val(), bg_c3: $('#l_bg_c3').val(),
                bx_c1: $('#l_bx_c1').val(), bx_c2: $('#l_bx_c2').val(), bx_c3: $('#l_bx_c3').val(), bx_op: $('#live_bx_op').val(),
                f_c1: $('#l_f_c1').val(), f_c2: $('#l_f_c2').val(), f_c3: $('#l_f_c3').val(),
                box_w: $('#live_box_w').val(), box_h: $('#live_box_h').val(), btn_w: $('#live_btn_w').val(), btn_radius: $('#live_btn_radius').val(), logo_w: $('#live_logo_w').val(),
                btn1_ico: $('#l_btn1_ico').val(), btn2_ico: $('#l_btn2_ico').val(), btn3_ico: $('#l_btn3_ico').val(), btn4_ico: $('#l_btn4_ico').val(),
                f_html: fHTML,
                pos: {
                    logo: { t: parseFloat($('#gl_el_logo')[0].style.top), l: parseFloat($('#gl_el_logo')[0].style.left) },
                    txt1: { t: parseFloat($('#gl_el_txt1')[0].style.top), l: parseFloat($('#gl_el_txt1')[0].style.left), text: $('#gl_el_txt1 .gl_text_edit').text() },
                    txt2: { t: parseFloat($('#gl_el_txt2')[0].style.top), l: parseFloat($('#gl_el_txt2')[0].style.left), text: $('#gl_el_txt2 .gl_text_edit').text() },
                    btn1: { t: parseFloat($('#gl_el_btn1')[0].style.top), l: parseFloat($('#gl_el_btn1')[0].style.left), text: $('#gl_el_btn1 .gl_text_edit').text() },
                    btn2: { t: parseFloat($('#gl_el_btn2')[0].style.top), l: parseFloat($('#gl_el_btn2')[0].style.left), text: $('#gl_el_btn2 .gl_text_edit').text() },
                    btn3: { t: parseFloat($('#gl_el_btn3')[0].style.top), l: parseFloat($('#gl_el_btn3')[0].style.left), text: $('#gl_el_btn3 .gl_text_edit').text() },
                    btn4: { t: parseFloat($('#gl_el_btn4')[0].style.top), l: parseFloat($('#gl_el_btn4')[0].style.left), text: $('#gl_el_btn4 .gl_text_edit').text() }
                }
            };
            
            var dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(layoutData));
            var downloadNode = document.createElement('a');
            downloadNode.setAttribute("href", dataStr);
            downloadNode.setAttribute("download", "login_design.json");
            document.body.appendChild(downloadNode);
            downloadNode.click();
            downloadNode.remove();
            
            alert("تم تحميل ملف التصميم بنجاح! 💾\\nاذهب الآن إلى لوحة التحكم وارفع الملف لتطبيقه للجميع.");
        };
        <?php endif; ?>
    }
});
</script>
<?php 
    }
}
?>
