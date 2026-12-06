<?php
require('../../../system/config_session.php');
global $mysqli;
$target_name = isset($_POST['target_name']) ? escape($_POST['target_name']) : '';
$res = array('found'=> 0, 'color'=>'', 'frame'=>'', 'emo'=>'', 'verify'=>'', 'shape'=>'');
if($target_name != ''){
    $mysqli->query("CREATE TABLE IF NOT EXISTS `boom_users_vip` (`uid` int(11) NOT NULL, `n_color` varchar(255) NOT NULL DEFAULT '', `n_frame` varchar(255) NOT NULL DEFAULT '', `n_emo` varchar(255) NOT NULL DEFAULT '', `n_verify` varchar(255) NOT NULL DEFAULT '', `n_shape` varchar(255) NOT NULL DEFAULT '', PRIMARY KEY (`uid`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $get_u = $mysqli->query("SELECT user_id FROM boom_users WHERE user_name = '$target_name' LIMIT 1");
    if($get_u && $get_u->num_rows > 0){
        $u = $get_u->fetch_assoc();
        $uid = $u['user_id'];
        $get = $mysqli->query("SELECT * FROM boom_users_vip WHERE uid = '$uid'");
        if($get && $get->num_rows > 0){
            $row = $get->fetch_assoc();
            $res['found'] = 1;
            $res['color'] = $row['n_color'];
            $res['frame'] = $row['n_frame'];
            $res['emo'] = $row['n_emo'];
            $res['verify'] = $row['n_verify'];
            $res['shape'] = $row['n_shape'];
        }
    }
}
echo json_encode($res);
die();
?>