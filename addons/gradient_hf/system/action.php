<?php
require('../../../system/config_session.php');
if (!boomAllow(100)) { die(); }

if (isset($_POST['save_gradient'])) {
    $status = (int)$_POST['status'];
    $target_theme = escape($_POST['target_theme']);
    
    // تجميع بيانات الهيدر، الفوتر، شريط القوائم، والقائمة اليسرى
    $data = array(
        'hc1' => escape($_POST['hc1']), 'hc2' => escape($_POST['hc2']), 'hc3' => escape($_POST['hc3']),
        'hp1' => (int)$_POST['hp1'], 'hp2' => (int)$_POST['hp2'], 'hp3' => (int)$_POST['hp3'],
        
        'fc1' => escape($_POST['fc1']), 'fc2' => escape($_POST['fc2']), 'fc3' => escape($_POST['fc3']),
        'fp1' => (int)$_POST['fp1'], 'fp2' => (int)$_POST['fp2'], 'fp3' => (int)$_POST['fp3'],
        
        'pc1' => escape($_POST['pc1']), 'pc2' => escape($_POST['pc2']), 'pc3' => escape($_POST['pc3']),
        'pp1' => (int)$_POST['pp1'], 'pp2' => (int)$_POST['pp2'], 'pp3' => (int)$_POST['pp3'],

        'lc1' => escape($_POST['lc1']), 'lc2' => escape($_POST['lc2']), 'lc3' => escape($_POST['lc3']),
        'lp1' => (int)$_POST['lp1'], 'lp2' => (int)$_POST['lp2'], 'lp3' => (int)$_POST['lp3']
    );
    
    $json_data = json_encode($data);
    $mysqli->query("UPDATE boom_addons SET custom1 = '$status', custom2 = '$json_data', custom3 = '$target_theme' WHERE addons = 'gradient_hf'");
    
    if(function_exists('boomCacheUpdate')){ boomCacheUpdate(); }
    echo 1; 
    die();
}
?>
