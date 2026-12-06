<?php
require('../../../system/config_session.php');

if(!isset($_POST['welcome_check'])){ die(); }
if(!boomLogged() || $data['user_roomid'] == 0){ die(); }

$get_wb_addon = $mysqli->query("SELECT * FROM boom_addons WHERE addons = 'welcomebot' LIMIT 1");

if($get_wb_addon && $get_wb_addon->num_rows > 0){
    $wb_setting = $get_wb_addon->fetch_assoc();
    
    if($wb_setting['custom1'] == '1'){ 
        
        $allow_send = false;
        $target_type = $wb_setting['custom4']; 
        
        if($target_type == '0'){ 
            $allow_send = true; 
        } else if ($target_type == '1' && $data['user_rank'] > 0){ 
            $allow_send = true; 
        } else if ($target_type == '2' && $data['user_rank'] == 0){ 
            $allow_send = true; 
        }
        
        if($allow_send){
            $sess_name = 'bot_welcome_' . $data['user_id'];
            
            if(!isset($_SESSION[$sess_name])){
                $_SESSION[$sess_name] = true;
                
                $bot_id = $wb_setting['custom2']; 
                $target_id = $data['user_id']; 
                $reg_word = $wb_setting['custom5']; 
                
                // تحديد الرسالة حسب الرتبة
                if($data['user_rank'] == 0){
                    $raw_msg = $wb_setting['custom3'];
                } else {
                    $raw_msg = $wb_setting['custom6'];
                }
                
                if(empty($raw_msg) || $raw_msg == '0'){
                    $raw_msg = 'أهلاً وسهلاً بك في الدردشة! نورتنا 🌹';
                }
                
                // استبدال الاسم
                $raw_msg = str_replace('%user%', $data['user_name'], $raw_msg);
                
                // جلب التنسيقات
                $color = !empty($wb_setting['custom7']) ? $wb_setting['custom7'] : '';
                $font = !empty($wb_setting['custom9']) ? $wb_setting['custom9'] : 'Cairo';
                $size = !empty($wb_setting['custom8']) ? $wb_setting['custom8'] : '16';
                
                $font_size = 4;
                if($size == '12') $font_size = 2;
                if($size == '14') $font_size = 3;
                if($size == '16') $font_size = 4;
                if($size == '18') $font_size = 5;
                if($size == '20') $font_size = 6;
                if($size == '24') $font_size = 7;
                
                // فتح وسم الخط الشامل (يغلف الرسالة وزر التسجيل معاً)
                // تم وضع sans-serif كداعم أساسي في حال لم يكن خط جوجل مثبتاً في الشات
                $bot_msg = "<font size=\"{$font_size}\" face=\"{$font}, Arial, sans-serif\"";
                if(!empty($color) && $color != '#000000'){
                    $bot_msg .= " color=\"{$color}\"";
                }
                $bot_msg .= ">";
                
                // وضع الرسالة
                $bot_msg .= $raw_msg;
                
                // إضافة زر التسجيل (بدون كلاس theme_color لكي يكتسب لون الخط المخصص)
                if(!empty($reg_word) && $data['user_rank'] == 0){
                    $bot_msg .= '<br><br><span class="boom_request" data-boom="system/box/guest_register.php" style="cursor:pointer; font-weight:bold; text-decoration:underline;">' . $reg_word . '</span>';
                }
                
                // إغلاق الوسم ليشمل الزر
                $bot_msg .= "</font>";
                
                botPostPrivate($bot_id, $target_id, $bot_msg);
                
                if(function_exists('redisUpdatePrivate')){
                    redisUpdatePrivate($target_id);
                }
            }
        }
    }
}
echo 1;
?>
