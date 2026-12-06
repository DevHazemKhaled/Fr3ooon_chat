<?php
require(__DIR__ . '/../../../system/config_session.php');

$check = $mysqli->query("SELECT custom1, custom2 FROM boom_addons WHERE addons = 'gradient_login' LIMIT 1");
if($check && $check->num_rows > 0) {
    $addon = $check->fetch_assoc();
    
    if((int)$addon['custom1'] === 2 && isset($_POST['save_live'])) {
        
        $old_data = json_decode($addon['custom2'], true);
        if(!is_array($old_data)) $old_data = [];
        
        $new_data = [
            'btn_order'  => isset($_POST['btn_order']) ? $_POST['btn_order'] : ['login','guest','reg','lang'],
            'bg_img'     => escape($_POST['bg_img']),
            'logo_url'   => escape($_POST['logo_url']),
            'logo_w'     => (int)$_POST['logo_w'],
            'box_w'      => (int)$_POST['box_w'],
            'btn_radius' => (int)$_POST['btn_radius'] // حفظ شكل الزر
        ];
        
        $final_data = json_encode(array_merge($old_data, $new_data));
        
        $mysqli->query("UPDATE boom_addons SET custom2 = '$final_data' WHERE addons = 'gradient_login'");
        if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
        echo 1;
        die();
    }
}
echo 0;
die();
?>
