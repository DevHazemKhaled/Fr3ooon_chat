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
        
        $def = [
            'bg_img' => '', 'bg_c1' => '#1e5799', 'bg_c2' => '#2989d8', 'bg_c3' => '#207cca',
            'bx_c1' => '#000000', 'bx_c2' => '#000000', 'bx_c3' => '#000000', 'bx_op' => 20,
            'f_c1' => '#153c6a', 'f_c2' => '#1b5c92', 'f_c3' => '#155389', 'btn_radius' => 30, 'custom_font' => ''
        ];
        
        $d = $def;
        if(!empty($grad_log['custom2'])){
            $parsed = json_decode($grad_log['custom2'], true);
            if(is_array($parsed)) { $d = array_replace_recursive($def, $parsed); }
        }
        
        $op = $d['bx_op'] / 100;
        
        $bg_value = (isset($d['bg_img']) && trim($d['bg_img']) !== '') ? "url('".trim($d['bg_img'])."')" : "linear-gradient(to bottom, {$d['bg_c1']} 0%, {$d['bg_c2']} 50%, {$d['bg_c3']} 100%)";
        
        $rgba1 = "rgba(" . gl_hex2rgb($d['bx_c1']) . ", $op)";
        $rgba2 = "rgba(" . gl_hex2rgb($d['bx_c2']) . ", $op)";
        $rgba3 = "rgba(" . gl_hex2rgb($d['bx_c3']) . ", $op)";
        
        $bg_box = "linear-gradient(to bottom, $rgba1 0%, $rgba2 50%, $rgba3 100%)";
        $bg_foot = "linear-gradient(to bottom, {$d['f_c1']} 0%, {$d['f_c2']} 50%, {$d['f_c3']} 100%)";
?>
<style>
<?php if(!empty($d['custom_font'])): ?>
@font-face { font-family: 'GL_Custom_Font'; src: url('addons/gradient_login/<?php echo $d['custom_font']; ?>'); }
body, html, .modal_in, .modal_content, .pad_box, .list_element, input, select, textarea, button, .proitem, .fmenu_text, .modal_menu_item, .selectboxit-text, .selectboxit-option-anchor { font-family: 'GL_Custom_Font', Tahoma, sans-serif !important; }
<?php endif; ?>

img[src*="background.jpg"], .sys_bg, .back_image, #bg_image, .bg_wrap { display: none !important; opacity: 0 !important; visibility: hidden !important; }

:root {
    --gl-btn-rad: <?php echo isset($d['btn_radius']) ? $d['btn_radius'] : 30; ?>px;
}

/* خلفية الشات الرئيسية */
body, html, #page_wrapper { background-color: <?php echo isset($d['bg_c2']) ? $d['bg_c2'] : '#000'; ?> !important; background-image: <?php echo $bg_value; ?> !important; background-size: cover !important; background-position: center !important; background-attachment: fixed !important; background-repeat: no-repeat !important; }

/* ==========================================================
   🚀 تعميم التدرج الزجاجي على كل لوحات الدردشة 🚀 
========================================================== */
body .modal_in, body .back_modal, body .small_modal_in, body .large_modal_in, body .over_modal_in, body .modal_pad, body #page_main_menu, body .sysmenu, body .back_menu { 
    background-image: <?php echo $bg_box; ?> !important; 
    background-color: transparent !important; 
    backdrop-filter: blur(15px) !important; 
    border-radius: 20px !important; 
    border: 1px solid rgba(255, 255, 255, 0.2) !important; 
    box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important; 
}

/* تدمير كلاسات بوم شات العنيدة للبروفايل والإعدادات */
body .modal_content, body .modal_zone, body .pad_box, body .profile_top, body .profile_bottom, body .box_body, body .tab_zone, body .setting_element, body .back_box, body .list_element, body .add_shadow, body .pdetails, body .bback, body .ulist_item, body .pstylewrap, body .pstyletop, body .pstylemenu, body .pstylecontent, body .profile_background, body .float_content, body .float_section, body .pro_top, body .bborder, body .tpad0, body .bpad0 { 
    background: transparent !important; background-color: transparent !important; border-color: rgba(255,255,255,0.1) !important; box-shadow: none !important; 
}

/* توحيد النصوص باللون الأبيض المتوهج */
body .modal_in, body .modal_in p, body .modal_in span, body .modal_in div, body .modal_in label, body .modal_in h3, body .modal_in .text_small, body .list_element, body .pro_name, body .globname, body .proitem, body .fmenu_text, body .modal_top_item i, body .label { 
    color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important; 
}

/* التبويبات العلوية (حساب / المزيد) */
body .tab_menu, body .pro_menu_wrap .modal_menu { border-bottom: 1px solid rgba(255,255,255,0.2) !important; background: transparent !important; }
body .tab_menu .tab_item, body .modal_menu_item { background: transparent !important; color: rgba(255,255,255,0.7) !important; border: none !important; padding: 10px 15px !important; }
body .tab_menu .tab_selected, body .modal_selected { background: rgba(255,255,255,0.2) !important; color: #fff !important; border-radius: 10px 10px 0 0 !important; font-weight: bold !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.8) !important; }

/* عناصر القوائم الداخلية */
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
    background-image: <?php echo $bg_box; ?> !important; background-color: transparent !important; backdrop-filter: blur(15px) !important; 
    border: 1px solid rgba(255, 255, 255, 0.2) !important; border-radius: 15px !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important; 
}
body .selectboxit-option { border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
body .selectboxit-option-last { border-bottom: none !important; }
body .selectboxit-option .selectboxit-option-anchor { color: #fff !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important; }
body .selectboxit-option:hover, body .selectboxit-option.selectboxit-selected { background: rgba(255,255,255,0.2) !important; border-radius: 8px !important; }

/* الحقول النصية العادية */
body .modal_in input, body .modal_in textarea, body .search_bar input { 
    background: rgba(255,255,255,0.15) !important; border: 1px solid rgba(255,255,255,0.3) !important; color: #fff !important; border-radius: var(--gl-btn-rad) !important; padding: 12px 20px !important; width: 100% !important; margin-bottom: 15px !important; box-sizing: border-box !important; outline: none !important; 
}
body .modal_in input::placeholder { color: rgba(255,255,255,0.6) !important; }

/* الأزرار الزجاجية */
body .modal_in .theme_btn, body .modal_in .ok_btn, body .modal_in .cancel_btn, body .modal_in .default_btn, body .profile_info_box { 
    background: rgba(255, 255, 255, 0.1) !important; border: 1px solid rgba(255, 255, 255, 0.3) !important; color: #ffffff !important; border-radius: var(--gl-btn-rad) !important; width: 100% !important; padding: 12px 20px !important; font-size: 14px !important; font-weight: bold !important; box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important; text-align: center; cursor: pointer; backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.3s; margin-top: 10px; box-sizing: border-box !important;
}
body .modal_in .theme_btn:hover, body .modal_in .ok_btn:hover, body .profile_info_box:hover { background: rgba(255, 255, 255, 0.25) !important; }

/* أيقونة الإغلاق */
body .modal_close { background: rgba(0,0,0,0.5) !important; color: #fff !important; border-radius: 50% !important; border: 1px solid rgba(255,255,255,0.2) !important; transition: 0.3s; }
body .modal_close:hover { background: #ff4757 !important; border-color: #ff4757 !important; }
</style>
<?php 
    }
}
?>
