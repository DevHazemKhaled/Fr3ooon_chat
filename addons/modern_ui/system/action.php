<?php
require('../../../system/config_session.php');
if (!boomAllow(100)) { die(); }
$action = isset($_POST['action']) ? $_POST['action'] : '';

if (isset($_POST['save_main'])) {
    $status = (int)$_POST['status'];
    $mysqli->query("UPDATE boom_addons SET custom1 = '$status' WHERE addons = 'modern_ui'");
    echo 1; die();
}

if (isset($_POST['edit_btn'])) {
    $key = escape($_POST['btn_key']);
    $title = escape($_POST['title']); $icon = escape($_POST['icon']); $action_btn = escape($_POST['action']);
    $title_reg = escape($_POST['title_reg']); $icon_reg = escape($_POST['icon_reg']); $action_reg = escape($_POST['action_reg']);
    $btn_status = (int)$_POST['btn_status'];
    
    $mysqli->query("UPDATE boom_modern_ui_btns SET b_title='$title', b_icon='$icon', b_action='$action_btn', b_title_reg='$title_reg', b_icon_reg='$icon_reg', b_action_reg='$action_reg', b_status='$btn_status' WHERE b_key='$key'");
    echo 1; die();
}

// نظام نقل الأزرار (يمين/يسار)
if (isset($_POST['move_btn'])) {
    $key = escape($_POST['btn_key']);
    $dir = escape($_POST['dir']); // 'right' or 'left'
    
    $current = $mysqli->query("SELECT id, b_group, b_order FROM boom_modern_ui_btns WHERE b_key = '$key'")->fetch_assoc();
    if($current){
        $c_order = (int)$current['b_order'];
        $grp = $current['b_group'];
        $id = $current['id'];
        
        $target = null;
        if ($dir == 'right') { // النقل لليمين يقلل الترتيب (لأن اليمين هو البداية في RTL)
            $target = $mysqli->query("SELECT id, b_order FROM boom_modern_ui_btns WHERE b_group = '$grp' AND b_order < $c_order ORDER BY b_order DESC LIMIT 1")->fetch_assoc();
        } else { // النقل لليسار يزيد الترتيب
            $target = $mysqli->query("SELECT id, b_order FROM boom_modern_ui_btns WHERE b_group = '$grp' AND b_order > $c_order ORDER BY b_order ASC LIMIT 1")->fetch_assoc();
        }
        
        if ($target) {
            $t_id = $target['id'];
            $t_order = (int)$target['b_order'];
            $mysqli->query("UPDATE boom_modern_ui_btns SET b_order = $t_order WHERE id = '$id'");
            $mysqli->query("UPDATE boom_modern_ui_btns SET b_order = $c_order WHERE id = '$t_id'");
        }
    }
    if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
    echo 1; die();
}

if ($action == 'upload_font') {
    if(isset($_FILES['font_file']['name']) && $_FILES['font_file']['size'] > 0){
        $ext = strtolower(pathinfo($_FILES['font_file']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['ttf', 'otf', 'woff', 'woff2'])){
            $font_dir = '../fonts/';
            if(!is_dir($font_dir)){ mkdir($font_dir, 0755, true); }
            $font_name = 'custom_font_' . time() . '.' . $ext;
            
            $old_q = $mysqli->query("SELECT custom2 FROM boom_addons WHERE addons = 'modern_ui'");
            if($old_q){ $old = $old_q->fetch_assoc(); if(!empty($old['custom2'])){ @unlink($font_dir . $old['custom2']); } }
            if(move_uploaded_file($_FILES['font_file']['tmp_name'], $font_dir . $font_name)){
                $mysqli->query("UPDATE boom_addons SET custom2 = '$font_name' WHERE addons = 'modern_ui'");
                echo 1; die();
            }
        }
    }
    echo 0; die();
}

if ($action == 'remove_font') {
    $font_dir = '../fonts/';
    $old_q = $mysqli->query("SELECT custom2 FROM boom_addons WHERE addons = 'modern_ui'");
    if($old_q){ $old = $old_q->fetch_assoc(); if(!empty($old['custom2'])){ @unlink($font_dir . $old['custom2']); } }
    $mysqli->query("UPDATE boom_addons SET custom2 = '' WHERE addons = 'modern_ui'");
    echo 1; die();
}
?>
