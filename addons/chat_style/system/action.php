<?php
error_reporting(0);
ini_set('display_errors', 0);
$load_addons = 'chat_style';
require('../../../system/config_addons.php');

if(!canManageAddons()){ 
    die(); 
}

if(isset($_POST['cs_status'])){
    global $mysqli;
    
    // 1. الإعدادات الأساسية
    $status = escape($_POST['cs_status']); 
    $inline = escape($_POST['cs_inline']);
    $width  = escape($_POST['cs_width']);  
    $margin = escape($_POST['cs_margin']);
    
    // 2. إعدادات الألوان والحدود (custom5)
    $c5 = array(
        escape($_POST['cs_color_odd']), 
        escape($_POST['cs_color_even']), 
        escape($_POST['cs_bb_width']),
        escape($_POST['cs_bb_color']), 
        escape($_POST['cs_box_shape']), 
        escape($_POST['cs_box_bwidth']),
        escape($_POST['cs_box_bcolor']), 
        escape($_POST['cs_sys_bg_color']), 
        escape($_POST['cs_sys_shape']),
        escape($_POST['cs_sys_bwidth']), 
        escape($_POST['cs_sys_bcolor']), 
        escape($_POST['cs_sys_text_color']),
        escape($_POST['cs_sys_height']), 
        escape($_POST['cs_ch_padding']), 
        escape($_POST['cs_sys_padding']),
        'deprecated', // مكان المتغير القديم الذي استبدلناه
        escape($_POST['cs_sys_font_size']), 
        escape($_POST['cs_sys_font_family']),
        escape($_POST['cs_sys_shadow']), 
        escape($_POST['cs_chat_gap'])
    );
    $custom5 = implode(',', $c5);

    // 3. مسافات رسائل الأعضاء (custom6)
    $c6 = array(
        escape($_POST['u_av_t']), 
        escape($_POST['u_av_b']), 
        escape($_POST['u_av_s']), 
        escape($_POST['u_av_e']), 
        escape($_POST['u_box_s']), 
        escape($_POST['u_box_e'])
    );
    $custom6 = implode(',', $c6);

    // 4. مسافات رسائل النظام ولون/حجم النقطتين (custom7)
    $c7 = array(
        escape($_POST['s_av_t']), 
        escape($_POST['s_av_b']), 
        escape($_POST['s_av_s']), 
        escape($_POST['s_av_e']), 
        escape($_POST['s_box_s']), 
        escape($_POST['s_box_e']),
        escape($_POST['cs_colon_color']), // 💡 لون النقطتين
        escape($_POST['cs_colon_size'])   // 💡 حجم النقطتين
    );
    $custom7 = implode(',', $c7);
    
    // حفظ الجميع في قاعدة البيانات
    $mysqli->query("UPDATE boom_addons SET custom1='$status', custom2='$inline', custom3='$width', custom4='$margin', custom5='$custom5', custom6='$custom6', custom7='$custom7' WHERE addons='$load_addons'");
    
    echo 1; 
    die();
}
?>
