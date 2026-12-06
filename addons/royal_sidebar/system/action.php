<?php
ob_start();
require('../../../system/config_session.php');
if (!boomAllow(10)) { die(); }

// تعديل الزر
if (isset($_POST['edit_item_id'])) {
    $id = escape($_POST['edit_item_id'], true);
    $title = escape($_POST['title']);
    $icon = escape($_POST['icon']);
    $action = escape($_POST['action']);
    
    $mysqli->query("UPDATE boom_royal_menu SET m_title = '$title', m_icon = '$icon', m_action = '$action' WHERE id = '$id'");
    ob_clean(); echo 1; die();
}

// إخفاء الزر
if (isset($_POST['hide_btn_id'])) {
    $id = escape($_POST['hide_btn_id'], true);
    $mysqli->query("UPDATE boom_royal_menu SET m_status = 0 WHERE id = '$id'");
    ob_clean(); echo 1; die();
}

// إظهار الزر
if (isset($_POST['show_btn_id'])) {
    $id = escape($_POST['show_btn_id'], true);
    $mysqli->query("UPDATE boom_royal_menu SET m_status = 1 WHERE id = '$id'");
    ob_clean(); echo 1; die();
}

// حذف الزر نهائياً
if (isset($_POST['remove_item_id'])) {
    $id = escape($_POST['remove_item_id'], true);
    $mysqli->query("DELETE FROM boom_royal_menu WHERE id = '$id'");
    ob_clean(); echo 1; die();
}

// حفظ رسالة الترحيب
if (isset($_POST['save_welcome'])) {
    $msg = escape($_POST['welcome_msg']);
    $mysqli->query("UPDATE boom_addons SET custom1 = '$msg' WHERE addons = 'royal_sidebar'");
    ob_clean(); echo 1; die();
}

// الإضافة من النافذة المنبثقة
if (isset($_POST['create_new_item'])) {
    $title = escape($_POST['title']);
    $icon = escape($_POST['icon']);
    $action = escape($_POST['action']);
    
    $max_q = $mysqli->query("SELECT MAX(m_order) as max_o FROM boom_royal_menu");
    $max = $max_q->fetch_assoc();
    $new_order = (int)$max['max_o'] + 1;
    
    $mysqli->query("INSERT INTO boom_royal_menu (m_title, m_icon, m_action, m_order, is_system, m_status) VALUES ('$title', '$icon', '$action', '$new_order', 0, 1)");
    ob_clean(); echo 1; die();
}

// تحريك الأزرار
if (isset($_POST['move_item_id'])) {
    $id = escape($_POST['move_item_id'], true);
    $dir = escape($_POST['move_dir']);

    $current = $mysqli->query("SELECT id, m_order FROM boom_royal_menu WHERE id = '$id'")->fetch_assoc();
    if ($current) {
        $c_order = (int)$current['m_order'];
        $target = null;

        if ($dir == 'up') {
            $target = $mysqli->query("SELECT id, m_order FROM boom_royal_menu WHERE m_order < $c_order ORDER BY m_order DESC LIMIT 1")->fetch_assoc();
            if (!$target) {
                $target = $mysqli->query("SELECT id, m_order FROM boom_royal_menu WHERE id != '$id' ORDER BY m_order DESC LIMIT 1")->fetch_assoc();
            }
        } else {
            $target = $mysqli->query("SELECT id, m_order FROM boom_royal_menu WHERE m_order > $c_order ORDER BY m_order ASC LIMIT 1")->fetch_assoc();
            if (!$target) {
                $target = $mysqli->query("SELECT id, m_order FROM boom_royal_menu WHERE id != '$id' ORDER BY m_order ASC LIMIT 1")->fetch_assoc();
            }
        }
        
        if ($target) {
            $t_id = $target['id'];
            $t_order = (int)$target['m_order'];
            
            $mysqli->query("UPDATE boom_royal_menu SET m_order = $t_order WHERE id = '$id'");
            $mysqli->query("UPDATE boom_royal_menu SET m_order = $c_order WHERE id = '$t_id'");
        }
    }
    ob_clean(); echo 1; die();
}

?>
