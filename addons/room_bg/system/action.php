<?php
require('../../../system/config_session.php');
if (!boomAllow(100)) { die(); }

$action = isset($_POST['action']) ? $_POST['action'] : '';

// 1. حفظ إعدادات الواجهة (التفعيل + الشفافية)
if ($action == 'save_main') {
    $status = (int)$_POST['status'];
    $opacity = (int)$_POST['opacity'];
    
    $mysqli->query("UPDATE boom_addons SET custom1 = '$status', custom2 = '$opacity' WHERE addons = 'room_bg'");
    if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
    echo 1; 
    die();
}

// 2. رفع صورة خلفية لغرفة محددة
if ($action == 'upload_bg') {
    $room_id = (int)$_POST['room_id'];
    if($room_id <= 0) { echo 0; die(); }

    if(isset($_FILES['bg_file']['name']) && $_FILES['bg_file']['size'] > 0){
        $ext = strtolower(pathinfo($_FILES['bg_file']['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
        if(in_array($ext, $allowed)){
            $bg_dir = '../pic/';
            if(!is_dir($bg_dir)){ mkdir($bg_dir, 0755, true); }
            
            $bg_name = 'room_' . $room_id . '_' . time() . '.' . $ext;
            $target = $bg_dir . $bg_name;
            
            $old_q = $mysqli->query("SELECT bg_url FROM boom_room_backgrounds WHERE room_id = '$room_id'");
            if($old_q && $old_q->num_rows > 0){
                $old = $old_q->fetch_assoc();
                if(!empty($old['bg_url']) && file_exists($bg_dir . $old['bg_url'])){
                    @unlink($bg_dir . $old['bg_url']);
                }
            }

            if(move_uploaded_file($_FILES['bg_file']['tmp_name'], $target)){
                $mysqli->query("INSERT INTO boom_room_backgrounds (room_id, bg_url) VALUES ('$room_id', '$bg_name') ON DUPLICATE KEY UPDATE bg_url = '$bg_name'");
                if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
                echo $bg_name; 
                die();
            }
        }
    }
    echo "error"; 
    die();
}

// 3. حذف الصورة
if ($action == 'remove_bg') {
    $room_id = (int)$_POST['room_id'];
    $bg_dir = '../pic/';
    
    $old_q = $mysqli->query("SELECT bg_url FROM boom_room_backgrounds WHERE room_id = '$room_id'");
    if($old_q && $old_q->num_rows > 0){
        $old = $old_q->fetch_assoc();
        if(!empty($old['bg_url']) && file_exists($bg_dir . $old['bg_url'])){
            @unlink($bg_dir . $old['bg_url']);
        }
        $mysqli->query("DELETE FROM boom_room_backgrounds WHERE room_id = '$room_id'");
    }
    if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
    echo 1; 
    die();
}
?>
