<?php
require('../../../system/config_session.php');
global $mysqli, $data;
if(!isset($data['user_id'])){ echo 0; die(); }
$target_id = isset($_POST['target']) && $_POST['target'] > 0 ? (int)$_POST['target'] : (int)$data['user_id'];
if($target_id != $data['user_id'] && $data['user_rank'] < 70){ echo 0; die(); }
$mysqli->query("CREATE TABLE IF NOT EXISTS `boom_users_vip` (`uid` int(11) NOT NULL, `n_color` varchar(255) NOT NULL DEFAULT '', `n_frame` varchar(255) NOT NULL DEFAULT '', `n_emo` varchar(255) NOT NULL DEFAULT '', `n_verify` varchar(255) NOT NULL DEFAULT '', `n_shape` varchar(255) NOT NULL DEFAULT '', PRIMARY KEY (`uid`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
$check = $mysqli->query("SELECT uid FROM boom_users_vip WHERE uid = '$target_id'");
if($check && $check->num_rows == 0){ $mysqli->query("INSERT INTO boom_users_vip (uid) VALUES ('$target_id')"); }

if(isset($_POST['user_name_gif'])){ $val = escape($_POST['user_name_gif']); $mysqli->query("UPDATE boom_users_vip SET n_color = '$val' WHERE uid = '$target_id'"); echo 1; die(); }
if(isset($_POST['user_avatar_frame'])){ $val = escape($_POST['user_avatar_frame']); $mysqli->query("UPDATE boom_users_vip SET n_frame = '$val' WHERE uid = '$target_id'"); echo 1; die(); }
if(isset($_POST['user_emo_icon'])){ $val = escape($_POST['user_emo_icon']); $mysqli->query("UPDATE boom_users_vip SET n_emo = '$val' WHERE uid = '$target_id'"); echo 1; die(); }
if(isset($_POST['user_verify_status'])){ $val = escape($_POST['user_verify_status']); $mysqli->query("UPDATE boom_users_vip SET n_verify = '$val' WHERE uid = '$target_id'"); echo 1; die(); }
if(isset($_POST['user_avatar_shape'])){ $val = escape($_POST['user_avatar_shape']); $mysqli->query("UPDATE boom_users_vip SET n_shape = '$val' WHERE uid = '$target_id'"); echo 1; die(); }

// الأوامر التي تمت إضافتها
if(isset($_POST['user_admin_badge'])){ $val = escape($_POST['user_admin_badge']); $mysqli->query("UPDATE boom_users_vip SET admin_badge = '$val' WHERE uid = '$target_id'"); echo 1; die(); }
if(isset($_POST['user_custom_likes'])){ $val = (int)$_POST['user_custom_likes']; $mysqli->query("UPDATE boom_users_vip SET custom_likes = '$val' WHERE uid = '$target_id'"); echo 1; die(); }

echo 0; die();
?>