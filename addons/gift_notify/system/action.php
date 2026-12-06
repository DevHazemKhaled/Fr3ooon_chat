<?php
ob_start();
require('../../../system/config_session.php');

if (isset($_POST['save_settings'])) {
    if (!boomAllow(10)) { die(); }
    $status = (int)$_POST['status'];
    $mysqli->query("UPDATE boom_gift_notify SET n_status = '$status' WHERE id = 1");
    ob_clean(); echo 1; die();
}

if (isset($_POST['broadcast_gift'])) {
    $check = $mysqli->query("SELECT n_status FROM boom_gift_notify WHERE id = 1");
    if ($check->num_rows > 0) {
        $set = $check->fetch_assoc();
        
        if ($set['n_status'] == 1 && isset($data['user_name'])) {
            $sender = $data['user_name'];
            $target_id = escape($_POST['target_id'], true); 
            $gift_image = isset($_POST['gift_image']) ? escape($_POST['gift_image']) : '';
            
            $room = $data['user_roomid'];
            $now = time();
            
            if ($data['user_id'] != $target_id) {
                $get_rec = $mysqli->query("SELECT user_name FROM boom_users WHERE user_id = '$target_id'");
                if ($get_rec->num_rows > 0) {
                    $rec = $get_rec->fetch_assoc();
                    $receiver = $rec['user_name'];
                    
                    $unique = 'gft_' . $now . rand(10,99);
                    
                    $img_tag = $gift_image ? "<img src=\"{$gift_image}\" class=\"gifts_chat\" style=\"width:40px;height:40px;vertical-align:middle;margin:0 8px;\">" : "";
                    
                    // إضافة margin:0 لضمان عدم وجود هوامش داخلية
                    $msg = "<div class=\"{$unique} bcell_mid chat_system hpad5 Sharegiftcss\" dir=\"rtl\" style=\"text-align:center; display:block; width:100%; box-sizing:border-box; padding:10px 5px; font-weight:900; font-size:14px; margin:0;\">";
                    $msg .= "&rlm;<b class=\"bcolor1\" style=\"font-size:15px;\"><bdi>{$sender}</bdi></b> أرســل هدية {$img_tag} إلى <b class=\"bcolor15\" style=\"font-size:15px;\"><bdi>{$receiver}</bdi></b> مبارك له&rlm;";
                    $msg .= "</div>";
                    
                    // الكود المحدث: يحذف حاوية .btable بالكامل ويزيل الفراغ العلوي
                    $msg .= "<script>setTimeout(function(){ 
                        var container = $('.{$unique}').closest('.my_text');
                        container.find('.btable').remove();
                        container.find('.log_content').css({'display':'block', 'margin-top':'0', 'padding-top':'0'});
                    }, 50);</script>";
                    
                    $msg = $mysqli->real_escape_string($msg);
                    
                    $mysqli->query("INSERT INTO `boom_chat` (`post_date`, `user_id`, `post_message`, `post_roomid`, `type`, `syslog`) 
                                    VALUES ('$now', '2', '$msg', '$room', 'system', '0')");
                    
                    $mysqli->query("UPDATE `boom_rooms` SET `rcaction` = `rcaction` + 1, `room_action` = '$now' WHERE `room_id` = '$room'");
                }
            }
        }
    }
    ob_clean(); echo 1; die();
}
?>
